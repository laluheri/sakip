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
        $documents = $this->publicDocuments();
        $keys = [];
        foreach ($documents as $document) {
            $document->download = 'laporan-publik/dokumen/' . rawurlencode($document->id_dokumen);
            $keys[$document->id_unit][$document->jenis][$document->tahun] = true;
        }
        foreach ($this->documents() as $document) {
            if (!isset(self::TYPES[$document->jenis])) continue;
            $document->category = self::TYPES[$document->jenis];
            $document->format = 'PDF';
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

    // The separate legacy upload form only accepts LKjIP and PK PDFs.
    public function existingDocuments(?string $id = null): array
    {
        return array_values(array_filter($this->publicDocuments($id), static function ($doc) {
            return isset(self::TYPES[$doc->jenis]) && $doc->format === 'PDF';
        }));
    }

    private static function isPublicCategory(string $category): bool
    {
        $normalized = preg_replace('/[^a-z0-9]/', '', strtolower($category));
        return $normalized !== '' && strpos($normalized, 'lhe') === false
            && strpos($normalized, 'laporanhasilevaluasi') === false;
    }

    public function publicCategories(): array
    {
        $rows = $this->db->table('m_kategori_dokumen')->select('kategori_dokumen')
            ->where('is_aktif', 1)->orderBy('urut', 'ASC')->get()->getResult();
        $categories = [];
        foreach ($rows as $row) {
            $name = trim($row->kategori_dokumen ?? '');
            if (self::isPublicCategory($name)) {
                $categories[strtolower($name)] = $name;
            }
        }
        return $categories;
    }

    public function publicDocuments(?string $id = null): array
    {
        $query = $this->db->table('renstra_dokumen d')
            ->select('d.id_dokumen, d.id_unit, d.tahun, d.judul_dokumen, d.path_dokumen, u.keterangan AS unit, k.kategori_dokumen AS category')
            ->join('m_unit u', 'u.id_unit = d.id_unit')
            ->join('m_kategori_dokumen k', 'k.id_kategori_dokumen = d.id_kategori_dokumen')
            ->where('k.is_aktif', 1)
            ->where('d.is_aktif', 1)->where('d.tahun >=', 2000)->where('d.tahun <=', 9999)
            ->like('d.path_dokumen', 'uploads/dokumen/', 'after');
        if ($id !== null) {
            $query->where('d.id_dokumen', $id);
        }
        return array_values(array_filter($query->orderBy('d.last_update', 'DESC')->get()->getResult(), function ($document) {
            $category = trim($document->category ?? '');
            if (!self::isPublicCategory($category)) {
                return false;
            }
            $path = $this->existingPath($document->path_dokumen);
            if (!$path) return false;
            $document->jenis = strtolower($category);
            $document->category = self::TYPES[$document->jenis] ?? $category;
            $document->format = strtoupper(pathinfo($path, PATHINFO_EXTENSION));
            return true;
        }));
    }

    public function existingPath(string $relativePath): ?string
    {
        $root = realpath(FCPATH . 'uploads/dokumen');
        $path = realpath(FCPATH . $relativePath);
        if (!$root || !$path || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0
            || !is_file($path) || !is_readable($path)) {
            return null;
        }
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($extension === 'pdf') {
            return file_get_contents($path, false, null, 0, 5) === '%PDF-' ? $path : null;
        }
        $types = ['png' => IMAGETYPE_PNG, 'jpg' => IMAGETYPE_JPEG, 'jpeg' => IMAGETYPE_JPEG, 'gif' => IMAGETYPE_GIF];
        if (!isset($types[$extension])) return null;
        $image = @getimagesize($path);
        return ($image[2] ?? null) === $types[$extension] ? $path : null;
    }
}
