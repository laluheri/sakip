<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 11/22/2022
 * Time: 9:25 AM
 */

namespace App\Models;

use CodeIgniter\Model;

class RenstraDokumenModel extends Model
{
    protected $DBGroup              = 'default';
    protected $table                = 'renstra_dokumen';
    protected $primaryKey           = 'id_dokumen';
    protected $useAutoIncrement     = false;
    protected $returnType           = 'object';
    protected $allowedFields        = [
        'id_dokumen', 'id_detail_renstra', 'id_renstra',
        'id_unit', 'id_kategori_dokumen', 'id_kategori_dokumen', 'tahun',
        'judul_dokumen', 'path_dokumen', 'is_aktif',
        'user_id', 'last_update'
    ];


    public function tahunTersedia(?string $idUnit): array
    {
        $builder = $this->builder()->distinct()->select('tahun')
            ->where('is_aktif !=', 2)->where('tahun >', 0);
        if ($idUnit !== null) {
            $builder->where('id_unit', $idUnit);
        }
        $years = array_map('intval', array_column($builder->get()->getResultArray(), 'tahun'));
        $years[] = (int) date('Y');
        $years = array_unique($years);
        sort($years);
        return $years;
    }

    function getDokumen($param){
        $builder = $this->db->table("renstra_dokumen")
            ->select("renstra_dokumen.*, m_unit.keterangan as unit, m_kategori_dokumen.kategori_dokumen")
            ->join("m_kategori_dokumen", "m_kategori_dokumen.id_kategori_dokumen = renstra_dokumen.id_kategori_dokumen", "left")
            ->join("m_unit", "m_unit.id_unit = renstra_dokumen.id_unit");
        if(isset($param['id_kategori_dokumen']) && !empty($param['id_kategori_dokumen'])) $builder->where("renstra_dokumen.id_kategori_dokumen", $param['id_kategori_dokumen']);
        if(isset($param['id_renstra']) && !empty($param['id_renstra'])) $builder->where("renstra_dokumen.id_renstra", $param['id_renstra']);
        if(isset($param['id_unit']) && !empty($param['id_unit'])) $builder->where("renstra_dokumen.id_unit", $param['id_unit']);
        if(isset($param['is_aktif']) && !empty($param['is_aktif'])) $builder->where("renstra_dokumen.is_aktif", $param['is_aktif']);
        $builder->where("renstra_dokumen.is_aktif NOT IN ('2') ");
        if(isset($param['tahun']) && !empty($param['tahun']))  $builder->where("renstra_dokumen.tahun", $param['tahun']);
        if(isset($param['id_dokumen']) && !empty($param['id_dokumen'])){
            $builder->where("renstra_dokumen.id_dokumen", $param['id_dokumen']);
            return $builder->get()->getRow();
        }
        return $builder->get()->getResult();
    }
}
