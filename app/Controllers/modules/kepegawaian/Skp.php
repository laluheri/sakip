<?php
class Skp extends MY_Controller
{
    function __construct()
    {
        parent::__construct(true);
        $this->load->model('kepegawaianmodel');
    }

    function index(){
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_EDITOR);

        $data = array();
        $this->showDashboard('skp/skp', $data);
    }

}