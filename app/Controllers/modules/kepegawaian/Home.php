<?php

/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 11/9/2018
 * Time: 4:45 PM
 */
class Home extends MY_Controller
{
    function __construct()
    {
        parent::__construct(false,true);
        $this->load->model('kepegawaianmodel');
    }

    function home()
    {
        $this->showDashboard('home');
    }

    function index()
    {
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_WIZARD);
        $this->addScript("assets/js/index.min.js");
        $this->showDashboard('home');
    }

    public function getdosen()
    {
        $data = $this->kepegawaianmodel->getsearchpegawai(array('dosen','dosen_lb','dosen_luar','lain'),$_GET['q']);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function gridpegawai()
    {
        $data = $this->kepegawaianmodel->get();
        $count =count($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                "iTotalRecords" => $count,
                "aaData" => $data
            )));
    }

    public function gridunit($id=null)
    {
        $data = $this->kepegawaianmodel->getUnit($id);
        $count =count($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                "iTotalRecords" => $count,
                "aaData" => $data
            )));
    }

    public function getpegawai()
    {
        $data = $this->kepegawaianmodel->getsearchpegawai($_GET['q']);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    function add(){
        $this->addScript("assets/js/biodata.js");
        $this->showDashboard('add');
    }

    function edit(){
        if(empty($_POST)) exit;
        $data = $_POST;
        $this->load->view('edit', $data);
    }

    function unit(){
        if(empty($_POST)) exit;
        $this->load->model('mastermodel');
        $data = $_POST;
        $data['id_pegawai'] = $_POST['id'];
        $data['unit']=$this->mastermodel->getUnitKerja();
        $this->load->view('unit', $data);
    }

}