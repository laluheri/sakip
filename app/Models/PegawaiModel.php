<?php
namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model{

    function getsearchpegawai($search=null){
        $this->db->select('k.*');
        $this->db->from('pegawai k');
        if(!empty($search)) {
            $this->db->like('k.nama',$search);
            $this->db->or_like('k.nik',$search);
        }
        $query = $this->db->get()->getgetResult();
        return $query;
    }

    function get($id=null, $isStatus=null){
        if(!empty($id)) $query = $this->db->get_where('pegawai', array('id_pegawai' => $id));
        elseif(!empty($isStatus)) $query = $this->db->get_where('pegawai', array('is_status' => $isStatus));
        else {
            $this->db->select('u.*,k.*, d.daerah, d.tag as tag_daerah');
            $this->db->from('pegawai k');
            $this->db->join('m_unit u', 'u.id_unit = k.id_unit', 'left');
            $this->db->join('m_daerah d', 'd.id_daerah = k.id_daerah', 'left');
            $query = $this->db->get();
        }

        if(!empty($id)) $query = $query->getRow();
        else $query = $query->getResult();

        return $query;
    }

    function save($data, $id=null){
        $query = $this->db->set($data);
        if(!empty($id)) {
            $query = $this->db->where('id_pegawai', $id);
            $query = $this->db->update('pegawai', $data);
        }else {
            $query = $this->db->insert('pegawai', $data);
        }
        return $query;
    }

    function delete($data){
        $query = $this->db->delete('pegawai', $data);
        return $query;
    }



    /**
     * dokumen
     */
    function getDokumen($id=null, $idpegawai=null){
        if(!empty($idpegawai)) $query = $this->db->get_where('pegawai_dokumen', array('id_pegawai' => $idpegawai));
        elseif(!empty($id)) $query = $this->db->get_where('pegawai_dokumen', array('id_dokumen' => $id));
        else $query = $this->db->get('pegawai_dokumen');

        if(!empty($id)) $query = $query->getRow();
        else $query = $query->getResult();
        return $query;
    }

    function saveDokumen($data, $id=null){
        $query = $this->db->set($data);
        if(!empty($id)) {
            $query = $this->db->where('id_dokumen', $id);
            $query = $this->db->update('pegawai_dokumen', $data);
        }else {
            $query = $this->db->insert('pegawai_dokumen', $data);
        }
        return $query;
    }

    function deleteDokumen($data){
        $query = $this->db->delete('pegawai_dokumen', $data);
        return $query;
    }

    /**
     * unit
     */

    function getUnit($idpegawai=null){
        $this->db->select('u.*, m.keterangan as unit, m.kategori');
        $this->db->from('pegawai_unit u');
        $this->db->join('m_unit m', 'm.id_unit = u.id_unit', 'left');
        if(!empty($idpegawai))  $this->db->where('u.id_pegawai',$idpegawai);
       //$query = $this->db->get_compiled_select();
        $query = $this->db->get()->getgetResult();
        return $query;
    }

    function saveUnit($data){
        $query = $this->db->set($data);
        $query = $this->db->replace('pegawai_unit', $data);
        return $query;
    }

    function deleteUnit($data){
        $query = $this->db->delete('pegawai_unit', $data);
        return $query;
    }

    /**
     * @param $namaDb
     * @param $namaTable
     * @param $primaryKey
     * @return mixed
     */
    public function generateId($namaDb, $namaTable, $primaryKey){
        $this->db->select('concat("'.date("Ym").'",RIGHT(concat( "000000" , CAST(IFNULL(MAX(CAST(right('.$primaryKey.',6) AS
			unsigned)), 0) + 1 AS unsigned)),6)) as `data` ', FALSE);
        $query = $this->db->get($namaDb.'.'.$namaTable);

        $query = $query->getRow();
        return $query;
    }
}