<?php

namespace App\Controllers\Renstra;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Visi extends BaseController
{

    private $kategori_renstra;
    public function __construct()
    {
        $this->session = \Config\Services::session();
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }

        $this->kategori_renstra = VISI;
        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status'=>'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status'=>'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status'=>false);
    }

    function index (){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = \App\Filters\AksesInspektorat::active() ? OPD : $_SESSION['user']->id_unit;
        $data['id_pegawai'] = (isset($_SESSION['user']->id_pegawai)?$_SESSION['user']->id_pegawai:'');
        $data['id_daerah'] = (isset($_SESSION['user']->id_daerah)?$_SESSION['user']->id_daerah:1);

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();
        $this->addScript("assets/apps/renstra/visi.js");
        $this->show('renstra/visi', $data);
    }

    function grid () {
        $param = $_REQUEST;
        /*$param['id_unit'] = $_SESSION['user']->id_unit;
        $param['id_daerah'] = $_SESSION['user']->id_daerah;*/

        $data = $this->renstramodel->getRenstra($param);
        return $this->response->setJSON(json_encode(array(
            "data" => $data
        )));
    }

    function get_data () {
        $param = $_REQUEST;
        $data = $this->renstramodel->getRenstra($param);
        return $this->response->setJSON($data);
    }

    function get_periode_renstra () {
        $param = $_REQUEST;
        $data = $this->renstramodel->getRenstraPeriode($param);
        return $this->response->setJSON($data);
    }

    function save(){
        // $this->output->set_content_type('application/json');
        if (empty($_REQUEST) || empty($_REQUEST['periode_mulai']) || empty($_REQUEST['periode_selesai']) ||
            empty($_REQUEST['visi'])) {

            return $this->response->setJSON(json_encode($this->failed));
        }
        $data=$_REQUEST;
        $data['id_unit']='P010';
        $data['id_daerah']='1';
        //$this->renstramodel->startTransaction();

        //region save Renstra
        $id=$_REQUEST['periode_mulai'] . "_" . $_REQUEST['periode_selesai'];
        if(isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' && isset($_REQUEST['id_renstra']) && empty($_REQUEST['id_renstra'])){
            $dataUpdate = array('is_aktif'=>0,
                'user_id'=>$_SESSION['user']->id,
                'last_update'=>date("Y-m-d H:i:s"));
            //$whereUpdate = array("id_renstra"=>$_REQUEST['id_tmp']);
            $whereUpdate = array("is_aktif"=>1);

            $this->renstramodel->insertData('renstra', $dataUpdate, $whereUpdate);
            //$this->renstramodel->insertData('renstra_detail', $dataUpdate, $whereUpdate);
        }

        $dataRenstra = array (
            'id_unit'=>(empty($data['id_unit'])?OPD:$data['id_unit']),
            'periode_mulai'=>$_REQUEST['periode_mulai'],
            'periode_selesai'=>$_REQUEST['periode_selesai'],
            'is_aktif'=>isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' ? "1" : "0",
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );
        $where = null;
        if (isset($_REQUEST['id_renstra']) && !empty($_REQUEST['id_renstra'])) {
            $id_renstra = $_REQUEST['id_renstra'];
            $where = array("id_renstra"=>$_REQUEST['id_renstra']);
        }else {
            $dataRenstra['id_renstra'] = $_REQUEST['periode_mulai'] . "_" . $_REQUEST['periode_selesai'];
            $id_renstra =$dataRenstra['id_renstra'];
        }

        $this->renstramodel->insertData('renstra', $dataRenstra, $where);
        //endregion

        //region save Renstra Detail Visi
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : $_SESSION['user']->id_daerah);
        $dataVisi = array (
            'id_renstra'=>$id_renstra,
            'kategori' => VISI,
            'is_rpjmd'=>($data['id_unit']==OPD?1:0),
            'id_unit'=>$data['id_unit'],
            'id_daerah'=>1,
            'id_parent'=>'0',
            'is_aktif'=>1,
            'urut'=>'1',
            'uraian'=>$_REQUEST['visi'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );

        $whereVisi = null;
        if (isset($_REQUEST['id_renstra']) && !empty($_REQUEST['id_renstra'])) {
            $id_detail_renstra = $_REQUEST['id_renstra'] . "_" . $data['id_unit'] . "_".$id_daerah."_VS_01";
            $whereVisi = array("id_detail_renstra"=>$id_detail_renstra);
        }else {
            $dataVisi['id_detail_renstra'] = $id_renstra. "_" . $data['id_unit'] . "_".$id_daerah."_VS_01";
            $id_detail_renstra =$dataVisi['id_detail_renstra'];
        }
        $result = $this->renstramodel->insertData('renstra_detail', $dataVisi, $whereVisi);

        //endregion

        //  $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $id_detail_renstra));
        for ($tahun = $_REQUEST['periode_mulai']; $tahun <= $_REQUEST['periode_selesai']; $tahun++) {
            $dataPeriode = array(
                "id_detail_renstra"=>$id_detail_renstra,
                "tahun"=>$tahun,
                "is_aktif"=>isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' ? "1" : "0"
            );
            // if($whereVisi) $where = array("id_detail_renstra"=>$id_detail_renstra, "tahun"=>$tahun);
            $this->renstramodel->insertData('renstra_detail_periode', $dataPeriode,'');
        }

        // $result = $this->renstramodel->endTransaction();
        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
}