<?php

namespace App\Models;

use CodeIgniter\Model;

class ValidasiRenstraOpdModel extends Model
{
    public const ROLE = 5;
    public const OPERATORS = [2, 3];
    public const STATUSES = ['draf' => 'Draf', 'diajukan' => 'Menunggu validasi', 'dikembalikan' => 'Dikembalikan', 'disetujui' => 'Disetujui'];
    public const LOCKED = ['diajukan', 'disetujui'];
    protected $table = 'validasi_perencanaan_tahunan';

    public function assignedUnit(object $user): ?object
    {
        return $this->db->table('m_unit u')->select('u.id_unit, u.keterangan')
            ->join('coms_user a', 'a.id_unit = u.id_unit')
            ->where(['a.id_user' => $user->id_user, 'a.id_role' => $user->id_role, 'a.is_aktif' => 1, 'u.is_aktif' => 1])
            ->whereIn('u.kategori', ['opd', 'kecamatan', 'kelurahan'])->get()->getRow();
    }

    public function periods(string $unit): array
    {
        return array_column($this->db->table('renstra r')
            ->select('r.id_renstra, r.periode_mulai, r.periode_selesai, r.is_aktif')->distinct()
            ->join('renstra_detail d', 'd.id_renstra = r.id_renstra')
            ->where(['d.id_unit' => $unit, 'd.is_aktif' => 1])
            ->orderBy('r.is_aktif', 'DESC')->orderBy('r.periode_mulai', 'DESC')->get()->getResult(), null, 'id_renstra');
    }

    public function status(string $period, string $unit, int $year): ?object
    {
        return $this->db->table($this->table)->where(['id_renstra' => $period, 'id_unit' => $unit, 'tahun' => $year])->get()->getRow();
    }

