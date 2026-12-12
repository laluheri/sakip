<?php
namespace App\Models;

use CodeIgniter\Model;

class MasterModel extends Model{

    function updateSettingRenstra($data=null){
        $builder = $this->db->table('renstra_setting');
        $builder->replace($data);
        return $builder;
    }

    public function findSettingRenstra($data=null){
        $builder = $this->db->table('renstra_setting');
        $builder->select('renstra_setting.*');
        if (isset($data['tag']) && !empty($data['tag'])) {
            $builder->where("renstra_setting.tag='" . $data['tag'] . "'");
        }
        $query = $builder->get()->getResult();
        return $query;
    }

    /** users */
    public function findMUsers($data =null)
    {
        $builder = $this->db->table('coms_user');
        $builder->select('coms_user.*,m_unit.keterangan as unit, m_unit.kategori as tag, coms_role.role');
        //$builder->join("coms_user_role", "coms_user.id_user = coms_user_role.id_user");
        $builder->join("coms_role", "coms_user.id_role = coms_role.id_role");
        $builder->join("m_unit", "coms_user.id_unit = m_unit.id_unit","left");
        if (isset($data['id_user']) && !empty($data['id_user'])) {
            $builder->where("coms_user.id_user='" . $data['id_user'] . "'");
        }
        if (isset($data['email']) && !empty($data['email'])) {
            $builder->where("coms_user.email='" . $data['email'] . "'");
        }
        if (isset($data['username']) && !empty($data['username'])) {
            $builder->where("coms_user.username='" . $data['username'] . "'");
        }
        if (isset($data['is_aktif']) && !empty($data['is_aktif'])) $builder->where('coms_user.is_aktif', $data['is_aktif']);

        $query = $builder->get()->getResult();
        return $query;
    }


    public function findMUsersRole($data =null){
        $builder = $this->db->table('coms_user_role');
        $builder->select('coms_user_role.*, coms_role.role');
        $builder->join("coms_role", "coms_user_role.id_role = coms_role.id_role");
        if (isset($data['id_user']) && !empty($data['id_user'])) {
            $builder->where("id_user='" . $data['id_user'] . "'");
        }

        $query = $builder->get()->getResult();
        return $query;
    }

    public function findMUsersUnit($data =null){
        $builder = $this->db->table('coms_user_unit');
        $builder->select('coms_user_unit.*, m_unit.*');
        $builder->join("m_unit", "m_unit.id_unit = coms_user_unit.id_unit");
        if (isset($data['id_user']) && !empty($data['id_user'])) {
            $builder->where("id_user='" . $data['id_user'] . "'");
        }

        $query = $builder->get()->getResult();
        return $query;
    }

    function insertMUsers($data=null){
        $builder = $this->db->table('coms_user');
        $builder->replace($data);
        return $builder;
    }

    function updateMUsers($data=null,$where=null){
        $builder = $this->db->table('coms_user');
        return $builder->update($data, $where);
    }

    function insertMRole($data=null){
        $builder = $this->db->table('coms_user_role');
        $builder->replace($data);
        return $builder;
    }

    function insertMUserUnit($data=null){
        $builder = $this->db->table('coms_user_unit');
        $builder->replace($data);
        return $builder;
    }


    function getUnitKerja($id=null, $idParent=null)
    {
        if(!empty($id)) $query = $this->db->get_where('m_unit', array('id_unit' => $id));
        elseif(!empty($idParent)) $query = $this->db->get_where('m_unit', array('id_parent' => $idParent));
        else $query = $this->db->get('m_unit');

        if(!empty($id)) $query = $query->row();
        else $query = $query->result();

        return $query;
    }

    function get_uuid (){
        $sql = "select uuid() as id";
        return $this->db->query($sql)->row()->id;
    }

