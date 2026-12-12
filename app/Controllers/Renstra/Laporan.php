<?php
namespace App\Controllers\Renstra;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Laporan extends BaseController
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

    function index (){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);

        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        $data["unit"] = $this->renstramodel->getUnit();
        $data["kecamatan"] = $this->renstramodel->getDaerah();
        $data['visi'] = $this->renstra_aktif;
       // $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$this->getLogin()->id_unit));

        //$data["unit"] = $this->renstramodel->getUnit(null, "1");
       // $data['kecamatan'] = $this->renstramodel->getDaerah(null, KECAMATAN_TAG);
        $data['semester'] = $this->renstramodel->getSemester();

        $this->addScript("assets/apps/renstra/laporan/sasaran.js");
        $this->show('renstra/laporan/sasaran', $data);
    }

    function getlaporan(){
        //$this->output->set_content_type('application/json');
        if (empty($_REQUEST) || empty($_REQUEST['tahun']) || empty($_REQUEST['id_unit'])) {
            return $this->response->setJSON(json_encode(array('message'=>'Request Bermasalah', 'type'=>'danger')));
            return;
        }
        $semester = $this->renstramodel->getSemester();

        $param = array();
        $param['id_renstra'] = $this->renstra_aktif->id_renstra;
        $param['id_unit'] = $_REQUEST['id_unit'];
        $param['id_daerah'] = empty($_REQUEST['id_daerah']) ? '1' : $_REQUEST['id_daerah'];
        $param['tahun'] = $_REQUEST['tahun'];
        $param['with_parent'] = true;
        //it
        $param['kategori'] = INDIKATOR_TUJUAN;
        $indikator_tujuan = $this->renstramodel->getRenstra($param);
        foreach ($indikator_tujuan as $key=>$item){
            if($item->is_indikator=1) $indikator_tujuan[$key]->semester = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
            else $indikator_tujuan[$key]->semester = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra,
                'kategori'=>$item->kategori,'kode_urut'=>$item->kode_urut_full, 'with_semester'=>1));
            //$indikator_tujuan[$key]->semester = $this->renstramodel->getRenstraKinerja(array("id_parent_kinerja"=>$item->id_kinerja_renstra));
        }

        //ik
        $param['kategori'] = INDIKATOR_KINERJA;
        $indikator_kinerja = $this->renstramodel->getRenstra($param);
        foreach ($indikator_kinerja as $key=>$item){
            $indikator_kinerja[$key]->semester = $this->renstramodel->getRenstraKinerja(array("id_parent_kinerja"=>'IS NOT NULL', "id_detail_renstra"=>$item->id_detail_renstra));
        }
        //program
        $param['kategori'] = INDIKATOR_PROGRAM;
        if($param['id_unit']=='P010') $param['id_unit'] ='';
        $program = $this->renstramodel->getRenstra($param);
        /*foreach ($program as $key=>$item){
            $param['kategori'] = INDIKATOR_KEGIATAN;
            $param['id_grandparen_kinerja'] = $item->id_parent_detail_renstra;
            $kegiatan = $this->renstramodel->getRenstraKinerja($param);
            foreach ($kegiatan as $keyKegiatan=>$itemKegiatan){
                $kegiatan[$keyKegiatan]->semester = $this->renstramodel->getRenstraKinerja(array("id_parent_kinerja"=>'IS NOT NULL', "id_detail_renstra"=>$itemKegiatan->id_detail_renstra));
                $kegiatan[$keyKegiatan]->anggaran = $this->renstramodel->getRenstraAnggaran(array(
                    "id_detail_renstra"=>$itemKegiatan->id_parent_detail_renstra,
                    "tahun"=>$_REQUEST['tahun'],
                    "id_parent_anggaran"=>'IS NOT NULL'
                ));
            }

            $program[$key]->kegiatan = $kegiatan;
            $program[$key]->semester = $this->renstramodel->getRenstraKinerja(array("id_parent_kinerja"=>$item->id_kinerja_renstra));
            $program[$key]->anggaran = $this->renstramodel->getRenstraAnggaran(array(
                "id_detail_renstra"=>$item->id_parent_detail_renstra,
                "tahun"=>$_REQUEST['tahun'],
                "id_parent_anggaran"=>'IS NOT NULL'
            ));
        }*/

        return $this->response->setJSON(json_encode(array(
            "indikator_tujuan" => $indikator_tujuan,
            "indikator_kinerja" => $indikator_kinerja,
            "program" => $program,
        )));
    }

    function capaian($id_unit = null,$id_daerah=null,$tahun=null){
        if(empty($tahun)) $tahun = date("Y");

        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        $this->addScript("assets/js/common.js");

        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = (!empty($id_unit)?$id_unit:$_SESSION['user']->id_unit);
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = (!empty($id_daerah)?$id_daerah:$_SESSION['user']->id_daerah);
        $data['with_parent']=1;
        $data['with_ik']=1;
        $data["renstra"] = $this->renstramodel->getRenstra($data);
        $data["tahun"] = $tahun;
        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['visi'] = $this->renstra_aktif;
        $data['semester'] = $this->renstramodel->getSemester();
        // $data['ik'] = $this->renstramodel->getRenstra(array('kategori' => TUJUAN, "with_parent"=>1,"id_unit"=>$data['id_unit'],"id_daerah"=>$data['id_daerah']));

        $this->addScript("assets/apps/renstra/laporan/detail_capaian.js");
        $this->show('renstra/laporan/detail_capaian', $data);
    }

    function detail($id=null,$id_unit = null,$id_daerah=null,$tahun=null){
        if(empty($tahun)) $tahun = date("Y");

        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        $this->addScript("assets/js/common.js");

        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = (!empty($id_unit)?$id_unit:$_SESSION['user']->id_unit);
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = (!empty($id_daerah)?$id_daerah:$_SESSION['user']->id_daerah);
        $data['id_detail_renstra'] = $id;

        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($data);
        else $data['visi'] = $this->renstra_aktif;

        $data['with_parent']=1;
        $data["renstra"] = $this->renstramodel->getRenstra($data);
        $data["tahun"] = $tahun;
        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
       // $data['visi'] = $this->renstra_aktif;
        $data['semester'] = $this->renstramodel->getSemester();
       // $data['ik'] = $this->renstramodel->getRenstra(array('kategori' => TUJUAN, "with_parent"=>1,"id_unit"=>$data['id_unit'],"id_daerah"=>$data['id_daerah']));

        $this->addScript("assets/apps/renstra/laporan/detail.js");
        $this->show('renstra/laporan/detail', $data);
    }

    function getdetaillaporan(){
        //$this->output->set_content_type('application/json');
        if (empty($_REQUEST) || empty($_REQUEST['tahun']) || empty($_REQUEST['id_unit'])) {
            return $this->response->setJSON(json_encode(array('message'=>'Request Bermasalah', 'type'=>'danger')));
            return;
        }
        $semester = $this->renstramodel->getSemester();
        if($_REQUEST['kategori']=='TJ' or $_REQUEST['kategori']=='IT'){
            $param = array();

            $param['id_unit'] = $_REQUEST['id_unit'];
            $param['id_daerah'] = empty($_REQUEST['id_daerah']) ? '1' : $_REQUEST['id_daerah'];
            $param['tahun'] = $_REQUEST['tahun'];
            $param['with_parent'] = true;
            $params = $param;
            $params['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];

            $renstra = $this->renstramodel->getRenstra($params);

            $params1 = $param;
            $params1['id_parent'] = $_REQUEST['id_detail_renstra'];
            $params1['kategori']='IT';

            $params2 = $param;
            $params2['kategori']='IK';
            $params2['with_sasaran']=true;
            if($_REQUEST['kategori']=='IT') $params2['kode_urut'] = substr($renstra->kode_urut,0,5);
            else $params2['kode_urut'] = substr($renstra->kode_urut,0,3);
            //if($_REQUEST['kategori']=='IT') $params2['id_parent_sasaran'] =$renstra->id_parent;

            $indikator_tujuan = $this->renstramodel->getRenstraKinerja($params1);
            $indikator_sasaran = $this->renstramodel->getRenstraKinerja($params2);
            foreach ($indikator_sasaran as $key => $item) {
                $indikator_sasaran[$key]->rpjmd = $this->renstramodel->getRenstraKinerja(array('with_parent'=>1,"id_rpjmd" => $item->id_detail_renstra, "tahun"=>$_REQUEST['tahun']));
            }

            if($_REQUEST['kategori']=='TJ'){
                $label_renstra='MISI';
                $label_tujuan='TUJUAN';
            }else{
                $label_renstra='TUJUAN';
                $label_tujuan='INDIKATOR TUJUAN';
            }
            return $this->response->setJSON(json_encode(array(
                "indikator_sasaran" => $indikator_sasaran,
                "indikator_tujuan" => $indikator_tujuan,
                "label_renstra" => $label_renstra,
                "label_kinerja" => $label_tujuan,
                "kode_urut" => $renstra->id_parent,
                "renstra" => $renstra,
                "kategori"=>$_REQUEST['kategori']
            )));
        }else {
            $param = array();
            $param['id_renstra'] = $this->renstra_aktif->id_renstra;
            $param['id_unit'] = $_REQUEST['id_unit'];
            $param['id_daerah'] = empty($_REQUEST['id_daerah']) ? '1' : $_REQUEST['id_daerah'];
            $param['tahun'] = $_REQUEST['tahun'];
            $param['with_parent'] = true;

           // $params = $param;

            $params['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $params['with_parent'] = true;
            $params['id_unit'] = $_REQUEST['id_unit'];
            $params['id_renstra'] = $this->renstra_aktif->id_renstra;
             // $params['with_ik'] = $_REQUEST['with_ik'];

            $renstra = $this->renstramodel->getRenstra($params);
           //var_dump($renstra->kode_urut);

            //it
            if ($_REQUEST['kategori'] == 'TJ') $param['kategori'] = 'IT';
            else $param['kategori'] = $_REQUEST['kategori'];
           // $param['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $paramtujuan= $param;
            $paramtujuan['get_row'] = 1;
            $paramtujuan['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $indikator_tujuan = $this->renstramodel->getRenstra($paramtujuan);
            if($indikator_tujuan) {
                foreach ($indikator_tujuan as $key => $item) {
                    if ($item->is_indikator == 1) $indikator_tujuan[$key]->semester = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                    else $indikator_tujuan[$key]->semester = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                        'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit));

                    if (isset($_REQUEST['kategori_unit']) && $_REQUEST['kategori_unit'] == 'pemda') {
                        $indikator_tujuan[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('kategori' => $item->kategori));
                    } else {
                        if ($item->kategori == 'IS' or $item->kategori == 'IG') $indikator_tujuan[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('with_semester' => 1, "id_detail_renstra" => $item->id_parent, "id_unit" => $item->id_unit, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                        else if ($item->kategori == 'SK') $indikator_tujuan[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('with_semester' => 1, "id_detail_renstra" => $item->id_detail_renstra, "id_unit" => $item->id_unit, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                        else $indikator_tujuan[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'], 'kategori' => $item->kategori));
                    }
                }
            }

            $param['id_ik'] = $_REQUEST['id_detail_renstra'];
            if ($_REQUEST['kategori'] == 'IT') {
                $kategorip='TJ';
                $param['kategori'] = INDIKATOR_KINERJA;
                $param['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_KINERJA;
                    $param1['id_unit']=$_REQUEST['id_unit'];
                }
            }
            if ($_REQUEST['kategori'] == 'TJ') {
                $label_renstra = 'Misi';
                $label_indikator = 'Tujuan';
                $label_kinerja = 'Tujuan';
                $kategorip = 'TJ';
                $param['kategori'] = INDIKATOR_TUJUAN;
                $param['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_TUJUAN;
                    $param1['id_unit']=$_REQUEST['id_unit'];
                }
                //$indikator_kinerja = $this->renstramodel->getRenstraKinerja($param);
            }


            if ($_REQUEST['kategori'] == 'SS') {
                $label_renstra = 'Tujuan';
                $label_indikator = 'Sasaran';
                $label_kinerja = 'Sasaran';
                $kategorip = 'SS';

                $param['kategori'] = INDIKATOR_KINERJA;
                $param['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_KINERJA;
                    $param1['id_unit']=$_REQUEST['id_unit'];
                }
            }

            if ($_REQUEST['kategori'] == 'IT') {
                $label_renstra = 'Tujuan';
                $label_indikator = 'Indikator Tujuan';
                $label_kinerja = 'Sasaran';
                $kategorip = 'SS';

                $param['kode_urut'] = substr($renstra->kode_urut,0,5);
                $param['kategori'] = INDIKATOR_KINERJA;

                $param['tahun']=$_REQUEST['tahun'];
                //$param['id_parent_sasaran']=$_REQUEST['id_detail_renstra'];
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_KINERJA;
                    $param1['id_unit']=$_REQUEST['id_unit'];
                }
                //$indikator_kinerja = $this->renstramodel->getDetailKinerja($param);
            }

            if ($_REQUEST['kategori'] == 'IK' or $_REQUEST['kategori'] == 'PR') {
                $label_renstra = 'Sasaran';
                $label_indikator = 'Indikator Sasaran';
                $label_kinerja = 'Program';
                $kategorip = 'PR';

                $param['kode_urut'] = substr($renstra->kode_urut,0,7);
                $param['kategori'] = INDIKATOR_PROGRAM;
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_PROGRAM;
                }
            }

            if ($_REQUEST['kategori'] == 'IP' or $_REQUEST['kategori'] == 'KG') {
                $label_renstra = 'Program';
                $label_kinerja = 'Kegiatan';
                $label_indikator = 'Indikator Program';
                $kategorip = 'KG';

                $param['kategori'] = INDIKATOR_KEGIATAN;
                $param['kode_urut'] = substr($renstra->kode_urut,0,7);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_KEGIATAN;
                }
            }



            if ($_REQUEST['kategori'] == 'IG' or  $_REQUEST['kategori'] == 'SK') {
                $label_renstra = 'Kegiatan';
                $label_kinerja = 'Sub Kegiatan';
                $label_indikator = 'Indikator Kegiatan';
                $kategorip = 'SK';

                $param['kategori'] = INDIKATOR_SUBKEGIATAN;
                $param['kode_urut'] = substr($renstra->kode_urut,0,5);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_SUBKEGIATAN;
                }
            }

            if ($_REQUEST['kategori'] == 'IS') {
                $label_renstra = 'Sub Kegiatan';
                $label_kinerja = 'Sub Kegiatan';
                $label_indikator = 'Indikator Sub Kegiatan';
                $kategorip = 'SS';

                $param['kategori'] = INDIKATOR_SUBKEGIATAN;
                $param['kode_urut'] = substr($renstra->kode_urut,0,5);
                if($renstra->kategori_unit=='pemda') {
                    $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                    $param1['kategori'] = INDIKATOR_SUBKEGIATAN;
                }
            }

            $param['with_parent']=1;
            $param1['with_parent']=1;
            $param['id_detail_renstra']='';
            $param1['id_detail_renstra']='';
            if($renstra->kategori_unit=='pemda') $indikator_kinerja = $this->renstramodel->getRenstra($param1);
            else  $indikator_kinerja = $this->renstramodel->getRenstra($param);
            $emptyik = false;

            if ($_REQUEST['kategori'] == 'IP' or $_REQUEST['kategori'] == 'KG') {

                if(empty($indikator_kinerja)) {
                    $emptyik = true;
                    $label_renstra = 'Kegiatan';
                    $label_kinerja = 'Sub Kegiatan';
                    $label_indikator = 'Indikator Kegiatan';
                    $kategorip = 'SK';

                    $param['kategori'] = INDIKATOR_SUBKEGIATAN;
                    $param['kode_urut'] = substr($renstra->kode_urut,0,5);
                    if($renstra->kategori_unit=='pemda') {
                        $param1['kode_urut'] = substr($renstra->kode_urut, 0, 5);
                        $param1['kategori'] = INDIKATOR_SUBKEGIATAN;
                    }
                    if($renstra->kategori_unit=='pemda') $indikator_kinerja = $this->renstramodel->getRenstra($param1);
                    else  $indikator_kinerja = $this->renstramodel->getRenstra($param);
                }
            }

            if($indikator_kinerja) {
                foreach ($indikator_kinerja as $key => $item) {
                    if ($item->is_indikator == 1) $indikator_kinerja[$key]->semester = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra,"id_unit" => $item->id_unit));
                    else $indikator_kinerja[$key]->semester = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                        'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit));

                    if ($item->kategori_unit == 'pemda') {
                        $indikator_kinerja[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('with_semester' => 1, 'kategori' => $kategorip, "id_detail_renstra" => $item->id_parent_detail_renstra));
                    } else {
                        $indikator_kinerja[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('with_semester' => 1, "id_detail_renstra" => $item->id_parent, "id_unit" => $item->id_unit, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));

                        //$indikator_kinerja[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('with_semester'=>1,'kategori'=>$kategorip,"id_detail_renstra" => $item->id_parent_detail_renstra, "id_unit"=>$renstra->id_unit));
                    }
                }
            }

            return $this->response->setJSON(json_encode(array(
                "indikator_kinerja" => $indikator_kinerja,
                "indikator_tujuan" => $indikator_tujuan,
                "label_renstra" => $label_renstra,
                "label_kinerja" => $label_kinerja,
                "label_indikator" => $label_indikator,
                "renstra" => $renstra,
                "kategori"=>$_REQUEST['kategori'],
                "kategori_unit"=>$renstra->kategori_unit
            )));
        }
    }


    function capaians($tahun = null){
        if(empty($tahun)) $tahun = date("Y");

        $this->addPlugins($this::$PLUGINS_TREE_TABLE);
        //$data["unit"] = $this->renstramodel->getUnitPegawai($_SESSION['user']->id_pegawai);
        $data["unit"] = $this->renstramodel->getUnit();

        //$data["unit"]->child = $this->getChildUnit($data["unit"]->id_unit);
        $data["tahun"] = $tahun;
        $data["renstramodel"] = $this->renstramodel;
        $data["semester"] = $this->renstramodel->getSemester();

       // var_dump($data);exit;

        $this->addScript("assets/apps/renstra/laporan/capaian.js");
        $this->show('renstra/laporan/capaian', $data);
    }

    private function getChildUnit($id_unit){
        $data['id_unit'] = $id_unit;
        $result = $this->renstramodel->getUnitKerja('',null,$id_unit);
        if(!empty($result)) {
            foreach ($result as $key => $item) {
                $result[$key]->child = $this->getChildUnit($item->id_unit);
            }
        }
        return $result;
    }
}