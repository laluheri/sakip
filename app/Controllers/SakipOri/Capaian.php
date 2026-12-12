<?php
namespace App\Controllers\Sakip;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Capaian extends BaseController
{

    private $kategori_renstra;
    private $renstra_aktif;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: ' . base_url('auth'));
            exit();
        }

        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status' => 'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status' => 'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status' => false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if (empty($this->renstra_aktif)) {
            // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));
            return redirect()->to(site_url('renstra/visi'));
        } else {
            $this->renstra_aktif = $this->renstra_aktif[0];
        }

    }


    function tahunan($kategori_unit=null,$id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = $kategori_unit;
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] = 'Realisasi Kinerja';
        $data['cat']='tahunan';

        $data['user'] = $_SESSION['user'];
       // $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();

        $this->addScript("assets/apps/sakip/capaian_tahun_new.js");
       // var_dump($data);
       $this->show('sakip/capaian_tahun_new', $data);
    }

    function triwulan($kategori_unit=null,$id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = $kategori_unit;
       // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul']='Kinerja';
        $data['cat']='triwulan';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();

        $this->addScript("assets/apps/sakip/capaian_triwulan.js");
        $this->show('sakip/capaian_triwulan', $data);
    }

    function anggaran($kategori_unit=null,$id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['kategori_unit'] = $kategori_unit;
       // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] ='Anggaran';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();
        $data['ncont']='capaian';
        $data['cat']='anggaran';
        if($kategori_unit=='opd') {
            $this->addScript("assets/apps/sakip/capaian_anggaran.js");
            $this->show('sakip/capaian_triwulan', $data);
        }else{
            $this->addScript("assets/apps/sakip/capaian_anggaran_tahun.js");
            $this->show('sakip/capaian_tahun', $data);
        }
    }

    function bulanan($kategori_unit=null,$id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);

        $data['kategori_unit'] = $kategori_unit;
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul']='Kinerja';
        $data['cat']='bulanan';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();

        $this->addScript("assets/apps/sakip/capaian_bulanan.js");
        $this->show('sakip/capaian_bulanan', $data);
    }

    function anggaranb($kategori_unit=null,$id=null){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_MASKMONEY);

        $data['kategori_unit'] = $kategori_unit;
        // $data["unit"] = $this->renstramodel->getUnit($data);
        $data_=$data;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;
        $data['judul'] ='Anggaran';

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;
        $datar['kategori']='VS';
        if(isset($id) && $id) $datar['id_renstra']=$id;
        if(isset($id) && $id) $data['visi'] =$this->renstramodel->getRenstra($datar)[0];
        else $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();
        $data['semester'] = $this->renstramodel->getSemester();
        $data['ncont']='capaian';
        $data['cat']='anggaran';
        if($kategori_unit=='opd') {
            $this->addScript("assets/apps/sakip/capaian_anggaran_bulan.js");
            $this->show('sakip/capaian_bulanan', $data);
        }else{
            $this->addScript("assets/apps/sakip/capaian_anggaran_tahun.js");
            $this->show('sakip/capaian_tahun', $data);
        }
    }

    function grid() {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;
        $param['tahun']="";

        $kategori_unit = $_REQUEST['kategori_unit'];

        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);
            foreach ($data as $key => $item) {
                if(isset($param['bulan']) && $param['bulan']){
                    if (isset($param['with_semester']) && $param['with_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun']));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'with_semester' => 1,'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['id_semester']) && $param['id_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun']));
                        else  $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'id_semester' => $_REQUEST['id_semester'],'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['with_kinerja']) && $param['with_kinerja']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit,'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['with_anggaran']) && $param['with_anggaran']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra));
                }else {
                    if (isset($param['with_semester']) && $param['with_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun']));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'with_semester' => 1));
                    }
                    if (isset($param['id_semester']) && $param['id_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun']));
                        else  $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'id_semester' => $_REQUEST['id_semester']));
                    }
                    if (isset($param['with_kinerja']) && $param['with_kinerja']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit));
                    }
                    if (isset($param['with_anggaran']) && $param['with_anggaran']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra));
                }
            }
        }else $data = $param;

        return $this->response->setJSON($data);
    }

    function gridbulan () {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;
        $param['tahun']="";

        $kategori_unit = $_REQUEST['kategori_unit'];

        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);
            foreach ($data as $key => $item) {
                if(isset($param['bulan']) && $param['bulan']){
                    if (isset($param['with_semester']) && $param['with_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'],'bulan' => $_REQUEST['bulan']));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'with_semester' => 1,'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['id_semester']) && $param['id_semester']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun'],'bulan' => $_REQUEST['bulan']));
                        else  $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit, 'tahun' => $_REQUEST['tahun'], 'id_semester' => $_REQUEST['id_semester'],'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['with_kinerja']) && $param['with_kinerja']) {
                        if ($item->is_indikator == 1) $data[$key]->kinerja = $this->renstramodel->getKinerja(array("id_detail_renstra" => $item->id_detail_renstra,'bulan' => $_REQUEST['bulan']));
                        else $data[$key]->kinerja = $this->renstramodel->getKinerjaSum(array("id_parent" => $item->id_detail_renstra, "id_unit" => $_REQUEST['id_unit'],
                            'kategori' => $item->kategori, 'kode_urut' => $item->kode_urut_full, 'kategori_unit' => $item->kategori_unit,'bulan' => $_REQUEST['bulan']));
                    }
                    if (isset($param['with_anggaran']) && $param['with_anggaran']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra,'bulan' => $_REQUEST['bulan']));
                }
            }
        }else $data = $param;

        return $this->response->setJSON($data);
    }

    function gridanggaran () {
        $param = $_REQUEST;
        $param['with_pj']=true;
        $param['with_unit_pj']=true;
        $param['tahun']="";

        $kategori_unit = $_REQUEST['kategori_unit'];

        if(isset($param['id_unit']) && !empty($param['id_unit'])) {
            $data = $this->renstramodel->getRenstra($param);

            foreach ($data as $key => $item) {
                $params = $param;
                if($item->kategori_unit=='pemda'){
                    if(isset($_REQUEST['tahun'])) $data[$key]->anggaran = $this->renstramodel->getAnggaranSumPemda(array('tahun' => $_REQUEST['tahun'],'kategori'=>$item->kategori));
                    else $data[$key]->anggaran = $this->renstramodel->getAnggaranSumPemda(array('id_renstra' => $item->id_renstra,'kategori'=>$item->kategori));
                }else {
                    if(isset($param['bulan']) && $param['bulan']){
                        if (isset($_REQUEST['id_semester'])) {
                            if ($item->kategori != 'SK') {
                                if (isset($param['id_semester']) && $param['id_semester']) $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra, "id_unit" => $item->id_unit, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori, 'bulan' => $_REQUEST['bulan']));
                            } else {
                                if (isset($param['id_semester']) && $param['id_semester']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori, 'bulan' => $_REQUEST['bulan']));
                            }
                            $data[$key]->pagu = $this->renstramodel->getAnggaran(array("with_tahun" => 1, "id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                        } else {
                            $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("with_tahun" => 1, "id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori, 'bulan' => $_REQUEST['bulan']));
                        }
                    }else {
                        if (isset($_REQUEST['id_semester'])) {
                            if ($item->kategori != 'SK') {
                                if (isset($param['id_semester']) && $param['id_semester']) $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra, "id_unit" => $item->id_unit, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                            } else {
                                if (isset($param['id_semester']) && $param['id_semester']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra, 'id_semester' => $_REQUEST['id_semester'], 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                            }
                            $data[$key]->pagu = $this->renstramodel->getAnggaran(array("with_tahun" => 1, "id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                        } else {
                            if ($item->kategori != 'SK' && $item->is_indikator==1) $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_parent, 'tahun' => $_REQUEST['tahun'], "id_unit" => $item->id_unit, 'kategori' => $item->kategori));
                            else if ($item->kategori != 'SK' && $item->is_indikator!=1) $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'], "id_unit" => $item->id_unit, 'kategori' => $item->kategori));
                            else $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("with_tahun" => 1, "id_detail_renstra" => $item->id_detail_renstra, 'tahun' => $_REQUEST['tahun'], 'kategori' => $item->kategori));
                        }
                    }
                }
                //if(isset($param['with_anggaran']) && $param['with_anggaran']) $data[$key]->anggaran = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $item->id_detail_renstra));
            }

        }else $data = $param;

        return $this->response->setJSON($data);
    }

    function savetahunan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_kinerja_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
            $dataRenstra = array(
                'urut'=>$_REQUEST['urut'],
                'kode_urut'=>$_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        if(isset($_REQUEST['realisasi_renstra'])) {

            /*foreach ($_REQUEST['realisasi'] as $tahun => $realisasi) {
                $dataKinerja = array(
                    'realisasi_renstra' => $realisasi,
                    'user_id' => $_SESSION['user']->id,
                    'last_update' => date("Y-m-d H:i:s")
                );
                $whereKinerja = null;

                if (!empty($_REQUEST['id_kinerja_renstra'][$tahun])) {
                    $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra'][$tahun]);
                }
                $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
            }*/

            $dataKinerja = array(
                'realisasi_renstra' => $_REQUEST['realisasi_renstra'],
                'user_id' => $_SESSION['user']->id,
                'last_update' => date("Y-m-d H:i:s")
            );
            $whereKinerja = null;
            if (!empty($_REQUEST['id_kinerja_renstra'])) {
                $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra']);
            }
            $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
        }

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function savetargettahunan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        $tahun = $_REQUEST['tahun'];
        $data['id_detail_renstra']=$_REQUEST['id_detail_renstra'];
        $id_parent = $tahun.$_REQUEST['id_detail_renstra'];

        if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
            $dataRenstra = array(
                'urut'=>$_REQUEST['urut'],
                'kode_urut'=>$_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        if(isset($_REQUEST['target_renstra'])) {
            $total_target=0;
            foreach ($_REQUEST['target_renstra'] as $semester => $target) {
                if($target=='') $target=0;
                if(!empty($semester) && $semester < 5) {
                    $total_target = $total_target + $target;
                    $dataKinerja = array(
                        'id_detail_renstra' => $data['id_detail_renstra'],
                        'tahun' => $tahun,
                        'target_renstra' => $target,
                        "id_semester" => $semester,
                        'id_parent' => $id_parent,
                        "kode_urut" => $_REQUEST['kode_urut'],
                        "id_unit" => $_REQUEST['id_unit'],
                        'is_aktif' => '1',
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                }else{
                    $dataKinerja = array(
                        'id_detail_renstra' => $data['id_detail_renstra'],
                        'tahun' => $tahun,
                        'target_renstra' => $target,
                        "kode_urut" => $_REQUEST['kode_urut'],
                        "id_unit" => $_REQUEST['id_unit'],
                        'is_aktif' => '1',
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                }
                $whereKinerja = null;

                if (!empty($_REQUEST['id_kinerja_renstra'][$semester])) {
                    $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra'][$semester]);
                } else {
                    if(!empty($semester) && $semester < 5) $dataKinerja['id_kinerja_renstra'] = $tahun.$semester . $data['id_detail_renstra'];
                    else $dataKinerja['id_kinerja_renstra'] = $tahun.$data['id_detail_renstra'];
                }
                $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
               if($semester==5 && $total_target > 0) {
                   $capaian = $this->renstramodel->getKinerja(array("id_kinerja_renstra" => $id_parent));
                   if (!$capaian) {
                       $dataParent = array(
                           "id_kinerja_renstra" => $id_parent,
                           "id_detail_renstra" => $_REQUEST['id_detail_renstra'],
                           "id_unit" => $_REQUEST['id_unit'],
                           "tahun" => $_REQUEST['tahun'],
                           "kode_urut" => $_REQUEST['kode_urut'],
                           'is_aktif' => 1,
                           'user_id' => $_SESSION['user']->id,
                           'last_update' => date("Y-m-d H:i:s")
                       );
                       $this->renstramodel->insertData('renstra_kinerja', $dataParent);
                   }else{
                       $dataUpdate = array(
                           'target_renstra' => $total_target
                       );
                       $this->renstramodel->insertData('renstra_kinerja', $dataUpdate, array('id_kinerja_renstra' => $id_parent));
                   }
               }
            }
        }

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function savetargettahunanbulanan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        $tahun = $_REQUEST['tahun'];
        $data['id_detail_renstra']=$_REQUEST['id_detail_renstra'];
        $id_parent = $tahun.$_REQUEST['id_detail_renstra'];

        if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
            $dataRenstra = array(
                'urut'=>$_REQUEST['urut'],
                'kode_urut'=>$_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        if(isset($_REQUEST['target_renstra'])) {
            $total_target=0;
            foreach ($_REQUEST['target_renstra'] as $bulan => $target) {

                if($bulan > 0 && $bulan < 4) $id_semester =1;
                elseif ($bulan > 3 && $bulan < 7) $id_semester =2;
                elseif ($bulan > 6 && $bulan < 10) $id_semester =3;
                elseif ($bulan > 9) $id_semester =4;

                if($target=='') $target=0;
                if(!empty($bulan) && $bulan < 13) {
                    $total_target = $total_target + $target;
                    $dataKinerja = array(
                        'id_detail_renstra' => $data['id_detail_renstra'],
                        'tahun' => $tahun,
                        'target_renstra' => $target,
                        "id_semester" => $id_semester,
                        'bulan' => $bulan,
                        'id_parent' => $id_parent,
                        "kode_urut" => $_REQUEST['kode_urut'],
                        "id_unit" => $_REQUEST['id_unit'],
                        'is_aktif' => '1',
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                }else{
                    $dataKinerja = array(
                        'id_detail_renstra' => $data['id_detail_renstra'],
                        'tahun' => $tahun,
                        'target_renstra' => $target,
                        "kode_urut" => $_REQUEST['kode_urut'],
                        "id_unit" => $_REQUEST['id_unit'],
                        'is_aktif' => '1',
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                }
                $whereKinerja = null;

                if (!empty($_REQUEST['id_kinerja_renstra'][$bulan])) {
                    $whereKinerja = array("id_kinerja_renstra" => $_REQUEST['id_kinerja_renstra'][$bulan]);
                } else {
                    if(!empty($bulan) && $bulan < 13) $dataKinerja['id_kinerja_renstra'] = $tahun.$id_semester . $data['id_detail_renstra'].$bulan;
                    else $dataKinerja['id_kinerja_renstra'] = $tahun.$data['id_detail_renstra'];
                }
                $result = $this->renstramodel->insertData('renstra_kinerja', $dataKinerja, $whereKinerja);
                if($bulan==13 && $total_target > 0) {
                    $capaian = $this->renstramodel->getKinerja(array("id_kinerja_renstra" => $id_parent));
                    if (!$capaian) {
                        $dataParent = array(
                            "id_kinerja_renstra" => $id_parent,
                            "id_detail_renstra" => $_REQUEST['id_detail_renstra'],
                            "id_unit" => $_REQUEST['id_unit'],
                            "tahun" => $_REQUEST['tahun'],
                            "kode_urut" => $_REQUEST['kode_urut'],
                            'is_aktif' => 1,
                            'user_id' => $_SESSION['user']->id,
                            'last_update' => date("Y-m-d H:i:s")
                        );
                        $this->renstramodel->insertData('renstra_kinerja', $dataParent);
                    }else{
                        $dataUpdate = array(
                            'target_renstra' => $total_target
                        );
                        $this->renstramodel->insertData('renstra_kinerja', $dataUpdate, array('id_kinerja_renstra' => $id_parent));
                    }
                }
            }
        }

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function savetriwulan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
            $dataRenstra = array(
                'faktor_pendorong'=>$_REQUEST['faktor_pendorong'],
                'faktor_penghambat'=>$_REQUEST['faktor_penghambat'],
                'urut'=>$_REQUEST['urut'],
                'kode_urut'=>$_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        $tahun = (isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y"));
        $id = $tahun.$_REQUEST['id_semester'].$_REQUEST['id_detail_renstra'];
        $id_parent = $tahun.$_REQUEST['id_detail_renstra'];

        $dataCapaian = array (
            "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
            "id_parent"=>$id_parent,
            "id_semester"=>$_REQUEST['id_semester'],
            "tahun"=>(isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y")),
            'target_renstra' => $_REQUEST['target_renstra'],
            'realisasi_renstra'=>$_REQUEST['realisasi_renstra'],
            'pendorong'=>$_REQUEST['faktor_pendorong'],
            'penghambat'=>$_REQUEST['faktor_penghambat'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $whereCapaian = null;
        if(!empty($_REQUEST['id_kinerja_renstra'])){
            $whereCapaian = array('id_kinerja_renstra'=>$_REQUEST['id_kinerja_renstra']);
        }else{
            $dataCapaian['id_kinerja_renstra'] = $id;
        }

        $result=$this->renstramodel->insertData('renstra_kinerja', $dataCapaian, $whereCapaian);
        if($result){
            $capaian = $this->renstramodel->getKinerja(array("id_detail_renstra" => $_REQUEST['id_detail_renstra'], 'with_semester'=>1, 'tahun'=>$_REQUEST['tahun']));
            $total_target =0;
            $total_realisasi=0;

            foreach ($capaian as $key => $item) {
                $total_target = $total_target + $item->target_renstra;
                $total_realisasi = $total_realisasi + $item->realisasi_renstra;
            }

            $dataParent = array (
                "id_kinerja_renstra"=>$id_parent,
                "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
                "id_unit" => $_REQUEST['id_unit'],
                "tahun"=>$_REQUEST['tahun'],
                "kode_urut" => $_REQUEST['kode_urut'],
                'is_aktif'=>1,
                'user_id'=>$_SESSION['user']->id,
                'last_update'=>date("Y-m-d H:i:s")
            );
            $this->renstramodel->insertData('renstra_kinerja', $dataParent);

            $dataUpdate = array (
                'target_renstra' => $total_target,
                'realisasi_renstra'=>$total_realisasi
            );
            $this->renstramodel->insertData('renstra_kinerja', $dataUpdate, array('id_kinerja_renstra'=>$id_parent));
        }

        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function saveanggaran()
    {
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        if (isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']) {
            $dataRenstra = array(
                'urut' => $_REQUEST['urut'],
                'kode_urut' => $_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        $tahun = (isset($_REQUEST['tahun']) && $_REQUEST['tahun'] ? $_REQUEST['tahun'] : date("Y"));
        $id = $tahun . $_REQUEST['id_semester'] . $_REQUEST['id_detail_renstra'];
        $id_parent = (isset($_REQUEST['id_semester']) && !empty($_REQUEST['id_semester']) ? $tahun . $_REQUEST['id_detail_renstra'] : null);

        $dataCapaian = array(
            "id_detail_renstra" => $_REQUEST['id_detail_renstra'],
            "id_parent" => $id_parent,
            "id_semester" => (isset($_REQUEST['id_semester']) && !empty($_REQUEST['id_semester']) ? $_REQUEST['id_semester'] : null),
            "id_unit" => $_REQUEST['id_unit'],
            "tahun" => (isset($_REQUEST['tahun']) && $_REQUEST['tahun'] ? $_REQUEST['tahun'] : date("Y")),
            'target_renstra' => $_REQUEST['target_renstra'],
            'realisasi_renstra' => $_REQUEST['realisasi_renstra'],
            'user_id' => $_SESSION['user']->id,
            'last_update' => date("Y-m-d H:i:s")
        );
        $whereCapaian = null;
        if (!empty($_REQUEST['id_anggaran_renstra'])) {
            $whereCapaian = array('id_anggaran_renstra' => $_REQUEST['id_anggaran_renstra']);
        } else {
            $dataCapaian['id_anggaran_renstra'] = $id;
        }

        $result = $this->renstramodel->insertData('renstra_anggaran', $dataCapaian, $whereCapaian);
        /* if($result){
             $capaian = $this->renstramodel->getAnggaran(array("id_detail_renstra" => $_REQUEST['id_detail_renstra'], 'with_semester'=>1, 'tahun'=>$_REQUEST['tahun']));
             $total_target =0;
             $total_realisasi=0;

             foreach ($capaian as $key => $item) {
                 $total_target = $total_target + $item->target_renstra;
                 $total_realisasi = $total_realisasi + $item->realisasi_renstra;
             }

             $dataParent = array (
                 "id_anggaran_renstra"=>$id_parent,
                 "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
                 "tahun"=>$_REQUEST['tahun'],
                 "kode_urut"=>$_REQUEST['kode_urut'],
                 'id_unit' => $_REQUEST['id_unit'],
                 'is_aktif'=>1,
                 'user_id'=>$_SESSION['user']->id,
                 'last_update'=>date("Y-m-d H:i:s")
             );
             $this->renstramodel->insertData('renstra_anggaran', $dataParent);

             $dataUpdate = array (
                 'target_renstra' => $total_target,
                 'realisasi_renstra'=>$total_realisasi
             );
             $this->renstramodel->insertData('renstra_anggaran', $dataUpdate, array('id_anggaran_renstra'=>$id_parent));
             $this->cron_update_anggaran();
         }
         */
        if ($result) {
            $row = $this->renstramodel->get_data_anggaran();
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    function savebulanan(){
            if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
                return $this->response->setJSON(json_encode($this->failed));
            }

            if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
                $dataRenstra = array(
                    'faktor_pendorong'=>$_REQUEST['faktor_pendorong'],
                    'faktor_penghambat'=>$_REQUEST['faktor_penghambat'],
                    'urut'=>$_REQUEST['urut'],
                    'kode_urut'=>$_REQUEST['kode_urut']);
                $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
                $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
            }

            if($_REQUEST['bulan'] > 0 && $_REQUEST['bulan'] < 4) $id_semester =1;
            elseif ($_REQUEST['bulan'] > 3 && $_REQUEST['bulan'] < 7) $id_semester =2;
            elseif ($_REQUEST['bulan'] > 6 && $_REQUEST['bulan'] < 10) $id_semester =3;
            elseif ($_REQUEST['bulan'] > 9) $id_semester =4;

            $tahun = (isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y"));

            $id = $tahun.$id_semester.$_REQUEST['id_detail_renstra'].$_REQUEST['bulan'];
            $id_parent = $tahun.$_REQUEST['id_detail_renstra'];

            $dataCapaian = array (
                "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
                "id_parent"=>$id_parent,
                "id_semester"=>$_REQUEST['id_semester'],
                "bulan"=>$_REQUEST['bulan'],
                "tahun"=>(isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y")),
                'target_renstra' => $_REQUEST['target_renstra'],
                'realisasi_renstra'=>$_REQUEST['realisasi_renstra'],
                'pendorong'=>$_REQUEST['faktor_pendorong'],
                'penghambat'=>$_REQUEST['faktor_penghambat'],
                'user_id'=>$_SESSION['user']->id,
                'last_update'=>date("Y-m-d H:i:s")
            );
            $whereCapaian = null;
            if(!empty($_REQUEST['id_kinerja_renstra'])){
                $whereCapaian = array('id_kinerja_renstra'=>$_REQUEST['id_kinerja_renstra']);
            }else{
                $dataCapaian['id_kinerja_renstra'] = $id;
            }

            $result=$this->renstramodel->insertData('renstra_kinerja', $dataCapaian, $whereCapaian);
            if($result){
                $capaian = $this->renstramodel->getKinerja(array("id_detail_renstra" => $_REQUEST['id_detail_renstra'], 'with_semester'=>1, 'tahun'=>$_REQUEST['tahun'], 'with_bulan'=>1));
                $total_target =0;
                $total_realisasi=0;

                foreach ($capaian as $key => $item) {
                    $total_target = $total_target + $item->target_renstra;
                    $total_realisasi = $total_realisasi + $item->realisasi_renstra;
                }

                $dataParent = array (
                    "id_kinerja_renstra"=>$id_parent,
                    "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
                    "id_unit" => $_REQUEST['id_unit'],
                    "tahun"=>$_REQUEST['tahun'],
                    "kode_urut" => $_REQUEST['kode_urut'],
                    'is_aktif'=>1,
                    'user_id'=>$_SESSION['user']->id,
                    'last_update'=>date("Y-m-d H:i:s")
                );
                $this->renstramodel->insertData('renstra_kinerja', $dataParent);

                $dataUpdate = array (
                    'target_renstra' => $total_target,
                    'realisasi_renstra'=>$total_realisasi
                );
                $this->renstramodel->insertData('renstra_kinerja', $dataUpdate, array('id_kinerja_renstra'=>$id_parent));
            }

            if ($result) {
                return $this->response->setJSON(json_encode($this->success));
            } else {
                return $this->response->setJSON(json_encode($this->failed));
            }
        }

    function saveanggaranbulan(){
        if (empty($_REQUEST) || empty($_REQUEST['id_detail_renstra'])) {
            return $this->response->setJSON(json_encode($this->failed));
        }

        if(isset($_REQUEST['id_detail_renstra']) && $_REQUEST['id_detail_renstra']){
            $dataRenstra = array(
                'urut'=>$_REQUEST['urut'],
                'kode_urut'=>$_REQUEST['kode_urut']);
            $where = array("id_detail_renstra" => $_REQUEST['id_detail_renstra']);
            $this->renstramodel->insertData('renstra_detail', $dataRenstra, $where);
        }

        $tahun = (isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y"));

        if($_REQUEST['bulan'] > 0 && $_REQUEST['bulan'] < 4) $id_semester =1;
        elseif ($_REQUEST['bulan'] > 3 && $_REQUEST['bulan'] < 7) $id_semester =2;
        elseif ($_REQUEST['bulan'] > 6 && $_REQUEST['bulan'] < 10) $id_semester =3;
        elseif ($_REQUEST['bulan'] > 9) $id_semester =4;

        $id = $tahun.$id_semester.$_REQUEST['id_detail_renstra'].$_REQUEST['bulan'];
        $id_parent = (isset($_REQUEST['id_semester']) && !empty($_REQUEST['id_semester'])?$tahun.$_REQUEST['id_detail_renstra']:null);

        $dataCapaian = array (
            "id_detail_renstra"=>$_REQUEST['id_detail_renstra'],
            "id_parent"=>$id_parent,
            "bulan"=>$_REQUEST['bulan'],
            "id_semester"=>(isset($_REQUEST['id_semester']) && !empty($_REQUEST['id_semester'])?$_REQUEST['id_semester']:null),
            "id_unit"=>$_REQUEST['id_unit'],
            "tahun"=>(isset($_REQUEST['tahun'])&& $_REQUEST['tahun']?$_REQUEST['tahun']:date("Y")),
            'target_renstra' => $_REQUEST['target_renstra'],
            'realisasi_renstra'=>$_REQUEST['realisasi_renstra'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $whereCapaian = null;
        if(!empty($_REQUEST['id_anggaran_renstra'])){
            $whereCapaian = array('id_anggaran_renstra'=>$_REQUEST['id_anggaran_renstra']);
        }else{
            $dataCapaian['id_anggaran_renstra'] = $id;
        }

        $result=$this->renstramodel->insertData('renstra_anggaran', $dataCapaian, $whereCapaian);

        if ($result) {
            $row = $this->renstramodel->get_data_anggaran();
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }

    private function cron_update_anggaran(){
        $data = $_REQUEST;
        $tahun = $_REQUEST['tahun'];
        $param['tahun'] = $_REQUEST['tahun'];
        $param['id_unit'] = $_REQUEST['id_unit'];
        $param['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
        $param['id_semester'] = $_REQUEST['id_semester'];

        $row = $this->renstramodel->get_data_anggaran($param);
        if($row){

        }else {
            $param['id_semester']="";
            $rows = $this->renstramodel->get_data_anggaran($param);

            if($rows) {
                foreach ($rows as $key => $item) {
                    if (isset($_REQUEST['id_semester']) && $_REQUEST['id_semester']) $dataAnggaran['id_anggaran_renstra'] = $tahun . $_REQUEST['id_semester'] . $item->id_detail_renstra;
                    else $dataAnggaran['id_anggaran_renstra'] = $tahun . $item->id_detail_renstra;

                    $dataAnggaran = array(
                        'id_detail_renstra' => $item->id_detail_renstra,
                        'tahun' => $tahun,
                        'id_semester' => $_REQUEST['id_semester'],
                        'kode_urut' => $item->kode_urut,
                        'id_unit' => $item->id_unit,
                        'is_aktif' => '1',
                        'user_id' => $_SESSION['user']->id,
                        'last_update' => date("Y-m-d H:i:s")
                    );
                    $result = $this->renstramodel->insertData('renstra_anggaran', $dataAnggaran);
                }
            }
        }
    }
}
