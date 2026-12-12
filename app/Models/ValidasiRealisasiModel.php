<?php

namespace App\Models;

use CodeIgniter\Model;

class ValidasiRealisasiModel extends Model
{
    protected $table = 'validasi_realisasi_opd';

    public function figures(array $scope): array
    {
        $data = [];
        foreach (['kinerja' => 'id_kinerja_renstra', 'anggaran' => 'id_anggaran_renstra'] as $type => $id) {
            $data[$type] = $this->db->table("renstra_{$type}_bulan b")
                ->select("b.$id AS id, d.id_detail_renstra, d.uraian, d.satuan, b.realisasi_bulan")
                ->join("renstra_$type p", "p.$id = b.$id AND p.id_detail_renstra = b.id_detail_renstra")
                ->join('renstra_detail d', 'd.id_detail_renstra = b.id_detail_renstra')
                ->where([
                    'd.id_renstra' => $scope['id_renstra'], 'd.id_unit' => $scope['id_unit'], 'd.is_aktif' => 1,
                    'p.tahun' => $scope['tahun'], 'p.is_aktif' => 1, 'b.id_bulan' => $scope['bulan'],
                ])->where('b.realisasi_bulan IS NOT NULL')
                ->orderBy('d.kode_urut')->orderBy('d.urut')->orderBy('d.id_detail_renstra')->orderBy("b.$id")
                ->get()->getResultArray();
        }
        return $data;
    }

    public function status(array $scope): ?object
    {
        return $this->db->table($this->table)->where($scope)->get()->getRow();
    }

    public static function version(array $figures): string
    {
        return hash('sha256', serialize($figures));
    }

    public function submit(array $scope, int $operator, array $figures): bool
    {
        if (!$figures['kinerja'] && !$figures['anggaran']) {
            return false;
        }
        $version = self::version($figures);
        $entry = $this->status($scope);
        $data = [
            'status' => 'diajukan', 'versi_data' => $version, 'pengaju' => $operator,
            'diajukan' => date('Y-m-d H:i:s'), 'pimpinan' => null, 'diputuskan' => null,
        ];
        if (!$entry) {
            $this->db->query("INSERT INTO validasi_realisasi_opd
                (id_renstra, id_unit, tahun, bulan, status, revisi, versi_data, pengaju, diajukan)
                VALUES (?, ?, ?, ?, 'diajukan', 1, ?, ?, ?) ON DUPLICATE KEY UPDATE revisi = revisi",
                [$scope['id_renstra'], $scope['id_unit'], $scope['tahun'], $scope['bulan'], $version, $operator, $data['diajukan']]);
            return $this->db->affectedRows() === 1;
        }
        if ($entry->status !== 'dikembalikan' && $entry->versi_data === $version) {
            return false;
        }
        return $this->db->table($this->table)
            ->where($scope + ['revisi' => $entry->revisi, 'status' => $entry->status])
            ->update($data + ['revisi' => (int) $entry->revisi + 1]) && $this->db->affectedRows() === 1;
    }

    public function decide(array $scope, int $revision, int $reviewer, string $decision, string $note, array $figures): bool
    {
        return $this->db->table($this->table)->where($scope + [
            'status' => 'diajukan', 'revisi' => $revision, 'versi_data' => self::version($figures),
        ])->update([
            'status' => $decision, 'pimpinan' => $reviewer, 'diputuskan' => date('Y-m-d H:i:s'), 'catatan' => $note,
        ]) && $this->db->affectedRows() === 1;
    }
}
