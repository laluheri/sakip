<?php
namespace App\Models;

use CodeIgniter\Model;

class PejabatLaporanModel extends Model
{
    public function defaultJabatan($unit): string
    {
        if ($unit->id_unit === OPD) return 'Bupati Lombok Utara';
        $name = trim((string)$unit->keterangan);
        if (stripos($name, 'KECAMATAN ') === 0) return 'Camat '.substr($name, 10);
        if (stripos($name, 'SEKRETARIAT DAERAH') === 0) return 'Sekretaris Daerah';
        if (stripos($name, 'SEKRETARIAT DPRD') === 0) return 'Sekretaris DPRD';
        if (stripos($name, 'INSPEKTORAT') === 0) return 'Inspektur';
        if (stripos($name, 'SATUAN POLISI PAMONG PRAJA') === 0) return 'Kepala Satuan Polisi Pamong Praja';
        return 'Kepala '.$name;
    }

    public function forUnit($unit, int $year): object
    {
        $row = $this->db->table('m_pejabat_laporan')->where('tahun', $year)->where('id_unit', $unit->id_unit)->get()->getRow();
        if ($row) return $row;
        return (object)[
            'nama' => $year === (int)date('Y') ? (string)($unit->nama_kepala ?? '') : '',
            'nip' => $year === (int)date('Y') && $unit->id_unit !== OPD ? (string)($unit->nip_kepala ?? '') : '',
            'jabatan' => $this->defaultJabatan($unit)
        ];
    }

    public function units(int $year): array
    {
        return $this->db->table('m_unit u')
            ->select('u.id_unit,u.keterangan,u.kategori,u.nama_kepala,u.nip_kepala,p.nama,p.nip,p.jabatan')
            ->join('m_pejabat_laporan p', 'p.id_unit=u.id_unit AND p.tahun='.(int)$year, 'left')
            ->where('u.is_aktif', 1)
            ->groupStart()->where('u.kategori','opd')->orWhere('u.id_unit',OPD)->groupEnd()
            ->orderBy('u.id_unit = '. $this->db->escape(OPD), 'DESC', false)
            ->orderBy('u.keterangan','ASC')->get()->getResult();
    }

    public function saveForUnit(int $year, string $unit, string $nama, string $nip, string $jabatan): bool
    {
        return (bool)$this->db->query(
            'INSERT INTO m_pejabat_laporan (tahun,id_unit,nama,nip,jabatan) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE nama=VALUES(nama), nip=VALUES(nip), jabatan=VALUES(jabatan)',
            [$year,$unit,$nama,$nip,$jabatan]
        );
    }
}
