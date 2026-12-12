<?php
namespace App\Controllers\Renstra;
use App\Controllers\BaseController;
use App\Models\RenstraModel;

class Misi extends BaseController
{

    private $kategori_renstra;
    private $renstra_aktif;
    public function __construct()
    {
        $this->session = \Config\Services::session();
        if(!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: '.base_url('auth'));
            exit();
        }
        $this->kategori_renstra = MISI;
        $this->renstramodel = new RenstraModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status'=>'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status'=>'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status'=>false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if(empty($this->renstra_aktif)){
           // $this->session->set_flashdata('messages', json_decode(json_encode(array("msg"=>"Tidak ada Periode Aktif", "status"=>"error"))));
            return redirect()->to(site_url('renstra/visi'));
        }else{
            $this->renstra_aktif = $this->renstra_aktif[0];
        }

    }

    function index (){
        $this->addPlugins($this::$PLUGINS_EDITOR);
        $this->addPlugins($this::$PLUGINS_DATATABLE);
        $this->addPlugins($this::$PLUGINS_SELECT2);
        $data['user'] = $_SESSION['user'];
        $data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = $_SESSION['user']->id_daerah;

        $data["unit"] = $this->renstramodel->getUnit();
        $data["daerah"] = $this->renstramodel->getDaerah();

        $data['visi'] = $this->renstra_aktif;
        $this->addScript("assets/apps/renstra/misi.js");
        $this->show('renstra/misi', $data);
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

    function save(){
       // $this->output->set_content_type('application/json');
       if (empty($_REQUEST) || empty($_REQUEST['misi']) || empty($_REQUEST['urut']) || empty($_REQUEST['id_renstra']) ) {
            return $this->response->setJSON(json_encode($this->failed));
        }

       // $this->renstramodel->startTransaction();

        //region save Renstra Detail Misi
        $id_daerah = (!empty($_REQUEST['id_daerah']) ? $_REQUEST['id_daerah'] : $_SESSION['user']->id_daerah);
        $data = array (
            'id_renstra'=>$_REQUEST['id_renstra'],
            'kategori' => $_REQUEST['kategori'],
            'is_rpjmd'=>($_REQUEST['id_unit']==OPD?1:0),
            'id_unit'=>$_REQUEST['id_unit'],
            'id_daerah'=>$id_daerah,
            'id_parent'=>$_REQUEST['id_parent'],
            'is_aktif'=>isset($_REQUEST['is_aktif']) && $_REQUEST['is_aktif'] == '1' ? "1" : "0",
            'urut'=>$_REQUEST['urut'],
            'uraian'=>$_REQUEST['misi'],
            'user_id'=>$_SESSION['user']->id,
            'last_update'=>date("Y-m-d H:i:s")
        );

        $where = null;
        if (!empty($_REQUEST['id_detail_renstra'])) {
            $data['id_detail_renstra'] = $_REQUEST['id_detail_renstra'];
            $where = array("id_detail_renstra"=>$_REQUEST['id_detail_renstra']);
        }
        else {
            $data['id_detail_renstra'] = $this->renstramodel->get_next_id("smartgov", "renstra_detail", "id_detail_renstra", $_REQUEST['id_renstra'] . "_" . $_REQUEST['id_unit'] . "_" . $id_daerah . "_" . $this->kategori_renstra . "_", 2);
        }

        $result = $this->renstramodel->insertData('renstra_detail', $data, $where);

        if(isset($_REQUEST['is_aktif_periode'])){
            $this->renstramodel->deleteData('renstra_detail_periode', array('id_detail_renstra' => $data['id_detail_renstra']));
            for ($tahun = $this->renstra_aktif->periode_mulai; $tahun <= $this->renstra_aktif->periode_selesai; $tahun++) {
                $dataPeriode = array(
                    "id_detail_renstra"=>!empty($_REQUEST['id_detail_renstra'])?$_REQUEST['id_detail_renstra']:$data['id_detail_renstra'],
                    "tahun"=>$tahun,
                    "is_aktif"=>isset($_REQUEST['is_aktif_periode'][$tahun]) && $_REQUEST['is_aktif_periode'][$tahun] == '1' ? "1" : "0",
                );
                //$this->renstramodel->save('renstra_detail_periode', $dataPeriode);
                $this->renstramodel->insertData('renstra_detail_periode', $dataPeriode,'');
            }
        }

        //endregion

        //$result = $this->renstramodel->endTransaction();
        if ($result) {
            return $this->response->setJSON(json_encode($this->success));
        } else {
            return $this->response->setJSON(json_encode($this->failed));
        }
    }
}