    public function submit(string $period, string $unit, int $year, int $user): bool
    {
        $this->db->transBegin();
        try {
            $this->db->query("INSERT INTO validasi_perencanaan_tahunan (id_renstra, id_unit, tahun, status)
                VALUES (?, ?, ?, 'draf') ON DUPLICATE KEY UPDATE revisi = revisi", [$period, $unit, $year]);
            $readiness = self::readiness($this->matrix($period, $unit, $year));
            $changed = $readiness['rkt'] && $readiness['pagu'] && $this->db->query("UPDATE validasi_perencanaan_tahunan
                SET status = 'diajukan', revisi = revisi + 1, pengaju = ?, diajukan = NOW(), pimpinan = NULL, diputuskan = NULL
                WHERE id_renstra = ? AND id_unit = ? AND tahun = ? AND status IN ('draf','dikembalikan')", [$user, $period, $unit, $year]) !== false
                && $this->db->affectedRows() === 1;
            if (!$changed || !$this->db->transStatus()) {
                $this->db->transRollback();
                return false;
            }
            return $this->db->transCommit();
        } catch (\Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    public function decide(string $period, string $unit, int $year, int $revision, int $user, string $decision, string $note): bool
    {
        return $this->transition($period, $unit, $year, $revision, $user, 'diajukan', $decision, $note);
    }

    public function reopen(string $period, string $unit, int $year, int $revision, int $user, string $note): bool
    {
        $note = trim($note);
        return $note !== '' && $this->transition($period, $unit, $year, $revision, $user, 'disetujui', 'dikembalikan', $note);
    }

    private function transition(
        string $period, string $unit, int $year, int $revision, int $user, string $current, string $next, string $note
    ): bool
    {
        return $this->db->table($this->table)->where([
            'id_renstra' => $period, 'id_unit' => $unit, 'tahun' => $year, 'status' => $current, 'revisi' => $revision,
        ])->update([
            'status' => $next, 'pimpinan' => $user, 'diputuskan' => date('Y-m-d H:i:s'), 'catatan' => $note,
        ]) && $this->db->affectedRows() === 1;
    }

    public function matrix(string $period, string $unit, int $year): array
    {
        $items = $this->db->table('renstra_detail d')->select('d.id_detail_renstra, d.kode_urut, d.urut, d.uraian, d.satuan, k.uraian AS jenis')
            ->join('m_kategori_renstra k', 'k.kategori = d.kategori', 'left')
            ->where(['d.id_renstra' => $period, 'd.id_unit' => $unit, 'd.is_aktif' => 1])
            ->orderBy('d.kode_urut')->orderBy('d.urut')->get()->getResult();
        if (!$items) {
            return [];
        }
        $ids = array_column($items, 'id_detail_renstra');
        $values = [];
        $targets = $this->db->table('renstra_kinerja')->select('id_detail_renstra, id_semester, bulan, SUM(target_renstra) AS target')
            ->whereIn('id_detail_renstra', $ids)->where(['tahun' => $year, 'is_aktif' => 1])
            ->where('target_renstra IS NOT NULL')->groupBy(['id_detail_renstra', 'id_semester', 'bulan'])
            ->orderBy('id_semester')->orderBy('bulan')->get()->getResult();
        foreach ($targets as $value) {
            $key = $value->bulan !== null ? 'monthlyTarget' : ($value->id_semester !== null ? 'quarterTarget' : 'target');
            if ($key === 'target') {
                $values[$value->id_detail_renstra][$key] = $value->target;
            } else {
                $values[$value->id_detail_renstra][$key][(int) ($value->bulan ?? $value->id_semester)] = $value->target;
            }
        }
        $budgets = $this->db->table('renstra_anggaran')->select('id_detail_renstra, SUM(target_renstra) AS pagu')
            ->whereIn('id_detail_renstra', $ids)->where(['tahun' => $year, 'id_semester' => null, 'bulan' => null, 'is_aktif' => 1])
            ->where('target_renstra IS NOT NULL')->groupBy('id_detail_renstra')->get()->getResult();
        foreach ($budgets as $value) {
            $values[$value->id_detail_renstra]['budget'] = $value->pagu;
        }
        $monthly = $this->db->table('renstra_anggaran_bulan b')->select('b.id_detail_renstra, b.id_bulan, SUM(b.target_bulan) AS pagu')
            ->join('renstra_anggaran a', 'a.id_anggaran_renstra = b.id_anggaran_renstra')
            ->whereIn('b.id_detail_renstra', $ids)->where(['a.tahun' => $year, 'a.is_aktif' => 1])
            ->where('b.target_bulan IS NOT NULL')->groupBy(['b.id_detail_renstra', 'b.id_bulan'])->orderBy('b.id_bulan')->get()->getResult();
        foreach ($monthly as $value) {
            $values[$value->id_detail_renstra]['monthlyBudget'][(int) $value->id_bulan] = $value->pagu;
        }
        foreach ($items as $item) {
            $value = $values[$item->id_detail_renstra] ?? [];
            $item->quarterTarget = $value['quarterTarget'] ?? [];
            $item->monthlyTarget = $value['monthlyTarget'] ?? [];
            $item->target = ($item->quarterTarget || $item->monthlyTarget) ? ($value['target'] ?? null) : null;
            $item->monthlyBudget = $value['monthlyBudget'] ?? [];
            $item->budget = $value['budget'] ?? ($item->monthlyBudget ? array_sum($item->monthlyBudget) : null);
        }
        return array_values(array_filter($items, static function ($item) {
            return $item->quarterTarget || $item->monthlyTarget || $item->budget !== null;
        }));
    }

    public static function readiness(array $matrix): array
    {
        $ready = ['rkt' => false, 'pagu' => false];
        foreach ($matrix as $item) {
            $ready['rkt'] = $ready['rkt'] || $item->quarterTarget || $item->monthlyTarget;
            $ready['pagu'] = $ready['pagu'] || $item->budget !== null;
        }
        return $ready;
    }
}