    function get_next_id($database, $nama_table, $primary_key, $prefix = null, $jumlah_nol = 6){
        if($prefix === null) $prefix = date("Ym");
        if(!empty($database)){
            $nama_table = $database.".".$nama_table;
        }

        $initNol = "";
        for($i=0;$i<$jumlah_nol;$i++) $initNol.= "0";

        $sql = "SELECT CONCAT('" .$prefix . "',RIGHT(CONCAT( '$initNol' , CAST(IFNULL(MAX(CAST(RIGHT($primary_key,$jumlah_nol) AS 
			unsigned)), 0) + 1 AS unsigned)),$jumlah_nol)) as `data` 
			FROM $nama_table";
        $sql .= " WHERE LEFT($primary_key,".strlen($prefix).") = '" . $prefix . "' ";

        $dt = $this->db->query($sql)->getRow();
        $strresult = $dt->data;
        return $strresult;
    }

    function updateMUnit($data=null,$where=null){
        $builder = $this->db->table('m_unit');
        return $builder->update($data, $where);
    }

    function findMUnit($data =null){
        $builder = $this->db->table('m_unit');
        $builder->select("m_unit.*, mid(md5(m_unit.id_unit),9,6) as id_unit_hash, 
        GROUP_CONCAT(DISTINCT CONCAT(u.kode_unsur,'#',ku.unsur)) as unsur_unit");
        $builder->join("m_unit_unsur as u", "u.id_unit = m_unit.id_unit", "left");
        $builder->join("m_kode_unsur as ku", "u.kode_unsur = ku.kode_unsur", "left");
        $builder->groupBy("m_unit.id_unit");
        $builder->where('m_unit.is_aktif <> 3');
        if(isset($data['id_unit']) && !empty($data['id_unit'])){
            $builder->where('m_unit.id_unit', $data['id_unit']);
        }

        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])){
            $where = " (mid(md5(m_unit.id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }

        if(isset($data['id_parent']) && !empty($data['id_parent'])) $builder->where('m_unit.id_unit', $data['id_parent']);
        if(isset($data['is_aktif']) && !empty($data['is_aktif'])) $builder->where('m_unit.is_aktif', $data['is_aktif']);
        if(isset($data['kode']) && !empty($data['kode'])) $builder->where('m_unit.kode', $data['kode']);
        if(isset($data['kategori']) && !empty($data['kategori'])) $builder->where('m_unit.kategori', $data['kategori']);
        if(isset($data['limit']) && !empty($data['limit'])){
            if (isset($data['offset']) && !empty($data['offset'])) {
                $builder->offset($data['offset']);
            }
            $builder->limit($data['limit']);
        }
        if(isset($data['search']) && !empty($data['search'])){
            $builder->where("(m_unit.unit like '%".$data['search']."%')");
        }

        $query   = $builder->get()->getResult();
        return $query;
    }

    function insertMUnit($data=null){
        $builder = $this->db->table('m_unit');
        $builder->replace($data);
        return $builder;
    }

    function insertData($table=null, $data=null, $where=null){
        $builder = $this->db->table($table);
        if (!empty($where)) {
            $query = $builder->ignore(true)->update($data, $where);
        } else {
            $query = $builder->replace($data);
        }
        return $query;
    }

    function deleteData($table=null, $where=null){
        $builder = $this->db->table($table);
        return $builder->delete($where);
    }

    function getMUnit($data =null){
        $builder = $this->db->table('m_unit');
        $builder->select('m_unit.*, mid(md5(m_unit.id_unit),9,6) as id_unit_hash');
        if(isset($data['kategori']) && !empty($data['kategori'])) $builder->where('m_unit.kategori', $data['kategori']);

        if(isset($data['is_aktif']) && !empty($data['is_aktif'])) $builder->where('m_unit.is_aktif', $data['is_aktif']);
        if(isset($data['kode']) && !empty($data['kode'])) $builder->where('m_unit.kode', $data['kode']);

        if(isset($data['id_unit']) && !empty($data['id_unit'])){
            $builder->where('id_unit', $data['id_unit']);
        }

        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])){
            $where = " (mid(md5(id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }

        return  $builder->get()->getRow();
    }

    function getMUnsur($data=null){
        $builder = $this->db->table('m_kode_unsur');
        $builder->select("m_kode_unsur.*, p.unsur as unsur_parent, p.tag as tag_parent");
        $builder->join("m_kode_unsur as p","m_kode_unsur.id_parent = p.kode_unsur", "left");
        $builder->where('m_kode_unsur.is_aktif',1);
        if ($data['kode_unsur'] != null) {
            $builder->where('m_kode_unsur.kode_unsur',$data['kode_unsur']);
            return  $builder->get()->getRow();
        }
        if ($data['tag'] != null) {
            $builder->where('m_kode_unsur.tag',$data['tag']);
        }

        return  $builder->get()->getResult();
    }


    function getSatuan($param = array()){
        $builder = $this->db->table("m_satuan")
            ->select("*");
        if(!empty($param['satuan'])){
            $builder->where("satuan", $param['satuan']);
            return $builder->get()->getRow();
        }
        return $builder->get()->getResult();
    }

    function updateMSatuan($data=null,$where=null){
        $builder = $this->db->table('m_satuan');
        return $builder->update($data, $where);
    }
}
