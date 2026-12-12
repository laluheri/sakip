<?php

namespace App\Controllers;

use App\Filters\AksesKepalaDaerah;
use App\Models\RenstraModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Config\Services;

class CatatanKepalaDaerah extends BaseController
{
    public function index()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        $units = array_column((new RenstraModel())->findUnit(), null, 'id_unit');
        $unit = $this->request->getGet('unit');
        $unit = is_string($unit) && isset($units[$unit]) ? $unit : '';
        $year = $this->number($this->request->getGet('tahun'), 2000, 9999) ?? (int) date('Y');
        $month = $this->number($this->request->getGet('bulan'), 1, 12) ?? (int) date('n');
        $rows = $unit === '' ? [] : $this->monthlyRows($unit, $year, $month)
            ->select('b.id_detail_renstra, b.id_kinerja_renstra, b.realisasi_bulan, b.catatan_bulan,
                b.pendorong_bulan, b.penghambat_bulan, d.uraian, d.satuan, r.periode_mulai, r.periode_selesai')
            ->join('renstra r', 'r.id_renstra = d.id_renstra')
            ->orderBy('r.periode_mulai', 'DESC')->orderBy('d.kode_urut')->orderBy('d.urut')->get()->getResult();
        $data = ['user' => session()->get('user')] + compact('units', 'unit', 'year', 'month', 'rows');
        $this->show('sakip/catatan_kepala_daerah', $data);
    }

    public function simpan()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);
        $unit = $this->request->getPost('unit');
        $year = $this->number($this->request->getPost('tahun'), 2000, 9999);
        $month = $this->number($this->request->getPost('bulan'), 1, 12);
        $indicator = $this->request->getPost('indikator');
        $performance = $this->request->getPost('kinerja');
        $note = $this->request->getPost('catatan');
        if (!is_string($unit) || $unit === '' || !$year || !$month || !is_string($indicator) || $indicator === ''
            || !is_string($performance) || $performance === '' || !is_string($note) || mb_strlen($note) > 2000) {
            return $this->response->setStatusCode(400)->setBody('Pilihan data atau catatan realisasi tidak valid.');
        }

        $key = ['id_detail_renstra' => $indicator, 'id_kinerja_renstra' => $performance, 'id_bulan' => $month];
        if (!$this->monthlyRows($unit, $year, $month)
            ->where('b.id_detail_renstra', $indicator)->where('b.id_kinerja_renstra', $performance)->countAllResults()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $saved = Database::connect()->table('renstra_kinerja_bulan')->where($key)->update(['catatan_bulan' => trim($note)]);
        $url = base_url('kepala-daerah/catatan') . '?' . http_build_query(['unit' => $unit, 'tahun' => $year, 'bulan' => $month]);
        return redirect()->to($url)->withCookies()->with(
            $saved ? 'catatan_success' : 'catatan_error',
            $saved ? 'Catatan Kepala Daerah disimpan.' : 'Catatan gagal disimpan.'
        );
    }

    private function monthlyRows(string $unit, int $year, int $month)
    {
        return Database::connect()->table('renstra_kinerja_bulan b')
            ->join('renstra_kinerja k', 'k.id_kinerja_renstra = b.id_kinerja_renstra AND k.id_detail_renstra = b.id_detail_renstra')
            ->join('renstra_detail d', 'd.id_detail_renstra = b.id_detail_renstra')
            ->where('d.id_unit', $unit)->where('d.is_aktif', 1)->where('k.tahun', $year)->where('b.id_bulan', $month);
    }

    private function number($value, int $min, int $max): ?int
    {
        if (!is_string($value) || !ctype_digit($value) || (int) $value < $min || (int) $value > $max) {
            return null;
        }
        return (int) $value;
    }

    private function checkAccess()
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        if (!in_array((int) ($user->id_role ?? 0), [1, AksesKepalaDaerah::ROLE], true)) {
            return $this->response->setStatusCode(403)->setBody('Akses Catatan Kepala Daerah dibatasi.');
        }
        return null;
    }
}
