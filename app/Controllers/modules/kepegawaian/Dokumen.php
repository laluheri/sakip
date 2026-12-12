<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 11/12/2018
 * Time: 3:29 PM
 */

class Dokumen extends MY_Controller
{
    function __construct()
    {
        parent::__construct(false,true);
        $this->load->model('kepegawaianmodel');
    }

    function index(){
        if(empty($_POST)) exit;
        $data = $_POST;
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $data['dokumen'] = $this->kepegawaianmodel->getDokumen("",$data['id']);
        $this->show('dokumen', $data);
    }

    function griddokumen($id=null){
        $data = $this->kepegawaianmodel->getDokumen("",$id);
        $count =count($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                "iTotalRecords" => $count,
                "aaData" => $data
            )));
    }
}