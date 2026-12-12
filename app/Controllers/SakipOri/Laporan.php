<?php
namespace App\Controllers\Sakip;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Laporan extends BaseController
{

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

        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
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

                if($_REQUEST['kategori_unit']=='pemda') $data[$key]->anggaran = $this->renstramodel->getAnggaranSumPemda(array("id_renstra" => $item->id_renstra,'kategori'=>$item->kategori));
                else  $data[$key]->anggaran = $this->renstramodel->getAnggaranSum(array("id_detail_renstra" => $item->id_detail_renstra,"id_unit" => $_REQUEST['id_unit'], 'kategori'=>$item->kategori));

            }
        }else $data = $param;

        return $this->response->setJSON($data);
    }

    /** simngbada */

    public function realisasi($kategori=null){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
       // $this->addScript("assets/apps/sakip/lap_simbangda.js");

        $data_=$_REQUEST;
        $data_['id_unit'] = "";
        $data['id_unit'] = $_SESSION['user']->id_unit;
        if($_SESSION['user']->id_role==1) $data["unit"] = $this->renstramodel->findUnit($data_);
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data['kategori'] = ($kategori?$kategori:'all');
        $data['kategori_unit']='opd';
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
    }
}
