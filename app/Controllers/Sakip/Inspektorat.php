<?php

namespace App\Controllers\Sakip;

use App\Controllers\BaseController;
use App\Models\LkeAkipModel;
use App\Models\RenstraDokumenModel;
use App\Models\RenstraModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Config\Services;
use InvalidArgumentException;

class Inspektorat extends BaseController
{
    private const STATUSES = [
        'sesuai' => 'Sesuai',
        'perlu_perbaikan' => 'Perlu perbaikan',
    ];

    public function index()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }

        $db = Database::connect();
        $unitId = $this->request->getGet('unit');
        $unitId = is_string($unitId) ? $unitId : '';
        $status = $this->request->getGet('status');
        $status = is_string($status) ? $status : '';
        $ready = $db->tableExists('evaluasi_inspektorat');
        $rows = $this->planning($db);
        if ($ready) {
            $rows->select('e.status, e.catatan, e.evaluasi_terakhir')
                ->join('evaluasi_inspektorat e', 'e.id_detail_renstra = d.id_detail_renstra', 'left');
            if ($status === 'belum') {
                $rows->where('e.status', null);
            } elseif (isset(self::STATUSES[$status])) {
                $rows->where('e.status', $status);
            }
        }
        if ($unitId !== '') {
            $rows->where('u.id_unit', $unitId);
        }

        $data = [
            'user' => session()->get('user'),
            'units' => (new RenstraModel())->findUnit(['kategori_unit' => 'opd']),
            'unitId' => $unitId,
            'status' => $status,
            'statuses' => self::STATUSES,
            'ready' => $ready,
            'rows' => $rows->orderBy('u.keterangan')->orderBy('k.urut')->orderBy('d.urut')->get()->getResult(),
        ];
        $this->addPlugins(self::$PLUGINS_DATATABLE);
        $this->show('sakip/evaluasi_input_opd', $data);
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
        $return = redirect()->to(base_url('sakip/inspektorat'))->withCookies();
        $id = $this->request->getPost('id_detail_renstra');
        $status = $this->request->getPost('status');
        $note = $this->request->getPost('catatan');
        if (!is_string($id) || !is_string($status) || !isset(self::STATUSES[$status])
            || !is_string($note) || mb_strlen($note) > 2000
            || ($status === 'perlu_perbaikan' && trim($note) === '')) {
            return $return->with('inspektorat_error', 'Pilih status yang valid. Catatan wajib untuk perbaikan dan maksimal 2.000 karakter.');
        }

        $db = Database::connect();
        if (!$db->tableExists('evaluasi_inspektorat')) {
            return $return->with('inspektorat_error', 'Penyimpanan evaluasi belum tersedia.');
        }
        if (!$this->planning($db)->where('d.id_detail_renstra', $id)->countAllResults()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $saved = $db->query(
            'INSERT INTO evaluasi_inspektorat (id_detail_renstra, status, catatan, id_user, evaluasi_terakhir)
             VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE
             status = VALUES(status), catatan = VALUES(catatan), id_user = VALUES(id_user),
             evaluasi_terakhir = VALUES(evaluasi_terakhir)',
            [$id, $status, trim($note), session()->get('user')->id_user, date('Y-m-d H:i:s')]
        );

        return $saved
            ? $return->with('inspektorat_success', 'Evaluasi berhasil disimpan.')
            : $return->with('inspektorat_error', 'Evaluasi gagal disimpan.');
    }

    public function dokumen()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }

        $category = Database::connect()->table('m_kategori_dokumen')
            ->where('kategori_dokumen', 'LHE AKIP')->where('is_aktif', 1)->get()->getRow();
        $data = [
            'user' => session()->get('user'),
            'units' => $this->lkeUnits(),
            'token' => $this->documentToken(),
            'documents' => $category ? (new RenstraDokumenModel())->getDokumen([
                'id_kategori_dokumen' => $category->id_kategori_dokumen,
                'is_aktif' => 1,
            ]) : [],
        ];
        $this->show('sakip/dokumen_lhe_akip', $data);
    }

    private function documentToken(): string
    {
        if (!session()->has('inspektorat_doc_token')) {
            session()->set('inspektorat_doc_token', bin2hex(random_bytes(32)));
        }
        return session()->get('inspektorat_doc_token');
    }

    public function simpanDokumen()
    {
        if ($denied = $this->checkAccess()) return $denied;
        $post = $this->request->getPost();
        if (strtolower($this->request->getMethod()) !== 'post' || !is_string($post['token'] ?? null)
            || !hash_equals($this->documentToken(), $post['token'])) {
            return $this->response->setStatusCode(403);
        }
        $db = Database::connect();
        $category = $db->table('m_kategori_dokumen')->where(['kategori_dokumen' => 'LHE AKIP', 'is_aktif' => 1])->get()->getRow();
        $id = $post['id'] ?? '';
        $action = $post['aksi'] ?? '';
        if (!$category || !is_string($id) || !in_array($action, ['simpan', 'hapus'], true)) {
            return $this->response->setStatusCode(400);
        }
        $key = ['id_dokumen' => $id, 'id_kategori_dokumen' => $category->id_kategori_dokumen, 'is_aktif' => 1];
        $table = $db->table('renstra_dokumen');
        if (($id !== '' || $action === 'hapus') && ($id === '' || !$table->where($key)->countAllResults())) {
            return $this->response->setStatusCode(403);
        }
        $back = redirect()->to(base_url('sakip/inspektorat/dokumen'));
        $data = ['user_id' => session()->get('user')->id_user, 'last_update' => date('Y-m-d H:i:s')];
        if ($action === 'hapus') {
            $data['is_aktif'] = 2;
        } else {
            $unit = $post['unit'] ?? null;
            $year = $this->lkeYear($post['tahun'] ?? null);
            $title = is_string($post['judul'] ?? null) ? trim($post['judul']) : '';
            if (!is_string($unit) || !in_array($unit, array_column($this->lkeUnits(), 'id_unit'), true)
                || !$year || $title === '' || mb_strlen($title) > 100) {
                return $back->with('doc_error', 'Periksa perangkat daerah, tahun dan judul.');
            }
            $data += ['id_unit' => $unit, 'tahun' => $year, 'judul_dokumen' => $title];
            $file = $this->request->getFile('berkas');
            if ($id === '' || ($file && $file->getError() !== UPLOAD_ERR_NO_FILE)) {
                if (!$file || !$file->isValid() || $file->getMimeType() !== 'application/pdf'
                    || file_get_contents($file->getTempName(), false, null, 0, 5) !== '%PDF-') {
                    return $back->with('doc_error', 'Unggah dokumen LHE dalam format PDF.');
                }
                $dir = 'uploads/dokumen/' . date('Y/m') . '/';
                $name = bin2hex(random_bytes(16)) . '.pdf';
                $file->move(FCPATH . $dir, $name);
                $data['path_dokumen'] = $dir . $name;
            }
        }
        if ($id === '') {
            $key['id_dokumen'] = (string) $this->microtime();
            $ok = $table->insert($data + $key);
        } else {
            $ok = $table->where($key)->update($data);
        }
        return $ok ? $back->with('doc_ok', 'Perubahan dokumen LHE berhasil disimpan.')
                   : $back->with('doc_error', 'Perubahan gagal disimpan.');
    }

    public function nilaiLhe()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        $year = $this->lkeYear($this->request->getGet('tahun')) ?? (int) date('Y');
        $db = Database::connect();
        $ready = $db->tableExists('nilai_lhe');
        $nilai = $ready ? array_column($db->table('nilai_lhe')->where('tahun', $year)->get()->getResult(), null, 'id_unit') : [];
        $scores = [];
        if ($db->tableExists('lke_akip')) {
            $rows = $db->table('lke_akip')->select('id_unit, lembar')->where('tahun', $year)->get()->getResult();
            foreach ($rows as $row) {
                $sheet = json_decode($row->lembar, true);
                $scores[$row->id_unit] = LkeAkipModel::scores($sheet['ratings'] ?? []);
            }
        }
        // Bind this form to the admin session even on local HTTP with secure cookies.
        if (!session()->has('lhe_csrf')) {
            session()->set('lhe_csrf', bin2hex(random_bytes(32)));
        }
        $data = [
            'lheToken' => session()->get('lhe_csrf'),
            'user' => session()->get('user'),
            'units' => $this->lkeUnits(),
            'year' => $year,
            'scores' => $scores,
            'ready' => $ready,
            'nilai' => $nilai,
        ];
        $this->show('sakip/nilai_lhe', $data);
    }

    public function simpanNilaiLhe()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        $expected = session()->get('lhe_csrf');
        $token = $this->request->getPost('lhe_csrf');
        if (!is_string($expected) || !is_string($token) || !hash_equals($expected, $token)) {
            $year = $this->lkeYear($this->request->getPost('tahun')) ?? (int) date('Y');
            return redirect()->to(base_url('sakip/inspektorat/nilai-lhe') . '?tahun=' . $year)
                ->with('lhe_error', 'Formulir kedaluwarsa. Nilai belum disimpan. Silakan isi kembali.');
        }
        $unit = $this->request->getPost('unit');
        $year = $this->lkeYear($this->request->getPost('tahun'));
        $version = $this->request->getPost('versi');
        $units = array_column($this->lkeUnits(), null, 'id_unit');
        if (!is_string($unit) || !isset($units[$unit]) || !$year || !is_string($version)
            || !ctype_digit($version) || (float) $version >= 4294967295) {
            return $this->response->setStatusCode(400)->setBody('OPD, tahun, atau versi tidak valid.');
        }
        $back = redirect()->to(base_url('sakip/inspektorat/nilai-lhe') . '?tahun=' . $year)->withCookies();
        $value = $this->request->getPost('nilai');
        if (!is_string($value) || !preg_match('/^[0-9]{1,3}([.,][0-9]{1,2})?$/D', $value)
            || (float) str_replace(',', '.', $value) > 100) {
            return $back->with('lhe_error', 'Masukkan nilai 0 sampai 100 dengan maksimal dua angka desimal.');
        }
        $db = Database::connect();
        if (!$db->tableExists('nilai_lhe')) {
            return $back->with('lhe_error', 'Penyimpanan nilai belum tersedia.');
        }
        $data = [
            'nilai' => str_replace(',', '.', $value),
            'id_user' => session()->get('user')->id_user,
            'diperbarui' => date('Y-m-d H:i:s'),
            'versi' => (int) $version + 1,
        ];
        $key = ['id_unit' => $unit, 'tahun' => $year];
        $table = $db->table('nilai_lhe');
        if ((int) $version === 0) {
            $db->query('INSERT INTO nilai_lhe (id_unit, tahun, nilai, id_user, diperbarui) VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE versi = versi', [$unit, $year, $data['nilai'], $data['id_user'], $data['diperbarui']]);
        } else {
            $table->where($key + ['versi' => (int) $version])->update($data);
        }
        return $db->affectedRows() === 1
            ? $back->with('lhe_success', 'Nilai ' . $units[$unit]->unit . ' tahun ' . $year . ' berhasil disimpan.')
            : $back->with('lhe_error', 'Nilai sudah berubah. Periksa nilai terbaru sebelum menyimpan ulang.');
    }

    public function lke()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }

        $units = array_column($this->lkeUnits(), null, 'id_unit');
        $unitId = $this->request->getGet('unit');
        $unit = is_string($unitId) ? ($units[$unitId] ?? null) : null;
        $year = $this->lkeYear($this->request->getGet('tahun')) ?? (int) date('Y');
        $ready = Database::connect()->tableExists('lke_akip');
        $model = new LkeAkipModel();
        $sheet = $ready && $unit ? $model->sheet($unit->id_unit, $year) : null;
        $previous = $ready && $unit ? $model->sheet($unit->id_unit, $year - 1) : null;
        $data = [
            'user' => session()->get('user'),
            'units' => $units,
            'unit' => $unit,
            'year' => $year,
            'ready' => $ready,
            'sheet' => $sheet,
            'previous' => $previous,
            'scores' => LkeAkipModel::scores($sheet['lembar']['ratings'] ?? []),
        ];
        $this->show('sakip/lke_akip', $data);
    }

    public function simpanLke()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);

        $unit = $this->request->getPost('unit');
        $year = $this->lkeYear($this->request->getPost('tahun'));
        $version = $this->request->getPost('versi');
        $units = array_column($this->lkeUnits(), null, 'id_unit');
        if (!is_string($unit) || !isset($units[$unit]) || $year === null
            || !is_string($version) || !ctype_digit($version) || (float) $version >= 4294967295) {
            return $this->response->setStatusCode(400)->setBody('OPD, tahun, atau versi LKE tidak valid.');
        }
        $return = redirect()->to(base_url('sakip/inspektorat/lke') . '?' . http_build_query(['unit' => $unit, 'tahun' => $year]))->withCookies();
        if (!Database::connect()->tableExists('lke_akip')) {
            return $return->with('lke_error', 'Penyimpanan LKE belum tersedia.');
        }

        $ratings = $this->request->getPost('ratings');
        $recommendations = $this->request->getPost('recommendations') ?? [];
        try {
            if (!is_array($ratings) || !is_array($recommendations)) {
                throw new InvalidArgumentException('Isian lembar tidak valid.');
            }
            $sheet = LkeAkipModel::validateSheet($ratings, $recommendations);
        } catch (InvalidArgumentException $error) {
            return $return->withInput()->with('lke_error', $error->getMessage());
        }
        $saved = (new LkeAkipModel())->saveSheet($unit, $year, (int) $version, $sheet, (string) session()->get('user')->id_user);

        return $saved
            ? $return->with('lke_success', 'LKE AKIP berhasil disimpan.')
            : $return->with('lke_error', 'Versi LKE sudah berubah. Periksa isian terbaru sebelum menyimpan ulang.');
    }

    private function checkAccess()
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        if (!\App\Filters\AksesInspektorat::canReadAll()) {
            return $this->response->setStatusCode(403)->setBody('Akses evaluasi inspektorat memerlukan akun Admin atau Inspektorat.');
        }
        return null;
    }

    private function planning($db)
    {
        return $db->table('renstra_detail d')
            ->select('d.id_detail_renstra, d.uraian, u.keterangan AS opd, k.uraian AS jenis')
            ->join('renstra r', 'r.id_renstra = d.id_renstra')
            ->join('m_unit u', 'u.id_unit = d.id_unit')
            ->join('m_kategori_renstra k', 'k.kategori = d.kategori')
            ->where('r.is_aktif', 1)->where('d.is_aktif', 1)->where('u.is_aktif', 1)
            ->whereIn('u.kategori', ['opd', 'kecamatan', 'kelurahan'])
            ->where('d.kategori', 'PR');
    }

    private function lkeUnits(): array
    {
        return (new RenstraModel())->findUnit(['kategori_unit' => 'opd']);
    }

    private function lkeYear($value): ?int
    {
        return is_string($value) && preg_match('/^[0-9]{4}$/D', $value)
            && (int) $value >= 2000 && (int) $value <= (int) date('Y') ? (int) $value : null;
    }
}
