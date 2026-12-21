<?php

namespace App\Controllers\Module;
use App\Controllers\BaseController;
use App\Models\MasterModel;
use App\Models\NomenklaturModel;

class Master extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }
        $this->mastermodel = new MasterModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status' => 'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status' => 'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status' => false);
    }

    public function nomenklatur()
    {
        if (!\App\Filters\AksesInspektorat::canReadAll()) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }
        $query = $this->request->getGet();
        $types = NomenklaturModel::TYPES;
        $tag = is_string($query['tag'] ?? null) && isset($types[$query['tag']]) ? $query['tag'] : 'PR';
        $admin = (int) $_SESSION['user']->id_role === 1;
        $q = is_string($query['q'] ?? null) ? trim($query['q']) : '';
        $page = max(1, (int) ($query['page'] ?? 1));
        $model = new NomenklaturModel();
        $data = $model->listing($tag, $q, $page);
        $data += compact('types','tag','admin','q');
        $data['user'] = $_SESSION['user'];
        $data['notice'] = $this->session->getFlashdata('nom_notice');
        $data['form'] = $admin && isset($query['form']);
        if ($data['form']) {
            $this->addPlugins(self::$PLUGINS_SELECT2);
            $_SESSION['nom_token'] ??= bin2hex(random_bytes(32));
            $data['token'] = $_SESSION['nom_token'];
            $code = $query['form'];
            if (!is_string($code)) return $this->response->setStatusCode(400);
            $data['edit'] = $code === '' ? null : $model->item($tag,$code);
            if ($code !== '' && !$data['edit']) return $this->response->setStatusCode(404);
            $data['parents'] = $code === '' ? $model->parents($tag) : [];
            $data['old'] = $this->session->getFlashdata('nom_old') ?? [];
        }
        $this->show('module/nomenklatur', $data);
    }

    public function simpan_nomenklatur()
    {
        if ((int) $_SESSION['user']->id_role !== 1) return $this->response->setStatusCode(403);
        if (strtolower($this->request->getMethod()) !== 'post') return $this->response->setStatusCode(405);
        $post = $this->request->getPost();
        if (empty($_SESSION['nom_token']) || !is_string($post['token'] ?? null)
            || !hash_equals($_SESSION['nom_token'], $post['token'])) return $this->response->setStatusCode(403);
        $fields = array_intersect_key($post,array_flip(['tag','code','parent','kode_unsur','name','active','q','page']));
        if (array_filter($fields, 'is_array') || !isset(NomenklaturModel::TYPES[$fields['tag'] ?? ''])) {
            return $this->response->setStatusCode(400);
        }
        $params = array_intersect_key($fields,array_flip(['tag','q','page']));
        $items = [$fields];
        if (($fields['code'] ?? '') === '' && isset($post['rows'])) {
            if (!is_array($post['rows']) || !is_string($post['row_count'] ?? null)
                || (string)count($post['rows']) !== $post['row_count']) {
                return $this->response->setStatusCode(400)->setBody('Baris tidak lengkap. Kurangi jumlah baris dan coba lagi.');
            }
            $items = [];
            foreach ($post['rows'] as $row) {
                if (!is_array($row) || array_filter($row,'is_array')) return $this->response->setStatusCode(400);
                $item = array_intersect_key($row,array_flip(['kode_unsur','name','active']));
                $fields['rows'][] = $item;
                $items[] = $item + ['tag'=>$fields['tag'], 'parent'=>$fields['parent'] ?? ''];
            }
        }
        try {
            $codes = (new NomenklaturModel())->saveBatch($items);
            $params = ['tag'=>$fields['tag'], 'q'=>count($codes) === 1 ? $codes[0] : $fields['parent'].'.'];
            $notice = ['success', count($codes).' data berhasil disimpan. '.implode(', ', $codes)];
        } catch (\Throwable $e) {
            $params['form'] = $fields['code'] ?? '';
            $this->session->setFlashdata('nom_old', $fields);
            if (!($e instanceof \DomainException)) log_message('error', 'Nomenklatur: '.$e->getMessage());
            $notice = ['danger', $e instanceof \DomainException ? $e->getMessage() : 'Gagal menyimpan nomenklatur. Periksa kode dan coba kembali.'];
        }
        return redirect()->to(base_url('module/master/nomenklatur').'?'.http_build_query($params))->with('nom_notice',$notice);
    }

    // Data penandatangan dokumen per tahun, hanya dapat diubah administrator.
    public function pejabat()
    {
        if (!\App\Filters\AksesInspektorat::canReadAll()) return $this->response->setStatusCode(403)->setBody('Akses administrator diperlukan.');
        $model = new \App\Models\PejabatLaporanModel();
        $year = (int)($this->request->getGet('tahun') ?? date('Y'));
        if ($year < 2000 || $year > 2100) $year = (int)date('Y');
        $unitId = (string)($this->request->getGet('id_unit') ?? OPD);
        $units = $model->units($year);
        foreach ($units as $item) {
            $item->default_jabatan = $model->defaultJabatan($item);
            if ($item->nama === null && $year === (int)date('Y')) {
                $item->nama = (string)($item->nama_kepala ?? '');
                $item->nip = $item->id_unit === OPD ? '' : (string)($item->nip_kepala ?? '');
            }
        }
        $allowed = array_column($units, 'id_unit');
        if (!in_array($unitId, $allowed, true)) $unitId = OPD;
        $unit = $this->mastermodel->getMUnit(['id_unit'=>$unitId]);
        $data = ['tahun'=>$year,'unit'=>$unit,'pejabat'=>$model->forUnit($unit,$year),'units'=>$units,
            'user'=>$_SESSION['user'],'notice'=>$this->session->getFlashdata('pejabat_notice')];
        if (empty($_SESSION['pejabat_csrf'])) $_SESSION['pejabat_csrf'] = bin2hex(random_bytes(32));
        $data['token'] = $_SESSION['pejabat_csrf'];
        $this->show('module/pejabat/index', $data);
    }

    public function simpan_pejabat()
    {
        if ((int)$_SESSION['user']->id_role !== 1) return $this->response->setStatusCode(403)->setBody('Akses administrator diperlukan.');
        if (strtolower($this->request->getMethod()) !== 'post') return $this->response->setStatusCode(405);
        $data = $this->request->getPost();
        if (!isset($data['token']) || !is_string($data['token']) || empty($_SESSION['pejabat_csrf']) || !hash_equals($_SESSION['pejabat_csrf'],$data['token'])) return $this->response->setStatusCode(403)->setBody('Sesi form tidak valid.');
        foreach (['tahun','id_unit','nama','nip','jabatan'] as $key) if (!isset($data[$key]) || !is_string($data[$key])) return $this->response->setStatusCode(400)->setBody('Data tidak valid.');
        $year=(int)$data['tahun']; $id=$data['id_unit']; $nama=trim($data['nama']); $nip=trim($data['nip']); $jabatan=trim($data['jabatan']);
        $model=new \App\Models\PejabatLaporanModel();
        if ($year<2000 || $year>2100 || !in_array($id,array_column($model->units($year),'id_unit'),true)
            || $nama==='' || mb_strlen($nama)>150 || $jabatan==='' || mb_strlen($jabatan)>150 || mb_strlen($nip)>36) {
            return $this->response->setStatusCode(400)->setBody('Nama, jabatan, tahun atau unit tidak valid.');
        }
        $ok=$model->saveForUnit($year,$id,$nama,$id===OPD?'':$nip,$jabatan);
        $this->session->setFlashdata('pejabat_notice',$ok?'Data pejabat berhasil disimpan.':'Data pejabat gagal disimpan.');
        return redirect()->to('/module/master/pejabat?tahun='.$year.'&id_unit='.rawurlencode($id));
    }

    //region unit kerja
    public function unit($tag=null)
    {
        $data['user'] = $_SESSION['user'];
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/apps/unit/unit.js");
        $param['tag'] = (isset($tag) && $tag?$tag:'opd');
        $param['kategori_unit']=$param['tag'];
        $data['label']=((isset($tag) && $tag=='kab')?'Kabupaten/Kota':'Perangkat Daerah');
        $data['tag'] = $param['tag'];

        $this->show('module/unit/index', $data);
    }

    public function gridunit(){
        $param = $_REQUEST;
        if(!\App\Filters\AksesInspektorat::active() && !empty($_SESSION['user']->id_unit))  $param['id_unit'] = $_SESSION['user']->id_unit;
        if(isset($param['admin']) && $param['admin']) $param['id_unit']='';
        $data = $this->mastermodel->findMUnit($param);
        $count = count($data);
        return $this->response->setJSON(json_encode(array(
            "iTotalRecords" => $count,
            "aaData" => $data
        )));
    }

    function simpan_unit()
    {
        $data = $_REQUEST;
        $where = '';
        $data['is_aktif'] = (isset($_REQUEST['is_aktif']) ? $_REQUEST['is_aktif'] : 0);
        $data['keterangan'] = str_replace("'", "`", $data['keterangan']);
        if (isset($data['id_unit']) && !empty($data['id_unit'])) $where = array('id_unit' => $data['id_unit']);

//        if ($data['id_unit']) {
        if (isset($data['id_unit']) && !empty($data['id_unit'])){
            $data_unit = array( 'is_aktif' => $data['is_aktif'], 'keterangan'=>$data['keterangan']);
            $result = $this->mastermodel->updateMUnit( $data_unit, $where);
        } else {
            $data_unit = array(
                'id_unit' => $this->mastermodel->get_next_id("","m_unit", "id_unit", "P", "3"),
                'kode'=>trim($this->mastermodel->get_next_id("","m_unit", "kode", "", "2")),
                'kode_parent'=>'00',
                'id_parent'=>OPD,
                'kategori'=>'opd',
                'is_aktif' => $data['is_aktif'],
                'keterangan'=>$data['keterangan']
            );
            $result = $this->mastermodel->insertMUnit( $data_unit );
            $data['id_unit'] = $data_unit['id_unit'];
        }

           /*$data_unit = array(
                'keterangan' => $data['keterangan'], 'kode' => $data['kode'],
                'id_parent' => $data['id_parent'], 'kode_parent' => $data['kode_parent']);
            $result = $this->mastermodel->insertData('m_unit', $data_unit, $where);
            if ($result) echo json_encode($this->success);
            else echo json_encode($this->failed);*/
        if($result){
            if (isset($_REQUEST['id_unit']) && !empty($_REQUEST['id_unit'])) {
                $this->mastermodel->deleteData('m_unit_unsur', $where);
            }
            if (isset($data['kode_unsur']) && $data['kode_unsur']) {
                foreach ($data['kode_unsur'] as $value) {
                    $data_unsur['id_unit'] = $data['id_unit'];
                    $data_unsur['kode_unsur'] = $value;
                    $this->mastermodel->insertData('m_unit_unsur', $data_unsur);
                }
            }
            echo json_encode($this->success);
        } else {
            echo json_encode($this->failed);
        }
    }
    //endregion


    /** indikator */
    //region indikator
    public function indikator($tag=null)
    {
        $data['user'] = $_SESSION['user'];
        $this->addScript("assets/js/apps/indikator.js");
        $param['tag'] = (isset($tag) && $tag?$tag:'opd');
        $param['kategori_unit']='opd';
        if(!\App\Filters\AksesInspektorat::active() && !empty($_SESSION['user']->id_unit))  $param['id_unit'] = $_SESSION['user']->id_unit;
        $data['unit'] = $this->mastermodel->findMUnit($param);
        $data['tag'] = $param['tag'];
       // $data['indikator'] =$this->mastermodel->findMIndikator($param);

        $this->show('module/indikator/index', $data);
    }

    public function gridindikator()
    {
        $param = $_REQUEST;
        $data = $this->mastermodel->findMIndikator($param);
        $count = count($data);
        return $this->response->setJSON(json_encode(array(
            "iTotalRecords" => $count,
            "aaData" => $data
        )));
    }

    function simpan_indikator(){
        $data = $_REQUEST;

        if(empty($_REQUEST['id_indikator'])) {
            $row =  $this->mastermodel->generateid($data['id_aspek']);
            $data['id_indikator'] = $row['last_mr'];
        }

        $dataUpdate = array('nilai_maks'=>$data['nilai_maks']);
        $where = array('id_aspek'=>$data['id_aspek']);
        //$results= $this->mastermodel->updateMAspek($dataUpdate,$where);

        $data['is_aktif'] = (isset($_REQUEST['is_aktif'])?$_REQUEST['is_aktif']:0);
        $data['indikator'] = str_replace("'", "`",$data['indikator']);
        $dataInsert = array('id_indikator'=>$data['id_indikator'],
            'indikator'=>$data['indikator'],
            'bobot'=>$data['bobot'],
            'opd_pengampu'=>$data['opd_pengampu'],
            'id_opd'=>$data['id_opd'],
            'id_aspek'=>$data['id_aspek'],
            'is_aktif'=>$data['is_aktif']);

        $result = $this->mastermodel->insertMIndikator($dataInsert);
        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }
    //endregion

    //region user
    function users(){
        if (\App\Filters\AksesInspektorat::active()) {
            $data = ['user' => $_SESSION['user'], 'accounts' => \Config\Database::connect()
                ->table('coms_user a')->select('a.nama, u.keterangan, r.role, a.is_aktif')
                ->join('m_unit u','u.id_unit=a.id_unit','left')->join('coms_role r','r.id_role=a.id_role','left')
                ->orderBy('u.keterangan')->orderBy('a.nama')->get()->getResult()];
            return $this->show('module/users/pengawasan', $data);
        }
        if ((int) $_SESSION['user']->id_role !== 1) return $this->response->setStatusCode(403);
        if (!$this->session->get('token_akun_kepala_daerah')) {
            $this->session->set('token_akun_kepala_daerah', bin2hex(random_bytes(32)));
        }
        $data['user'] = $_SESSION['user'];
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/apps/users/users.js");
        $data['unit'] = $this->mastermodel->findMUnit();
        $this->show('module/users/index', $data);
    }

    public function gridusers()
    {
        if ((int) $_SESSION['user']->id_role !== 1) return $this->response->setStatusCode(403);
        $data = $this->mastermodel->findMUsers();
        foreach ($data as $user) {
            if (in_array((int) $user->id_role, [\App\Filters\AksesKepalaDaerah::ROLE, \App\Models\ValidasiRenstraOpdModel::ROLE, \App\Filters\AksesInspektorat::ROLE], true)) {
                unset($user->password);
            }
        }
        $count = count($data);
        return $this->response->setJSON(json_encode(array(
            "iTotalRecords" => $count,
            "aaData" => $data
        )));
    }

    function simpan_users(){
        if ((int) $_SESSION['user']->id_role !== 1 || strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(403);
        }
        $data = $_REQUEST;
        $role = (int) ($data['id_role'] ?? 0);
        if (in_array($role, [\App\Filters\AksesKepalaDaerah::ROLE, \App\Models\ValidasiRenstraOpdModel::ROLE, \App\Filters\AksesInspektorat::ROLE], true)) {
            return $this->simpanAkunPimpinan($role);
        }
        unset($data['token_akun_kepala_daerah']);

        //if(empty($_REQUEST['id_unit'])) $data['id_unit'] = $this->microtime();

        //$data['id_user'] = $this->getLogin()->id;
        $data['is_aktif'] = (isset($_REQUEST['is_aktif'])?$_REQUEST['is_aktif']:0);
        $data['nama'] = str_replace("'", "`",$data['nama']);
        $data["password"] = $this->generateHash($_REQUEST["password"]);
        $where = array('id_user'=>$data['id_user']);
        if(isset($_REQUEST['id_user']) && !empty($_REQUEST['id_user']))  $result = $this->mastermodel->updateMUsers($data,$where);
        else $result = $this->mastermodel->insertMUsers($data);

        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    function update_users(){
        if ((int) $_SESSION['user']->id_role !== 1) return $this->response->setStatusCode(403);
        $data = $_REQUEST;
        $data["password"] = $this->generateHash($_REQUEST["password"]);
        $where = array('id_user'=>$data['id_user']);
        $datau = array('password'=>$data['password'], 'username'=>$data['username']);
        $result = $this->mastermodel->updateMUsers($datau,$where);

        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    private function simpanAkunPimpinan(int $role)
    {
        $token = $this->request->getPost('token_akun_kepala_daerah');
        $expected = $this->session->get('token_akun_kepala_daerah');
        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Muat ulang halaman Users lalu coba kembali.']);
        }
        $username = $this->request->getPost('username');
        $name = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $id = $this->request->getPost('id_user');
        if (!is_string($id) || ($id !== '' && !ctype_digit($id))
            || !is_string($username) || trim($username) === '' || mb_strlen($username) > 50
            || !is_string($name) || trim($name) === '' || mb_strlen($name) > 100
            || !is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50
            || !is_string($password) || ($id === '' && $password === '') || strlen($password) > 72) {
            return $this->response->setJSON(['status' => false, 'message' => 'Periksa nama, username, email, dan kata sandi akun.']);
        }
        $db = \Config\Database::connect();
        $isOpd = $role === \App\Models\ValidasiRenstraOpdModel::ROLE;
        $inspector = $role === \App\Filters\AksesInspektorat::ROLE;
        $label = $inspector ? 'Inspektorat' : ($isOpd ? 'Pimpinan OPD' : 'Kepala Daerah');
        if (!$db->table('coms_role')->where('id_role', $role)->where('role', $label)->countAllResults()) {
            return $this->response->setJSON(['status' => false, 'message' => 'Peran ' . $label . ' belum tersedia.']);
        }
        $unit = $isOpd ? $this->request->getPost('id_unit') : null;
        if ($inspector) {
            $office = $db->table('m_unit')->where(['kode' => '23', 'is_aktif' => 1, 'kategori' => 'opd'])
                ->like('keterangan', 'Inspektorat')->get()->getResult();
            if (count($office) !== 1) {
                return $this->response->setJSON(['status' => false, 'message' => 'Periksa unit Inspektorat kode 23.']);
            }
            $unit = $office[0]->id_unit;
        }
        if ($isOpd && (!is_string($unit) || $unit === '' || !$db->table('m_unit')
            ->where(['id_unit' => $unit, 'is_aktif' => 1])
            ->whereIn('kategori', ['opd', 'kecamatan', 'kelurahan'])->countAllResults())) {
            return $this->response->setJSON(['status' => false, 'message' => 'Pilih satu perangkat daerah aktif untuk akun Pimpinan OPD.']);
        }
        $duplicate = $db->table('coms_user')->where('username', trim($username));
        if ($id !== '') {
            $duplicate->where('id_user !=', $id);
        }
        if ($duplicate->countAllResults()) {
            return $this->response->setJSON(['status' => false, 'message' => 'Username sudah digunakan.']);
        }
        $data = [
            'username' => trim($username), 'nama' => trim($name), 'email' => $email,
            'id_role' => $role, 'id_unit' => $unit, 'is_aktif' => $this->request->getPost('is_aktif') === '1' ? 1 : 0,
        ];
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }
        $users = $db->table('coms_user');
        $saved = $id === '' ? $users->insert($data) : $users->where('id_user', $id)->update($data);
        return $this->response->setJSON($saved ? $this->success : $this->failed);
    }

    private function generateHash($password)
    {
        if (defined("CRYPT_BLOWFISH") && CRYPT_BLOWFISH) {
            $salt = '$2y$11$' . substr(md5(uniqid(rand(), true)), 0, 22);
            return crypt($password, $salt);
        }
    }
    //endregion

    //region setting
    function setting(){
        $data['user'] = $_SESSION['user'];
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/apps/setting.js");
        $data['tag']='renstra';
        $data['setting'] = $this->mastermodel->findSettingRenstra($data);
        $param['tag']='kinerja';
        $data['settingkinerja'] = $this->mastermodel->findSettingRenstra($param);
        $this->show('module/setting', $data);
    }

    function simpan_setting_renstra(){
        $data = $_REQUEST;
        $result = $this->mastermodel->updateSettingRenstra($data);
        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }
    //endregion

    //region satuan
    public function satuan($tag=null)
    {
        $data['user'] = $_SESSION['user'];
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addScript("assets/apps/satuan/satuan.js");
        $param['tag'] = (isset($tag) && $tag?$tag:'opd');
        $param['kategori_unit']=$param['tag'];
        $data['label']=((isset($tag) && $tag=='kab')?'Kabupaten/Kota':'Perangkat Daerah');
        $data['tag'] = $param['tag'];

        $this->show('module/satuan/index', $data);
    }

    public function gridsatuan(){
        $param = $_REQUEST;
        if(!\App\Filters\AksesInspektorat::active() && !empty($_SESSION['user']->id_unit))  $param['id_unit'] = $_SESSION['user']->id_unit;
        if(isset($param['admin']) && $param['admin']) $param['id_unit']='';

        $data = $this->mastermodel->getSatuan($param);
        $count = count($data);
        return $this->response->setJSON(json_encode(array(
            "iTotalRecords" => $count,
            "aaData" => $data
        )));
    }

    function simpan_satuan()
    {
        $data = $_REQUEST;
        $data['is_aktif'] = (isset($_REQUEST['is_aktif']) ? $_REQUEST['is_aktif'] : 0);
        $satuanLama = !empty($data['satuan_lama']) ? $data['satuan_lama'] : $data['satuan'];
        unset($data['satuan_lama']);
        $satuan = $this->mastermodel->getSatuan(array("satuan"=>$satuanLama));
        if(empty($satuan)){
            $result = $this->mastermodel->insertData('m_satuan', $data);
        }else{
            $result = $this->mastermodel->updateMSatuan($data, array("satuan"=>$satuan->satuan));
        }
        if($result){
            echo json_encode($this->success);
        } else {
            echo json_encode($this->failed);
        }
    }
    //endregion
}
