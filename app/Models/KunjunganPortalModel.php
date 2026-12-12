<?php

namespace App\Models;

use CodeIgniter\Model;

class KunjunganPortalModel extends Model
{
    public const COOKIE = 'sakip_pengunjung';
    public const TIMEZONE = 'Asia/Makassar';
    protected $table = 'kunjungan_portal';

    public function available(): bool
    {
        return $this->db->tableExists($this->table);
    }

    public function record(\DateTimeImmutable $day, string $browser): void
    {
        $date = $day->format('Y-m-d');
        $this->db->query(
            'INSERT INTO kunjungan_portal (tanggal, penanda) VALUES (?, ?) ON DUPLICATE KEY UPDATE penanda = penanda',
            [$date, hash('sha256', $date . ':' . $browser)]
        );
    }

    public function totals(\DateTimeImmutable $day): array
    {
        $today = $day->format('Y-m-d');
        $counts = $this->db->query(
            'SELECT COUNT(CASE WHEN tanggal = ? THEN 1 END) AS hari_ini,
                    COUNT(CASE WHEN tanggal BETWEEN ? AND ? THEN 1 END) AS bulan_ini,
                    COUNT(*) AS total
             FROM kunjungan_portal',
            [$today, $day->format('Y-m-01'), $today]
        )->getRowArray();
        return array_map('intval', $counts);
    }

    public function firstYear(): ?int
    {
        $first = $this->db->table($this->table)->selectMin('tanggal')->get()->getRow('tanggal');
        return $first ? (int) substr($first, 0, 4) : null;
    }

    public function dailyTotals(\DateTimeImmutable $firstDay, \DateTimeImmutable $today): array
    {
        $end = min($firstDay->modify('last day of this month'), $today);
        if ($firstDay > $end) {
            return [];
        }
        $counts = array_fill(1, (int) $end->format('j'), 0);
        $rows = $this->db->table($this->table)->select('tanggal, COUNT(*) AS jumlah')
            ->where('tanggal >=', $firstDay->format('Y-m-d'))->where('tanggal <=', $end->format('Y-m-d'))
            ->groupBy('tanggal')->get()->getResult();
        foreach ($rows as $row) {
            $counts[(int) substr($row->tanggal, 8, 2)] = (int) $row->jumlah;
        }
        return $counts;
    }
}
