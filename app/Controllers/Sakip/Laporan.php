<?php
namespace App\Controllers\Sakip;
use App\Controllers\BaseController;
use App\Models\MasterModel;
use App\Models\RenstraDokumenModel;
use App\Models\RenstraModel;
use App\Models\KategoriDokumenModel;
class Laporan extends BaseController
{

    private $renstra_aktif;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->curl = \Config\Services::curlrequest();
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: ' . base_url('auth'));
            exit();
        }

        $this->renstramodel = new RenstraModel();
        $this->mastermodel = new MasterModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status' => 'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status' => 'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status' => false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if (empty($this->renstra_aktif)) {
            if (in_array(strtolower(\Config\Services::router()->methodName()),
                ['dokumen', 'griddokumen', 'simpan_dokumen', 'delete_dokumen'], true)) {
                $this->renstra_aktif = null;
                return;
            }
            // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));
            header('Location: '.base_url('renstra/visi'));
            exit();
        } else {
            $this->renstra_aktif = $this->renstra_aktif[0];
        }

    }


    function tahunan($kategori_unit = null)
    {
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = $kategori_unit;
       // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda'] = OPD;
        $data['judul'] = 'Laporan';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        $data['ncont']='laporan';
        $data['cat']='tahunan';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();

        $this->addScript("assets/apps/sakip/lap_capaian_tahun.js");
        $this->show('sakip/capaian_tahun', $data);
    }

    function rpjmd(){
        $this->tahunan('pemda');
    }

    function renstra(){
        $this->tahunan('opd');
    }

    function evaluasi($kategori = null, $id=null)
    {
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data=$_REQUEST;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(isset($tahun) && $tahun) $data['tahun'] = $tahun;
        else $data['tahun']= date("Y");

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data['kategori_unit'] = 'opd';

        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda'] = OPD;
        $data['judul'] = ($kategori=='iku'?'Evaluasi Kinerja Utama':'Evaluasi Program/Kegiatan');

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['kategori']=$kategori;

        $this->addScript("assets/apps/sakip/lap_ljkip.js");
        $this->show('sakip/lap_lkjip', $data);
    }


    function grid () {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;
        $param['tahun']="";

        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);
            foreach ($data as $key => $item) {
                if($item->is_indikator==1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, "rekap"=>1));
                else  $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit));

               /* if($_REQUEST['kategori_unit']=='pemda') $data[$key]->anggaran = $this->renstramodel->getAnggaranSumPemda(array("id_renstra" => $item->id_renstra,'kategori'=>$item->kategori));
                else  $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'], 'kategori'=>$item->kategori));
                */

                if($item->is_indikator==1) $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_parent,"id_unit" => $item->id_unit, 'kategori'=>$item->kategori));
                else $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'], 'kategori'=>$item->kategori));
            }
        }else $data = $param;

        return $this->response->setJSON($data);
    }

    function gridrangking() {
        $param = $_REQUEST;
        $data = array();
        $param['kategori_unit']='opd';

        if(isset($param['tahun']) && !empty($param['tahun'])) {
            $params = $param;
            $parami = $param;
            $paramim = $param;
            $params['kategori']='SK';
            $parami['kategori']='PR';
            $paramim['kategori']='KG';
            $kinerja = $this->renstramodel->getRataKinerja($params);
            $ultimate = $this->renstramodel->getRataKinerja($param);
            $inter =$this->renstramodel->getRataKinerja($parami);
            $immediate =$this->renstramodel->getRataKinerja($paramim);
            $outcome = $this->renstramodel->getRataOutcome($param);
           // $simbangda = $this->renstramodel->getRataSimbangda($param);
            $data = $this->renstramodel->findUnit($param);

            $bulan = date("n");
            $tahun = $param['tahun'];
            if($param['tahun'] && $bulan==1) {
                $tahun= $tahun-1;
                $bulan = 12;
            }else $bulan = $bulan-1;

           /* $datas['url'] = 'https://simbangda.com/2022/api/zoning/' . $bulan . '/' . $tahun;
            $response = $this->curl->request('GET', $datas['url'], ['verify' => false]);
            $zoning = $response->getBody();      */

            foreach ($data as $key => $item) {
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

               /* if($simbangda){
                    foreach($simbangda as $row => $value){
                        if ($value->id_unit == $item->id_unit && $value->tahun== $param['tahun']){
                            $rata_kas = $value->rata_kas;
                            $rata_fisik = $value->rata_fisik;
                        }
                    }
                }*/

              /*  if($zoning){
                    $zonings = json_decode($zoning);
                    foreach ($zonings->result->data as $value) {
                        if ($value->id == $item->id_tmp) {
                            $rata_kas = number_format($value->progres_keuangan, 2);
                            $rata_fisik = number_format($value->progres_fisik, 2);
                        }
                    }
                }*/

                $total_rata = ($rata_kinerja + $rata_kas + $rata_fisik + $rata_ultimate + $rata_inter + $rata_immediate)/4;
               // $total_rata = ($rata_kinerja + $rata_kas + $rata_fisik )/3;
               // echo $total_rata;
                $data[$key]->total_rata = number_format($total_rata,2);
                $data[$key]->rata_kinerja = $rata_kinerja;
                $data[$key]->rata_ultimate = $rata_ultimate;
                $data[$key]->rata_inter = $rata_inter;
                $data[$key]->rata_immediate = $rata_immediate;
                $data[$key]->rata_outcome = number_format($rata_outcome,2);
                $data[$key]->rata_kas = number_format($rata_kas, 2);
                $data[$key]->rata_fisik = number_format($rata_fisik,2);

            }
        }else $data = $param;
        return $this->response->setJSON($data);
    }

    public function rangking($tahun=null,$id_unit=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        $this->addScript("assets/apps/sakip/rangking.js");

        $data_=$_REQUEST;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;
        if(isset($tahun) && $tahun) $data['tahun'] = $tahun;
        else $data['tahun']= date("Y");

        if(isset($id_unit) && !empty($id_unit)) {
            $data_['id_unit_hash']=$id_unit;
            $data['id_unit_hash']=$id_unit;
        }
        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data['kategori'] = 'all';
        $data['kategori_unit']='opd';
        $data['id_pemda']=OPD;
        $data['judul']='Rangking OPD';
        $data['visi'] = $this->renstra_aktif;
        $this->show('sakip/rangking', $data);
    }

    /** Cascading **/
    public function cascading(){
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit("");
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

        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_D3_ORG_CHART);
        $this->addScript("assets/apps/sakip/cascading.js");
        $this->show('sakip/cascading', $data);
    }

    public function tree_cascading(){
        $param = $_REQUEST;

        $data = array();
        if (isset($param['id_unit']) && !empty($param['id_unit'])) {
            $unit = $this->mastermodel->getMUnit(array("id_unit"=>$param['id_unit']));
            $param['kategori_unit'] = $unit->kategori;
            if($unit->kategori == "opd"){
                $param['id_pemda'] = $unit->id_parent;
            }
            else{
                $param['with_all_opd'] = true;
            }
            $param['without_indikator'] = true;

            $data = $this->renstramodel->getRenstra($param);
            $sasaranList = [];
            $idParentList = [];
            foreach ($data as $key=>$item){
                if(!empty($item->id_rpjmd)) {
                    array_push($sasaranList, $item);
                }
                array_push($idParentList, $item->id_detail_renstra);
            }
            foreach ($sasaranList as $item){
                $this->getTreeCascading($data, $item->id_detail_renstra, $idParentList);
            }
        }

        return $this->response->setJSON($data);
    }

    private function getTreeCascading(&$data, $id_parent, $idParentList){
        $param = array('id_parent'=>$id_parent, 'without_indikator'=>true);
        $dataRenstra = $this->renstramodel->getRenstra($param);
        if(!empty($dataRenstra)) {
            foreach ($dataRenstra as $item) {
                if(in_array($item->id_detail_renstra, $idParentList)){
                    continue;
                }
                array_push($data, $item);
                $this->getTreeCascading($data, $item->id_detail_renstra, $idParentList);
            }
        }
    }

    public function indikator_cascading(){
        $param = $_REQUEST;
        $data = array();
        if (isset($param['id_unit']) && !empty($param['id_unit'])) {
            $unit = $this->mastermodel->getMUnit(array("id_unit"=>$param['id_unit']));
            $param['kategori_unit'] = $unit->kategori;
            $param['without_non_indikator'] = '1';
            if($unit->kategori == "opd"){
                $param['id_pemda'] = $unit->id_parent;
            }
            $data = $this->renstramodel->getRenstraKinerja($param);
        }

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

    /** singbada */

    public function realisasi($kategori=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        //$this->addScript("assets/apps/sakip/lap_simbangda.js");
//        $this->addScript("assets/apps/sakip/lap_serapan.js");

        $data_=$_REQUEST;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;
        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data['visi'] = $this->renstra_aktif;
        $data['kategori'] = ($kategori?$kategori:'all');
        $data['kategori_unit']='opd';
        $data['tahun'] = date("Y");
        $data['id_pemda']=OPD;

        switch($data['kategori']){
            case 'zoning': $data['judul']='Zoning Realisasi Fisik & Keuangan';break;
            case 'keuangan': $data['judul']='Data Realisasi Keuangan (Rekap Kota)';break;
            case 'fisik': $data['judul']='Data Realisasi Fisik (Rekap Kota)';break;
            case 'all':$data['judul']='Data Realisasi Fisik dan Keuangan';break;
            case 'kas':$data['judul']='Data Anggaran Kas';break;
            case 'realkas':$data['judul']='Data Realisasi Anggaran Kas';break;
            case 'target':$data['judul']='Data Target Anggaran OPD';break;
        }
        $this->show('sakip/lap_simbangda', $data);

//        $this->show('sakip/lap_serapan', $data);
    }

    public function getRekapSerapan(){
        if(empty($_POST['tahun'])) $_POST['tahun'] = date("Y");
        $rekap = $this->renstramodel->getRealisasiAnggaranUnit($_POST['tahun']);
        return $this->response->setJSON($rekap);
    }

    public function getsimbangda(){
        $data = $_REQUEST;
        switch($data['kategori']){
            case 'zoning': $data['url']='https://simbangda.com/2022/api/zoning/'.$data['bulan'].'/'.$data['tahun'];break;
            case 'keuangan': $data['url']='https://simbangda.com/2022/api/realisasi_keuangan/'.$data['bulan'].'/'.$data['tahun'];break;
            case 'fisik': $data['url']='https://simbangda.com/2022/api/realisasi_fisik/'.$data['bulan'].'/'.$data['tahun'];break;
            case 'all': $data['url']='https://simbangda.com/2022/api/rfk/'.$data['bulan'].'/'.$data['tahun'];break;
            case 'kas': $data['url']='http://103.86.139.181:8080/v1/simda_angkas?tahun='.$data['tahun'].'&bulan='.$data['bulan'].'&tanggal='.$data['tanggal'];break;
            case 'realkas': $data['url']='http://103.86.139.181:8080/v1/simda_angkas_realisasi?tahun='.$data['tahun'].'&bulan='.$data['bulan'].'&tanggal='.$data['tanggal'];break;
            case 'target':
                $unit = $this->renstramodel->getUnit($data);
                if($unit){
                    $id_angkas = explode('.',$unit->id_angkas);
                    $data['kd_urusan']=$id_angkas[0];
                    $data['kd_bidang']=$id_angkas[1];
                    $data['kd_unit']=$id_angkas[2];
                }
                $data['url']='http://103.86.139.181:8080/v1/simda_target_anggaran?tahun='.$data['tahun'].'&bulan='.$data['bulan'].'&kd_urusan='.$data['kd_urusan'].'&kd_bidang='.$data['kd_bidang'].'&kd_unit='.$data['kd_unit'].'&kd_akun=5';
                break;
        }

       $response = $this->curl->request('GET', $data['url'], ['verify' => false]);
        $row = $response->getBody();

        return $this->response->setJSON($row);
    }

    public function syncsimbangda($bulan=null, $tahun=null){
        $data = $_REQUEST;
        $data['bulan']=$bulan;
        $data['tahun']=$tahun;
        if($bulan && $tahun) {
            $data['url'] = 'https://simbangda.com/2022/api/rfk/' . $data['bulan'] . '/' . $data['tahun'];

            $response = $this->curl->request('GET', $data['url'], ['verify' => false]);
            $row = $response->getBody();
            if ($row) {
                $rows = json_decode($row);
                // var_dump($rows->data_realisasi_fisik_keuangan);exit;
                foreach ($rows->data_realisasi_fisik_keuangan as $pp):
                    $dataSim = array(
                        'bulan' => $data['bulan'],
                        'tahun' => $data['tahun'],
                        'kd_kegiatan' => $pp->kd_kegiatan,
                        'kd_program' => $pp->kd_program,
                        'kd_sub_unit' => $pp->kd_sub_unit,
                        'kd_subkegiatan' => $pp->kd_subkegiatan,
                        'kd_urusan' => $pp->kd_urusan,
                        'nama_kegiatan' => $pp->nama_kegiatan,
                        'nama_program' => $pp->nama_program,
                        'nama_sub_unit' => $pp->nama_sub_unit,
                        'nama_subkegiatan' => $pp->nama_subkegiatan,
                        'nama_urusan' => $pp->nama_urusan,
                        'pagu_anggaran' => $pp->pagu_anggaran,
                        'persen_keuangan' => $pp->persen_keuangan,
                        'realisasi_fisik' => $pp->realisasi_fisik,
                        'realisasi_keuangan' => $pp->realisasi_keuangan,
                        'target_fisik' => $pp->target_fisik,
                        'target_keuangan' => $pp->target_keuangan
                    );
                    $this->renstramodel->insertDataSim($dataSim);
                endforeach;
            }
            return $this->response->setJSON($row);
        }
    }

    function progress(){
        $tahun = date("Y");

        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        //$this->addScript("assets/js/common.js");

        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        $data['visi'] = $this->renstra_aktif;
        $data['id_renstra']=$this->renstra_aktif->id_renstra;

        $data['with_parent']=1;
        $data["renstra"] = $this->renstramodel->getRenstra($data);
        $data["tahun"] = $tahun;
        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        // $data['visi'] = $this->renstra_aktif;
        $data['semester'] = $this->renstramodel->getSemester();
        // $data['ik'] = $this->renstramodel->getRenstra(array('kategori' => TUJUAN, "with_parent"=>1,"id_unit"=>$data['id_unit'],"id_daerah"=>$data['id_daerah']));

        $this->addScript("assets/apps/sakip/progress_rekap.js");
        $this->show('sakip/progress_rekap', $data);
    }

    /** LKJIP **/

    public function lkjip(){
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['id_unit'] = $_SESSION['user']->id_unit;
        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit([]);
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;

        $data['user'] = $_SESSION['user'];
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['visi'] = $this->renstra_aktif;

        $this->addScript("assets/plugins/datatables/extensions/Buttons/js/jszip.min.js");
        $this->addScript("assets/plugins/docx-preview/docx-preview.min.js");
        $this->addScript(base_url("assets/apps/sakip/laporan_lkjip.js")."?v=".filemtime(FCPATH."assets/apps/sakip/laporan_lkjip.js"));
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        // An annual report should default to a period covering the current year.
        $year = (int)date('Y');
        if (!$data['visi'] || $year < $data['visi']->periode_mulai || $year > $data['visi']->periode_selesai) {
            $selected = null;
            foreach ($data['periode'] as $period) {
                if ($year >= $period->periode_mulai && $year <= $period->periode_selesai
                    && (!$selected || $period->periode_mulai > $selected->periode_mulai)) {
                    $selected = $period;
                }
            }
            if ($selected) $data['visi'] = $selected;
        }
        $this->show('sakip/laporan_lkjip', $data);
    }

    public function lkjip_generate(){
        ini_set ('memory_limit', '2048M');
        ini_set('max_execution_time', '300');
        $data = $this->request->getPost();
        if (!isset($data['id_renstra'], $data['tahun'], $data['id_unit'])
            || !is_string($data['id_renstra']) || !preg_match('/^\d{4}_\d{4}$/D', $data['id_renstra'])
            || !is_string($data['id_unit']) || !preg_match('/^[A-Za-z0-9_-]+$/D', $data['id_unit'])
            || !is_scalar($data['tahun']) || !preg_match('/^\d{4}$/D', (string)$data['tahun'])) {
            return $this->response->setStatusCode(400)->setJSON(['status'=>false,'message'=>'Pilih periode, tahun dan perangkat daerah yang valid.']);
        }
        if (!\App\Filters\AksesInspektorat::canReadAll() && $data['id_unit'] !== $_SESSION['user']->id_unit) {
            return $this->response->setStatusCode(403)->setJSON(['status'=>false,'message'=>'Akses laporan perangkat daerah tidak diizinkan.']);
        }
        $data['tahun'] = (int)$data['tahun'];
        try {
        helper("Base");
        $renstraModel = new \App\Models\RenstraModel();
        $masterModoel = new \App\Models\MasterModel();
        $renstraPeriode = $renstraModel->getRenstraPeriode(['id_renstra'=>$data['id_renstra']]);
        $unit = $masterModoel->getMUnit(['id_unit'=>$data['id_unit']]);
        if (!$renstraPeriode || !$unit || $data['tahun'] < $renstraPeriode->periode_mulai || $data['tahun'] > $renstraPeriode->periode_selesai) {
            return $this->response->setStatusCode(400)->setJSON(['status'=>false,'message'=>'Tahun laporan harus berada dalam periode Renstra yang dipilih.']);
        }

        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        // region generate template
        $templateProcessor = new \App\Libraries\TemplateProcessor(FCPATH.'assets/template/LKjIP.docx');
        $templateProcessor->setValue('periode_mulai', $renstraPeriode->periode_mulai);
        $templateProcessor->setValue('periode_selesai', $renstraPeriode->periode_selesai);
        $indexTahun = 1;
        for($i=$renstraPeriode->periode_mulai; $i<=$renstraPeriode->periode_selesai; $i++){
            $templateProcessor->setValue('tahun_'.$indexTahun, $i);
            $indexTahun++;
        }
        $templateProcessor->setValue('tahun', $data['tahun']);
        $templateProcessor->setValue('nama_opd', $unit->keterangan);
        $templateProcessor->setImageValue('logo_opd', array(
            'path' => FCPATH.'assets/img/logo_lotara.png',
            'width' => 300,
            'height' => 300,
            'ratio' => true,
        ));
        $templateProcessor->setValue('nama_daerah',$unit->wilayah);
        $templateProcessor->setValue('alamat_opd', $unit->alamat);
        $templateProcessor->setValue('no_telp_opd', $unit->telp);
        $templateProcessor->setValue('url_opd', $unit->website);
        $templateProcessor->setValue('email_opd', $unit->email);
        $templateProcessor->setValue('tgl_ttd', format_tgl(date("Y-m-d")));
        $this->setReportSignatories($templateProcessor, $unit, (int)$data['tahun']);


        //region table 2.1
        $tujuanSasaranIndikatorTahunan = $renstraModel->getTujuanSasaranIndikatorTahunan($data['id_renstra'], $data['id_unit']);
        $tujuan = "";
        foreach ($tujuanSasaranIndikatorTahunan as $key=>$item) {
            $tujuanSasaranIndikatorTahunan[$key]['urut_2_1'] = $item['urut_tujuan'];
            $currentTujuan = $tujuanSasaranIndikatorTahunan[$key]['tujuan'];
            if($tujuan == $tujuanSasaranIndikatorTahunan[$key]['tujuan']){
                $tujuanSasaranIndikatorTahunan[$key]['tujuan'] = "";
            }
            $tujuan = $currentTujuan;
        }
        $templateProcessor->cloneRowAndSetValues('urut_2_1', $tujuanSasaranIndikatorTahunan);
        //endregion

        $urutKategori = 3;
        $kategoriRenstra = $renstraModel->getKategoriRenstra(array('is_indikator'=>'0', 'urut_min'=>$urutKategori));
        $kategoriRenstraIndex = array();
        foreach ($kategoriRenstra as $item){
            array_push($kategoriRenstraIndex, $item->kategori);
        }
        $resntraDetail = $this->getRecursionRenstra($data, 0, $kategoriRenstra);

        //region table 2.2
        $array = array_merge(
            (isset($kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail) ?$kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail: array()),
            (isset($kategoriRenstra[array_search('SS', $kategoriRenstraIndex)]->renstra_detail) ?$kategoriRenstra[array_search('SS', $kategoriRenstraIndex)]->renstra_detail: array())
        );
        usort($array, function($x, $y){
            return sortKodeUrut($x, $y);
        });
        $lastUraian = "";
        $lastSS = "";
        foreach ($array as $key => $item) {
            $array[$key]['urut_2_2'] = $item['urut'];
            $array[$key]['urut_2_4'] = $item['urut'];
            $array[$key]['urut_3_2'] = $item['urut'];
            $array[$key]['urut_3_3'] = $item['urut'];
            $array[$key]['urut_3_4'] = $item['urut'];
            $array[$key]['urut_3_5'] = $item['urut'];
            $array[$key]['urut_3_6'] = $item['urut'];
            $array[$key]['urut_3_7'] = $item['urut'];
            if($array[$key]['kategori'] == 'TJ' && empty($array[$key]['sasaran_strategis'])){
                $array[$key]['sasaran_strategis'] = $array[$key]['uraian'];
            }
            if(!empty($lastUraian) && $lastUraian == $item['uraian']){
                $array[$key]['uraian'] = "";
            }else{
                $lastUraian = $item['uraian'];
            }

            if(!empty($lastSS) && $lastSS == $item['sasaran_strategis']){
                $array[$key]['sasaran_strategis'] = "";
            }else{
                $lastSS = $item['sasaran_strategis'];
            }
        };
        $templateProcessor->cloneRowAndSetValues('urut_2_2', $array);
        $templateProcessor->cloneRowAndSetValues('urut_2_4', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_2', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_3', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_4', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_5', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_6', $array);
        $templateProcessor->cloneRowAndSetValues('urut_3_7', $array);
        //endregion

        //region 2.3
        $tujuanSasaranIndikatorTahun = $renstraModel->getTujuanSasaranIndikatorTahunan($data['id_renstra'], $data['id_unit'], $data['tahun']);
        $tujuan = "";
        foreach ($tujuanSasaranIndikatorTahun as $key => $item) {
            $tujuanSasaranIndikatorTahun[$key]['urut_2_3'] = $item['urut_tujuan'];
            $currentTujuan = $tujuanSasaranIndikatorTahun[$key]['tujuan'];
            if($tujuan == $tujuanSasaranIndikatorTahun[$key]['tujuan']){
                $tujuanSasaranIndikatorTahun[$key]['tujuan'] = "";
            }
            $tujuan = $currentTujuan;
        }
        $templateProcessor->cloneRowAndSetValues('urut_2_3', $tujuanSasaranIndikatorTahun);
        //endregion

        //region 2.5
        $array = array_merge(
            (isset($kategoriRenstra[array_search('PR', $kategoriRenstraIndex)]->renstra_detail) ? $kategoriRenstra[array_search('PR', $kategoriRenstraIndex)]->renstra_detail:array()),
            (isset($kategoriRenstra[array_search('KG', $kategoriRenstraIndex)]->renstra_detail) ? $kategoriRenstra[array_search('KG', $kategoriRenstraIndex)]->renstra_detail:array()),
            (isset($kategoriRenstra[array_search('SK', $kategoriRenstraIndex)]->renstra_detail) ? $kategoriRenstra[array_search('SK', $kategoriRenstraIndex)]->renstra_detail:array())
        );
        usort($array, function($x, $y){
            return sortKodeUrut($x, $y);
        });
        $lastUraian = "";
        $lastUraianParent = "";
        $lastIndikatorParent = "";
        $lastCapaianParent = "";
        foreach ($array as $key => $item) {
            $array[$key]['urut_2_5'] = $item['urut'];
            $array[$key]['urut_3_8'] = $item['urut'];
            $array[$key]['urut_3_9'] = $item['urut'];
            if(!empty($lastUraian) && $lastUraian == $item['uraian']){
                $array[$key]['uraian'] = "";
            }else{
                $lastUraian = $item['uraian'];
            }

            if(!empty($lastUraianParent) && $lastUraianParent == $item['uraian_tujuan_sasaran']){
                $array[$key]['uraian_tujuan_sasaran'] = "";
            }else{
                $lastUraianParent = $item['uraian_tujuan_sasaran'];
            }

            if(!empty($lastIndikatorParent) && $lastIndikatorParent == $item['indikator_sasaran_tujuan']){
                $array[$key]['indikator_sasaran_tujuan'] = "";
            }else{
                $lastIndikatorParent = $item['indikator_sasaran_tujuan'];
            }

            if(!empty($lastCapaianParent) && $lastCapaianParent == $item['persen_capaian_tujuan_sasaran']){
                $array[$key]['persen_capaian_tujuan_sasaran'] = "";
            }else{
                $lastCapaianParent = $item['persen_capaian_tujuan_sasaran'];
            }
        };
        $templateProcessor->cloneRowAndSetValues('urut_2_5', $array);

        $arrayPrependTujuan = array_merge($array,
            (isset($kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail) ? $kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail: array()));
        usort($arrayPrependTujuan, function($x, $y){
            return sortKodeUrut($x, $y);
        });
        $lastUraianParent = "";
        foreach ($arrayPrependTujuan as $key=>$item){
            if($item['kategori'] == 'TJ') {
                $arrayPrependTujuan[$key]['urut_3_8'] = $item['urut'];
                $arrayPrependTujuan[$key]['uraian_tujuan_sasaran'] = $item['uraian'];
                $arrayPrependTujuan[$key]['uraian'] = '';
                $arrayPrependTujuan[$key]['indikator_sasaran_tujuan'] = $item['indikator'];
                $arrayPrependTujuan[$key]['indikator'] = '';
                $arrayPrependTujuan[$key]['persen_capaian_tujuan_sasaran'] = $item['persen_capaian'];
                $arrayPrependTujuan[$key]['persen_capaian'] = '';

                if (!empty($lastUraianParent) && $lastUraianParent == $arrayPrependTujuan[$key]['uraian_tujuan_sasaran']) {
                    $arrayPrependTujuan[$key]['uraian_tujuan_sasaran'] = "";
                } else {
                    $lastUraianParent = $arrayPrependTujuan[$key]['uraian_tujuan_sasaran'];
                }
            }
        }
        $templateProcessor->cloneRowAndSetValues('urut_3_8', $arrayPrependTujuan);

        $arrayUnikProgramKegiatan = array();
        foreach ($array as $key => $item) {
            if(!empty($item['uraian'])){
                array_push($arrayUnikProgramKegiatan, $item);
            }
        }
        $templateProcessor->cloneRowAndSetValues('urut_3_9', $arrayUnikProgramKegiatan);
        //endregion

        $folder = WRITEPATH.'lkjip'.DIRECTORY_SEPARATOR;
        if (!is_dir($folder) && !mkdir($folder, 0700, true) && !is_dir($folder)) {
            throw new \RuntimeException('Cannot create report directory.');
        }
        $token = bin2hex(random_bytes(24));
        $fileName = $folder.$token.'.docx';
        $templateProcessor->saveAs($fileName);
        if (!is_file($fileName) || filesize($fileName) === 0) {
            throw new \RuntimeException('Report file was not created.');
        }
        $_SESSION['lkjip_generated'] = ['token'=>$token,'unit'=>$data['id_unit'],
            'name'=>'LKjIP_'.$data['id_renstra'].'_'.$data['id_unit'].'_'.$data['tahun'].'.docx'];
        // Send the document in the original authenticated request for the inline viewer.
        // This avoids a second download request and any session/redirect problems.
        if (($data['preview'] ?? '') === 'inline') {
            $document = file_get_contents($fileName);
            if ($document === false) throw new \RuntimeException('Report file cannot be read.');
            return $this->response
                ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
                ->setHeader('Content-Disposition', 'inline; filename="'.$_SESSION['lkjip_generated']['name'].'"')
                ->setHeader('Cache-Control', 'private, no-store')
                ->setHeader('X-LKJIP-No-Data', empty($tujuanSasaranIndikatorTahun) ? '1' : '0')
                ->setBody($document);
        }
        return $this->response->setJSON(['status'=>true,'url'=>'/sakip/laporan/lkjip_file/'.$token,'filename'=>$_SESSION['lkjip_generated']['name'],
            'warning'=>empty($tujuanSasaranIndikatorTahun) ? 'Data tujuan/sasaran dan indikator tahun terpilih belum tersedia. Periksa isi laporan.' : null]);
        } catch (\Throwable $e) {
            log_message('error', 'LKjIP generation failed: '.$e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['status'=>false,'message'=>'Laporan gagal dibuat. Silakan cek log aplikasi.']);
        }
    }

    public function lkjip_file($token = '')
    {
        $report = $_SESSION['lkjip_generated'] ?? [];
        if (!preg_match('/^[a-f0-9]{48}$/D', $token) || empty($report['token']) || !hash_equals($report['token'], $token)
            || (!\App\Filters\AksesInspektorat::canReadAll() && $report['unit'] !== $_SESSION['user']->id_unit)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $file = WRITEPATH.'lkjip'.DIRECTORY_SEPARATOR.$token.'.docx';
        if (!is_file($file)) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return $this->response->download($file, null, true)->setFileName($report['name']);
    }

    private $lkjipRowsByCategory = [];

    private function getRecursionRenstra($param, $indexKategori, &$kategori, $parent = null){
        if (empty($parent)) $this->lkjipRowsByCategory = [];
        $category = $kategori[$indexKategori]->kategori;
        if (!isset($this->lkjipRowsByCategory[$category])) {
            $renstraModel = new \App\Models\RenstraModel();
            $rows = $renstraModel->getRenstraDetailLKJIP($param['tahun'], $param['id_renstra'], $param['id_unit'], null, "'".$category."'");
            $byParent = [];
            foreach ($rows as $row) $byParent[(string)$row['id_parent']][] = $row;
            $this->lkjipRowsByCategory[$category] = ['all'=>$rows, 'byParent'=>$byParent];
        }
        $cache = $this->lkjipRowsByCategory[$category];
        $renstraDetail = empty($parent) ? $cache['all'] : ($cache['byParent'][(string)$parent['id_detail_renstra']] ?? []);
        if(!isset($kategori[$indexKategori]->renstra_detail)){
            $kategori[$indexKategori]->renstra_detail = array();
        }
        foreach ($renstraDetail as $key=>$detail) {
            if (empty($parent)) {
                $renstraDetail[$key]['urut'] = $detail['kode_urut'] . "." . $detail['urut'];
            } else {
                $renstraDetail[$key]['urut'] = $parent['urut'] . "." . $detail['urut'];
                if($parent['kategori'] == 'TJ' || $parent['kategori'] == 'SS'){
                    $renstraDetail[$key]['uraian_tujuan_sasaran'] = $parent['uraian'];
                    $renstraDetail[$key]['indikator_sasaran_tujuan'] = $parent['indikator'];
                    $renstraDetail[$key]['persen_capaian_tujuan_sasaran'] = $parent['persen_capaian'];
                }
                else if(!empty($parent['uraian_tujuan_sasaran'])){
                    $renstraDetail[$key]['uraian_tujuan_sasaran'] = $parent['uraian_tujuan_sasaran'];
                    $renstraDetail[$key]['indikator_sasaran_tujuan'] = $parent['indikator_sasaran_tujuan'];
                    $renstraDetail[$key]['persen_capaian_tujuan_sasaran'] = $parent['persen_capaian_tujuan_sasaran'];
                }
            }
            $renstraDetail[$key]['pagu_anggaran'] = $renstraDetail[$key]['pagu_anggaran'] != null ? number_format($renstraDetail[$key]['pagu_anggaran'], '0', ',', '.'):'';
            $renstraDetail[$key]['realisasi_anggaran'] = $renstraDetail[$key]['realisasi_anggaran'] != null ? number_format($renstraDetail[$key]['realisasi_anggaran'], '0', ',', '.'):'';
            $renstraDetail[$key]['persen_capaian'] = $renstraDetail[$key]['persen_capaian'] != null ? number_format($renstraDetail[$key]['persen_capaian'], '2', ',', '.'):'';
            $renstraDetail[$key]['persen_anggaran'] = $renstraDetail[$key]['persen_anggaran'] != null ? number_format($renstraDetail[$key]['persen_anggaran'], '2', ',', '.'):'';
        }

        $kategori[$indexKategori]->renstra_detail = array_merge($kategori[$indexKategori]->renstra_detail, $renstraDetail);
        $arrayIdDetailRenstra = array();
        if($indexKategori < count($kategori) - 1) {
            foreach ($renstraDetail as $key=>$detail){
                if(!in_array($detail['id_detail_renstra'], $arrayIdDetailRenstra)) {
                    $renstraDetail[$key]['child'] = $this->getRecursionRenstra($param, $indexKategori + 1, $kategori, $renstraDetail[$key]);
                    array_push($arrayIdDetailRenstra, $detail['id_detail_renstra']);
                }
            }
        }
        return $renstraDetail;
    }

    /** dokumen */
    public function dokumen(){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data=$_REQUEST;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(isset($tahun) && $tahun) $data['tahun'] = $tahun;
        else $data['tahun']= date("Y");

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data['kategori_unit'] = 'opd';

        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda'] = OPD;
        $data['judul'] = 'Dokumen';

        $data['user'] = $_SESSION['user'];
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['kategori']='opd';

        $data['tahun_dokumen'] = $data['visi']
            ? range((int) $data['visi']->periode_mulai, (int) $data['visi']->periode_selesai)
            : (new RenstraDokumenModel())->tahunTersedia(
                \App\Filters\AksesInspektorat::canReadAll() ? null : $data['user']->id_unit
            );

        $kategorimodel = new KategoriDokumenModel();
        $data['kategori_dokumen'] = $kategorimodel->where("is_aktif",'1')->orderBy('urut', 'asc')->findAll();

        $this->addScript("assets/apps/sakip/dokumen.js");
        $this->show('sakip/lap_dokumen', $data);
    }

    public function griddokumen(){
        $param = $_REQUEST;
        if(!empty($_SESSION['user']->id_unit) && !\App\Filters\AksesInspektorat::canReadAll())  $param['id_unit'] = $_SESSION['user']->id_unit;
        if(isset($param['admin']) && $param['admin']) $param['id_unit']='';
        $dokumenmodel = new RenstraDokumenModel();
        $data = $dokumenmodel->getDokumen($param);
        $count = count($data);
        return $this->response->setJSON(json_encode(array(
            "iTotalRecords" => $count,
            "aaData" => $data
        )));
    }

    public function simpan_dokumen(){
        $data = $_REQUEST;
        if (array_key_exists('id_renstra', $data) && $data['id_renstra'] === '') {
            $data['id_renstra'] = null;
        }
        $data['id_user'] = $_SESSION['user']->id_user;
        $data['timestamp'] = date("Y-m-d h:i:s");
        $data['user_id'] = $_SESSION['user']->id_user;
        $data['last_update'] = date("Y-m-d h:i:s");
        if(!isset($data['is_aktif'])) $data['is_aktif']=0;
        // Preserve the stored path on edits and prevent same-name uploads replacing another document.
        unset($data['path_dokumen']);
        if(!empty($_FILES) && isset($_FILES['upload']) && !empty($_FILES['upload']['name'])) {
            $results = do_uploaded_file("dokumen/".date("Y")."/".date("m"), "upload", "", bin2hex(random_bytes(16)));

            if($results['status']){
                $data["path_dokumen"] = "uploads/" . $results['file_loc'];
            }else{
                return json_encode(['status' => false, 'message' => $results['reason']]);
            }
        }

        $dokumenmodel = new RenstraDokumenModel();
        if (empty($data['id_dokumen'])) {
            $data['id_dokumen'] = $this->microtime();
            $result = $dokumenmodel->insert($data);
        }else $result = $dokumenmodel->update(array('id_dokumen'=>$data['id_dokumen']),$data);
        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    public function delete_dokumen(){
        $data = $_REQUEST;
        $data['id_user'] = $_SESSION['user']->id_user;
        $data['timestamp'] = date("Y-m-d h:i:s");
        if(!isset($data['is_aktif'])) $data['is_aktif']=2;
        $dokumenmodel = new RenstraDokumenModel();
        $result = $dokumenmodel->update(array('id_dokumen'=>$data['id_dokumen']),$data);
        if ($result) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    private function setReportSignatories($template, $unit, int $year): void
    {
        $model = new \App\Models\PejabatLaporanModel();
        $head = $model->forUnit($unit, $year);
        $pemda = $this->mastermodel->getMUnit(['id_unit'=>OPD]);
        $bupati = $model->forUnit($pemda, $year);
        $template->setValue('nama_kepala', trim($head->nama) !== '' ? $head->nama : '(Nama pejabat belum diatur)');
        $template->setValue('nip_kepala', $head->nip);
        $template->setValue('nip_label', $head->nip !== '' ? 'NIP. '.$head->nip : '');
        $template->setValue('jabatan_kepala', $head->jabatan);
        $template->setValue('nama_bupati', trim($bupati->nama) !== '' ? $bupati->nama : '(Nama Bupati belum diatur)');
        $template->setValue('jabatan_bupati', $bupati->jabatan);
    }

    /** PK **/
    public function pk(){
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['id_unit'] = $_SESSION['user']->id_unit;
        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit([]);
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;

        $data['user'] = $_SESSION['user'];
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['visi'] = $this->renstra_aktif;
        $data['judul'] = 'PK';

        $this->addScript("assets/apps/sakip/laporan_pk.js");
        $this->show('sakip/laporan_pk', $data);
    }

    public function generate_pk(){
        ini_set ('memory_limit', '2048M');
        ini_set('max_execution_time', '300');
        $data= $_REQUEST;
        if(empty($data['id_renstra']) || empty($data['tahun']) || empty($data['id_unit'])){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        helper("Base");
        $renstraModel = new \App\Models\RenstraModel();
        $masterModoel = new \App\Models\MasterModel();
        $renstraPeriode = $renstraModel->getRenstraPeriode(['id_renstra'=>$data['id_renstra']]);
        $unit = $masterModoel->getMUnit(['id_unit'=>$data['id_unit']]);

        // region generate template
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        $pkTemplate = $unit->id_unit === OPD ? 'PK_Pemda.docx' : 'PK.docx';
        $templateProcessor = new \App\Libraries\TemplateProcessor(FCPATH.'assets/template/'.$pkTemplate);
        $templateProcessor->setValue('periode_mulai', $renstraPeriode->periode_mulai);
        $templateProcessor->setValue('periode_selesai', $renstraPeriode->periode_selesai);
        $indexTahun = 1;
        for($i=$renstraPeriode->periode_mulai; $i<=$renstraPeriode->periode_selesai; $i++){
            $templateProcessor->setValue('tahun_'.$indexTahun, $i);
            $indexTahun++;
        }
        $templateProcessor->setValue('tahun', $data['tahun']);
        $templateProcessor->setValue('nama_opd', $unit->keterangan);
        $templateProcessor->setImageValue('logo_opd', array(
            'path' => 'assets/img/logo_lotara.png',
            'width' => 100,
            'height' => 100,
            'ratio' => true,
        ));
        $templateProcessor->setValue('nama_daerah',$unit->wilayah);
        $templateProcessor->setValue('alamat_opd', $unit->alamat);
        $templateProcessor->setValue('no_telp_opd', $unit->telp);
        $templateProcessor->setValue('url_opd', $unit->website);
        $templateProcessor->setValue('email_opd', $unit->email);
        $templateProcessor->setValue('tgl_ttd', format_tgl(date("Y-m-d")));
        $this->setReportSignatories($templateProcessor, $unit, (int)$data['tahun']);


        $urutKategori = 3;
        $kategoriRenstra = $renstraModel->getKategoriRenstra(array('is_indikator'=>'0', 'urut_min'=>$urutKategori));
        $kategoriRenstraIndex = array();
        foreach ($kategoriRenstra as $item){
            array_push($kategoriRenstraIndex, $item->kategori);
        }
        $resntraDetail = $this->getRecursionRenstra($data, 0, $kategoriRenstra);
        $pk = array_merge(
            (isset($kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail) ?$kategoriRenstra[array_search('TJ', $kategoriRenstraIndex)]->renstra_detail: array()),
            (isset($kategoriRenstra[array_search('SS', $kategoriRenstraIndex)]->renstra_detail) ?$kategoriRenstra[array_search('SS', $kategoriRenstraIndex)]->renstra_detail: array())
        );
        usort($pk, function($x, $y){
            return sortKodeUrut($x, $y);
        });

        $i=0;
        foreach ($pk as $key=>$item){
            $i ++;
            $pk[$key]['urut_pk'] = $item['urut'];
            $pk[$key]['urut_pk_no'] = $i;
            $pk[$key]['sasaran_strategis'] = !empty($item['sasaran_strategis']) ? $item['sasaran_strategis'] : $item['uraian'];
        }
        $templateProcessor->cloneRowAndSetValues('urut_pk_no', $pk);
        $anggaran = $renstraModel->getRenstraAnggaranLKJIP($data['tahun'],$data['id_renstra'], $data['id_unit'], "'PR'");

        $i=0;
        foreach ($anggaran as $key=>$value){
            $i ++;
            $anggaran[$key]['urut_real_anggaran_no'] = $i;
            $anggaran[$key]['uraian'] = ucwords(strtolower($anggaran[$key]['uraian']));
        }
        $templateProcessor->cloneRowAndSetValues('urut_real_anggaran_no', $anggaran);

        $folder = "uploads/pk/".date("Ym") ."/";
        $fileName = $folder . (\App\Filters\AksesInspektorat::active() ? bin2hex(random_bytes(16)) : $data['id_renstra'] . $data['id_unit'] . $data['tahun']). '.docx';
        if (!file_exists($folder)) {
            mkdir($folder, 755, true);
        }
        $templateProcessor->saveAs($fileName);
        //endregion
        return $this->response->setJSON(['status'=>true,'url'=>base_url($fileName).'?v='.date('Ymdhis')]);
    }
}
