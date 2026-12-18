<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class LkeAkipModel extends Model
{
    public const COMPONENTS = [
        'perencanaan' => ['Perencanaan Kinerja', [6, 9, 15], [
            'Dokumen perencanaan kinerja tersedia.',
            'Perencanaan berorientasi hasil, memakai indikator SMART, dan menyelaraskan kinerja antarjenjang dan lintas bidang.',
            'Perencanaan digunakan untuk mencapai hasil secara berkelanjutan.',
        ]],
        'pengukuran' => ['Pengukuran Kinerja', [6, 9, 15], [
            'Pengukuran kinerja telah dilakukan.',
            'Pengukuran dilakukan berjenjang dan berkelanjutan untuk mencapai kinerja yang efektif dan efisien.',
            'Hasil pengukuran digunakan untuk penghargaan, sanksi, dan penyesuaian strategi.',
        ]],
        'pelaporan' => ['Pelaporan Kinerja', [3, 4.5, 7.5], [
            'Laporan yang menggambarkan kinerja tersedia.',
            'Laporan menggambarkan capaian, penyebab keberhasilan atau kegagalan, dan upaya perbaikan.',
            'Laporan digunakan untuk menyesuaikan strategi dan kebijakan kinerja berikutnya.',
        ]],
        'evaluasi' => ['Evaluasi Akuntabilitas Kinerja Internal', [5, 7.5, 12.5], [
            'Evaluasi AKIP internal telah dilaksanakan.',
            'Evaluasi internal dilakukan secara berkualitas dengan sumber daya yang memadai.',
            'Evaluasi internal mendorong perbaikan penerapan SAKIP serta efektivitas dan efisiensi kinerja.',
        ]],
    ];
    public const GRADES = ['AA' => 100, 'A' => 90, 'BB' => 80, 'B' => 70, 'CC' => 60, 'C' => 50, 'D' => 30, 'E' => 0];
    public const QUALITIES = ['Keberadaan', 'Kualitas', 'Pemanfaatan'];
    public const STATUSES = ['belum' => 'Belum ditindaklanjuti', 'proses' => 'Dalam proses', 'selesai' => 'Selesai'];
    public const MAX_RECOMMENDATIONS = 30;

    protected $table = 'lke_akip';

    public function sheet(string $unit, int $year): ?array
    {
        $row = $this->db->table($this->table)->where(['id_unit' => $unit, 'tahun' => $year])->get()->getRowArray();
        if ($row) {
            $row['lembar'] = json_decode($row['lembar'], true, 512, JSON_THROW_ON_ERROR);
        }
        return $row;
    }

    public function saveSheet(string $unit, int $year, int $version, array $sheet, string $user): bool
    {
        $payload = [
            'lembar' => json_encode($sheet, JSON_THROW_ON_ERROR),
            'id_user' => $user,
            'diperbarui' => date('Y-m-d H:i:s'),
            'versi' => $version + 1,
        ];
        if ($version === 0) {
            $this->db->query(
                'INSERT INTO lke_akip (id_unit, tahun, lembar, id_user, diperbarui, versi) VALUES (?, ?, ?, ?, ?, 1)
                 ON DUPLICATE KEY UPDATE versi = versi',
                [$unit, $year, $payload['lembar'], $user, $payload['diperbarui']]
            );
        } else {
            $this->db->table($this->table)->where(['id_unit' => $unit, 'tahun' => $year, 'versi' => $version])->update($payload);
        }
        return $this->db->affectedRows() === 1;
    }

    public static function validateSheet(array $ratings, array $recommendations): array
    {
        $clean = ['ratings' => [], 'recommendations' => []];
        foreach (self::COMPONENTS as $id => [$label, $weights]) {
            foreach ($weights as $index => $weight) {
                $rating = $ratings[$id][$index] ?? [];
                if (!is_array($rating)) {
                    throw new InvalidArgumentException('Isian penilaian tidak valid.');
                }
                $grade = self::field($rating, 'grade', 2);
                $note = self::field($rating, 'note', 2000);
                $evidence = self::field($rating, 'evidence', 4000);
                if ($grade !== '' && (!isset(self::GRADES[$grade]) || $note === '' || $evidence === '')) {
                    throw new InvalidArgumentException($label . ' · ' . self::QUALITIES[$index]
                        . ' memerlukan nilai yang valid, catatan, dan bukti dukung. Jika belum ada bukti, jelaskan hasil pemeriksaannya.');
                }
                $clean['ratings'][$id][$index] = ['grade' => $grade, 'note' => $note, 'evidence' => $evidence];
            }
        }
        if (count($recommendations) > self::MAX_RECOMMENDATIONS) {
            throw new InvalidArgumentException('Maksimal ' . self::MAX_RECOMMENDATIONS . ' rekomendasi per lembar.');
        }
        foreach ($recommendations as $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Isian rekomendasi tidak valid.');
            }
            $action = self::field($row, 'action', 2000);
            $owner = self::field($row, 'owner', 160);
            $due = self::field($row, 'due', 10);
            $status = self::field($row, 'status', 12) ?: 'belum';
            $progress = self::field($row, 'progress', 2000);
            $evidence = self::field($row, 'evidence', 4000);
            if ($action === '' && $owner === '' && $due === '' && $status === 'belum' && $progress === '' && $evidence === '') {
                continue;
            }
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $due);
            if ($action === '' || $owner === '' || !$date || $date->format('Y-m-d') !== $due || !isset(self::STATUSES[$status])) {
                throw new InvalidArgumentException('Setiap rekomendasi memerlukan uraian, penanggung jawab, tenggat dan status yang valid.');
            }
            if ($status === 'selesai' && ($progress === '' || $evidence === '')) {
                throw new InvalidArgumentException('Rekomendasi selesai memerlukan hasil tindak lanjut dan bukti dukung.');
            }
            $clean['recommendations'][] = compact('action', 'owner', 'due', 'status', 'progress', 'evidence');
        }
        return $clean;
    }

    // Batas atas inklusif, diurutkan dari nilai terendah.
    public const FINAL_GRADES = [
        'D'  => [30, 'Sangat Kurang'],
        'C'  => [50, 'Kurang'],
        'CC' => [60, 'Cukup'],
        'B'  => [70, 'Baik'],
        'BB' => [80, 'Sangat Baik'],
        'A'  => [90, 'Memuaskan'],
        'AA' => [100, 'Sangat Memuaskan'],
    ];

    public static function finalGrade(?float $score): ?string
    {
        if ($score === null || $score < 0) return null;
        foreach (self::FINAL_GRADES as $grade => [$maximum]) {
            if ($score <= $maximum) return $grade;
        }
        return null;
    }

    public static function scores(array $ratings): array
    {
        $components = [];
        $complete = true;
        foreach (self::COMPONENTS as $id => [, $weights]) {
            $sum = 0;
            foreach ($weights as $index => $weight) {
                $grade = $ratings[$id][$index]['grade'] ?? '';
                if (!is_string($grade) || !isset(self::GRADES[$grade])) {
                    $complete = false;
                    continue;
                }
                $sum += $weight * self::GRADES[$grade] / 100;
            }
            $components[$id] = round($sum, 2);
        }
        $total = $complete ? round(array_sum($components), 2) : null;
        $predicate = self::finalGrade($total);
        return compact('components', 'total', 'predicate');
    }

    private static function field(array $input, string $key, int $limit): string
    {
        $value = $input[$key] ?? '';
        if (!is_string($value) || mb_strlen($value) > $limit || strpos($value, "\0") !== false) {
            throw new InvalidArgumentException('Isian tidak valid atau melebihi batas panjang.');
        }
        return trim($value);
    }
}
