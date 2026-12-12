<?php
namespace App\Controllers\Renstra;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Rencana extends BaseController
{

    private $kategori_renstra;
    private $renstra_aktif;
    public function __construct()
    {
        $this->session = \Config\Services::session();
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }

        $this->kategori_renstra = PROGRAM;
        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status'=>'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status'=>'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status'=>false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if(empty($this->renstra_aktif)){
            // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));
            return redirect()->to(site_url('renstra/visi'));
        }else{
            $this->renstra_aktif = $this->renstra_aktif[0];
        }

    }


    function index ($kategori=null, $kategori_indikator=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        switch ($kategori){
            case 'TJ':
                $data['lkategori']='Tujuan';
                $data['lpkategori']='MISI';
                $kategori_parent = MISI;
                break;
            case 'PR': $data['lkategori']='Program'; $data['lpkategori']='Sasaran';$kategori_parent = SASARAN;$kategori_ik_parent = INDIKATOR_KINERJA;break;
            case 'SS': $data['lkategori']='Sasaran'; $data['lpkategori']='Tujuan';$kategori_parent = TUJUAN;$kategori_ik_parent = INDIKATOR_TUJUAN;break;
            case 'KG': $data['lkategori']='Kegiatan'; $data['lpkategori']='Program';$kategori_parent = PROGRAM;$kategori_ik_parent = INDIKATOR_PROGRAM;break;
            case 'SK': $data['lkategori']='Sub Kegiatan'; $data['lpkategori']='Kegiatan';$kategori_parent = KEGIATAN;$kategori_ik_parent = INDIKATOR_KEGIATAN;break;
        }

        switch ($kategori_indikator){
            case 'IT': $data['lkategori_indikator']='Indikator Tujuan';break;
            case 'IP': $data['lkategori_indikator']='Indikator Program';break;
            case 'IK': $data['lkategori_indikator']='Indikator Sasaran';break;
            case 'IG': $data['lkategori_indikator']='Indikator Kegiatan';break;
            case 'IS': $data['lkategori_indikator']='Indikator Sub Kegiatan';break;
        }

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();

        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['tujuan'] = $this->renstramodel->getRenstra(array('kategori' => TUJUAN, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));

        $data['sasaran'] = $this->renstramodel->getRenstra(array('kategori' => $kategori_parent, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['ik'] = $this->renstramodel->getRenstra(array('kategori' => $kategori_ik_parent, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['satuan'] = $this->renstramodel->getSatuan(array("is_aktif"=>"1"));

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;


        $this->addScript("assets/apps/renstra/rencana.js");
        $this->show('renstra/rencana', $data);
    }

    function grid () {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;

        $data = $this->renstramodel->getRenstra($param);
        foreach ($data as $key=>$item){
            if(isset($_REQUEST['show_indikator']) && $_REQUEST['show_indikator'] == 'true') {
                $data[$key]->indikator = $this->renstramodel->getRenstra(array('kategori' => $_REQUEST['kategori_indikator'], "id_unit" => $_REQUEST['id_unit'], "id_parent" => $item->id_detail_renstra, 'with_unit_pj'=>1, 'with_pj'=>1));
                foreach ($data[$key]->indikator as $keyIndikator => $indikator) {
                    $data[$key]->indikator[$keyIndikator]->kinerja = $this->renstramodel->getRenstraKinerja(array("id_detail_renstra" => $indikator->id_detail_renstra, "kategori" => $_REQUEST['kategori_indikator']));
                }
            }else if(isset($_REQUEST['show_anggaran']) && $_REQUEST['show_anggaran'] == 'true'){
                $data[$key]->anggaran = $this->renstramodel->getRenstraAnggaran(array("id_detail_renstra" => $item->id_detail_renstra));
            }
        }
        return $this->response->setJSON(json_encode(array(
            "data" => $data
        )));
    }

    function save(){
        if (empty($_REQUEST) || empty($_REQUEST['uraian']) || empty($_REQUEST['urut']) || empty($_REQUEST['id_renstra']) || empty($_REQUEST['id_parent'])  ) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : $_SESSION['user']->id_daerah);
        $data = array (
            'id_renstra'=>$_REQUEST['id_renstra'],
            'kategori' => $_REQUEST['kategori'],
            'id_unit'=>$_REQUEST['id_unit'],
            'id_daerah'=>$id_daerah,
            'id_parent'=>$_REQUEST['id_parent'],
            'id_ik'=>$_REQUEST['id_ik'],
            'is_aktif'=>isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' ? "1" : "0",
            'urut'=>$_REQUEST['urut'],
            'uraian'=>$_REQUEST['uraian'],
            'definisi_operasional'=>$_REQUEST['definisi_operasional'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );

        $where = null;
        if (!empty($_REQUEST['id_detail_renstra'])) {
            $data['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $where = array("id_detail_renstra"=>$_REQUEST['id_detail_renstra']);
        }
        else {
            $data['id_detail_renstra'] = $this->renstramodel->get_next_id("smartgov", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $_REQUEST['id_unit'] . "_" . $id_daerah . "_" . $_REQUEST['kategori'] . "_", 2);
        }

        $result = $this->renstramodel->insertData('renstra_detail', $data, $where);

        if(isset($_REQUEST['is_aktif_periode'])){
            $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $data['id_detail_renstra']));
            for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                $dataPeriode = array(
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "tahun"=>$tahun,
                    "is_aktif"=>isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                );
                $this->renstramodel->insertData('renstra_detail_periode', $dataPeriode,'');
            }
        }

        $this->renstramodel->deleteData('renstra_penanggungjawab_unit', array('id_detail_renstra' => $data['id_detail_renstra']));
        if(isset($_REQUEST['id_unit_pj'])){
            foreach ($_REQUEST['id_unit_pj'] as $key) {
                $id_unit = explode('#',$key);
                $id = $id_unit[0].$_REQUEST['id_daerah_pj'].'_'.$_REQUEST['id_detail_renstra'];
                $dataPeriode = array(
                    'id_penanggungjawab'=>$id,
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "id_unit"=>$id_unit[0],
                    "unit"=>$id_unit[1],
                    'id_renstra'=>$_REQUEST['id_renstra'],
                    "id_daerah"=>$_REQUEST['id_daerah_pj'],
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_penanggungjawab_unit', $dataPeriode,'');
            }
        }

        $this->renstramodel->deleteData('renstra_penanggungjawab', array('id_detail_renstra' => $data['id_detail_renstra']));
        if(isset($_REQUEST['penanggung_jawab'])){
            $i=0;
            foreach ($_POST['penanggung_jawab'] as $key) {
                $i++;
                $id_pegawai = explode('#',$key);
                $id = $id_pegawai[0].'_'.$_REQUEST['id_detail_renstra'];
                $dataPeriode = array(
                    'id_penanggungjawab'=>$id,
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "id_pegawai"=>$id_pegawai[0],
                    "pegawai"=>$id_pegawai[1],
                    "id_unit"=>$id_pegawai[3],
                    "id_daerah"=>$id_pegawai[4],
                    "jabatan"=>$id_pegawai[2],
                    "urut"=>$i,
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_penanggungjawab', $dataPeriode,'');
            }
        }

        //endregion
        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }

    }
//region indikator
    function saveindikator(){
        if (empty($_REQUEST) || empty($_REQUEST['uraian']) || empty($_REQUEST['urut']) || empty($_REQUEST['id_renstra']) || empty($_REQUEST['id_parent'])  ) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : $_SESSION['user']->id_daerah);
        $data = array (
            'id_renstra'=>$_REQUEST['id_renstra'],
            'kategori' => $_REQUEST['kategori'],
            'is_rpjmd'=>($_REQUEST['id_unit']==OPD?1:0),
            'id_unit'=>$_REQUEST['id_unit'],
            'id_daerah'=>$id_daerah,
            'id_parent'=>$_REQUEST['id_parent'],
            'id_ik'=>$_REQUEST['id_ik'],
            'is_aktif'=>isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' ? "1" : "0",
            'urut'=>$_REQUEST['urut'],
            'uraian'=>$_REQUEST['uraian'],
            'satuan'=>$_REQUEST['satuan'],
            'cara_pengukuran'=>$_REQUEST['cara_pengukuran'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $where = null;
        if (!empty($_REQUEST['id_detail_renstra'])) {
            $data['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $where = array("id_detail_renstra"=>$_REQUEST['id_detail_renstra']);
        }
        else {
            $data['id_detail_renstra'] = $this->renstramodel->get_next_id("smartgov", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $_REQUEST['id_unit'] . "_" . $id_daerah . "_" . $_REQUEST['kategori'] . "_", 2);
        }

        $result = $this->renstramodel->insertData('renstra_detail', $data, $where);

        foreach ($_REQUEST['target'] as $tahun=>$target){
            $dataKinerja = array (
                'id_detail_renstra'=>$data['id_detail_renstra'],
                'tahun' => $tahun,
                'target_renstra' => $target,
                'is_aktif'=>'1',
                'user_id'=>$_SESSION['user']->id,
                'last_update'=>date("Y-m-d H:i:s")
            );
            $whereKinerja = null;
            if (!empty($_REQUEST['id_kinerja_renstra'][$tahun])) {
                $whereKinerja = array("id_kinerja_renstra"=>$_REQUEST['id_kinerja_renstra'][$tahun]);
            }
            else {
                $dataKinerja['id_kinerja_renstra'] = $this->renstramodel->get_next_id("smartgov", "renstra_kinerja", "id_kinerja_renstra", $data['id_detail_renstra'] . "_", 3);
            }
            $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
        }

        $this->renstramodel->deleteData('renstra_penanggungjawab_unit', array('id_detail_renstra' => $data['id_detail_renstra']));
        if(isset($_REQUEST['id_unit_pj'])){
            foreach ($_REQUEST['id_unit_pj'] as $key) {
                $id_unit = explode('#',$key);
                $id = $id_unit[0].$_REQUEST['id_daerah_pj'].'_'.$_REQUEST['id_detail_renstra'];
                $dataPeriode = array(
                    'id_penanggungjawab'=>$id,
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "id_unit"=>$id_unit[0],
                    "unit"=>$id_unit[1],
                    'id_renstra'=>$_REQUEST['id_renstra'],
                    "id_daerah"=>$_REQUEST['id_daerah_pj'],
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_penanggungjawab_unit', $dataPeriode,'');
            }
        }

        $this->renstramodel->deleteData('renstra_penanggungjawab', array('id_detail_renstra' => $data['id_detail_renstra']));
        if(isset($_REQUEST['penanggung_jawab'])){
            $i=0;
            foreach ($_POST['penanggung_jawab'] as $key) {
                $i++;
                $id_pegawai = explode('#',$key);
                $id = $id_pegawai[0].'_'.$_REQUEST['id_detail_renstra'];
                $dataPeriode = array(
                    'id_penanggungjawab'=>$id,
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "id_pegawai"=>$id_pegawai[0],
                    "pegawai"=>$id_pegawai[1],
                    "id_unit"=>$id_pegawai[3],
                    "id_daerah"=>$id_pegawai[4],
                    "jabatan"=>$id_pegawai[2],
                    "urut"=>$i,
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_penanggungjawab', $dataPeriode,'');
            }
        }

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
    function deleteindikator(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra']) || empty($_REQUEST['id_kinerja_renstra'])) {
            $this->response->setJSON(json_encode(array('message'=>'Request Bermasalah', 'type'=>'danger')));
            return;
        }
        //$this->renstramodel->startTransaction();
        $result = $this->renstramodel->deleteData('renstra_kinerja', array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));
        $result = $this->renstramodel->deleteData('renstra_detail', array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
    //endregion

    //region anggaran
    function anggaran($kategori=null,$kategori_indikator=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;
        switch ($kategori){
            case 'TJ':
                $data['lkategori']='Tujuan';
                $kategori_parent = MISI;
                break;
            case 'PR': $data['lkategori']='Program';$kategori_parent = SASARAN;$kategori_ik_parent = INDIKATOR_KINERJA;break;
            case 'SS': $data['lkategori']='Sasaran';$kategori_parent = TUJUAN;$kategori_ik_parent = INDIKATOR_TUJUAN;break;
            case 'KG': $data['lkategori']='Kegiatan';$kategori_parent = PROGRAM;$kategori_ik_parent = INDIKATOR_PROGRAM;break;
            case 'SK': $data['lkategori']='Sub Kegiatan';$kategori_parent = KEGIATAN;$kategori_ik_parent = INDIKATOR_KEGIATAN;break;
        }

        switch ($kategori_indikator){
            case 'IT': $data['lkategori_indikator']='Indikator Tujuan';break;
            case 'IP': $data['lkategori_indikator']='Indikator Program';break;
            case 'IK': $data['lkategori_indikator']='Indikator Sasaran';break;
            case 'IG': $data['lkategori_indikator']='Indikator Kegiatan';break;
            case 'IS': $data['lkategori_indikator']='Indikator Sub Kegiatan';break;
        }

        $this->addScript("assets/apps/renstra/rencana_anggaran.js");
        $this->show('renstra/rencana_anggaran', $data);
    }

    function saveanggaran(){

        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra']) || empty($_REQUEST['anggaran']) || empty($_REQUEST['sumber_dana'])) {
            $this->response->setJSON(json_encode(array('message'=>'Request Bermasalah', 'type'=>'danger')));
            return;
        }

        //region save Renstra Anggaran
        foreach ($_REQUEST['anggaran'] as $tahun=>$anggaran){
            $dataAnggaran = array (
                'id_detail_renstra'=>$_REQUEST['id_detail_renstra'],
                'tahun' => $tahun,
                'target_renstra' => $anggaran,
                'sumber_dana' => $_REQUEST['sumber_dana'][$tahun],
                'is_aktif'=>'1',
                'user_id'=>$_SESSION['user']->id,
                'last_update'=>date("Y-m-d H:i:s")
            );
            $whereAnggaran = null;
            if (!empty($_REQUEST['id_anggaran_renstra'][$tahun])) {
                $whereAnggaran = array("id_anggaran_renstra"=>$_REQUEST['id_anggaran_renstra'][$tahun]);
            }
            else {
                $dataAnggaran['id_anggaran_renstra'] = $this->renstramodel->get_next_id("smartgov", "renstra_anggaran", "id_anggaran_renstra", $_REQUEST['id_detail_renstra'] . "_", 3);
            }
            $result = $this->renstramodel->insertData('renstra_anggaran', $dataAnggaran, $whereAnggaran);
        }


        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
    //endregion
}