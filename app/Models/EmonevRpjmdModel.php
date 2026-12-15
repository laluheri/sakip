<?php

namespace App\Models;

use CodeIgniter\Model;

class EmonevRpjmdModel extends Model
{
    public function report(string $period, int $year, int $quarter, ?string $unitId = null): array
    {
        $isRenstra = $unitId !== null;
        $query = $this->db->table('renstra_detail d')
            ->select('d.id_detail_renstra AS id, d.id_parent, d.id_rpjmd, d.is_rpjmd, d.kategori, d.uraian,
                d.satuan, d.is_min, d.konsolidasi, u.keterangan AS unit, u.kategori AS kategori_unit')
            ->join('m_unit u', 'u.id_unit = d.id_unit')
            ->where('d.id_renstra', $period)->where('d.is_aktif', 1)
            ->whereIn('d.kategori', ['TJ', 'IT', 'SS', 'IK', 'PR', 'IP', 'KG', 'SK', 'IG', 'IS']);
        if ($isRenstra) {
            $query->where('d.id_unit', $unitId)->where('u.is_aktif', 1);
        }
        $details = $query
            ->orderBy('u.kategori', 'DESC')->orderBy('u.keterangan')->orderBy('d.kode_urut')->orderBy('d.urut')
            ->get()->getResult();

        $byId = array_column($details, null, 'id');
        $children = [];
        $linkedGoals = [];
        foreach ($details as $detail) {
            $children[$detail->id_parent][] = $detail;
            $reference = $byId[$detail->id_rpjmd ?? ''] ?? null;
            if ($reference && $reference->kategori_unit === 'pemda' && (int) $reference->is_rpjmd === 1) {
                $goalId = $detail->kategori === 'IT' ? $detail->id_parent : $detail->id;
                $linkedGoals[$goalId] = true;
            }
        }

        $rows = [];
        $indicatorIds = [];
        $budgetIds = [];
        foreach ($details as $detail) {
            if ($isRenstra) {
                if (!in_array($detail->kategori, ['TJ', 'SS', 'PR', 'KG', 'SK'], true)) {
                    continue;
                }
            } else {
                $isRegional = $detail->kategori_unit === 'pemda' && (int) $detail->is_rpjmd === 1
                    && in_array($detail->kategori, ['TJ', 'SS'], true);
                $goal = $byId[$detail->id_parent] ?? null;
                $isProgram = $detail->kategori === 'PR'
                    && ((int) $detail->is_rpjmd === 1 || isset($linkedGoals[$goal->id_parent ?? '']));
                if (!$isRegional && !$isProgram) {
                    continue;
                }
            }
            $indicators = [];
            $subactivities = [];
            foreach ($children[$detail->id] ?? [] as $child) {
                if (in_array($child->kategori, ['IT', 'IK', 'IP', 'IG', 'IS'], true)) {
                    $indicators[] = $child;
                    $indicatorIds[] = $child->id;
                }
                if ($isRenstra && $child->kategori === 'SK') {
                    $subactivities[] = $child->id;
                }
                if ($child->kategori === 'KG') {
                    foreach ($children[$child->id] ?? [] as $subactivity) {
                        if ($subactivity->kategori === 'SK') {
                            $subactivities[] = $subactivity->id;
                        }
                    }
                }
            }
            $budgetIds[] = $detail->id;
            foreach ($subactivities as $subactivityId) {
                $budgetIds[] = $subactivityId;
            }
            $rows[] = ['detail' => $detail, 'indicators' => $indicators, 'subactivities' => $subactivities];
        }
        $performance = $this->performance($indicatorIds, $year, $quarter, $isRenstra);
        $budgets = $this->budgets($budgetIds, $period, $year, $quarter);
        foreach ($rows as &$row) {
            $row['budget'] = $this->rollUpBudget($budgets, $row['subactivities'], $row['detail']->id);
            foreach ($row['indicators'] as $indicator) {
                $metrics = $performance[$indicator->id] ?? [];
                $indicator->quarter = $metrics['quarter'] ?? [];
                if (!isset($indicator->quarter['actual']) && isset($metrics['months'])) {
                    $months = $metrics['months'];
                    switch ($indicator->konsolidasi) {
                        case 'last':
                            $indicator->quarter['actual'] = end($months);
                            break;
                        case 'avg':
                            $indicator->quarter['actual'] = array_sum($months) / count($months);
                            break;
                        case 'sum':
                            $indicator->quarter['actual'] = array_sum($months);
                            break;
                    }
                }
                $indicator->annual = $metrics['annual'] ?? [];
            }
        }
        unset($row);
        return $rows;
    }

    private function performance(array $ids, int $year, int $quarter, bool $isRenstra): array
    {
        if (!$ids) {
            return [];
        }

        $records = $this->db->table('renstra_kinerja k')
            ->select('k.id_detail_renstra, k.id_semester, k.target_renstra, k.target_rpjmd, k.realisasi_renstra, k.catatan_realisasi')
            ->whereIn('k.id_detail_renstra', $ids)->where('k.tahun', $year)->where('k.bulan', null)
            ->groupStart()->where('k.id_semester', $quarter)->orWhere('k.id_semester', null)->groupEnd()
            ->orderBy('k.last_update')->orderBy('k.id_kinerja_renstra')->get()->getResult();
        $metrics = [];
        foreach ($records as $record) {
            $annual = $record->id_semester === null;
            $metrics[$record->id_detail_renstra][$annual ? 'annual' : 'quarter'] = [
                'target' => $annual && !$isRenstra ? ($record->target_rpjmd ?? $record->target_renstra) : $record->target_renstra,
                'actual' => $record->realisasi_renstra,
                'note' => $record->catatan_realisasi,
            ];
        }
        $months = $this->db->table('renstra_kinerja_bulan b')
            ->select('k.id_detail_renstra, b.realisasi_bulan')
            ->join('renstra_kinerja k', 'k.id_kinerja_renstra = b.id_kinerja_renstra')
            ->whereIn('k.id_detail_renstra', $ids)->where('k.tahun', $year)->where('k.id_semester', null)
            ->where('b.id_bulan >=', 3 * $quarter - 2)->where('b.id_bulan <=', 3 * $quarter)
            ->where('b.realisasi_bulan IS NOT NULL')->orderBy('b.id_bulan')->get()->getResult();
        foreach ($months as $month) {
            $metrics[$month->id_detail_renstra]['months'][] = (float) $month->realisasi_bulan;
        }

        if ($quarter === 4) {
            $annualRows = $this->db->table('vw_renstra_kinerja')
                ->select('id_detail_renstra, realisasi_renstra')
                ->whereIn('id_detail_renstra', $ids)->where('tahun', $year)->where('id_semester', null)
                ->where('bulan', null)->orderBy('last_update')->orderBy('id_kinerja_renstra')->get()->getResult();
            foreach ($annualRows as $annual) {
                if ($annual->realisasi_renstra !== null) {
                    $metrics[$annual->id_detail_renstra]['annual']['actual'] = $annual->realisasi_renstra;
                }
            }
        }
        return $metrics;
    }

    private function budgets(array $ids, string $period, int $year, int $quarter): array
    {
        if (!$ids) {
            return [];
        }

        $budget = [];
        $records = $this->db->table('renstra_anggaran')
            ->select('id_detail_renstra, id_semester, SUM(target_renstra) AS pagu, SUM(realisasi_renstra) AS realisasi')
            ->whereIn('id_detail_renstra', $ids)->where('tahun', $year)->where('bulan', null)
            ->groupStart()->where('id_semester', $quarter)->orWhere('id_semester', null)->groupEnd()
            ->groupBy('id_detail_renstra, id_semester')->get()->getResult();
        foreach ($records as $record) {
            $scope = $record->id_semester === null ? 'annual' : 'quarter';
            $budget[$record->id_detail_renstra][$scope] = ['target' => $record->pagu, 'actual' => $record->realisasi];
        }
        $months = $this->db->table('vw_renstra_anggaran')
            ->select('id_detail_renstra, id_semester, SUM(target_bulan) AS pagu, SUM(realisasi_bulan) AS realisasi')
            ->whereIn('id_detail_renstra', $ids)->where('id_renstra', $period)->where('tahun', $year)
            ->whereIn('id_semester', $quarter === 4 ? [1, 2, 3, 4] : [$quarter])
            ->groupBy('id_detail_renstra, id_semester')->get()->getResult();
        $annualMonthly = [];
        foreach ($months as $month) {
            $id = $month->id_detail_renstra;
            foreach (['target' => $month->pagu, 'actual' => $month->realisasi] as $key => $amount) {
                if ($amount === null) {
                    continue;
                }
                if ((int) $month->id_semester === $quarter) {
                    $budget[$id]['quarter'][$key] = $budget[$id]['quarter'][$key] ?? $amount;
                }
                $annualMonthly[$id][$key] = ($annualMonthly[$id][$key] ?? 0) + $amount;
            }
        }
        if ($quarter === 4) {
            foreach ($annualMonthly as $id => $amounts) {
                foreach ($amounts as $key => $amount) {
                    $budget[$id]['annual'][$key] = $budget[$id]['annual'][$key] ?? $amount;
                }
            }
        }
        return $budget;
    }

    private function rollUpBudget(array $budgets, array $subactivities, string $detailId): array
    {
        $total = [];
        foreach ($subactivities as $id) {
            foreach ($budgets[$id] ?? [] as $scope => $amounts) {
                foreach ($amounts as $key => $amount) {
                    if ($amount !== null) {
                        $total[$scope][$key] = ($total[$scope][$key] ?? 0) + $amount;
                    }
                }
            }
        }
        foreach ($budgets[$detailId] ?? [] as $scope => $amounts) {
            foreach ($amounts as $key => $amount) {
                $total[$scope][$key] = $total[$scope][$key] ?? $amount;
            }
        }
        return $total;
    }
}
