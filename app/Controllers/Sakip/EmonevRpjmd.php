<?php

namespace App\Controllers\Sakip;

use App\Controllers\BaseController;
use App\Models\EmonevRpjmdModel;
use App\Models\RenstraModel;

class EmonevRpjmd extends BaseController
{
    public function index()
    {
        return $this->showReport(false);
    }

    public function renstra()
    {
        return $this->showReport(true);
    }

    private function showReport(bool $isRenstra)
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        if (!\App\Filters\AksesInspektorat::canReadAll()) {
            return $this->response->setStatusCode(403)->setBody('Akses E-Monev memerlukan akun admin SAKIP.');
        }

        $plans = new RenstraModel();
        $periods = array_filter($plans->getRenstraPeriode(), static function ($period) {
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

        $units = $isRenstra ? $plans->findUnit(['kategori_unit' => 'opd']) : [];
        $unitId = null;
        if ($isRenstra) {
            $this->addPlugins(self::$PLUGINS_SELECT2);
            $requestedUnit = $this->request->getGet('unit');
            foreach ($units as $unit) {
                if ((string) $unit->id_unit === $requestedUnit) {
                    $unitId = $requestedUnit;
                    break;
                }
            }
        }
        $data = [
            'isRenstra' => $isRenstra,
            'units' => $units,
            'unitId' => $unitId,
            'user' => $user,
            'periods' => $periods,
            'period' => $period,
            'years' => $years,
            'year' => $year,
            'quarter' => $quarter,
            'rows' => $period && (!$isRenstra || $unitId !== null)
                ? (new EmonevRpjmdModel())->report($period->id_renstra, $year, $quarter, $unitId) : [],
        ];
        $this->show('sakip/emonev_rpjmd', $data);
    }
}
