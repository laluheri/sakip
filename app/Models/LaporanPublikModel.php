<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanPublikModel extends Model
{
    public const TYPES = ['lkjip' => 'LKjIP', 'pk' => 'PK'];
    protected $table = 'laporan_publik';

    public function available(): bool
    {
        return $this->db->tableExists($this->table);
    }

    public function documents(): array
    {
        return $this->available()
            ? $this->db->table($this->table . ' l')->select('l.id, l.id_unit, l.jenis, l.tahun, l.diunggah, u.keterangan AS unit')
                ->join('m_unit u', 'u.id_unit = l.id_unit')
                ->orderBy('l.tahun', 'DESC')->orderBy('u.keterangan')->orderBy('l.jenis')->get()->getResult()
            : [];
    }

    public function document(string $id): ?object
    {
        return $this->available()
            ? $this->db->table($this->table)->where('id', $id)->get()->getRow()
            : null;
    }

    public function homeDocuments(): array
    {
        $documents = $this->existingDocuments();
        $keys = [];
        foreach ($documents as $document) {
            $document->download = 'laporan-publik/dokumen/' . rawurlencode($document->id_dokumen);
            $keys[$document->id_unit][$document->jenis][$document->tahun] = true;
        }
        foreach ($this->documents() as $document) {
            if (!isset($keys[$document->id_unit][$document->jenis][$document->tahun])) {
                $document->download = 'laporan-publik/unduh/' . $document->id;
                $documents[] = $document;
            }
        }
        usort($documents, static function ($first, $second) {
            return (int) $second->tahun <=> (int) $first->tahun ?: strcasecmp($first->unit, $second->unit);
        });
        return $documents;
    }

    public function publish(string $unit, string $type, int $year, string $file, string $user): bool
    {
        return $this->db->query(
            'INSERT INTO laporan_publik (id_unit, jenis, tahun, berkas, id_user, diunggah) VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE berkas = VALUES(berkas), id_user = VALUES(id_user), diunggah = VALUES(diunggah)',
            [$unit, $type, $year, $file, $user, date('Y-m-d H:i:s')]
        ) !== false;
    }

    public function filePath(string $file): string
    {
        return WRITEPATH . 'laporan-publik' . DIRECTORY_SEPARATOR . $file;
    }

    public function existingDocuments(?string $id = null): array
    {
        $query = $this->db->table('renstra_dokumen d')
            ->select('d.id_dokumen, d.id_unit, d.tahun, d.judul_dokumen, d.path_dokumen, u.keterangan AS unit, LOWER(k.kategori_dokumen) AS jenis')
            ->join('m_unit u', 'u.id_unit = d.id_unit')
            ->join('m_kategori_dokumen k', 'k.id_kategori_dokumen = d.id_kategori_dokumen')
            ->whereIn('LOWER(k.kategori_dokumen)', array_keys(self::TYPES))
            ->where('d.is_aktif', 1)->where('d.tahun >=', 2000)->where('d.tahun <=', 9999)
            ->like('d.path_dokumen', 'uploads/dokumen/', 'after');
        if ($id !== null) {
            $query->where('d.id_dokumen', $id);
        }
        return array_values(array_filter($query->orderBy('d.last_update', 'DESC')->get()->getResult(), function ($document) {
            return $this->existingPath($document->path_dokumen) !== null;
        }));
    }

    public function existingPath(string $relativePath): ?string
    {
        $root = realpath(FCPATH . 'uploads/dokumen');
        $path = realpath(FCPATH . $relativePath);
        if (!$root || !$path || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0
            || !is_file($path) || !is_readable($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf'
            || file_get_contents($path, false, null, 0, 5) !== '%PDF-') {
            return null;
        }
        return $path;
    }
}
