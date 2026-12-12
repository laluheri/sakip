<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 05-Nov-18
 * Time: 14:07
 */

class Kepegawaian extends MY_Controller {

    function __construct()
    {
        parent::__construct(false, true);
    }

    function index (){
        $data = array();

        return json_encode(array(
            "content"=> $this->load->view("kepegawaian-dashboard", $data, true),
            "scripts" => $this->getScripts(),
            "styles" => $this->getStyles()
        ));
    }
}