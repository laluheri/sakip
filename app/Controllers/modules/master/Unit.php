<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 11/9/2018
 * Time: 3:36 PM
 */

class Unit extends MY_Controller {

    function __construct()
    {
        parent::__construct(false, true);
        $this->load->model('mastermodel');

        $this->success = array('message'=>'Proses simpan berhasil', 'type'=>'success');
        $this->delete = array('message'=>'Hapus data berhasil', 'type'=>'success');
        $this->failed = array('message'=>'Proses simpan gagal', 'type'=>'error');
    }

    function index (){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addScript("assets/js/unit.min.js");
        $this->showDashboard('unit');
    }

    function gridunit(){
        $data = $this->mastermodel->getUnitKerja();
        $count =count($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                "iTotalRecords" => $count,
                "aaData" => $data
            )));
    }

    function simpanunit(){
        if(empty($_REQUEST)) exit;
        if(!empty($_REQUEST['id_parent'])) $sparent= $_REQUEST['id_parent'];
        else $sparent=0;

        $data = array(
            'id_unit'=>$_REQUEST['id_unit'],
            'unit'=>$_REQUEST['unit'],
            'kategori'=>$_REQUEST['kategori'],
            'kode'=>$_REQUEST['kode'],
            'id_parent'=>$sparent,
            'wilayah'=>$_REQUEST['wilayah'],
            'is_aktif'=>1,
            'last_update'=>date("Y-m-d H:i:s"),
            'user_id'=>$this->getLogin()->id
        );
        if($this->mastermodel->save('smartgov.m_unit',$data)) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    function deleteunit(){
        if(empty($_REQUEST)) exit;
        $data=array('id_unit'=>$_REQUEST['id_unit']);
        if($this->mastermodel->delete('smartgov.m_unit',$data)) echo json_encode($this->delete);
        else echo json_encode($this->failed);
    }
}