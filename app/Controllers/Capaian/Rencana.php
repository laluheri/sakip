<?php
namespace App\Controllers\Capaian;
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
        $this->kategori_renstra = INDIKATOR_KEGIATAN;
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

    function triwulan($kategori=null, $kategori_indikator=null)
    {
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['semester'] = $this->renstramodel->getSemester();

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;
        switch ($kategori){
            case 'TJ':
                $data['lkategori']='Tujuan';
                $kategori_parent = VISI;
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

        $this->addScript("assets/apps/renstra/capaian/rencana.js");
        $this->show('renstra/capaian/rencana', $data);
    }

    function tahunan($kategori=null, $kategori_indikator=null)
    {
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['semester'] = $this->renstramodel->getSemester();

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;
        switch ($kategori){
            case 'TJ':
                $data['lkategori']='Tujuan';
                $kategori_parent = VISI;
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

        $this->addScript("assets/apps/renstra/capaian/rencana_tahunan.js");
        $this->show('renstra/capaian/rencana_tahunan', $data);
    }


    function gridindikator () {
        $semester = $this->renstramodel->getSemester();
        $param = $_REQUEST;
        $param['id_renstra'] = $this->renstra_aktif->id_renstra;
        $param['tahun'] = empty($_REQUEST['tahun']) ? date("Y") : $_REQUEST['tahun'];
        if(isset($_REQUEST['id_semester'])) {
            $param['id_semester'] = empty($_REQUEST['id_semester']) ? intval(ceil(intval(date("m")) / (12 / count($semester)))) : $_REQUEST['id_semester'];
        }
        $data = $this->renstramodel->getRenstraKinerja($param);
        return $this->response->setJSON(json_encode(array(
            "data" => $data
        )));
    }

    function savecapaian(){
        // $this->output->set_content_type('application/json');
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra']) || empty($_REQUEST['realisasi_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        //$this->renstramodel->startTransaction();

        //region save Renstra Detail Misi
        $dataMisi = array (
            "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
            "id_parent"=>$_REQUEST['id_parent'],
            "id_semester"=>$_REQUEST['id_semester'],
            "tahun"=>(isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y")),
            'target_renstra' => $_REQUEST['target_renstra'],
            'realisasi_renstra'=>$_REQUEST['realisasi_renstra'],
            'catatan_realisasi'=>$_REQUEST['catatan_realisasi'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $whereMisi = null;
        if(!empty($_REQUEST['id_kinerja_renstra'])){
            $whereMisi = array('id_kinerja_renstra'=>$_REQUEST['id_kinerja_renstra']);
        }else{
            $dataMisi['id_kinerja_renstra'] = $_REQUEST['id_parent'] . "_" . $_REQUEST['id_semester'];
        }

        $result=$this->renstramodel->insertData('renstra_kinerja', $dataMisi, $whereMisi);

        //endregion
        // $result = $this->renstramodel->endTransaction();
        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    //region anggaran
    function anggaran($kategori=null, $kategori_indikator=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['semester'] = $this->renstramodel->getSemester();

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;
        switch ($kategori){
            case 'TJ':
                $data['lkategori']='Tujuan';
                $kategori_parent = VISI;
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

        $this->addScript("assets/apps/renstra/capaian/rencana_anggaran.js");
        $this->show('renstra/capaian/rencana_anggaran', $data);
    }

    function gridanggaran () {
        $semester = $this->renstramodel->getSemester();
        $param = $_REQUEST;
        $param['id_renstra'] = $this->renstra_aktif->id_renstra;
        $param['tahun'] = empty($_REQUEST['tahun']) ? date("Y") : $_REQUEST['tahun'];
        if(isset($_REQUEST['id_semester'])) {
            $param['id_semester'] = empty($_REQUEST['id_semester']) ? intval(ceil(intval(date("m")) / (12 / count($semester)))) : $_REQUEST['id_semester'];
        }
        // $param['with_parent'] = true;
        $data = $this->renstramodel->getRenstraAnggaran($param);
        return $this->response->setJSON(json_encode(array(
            "data" => $data
        )));
    }

    function saverealisasi () {
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra']) || empty($_REQUEST['target_renstra']) || empty($_REQUEST['realisasi_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        //region save Renstra Anggaran
        $anggaran = $this->renstramodel->getRenstraAnggaran(array("id_anggaran_renstra"=>$_REQUEST['id_parent']));
        $dataAnggaran = array (
            "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
            "id_parent"=>$_REQUEST['id_parent'],
            "id_semester"=>$_REQUEST['id_semester'],
            'tahun' => $anggaran->tahun,
            'sumber_dana' => $anggaran->sumber_dana,
            'target_renstra' => $anggaran->target_renstra,
            'realisasi_renstra' => $_REQUEST['realisasi_renstra'],
            'catatan_realisasi' => $_REQUEST['catatan_realisasi'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $whereAnggaran = null;
        if(!empty($_REQUEST['id_anggaran_renstra'])){
            $whereAnggaran = array('id_anggaran_renstra'=>$_REQUEST['id_anggaran_renstra']);
        }else{
            $dataAnggaran['id_anggaran_renstra'] = $_REQUEST['id_parent'] . "_" . $_REQUEST['id_semester'];
        }
        $result = $this->renstramodel->insertData('renstra_anggaran', $dataAnggaran, $whereAnggaran);
        //endregion

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
    //endregion
}
