<?php

namespace App\Models;

use CodeIgniter\Model;

class RenstraDraftModel extends Model
{
	protected $DBGroup              = 'default';
	protected $table                = 'renstra_draft';
	protected $primaryKey           = 'id_draft_renstra';
	protected $useAutoIncrement     = false;
	protected $returnType           = 'object';
	protected $allowedFields        = [
        'id_draft_renstra', 'id_parent', 'kategori', 'id_renstra',
        'id_unit', 'id_daerah', 'kode_urut', 'urut', 'uraian', 'indikator',
        'user_id', 'last_update'
    ];


    function getDraft($param){
        $builder = $this->db->table("renstra_draft")
            ->select("renstra_draft.*, m_unit.keterangan as unit, parent.uraian as uraian_parent")
            ->join("renstra_draft as parent", "parent.id_draft_renstra = renstra_draft.id_parent", "left")
            ->join("m_unit", "m_unit.id_unit = renstra_draft.id_unit");
        if(!empty($param['id_renstra'])){
            $builder->where("renstra_draft.id_renstra", $param['id_renstra']);
        }
        if(!empty($param['id_unit'])){
            $builder->where("renstra_draft.id_unit", $param['id_unit']);
        }
        if(!empty($param['id_draft_renstra'])){
            $builder->where("renstra_draft.id_draft_renstra", $param['id_draft_renstra']);
            return $builder->get()->getRow();
        }

        $rows = $builder->orderBy('renstra_draft.urut')->orderBy('renstra_draft.id_draft_renstra')->get()->getResult();
        $nodes = array_column($rows, null, 'id_draft_renstra');
        foreach ($rows as $row) {
            $parent = $nodes[$row->id_parent] ?? null;
            $row->parent_tampilan = $parent && $parent !== $row
                && $parent->id_unit === $row->id_unit && $parent->id_renstra === $row->id_renstra ? $parent->id_draft_renstra : null;
        }
        foreach ($rows as $row) {
            $seen = [$row->id_draft_renstra => true];
            for ($parent = $row->parent_tampilan; $parent !== null; $parent = $nodes[$parent]->parent_tampilan) {
                if (isset($seen[$parent])) {
                    $row->parent_tampilan = null;
                    break;
                }
                $seen[$parent] = true;
            }
        }
        $children = [];
        foreach ($rows as $row) {
            $children[$row->parent_tampilan ?? ''][] = $row;
        }
        $numberChildren = static function ($parent, string $prefix) use (&$numberChildren, $children) {
            foreach ($children[$parent] ?? [] as $index => $row) {
                $row->nomor_urut = $prefix . ($index + 1);
                $numberChildren($row->id_draft_renstra, $row->nomor_urut . '.');
            }
        };
        $numberChildren('', '');
        return $rows;
    }
}
