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
            return redirect()->to(site_url('renstra/visi'));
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

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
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

        $this->addScript("assets/apps/sakip/rencana.js");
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

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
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

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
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

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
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

        $this->addScript("assets/apps/sakip/rencana_anggaran.js");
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

        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);

            foreach ($data as $key => $item) {
                $data[$key]->tag = $this->kategori($item->kategori, $kategori_unit);
                /*if($item->is_indikator==1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'],
                    'kategori'=>$item->kategori,'kode_urut'=>$item->kode_urut_full, 'kategori_unit'=>$item->kategori_unit));
                */

                $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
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
            'is_aktif'=>1,
            'is_rpjmd'=>isset($_REQUEST['kategori_unit']) && $_REQUEST['kategori_unit'] == 'pemda' ? "1" : "0",
            'urut'=>$_REQUEST['urut'],
            'uraian'=>$_REQUEST['uraian'],
            //'definisi_operasional'=>$_REQUEST['definisi_operasional'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );

        $result = $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);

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

        if($_REQUEST['id_unit']=='P010' && isset($_REQUEST['id_unit_pj']) && !empty($_REQUEST['id_unit_pj'])) {
            if (isset($_REQUEST['id_unit_pj']) && $_REQUEST['id_unit_pj']) {
                $this->renstramodel->deleteData('renstra_penanggungjawab_unit', array('id_detail_renstra' => $data['id_detail_renstra']));
                $d['id_detail_renstra'] = $data['id_detail_renstra'];
                $d['id_unit'] = $_REQUEST['id_unit'];
                $d['id_parent'] = $_REQUEST['id_parent'];
                $this->renstramodel->disableRpjmd($d);
                foreach ($_REQUEST['id_unit_pj'] as $key) {
                    $id_unit = explode('#', $key);
                    $id = $id_unit[0] . $_REQUEST['id_daerah_pj'] . '_' . $data['id_detail_renstra'];

                    $dataPeriode = array(
                        'id_penanggungjawab' => $id,
                        "id_detail_renstra" => $data['id_detail_renstra'],
                        "id_parent_renstra" => $_REQUEST['id_gp'],
                        "id_unit" => $id_unit[0],
                        "unit" => $id_unit[1],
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
                    $id_detail_parent = 'O' . $id_unit[0] . $_REQUEST['id_daerah_pj'] . $_REQUEST['id_gp'];
                    $id_detail = 'O' . $id_unit[0] . $_REQUEST['id_daerah_pj'] . $data['id_detail_renstra'];
                    $a = $this->renstramodel->selectData('renstra_detail', 'id_detail_renstra', $id_detail_parent);
                    $b = $this->renstramodel->selectData('renstra_detail', 'id_detail_renstra', $id_detail);

                    $whereA = '';
                    $whereB = '';
                    if ($a) $whereA = array('id_detail_renstra' => $id_detail_parent);
                    if ($b) $whereB = array('id_detail_renstra' => $id_detail);

                    $dataParentRenstra = array(
                        'id_renstra' => $_REQUEST['id_renstra'],
                        'kategori' => $_REQUEST['kategori_parent_pj'],
                        'id_unit' => $id_unit[0],
                        'id_daerah' => $_REQUEST['id_daerah_pj'],
                        'id_detail_renstra' => $id_detail_parent,
                        'id_parent' => $_REQUEST['id_gpp'],
                        'id_rpjmd' => $_REQUEST['id_gp'],
                        'is_aktif' => 1,
                        'is_min' => isset($_REQUEST['is_min']) && $_REQUEST['is_min'] == '1' ? "1" : "0",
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

                   // $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $id_detail_parent));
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
                        'id_unit' => $id_unit[0],
                        'id_daerah' => $_REQUEST['id_daerah_pj'],
                        'id_detail_renstra' => $id_detail,
                        'id_parent' => ($_REQUEST['kategori_pj'] == 'IT' ? $id_detail_parent : $_REQUEST['id_gp']),
                        'id_rpjmd' => $data['id_detail_renstra'],
                        'is_aktif' => 1,
                        'is_min' => isset($_REQUEST['is_min']) && $_REQUEST['is_min'] == '1' ? "1" : "0",
                        'kode_urut' => ($_REQUEST['kategori_pj'] == 'IT' ? substr($_REQUEST['kode_urut'], 0, 5).".#" : substr($_REQUEST['kode_urut'], 0, 3)),
                        'kode_rpjmd' => $_REQUEST['kode_urut'],
                        'urut' => $_REQUEST['urut'],
                        'uraian' => $_REQUEST['uraian'],
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );

                    $this->renstramodel->insertData('renstra_detail', $dataRenstra, $whereB);

                    /*$y['id_detail_renstra'] = $id_detail;
                    $y['id_parent'] = $data['id_detail_renstra'];
                    $y['id_detail_renstra_unit'] = $data['id_detail_renstra'];
                    $r = $this->renstramodel->enableRpjmdNew($y);*/

                   // $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $id_detail));
                    for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                        $dataPeriodeUnit = array(
                            "id_detail_renstra" => $id_detail,
                            "tahun" => $tahun,
                            "is_aktif" => isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                        );
                        $this->renstramodel->insertData('renstra_detail_periode', $dataPeriodeUnit, '');

                    }

                }
                $this->renstramodel->enableRpjmdMisi();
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

                if (!empty($_REQUEST['id_kinerja_renstra'][$tahun])) {
                    $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra'][$tahun]);
                } else {
                    if (isset($_REQUEST['id_semester']) && $_REQUEST['id_semester']) $dataKinerja['id_kinerja_renstra'] = $tahun.$_REQUEST['id_semester'] . $data['id_detail_renstra'];
                    else $dataKinerja['id_kinerja_renstra'] = $tahun.$data['id_detail_renstra'];
                }
                $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
                //$result = $dataKinerja;

                if (isset($_REQUEST['id_unit_pj'])) {
                    foreach ($_REQUEST['id_unit_pj'] as $key) {
                        $id_unit = explode('#', $key);
                        $id_detail = 'O' . $id_unit[0] . $_REQUEST['id_daerah_pj'] . $data['id_detail_renstra'];
                        $id = $tahun .$id_detail;
                        $dataTarget = array(
                            'id_detail_renstra' => $id_detail,
                            'id_kinerja_renstra' => $id,
                            'tahun' => $tahun,
                            'target_renstra' => $target,
                            'target_rpjmd' => $target,
                            "kode_urut" => $_REQUEST['kode_urut'],
                            "id_unit" => $id_unit[0],
                            'is_aktif' => '1',
                            'user_id' => $_SESSION['user']->id,
                            'last_update' => date("Y-m-d H:i:s")
                        );
                        $this->renstramodel->insertData('renstra_kinerja', $dataTarget);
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
        if (empty($_REQUEST) || empty($_REQUEST['uraian']) || empty($_REQUEST['urut']) || empty($_REQUEST['id_renstra']) || empty($_REQUEST['id_parent'])  ) {
            return $this->response->setJSON(json_encode($this->failed));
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

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }

    }

    function saveindikator(){
        if (empty($_REQUEST) || empty($_REQUEST['id_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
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

        $this->save_renstra($data['id_detail_renstra'],$where);
        $result = $this->save_indikator($data['id_detail_renstra'],$where);

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function deleterenstra(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            $this->response->setJSON(json_encode(array('message'=>'Request Bermasalah', 'type'=>'danger')));
            return;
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
        $result = $this->renstramodel->insertData('renstra_detail', $data, array('id_parent' => $_REQUEST['id_detail_renstra']));

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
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
                $dataAnggaran['id_anggaran_renstra'] = $this->renstramodel->get_next_id("", "renstra_anggaran", "id_anggaran_renstra", $_REQUEST['id_detail_renstra'] . "_", 3);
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