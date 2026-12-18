<?php
namespace App\Controllers\Sakip;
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

        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status'=>'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status'=>'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status'=>false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if(empty($this->renstra_aktif)){
            // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));
            header('Location: '.base_url('renstra/visi'));
            exit();
        }else{
            $this->renstra_aktif = $this->renstra_aktif[0];
        }

    }

    function index ($kategori_unit=null,$kategori=null, $kategori_indikator=null){
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['kategori_unit'] = $kategori_unit;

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
            case 'IT': $data['lkategori_indikator']='Indikator Tujuan';$kategori_parent = '';break;
            case 'IP': $data['lkategori_indikator']='Indikator Program';$kategori_parent = INDIKATOR_KINERJA;break;
            case 'IK': $data['lkategori_indikator']='Indikator Sasaran';$kategori_parent = INDIKATOR_TUJUAN;break;
            case 'IG': $data['lkategori_indikator']='Indikator Kegiatan';$kategori_parent = INDIKATOR_PROGRAM;break;
            case 'IS': $data['lkategori_indikator']='Indikator Sub Kegiatan';$kategori_parent = INDIKATOR_KEGIATAN;break;
        }

        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['visi'] = $this->renstra_aktif;
        $data['semester'] = $this->renstramodel->getSemester();
        $data['satuan'] = $this->renstramodel->getSatuan(array("is_aktif"=>"1"));

        $data['kategori'] = $kategori;
        $data['kategori_indikator'] = $kategori_indikator;
        $data['kategori_unit'] = $kategori_unit;

        $this->addPlugins(BaseController::$PLUGINS_MENTION_TRIBUTE);
        $this->addScript(base_url("assets/apps/sakip/rencana.js")."?v=".filemtime(FCPATH."assets/apps/sakip/rencana.js"));
        $this->show('sakip/rencana', $data);
    }

    function rpjmd(){
        $this->index('pemda');
    }

    function renstra(){
        $this->index('opd');
    }

    function rkt($id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = 'opd';
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] = 'Rencana Tahunan';

        $data['user'] = $_SESSION['user'];
        // $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['cat']='rkt';
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();
        $data['satuan'] = $this->renstramodel->getSatuan(array("is_aktif"=>"1"));

        $this->addScript("assets/apps/sakip/rencana_tahun.js");
        $this->show('sakip/rencana_tahun', $data);
    }

    function rkt_bulanan($id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = 'opd';
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] = 'Rencana Tahunan';

        $data['user'] = $_SESSION['user'];
        // $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['cat']='rkt';
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();
        $data['satuan'] = $this->renstramodel->getSatuan(array("is_aktif"=>"1"));

        $this->addScript("assets/apps/sakip/rencana_tahun_new.js");
        $this->show('sakip/rencana_tahun_new', $data);
    }

    function anggaran($id=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['kategori_unit'] = 'opd';
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] = 'Rencana Tahunan';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;

        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();
        $data['satuan'] = $this->renstramodel->getSatuan(array("is_aktif"=>"1"));

        $this->addScript(base_url("assets/apps/sakip/rencana_anggaran.js")."?v=".filemtime(FCPATH."assets/apps/sakip/rencana_anggaran.js"));
        $this->show('sakip/rencana_anggaran', $data);
    }

    function grid() {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;
        $param['tahun']="";

        $kategori_unit = $_REQUEST['kategori_unit'];
        /*if($kategori_unit=='pemda') $param['with_ik']=1;
        else $param['with_ik']=0;*/

//        $param['show_query'] = true;
        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);

            foreach ($data as $key => $item) {
                $data[$key]->tag = $this->kategori($item->kategori, $kategori_unit);
                /*if($item->is_indikator==1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'],
                    'kategori'=>$item->kategori,'kode_urut'=>$item->kode_urut_full, 'kategori_unit'=>$item->kategori_unit));
                */

                $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                $data[$key]->variabel = $this->renstramodel->getIndikatorVariabel(array("id_detail_renstra" => $item->id_detail_renstra));
                // $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra));
                /*if($item->is_indikator==1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'],
                    'kategori'=>$item->kategori,'kode_urut'=>$item->kode_urut_full, 'kategori_unit'=>$item->kategori_unit));

                if($_REQUEST['kategori_unit']=='pemda'){
                    $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array('kategori'=>$item->kategori));
                }else $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'], 'kategori'=>$item->kategori));
                */
            }
        }else $data = $param;

        return $this->response->setJSON($data);
    }

    private function kategori($kategori=null,$kategori_unit=null){
        $data['kategori'] = $kategori;
        $data['kategori_unit'] = $kategori_unit;
        switch ($kategori){
            case 'VS':
                $data['lkategori']='Visi';
                $data['lpkategori']='';
                $data['lskategori']='Misi';
                $kategori_indikator = '';
                $kategori_parent = '';
                $kategori_sub = MISI;
                $kategori_sub_indikator ='';
                break;
            case 'MS':
                $data['lkategori']='Misi';
                $data['lpkategori']='Visi';
                $data['lskategori']='Tujuan';
                $kategori_indikator = '';
                $kategori_parent = MISI;
                $kategori_sub = TUJUAN;
                $kategori_sub_indikator =INDIKATOR_TUJUAN;
                break;
            case 'TJ':
                $data['lkategori']='Tujuan';
                $data['lpkategori']='Misi';
                $data['lskategori']='Sasaran';
                $kategori_indikator = INDIKATOR_TUJUAN;
                $kategori_parent = MISI;
                $kategori_sub = SASARAN;
                $kategori_sub_indikator =INDIKATOR_KINERJA;
                break;
            case 'SS':
                $kategori_indikator = INDIKATOR_KINERJA;
                $data['lkategori']='Sasaran';
                $data['lpkategori']='Tujuan';
                $data['lskategori']='Program';
                $kategori_parent = TUJUAN;
                $kategori_ik_parent = INDIKATOR_TUJUAN;
                $kategori_sub = PROGRAM;
                $kategori_sub_indikator =INDIKATOR_PROGRAM;
                break;
            case 'PR': $kategori_indikator = INDIKATOR_PROGRAM;
                $data['lkategori']='Program';
                $data['lpkategori']='Sasaran';
                $data['lskategori']='Kegiatan';
                $kategori_parent = SASARAN;
                $kategori_ik_parent = INDIKATOR_KINERJA;
                $kategori_sub = KEGIATAN;
                $kategori_sub_indikator =INDIKATOR_KEGIATAN;
                break;

            case 'KG': $kategori_indikator = INDIKATOR_KEGIATAN;
                $data['lkategori']='Kegiatan';
                $data['lpkategori']='Program';
                $data['lskategori']='Sub Kegiatan';
                $kategori_parent = PROGRAM;$kategori_ik_parent = INDIKATOR_PROGRAM;
                $kategori_sub = SUBKEGIATAN;
                $kategori_sub_indikator =INDIKATOR_PROGRAM;
                break;
            case 'SK': $kategori_indikator = INDIKATOR_SUBKEGIATAN;$data['lkategori']='Sub Kegiatan'; $data['lpkategori']='Kegiatan';$kategori_parent = KEGIATAN;$kategori_ik_parent = INDIKATOR_KEGIATAN;break;
            case 'IT':  $data['lkategori']='Tujuan';$data['lskategori']='Sasaran';$kategori_indikator = '';$data['lkategori_indikator']='Indikator Tujuan';$kategori_parent = '';break;
            case 'IP':  $data['lkategori']='Program';$data['lskategori']='Kegiatan';$kategori_indikator = '';$data['lkategori_indikator']='Indikator Program';$kategori_parent = INDIKATOR_KINERJA;break;
            case 'IK':  $data['lkategori']='Sasaran';$data['lskategori']='Program';$kategori_indikator = '';$data['lkategori_indikator']='Indikator Sasaran';$kategori_parent = INDIKATOR_TUJUAN;break;
            case 'IG':  $data['lkategori']='Kegiatan';$data['lskategori']='Sub Kegiatan';$kategori_indikator = '';$data['lkategori_indikator']='Indikator Kegiatan';$kategori_parent = INDIKATOR_PROGRAM;break;
            case 'IS':  $data['lkategori']='Sub Kegiatan';$data['lskategori']='';$kategori_indikator = '';$data['lkategori_indikator']='Indikator Sub Kegiatan';$kategori_parent = INDIKATOR_KEGIATAN;break;
        }

        $data['kategori_parent'] = (isset($kategori_parent)?$kategori_parent:'');
        $data['kategori_ik_parent'] = (isset($kategori_ik_parent)?:'');
        $data['kategori_sub'] = (isset($kategori_sub)?$kategori_sub:'');
        $data['kategori_sub_indikator'] = (isset($kategori_sub_indikator)?$kategori_sub_indikator:'');
        $data['kategori_indikator'] = (isset($kategori_indikator)?$kategori_indikator:'');

        return $data;
    }

    private function save_detail($id, $where){
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);
        $data['id_detail_renstra']=$id;

        $dataRenstra = array (
            'id_renstra'=>$_REQUEST['id_renstra'],
            'id_detail_renstra'=>$data['id_detail_renstra'],
            'kategori' => $_REQUEST['kategori'],
            'id_unit'=>$_REQUEST['id_unit'],
            'id_daerah'=>$id_daerah,
            'satuan'=>(isset($_REQUEST['satuan'])?$_REQUEST['satuan']:null),
            'id_parent'=>(isset($_REQUEST['id_parent'])?$_REQUEST['id_parent']:0),
            'id_ik'=>(isset($_REQUEST['id_ik'])?$_REQUEST['id_ik']:null),
            'kode_urut'=>$_REQUEST['kode_urut'],
            'kode_unsur'=>isset($_REQUEST['kode_unsur']) && $_REQUEST['kode_unsur']? $_REQUEST['kode_unsur'] : "",
            'is_min'=>isset($_REQUEST['is_min']) && $_REQUEST['is_min'] == '1' ? "1" : "0",
            'konsolidasi'=>isset($_REQUEST['konsolidasi']) && $_REQUEST['konsolidasi']? $_REQUEST['konsolidasi'] : "sum",
            'is_aktif'=>1,
            'is_rpjmd'=>isset($_REQUEST['kategori_unit']) && $_REQUEST['kategori_unit'] == 'pemda' ? "1" : "0",
            'is_all'=>isset($_REQUEST['is_all']) && $_REQUEST['is_all'] == '1' ? "1" : "0",
            'urut'=>$_REQUEST['urut'],
            'uraian'=>$_REQUEST['uraian'],
            'sumber_data'=>(isset($_REQUEST['sumber_data'])?$_REQUEST['sumber_data']:''),
            'definisi_operasional'=>(isset($_REQUEST['definisi_operasional'])?$_REQUEST['definisi_operasional']:''),
            'sasaran_strategis'=>(isset($_REQUEST['sasaran_strategis'])?$_REQUEST['sasaran_strategis']:''),
            'cara_pengukuran'=>(isset($_REQUEST['cara_pengukuran'])?$_REQUEST['cara_pengukuran']:''),
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        if(!empty($_REQUEST['formula'])){
            $dataRenstra['formula'] = html_entity_decode($_REQUEST['formula']);
        }

        if (!$where && in_array($dataRenstra['kategori'], ['PR','KG','SK'], true)) {
            // An order or ID collision must never replace a previous plan.
            $result = \Config\Database::connect()->table('renstra_detail')->insert($dataRenstra);
        } else {
            $result = $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        if(!empty($_REQUEST['formula']) && !empty($_REQUEST['formula_variabel'])){
            $variabel = json_decode($_REQUEST['formula_variabel'], true);
            $this->renstramodel->deleteData("renstra_indikator_variabel", array("id_detail_renstra"=>$dataRenstra['id_detail_renstra']));
            foreach ($variabel as $variabelKey=>$variableItem){
                $this->renstramodel->insertData("renstra_indikator_variabel", array(
                    "id_detail_renstra"=>$dataRenstra['id_detail_renstra'],
                    "id_variabel"=>$variableItem,
                    "variabel_alias"=>$variabelKey
                ));
            }
        }

        if(isset($_REQUEST['is_aktif_periode'])){
           // $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $data['id_detail_renstra']));
            for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                $dataPeriode = array(
                    "id_detail_renstra"=>$data['id_detail_renstra'],
                    "tahun"=>$tahun,
                    "is_aktif"=>isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                );
                $this->renstramodel->insertData('renstra_detail_periode', $dataPeriode,'');
            }
        }
        return $result;
    }

    private function save_renstra($id=null,$where=null){
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);
        $data['id_detail_renstra']=$id;
        $result = $this->save_detail($id, $where);
        if(isset($_REQUEST['is_all']) && $_REQUEST['is_all']==1){
            $params['kategori_unit']='opd';
            $units = $this->renstramodel->getUnit($params);
        }else $units = (isset($_REQUEST['id_unit_pj'])?$_REQUEST['id_unit_pj']:'');

        $d['id_detail_renstra'] = $data['id_detail_renstra'];
        $d['id_unit'] = $_REQUEST['id_unit'];
        $d['id_parent'] = $_REQUEST['id_parent'];
        $d['id_detail_renstra_indikator'] = $id;
        $this->renstramodel->deleteData('renstra_penanggungjawab_unit', array('id_detail_renstra' => $data['id_detail_renstra']));
        $this->renstramodel->disableRpjmd($d);
        if($_REQUEST['id_unit']=='P010' &&  !empty($units)) {
            if (isset($units) && $units) {
                $idUnitBefore = $this->renstramodel->getPjUnit(array("id_rpjmd"=>$_REQUEST['id_gp']));
                $unitAdded = array();
                foreach ($units as $key) {
                    if(isset($_REQUEST['is_all']) && $_REQUEST['is_all']==1) {
                        $id_unit =$key->id_unit;
                        $idunit = $key->id_unit;
                        $namaunit = $key->keterangan;
                        $id = $idunit . $_REQUEST['id_daerah_pj'] . '_' . $data['id_detail_renstra'];
                    }else{
                        $id_unit = explode('#', $key);
                        $id = $id_unit[0] . $_REQUEST['id_daerah_pj'] . '_' . $data['id_detail_renstra'];
                        $idunit =$id_unit[0];
                        $namaunit = $id_unit[1];
                    }
                    array_push($unitAdded, $id_unit);

                    $dataPeriode = array(
                        'id_penanggungjawab' => $id,
                        "id_detail_renstra" => $data['id_detail_renstra'],
                        "id_parent_renstra" => $_REQUEST['id_gp'],
                        "id_unit" => $idunit,
                        "unit" => $namaunit,
                        'kategori_pj' => $_REQUEST['kategori_pj'],
                        'id_renstra' => $_REQUEST['id_renstra'],
                        "id_daerah" => $_REQUEST['id_daerah_pj'],
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                    $this->renstramodel->insertData('renstra_penanggungjawab_unit', $dataPeriode, '');
                    /*$c =  $this->renstramodel->selectData('renstra_detail', 'left(kode_urut,3)',$_REQUEST['kode_urut']);
                    $data['id_gpp'] = $c->id_detail_renstra;*/

                    //$id_detail = $this->renstramodel->get_next_id("", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $id_unit[0] . "_" . $_REQUEST['id_daerah_pj'] . "_" . $_REQUEST['kategori_pj'] . "_",3);
                    /* insert parent */
                    $id_detail_parent = 'O' . $idunit . $_REQUEST['id_daerah_pj'] . $_REQUEST['id_gp'];
                    $id_detail = 'O' . $idunit . $_REQUEST['id_daerah_pj'] . $data['id_detail_renstra'];
                    $a = $this->renstramodel->selectData('renstra_detail', 'id_detail_renstra', $id_detail_parent);
                    $b = $this->renstramodel->selectData('renstra_detail', 'id_detail_renstra', $id_detail);

                    $whereA = '';
                    $whereB = '';
                    if ($a) $whereA = array('id_detail_renstra' => $id_detail_parent);
                    if ($b) $whereB = array('id_detail_renstra' => $id_detail);

                    $dataParentRenstra = array(
                        'id_renstra' => $_REQUEST['id_renstra'],
                        'kategori' => $_REQUEST['kategori_parent_pj'],
                        'id_unit' => $idunit,
                        'id_daerah' => $_REQUEST['id_daerah_pj'],
                        'id_detail_renstra' => $id_detail_parent,
                        'id_parent' => $_REQUEST['id_gpp'],
                        'id_rpjmd' => $_REQUEST['id_gp'],
                        'is_aktif' => 1,
                        'is_min' => isset($_REQUEST['is_min']) && $_REQUEST['is_min'] == '1' ? "1" : "0",
                        'konsolidasi'=>isset($_REQUEST['konsolidasi']) && $_REQUEST['konsolidasi']? $_REQUEST['konsolidasi'] : "sum",
                        'kode_urut' => ($_REQUEST['kategori_parent_pj'] == 'IT' ? substr($_REQUEST['kode_urut'], 0, 5).".#" : substr($_REQUEST['kode_urut'], 0, 3)),
                        'kode_rpjmd' => $_REQUEST['kode_urut'],
                        'urut' => $_REQUEST['urut'],
                        'uraian' => $_REQUEST['uraian_parent'],
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );

                    $r = $this->renstramodel->insertData('renstra_detail', $dataParentRenstra, $whereA);

                    /*$x['id_detail_renstra'] = $id_detail_parent;
                    $x['id_parent'] = $_REQUEST['id_gpp'];
                    $x['id_detail_renstra_unit'] = $data['id_detail_renstra'];
                    $this->renstramodel->enableRpjmdNew($x);*/

                    //$this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $id_detail_parent));
                    for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                        $dataPeriode_ = array(
                            "id_detail_renstra" => $id_detail_parent,
                            "tahun" => $tahun,
                            "is_aktif" => isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                        );
                        $this->renstramodel->insertData('renstra_detail_periode', $dataPeriode_, '');
                    }

                    /* insert sub */
                    $dataRenstra = array(
                        'id_renstra' => $_REQUEST['id_renstra'],
                        'kategori' => $_REQUEST['kategori_pj'],
                        'id_unit' => $idunit,
                        'id_daerah' => $_REQUEST['id_daerah_pj'],
                        'id_detail_renstra' => $id_detail,
                        'id_parent' => ($_REQUEST['kategori_pj'] == 'IT' ? $id_detail_parent : $_REQUEST['id_gp']),
                        'id_rpjmd' => $data['id_detail_renstra'],
                        'is_aktif' => 1,
                        'is_min' => isset($_REQUEST['is_min']) && $_REQUEST['is_min'] == '1' ? "1" : "0",
                        'konsolidasi'=>isset($_REQUEST['konsolidasi']) && $_REQUEST['konsolidasi']? $_REQUEST['konsolidasi'] : "sum",
                        'kode_urut' => ($_REQUEST['kategori_pj'] == 'IT' ? substr($_REQUEST['kode_urut'], 0, 5).".#" : substr($_REQUEST['kode_urut'], 0, 3)),
                        'kode_rpjmd' => $_REQUEST['kode_urut'],
                        'urut' => $_REQUEST['urut'],
                        'uraian' => $_REQUEST['uraian'],
                        'definisi_operasional' => $_REQUEST['definisi_operasional'],
                        'sasaran_strategis' => $_REQUEST['sasaran_strategis'],
                        'cara_pengukuran' => $_REQUEST['cara_pengukuran'],
                        'sumber_data' => $_REQUEST['sumber_data'],
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );

                    $this->renstramodel->insertData('renstra_detail', $dataRenstra, $whereB);

                    /*$y['id_detail_renstra'] = $id_detail;
                    $y['id_parent'] = $data['id_detail_renstra'];
                    $y['id_detail_renstra_unit'] = $data['id_detail_renstra'];
                    $r = $this->renstramodel->enableRpjmdNew($y);*/

                    //$this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $id_detail));
                    for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                        $dataPeriodeUnit = array(
                            "id_detail_renstra" => $id_detail,
                            "tahun" => $tahun,
                            "is_aktif" => isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                        );
                        $this->renstramodel->insertData('renstra_detail_periode', $dataPeriodeUnit, null);
                    }
                }

//                foreach ($idUnitBefore as $value){
//                    if(!in_array($value->id_unit, $unitAdded)){
//                        $this->renstramodel->insertData('renstra_detail', array(
//                            "is_aktif"=>'0',
//                            'user_id'=>$_SESSION['user']->id,
//                            'last_update'=>date("Y-m-d H:i:s"),
//                        ), array("id_detail_renstra"=>$value->id_detail_renstra));
//
//                        $bro = $this->renstramodel->getRenstra(array("id_unit" => $value->id_unit, "id_parent" => $value->id_detail_renstra_parent, 'is_aktif' => '1'));
//                        if (empty($bro)) {
//                            $this->renstramodel->insertData('renstra_detail', array(
//                                'user_id'=>$_SESSION['user']->id,
//                                'last_update'=>date("Y-m-d H:i:s"),
//                                'is_aktif'=>0
//                            ), array('id_detail_renstra' => $value->id_detail_renstra_parent));
//                        }
//                    }
//                }

//                $this->renstramodel->enableRpjmdMisi();
            }

            //$this->renstramodel->enableRpjmd($d);
        }

        $this->renstramodel->deleteData('renstra_penanggungjawab', array('id_detail_renstra' => $data['id_detail_renstra']));
        if(isset($_REQUEST['penanggung_jawab'])){
            $i=0;
            foreach ($_POST['penanggung_jawab'] as $key) {
                $i++;
                $id_pegawai = explode('#',$key);
                $id = $id_pegawai[0].'_'.$data['id_detail_renstra'];
                $dataPeriode = array(
                    'id_penanggungjawab'=>$id,
                    "id_detail_renstra"=>$data['id_detail_renstra'],
                    "id_pegawai"=>$id_pegawai[0],
                    "pegawai"=>$id_pegawai[1],
                    "id_unit"=>$id_pegawai[3],
                    "id_daerah"=>$id_pegawai[4],
                    "jabatan"=>$id_pegawai[2],
                    "urut"=>$i,
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_penanggungjawab', $dataPeriode);
            }

        }

        return $result;
    }

    private function save_indikator($id=null, $where=null){
        $result = true;
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);

        $data['id_detail_renstra']=$id;

        if(isset($_REQUEST['target'])) {
            foreach ($_REQUEST['target'] as $tahun => $target) {
                $dataKinerja = array(
                    'id_detail_renstra' => $data['id_detail_renstra'],
                    'tahun' => $tahun,
                    'target_renstra' => $target,
                    "id_semester" => (isset($_REQUEST['id_semester'])?$_REQUEST['id_semester']:null),
                    "kode_urut" => $_REQUEST['kode_urut'],
                    "id_unit" => $_REQUEST['id_unit'],
                    'is_aktif' => '1',
                    'user_id' => $_SESSION['user']->id,
                    'last_update' => date("Y-m-d H:i:s")
                );
                $whereKinerja = null;

                if(!empty($_REQUEST['formula'])){
                    $evaluator = new \Matex\Evaluator();
                    $variabelAlias = array();
                    $variableRegistered = $this->renstramodel->getIndikatorVariabel(array(
                        "id_detail_renstra"=>$data['id_detail_renstra'],
                        "tahun"=>$tahun,
                        "id_semester"=>(isset($_REQUEST['id_semester'])?$_REQUEST['id_semester']:null)
                    ));
                    foreach ($variableRegistered as $var){
                        $variabelAlias[$var->variabel_alias] = doubleval($var->realisasi);
                    }

                    if(!empty($variabelAlias)) {
                        $evaluator->variables = $variabelAlias;
                        try{
                            $dataKinerja['realisasi_renstra'] = $evaluator->execute(html_entity_decode($_REQUEST['formula']));
                        } catch (\Matex\Exception $ex){
                            return false;
                        }
                    }
                }

                $id_kinerja_renstra = "";
                if (!empty($_REQUEST['id_kinerja_renstra'][$tahun])) {
                    $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra'][$tahun]);
                    $id_kinerja_renstra = $_REQUEST['id_kinerja_renstra'][$tahun];
                } else {
                    if (isset($_REQUEST['id_semester']) && $_REQUEST['id_semester']) $dataKinerja['id_kinerja_renstra'] = $tahun.$_REQUEST['id_semester'] . $data['id_detail_renstra'];
                    else $dataKinerja['id_kinerja_renstra'] = $tahun.$data['id_detail_renstra'];
                    $id_kinerja_renstra = $dataKinerja['id_kinerja_renstra'];
                }
                $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
                //$result = $dataKinerja;

                if(isset($_REQUEST['is_all']) && $_REQUEST['is_all']==1){
                    $params['kategori_unit']='opd';
                    $units = $this->renstramodel->getUnit($params);
                }else $units = (isset($_REQUEST['id_unit_pj'])?$_REQUEST['id_unit_pj']:'');

                if (isset($units) && $units) {
                    foreach ($units as $key) {
                        if(isset($_REQUEST['is_all']) && $_REQUEST['is_all']==1) {
                            $id_unit =$key->id_unit;
                            $idunit = $key->id_unit;
                            $namaunit = $key->keterangan;
                            $id = $idunit . $_REQUEST['id_daerah_pj'] . '_' . $data['id_detail_renstra'];
                        }else{
                            $id_unit = explode('#', $key);
                            $id = $id_unit[0] . $_REQUEST['id_daerah_pj'] . '_' . $data['id_detail_renstra'];
                            $idunit =$id_unit[0];
                            $namaunit = $id_unit[1];
                        }

                        if(!empty($_REQUEST['id_rpjmd'])){
                            $id_detail = $data['id_detail_renstra'];
                        }else{
                            $id_detail = 'O' . $idunit . '1' . $data['id_detail_renstra'];
                        }
                        $id = $tahun .$id_detail;
                        $dataTarget = array(
                            'id_detail_renstra' => $id_detail,
                            'id_kinerja_renstra' => $id,
                            'tahun' => $tahun,
                            'target_renstra' => $target,
                            'target_rpjmd' => $target,
                            "kode_urut" => $_REQUEST['kode_urut'],
                            "id_unit" => $idunit,
                            'is_aktif' => '1',
                            'user_id' => $_SESSION['user']->id,
                            'last_update' => date("Y-m-d H:i:s")
                        );
                        $this->renstramodel->insertData('renstra_kinerja', $dataTarget);
                    }
                }

                if(!empty($_REQUEST['formula']) && !isset($_REQUEST['id_semester'])){
                    foreach (['1'=>['1','2','3'], '2'=>['4','5','6'], '3'=>['7','8','9'], '4'=>['10','11','12']] as $id_semester=>$bulan){
                        $evaluator = new \Matex\Evaluator();
                        $variabelAlias = array();
                        $variableRegistered = $this->renstramodel->getIndikatorVariabel(array(
                            "id_detail_renstra"=>$data['id_detail_renstra'],
                            "tahun"=>$tahun,
                            "id_semester"=>$id_semester
                        ));
                        foreach ($variableRegistered as $var){
                            $variabelAlias[$var->variabel_alias] = doubleval($var->realisasi);
                        }

                        if(!empty($variabelAlias)) {
                            $evaluator->variables = $variabelAlias;
                            try{
                                foreach ($bulan as $iBulan) {
                                    $result = $this->renstramodel->insertData('renstra_kinerja_bulan', array(
                                        'id_kinerja_renstra' => $id_kinerja_renstra,
                                        'id_detail_renstra' => $data['id_detail_renstra'],
                                        'id_bulan' => $iBulan,
                                        'id_semester' => $id_semester,
                                        'realisasi_bulan' => $evaluator->execute(html_entity_decode($_REQUEST['formula'])),
                                        'user_id' => $_SESSION['user']->id,
                                        'last_update' => date("Y-m-d H:i:s")
                                    ));
                                }
                            } catch (\Matex\Exception $ex){
                                return false;
                            }
                        }
                    }
                }
            }
        }
        return $result;
    }

    private function save_anggaran($id=null,$where=null){
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);

        $data['id_detail_renstra']=$id;
        if($_REQUEST['anggaran']) {
            foreach ($_REQUEST['anggaran'] as $tahun => $anggaran) {
                $dataAnggaran = array(
                    'id_detail_renstra' => $data['id_detail_renstra'],
                    'tahun' => $tahun,
                    'kode_urut' => $_REQUEST['kode_urut'],
                    'id_unit' => $_REQUEST['id_unit'],
                    'target_renstra' => $anggaran,
                    /*'sumber_dana' => $_REQUEST['sumber_dana'][$tahun],*/
                    'id_semester' => (isset($_REQUEST['id_semester'])?$_REQUEST['id_semester']:null),
                    'is_aktif' => '1',
                    'user_id' => $_SESSION['user']->id,
                    'last_update' => date("Y-m-d H:i:s")
                );
                $whereAnggaran = null;
                if (!empty($_REQUEST['id_anggaran_renstra'][$tahun])) {
                    $whereAnggaran = array("id_anggaran_renstra" => $_REQUEST['id_anggaran_renstra'][$tahun]);
                } else {
                    if (isset($_REQUEST['id_semester']) && $_REQUEST['id_semester']) $dataAnggaran['id_anggaran_renstra'] = $tahun.$_REQUEST['id_semester'] . $data['id_detail_renstra'];
                    else $dataAnggaran['id_anggaran_renstra'] = $tahun.$data['id_detail_renstra'];
                }
                $result = $this->renstramodel->insertData('renstra_anggaran', $dataAnggaran, $whereAnggaran);

                if (isset($_REQUEST['id_unit_pj'])) {
                    foreach ($_REQUEST['id_unit_pj'] as $key) {
                        $id_unit = explode('#', $key);
                        $id_detail = 'O'. $id_unit[0] . $_REQUEST['id_daerah_pj'] . $data['id_detail_renstra'];
                        $id = $tahun .$id_detail;
                        $dataTarget = array(
                            'id_detail_renstra' => $id_detail,
                            'id_anggaran_renstra' => $id,
                            'kode_urut' => $_REQUEST['kode_urut'],
                            'id_unit' => $id_unit[0],
                            'tahun' => $tahun,
                            'target_renstra' => $anggaran,
                            'sumber_dana' => $_REQUEST['sumber_dana'][$tahun],
                            'is_aktif' => '1',
                            'user_id' => $_SESSION['user']->id,
                            'last_update' => date("Y-m-d H:i:s")
                        );
                        $this->renstramodel->insertData('renstra_anggaran', $dataTarget);
                    }
                }
            }
        }
        return $result;
    }

    function save(){
        return $this->planningWrite([$this, 'writePlan']);
    }

    private function writePlan(){
        if (empty($_REQUEST) || empty($_REQUEST['uraian']) || empty($_REQUEST['urut']) || empty($_REQUEST['id_renstra']) || empty($_REQUEST['id_parent'])  ) {
            return false;
        }
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);

        if (!empty($_REQUEST['id_detail_renstra'])) {
            $data['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $where = array("id_detail_renstra"=>$_REQUEST['id_detail_renstra']);
        }
        else {
            $where='';
            $data['id_detail_renstra'] = $this->renstramodel->get_next_id("", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $_REQUEST['id_unit'] . "_" . $id_daerah . "_" . $_REQUEST['kategori'] . "_",3);
        }

        $result =$this->save_renstra($data['id_detail_renstra'],$where);
        //endregion

        return $result;

    }

    function saveindikator(){
        return $this->planningWrite([$this, 'writeIndicator']);
    }

    private function writeIndicator(){
        if (empty($_REQUEST) || empty($_REQUEST['id_renstra'])) {
            return false;
        }

        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : 1);

        if (!empty($_REQUEST['id_detail_renstra'])) {
            $data['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $where = array("id_detail_renstra"=>$_REQUEST['id_detail_renstra']);
        }
        else {
            $where='';
            $data['id_detail_renstra'] = $this->renstramodel->get_next_id("", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $_REQUEST['id_unit'] . "_" . $id_daerah . "_" . $_REQUEST['kategori'] . "_",3);
        }

        return $this->save_renstra($data['id_detail_renstra'],$where)
            && $this->save_indikator($data['id_detail_renstra'],$where);
    }

    function deleterenstra(){
        return $this->planningWrite([$this, 'removePlan'], true);
    }

    private function removePlan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return false;
        }

        $renstraDetail = $this->renstramodel->getRenstra(array('id_detail_renstra'=>$_REQUEST['id_detail_renstra']));
        if($renstraDetail->is_indikator == '1'){
            $idUnitBefore = $this->renstramodel->getPjUnit(array("id_rpjmd"=>$_REQUEST['id_detail_renstra']));
        }
        //$this->renstramodel->startTransaction();
        $data = array(
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s"),
            'is_aktif'=>0
        );
        $this->renstramodel->insertData('renstra_anggaran', $data, array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));
        $this->renstramodel->insertData('renstra_kinerja', $data, array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));
        $this->renstramodel->insertData('renstra_detail', $data, array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));
        $this->renstramodel->insertData('renstra_detail', $data, array('id_rpjmd' => $_REQUEST['id_detail_renstra']));
        $this->renstramodel->deleteData('renstra_penanggungjawab_unit', array('id_detail_renstra' => $_REQUEST['id_detail_renstra']));
        $result = $this->renstramodel->insertData('renstra_detail', $data, array('id_parent' => $_REQUEST['id_detail_renstra']));

        if(!empty($idUnitBefore)) {
            foreach ($idUnitBefore as $item) {
                $bro = $this->renstramodel->getRenstra(array("id_unit" => $item->id_unit, "id_parent" => $item->id_detail_renstra_parent, 'is_aktif' => '1'));
                if (empty($bro)) {
                    $this->renstramodel->insertData('renstra_detail', $data, array('id_detail_renstra' => $item->id_detail_renstra_parent));
                }
            }
        }

        return $result && $this->renstramodel->updateAktifRenstra();
    }
    //endregion

    //region anggaran
    function anggaran_ori($kategori=null,$kategori_indikator=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_daerah'] = 1;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['visi'] = $this->renstra_aktif;
        $data['misi'] = $this->renstramodel->getRenstra(array('kategori' => MISI, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>1));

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
        return $this->planningWrite([$this, 'writeBudget'], true);
    }

    private function writeBudget(){

        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra']) || empty($_REQUEST['anggaran']) || empty($_REQUEST['sumber_dana'])) {
            return false;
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
                $dataAnggaran['id_anggaran_renstra'] = $this->renstramodel->get_next_id("", "renstra_anggaran", "id_anggaran_renstra", $_REQUEST['id_detail_renstra'] . "_", 3);
            }
            $result = $this->renstramodel->insertData('renstra_anggaran', $dataAnggaran, $whereAnggaran);
        }


        return !empty($result);
    }

    private function planningWrite(callable $write, bool $requiresDetail = false)
    {
        $db = \Config\Database::connect();
        $user = $_SESSION['user'];
        $role = (int) $user->id_role;
        $id = $_REQUEST['id_detail_renstra'] ?? '';
        $unit = $_REQUEST['id_unit'] ?? '';
        $period = $_REQUEST['id_renstra'] ?? '';
        if (strtolower($this->request->getMethod()) !== 'post' || !in_array($role, [1, 2, 3], true)
            || !is_string($id) || !is_string($unit) || !is_string($period) || ($requiresDetail && $id === '')) {
            return $this->response->setJSON(json_encode($this->failed));
        }
        $detail = $id !== '' ? $db->table('renstra_detail')->where('id_detail_renstra', $id)->get()->getRow() : null;
        if ($id !== '' && (!$detail || ($unit !== '' && $detail->id_unit !== $unit)
                || ($period !== '' && $detail->id_renstra !== $period))) {
            return $this->response->setJSON(json_encode($this->failed));
        }
        $unit = $detail->id_unit ?? $unit;
        $period = $detail->id_renstra ?? $period;
        if ($unit === '' || $period === '' || ($role !== 1 && $unit !== ($user->id_unit ?? null))) {
            return $this->response->setJSON(json_encode(['status' => false, 'message' => 'Renstra berada di luar perangkat daerah akun Anda.']));
        }
        $db->transBegin();
        try {
            if ($write() && $db->transStatus() && $db->transCommit()) {
                return $this->response->setJSON(json_encode($this->success));
            }
        } catch (\Throwable $error) {
            log_message('error', 'Penyimpanan Renstra gagal: {message}', ['message' => $error->getMessage()]);
        }
        $db->transRollback();
        return $this->response->setJSON(json_encode($this->failed));
    }
    //endregion

    function get_variabel(){
        $renstraModel = new RenstraModel();
        $param = empty($_POST) ? $_GET : $_POST;
        $param['limit'] = 10;
        return $this->response->setJSON($renstraModel->getVariabel($param));
    }
}
