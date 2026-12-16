<?php

namespace App\Controllers;

use App\Models\ValidasiRealisasiModel;
use App\Models\ValidasiRenstraOpdModel as Planning;
use Config\Services;

class ValidasiRealisasi extends BaseController
{
    public function index()
    {
        if ($denied = $this->access(array_merge(Planning::OPERATORS, [Planning::ROLE, \App\Filters\AksesInspektorat::ROLE]))) {
            return $denied;
        }
        $user = session()->get('user');
        [$unit, $auditUnits] = $this->validationScope($user);
        $periods = $unit ? (new Planning())->periods($unit->id_unit) : [];
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Makassar'));
        $currentYear = (int) $today->format('Y');
        $periodId = $this->request->getGet('periode');
        $period = is_string($periodId) ? ($periods[$periodId] ?? null) : null;
        if (!$period) {
            foreach ($periods as $candidate) {
                if ($currentYear >= (int) $candidate->periode_mulai && $currentYear <= (int) $candidate->periode_selesai) {
                    $period = $candidate;
                    break;
                }
            }
        }
        $period = $period ?? (reset($periods) ?: null);
        $year = $period ? ($this->integer($this->request->getGet('tahun'), (int) $period->periode_mulai, (int) $period->periode_selesai)
            ?? max((int) $period->periode_mulai, min($currentYear, (int) $period->periode_selesai))) : null;
        $month = $this->integer($this->request->getGet('bulan'), 1, 12) ?? (int) $today->format('n');
        $model = new ValidasiRealisasiModel();
        $scope = $period ? $this->scope($period->id_renstra, $unit->id_unit, $year, $month) : null;
        $figures = $scope ? $model->figures($scope) : [];
        $validation = $scope ? $model->status($scope) : null;
        $changed = $validation && $validation->versi_data !== $model::version($figures);
        $reviewer = (int) $user->id_role === Planning::ROLE;
        $data = compact('auditUnits', 'user', 'unit', 'periods', 'period', 'year', 'month', 'figures', 'validation', 'changed', 'reviewer');
        $this->show('sakip/validasi_realisasi', $data);
    }

    public function ajukan()
    {
        return $this->write(false);
    }

    public function putuskan()
    {
        return $this->write(true);
    }

    private function write(bool $review)
    {
        if ($denied = $this->access($review ? [Planning::ROLE] : Planning::OPERATORS)) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);
        $user = session()->get('user');
        [$unit, $periods] = $this->assignment($user);
        $periodId = $this->request->getPost('periode');
        $period = is_string($periodId) ? ($periods[$periodId] ?? null) : null;
        $year = $period ? $this->integer($this->request->getPost('tahun'), (int) $period->periode_mulai, (int) $period->periode_selesai) : null;
        $month = $this->integer($this->request->getPost('bulan'), 1, 12);
        if (!$unit || !$period || $year === null || $month === null) {
            return $this->response->setStatusCode(400)->setBody('Periode, tahun, atau bulan realisasi tidak valid untuk OPD Anda.');
        }

        $return = redirect()->to(base_url('validasi-realisasi') . '?' . http_build_query([
            'periode' => $periodId, 'tahun' => $year, 'bulan' => $month,
        ]))->withCookies();
        $scope = $this->scope($periodId, $unit->id_unit, $year, $month);
        $model = new ValidasiRealisasiModel();
        $figures = $model->figures($scope);
        if (!$review) {
            return $model->submit($scope, (int) $user->id_user, $figures)
                ? $return->with('realisasi_success', 'Realisasi diajukan kepada Pimpinan OPD.')
                : $return->with('realisasi_error', 'Belum ada realisasi untuk diajukan, atau data ini sudah diajukan.');
        }

        $decision = $this->request->getPost('keputusan');
        $note = $this->request->getPost('catatan');
        $revision = $this->integer($this->request->getPost('revisi'), 1, 4294967295);
        if (!$revision || !in_array($decision, ['disetujui', 'dikembalikan'], true)
            || !is_string($note) || mb_strlen($note) > 2000 || ($decision === 'dikembalikan' && trim($note) === '')) {
            return $return->withInput()->with('realisasi_error', 'Catatan wajib saat mengembalikan realisasi dan maksimal 2.000 karakter.');
        }
        if (!$model->decide($scope, $revision, (int) $user->id_user, $decision, trim($note), $figures)) {
            return $return->with('realisasi_error', 'Status atau data telah berubah. Periksa kembali pengajuan terbaru.');
        }
        return $return->with('realisasi_success', $decision === 'disetujui' ? 'Realisasi disetujui.' : 'Realisasi dikembalikan kepada operator.');
    }

    private function assignment(object $user): array
    {
        $model = new Planning();
        $unit = $model->assignedUnit($user);
        return [$unit, $unit ? $model->periods($unit->id_unit) : []];
    }

    private function scope(string $period, string $unit, int $year, int $month): array
    {
        return ['id_renstra' => $period, 'id_unit' => $unit, 'tahun' => $year, 'bulan' => $month];
    }

    private function integer($value, int $min, int $max): ?int
    {
        return is_string($value) && ctype_digit($value) && (int) $value >= $min && (int) $value <= $max
            ? (int) $value : null;
    }

    private function access(array $roles)
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        return in_array((int) $user->id_role, $roles, true) ? null
            : $this->response->setStatusCode(403)->setBody('Akses Validasi Realisasi dibatasi.');
    }
}
