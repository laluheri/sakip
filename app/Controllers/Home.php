<?php

namespace App\Controllers;

use App\Models\KunjunganPortalModel;

class Home extends BaseController
{

    function __construct()
    {
        $this->client = \Config\Services::curlrequest();
        $this->cache = \Config\Services::cache();
    }

	public function index() {
        $renstraModel = new \App\Models\RenstraModel();
        $periods = array_values(array_filter($renstraModel->getRenstraPeriode(), static function ($period) {
            return (int) $period->periode_mulai > 0
                && (int) $period->periode_selesai >= (int) $period->periode_mulai;
        }));
        usort($periods, static function ($first, $second) {
            return (int) $second->periode_mulai <=> (int) $first->periode_mulai;
        });
        $activePeriods = array_values(array_filter($periods, static function ($period) {
            return (int) $period->is_aktif === 1;
        }));
        $selectedPeriod = $activePeriods[0] ?? $periods[0] ?? null;
        $requestedPeriod = $this->request->getGet('periode');
        foreach ($periods as $period) {
            if ((string) $period->id_renstra === $requestedPeriod) {
                $selectedPeriod = $period;
                break;
            }
        }

        $currentYear = (int) date('Y');
        $startYear = (int) ($selectedPeriod->periode_mulai ?? $currentYear);
        $endYear = (int) ($selectedPeriod->periode_selesai ?? $currentYear);
        $requestedYear = $this->request->getGet('tahun');
        $year = is_string($requestedYear) && ctype_digit($requestedYear)
            ? (int) $requestedYear : 0;
        if ($year < $startYear || $year > $endYear) {
            $year = max($startYear, min($currentYear, $endYear));
        }

        $periodId = $selectedPeriod->id_renstra ?? null;
        $baganUnits = $renstraModel->findUnit();
        $chart = $this->request->getGet('bagan');
        if ($chart !== null) {
            $unitId = $this->request->getGet('unit');
            if ($periodId && (string) $periodId === $requestedPeriod
                && in_array($chart, ['cascading', 'pohon'], true)) {
                foreach ($baganUnits as $unit) {
                    if ((string) $unit->id_unit === $unitId) {
                        return $this->response->setJSON(
                            (new \App\Models\BaganPublikModel())->nodes($chart, $periodId, $unit)
                        );
                    }
                }
            }
            return $this->response->setStatusCode(400)->setJSON([]);
        }
        $cacheKey = 'sakip_public_home_v2_'.$year.'_'.sha1((string) $periodId);
        $cached = $this->cache->get($cacheKey);
        $reports = new \App\Models\LaporanPublikModel();
        $documents = $reports->homeDocuments();
        $publicData = ['publicDocuments' => $documents, 'visitorStats' => $this->visitorStats()];
        $publicData['documentTypes'] = $reports->publicCategories();
        $publicData['baganUnits'] = $baganUnits;
        $db = \Config\Database::connect();
        $publicData['lheRanking'] = $db->tableExists('nilai_lhe')
            ? $db->table('nilai_lhe n')->select('u.keterangan AS unit, n.nilai')
                ->join('m_unit u', 'u.id_unit = n.id_unit')
                ->where('n.tahun', $year)->where('u.is_aktif', 1)
                ->whereIn('u.kategori', ['opd', 'kecamatan', 'kelurahan'])
                ->orderBy('n.nilai', 'DESC')->orderBy('u.keterangan')->orderBy('u.id_unit')
                ->limit(5)->get()->getResult()
            : [];
        if (is_array($cached)) {
            return view('landing', $cached + $publicData);
        }
        $data['periode'] = $activePeriods;
        $data['rankingPeriods'] = $periods;
        $data['rankingPeriodId'] = $periodId;
        $data['rankingYears'] = range($endYear, $startYear);
        $data['rankingYear'] = $year;
        $data['visi'] = $renstraModel->getRenstra(array(
            'is_aktif_renstra'=>'1',
            'is_rpjmd'=>'1',
            'kategori'=>VISI
        ));
        $data['misi'] = $renstraModel->getRenstra(array(
            'is_aktif_renstra'=>'1',
            'is_rpjmd'=>'1',
            'kategori'=>MISI
        ));

        $param['kategori_unit']='opd';
        $param['tahun'] = $year;
        $param['id_renstra'] = $periodId;
        if(isset($param['tahun']) && !empty($param['tahun'])) {
            $params = $param;
            $params['kategori']='SK';
            $kinerja = $renstraModel->getRataKinerja($params);

            $parami = $param;
            $parami['kategori']='PR';
            $inter =$renstraModel->getRataKinerja($parami);

            $paramim = $param;
            $paramim['kategori']='KG';
            $immediate =$renstraModel->getRataKinerja($paramim);

            $ultimate = $renstraModel->getRataKinerja($param);
            $outcome = $renstraModel->getRataOutcome($param);
            $data['rangking'] = $renstraModel->findUnit($param);
            foreach ($data['rangking'] as $key => $item) {
                $total_rata=0;
                $rata_kinerja = 0;
                $rata_outcome = 0;
                $rata_kas =0;
                $rata_fisik=0;
                $rata_ultimate=0;
                $rata_inter=0;
                $rata_immediate=0;

                if($ultimate){
                    foreach($ultimate as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_ultimate = $value->rata;
                        }
                    }
                }

                if($inter){
                    foreach($inter as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_inter = $value->rata;
                        }
                    }
                }

                if($immediate){
                    foreach($immediate as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_immediate = $value->rata;
                        }
                    }
                }

                if($outcome){
                    foreach($outcome as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_outcome = number_format($value->rata,2);
                        }
                    }
                }

                if($kinerja){
                    foreach($kinerja as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_kinerja = $value->rata;
                        }
                    }
                }

                $total_rata = ($rata_kinerja + $rata_kas + $rata_fisik + $rata_ultimate + $rata_inter + $rata_immediate)/4;
                $data['rangking'][$key]->total_rata = number_format($total_rata,2);
                $data['rangking'][$key]->rata_kinerja = $rata_kinerja;
                $data['rangking'][$key]->rata_ultimate = $rata_ultimate;
                $data['rangking'][$key]->rata_inter = $rata_inter;
                $data['rangking'][$key]->rata_immediate = $rata_immediate;
                $data['rangking'][$key]->rata_outcome = $rata_outcome;
                $data['rangking'][$key]->rata_kas = number_format($rata_kas, 2);
                $data['rangking'][$key]->rata_fisik = number_format($rata_fisik,2);
            }

            $data['rangkingSerapan'] = $renstraModel->getRealisasiAnggaranUnit($param['tahun'], 10);
        }
        else $data['rangking'] = $param;

        $this->cache->save($cacheKey, $data, 30);
        return view('landing', $data + $publicData);
	}

    private function visitorStats(): ?array
    {
        $model = new KunjunganPortalModel();
        if (!$model->available()) {
            return null;
        }
        $day = new \DateTimeImmutable('now', new \DateTimeZone(KunjunganPortalModel::TIMEZONE));
        if (strtolower($this->request->getMethod()) === 'get') {
            $cookie = KunjunganPortalModel::COOKIE;
            $browser = $this->request->getCookie(config('App')->cookiePrefix . $cookie);
            if (!is_string($browser) || !preg_match('/^[a-f0-9]{32}$/D', $browser)) {
                $browser = bin2hex(random_bytes(16));
                $this->response->setCookie([
                    'name' => $cookie,
                    'value' => $browser,
                    'expire' => 365 * 24 * 60 * 60,
                    'secure' => $this->request->isSecure(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            $model->record($day, $browser);
        }
        return $model->totals($day);
    }
}
