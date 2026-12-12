<?php

namespace App\Controllers\Sakip;

use App\Controllers\BaseController;
use App\Models\EmonevRpjmdModel;
use App\Models\RenstraModel;

class EmonevRpjmd extends BaseController
{
    public function index()
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        if ((int) ($user->id_role ?? 0) !== 1) {
            return $this->response->setStatusCode(403)->setBody('Akses E-Monev RPJMD memerlukan akun admin SAKIP.');
        }

        $periods = array_filter((new RenstraModel())->getRenstraPeriode(), static function ($period) {
            return (int) $period->periode_mulai > 0 && (int) $period->periode_selesai >= (int) $period->periode_mulai;
        });
        usort($periods, static function ($first, $second) {
            return (int) $second->is_aktif <=> (int) $first->is_aktif
                ?: (int) $second->periode_mulai <=> (int) $first->periode_mulai;
        });
        $period = $periods[0] ?? null;
        $requestedPeriod = $this->request->getGet('periode');
        foreach ($periods as $candidate) {
            if ((string) $candidate->id_renstra === $requestedPeriod) {
                $period = $candidate;
                break;
            }
        }
        $currentYear = (int) date('Y');
        $years = $period ? range((int) $period->periode_selesai, (int) $period->periode_mulai) : [];
        $requestedYear = $this->request->getGet('tahun');
        $year = is_string($requestedYear) && ctype_digit($requestedYear) ? (int) $requestedYear : 0;
        if ($period && !in_array($year, $years, true)) {
            $year = max((int) $period->periode_mulai, min($currentYear, (int) $period->periode_selesai));
        }
        $requestedQuarter = $this->request->getGet('triwulan');
        $quarter = in_array($requestedQuarter, ['1', '2', '3', '4'], true)
            ? (int) $requestedQuarter : (int) ceil((int) date('n') / 3);

        $data = [
            'user' => $user,
            'periods' => $periods,
            'period' => $period,
            'years' => $years,
            'year' => $year,
            'quarter' => $quarter,
            'rows' => $period ? (new EmonevRpjmdModel())->report($period->id_renstra, $year, $quarter) : [],
        ];
        $this->show('sakip/emonev_rpjmd', $data);
    }
}
