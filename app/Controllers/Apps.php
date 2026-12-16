<?php

namespace App\Controllers;
use App\Models\RenstraModel;
use App\Models\MasterModel;

class Apps extends BaseController
{
    private const SHOW_VISITOR_CHART = false;

    public function __construct()
    {
        $this->session = \Config\Services::session();

        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status'=>'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status'=>'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status'=>false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if($this->renstra_aktif){
            // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));

            $this->renstra_aktif = $this->renstra_aktif[0];
        }else{
            header('Location: '.base_url('renstra/visi'));
            //return redirect()->to('auth');
            exit();
           // return redirect()->to(site_url('renstra/visi'));
        }
    }

    public function index()
    {
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            //return redirect()->to('auth');
            exit();
        }
        $data['user'] = $_SESSION['user'];
        //$this->addScript("assets/vendors/js/vendor.bundle.base.js");
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addScript("assets/plugins/flot-charts/jquery.flot.min.js");
        $this->addScript("assets/plugins/flot-charts/jquery.flot.resize.min.js");
        $this->addScript("assets/plugins/flot-charts/jquery.flot.tooltip.min.js");
        $this->addScript("assets/plugins/sparkline/jquery.sparkline.min.js");
        $this->addScript("assets/js/common.js");
          $this->addScript("assets/js/dash.js");
        $this->show('apps/main', $data);
    }

    public function dashboard()
    {
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }

        $data['user'] = $_SESSION['user'];

        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addScript("assets/plugins/highchart/highcharts.js");
        $this->addScript("assets/plugins/highchart/customEvents.js");
        $this->addScript("assets/js/common.js");
        $this->addScript("assets/js/dash.js");

        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['ik'] = $this->renstramodel->getRenstra(array('id_renstra'=>$this->renstra_aktif->id_renstra,'kategori' => TUJUAN,"with_parent"=>1, "id_unit"=>$_SESSION['user']->id_unit,"id_daerah"=>$_SESSION['user']->id_daerah));
        $data['id_renstra']=$this->renstra_aktif->id_renstra;
        $data['visi'] = $this->renstra_aktif;

        $data['visitorChart'] = self::SHOW_VISITOR_CHART && \App\Filters\AksesInspektorat::canReadAll()
            ? $this->visitorChartData() : null;
        $this->show('apps/main', $data);
    }

    private function visitorChartData(): array
    {
        $model = new \App\Models\KunjunganPortalModel();
        if (!$model->available()) {
            return ['available' => false];
        }
        $today = new \DateTimeImmutable('today', new \DateTimeZone($model::TIMEZONE));
        $currentYear = (int) $today->format('Y');
        $firstYear = $model->firstYear() ?? $currentYear;
        $years = range($currentYear, min($currentYear, $firstYear));
        $requestedYear = $this->request->getGet('kunjungan_tahun');
        $year = is_string($requestedYear) && ctype_digit($requestedYear) && in_array((int) $requestedYear, $years, true)
            ? (int) $requestedYear : $currentYear;
        $requestedMonth = $this->request->getGet('kunjungan_bulan');
        $month = is_string($requestedMonth) && ctype_digit($requestedMonth) && (int) $requestedMonth >= 1 && (int) $requestedMonth <= 12
            ? (int) $requestedMonth : (int) $today->format('n');
        $counts = $model->dailyTotals($today->setDate($year, $month, 1), $today);
        return ['available' => true] + compact('years', 'year', 'month', 'counts');
    }

    public function gridrekapcapaian()
    {
        $data = $_REQUEST;
        $eval = $this->renstramodel->getRenstraKinerja($data);
        $count = count($eval);
        return $this->response->setJSON($eval);
    }

    function get_setting_renstra() {
        $param = $_REQUEST;
        if(!isset($param['tag'])) $param['tag']='renstra';

        $data = $this->renstramodel->get_setting_renstra($param);
        return $this->response->setJSON($data);
    }

    function get_data () {
        $param = $_REQUEST;
        $data = $this->renstramodel->getRenstra($param);
        return $this->response->setJSON($data);
    }

    function get_detail(){
        $param = $_REQUEST;
        $data = $this->renstramodel->getDetailKinerja($param);
        return $this->response->setJSON($data);
    }

    function get_urut () {
        $param = $_REQUEST;
        $data = $this->renstramodel->getNoUrut($param);
        return $this->response->setJSON($data);
    }

    function get_unit () {
        $param = $_REQUEST;
        $data = $this->renstramodel->getUnit($param);
        return $this->response->setJSON($data);
    }

    function get_daerah() {
        $param = $_REQUEST;
        $data = $this->renstramodel->getDaerah($param);
        return $this->response->setJSON($data);
    }
    function get_unsur() {
        $param = $_REQUEST;
        $data = $this->renstramodel->getMUnsur($param);
        return $this->response->setJSON($data);
    }

    function get_unsur_unit() {
        $param = $_REQUEST;
        $data = $this->renstramodel->getMUnsurUnit($param);
        return $this->response->setJSON($data);
    }

    function get_pegawai() {
        $param = $_REQUEST;
        $data = $this->renstramodel->getPegawai($param);
        return $this->response->setJSON($data);
    }

    function visi(){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        $data["unit"] = $this->renstramodel->getUnit($data);

        $data["daerah"] = $this->renstramodel->getDaerah($data['id_daerah']);
        $this->addScript("assets/apps/renstra/visi.js");
        $this->show('renstra/visi', $data);
    }


}
