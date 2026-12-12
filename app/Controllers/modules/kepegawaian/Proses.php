<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 11/12/2018
 * Time: 4:18 PM
 */
class Proses extends MY_Controller
{
    function __construct()
    {
        parent::__construct(false,true);
        $this->load->model('kepegawaianmodel');

        $this->success = array('message'=>'Proses simpan berhasil', 'type'=>'success');
        $this->delete = array('message'=>'Hapus data berhasil', 'type'=>'success');
        $this->failed = array('message'=>'Proses simpan gagal', 'type'=>'error');
    }
    /**
     * Biodata
     */
    function simpanbiodata(){
        if(empty($_POST)) exit;
        if(isset($_POST['id_pegawai']) && !empty($_POST['id_pegawai'])) $id=$_POST['id_pegawai'];
        else $id = date("YmdHis");

        if($_FILES && $_FILES["foto"]["name"]!="") {
            $this->load->helper('base');
            $upload = do_upload('upload/dokumen/'.$id,'foto',"",'foto');
            if($upload) {
                foreach ($upload as $key) {
                    $fileLoc = $key;
                    break;
                }
            }else $fileLoc="";
        }else $fileLoc="";



        $data = array('id_pegawai'=>$id,
            'nik'=>$_POST['nik'],
            'nama'=>$_POST['nama'], 'gelar_awal'=>$_POST['gelar_awal'],
            'gelar_akhir'=>$_POST['gelar_akhir'], 'tgl_lahir'=>$_POST['tgl_lahir'],
            'jenis_kelamin'=>$_POST['jenis_kelamin'], 'telp'=>$_POST['telp'],
            'hp'=>$_POST['hp'], 'alamat'=>$_POST['alamat'], 'email'=>$_POST['email'],
            'is_status'=>$_POST['is_status'],
            'is_aktif'=>$_POST['is_aktif'],
            'foto'=>$fileLoc,
            'last_update'=>date("Y-m-d H:i:s"),
            'user_id'=>$this->getLogin()->id
            );

        if(isset($_POST['id_pegawai']) && !empty($_POST['id_pegawai'])){
            if($this->kepegawaianmodel->save($data, $_POST['id_pegawai'])) echo json_encode($this->success);
            else echo json_encode($this->failed);
        }else{
            if($this->kepegawaianmodel->save($data)) echo json_encode($this->success);
            else echo json_encode($this->failed);
        }
    }


    /**
     * Dokumen
     */
    function lihat($id=NULL){
        if(empty($id)) exit;
        $data['dokumen'] = $this->kepegawaianmodel->getDokumen($id);
        $this->show('lihat', $data);
    }

    function simpandokumen($FILES, $POST, $id, $kategori, $judul){
        if(empty($id)) exit;
        $fileSize="";
        $fileType="";
        if($FILES && $FILES["dokumen"]["name"]!="") {
            $this->load->helper('base');
            $upload = do_upload('upload/dokumen/'.$POST['id_pegawai'].'/'.$kategori,'dokumen',"",$id);
            if($upload) {
                foreach ($upload as $key) {
                    $fileLoc = $key['file_loc'];
                    $fileSize = $key['file_size'];
                    $fileType = $key['file_type'];
                    break;
                }
            }else $fileLoc="";
        }else $fileLoc="";

        $data = array('id_dokumen'=>$id,
            'id_pegawai'=>$POST['id_pegawai'],
            'judul'=>$judul,
            'kategori'=>$kategori,
            'file_loc'=>$fileLoc,
            'file_size'=>$fileSize,
            'file_type'=>$fileType,
            'last_update'=>date("Y-m-d H:i:s"),
            'user_id'=>$this->getLogin()->id
        );

        if(isset($POST['id_dokumen']) && !empty($POST['id_dokumen'])){
            if($this->kepegawaianmodel->saveDokumen($data, $POST['id_dokumen'])) echo json_encode($this->success);
            else echo json_encode($this->failed);
        }else{
            if($this->kepegawaianmodel->saveDokumen($data)) echo json_encode($this->success);
            else echo json_encode($this->failed);
        }
    }

    /**
     * Unit
     */
    function simpanunit(){
        if(empty($_POST)) exit;
        if(isset($_POST['is_aktif']) && $_POST['is_aktif']==1) $aktif=1;
        else $aktif=0;

         $data = array(
            'id_unit'=>$_POST['id_unit'],
            'id_pegawai'=>$_POST['id_pegawai'],
            'periode_mulai'=>$_POST['periode_mulai'],
            'periode_selesai'=>$_POST['periode_selesai'],
            'is_aktif'=>$aktif,
            'last_update'=>date("Y-m-d H:i:s"),
            'user_id'=>$this->getLogin()->id
        );
        if($this->kepegawaianmodel->saveUnit($data)) echo json_encode($this->success);
        else echo json_encode($this->failed);
    }

    function deleteunit(){
        if(empty($_POST)) exit;
        $data=array('id_unit'=>$_POST['id_unit'],'id_pegawai'=>$_POST['id_pegawai']);
        if($this->kepegawaianmodel->deleteUnit($data)) echo json_encode($this->delete);
        else echo json_encode($this->failed);
    }


}