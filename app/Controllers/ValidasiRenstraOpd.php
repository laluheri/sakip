<?php

namespace App\Controllers;

use App\Models\ValidasiRenstraOpdModel as Validation;
use Config\Services;

class ValidasiRenstraOpd extends BaseController
{
    public function index()
    {
        if ($denied = $this->access([2, 3, Validation::ROLE, \App\Filters\AksesInspektorat::ROLE])) {
            return $denied;
        }
        $user = session()->get('user');
        [$unit, $auditUnits] = $this->validationScope($user);
        $periods = $unit ? $this->periods($unit->id_unit) : [];
        $requested = $this->request->getGet('periode');
        $period = (is_string($requested) ? ($periods[$requested] ?? null) : null) ?? (reset($periods) ?: null);
        $year = $period ? $this->yearForPeriod($this->request->getGet('tahun'), $period) : null;
        $model = new Validation();
        $matrix = $period ? $model->matrix($period->id_renstra, $unit->id_unit, $year) : [];
        $data = [
            'auditUnits' => $auditUnits, 'user' => $user, 'unit' => $unit, 'periods' => $periods, 'period' => $period,
            'reviewer' => (int) $user->id_role === Validation::ROLE,
            'validation' => $period ? $model->status($period->id_renstra, $unit->id_unit, $year) : null,
            'year' => $year,
            'matrix' => $matrix,
            'readiness' => Validation::readiness($matrix),
        ];
        $this->addStyle('assets/css/validasi-renstra.css');
        $this->show('sakip/validasi_renstra_opd', $data);
    }

    public function ajukan()
    {
        if ($denied = $this->access(Validation::OPERATORS)) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);
        $user = session()->get('user');
        $unit = $this->unit($user);
        $period = $this->request->getPost('periode');
        $selected = $unit && is_string($period) ? ($this->periods($unit->id_unit)[$period] ?? null) : null;
        if (!$selected) {
            return $this->response->setStatusCode(403)->setBody('Renstra ini tidak tersedia untuk OPD akun Anda.');
        }
        $year = $this->submissionYear($selected);
        if ($year === null) {
            return $this->response->setStatusCode(400)->setBody('Tahun perencanaan tidak valid.');
        }
        $saved = (new Validation())->submit($period, $unit->id_unit, $year, (int) $user->id_user);
        return $this->result($period, $year, $saved, 'Rencana Tahunan dan Pagu Anggaran diajukan kepada Pimpinan OPD.');
    }

    public function putuskan()
    {
        if ($denied = $this->access([Validation::ROLE])) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);
        $user = session()->get('user');
        $unit = $this->unit($user);
        $period = $this->request->getPost('periode');
        $revision = $this->request->getPost('revisi');
        $decision = $this->request->getPost('keputusan');
        $note = $this->request->getPost('catatan');
        $selected = $unit && is_string($period) ? ($this->periods($unit->id_unit)[$period] ?? null) : null;
        if (!$selected) {
            return $this->response->setStatusCode(403)->setBody('Renstra ini tidak tersedia untuk OPD akun Anda.');
        }
        $year = $this->submissionYear($selected);
        if ($year === null) {
            return $this->response->setStatusCode(400)->setBody('Tahun perencanaan tidak valid.');
        }
        if (!is_string($revision) || !ctype_digit($revision)
            || !in_array($decision, ['disetujui', 'dikembalikan', 'buka_revisi'], true)
            || !is_string($note) || mb_strlen($note) > 2000 || ($decision !== 'disetujui' && trim($note) === '')) {
            return redirect()->to($this->location($period, $year))->withCookies()->withInput()
                ->with('validasi_error', 'Isi alasan untuk mengembalikan atau membuka revisi perencanaan. Catatan maksimal 2.000 karakter.');
        }
        $model = new Validation();
        if ($decision === 'buka_revisi') {
            $saved = $model->reopen($period, $unit->id_unit, $year, (int) $revision, (int) $user->id_user, $note);
            return $this->result($period, $year, $saved, 'Perencanaan tahunan dibuka untuk revisi.');
        }
        $saved = $model->decide($period, $unit->id_unit, $year, (int) $revision, (int) $user->id_user, $decision, trim($note));
        return $this->result($period, $year, $saved, $decision === 'disetujui' ? 'Rencana Tahunan dan Pagu Anggaran disetujui dan dikunci.' : 'Perencanaan tahunan dikembalikan kepada operator.');
    }

    private function unit(object $user): ?object
    {
        return (new Validation())->assignedUnit($user);
    }

    private function periods(string $unit): array
    {
        return (new Validation())->periods($unit);
    }

    private function access(array $roles = [2, 3, Validation::ROLE])
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        return in_array((int) ($user->id_role ?? 0), $roles, true) ? null
            : $this->response->setStatusCode(403)->setBody('Akses validasi Renstra OPD dibatasi.');
    }

    private function yearForPeriod($requested, object $period): int
    {
        $start = (int) $period->periode_mulai;
        $end = (int) $period->periode_selesai;
        $year = is_string($requested) && preg_match('/^\d{4}$/D', $requested) ? (int) $requested : 0;
        return $year >= $start && $year <= $end ? $year : max($start, min((int) date('Y'), $end));
    }

    private function submissionYear(object $period): ?int
    {
        $requested = $this->request->getPost('tahun');
        $year = $this->yearForPeriod($requested, $period);
        return (string) $year === $requested ? $year : null;
    }

    private function location(string $period, int $year): string
    {
        return base_url('validasi-renstra') . '?' . http_build_query(['periode' => $period, 'tahun' => $year]);
    }

    private function result(string $period, int $year, bool $saved, string $message)
    {
        return redirect()->to($this->location($period, $year))->withCookies()->with(
            $saved ? 'validasi_success' : 'validasi_error',
            $saved ? $message : 'Status sudah berubah atau Rencana Tahunan dan Pagu Anggaran belum terisi untuk tahun ini.'
        );
    }
}
