<?php
namespace App\Models;

use CodeIgniter\Model;

class RenstraModel extends Model
{

    function get_setting_renstra($data=null){
        $sql="select * from renstra_setting where CURDATE() BETWEEN tgl_mulai AND tgl_selesai AND is_aktif=1 AND tag='".$data['tag']."'";
        $dt = $this->db->query($sql)->getRow();
        if(empty($dt)){
            return "0";
        }
        $result = $dt->is_aktif;
        return $result;
    }

    function get_next_id($database=null, $nama_table=null, $primary_key=null, $prefix = null, $jumlah_nol = 4){
        if($prefix == null) $prefix = date("Ym");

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

    function call_generate_anggaran(){
        $sql2 = "delete from vw_renstra_anggaran";
        $this->db->query($sql2);

        $sql = "CALL generate_anggaran_all()";
        return  $this->db->query($sql);
    }

    function get_data_anggaran($data=null){
        // $sql1 = "update renstra_anggaran set realisasi_renstra = (SELECT sum(a.realisasi_renstra) FROM renstra_anggaran a where a.id_detail_renstra=renstra_anggaran.id_detail_renstra AND a.id_semester is not null and a.bulan is not null GROUP BY a.id_detail_renstra) WHERE id_semester is null";
        //$this->db->query($sql1);
        $sql1 = "update renstra_anggaran set realisasi_renstra = (SELECT sum(a.realisasi_bulan) FROM renstra_anggaran_bulan a where a.id_detail_renstra=renstra_anggaran.id_detail_renstra AND a.id_semester is not null and a.id_bulan is not null GROUP BY a.id_detail_renstra) WHERE id_semester is null";
        $this->db->query($sql1);

        $sql2 = "delete from vw_renstra_anggaran";
        $this->db->query($sql2);

        $sql3 = "CALL generate_anggaran_all()";
        $this->db->query($sql3);

        $sql = "update renstra_anggaran set kode_urut = (SELECT a.kode_urut FROM renstra_detail a where a.id_detail_renstra=renstra_anggaran.id_detail_renstra)";
        return  $this->db->query($sql);

    }

    function insertData($table=null, $data=null, $where=null){
        $actualOnly = in_array($table, ['renstra_kinerja', 'renstra_anggaran'], true)
            && isset($data['realisasi_renstra']) && !array_key_exists('target_renstra', $data);
        if (empty($where) && (in_array($table, ['renstra_kinerja_bulan', 'renstra_anggaran_bulan'], true) || $actualOnly)) {
            if ($table === 'renstra_kinerja_bulan' && (int) ($_SESSION['user']->id_role ?? 0) !== 1) {
                unset($data['catatan_bulan']);
            }
            // Update only supplied columns so entry of performance values preserves existing notes.
            $columns = array_map([$this->db, 'escapeIdentifiers'], array_keys($data));
            $values = implode(', ', array_fill(0, count($columns), '?'));
            $updates = array_map(static function ($column) {
                return "$column = VALUES($column)";
            }, $columns);
            return $this->db->query(
                'INSERT INTO ' . $table . ' (' . implode(', ', $columns) . ') VALUES (' . $values
                . ') ON DUPLICATE KEY UPDATE ' . implode(', ', $updates),
                array_values($data)
            );
        }
        $builder = $this->db->table($table);
        if (!empty($where)) {
            $query = $builder->ignore(true)->update($data, $where);
        } else {
            $query = $builder->replace($data);
        }
        return $query;
    }

    function insertDataSim($data=null){
        $builder = $this->db->table('_simbangda_zoning');
        return $builder->replace($data);
    }


    function updateData($table=null,$data=null, $where=null){
        $builder = $this->db->table($table);
        return $builder->ignore(true)->update($data, $where);
    }

    function deleteData($table=null, $where=null){
        $builder = $this->db->table($table)->where($where);
        return $builder->delete($where);
    }

    function selectData($table=null, $pk=null, $id=null){
        $sql = "SELECT ".$pk." FROM ".$table ." WHERE ".$pk ." = '".$id."' ";
        $dt = $this->db->query($sql)->getRow();
        return $dt;
    }

    function enableRpjmdNew($data=null){
        $builder = $this->db->table('renstra_detail');
        $builder->set('is_aktif', 1);
        $builder->where("(id_rpjmd  ='".$data['id_detail_renstra']."' OR id_rpjmd  ='".$data['id_parent']."') 
        AND id_unit  IN (SELECT a.id_unit FROM renstra_penanggungjawab_unit a WHERE a.id_detail_renstra='".$data['id_detail_renstra_unit']."')");
        return $builder->update();
    }

    function enableRpjmd($data=null){
        /*$builder = $this->db->table('renstra_detail');
        $builder->set('is_aktif', 1);
        $builder->where("(id_rpjmd  ='".$data['id_detail_renstra']."' OR id_rpjmd  ='".$data['id_parent']."')
        AND id_unit  IN (SELECT a.id_unit FROM renstra_penanggungjawab_unit a WHERE a.id_detail_renstra='".$data['id_detail_renstra']."')");
        return $builder->update();*/
        $sql = "update  renstra_detail set is_aktif=1 where id_rpjmd IN (select a.id_detail_renstra from renstra_penanggungjawab_unit a WHERE a.id_unit=renstra_detail.id_unit) 
AND renstra_detail.is_aktif=0";
        return  $this->db->query($sql);
    }

    function enableRpjmdMisi(){
        $sql = "update renstra_detail set is_aktif=1 where id_rpjmd IN (select a.id_parent_renstra from renstra_penanggungjawab_unit a WHERE a.id_unit=renstra_detail.id_unit) 
                AND renstra_detail.is_aktif=0";
        return  $this->db->query($sql);
    }

    function disableRpjmd($data=null){
        $sql = "update renstra_detail set is_aktif=0 
where (id_unit NOT IN (select a.id_unit FROM renstra_penanggungjawab_unit a 
WHERE a.id_detail_renstra LIKE '%".$data['id_detail_renstra']."%') 
AND id_unit NOT IN ('P010') AND (id_rpjmd ='".$data['id_detail_renstra']."' OR id_rpjmd  ='".$data['id_parent']."'))";
        return  $this->db->query($sql);

    }

    function updateAktifRenstra(){
        $sql = "update  renstra_detail set is_aktif=0 where is_aktif=1 AND id_parent IN (select * from (select a.id_detail_renstra from renstra_detail a where a.is_aktif=0) as t)";
        return  $this->db->query($sql);

    }

    function getNoUrut($data=null){
        $builder = $this->db->table('renstra_detail');
        $builder->select(" (CAST(IFNULL(MAX(CAST(IFNULL(urut, 0) AS UNSIGNED)),0) AS UNSIGNED) +1) as `last_mr`");
        $builder->where('renstra_detail.is_aktif',1);
        if(!empty($data['id_parent']))  $builder->where('renstra_detail.id_parent',$data['id_parent']);
        if(!empty($data['id_unit']))  $builder->where('renstra_detail.id_unit',$data['id_unit']);
        if(!empty($data['kategori']))  $builder->where('renstra_detail.kategori',$data['kategori']);
        return  $builder->get()->getRow();
    }


    function getRenstra($data=null){
        $builder = $this->db->table('renstra_detail');
        $builder->select("renstra.*, 
        concat(trim(renstra_detail.kode_urut),'.',trim(renstra_detail.urut)) as kode_urut_full, 
        length(concat(trim(renstra_detail.kode_urut),'.',trim(renstra_detail.urut))) as lkode_urut,
        renstra.is_aktif as is_aktif_renstra, renstra_detail.*, 
            length(renstra_detail.kode_urut) as lkode_urut,
            m_unit.keterangan as unit, m_daerah.daerah as daerah, m.uraian as uraian_kategori,
            m.is_indikator, m.urut as urut_kategori, m.kode_urut as kode_urut_kategori,
            m_unit.kategori as kategori_unit, m_unit.kode as kode_unit, m.bg_color");
        // $builder->from("renstra");
        $builder->join("renstra","renstra.id_renstra = renstra_detail.id_renstra");
        $builder->join("m_kategori_renstra as m","m.kategori = renstra_detail.kategori", "left");
        $builder->join("m_unit","m_unit.id_unit = renstra_detail.id_unit", "left");
        $builder->join("m_daerah","m_daerah.id_daerah = renstra_detail.id_daerah", "left");
        $builder->join("m_kode_unsur","m_kode_unsur.kode_unsur = renstra_detail.kode_unsur", "left");
        // Preserve the nomenclature of Renstra records created before the 2026 master migration.
        if ($this->db->tableExists('renstra_unsur_legacy_20261211')) {
            $builder->join('renstra_unsur_legacy_20261211 as legacy_unsur', 'legacy_unsur.id_detail_renstra = renstra_detail.id_detail_renstra AND legacy_unsur.kode_unsur = renstra_detail.kode_unsur', 'left');
            $builder->select('COALESCE(legacy_unsur.unsur, m_kode_unsur.unsur) AS unsur', false);
        } else {
            $builder->select('m_kode_unsur.unsur');
        }
        $builder->where('renstra_detail.is_aktif',1);
        if(isset($data['kategori_unit'])) {
            if (!empty($data['kategori_unit']) && $data['kategori_unit'] == 'pemda') {
                if(isset($data['with_all_opd']) && $data['with_all_opd']){
//                    $builder->where("((renstra_detail.kategori IN ('VS','MS','TJ','IT','SS','IK') AND renstra_detail.id_unit='" . $data['id_unit'] . "') OR (m_unit.id_parent='" . $data['id_unit'] . "'))");
                    $builder->where("((renstra_detail.id_unit='" . $data['id_unit'] . "') OR (m_unit.id_parent='" . $data['id_unit'] . "' AND renstra_detail.kategori IN ('TJ') AND renstra_detail.id_rpjmd IS NOT NULL))");
//                    $builder->where("((renstra_detail.id_unit='" . $data['id_unit'] . "') OR (m_unit.id_parent='" . $data['id_unit'] . "'))");
                } else {
                    $builder->where("renstra_detail.kategori IN ('VS','MS','TJ','IT','SS','IK')");
                    if (!empty($data['id_unit'])) $builder->where('renstra_detail.id_unit', $data['id_unit']);
                }
            }else{
                $builder->where("((renstra_detail.kategori IN ('VS','MS') AND renstra_detail.id_unit='" . $data['id_pemda'] . "') OR (renstra_detail.id_unit='" . $data['id_unit'] . "'))");
            }
        }else{
            if (!empty($data['id_unit'])) $builder->where('renstra_detail.id_unit', $data['id_unit']);
        }

        if(!empty($data['id_daerah']))  $builder->where('renstra_detail.id_daerah',$data['id_daerah']);

        if(isset($data['is_aktif_renstra']))  $builder->where('renstra.is_aktif',$data['is_aktif_renstra']);
        if(!empty($data['id_renstra']))  $builder->where('renstra_detail.id_renstra',$data['id_renstra']);
        if(isset($data['is_aktif']))  $builder->where('renstra_detail.is_aktif',$data['is_aktif']);
        if(!empty($data['id_parent']))  $builder->where('renstra_detail.id_parent',$data['id_parent']);
        if(!empty($data['id_parent_list']))  $builder->whereIn('renstra_detail.id_parent',$data['id_parent_list']);
        if(isset($data['id_detail_renstra']) && !empty($data['id_detail_renstra']))  $builder->where('renstra_detail.id_detail_renstra',$data['id_detail_renstra']);

        if(isset($data['kategori']) &&!empty($data['kategori']))  $builder->where('renstra_detail.kategori',$data['kategori']);

        if(isset($data['kode_urut']) && !empty($data['kode_urut'])) $builder->where("renstra_detail.kode_urut LIKE '".$data['kode_urut']."%' ");

        if(!empty($data['tahun'])) {
            $builder->join("renstra_detail_periode","renstra_detail_periode.id_detail_renstra = renstra_detail.id_detail_renstra");
            $builder->where('renstra_detail_periode.tahun',$data['tahun']);
        }
        if(!empty($data['with_parent'])){
            $builder->select("parent.id_parent as id_gp, parent.uraian as uraian_parent, parent.id_detail_renstra as id_ik_parent,
            mk.is_indikator as is_indikator_parent, mk.kategori as kategori_parent, mk.urut as urut_kategori_parent, 
            mk.uraian as uraian_kategori_parent, parent.is_aktif as is_aktif_parent, parent.urut as urut_parent, 
            gp.id_parent as id_gpp, gp.id_detail_renstra as id_gpf, gp.uraian as uraian_gpp");
            $builder->join("renstra_detail as parent","renstra_detail.id_parent = parent.id_detail_renstra AND parent.is_aktif=1", "left");
            $builder->join("renstra_detail as gp","parent.id_parent = gp.id_detail_renstra AND gp.is_aktif=1", "left");
            $builder->join("m_kategori_renstra as mk","mk.kategori = parent.kategori", "left");
        }
        if(!empty($data['with_ik'])){
            $builder->select("ik.uraian as uraian_ik, ik.urut as urut_ik, ik.kategori as kategori_ik, ik.is_aktif as is_aktif_ik,
             ikp.uraian as uraian_ik_parent, ik.id_parent as id_parent_ik, ikp.id_parent as id_gp_ik, ikp.kategori as kategori_ik_parent, ik.is_aktif as is_aktif_ik_parent");
            $builder->join("renstra_detail as ik","renstra_detail.id_ik = ik.id_detail_renstra", "left");
            $builder->join("renstra_detail as ikp","ik.id_parent = ikp.id_detail_renstra", "left");
        }
        if(!empty($data['with_periode'])){
            $builder->select("GROUP_CONCAT(DISTINCT CONCAT(periode_status.tahun,'|',periode_status.is_aktif)) as periode_status");
            $builder->join("renstra_detail_periode as periode_status","periode_status.id_detail_renstra = renstra_detail.id_detail_renstra", "left");
            $builder->groupBy("renstra_detail.id_detail_renstra");
        }

        if(!empty($data['with_unit_pj'])){
            if(!empty($data['kategori_unit']) && $data['kategori_unit']=='opd'){
                $builder->select("GROUP_CONCAT(DISTINCT CONCAT(u.id_unit,'#',u_pj.keterangan) SEPARATOR '----') as unit_pj");
//                $builder->join("renstra_penanggungjawab_unit as u", "(u.id_detail_renstra = renstra_detail.id_rpjmd OR u.id_parent_renstra = renstra_detail.id_rpjmd)", "left");
                $builder->join("renstra_penanggungjawab_unit as u", "(u.id_detail_renstra = renstra_detail.id_rpjmd)", "left");
                $builder->join("m_unit as u_pj", "(u_pj.id_unit = u.id_unit)", "left");
                $builder->groupBy("renstra_detail.id_rpjmd");
            }else {
                $builder->select("GROUP_CONCAT(DISTINCT CONCAT(u.id_unit,'#',u_pj.keterangan) SEPARATOR '----') as unit_pj");
                $builder->join("renstra_penanggungjawab_unit as u", "u.id_detail_renstra = renstra_detail.id_detail_renstra", "left");
                $builder->join("m_unit as u_pj", "(u_pj.id_unit = u.id_unit)", "left");
                $builder->groupBy("u.id_detail_renstra");
            }
        }

        if(!empty($data['with_pj'])){
            $builder->select("GROUP_CONCAT(DISTINCT CONCAT(p.id_pegawai,'#',p.pegawai,'#',p.jabatan,'#',p.id_unit,'#',p.id_daerah) SEPARATOR '----') as pegawai_pj");
            $builder->join("renstra_penanggungjawab as p","p.id_detail_renstra = renstra_detail.id_detail_renstra", "left");
            $builder->groupBy("renstra_detail.id_detail_renstra");
        }

        if(!empty($data['without_indikator'])){
            $builder->where("m.is_indikator", "0");
        }

        $builder->orderBy('m.urut ASC');
        $builder->orderBy('renstra_detail.urut ASC');
        $builder->orderBy('renstra_detail.kode_urut ASC');

        if(!empty($data['show_query'])) {
            echo $builder->getCompiledSelect(false);
//            exit();
        }
        if(!empty($data['id_detail_renstra']) && !isset($data['get_row'])) return  $builder->get()->getRow();
        else return  $builder->get()->getResult();
    }

    function getKinerja($data=null){
        $builder = $this->db->table('renstra_kinerja');
        $builder->select("renstra_detail.konsolidasi,renstra_detail.is_all,
        renstra_kinerja.*, 
        (CASE 
             WHEN renstra_detail.konsolidasi='last' AND renstra_kinerja.tahun = year(curdate()) THEN (
                select a.realisasi_bulan from renstra_kinerja_bulan a where a.id_kinerja_renstra = renstra_kinerja.id_kinerja_renstra 
                 AND a.realisasi_bulan > 0 AND LEFT (a.id_kinerja_renstra, 4) = YEAR (curdate()) ORDER BY a.id_bulan DESC LIMIT 1
                )
            WHEN renstra_detail.konsolidasi='last' AND renstra_kinerja.tahun < year(curdate()) THEN (
                select a.realisasi_bulan from renstra_kinerja_bulan a where a.id_kinerja_renstra = renstra_kinerja.id_kinerja_renstra 
                 AND a.realisasi_bulan > 0 AND LEFT (a.id_kinerja_renstra, 4) = renstra_kinerja.tahun ORDER BY a.id_bulan DESC LIMIT 1
            )
            WHEN renstra_detail.konsolidasi='avg' AND renstra_kinerja.tahun = year(curdate())  THEN SUM(renstra_kinerja_bulan.realisasi_bulan)/MONTH(curdate())
            WHEN renstra_detail.konsolidasi='avg' AND renstra_kinerja.tahun <> year(curdate())  THEN SUM(renstra_kinerja_bulan.realisasi_bulan)/12
             WHEN renstra_detail.konsolidasi = 'sum' THEN sum(renstra_kinerja_bulan.realisasi_bulan)
             ELSE renstra_kinerja.realisasi_renstra
        END) as realisasi_renstra,
        GROUP_CONCAT(DISTINCT CONCAT(renstra_kinerja_bulan.id_bulan,'|',COALESCE(renstra_kinerja_bulan.realisasi_bulan,0),
        '|',COALESCE(renstra_kinerja_bulan.catatan_bulan,''),'|',renstra_kinerja_bulan.id_semester
        ,'|',COALESCE(renstra_kinerja_bulan.pendorong_bulan,''),'|',COALESCE(renstra_kinerja_bulan.penghambat_bulan,'')) ORDER BY renstra_kinerja_bulan.id_bulan SEPARATOR '----' ) as kinerja_bulan");
        $builder->join("renstra_detail","renstra_kinerja.id_detail_renstra = renstra_detail.id_detail_renstra AND renstra_detail.is_aktif=1", "inner");
        $builder->join("renstra_kinerja_bulan","renstra_kinerja_bulan.id_kinerja_renstra = renstra_kinerja.id_kinerja_renstra", "left");

        if(isset($data['with_bulan']) && $data['with_bulan']) $builder->where('renstra_kinerja.bulan IS NOT NULL');

        if(isset($data['rekap']) && $data['rekap']) $builder->where('renstra_kinerja.id_semester IS NULL');
        //else $builder->where('renstra_kinerja.bulan IS NULL');
        if(!empty($data['with_semester'])) $builder->where('renstra_kinerja.id_semester IS NOT NULL');
        if(!empty($data['id_detail_renstra']))  $builder->where('renstra_kinerja.id_detail_renstra',$data['id_detail_renstra']);
        if (!empty($data['detail_ids'])) $builder->whereIn('renstra_kinerja.id_detail_renstra', $data['detail_ids']);

        if(!empty($data['tahun'])) $builder->where('renstra_kinerja.tahun',$data['tahun']);
        if(!empty($data['bulan'])) $builder->where('renstra_kinerja.bulan',$data['bulan']);
        if(!empty($data['id_unit'])) $builder->where('renstra_kinerja.id_unit',$data['id_unit']);
        if(!empty($data['id_semester'])) $builder->where('renstra_kinerja.id_semester',$data['id_semester']);
        else $builder->where('renstra_kinerja.id_semester IS NULL');

        if(!empty($data['id_kinerja_renstra'])){
            $builder->where('renstra_kinerja.id_kinerja_renstra',$data['id_kinerja_renstra']);
            $builder->groupBy("renstra_kinerja.id_kinerja_renstra");
            return  $builder->get()->getRow();
        }else {
            $builder->groupBy("renstra_kinerja.id_kinerja_renstra");
            return $builder->get()->getResult();
        }
    }

    public function kinerjaBulananOpd(array $rows, string $unit, string $year): array
    {
        $indicators = $parents = $missionsByPrefix = $result = [];
        foreach ($rows as $row) {
            $id = $row->id_detail_renstra;
            if ($row->is_indikator == 1) {
                $indicators[] = $id;
            } elseif ($row->kategori === 'MS' && $row->kode_urut_full && $row->kategori_unit === 'pemda') {
                $missionsByPrefix[substr($row->kode_urut_full, 0, 3)][] = $id;
            } elseif (in_array($row->kategori, ['VS','MS'], true)) {
                $result[$id] = $this->getKinerjaSum([
                    'id_parent'=>$id, 'id_unit'=>$unit, 'kategori'=>$row->kategori,
                    'kode_urut'=>$row->kode_urut_full, 'kategori_unit'=>$row->kategori_unit,
                    'tahun'=>$year, 'with_semester'=>1,
                ]);
            } else {
                $parents[] = $id;
            }
        }
        // Misi Pemda memakai SUM lintas OPD per tahun dan tiga karakter awal kode.
        // Hitung sekali untuk semua misi, tanpa menggabungkan ulang hasil untuk visi.
        if ($missionsByPrefix) {
            $totals = $this->db->table('vw_renstra_kinerja v')
                ->select('LEFT(d.kode_urut,3) AS prefix_code, v.tahun, v.id_semester,
                          SUM(v.target_renstra) AS target_renstra, SUM(v.realisasi_renstra) AS realisasi_renstra', false)
                ->join('renstra_detail d','d.id_detail_renstra=v.id_detail_renstra AND d.is_aktif=1','left')
                ->whereIn('d.kategori', ['IT','IK'])
                ->where('v.id_semester IS NULL')
                ->groupBy('v.tahun, prefix_code')
                ->get()->getResult();
            foreach ($totals as $item) {
                $ids = $missionsByPrefix[$item->prefix_code] ?? [];
                unset($item->prefix_code);
                foreach ($ids as $id) $result[$id][] = $item;
            }
        }
        if ($indicators) {
            foreach ($this->getKinerja(['detail_ids'=>$indicators, 'tahun'=>$year]) as $item) {
                $result[$item->id_detail_renstra][] = $item;
            }
        }
        if (!$parents) return $result;

        // Pertahankan pengelompokan getKinerjaSum per tahun, bulan, semester dan unit.
        $totals = $this->db->table('vw_renstra_kinerja v')
            ->select('d.id_parent, v.tahun, v.id_semester, SUM(v.target_renstra) AS target_renstra,
                      SUM(v.realisasi_renstra) AS realisasi_renstra')
            ->join('renstra_detail d', 'd.id_detail_renstra=v.id_detail_renstra')
            ->join('renstra_detail p', 'p.id_detail_renstra=d.id_parent')
            ->whereIn('d.id_parent', $parents)
            ->where(['d.is_aktif'=>1, 'd.id_unit'=>$unit, 'v.id_semester'=>null])
            ->where("(p.kode_urut IS NULL OR p.urut IS NULL OR d.kode_urut LIKE CONCAT(TRIM(p.kode_urut), '.', TRIM(p.urut), '%'))", null, false)
            ->groupBy('d.id_parent, v.id_semester, v.bulan, v.tahun, v.id_unit')
            ->get()->getResult();
        foreach ($totals as $item) {
            $id = $item->id_parent;
            unset($item->id_parent);
            $result[$id][] = $item;
        }
        return $result;
    }

    function getKinerjaSum($data=null){
        $builder = $this->db->table('vw_renstra_kinerja');
        if((isset($data['with_semester']) && $data['with_semester']) or (isset($data['id_semester']) && $data['id_semester'])){

            if (isset($data['bulan']) && $data['bulan']) {
                $builder->select("vw_renstra_kinerja.tahun,vw_renstra_kinerja.id_semester,
                vw_renstra_kinerja.bulan,
                Sum(vw_renstra_kinerja.target_renstra) AS target_renstra,
                Sum(vw_renstra_kinerja.realisasi_renstra) AS realisasi_renstra");
            }else{
                $builder->select("vw_renstra_kinerja.tahun,vw_renstra_kinerja.id_semester,
                Sum(vw_renstra_kinerja.target_renstra) AS target_renstra,
                Sum(vw_renstra_kinerja.realisasi_renstra) AS realisasi_renstra");
            }
        }else {
            $builder->select("vw_renstra_kinerja.tahun,
                Sum(vw_renstra_kinerja.target_renstra) AS target_renstra,
                Sum(vw_renstra_kinerja.realisasi_renstra) AS realisasi_renstra");
        }
        $builder->join("renstra_detail","renstra_detail.id_detail_renstra=vw_renstra_kinerja.id_detail_renstra AND renstra_detail.is_aktif=1 ",'left');

        if (isset($data['id_renstra']) && $data['id_renstra']) $builder->where('renstra_detail.id_renstra', $data['id_renstra']);
        if(!empty($data['kategori']) && $data['kategori']== 'MS') {
            if(isset($data['kode_urut']) && $data['kode_urut']) $builder->where('left(renstra_detail.kode_urut,3)', substr($data['kode_urut'],0,3));
            if($data['kategori_unit']=='pemda') $builder->where('renstra_detail.kategori IN ("IT","IK")');
            $builder->where("vw_renstra_kinerja.id_semester IS NULL");
            if($data['kategori_unit']!='pemda') {
                if (isset($data['bulan']) && $data['bulan']) $builder->where('vw_renstra_kinerja.bulan IS NOT NULL');
                else $builder->where('vw_renstra_kinerja.bulan IS NULL');
            }

            $builder->groupBy('vw_renstra_kinerja.tahun, left(renstra_detail.kode_urut,3)');
        }else if(!empty($data['kategori']) && $data['kategori']== 'VS') {
            if(isset($data['kode_urut']) && $data['kode_urut']) $builder->where('left(renstra_detail.kode_urut,1)',1);
            if($data['kategori_unit']=='pemda') $builder->where('renstra_detail.kategori IN ("IT","IK")');
            $builder->where("vw_renstra_kinerja.id_semester IS NULL");
            if($data['kategori_unit']!='pemda') {
                if (isset($data['bulan']) && $data['bulan']) $builder->where('vw_renstra_kinerja.bulan IS NOT NULL');
                else $builder->where('vw_renstra_kinerja.bulan IS NULL');
            }
            $builder->groupBy('vw_renstra_kinerja.tahun, left(renstra_detail.kode_urut,1)');
        }else if(!empty($data['id_parent']))  {
            if(isset($data['with_semester']) && $data['with_semester']) {
                if(isset($data['id_parent']) && $data['id_parent']) $builder->where('renstra_detail.id_parent',$data['id_parent']);
                if(isset($data['kode_urut']) && $data['kode_urut']) $builder->where(" renstra_detail.kode_urut LIKE '".$data['kode_urut']."%' ");
                if(isset($data['bulan']) && $data['bulan']) $builder->where(" (vw_renstra_kinerja.bulan IS NOT NULL OR (renstra_detail.kategori IN ('IT','IK','IG','IP','IS') AND vw_renstra_kinerja.id_semester IS NULL)) ");
                else $builder->where(' vw_renstra_kinerja.id_semester IS NULL ');

                if(isset($data['id_unit'])) $builder->where('renstra_detail.id_unit',$data['id_unit']);

                $builder->groupBy('vw_renstra_kinerja.id_semester,vw_renstra_kinerja.bulan, vw_renstra_kinerja.tahun, vw_renstra_kinerja.id_unit');
                // if(isset($data['id_parent']) && $data['id_parent']) $builder->where('renstra_detail.id_parent',$data['id_parent']);
                // $builder->groupBy('vw_renstra_kinerja.id_semester,vw_renstra_kinerja.tahun, vw_renstra_kinerja.id_unit');
            }elseif(isset($data['id_semester']) && $data['id_semester']) {
                $builder->where("vw_renstra_kinerja.id_semester",$data['id_semester']);
                $builder->where('renstra_detail.id_parent',$data['id_parent']);
                if(isset($data['bulan']) && $data['bulan']) $builder->where('vw_renstra_kinerja.bulan IS NOT NULL');
                else $builder->where('vw_renstra_kinerja.bulan IS NULL');

                if(isset($data['id_unit'])) $builder->where('renstra_detail.id_unit',$data['id_unit']);
                $builder->groupBy('vw_renstra_kinerja.id_semester,vw_renstra_kinerja.bulan,vw_renstra_kinerja.tahun, vw_renstra_kinerja.id_unit');
            }else{
                if(isset($data['id_parent']) && $data['id_parent']) $builder->where('renstra_detail.id_parent',$data['id_parent']);
                if($data['kategori_unit']=='pemda') $builder->where('renstra_detail.kategori IN ("IT","IK")');
                $builder->where("vw_renstra_kinerja.id_semester IS NULL");
                if(isset($data['kode_urut']) && $data['kode_urut']) $builder->where("renstra_detail.kode_urut LIKE '".$data['kode_urut']."%' ");

                if(isset($data['id_unit']) && $data['kategori_unit']!='pemda') $builder->where('renstra_detail.id_unit',$data['id_unit']);
                if($data['kategori_unit']=='pemda') $builder->groupBy('vw_renstra_kinerja.tahun, left(renstra_detail.kode_urut,5)');
                else $builder->groupBy('vw_renstra_kinerja.tahun, vw_renstra_kinerja.id_unit');
            }
        }

        if(!empty($data['id_detail_renstra']))  $builder->where('vw_renstra_kinerja.id_detail_renstra',$data['id_detail_renstra']);
        //return $builder->getCompiledSelect();exit();
        return $builder->get()->getResult();
    }

    function getIndikatorVariabel($data = null){
        $builder = $this->db
            ->table("renstra_indikator_variabel")
            ->select("renstra_indikator_variabel.*, renstra_variabel.variabel, renstra_variabel.id_unit, renstra_variabel.kode, renstra_variabel.satuan")
            ->join("renstra_variabel", "renstra_variabel.id_variabel = renstra_indikator_variabel.id_variabel");
        if(!empty($data['id_detail_renstra'])){
            $builder->where("renstra_indikator_variabel.id_detail_renstra", $data['id_detail_renstra']);
        }
        if(!empty($data['tahun'])){
            $builder->select("renstra_variabel_target.realisasi, renstra_variabel_target.target");
            $builder->join("renstra_variabel_target", "renstra_variabel_target.id_variabel = renstra_variabel.id_variabel");
            $builder->where("renstra_variabel_target.tahun", $data['tahun']);
            if(!empty($data['id_semester'])){
                $builder->where("renstra_variabel_target.id_semester", $data['id_semester']);
            }else{
                $builder->where("renstra_variabel_target.id_semester IS NULL");
            }
        }
        return $builder->get()->getResult();
    }

    function getIndikatorKinerjaVariabel($data = null){
        $builder = $this->db
            ->table("renstra_detail")
            ->select("renstra_detail.formula, renstra_detail.id_detail_renstra, 
                renstra_kinerja.tahun, renstra_kinerja.id_semester, renstra_kinerja.id_kinerja_renstra")
            ->join("renstra_indikator_variabel", "renstra_indikator_variabel.id_detail_renstra = renstra_detail.id_detail_renstra")
            ->join("renstra_kinerja", "renstra_kinerja.id_detail_renstra = renstra_detail.id_detail_renstra");
        if(!empty($data['id_variabel'])){
            $builder->where("renstra_indikator_variabel.id_variabel", $data['id_variabel']);
        }
        if(!empty($data['tahun'])){
            $builder->where("renstra_kinerja.tahun", $data['tahun']);
            if(!empty($data['id_semester'])){
                $builder->where("renstra_kinerja.id_semester", $data['id_semester']);
            }else{
                $builder->where("renstra_kinerja.id_semester IS NULL");
            }
        }
        return $builder->get()->getResult();
    }

    function getAnggaran($data=null)
    {
        $builder = $this->db->table('renstra_anggaran');
        $builder->select("renstra_anggaran.*, 
        GROUP_CONCAT(DISTINCT CONCAT(renstra_anggaran_bulan.id_bulan,'|',COALESCE(renstra_anggaran_bulan.realisasi_bulan,0),'|',COALESCE(renstra_anggaran_bulan.catatan_bulan,''),'|',renstra_anggaran_bulan.id_semester,'|',COALESCE(renstra_anggaran_bulan.target_bulan,0)) SEPARATOR '----') as anggaran_bulan");
        $builder->join("renstra_anggaran_bulan","renstra_anggaran_bulan.id_anggaran_renstra = renstra_anggaran.id_anggaran_renstra", "left");

        if(isset($data['with_bulan']) && $data['with_bulan']) $builder->where('renstra_anggaran.bulan IS NOT NULL');
        // else $builder->where('renstra_anggaran.bulan IS NULL');

        if(!empty($data['with_semester'])) $builder->where('renstra_anggaran.id_parent IS NOT NULL');
        if(!empty($data['with_tahun'])) $builder->where('renstra_anggaran.id_semester IS NULL');
        if(!empty($data['id_detail_renstra']))  $builder->where('renstra_anggaran.id_detail_renstra',$data['id_detail_renstra']);

        if(!empty($data['tahun'])) $builder->where('renstra_anggaran.tahun',$data['tahun']);
        if(!empty($data['bulan'])) $builder->where('renstra_anggaran.bulan',$data['bulan']);
        if(!empty($data['id_semester'])) $builder->where('renstra_anggaran.id_semester',$data['id_semester']);

        if(!empty($data['id_anggaran_renstra'])){
            $builder->where('renstra_anggaran.id_anggaran_renstra',$data['id_anggaran_renstra']);
            $builder->groupBy("renstra_anggaran.id_anggaran_renstra");
            return  $builder->get()->getRow();
        }else {
            $builder->groupBy("renstra_anggaran.id_anggaran_renstra");
            return $builder->get()->getResult();
        }
    }

    function getAnggaranSumPemda($data=null){
        /*$where =""; $group =""; $sq="";
        if(isset($data['tahun']) && !empty($data['tahun'])) $where .= " AND renstra_anggaran.tahun = '".$data['tahun']."'";
        if(isset($data['id_renstra']) && !empty($data['id_renstra'])) $where .= " AND s.id_renstra = '".$data['id_renstra']."'";

        if($data['kategori']=='VS')  {
            $sq = ", ms.id_parent as id_detail_renstra ";
            if(isset($data['id_detail_renstra'])) $where .= " AND ms.id_parent = '".$data['id_detail_renstra']."'";
            $group .= " GROUP BY renstra_anggaran.tahun,ms.id_detail_renstra";
        }else if($data['kategori']=='MS')  {
            $sq = ", tj.id_parent as id_detail_renstra ";
            if(isset($data['id_detail_renstra'])) $where .= " AND tj.id_parent = '".$data['id_detail_renstra']."'";
            $group .= " GROUP BY renstra_anggaran.tahun,tj.id_parent";
        }else  if($data['kategori']=='TJ')  {
            $sq = ", rp.id_parent as id_detail_renstra ";
            if(isset($data['id_detail_renstra'])) $where .= " AND rp.id_parent = '".$data['id_detail_renstra']."'";
            $group .= " GROUP BY renstra_anggaran.tahun,rp.id_parent";
        }else if($data['kategori']=='IK')  {
            $sq = ", sr.id_detail_renstra ";
            if(isset($data['id_detail_renstra'])) $where .= " AND sr.id_parent = '".$data['id_detail_renstra']."'";
            $group .= " GROUP BY renstra_anggaran.tahun,sr.id_detail_renstra";
        } else {
            $sq = ", rp.id_detail_renstra ";
            if(isset($data['id_detail_renstra'])) $where .= " AND rp.id_detail_renstra = '".$data['id_detail_renstra']."'";
            $group .= " GROUP BY  renstra_anggaran.tahun,rp.id_detail_renstra";
        }
        $sql = "SELECT
                renstra_anggaran.kode_urut,
                renstra_anggaran.tahun,
                Sum(renstra_anggaran.target_renstra) as target_renstra,
                    Sum(renstra_anggaran.realisasi_renstra) as realisasi_renstra $sq

                FROM
                renstra_anggaran
                LEFT JOIN renstra_detail AS s ON
                    renstra_anggaran.id_detail_renstra = s.id_detail_renstra
                        AND s.kategori = 'SK'
                AND s.is_aktif=1
                LEFT JOIN renstra_detail AS kg ON s.id_parent = kg.id_detail_renstra
                LEFT JOIN renstra_detail AS pr ON kg.id_parent = pr.id_detail_renstra
                LEFT JOIN renstra_detail AS ss ON pr.id_parent = ss.id_detail_renstra
                LEFT JOIN renstra_detail AS tj ON ss.id_parent = tj.id_detail_renstra
                LEFT JOIN renstra_detail AS ms ON tj.id_parent = ms.id_detail_renstra
	            LEFT JOIN renstra_detail AS rp ON tj.id_rpjmd = rp.id_detail_renstra
	           INNER JOIN renstra_detail AS sr ON tj.id_rpjmd = sr.id_parent
	           AND sr.id_detail_renstra IN
	               (SELECT x.id_detail_renstra FROM renstra_penanggungjawab_unit x
	               WHERE sr.id_detail_renstra = x.id_detail_renstra
	                 AND x.id_unit = renstra_anggaran.id_unit)
                WHERE  1  AND renstra_anggaran.id_semester IS NULL $where $group";*/

        $sql="SELECT
                renstra_detail.kode_urut,
                 renstra_detail.id_unit,
                vw_renstra_anggaran.id_detail_renstra,
                vw_renstra_anggaran.id_renstra,
                vw_renstra_anggaran.tahun,
                Sum(vw_renstra_anggaran.realisasi_bulan) as realisasi_renstra,
                Sum(vw_renstra_anggaran.target_bulan) as target_renstra
                FROM
                vw_renstra_anggaran INNER JOIN renstra_detail ON 
                vw_renstra_anggaran.id_detail_renstra = renstra_detail.id_detail_renstra 
                AND renstra_detail.id_unit='P010' WHERE 1 ";
        if(isset($data['id_renstra'])) $sql .= " AND vw_renstra_anggaran.id_renstra = '".$data['id_renstra']."'";
        if(isset($data['tahun'])) $sql .= " AND vw_renstra_anggaran.tahun = '".$data['tahun']."'";
        if(isset($data['id_detail_renstra'])) $sql .= " AND vw_renstra_anggaran.id_detail_renstra = '".$data['id_detail_renstra']."'";

        $sql .=" GROUP BY
                vw_renstra_anggaran.id_detail_renstra,
                vw_renstra_anggaran.id_renstra,
                vw_renstra_anggaran.tahun ";

        return $this->db->query($sql)->getResult();


        return $this->db->query($sql)->getResult();

    }

    function getAnggaranSumOri($data=null){
        $where =""; $group =""; $sq="";
        if(isset($data['id_semester']) && !empty($data['id_semester'])) {
            $data['with_semester']=1;
            $where .= " AND renstra_anggaran.id_semester = '".$data['id_semester']."'";
        }

        if(isset($data['tahun']) && !empty($data['tahun'])) $where .= " AND renstra_anggaran.tahun = '".$data['tahun']."'";

        if(isset($data['id_unit']) && !empty($data['id_unit'])) {
            $sq .= ", renstra_anggaran.id_unit ";
            switch ($data['kategori']) {
                case 'SK':
                    $sq .= ", s.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,s.id_detail_renstra";
                    if($data['id_detail_renstra']) $where .= " AND s.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'IS':
                    $sq .= ", s.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,s.id_detail_renstra";
                    if(isset($data['id_detail_renstra']) && $data['id_detail_renstra']) $where .= " AND s.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'IK':
                    $sq .= " , ss.id_detail_renstra as id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,ss.id_detail_renstra";
                    if($data['id_detail_renstra']) $where .= " AND ss.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'IP':
                    /*$sq .= ", s.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,s.id_detail_renstra";

                    if(isset($data['id_detail_renstra']) && $data['id_detail_renstra']) $where .= " AND s.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    */
                    $sq .= ", pr.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,pr.id_detail_renstra ";
                    if($data['id_detail_renstra']) $where .= " AND pr.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'IG':
                    $sq .= ",kg.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,kg.id_detail_renstra ";
                    if($data['id_detail_renstra']) $where .= " AND kg.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'KG':
                    $sq .= ",kg.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,kg.id_detail_renstra ";
                    if($data['id_detail_renstra']) $where .= " AND kg.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'PR':
                    $sq .= ", pr.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,pr.id_detail_renstra ";
                    if($data['id_detail_renstra']) $where .= " AND pr.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'SS':
                    $sq .= " , ss.id_detail_renstra as id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,ss.id_detail_renstra";
                    if($data['id_detail_renstra']) $where .= " AND ss.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'IT':
                    $sq .= " , tj.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,tj.id_detail_renstra";
                    if($data['id_detail_renstra']) $where .= " AND tj.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'TJ':
                    $sq .= " , tj.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,tj.id_detail_renstra";
                    if($data['id_detail_renstra']) $where .= " AND tj.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
                case 'MS':
                    $sq .= " , tj.id_parent as id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,tj.id_parent";
                    if($data['id_detail_renstra']) $where .= " AND tj.id_parent = '".$data['id_detail_renstra']."'";
                    break;
                case 'VS':
                    $sq .= " , ms.id_parent as id_detail_renstra ";
                    $sg = " , renstra_anggaran.tahun,ms.id_detail_renstra ";
                    if($data['id_detail_renstra']) $where .= " AND ms.id_parent = '".$data['id_detail_renstra']."'";
                    break;
                default:
                    $sq .= ", s.id_detail_renstra ";
                    $sg = " ,renstra_anggaran.tahun,s.id_detail_renstra";
                    if(isset($data['id_detail_renstra']) && $data['id_detail_renstra']) $where .= " AND s.id_detail_renstra = '".$data['id_detail_renstra']."'";
                    break;
            }

            $where .= " AND renstra_anggaran.id_unit = '".$data['id_unit']."'";
            if(isset($data['with_semester']) && $data['with_semester']) $group .= " GROUP BY renstra_anggaran.id_semester, renstra_anggaran.tahun, renstra_anggaran.id_unit ".$sg;
            else $group .= " GROUP BY renstra_anggaran.tahun, renstra_anggaran.id_unit ".$sg;

        }else{
            if($data['kategori']=='VS')  {
                $sq = ", ms.id_parent as id_detail_renstra ";
                if(isset($data['id_detail_renstra'])) $where .= " AND ms.id_parent = '".$data['id_detail_renstra']."'";
                $group .= " GROUP BY renstra_anggaran.tahun,ms.id_detail_renstra";
            }else if($data['kategori']=='MS')  {
                $sq = ", tj.id_parent as id_detail_renstra ";
                if(isset($data['id_detail_renstra'])) $where .= " AND tj.id_parent = '".$data['id_detail_renstra']."'";
                $group .= " GROUP BY renstra_anggaran.tahun,tj.id_parent";
            }else  if($data['kategori']=='TJ')  {
                $sq = ", rp.id_parent as id_detail_renstra ";
                if(isset($data['id_detail_renstra'])) $where .= " AND rp.id_parent = '".$data['id_detail_renstra']."'";
                $group .= " GROUP BY renstra_anggaran.tahun,rp.id_parent";
            }else if($data['kategori']=='IK')  {
                $sq = ", sr.id_detail_renstra ";
                if(isset($data['id_detail_renstra'])) $where .= " AND sr.id_parent = '".$data['id_detail_renstra']."'";
                $group .= " GROUP BY renstra_anggaran.tahun,sr.id_detail_renstra";
            } else {
                $sq = ", rp.id_detail_renstra ";
                if(isset($data['id_detail_renstra'])) $where .= " AND rp.id_detail_renstra = '".$data['id_detail_renstra']."'";
                $group .= " GROUP BY  renstra_anggaran.tahun,rp.id_detail_renstra";
            }
        }


        if(isset($data['with_semester']) && $data['with_semester']) $sq .= ", renstra_anggaran.id_semester ";
        $sql ="SELECT               
                renstra_anggaran.kode_urut,
                renstra_anggaran.tahun,                
                ";
        if(isset($data['with_semester']) && $data['with_semester']) $sql .=" Sum(renstra_anggaran.target_renstra) as target_renstra,";
        else $sql .=" Sum(renstra_anggaran.target_renstra) as target_renstra,";
        $sql .= " Sum(renstra_anggaran.realisasi_renstra) as realisasi_renstra 
                ".$sq."
                FROM
                renstra_anggaran
                LEFT JOIN renstra_detail AS s ON renstra_anggaran.id_detail_renstra = s.id_detail_renstra AND s.kategori = 'SK'
                AND s.is_aktif=1 
                LEFT JOIN renstra_detail AS kg ON s.id_parent = kg.id_detail_renstra
                LEFT JOIN renstra_detail AS pr ON kg.id_parent = pr.id_detail_renstra
                LEFT JOIN renstra_detail AS ss ON pr.id_parent = ss.id_detail_renstra
                LEFT JOIN renstra_detail AS tj ON ss.id_parent = tj.id_detail_renstra 
                LEFT JOIN renstra_detail AS ms ON tj.id_parent = ms.id_detail_renstra 
	            LEFT JOIN renstra_detail AS rp ON tj.id_rpjmd = rp.id_detail_renstra 
	           INNER JOIN renstra_detail AS sr ON tj.id_rpjmd = sr.id_parent
	           AND sr.id_detail_renstra IN (SELECT x.id_detail_renstra FROM renstra_penanggungjawab_unit x WHERE sr.id_detail_renstra = x.id_detail_renstra AND x.id_unit = renstra_anggaran.id_unit)
                WHERE  ";
        if(isset($data['bulan']) && $data['bulan']){
            if (isset($data['with_semester']) && $data['with_semester']) $sql .= "  renstra_anggaran.id_semester IS NOT null AND renstra_anggaran.bulan IS NOT NULL " . $where . " " . $group . "     ";
            else $sql .= "  renstra_anggaran.id_semester IS NULL AND renstra_anggaran.bulan IS NOT NULL " . $where . " " . $group . "     ";
        }else {
            if (isset($data['with_semester']) && $data['with_semester']) $sql .= "  renstra_anggaran.id_semester IS NOT null " . $where . " " . $group . "     ";
            else $sql .= "  renstra_anggaran.id_semester IS NULL " . $where . " " . $group . "     ";
        }

        return $this->db->query($sql)->getResult();

    }

    function getRealisasiAnggaranUnit($tahun = null, $limit = null) {
        if(empty($tahun)) $tahun = date("Y");
        $limitFilter = "";
        if($limit != null){
            $limitFilter = "LIMIT $limit";
        }

        $sql = "SELECT
            m_unit.keterangan AS unit,
            m_unit.id_unit AS id_unit,
            vw_renstra_anggaran.id_renstra AS id_renstra,
            vw_renstra_anggaran.tahun AS tahun,
            COALESCE(sum( vw_renstra_anggaran.realisasi_bulan ),0) AS realisasi_anggaran,
            COALESCE(sum( vw_renstra_anggaran.target_bulan ),0) AS pagu_anggaran,
            ROUND( COALESCE ( sum( vw_renstra_anggaran.realisasi_bulan )/ sum( vw_renstra_anggaran.target_bulan ), 0 ) * 100, 2 ) AS serapan 
        FROM
            m_unit
            LEFT JOIN renstra_detail ON m_unit.id_unit = renstra_detail.id_unit 
                AND renstra_detail.is_aktif = 1
                AND renstra_detail.kategori = IF( m_unit.kategori = 'pemda', 'VS', 'TJ' )
            LEFT JOIN vw_renstra_anggaran ON vw_renstra_anggaran.id_detail_renstra = renstra_detail.id_detail_renstra 
                AND vw_renstra_anggaran.id_renstra = renstra_detail.id_renstra
                AND vw_renstra_anggaran.tahun = '$tahun' 
        WHERE
            1 
            AND m_unit.is_aktif = '1' 
        GROUP BY
            m_unit.id_unit,
            renstra_detail.id_renstra,
            vw_renstra_anggaran.tahun
        ORDER BY serapan desc
        $limitFilter";

        return $this->db->query($sql)->getResult();
    }

    function getAnggaranSum($data=null){
        $sql="SELECT
                renstra_detail.kode_urut,
                renstra_detail.id_unit,
                vw_renstra_anggaran.id_detail_renstra,
                vw_renstra_anggaran.id_renstra,
                vw_renstra_anggaran.tahun,
                Sum(vw_renstra_anggaran.realisasi_bulan) as realisasi_renstra,
                Sum(vw_renstra_anggaran.target_bulan) as target_renstra,
                GROUP_CONCAT(DISTINCT CONCAT(vw_renstra_anggaran.id_bulan,'|',COALESCE(vw_renstra_anggaran.realisasi_bulan,0),'|','','|',vw_renstra_anggaran.id_semester,'|',COALESCE(vw_renstra_anggaran.target_bulan,0)) SEPARATOR '----') as anggaran_bulan
                FROM
                vw_renstra_anggaran
                  INNER JOIN renstra_detail ON 
                vw_renstra_anggaran.id_detail_renstra = renstra_detail.id_detail_renstra 
                 WHERE 1 ";
        if(isset($data['id_renstra'])) $sql .= " AND vw_renstra_anggaran.id_renstra = '".$data['id_renstra']."'";
        if(isset($data['tahun'])) $sql .= " AND vw_renstra_anggaran.tahun = '".$data['tahun']."'";
        if(isset($data['id_detail_renstra'])) $sql .= " AND vw_renstra_anggaran.id_detail_renstra = '".$data['id_detail_renstra']."'";

        $sql .=" GROUP BY
                vw_renstra_anggaran.id_detail_renstra,
                vw_renstra_anggaran.id_renstra,
                vw_renstra_anggaran.tahun ";

        return $this->db->query($sql)->getResult();
    }

    function getDetailKinerja($data=null)
    {
        $builder = $this->db->table('renstra_detail');
        $builder->select("concat(trim(renstra_detail.kode_urut),'.',trim(renstra_detail.urut)) as kode_urut_full, 
        vw_renstra_kinerja.*,renstra_detail.is_min,renstra_detail.is_all, 
         m.is_indikator, m.urut as urut_kategori, m.kode_urut as kode_urut_kategori,
         m_unit.keterangan as unit, m_daerah.daerah as daerah,
            m_unit.kategori as kategori_unit, m_unit.kode as kode_unit, m.bg_color");
        $builder->join("renstra", "renstra.id_renstra = renstra_detail.id_renstra");
        $builder->join("m_kategori_renstra as m", "m.kategori = renstra_detail.kategori");
        $builder->join("m_unit", "m_unit.id_unit = renstra_detail.id_unit");
        $builder->join("m_daerah", "m_daerah.id_daerah = renstra_detail.id_daerah");
        $builder->join("renstra_detail as parent","renstra_detail.id_parent = parent.id_detail_renstra AND parent.is_aktif=1");
        $builder->where('renstra_detail.is_aktif', 1);
        if(isset($data['id_parent_sasaran']) && !empty($data['id_parent_sasaran']))  {
            $builder->select("c.urut,c.kode_urut, c.uraian, c.kategori,
                c.satuan, c.is_iku, c.is_pk, c.id_unit,c.id_daerah,
                c.definisi_operasional, c.id_ik,c.id_parent as id_parent_detail_renstra,
                b.uraian as uraian_parent, b.id_parent as id_ik_parent,
                mk.uraian as kategori_parent, b.is_aktif as is_aktif_parent, b.urut as urut_parent");
            $builder->join("renstra_detail as b","b.id_parent = parent.id_detail_renstra AND b.kategori='SS'");
            $builder->join("renstra_detail as c","c.id_parent = b.id_detail_renstra AND c.kategori='IK'");
            $builder->join("vw_renstra_kinerja", "c.id_detail_renstra = vw_renstra_kinerja.id_detail_renstra");
            $builder->join("m_kategori_renstra as mk","mk.kategori = b.kategori");
            $builder->where('renstra_detail.id_detail_renstra',$data['id_parent_sasaran']);
            $builder->where('vw_renstra_kinerja.bulan IS NULL');
            if(!empty($data['id_unit']))  $builder->where('c.id_unit',$data['id_unit']);
            if(!empty($data['id_daerah']))  $builder->where('c.id_daerah',$data['id_daerah']);

            if(!empty($data['with_periode'])){
                $builder->select("GROUP_CONCAT(DISTINCT CONCAT(periode_status.tahun,'|',periode_status.is_aktif)) as periode_status");
                $builder->join("renstra_detail_periode as periode_status","periode_status.id_detail_renstra = b.id_detail_renstra", "left");
                if(!empty($data['tahun']))  {
                    $builder->where('periode_status.is_aktif',1);
                    $builder->where('periode_status.tahun',$data['tahun']);
                }
                $builder->groupBy("c.id_detail_renstra");
            }
        }else{
            $builder->select("renstra_detail.urut,renstra_detail.kode_urut, renstra_detail.uraian, renstra_detail.kategori,
                renstra_detail.satuan, renstra_detail.is_iku, renstra_detail.is_pk, renstra_detail.id_unit,renstra_detail.id_daerah,
                renstra_detail.definisi_operasional, renstra_detail.id_ik,renstra_detail.id_parent as id_parent_detail_renstra,parent.uraian as uraian_parent, 
                parent.id_detail_renstra as id_ik_parent,mk.uraian as kategori_parent, parent.is_aktif as is_aktif_parent, parent.urut as urut_parent");
            $builder->join("vw_renstra_kinerja", "renstra_detail.id_detail_renstra = vw_renstra_kinerja.id_detail_renstra", "left");
            $builder->join("m_kategori_renstra as mk","mk.kategori = parent.kategori");
            $builder->where('vw_renstra_kinerja.bulan IS NULL');
            if(!empty($data['id_detail_renstra']))  $builder->where('renstra_detail.id_detail_renstra',$data['id_detail_renstra']);
            if(!empty($data['id_unit']))  $builder->where('renstra_detail.id_unit',$data['id_unit']);
            if(!empty($data['id_daerah']))  $builder->where('renstra_detail.id_daerah',$data['id_daerah']);
            if(!empty($data['id_parent']))  $builder->where('renstra_detail.id_parent',$data['id_parent']);
            if(!empty($data['kategori']))  $builder->where('renstra_detail.kategori',$data['kategori']);

            if(!empty($data['with_periode'])){
                $builder->select("GROUP_CONCAT(DISTINCT CONCAT(periode_status.tahun,'|',periode_status.is_aktif)) as periode_status");
                $builder->join("renstra_detail_periode as periode_status","periode_status.id_detail_renstra = parent.id_detail_renstra", "left");
                if(!empty($data['tahun']))  {
                    $builder->where('periode_status.is_aktif',1);
                    $builder->where('periode_status.tahun',$data['tahun']);
                }
                $builder->groupBy("renstra_detail.id_detail_renstra");
            }
        }
        if(!empty($data['tahun'])) $builder->where('vw_renstra_kinerja.tahun',$data['tahun']);
        if(!empty($data['d_detail_renstra'])) $builder->where('vw_renstra_kinerja.id_detail_renstra',$data['id_detail_renstra']);
        if(!empty($data['kode_urut'])) $builder->where("renstra_detail.kode_urut LIKE '".$data['kode_urut']."%' ");
        if (!empty($data['with_semester'])) $builder->where('vw_renstra_kinerja.id_parent IS NOT NULL');
        if(!empty($data['id_parent_kinerja']))  {
            if ($data['id_parent_kinerja'] == "IS NOT NULL")  $builder->where('vw_renstra_kinerja.id_parent IS NOT NULL');
            else $builder->where('vw_renstra_kinerja.id_parent',$data['id_parent_kinerja']);
        }else  $builder->where('vw_renstra_kinerja.id_parent IS NULL');
        if(!empty($data['id_semester'])) {
            $builder->select("vw_renstra_kinerja_triwulan.realisasi_renstra, renstra_kinerja_triwulan.catatan_realisasi, renstra_kinerja_triwulan.id_kinerja_renstra as id_kinerja_renstra_triwulan, renstra_kinerja_triwulan.target_renstra as target_renstra_triwulan");
            $builder->join("vw_renstra_kinerja renstra_kinerja_triwulan","renstra_kinerja_triwulan.id_parent = renstra_kinerja.id_kinerja_renstra AND renstra_kinerja_triwulan.id_semester = '".$data['id_semester']."'", "left");
            if(isset($data['bulan']) && !empty($data['bulan'])) $builder->where('renstra_kinerja_triwulan.bulan', $data['bulan']);
            else $builder->where('renstra_kinerja_triwulan.bulan IS NULL');
        }else $builder->where('vw_renstra_kinerja.bulan IS NULL');

        // $builder->orderBy('renstra_detail.urut ASC');
        $builder->orderBy('vw_renstra_kinerja.tahun ASC');

        return  $builder->get()->getResult();
    }

    function getRenstraKinerja($data=null){
        $builder = $this->db->table('renstra_detail');
        $builder->select("DISTINCT concat(trim(renstra_detail.kode_urut),'.',trim(renstra_detail.urut)) as kode_urut_full, 
        renstra_detail.urut,renstra_detail.kode_urut, renstra_detail.uraian, renstra_detail.kategori,
        renstra_detail.satuan,renstra_detail.is_min, renstra_detail.is_all,renstra_detail.is_iku, renstra_detail.is_pk, renstra_detail.id_unit,renstra_detail.id_daerah,
        renstra_detail.definisi_operasional, renstra_detail.id_ik,renstra_detail.id_parent as id_parent_detail_renstra,
        vw_renstra_kinerja.*,
         m.is_indikator, m.urut as urut_kategori, m.kode_urut as kode_urut_kategori,
         m_unit.keterangan as unit, m_daerah.daerah as daerah,
            m_unit.kategori as kategori_unit, m_unit.kode as kode_unit, m.bg_color");
        $builder->join("renstra","renstra.id_renstra = renstra_detail.id_renstra");
        $builder->join("m_kategori_renstra as m","m.kategori = renstra_detail.kategori", "left");
        $builder->join("m_unit","m_unit.id_unit = renstra_detail.id_unit", "left");
        $builder->join("m_daerah","m_daerah.id_daerah = renstra_detail.id_daerah", "left");
        $builder->join("vw_renstra_kinerja","renstra_detail.id_detail_renstra = vw_renstra_kinerja.id_detail_renstra", "left");
        $builder->where('renstra_detail.is_aktif',1);
        $builder->where('vw_renstra_kinerja.bulan IS NULL');
        if(!empty($data['with_semester'])) $builder->where('vw_renstra_kinerja.id_parent IS NOT NULL');

        if(!empty($data['id_kinerja_renstra'])){
            $builder->where('vw_renstra_kinerja.id_kinerja_renstra',$data['id_kinerja_renstra']);
            return  $builder->get()->getRow();
        }
        if(!empty($data['with_unit_pj'])){
            $builder->select("GROUP_CONCAT(DISTINCT CONCAT(u.id_unit,'#',u.unit) SEPARATOR '----') as unit_pj");
            $builder->join("renstra_penanggungjawab_unit as u","u.id_detail_renstra = renstra_detail.id_detail_renstra", "left");
            $builder->groupBy("u.id_detail_renstra");
        }

        if(!empty($data['with_pj'])){
            $builder->select("GROUP_CONCAT(DISTINCT CONCAT(p.id_pegawai,'#',p.pegawai,'#',p.jabatan,'#',p.id_unit,'#',p.id_daerah) SEPARATOR '----') as pegawai_pj");
            $builder->join("renstra_penanggungjawab as p","p.id_detail_renstra = renstra_detail.id_detail_renstra", "left");
            $builder->groupBy("p.id_detail_renstra");
        }

        if(!empty($data['with_parent'])){
            $builder->select("parent.uraian as uraian_parent, parent.kode_urut as kodeurut_parent, parent.kategori as kategori_parent, parent.id_detail_renstra as id_ik_parent,mk.uraian as uraian_kategori_parent, parent.is_aktif as is_aktif_parent, parent.urut as urut_parent");

            $builder->join("renstra_detail as parent","renstra_detail.id_parent = parent.id_detail_renstra AND parent.is_aktif=1", "left");

            $builder->join("m_kategori_renstra as mk","mk.kategori = parent.kategori", "left");
            if(!empty($data['id_grandparen_kinerja']))  {
                $builder->join("renstra_detail as gp","parent.id_parent = gp.id_detail_renstra", "left");
                $builder->where('gp.id_parent',$data['id_grandparen_kinerja']);
            }
            if(!empty($data['id_parent_sasaran']))  {
                $builder->join("renstra_detail as gp","parent.id_parent = gp.id_detail_renstra", "left");
                $builder->where('gp.id_detail_renstra',$data['id_parent_sasaran']);
            }

        }
        if(!empty($data['with_sasaran'])){
            $builder->join("renstra_detail as a","a.id_parent = renstra_detail.id_detail_renstra", "left");
            $builder->join("renstra_detail as b","b.id_parent = a.id_detail_renstra", "left");
            if(!empty($data['id_parent_sasaran']))  {
                $builder->where('b.id_detail_renstra',$data['id_parent_sasaran']);
            }
        }

        if(!empty($data['with_ik'])){
            $builder->select("ik.uraian as uraian_ik, ik.urut as urut_ik, ik.kategori as kategori_ik, ik.is_aktif as is_aktif_ik,
            ikp.uraian as uraian_ik_parent, ik.id_parent as id_parent_ik, ikp.id_parent as id_gp_ik, ikp.kategori as kategori_ik_parent, ik.is_aktif as is_aktif_ik_parent");
            $builder->join("renstra_detail as ik","renstra_detail.id_ik = ik.id_detail_renstra", "left");
            $builder->join("renstra_detail as ikp","ik.id_parent = ikp.id_detail_renstra", "left");
            if(!empty($data['id_parent_ik']))  $builder->where('ik.id_parent',$data['id_parent_ik']);
        }

        if(!empty($data['with_indikator'])){
            $builder->select("ik.uraian as uraian_indikator, ik.is_aktif as is_aktif_indikator");
            $builder->join("renstra_detail as ik","renstra_detail.id_ik = ik.id_detail_renstra", "left");
            if(!empty($data['id_grandparen_indikator']))  {
                $builder->where('ik.id_parent',$data['id_grandparen_indikator']);
            }
        }

        if(isset($data['id_unit'])  && !empty($data['id_unit']))  $builder->where('renstra_detail.id_unit',$data['id_unit']);
        if(!empty($data['kode_urut'])) $builder->where("renstra_detail.kode_urut LIKE '".$data['kode_urut']."%' ");
        if(!empty($data['id_daerah']))  $builder->where('renstra_detail.id_daerah',$data['id_daerah']);
        if(!empty($data['kategori']))  $builder->where('renstra_detail.kategori',$data['kategori']);
        if(!empty($data['id_parent']))  $builder->where('renstra_detail.id_parent',$data['id_parent']);
        if(!empty($data['id_parent_list']))  $builder->whereIn('renstra_detail.id_parent',$data['id_parent_list']);
        if(!empty($data['id_rpjmd']))  $builder->where('renstra_detail.id_rpjmd',$data['id_rpjmd']);
        // if(!empty($data['id_ik']))  $builder->where('renstra_detail.id_ik',$data['id_ik']);
        if(!empty($data['id_parent_kinerja']))  {
            if ($data['id_parent_kinerja'] == "IS NOT NULL")  $builder->where('vw_renstra_kinerja.id_parent IS NOT NULL');
            else $builder->where('vw_renstra_kinerja.id_parent',$data['id_parent_kinerja']);
        }else  $builder->where('vw_renstra_kinerja.id_parent IS NULL');

        if(!empty($data['id_detail_renstra']))  $builder->where('renstra_detail.id_detail_renstra',$data['id_detail_renstra']);
        if(isset($data['id_renstra']) && !empty($data['id_renstra']))  $builder->where('renstra_detail.id_renstra',$data['id_renstra']);
        // else $builder->where('renstra_detail.is_aktif',1);

        if(!empty($data['tahun'])) $builder->where('vw_renstra_kinerja.tahun',$data['tahun']);
        if(!empty($data['id_semester'])) {
            $builder->select("renstra_kinerja_triwulan.realisasi_renstra, renstra_kinerja_triwulan.catatan_realisasi, renstra_kinerja_triwulan.id_kinerja_renstra as id_kinerja_renstra_triwulan, renstra_kinerja_triwulan.target_renstra as target_renstra_triwulan");
            $builder->join("vw_renstra_kinerja renstra_kinerja_triwulan","renstra_kinerja_triwulan.id_parent = vw_renstra_kinerja.id_kinerja_renstra AND renstra_kinerja_triwulan.id_semester = '".$data['id_semester']."'", "left");
            if(isset($data['bulan']) && !empty($data['bulan'])) $builder->where('renstra_kinerja_triwulan.bulan', $data['bulan']);
            else $builder->where('renstra_kinerja_triwulan.bulan IS NULL');
        }else $builder->where('vw_renstra_kinerja.bulan IS NULL');

        if(!empty($data['without_non_indikator'])){
            $builder->where("m.is_indikator", "1");
        }
        if(isset($data['is_aktif']))  $builder->where('renstra_detail.is_aktif',$data['is_aktif']);
        if(!empty($data['with_periode'])){
            $builder->select("GROUP_CONCAT(DISTINCT CONCAT(periode_status.tahun,'|',periode_status.is_aktif)) as periode_status");
            $builder->join("renstra_detail_periode as periode_status","periode_status.id_detail_renstra = parent.id_detail_renstra", "left");
            if(!empty($data['tahun']))  {
                $builder->where('periode_status.is_aktif',1);
                $builder->where('periode_status.tahun',$data['tahun']);
            }
            $builder->groupBy("renstra_detail.id_detail_renstra");
        }
        $builder->orderBy('renstra_detail.kode_urut ASC');
        $builder->orderBy('vw_renstra_kinerja.tahun ASC');

        if(!empty($data['show_query'])){
            echo $builder->getCompiledSelect();
            exit();
        }
        return  $builder->get()->getResult();
    }

    function getRenstraAnggaran($data){
        $builder = $this->db->table('renstra_detail');
        $builder->select("concat(trim(renstra_detail.kode_urut),'.',trim(renstra_detail.urut)) as kode_urut_full, 
        renstra_detail.urut, renstra_detail.uraian, 
        renstra_detail.id_parent as id_parent_detail_renstra, renstra_anggaran.*, ");
        // $builder->from("renstra_detail");
        $builder->join("renstra_anggaran","renstra_detail.id_detail_renstra = renstra_anggaran.id_detail_renstra");

        if(!empty($data['with_semester'])) $builder->where('renstra_anggaran.id_parent IS NOT NULL');

        if(!empty($data['id_anggaran_renstra'])){
            $builder->where('renstra_anggaran.id_anggaran_renstra',$data['id_anggaran_renstra']);
            $query = $builder->get();
            return $query->getRow();
        }
        if(!empty($data['with_parent'])){
            $builder->select("parent.uraian as uraian_parent, parent.id_detail_renstra as id_ik_parent,
            parent.is_aktif as is_aktif_parent,
            ik.uraian as uraian_ik, ik.kategori as kategori_ik, ik.is_aktif as is_aktif_ik,
            ikp.uraian as uraian_ik_parent, ikp.kategori as kategori_ik_parent, ik.is_aktif as is_aktif_ik_parent
            ");
            $builder->join("renstra_detail as parent","renstra_detail.id_parent = parent.id_detail_renstra", "left");
            $builder->join("renstra_detail as ik","renstra_detail.id_ik = ik.id_detail_renstra", "left");
            $builder->join("renstra_detail as ikp","ik.id_parent = ikp.id_detail_renstra", "left");
        }
        if(!empty($data['id_unit']))  $builder->where('renstra_detail.id_unit',$data['id_unit']);
        if(!empty($data['id_daerah']))  $builder->where('renstra_detail.id_daerah',$data['id_daerah']);
        if(!empty($data['kategori']))  $builder->where('renstra_detail.kategori',$data['kategori']);
        if(!empty($data['id_parent']))  $builder->where('renstra_detail.id_parent',$data['id_parent']);
        if(!empty($data['id_parent_anggaran']))  {
            if ($data['id_parent_anggaran'] == "IS NOT NULL")  $builder->where('renstra_anggaran.id_parent IS NOT NULL');
            else  $builder->where('renstra_anggaran.id_parent',$data['id_parent_anggaran']);
        }
        else  $builder->where('renstra_anggaran.id_parent IS NULL');
        if(!empty($data['id_detail_renstra']))  $builder->where('renstra_detail.id_detail_renstra',$data['id_detail_renstra']);
        if(isset($data['is_aktif']))  $builder->where('renstra_detail.is_aktif',$data['is_aktif']);
        if(!empty($data['tahun'])) $builder->where('renstra_anggaran.tahun',$data['tahun']);
        if(!empty($data['id_semester'])) {
            $builder->select("renstra_anggaran_triwulan.realisasi_renstra, renstra_anggaran_triwulan.catatan_realisasi, renstra_anggaran_triwulan.id_anggaran_renstra as id_anggaran_renstra_triwulan");
            $builder->join("renstra_anggaran renstra_anggaran_triwulan","renstra_anggaran_triwulan.id_parent = renstra_anggaran.id_anggaran_renstra AND renstra_anggaran_triwulan.id_semester = '".$data['id_semester']."'", "left");
            if(isset($data['bulan']) && !empty($data['bulan'])) $builder->where('renstra_anggaran_triwulan.bulan', $data['bulan']);
            else $builder->where('renstra_anggaran_triwulan.bulan IS NULL');
        }else $builder->where('renstra_anggaran.bulan IS NULL');
        if(isset($data['is_aktif']))  $builder->where('renstra_detail.is_aktif',$data['is_aktif']);
        if(!empty($data['with_periode'])){
            $builder->join("renstra_detail_periode as periode_status","periode_status.id_detail_renstra = parent.id_detail_renstra", "left");
            if(!empty($data['tahun']))  {
                $builder->where('periode_status.is_aktif',1);
                $builder->where('periode_status.tahun',$data['tahun']);
            }
            $builder->groupBy("renstra_detail.id_detail_renstra");
        }

        return  $builder->get()->getResult();
    }

    function getVariabel($data = array()){
        $builder = $this->db->table("renstra_variabel")
            ->select("renstra_variabel.*, m_unit.keterangan as unit, renstra_detail.uraian as program")
            ->join("m_unit", "m_unit.id_unit = renstra_variabel.id_unit", "LEFT")
            ->join("renstra_detail", "renstra_detail.id_detail_renstra = renstra_variabel.id_detail_renstra", "LEFT");
        if(!empty($data['limit'])){
            $builder->limit($data['limit']);
        }
        if(!empty($data['search'])){
            $builder->like("variabel", $data['search'], "both");
        }
        return $builder->get()->getResult();
    }

    function getVariabelKinerja($data){
        $builder = $this->db->table("renstra_variabel")
            ->select("renstra_variabel.*, m_unit.keterangan as unit, renstra_detail.uraian as program")
            ->join("m_unit", "m_unit.id_unit = renstra_variabel.id_unit", "LEFT")
            ->join("renstra_detail", "renstra_detail.id_detail_renstra = renstra_variabel.id_detail_renstra", "LEFT");
        if(!empty($data['id_unit'])){
            $builder->where("renstra_variabel.id_unit", $data['id_unit']);
        }
        if(!empty($data['tahun'])){
            $builder->join("renstra_variabel_target as renstra_variabel_target_tahun", "renstra_variabel_target_tahun.id_variabel = renstra_variabel.id_variabel 
                AND renstra_variabel_target_tahun.tahun = '".$data['tahun']."' AND renstra_variabel_target_tahun.id_semester IS NULL", "LEFT");
            $builder->join("renstra_variabel_target as renstra_variabel_target_tw1", "renstra_variabel_target_tw1.id_variabel = renstra_variabel.id_variabel 
                AND renstra_variabel_target_tw1.tahun = '".$data['tahun']."' AND renstra_variabel_target_tw1.id_semester = '1'", "LEFT");
            $builder->join("renstra_variabel_target as renstra_variabel_target_tw2", "renstra_variabel_target_tw2.id_variabel = renstra_variabel.id_variabel 
                AND renstra_variabel_target_tw2.tahun = '".$data['tahun']."' AND renstra_variabel_target_tw2.id_semester = '2'", "LEFT");
            $builder->join("renstra_variabel_target as renstra_variabel_target_tw3", "renstra_variabel_target_tw3.id_variabel = renstra_variabel.id_variabel 
                AND renstra_variabel_target_tw3.tahun = '".$data['tahun']."' AND renstra_variabel_target_tw3.id_semester = '3'", "LEFT");
            $builder->join("renstra_variabel_target as renstra_variabel_target_tw4", "renstra_variabel_target_tw4.id_variabel = renstra_variabel.id_variabel 
                AND renstra_variabel_target_tw4.tahun = '".$data['tahun']."' AND renstra_variabel_target_tw4.id_semester = '4'", "LEFT");
            $builder->select("renstra_variabel_target_tahun.id_variabel_target as id_variabel_target_tahun, renstra_variabel_target_tahun.target as target_tahun, renstra_variabel_target_tahun.realisasi as realisasi_tahun,
                renstra_variabel_target_tw1.id_variabel_target as id_variabel_target_tw1, renstra_variabel_target_tw1.target as target_tw1, renstra_variabel_target_tw1.realisasi as realisasi_tw1,
                renstra_variabel_target_tw2.id_variabel_target as id_variabel_target_tw2, renstra_variabel_target_tw2.target as target_tw2, renstra_variabel_target_tw2.realisasi as realisasi_tw2,
                renstra_variabel_target_tw3.id_variabel_target as id_variabel_target_tw3, renstra_variabel_target_tw3.target as target_tw3, renstra_variabel_target_tw3.realisasi as realisasi_tw3,
                renstra_variabel_target_tw4.id_variabel_target as id_variabel_target_tw4, renstra_variabel_target_tw4.target as target_tw4, renstra_variabel_target_tw4.realisasi as realisasi_tw4");
        }
        if(!empty($data['limit'])){
            $builder->limit($data['limit']);
        }
        if(!empty($data['search'])){
            $builder->like("variabel", $data['search'], "both");
        }
        return $builder->get()->getResult();
    }

    function getRenstraDetailChildIds($param = array()){
        $builder = $this->db->table("renstra_detail")
            ->select("renstra_detail.id_detail_renstra");
        if(!empty($param['id_parent'])){
            $builder->where('id_parent', $param['id_parent']);
        }else if(!empty($param['id_parent_list'])){
            $builder->whereIn('id_parent', $param['id_parent_list']);
        }else{
            return array();
        }
        if(!empty($param['id_unit'])){
            $builder->where('id_unit', $param['id_unit']);
        }
        if(!empty($param['kategori'])){
            $builder->where('kategori', $param['kategori']);
        }
        $result = $builder->get()->getResultArray();
        return array_column($result, 'id_detail_renstra');
    }

    /**Master**/
    function getJabatan($id_jabatan){
        $builder = $this->db->table('m_jabatan');
        $builder->select("m_jabatan.*");
        $builder->where('m_jabatan.id_jabatan',$id_jabatan);

        return  $builder->get()->getRow();
    }

    function findUnit($data=null){
        $builder = $this->db->table('m_unit');
        $builder->select('m_unit.*, ucase(m_unit.keterangan) as unit, ucase(m_unit.keterangan) as keterangan, p.keterangan as unit_parent, mid(md5(m_unit.id_unit),9,6) as id_unit_hash');
        $builder->join("m_unit as p","m_unit.id_parent = p.id_unit", "left");
        $builder->where('m_unit.is_aktif =1');

        if(!empty($data['kategori_unit']) && $data['kategori_unit']=='pemda')  $builder->where('m_unit.kategori',$data['kategori_unit']);
        elseif (!empty($data['kategori_unit']) && $data['kategori_unit']=='opd') $builder->where("m_unit.kategori IN ('opd','kecamatan','kelurahan')");
        else $builder->where("m_unit.kategori IN ('pemda','opd','kecamatan','kelurahan')");

        if (isset($data['keterangan']) && $data['keterangan']) $builder->where("m_unit.keterangan LIKE '%".$data['keterangan']."%' ");

        if(isset($data['id_unit']) && !empty($data['id_unit'])){
            $where = " (m_unit.id_unit='".$data['id_unit']."' OR mid(md5(m_unit.id_unit),9,6)='".$data['id_unit']."')";
            $builder->where($where);
        }

        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])){
            $where = " (m_unit.id_unit='".$data['id_unit_hash']."' OR mid(md5(m_unit.id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }
        $builder->orderBy('m_unit.id_unit ASC');
        $query   = $builder->get()->getResult();
        return $query;
    }

    function getUnit($data=null){
        $builder = $this->db->table('m_unit');
        $builder->select('m_unit.*, ucase(m_unit.keterangan) as keterangan, p.keterangan as unit_parent, mid(md5(m_unit.id_unit),9,6) as id_unit_hash');
        $builder->join("m_unit as p","m_unit.id_parent = p.id_unit", "left");
        $builder->where('m_unit.is_aktif =1');

        if(!empty($data['kategori_unit']) && $data['kategori_unit']=='pemda')  $builder->where('m_unit.kategori',$data['kategori_unit']);
        elseif (!empty($data['kategori_unit']) && $data['kategori_unit']=='opd') $builder->where("m_unit.kategori IN ('opd','kecamatan','kelurahan')");
        else $builder->where("m_unit.kategori IN ('pemda','opd','kecamatan','kelurahan')");

        if(!empty($data['id_tmp']))  $builder->where('m_unit.id_tmp',$data['id_tmp']);
        if (isset($data['keterangan']) && $data['keterangan']) $builder->where("m_unit.keterangan LIKE '%".$data['keterangan']."%' ");

        if(isset($data['id_unit']) && !empty($data['id_unit'])){
            $where = " (m_unit.id_unit='".$data['id_unit']."' OR mid(md5(m_unit.id_unit),9,6)='".$data['id_unit']."')";
            $builder->where($where);
            $query= $builder->get()->getRow();
        }else{
            $builder->orderBy('m_unit.id_unit ASC');
            if(isset($data['id_tmp']) && !empty($data['id_tmp'])) $query= $builder->get()->getRow();
            else  $query = $builder->get()->getResult();
        }
        return $query;
    }

    function getPjUnit($param){
        $builder = $this->db->table('renstra_detail')
            ->join("m_unit", "m_unit.id_unit = renstra_detail.id_unit")
            ->select('m_unit.*, ucase(m_unit.keterangan) as keterangan, mid(md5(m_unit.id_unit),9,6) as id_unit_hash, 
                renstra_detail.id_detail_renstra, renstra_detail.id_parent as id_detail_renstra_parent')
            ->where("renstra_detail.id_rpjmd", $param['id_rpjmd'])
            ->where("renstra_detail.is_aktif", '1');
        return $builder->get()->getResult();
    }

    function getDaerah($data=null){
        $builder = $this->db->table('m_daerah');
        $builder->select("m_daerah.*, p.daerah as daerah_parent, p.tag as tag_parent");
        $builder->join("m_daerah as p","m_daerah.id_parent = p.id_daerah", "left");
        $builder->where('m_daerah.is_aktif',1);
        //$builder->from("m_daerah");
        if (isset($data['daerah']) && $data['daerah']) $builder->where("m_daerah.daerah LIKE '%".$data['daerah']."%' ");
        if (isset($data['id_daerah']) && $data['id_daerah'] != null) {
            $builder->where('m_daerah.id_daerah',$data['id_daerah']);
            return  $builder->get()->getRow();
        }
        if (isset($data['tag']) && $data['tag'] != null) {
            $builder->where('m_daerah.tag',$data['tag']);
        }

        return  $builder->get()->getResult();
    }

    function getMUnsur($data=null){
        $builder = $this->db->table('m_kode_unsur');
        $builder->select("m_kode_unsur.*, p.unsur as unsur_parent, p.tag as tag_parent, p.kode_unsur as kode_parent");
        $builder->join("m_kode_unsur as p","m_kode_unsur.id_parent = p.kode_unsur", "left");
        $builder->where('m_kode_unsur.is_aktif',1);
        if ($data['kode_unsur'] != null) {
            $builder->where('m_kode_unsur.kode_unsur',$data['kode_unsur']);
            return  $builder->get()->getRow();
        }
        if (isset($data['unsur']) && $data['unsur']) $builder->where("m_kode_unsur.unsur LIKE '%".$data['unsur']."%' ");
        if (isset($data['id_parent']) && $data['id_parent']) $builder->where('m_kode_unsur.id_parent',$data['id_parent']);
        if ($data['tag'] != null) {
            $builder->where('m_kode_unsur.tag',$data['tag']);
        }

        return  $builder->get()->getResult();
    }

    function getMUnsurUnit($data=null){
        $builder = $this->db->table('m_unit_unsur');
        $builder->select("m_kode_unsur.*, p.unsur as unsur_parent, p.tag as tag_parent, p.kode_unsur as kode_parent");
        $builder->join("m_kode_unsur","m_unit_unsur.kode_unsur = left(m_kode_unsur.kode_unsur,length(m_unit_unsur.kode_unsur))", "inner");
        $builder->join("m_kode_unsur as p","m_kode_unsur.id_parent = p.kode_unsur", "left");
        $builder->where('m_kode_unsur.is_aktif',1);
        if ($data['kode_unsur'] != null) {
            $builder->where('m_kode_unsur.kode_unsur',$data['kode_unsur']);
            return  $builder->get()->getRow();
        }
        if (isset($data['unsur']) && $data['unsur']) $builder->where("m_kode_unsur.unsur LIKE '%".$data['unsur']."%' ");
        if (isset($data['tag']) && $data['tag']) $builder->where('m_kode_unsur.tag',$data['tag']);
        if (isset($data['id_parent']) && $data['id_parent']) $builder->where('m_kode_unsur.id_parent',$data['id_parent']);
        if (isset($data['id_unit']) && $data['id_unit']) $builder->where('m_unit_unsur.id_unit',$data['id_unit']);
        if (!in_array($data['tag'] ?? '', ['PR', 'KG', 'SK'], true) && !empty($data['id_renstra'])) {
            $builder->where("m_kode_unsur.kode_unsur NOT IN (select a.kode_unsur 
            FROM renstra_detail a where  a.id_unit='".$data['id_unit']."' 
            AND a.id_renstra='".$data['id_renstra']."' and a.is_aktif=1 AND a.kode_unsur is not null) ");
        }

        return  $builder->get()->getResult();
    }

    function getRenstraPeriode($data=null){
        $builder = $this->db->table('renstra');
        $builder->select("renstra.*");
        if(isset($data['is_aktif']))  $builder->where('renstra.is_aktif',$data['is_aktif']);
        if(isset($data['id_renstra']))  {
            $builder->where('renstra.id_renstra',$data['id_renstra']);
            return $builder->get()->getRow();
        }

        return  $builder->get()->getResult();
    }

    function getSatuan($data=null){
        $builder = $this->db->table('m_satuan');
        $builder->select("m_satuan.*");
        //  $builder->from("m_satuan");
        if(!empty($data['satuan'])) {
            $builder->where('m_satuan.satuan', $data['satuan']);
            return $builder->get()->row();
        }
        if(isset($data['is_aktif']))  $builder->where('m_satuan.is_aktif',$data['is_aktif']);

        return  $builder->get()->getResult();
    }

    function getSemester(){
        $builder = $this->db->table('m_semester');
        $builder->select("m_semester.*");
        // $builder->from("m_semester");
        if(!empty($data['singkat'])) {
            $builder->where('m_semester.singkat', $data['singkat']);
            return $builder->get()->getRow();
        }

        return  $builder->get()->getResult();
    }

    function getPegawai($data){
        $builder = $this->db->table('pegawai');
        $builder->select("pegawai.*, m_unit.keterangan as unit, m_daerah.tag as tag_daerah, m_daerah.daerah, js.jabatan as jab_struktural, jf.jabatan as jab_fungsional");
        $builder->join('m_unit', 'm_unit.id_unit=pegawai.id_unit', 'left');
        $builder->join('m_daerah', 'm_daerah.id_daerah=pegawai.id_daerah', 'left');
        $builder->join('m_jabatan js', 'js.id_jabatan=pegawai.id_jabatan_struktural', 'left');
        $builder->join('m_jabatan jf', 'jf.id_jabatan=pegawai.id_jabatan_struktural', 'left');
        $builder->where('pegawai.is_aktif',1);
        if (isset($data['nama']) && $data['nama']) $builder->where("pegawai.nama LIKE '%".$data['nama']."%' ");
        if(!empty($data['id_daerah'])) $builder->where('pegawai.id_daerah', $data['id_daerah']);
        if(!empty($data['id_unit'])) $builder->where('pegawai.id_unit', $data['id_unit']);
        if(!empty($data['id_pegawai'])) {
            $builder->where('pegawai.id_pegawai', $data['id_pegawai']);
            return $builder->get()->getRow();
        }

        return  $builder->get()->getResult();
    }


    /**UNIT KERJA**/
    function getUnitPegawai($id_pegawai){
        $builder = $this->db->table('pegawai');
        $builder->select("m_unit.*");
        $builder->join('m_unit', 'm_unit.id_unit=pegawai.id_unit', 'inner');
        $builder->where('pegawai.is_aktif',1);
        $builder->where('pegawai.id_pegawai',$id_pegawai);

        return  $builder->get()->getRow();
    }

    function getUnitKerja($id=null, $idParent=null, $like=null)
    {
        $builder = $this->db->table('m_unit u');
        if(!empty($like)){
            $where = "(u.id_unit IN ('".$like."') OR u.id_parent IN ('".$like."'))";
            $builder->select('u.*');
            // $query = $query->from('m_unit u');
            $builder->where($where);
            $query = $builder->get()->getResult();
        }else {
            if (!empty($id)) $builder->getWhere(['id_unit'=>$id]);
            elseif (!empty($idParent))$builder->getWhere(['id_parent'=>$idParent]);
            else $builder->get('m_unit');
            if(!empty($id)) $query = $builder->get()->getRow();
            else $query = $builder->get()->getResult();
        }
        return $query;
    }

    /** LAPORAN */
    function getKategoriRenstra($param = array()){
        $builder = $this->db->table("m_kategori_renstra")
            ->orderBy("urut");
        if(isset($param['is_indikator'])){
            $builder->where("is_indikator", $param['is_indikator']);
        }
        if(isset($param['urut_min'])){
            $builder->where("urut >= " . $param['urut_min']);
        }
        return $builder->get()->getResult();
    }

    function getCapaianRekap($id_unit=null, $periode=null, $id_semester=null){
        $builder = $this->db->table('renstra');
        $builder->select("SUM(IF(renstra_kinerja.target_renstra = renstra_kinerja.realisasi_renstra, 1, 0)) as tercapai,
        SUM(IF(renstra_kinerja.target_renstra < renstra_kinerja.realisasi_renstra, 1, 0)) as melebihi,
        Sum(IF(renstra_kinerja.realisasi_renstra IS NULL OR TRIM(renstra_kinerja.realisasi_renstra)=0, 1, 0)) AS tidak_ada,
        SUM(IF(renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra < 0.50, 1, 0)) as kurang_50,
        SUM(IF(renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra between 0.50 and 0.5499, 1, 0)) as kurang_65,
        SUM(IF(renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra between 0.65 and 0.7499, 1, 0)) as kurang_75,
        SUM(IF(renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra between 0.75 and 0.8999, 1, 0)) as kurang_90,
        SUM(IF(renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra between 0.90 and 0.9999, 1, 0)) as kurang_100,
        SUM(IF(renstra_detail.kategori='IK',1, 0)) as jumlah_indikator,renstra_kinerja.tahun,renstra_kinerja.id_semester,renstra_detail.id_unit");
        // $builder->from('renstra');
        $builder->join('renstra_detail', 'renstra.id_renstra = renstra_detail.id_renstra', 'inner');
        $builder->join('renstra_detail a', 'renstra_detail.id_parent = a.id_detail_renstra', 'inner');
        // $builder->join('renstra_detail_periode', 'renstra_detail_periode.id_detail_renstra = renstra_detail.id_detail_renstra', 'inner');
        $builder->join('vw_renstra_kinerja as renstra_kinerja', 'renstra_detail.id_detail_renstra= renstra_kinerja.id_detail_renstra', 'inner');

        if(!empty($id_unit))   $builder->where('renstra_detail.id_unit', $id_unit);

        if(!empty($periode))  $builder->where('renstra_kinerja.tahun', $periode);

        if(!empty($id_semester))  $builder->where('renstra_kinerja.id_semester', $id_semester);
        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])) {
            // $builder->where('id_unit',$data['id_unit']);
            $where = " (mid(md5(renstra_detail.id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }

        $builder->where('renstra_kinerja.id_parent IS NOT NULL');
        $builder->where('renstra_detail.kategori', 'IK');
        $builder->groupBy("renstra_kinerja.tahun,renstra_kinerja.id_semester,renstra_detail.id_unit");

        return  $builder->get()->getResult();
    }

    function getSasaranLJKIP($id_renstra, $id_unit=null, $periode=null){
        $builder = $this->db->table("renstra_detail")
            ->join("renstra_detail_periode", "renstra_detail_periode.id_detail_renstra = renstra_detail.id_detail_renstra AND renstra_detail_periode.tahun = '$periode' AND renstra_detail_periode.is_aktif='1'")
            ->join("renstra_detail as renstra_detail_indikator_sasaran", "renstra_detail_indikator_sasaran.id_parent = renstra_detail.id_detail_renstra AND renstra_detail_indikator_sasaran.kategori = 'IK' AND renstra_detail_indikator_sasaran.is_aktif = '1'", "left")
            ->join("renstra_detail as renstra_detail_program", "renstra_detail_program.id_parent = renstra_detail.id_detail_renstra AND renstra_detail_program.kategori = 'PR' AND renstra_detail_program.is_aktif = '1'", "left")
            ->join("vw_renstra_kinerja as renstra_kinerja_tahunan", "renstra_kinerja_tahunan.id_detail_renstra = renstra_detail_indikator_sasaran.id_detail_renstra AND 
                renstra_kinerja_tahunan.id_unit = renstra_detail.id_unit AND renstra_kinerja_tahunan.id_semester IS NULL", "left")
            ->select("renstra_detail.urut as no_sasaran, renstra_detail.uraian as uraian_sasaran, 
                    renstra_detail.sasaran_strategis,
                renstra_detail_indikator_sasaran.uraian as uraian_indikator_sasaran, 
                renstra_detail_indikator_sasaran.cara_pengukuran as cara_pengukuran_indikator_sasaran,
                COUNT(renstra_detail_program.id_detail_renstra) as jumlah_program, GROUP_CONCAT(renstra_detail_program.uraian SEPARATOR ',') as uraian_program,
                renstra_kinerja_tahunan.target_renstra, renstra_kinerja_tahunan.realisasi_renstra, 
                renstra_detail_indikator_sasaran.faktor_penghambat, renstra_detail_indikator_sasaran.faktor_pendorong,
                IF(renstra_detail_indikator_sasaran.is_min = '1', 
                    IF(renstra_kinerja_tahunan.realisasi_renstra <= renstra_kinerja_tahunan.target_renstra, 'tercapai', 'tidak tercapai'), 
                    IF(renstra_kinerja_tahunan.realisasi_renstra >= renstra_kinerja_tahunan.target_renstra, 'tercapai', 'tidak tercapai')) as status_capaian,
                IF(renstra_detail_indikator_sasaran.is_min = '1', 
                    (renstra_kinerja_tahunan.realisasi_renstra-renstra_kinerja_tahunan.target_renstra) / ((renstra_kinerja_tahunan.realisasi_renstra+renstra_kinerja_tahunan.target_renstra)/2), 
                    (renstra_kinerja_tahunan.target_renstra-renstra_kinerja_tahunan.realisasi_renstra) / ((renstra_kinerja_tahunan.realisasi_renstra+renstra_kinerja_tahunan.target_renstra)/2)) as persen_capaian")
            ->where("renstra_detail.id_renstra", $id_renstra)
            ->where("renstra_detail.id_unit", $id_unit)
            ->where("renstra_detail.kategori", "SS")
            ->where("renstra_detail.is_aktif", "1")
            ->groupBy("renstra_detail.id_detail_renstra");
        return $builder->get()->getResultArray();
    }

    function getTujuanSasaranIndikatorTahunan($id_renstra, $id_unit=null, $periode = null){
        $builder = $this->db->table("renstra_detail as renstra_detail_tujuan")
            ->join("renstra_detail as renstra_detail_sasaran", "renstra_detail_sasaran.id_parent = renstra_detail_tujuan.id_detail_renstra AND renstra_detail_sasaran.kategori = 'SS' AND renstra_detail_sasaran.is_aktif=1")
            ->join("renstra_detail as renstra_detail_indikator", "((renstra_detail_indikator.id_parent = renstra_detail_sasaran.id_detail_renstra AND renstra_detail_indikator.kategori = 'IK') OR 
                (renstra_detail_indikator.id_parent = renstra_detail_tujuan.id_detail_renstra AND renstra_detail_indikator.kategori = 'IT')) 
                AND renstra_detail_indikator.is_aktif=1")
            ->select("renstra_detail_tujuan.uraian as tujuan, 
                CONCAT(renstra_detail_tujuan.kode_urut, '.',renstra_detail_tujuan.urut) as urut_tujuan,
                IF(renstra_detail_indikator.kategori = 'IT', '', renstra_detail_sasaran.uraian) as sasaran, 
                IF(renstra_detail_indikator.kategori = 'IT', '', CONCAT(renstra_detail_sasaran.kode_urut, '.',renstra_detail_sasaran.urut)) as urut_sasaran, 
                renstra_detail_indikator.uraian as indikator, renstra_detail_indikator.satuan")
            ->where("renstra_detail_tujuan.kategori", "TJ")
            ->where("renstra_detail_tujuan.is_aktif", "1")
//            ->where("(renstra_detail_tujuan.is_rpjmd is null or renstra_detail_tujuan.is_rpjmd != 1)")
            ->where("renstra_detail_tujuan.id_renstra", $id_renstra)
            ->where("renstra_detail_tujuan.id_unit", $id_unit);
        $indexTahun = 1;
        if(empty($periode)) {
            $renstraPeriode = $this->getRenstraPeriode(['id_renstra' => $id_renstra]);
            for ($i = $renstraPeriode->periode_mulai; $i <= $renstraPeriode->periode_selesai; $i++) {
                $builder->join("renstra_kinerja as renstra_kinerja_$indexTahun", "renstra_kinerja_$indexTahun.id_detail_renstra = renstra_detail_indikator.id_detail_renstra 
                AND renstra_kinerja_$indexTahun.id_unit = renstra_detail_indikator.id_unit AND renstra_kinerja_$indexTahun.id_semester IS NULL
                AND renstra_kinerja_$indexTahun.tahun = '$i'", "left");
                $builder->select("renstra_kinerja_$indexTahun.target_renstra as target_renstra_$indexTahun");
                $indexTahun++;
            }
        }
        else{
            $builder->join("renstra_kinerja as renstra_kinerja", "renstra_kinerja.id_detail_renstra = renstra_detail_indikator.id_detail_renstra 
                AND renstra_kinerja.id_unit = renstra_detail_indikator.id_unit AND renstra_kinerja.id_semester IS NULL
                AND renstra_kinerja.tahun = '$periode'", "left");
            $builder->select("renstra_kinerja.target_renstra as target_renstra");
        }
        $builder->orderBy("RPAD( REPLACE ( CONCAT( renstra_detail_tujuan.kode_urut, '.', renstra_detail_tujuan.urut ), '.', '0' ), 20, '0' ) ASC");
        $builder->orderBy("RPAD( REPLACE ( CONCAT( renstra_detail_sasaran.kode_urut, '.', renstra_detail_sasaran.urut ), '.', '0' ), 20, '0' ) ASC");
        $builder->orderBy("RPAD( REPLACE ( CONCAT( renstra_detail_indikator.kode_urut, '.', renstra_detail_indikator.urut ), '.', '0' ), 20, '0' ) ASC");
        return $builder->get()->getResultArray();
    }

    // Same annual realization calculation as vw_renstra_kinerja, without its
    // unused monthly text aggregation. Filter the year before aggregating.
    private function lkjipPerformanceSql(int $year): string
    {
        return "SELECT rk.id_kinerja_renstra, rk.id_detail_renstra, rk.id_unit,
                       rk.id_semester, rk.tahun, rk.target_renstra,
                       CASE
                         WHEN rd.konsolidasi = 'last' AND rk.tahun = YEAR(CURDATE()) THEN
                           (SELECT a.realisasi_bulan FROM renstra_kinerja_bulan a
                            WHERE a.id_kinerja_renstra = rk.id_kinerja_renstra
                              AND a.realisasi_bulan > 0 AND LEFT(a.id_kinerja_renstra,4) = YEAR(CURDATE())
                            ORDER BY a.id_bulan DESC LIMIT 1)
                         WHEN rd.konsolidasi = 'avg' AND rk.tahun = YEAR(CURDATE()) THEN SUM(kb.realisasi_bulan)/MONTH(CURDATE())
                         WHEN rd.konsolidasi = 'avg' AND rk.tahun <> YEAR(CURDATE()) THEN SUM(kb.realisasi_bulan)/12
                         WHEN rd.konsolidasi = 'sum' THEN SUM(kb.realisasi_bulan)
                         ELSE rk.realisasi_renstra
                       END AS realisasi_renstra
                FROM renstra_kinerja rk
                JOIN renstra_detail rd ON rd.id_detail_renstra = rk.id_detail_renstra AND rd.is_aktif = 1
                LEFT JOIN renstra_kinerja_bulan kb ON kb.id_kinerja_renstra = rk.id_kinerja_renstra
                WHERE rk.tahun = $year AND rk.id_semester IS NULL
                GROUP BY rk.id_kinerja_renstra";
    }
    function getRenstraDetailLKJIP($tahun=null, $id_renstra=null, $id_unit=null, $id_parent=null, $indikatorDetailIn = ""){
        $currentPerformance = $this->lkjipPerformanceSql((int)$tahun);
        $builder = $this->db->table("renstra_detail")
            ->join("m_kategori_renstra", "m_kategori_renstra.kategori = renstra_detail.kategori")
            ->join("renstra_detail as renstra_detail_indikator", "renstra_detail_indikator.id_parent = renstra_detail.id_detail_renstra
                AND renstra_detail_indikator.is_aktif=1 
                AND renstra_detail_indikator.kategori IN (SELECT kategori FROM m_kategori_renstra WHERE is_indikator = '1')", "left")
            ->join("($currentPerformance) as renstra_kinerja", "renstra_kinerja.id_detail_renstra = renstra_detail_indikator.id_detail_renstra
                AND renstra_kinerja.id_unit = renstra_detail_indikator.id_unit AND renstra_kinerja.id_semester IS NULL
                AND renstra_kinerja.tahun = $tahun", "left", false)
            ->join("vw_rekap_anggaran", "vw_rekap_anggaran.id_detail_renstra = renstra_detail.id_detail_renstra
                 AND vw_rekap_anggaran.tahun='$tahun'", "left")
            ->select("renstra_detail.id_detail_renstra, renstra_detail.id_parent,
                renstra_detail.kategori,
                renstra_detail.uraian, renstra_detail.kode_urut, renstra_detail.urut,
                renstra_detail_indikator.sasaran_strategis,
                renstra_detail_indikator.uraian as indikator,
                renstra_detail_indikator.urut no_urut_indikator,
                CONCAT(renstra_detail_indikator.kode_urut, '.', renstra_detail_indikator.urut) as urut_indikator,
                renstra_detail_indikator.satuan, 
                renstra_detail_indikator.definisi_operasional, 
                renstra_detail_indikator.cara_pengukuran, 
                renstra_detail_indikator.sumber_data")
            ->select("renstra_kinerja.target_renstra, renstra_kinerja.target_renstra as target_pk,
            renstra_kinerja.realisasi_renstra, renstra_kinerja.realisasi_renstra as realisasi_pk,
            round((
                if(renstra_detail_indikator.is_min,(renstra_kinerja.target_renstra / renstra_kinerja.realisasi_renstra * 100),(renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra * 100))
            ),2) as persen_capaian,
            (
                CASE
                WHEN (
                    if(renstra_detail_indikator.is_min,(renstra_kinerja.target_renstra / renstra_kinerja.realisasi_renstra * 100),(renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra * 100))
                ) >= 91 THEN
                    'Sangat Tingi'
                WHEN (
                    if(renstra_detail_indikator.is_min,(renstra_kinerja.target_renstra / renstra_kinerja.realisasi_renstra * 100),(renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra * 100))
                ) >= 76 THEN
                    'Tingi'
                WHEN (
                    if(renstra_detail_indikator.is_min,(renstra_kinerja.target_renstra / renstra_kinerja.realisasi_renstra * 100),(renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra * 100))
                ) >= 66 THEN
                    'Sedang'
                WHEN (
                    if(renstra_detail_indikator.is_min,(renstra_kinerja.target_renstra / renstra_kinerja.realisasi_renstra * 100),(renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra * 100))
                ) >= 51 THEN
                    'Rendah'
                ELSE
                    'Sangat Rendah'
                END
            ) AS kategori_capaian")
            ->select("vw_rekap_anggaran.pagu_anggaran,vw_rekap_anggaran.realisasi_anggaran,
                round((vw_rekap_anggaran.realisasi_anggaran / vw_rekap_anggaran.pagu_anggaran * 100),2) as persen_anggaran")
            ->where("renstra_detail.kategori IN ($indikatorDetailIn)")
            ->where("renstra_detail.is_aktif", 1)
            ->where("renstra_detail.id_renstra", $id_renstra)
            ->where("renstra_detail.id_unit", $id_unit);
        $builder->where("(renstra_kinerja.tahun = ". $tahun." OR renstra_kinerja.tahun IS NULL)");

        if(!empty($id_parent)){
            $builder->where('renstra_detail.id_parent', $id_parent);
        }

        $indexTahun = 1;
        if(!empty($tahun)) {
            for ($i = $tahun-3; $i < $tahun; $i++) {
                $historyPerformance = $this->lkjipPerformanceSql((int)$i);
                $builder->join("($historyPerformance) as renstra_kinerja_$indexTahun", "renstra_kinerja_$indexTahun.id_detail_renstra = renstra_detail_indikator.id_detail_renstra
                AND renstra_kinerja_$indexTahun.id_unit = renstra_detail_indikator.id_unit AND renstra_kinerja_$indexTahun.id_semester IS NULL
                AND renstra_kinerja_$indexTahun.tahun = '$i'", "left", false);
                $builder->select("renstra_kinerja_$indexTahun.target_renstra as target_renstra_$indexTahun, renstra_kinerja_$indexTahun.realisasi_renstra as realisasi_renstra_$indexTahun");
                $indexTahun++;
            }
        }
        $builder->orderBy("renstra_detail.urut ASC, no_urut_indikator ASC");
        return $builder->get()->getResultArray();
    }

    function getRenstraAnggaranLKJIP($tahun=null,$id_renstra=null, $id_unit=null, $indikatorDetailIn = "'TJ','SS'"){
        $builder = $this->db->table("renstra_detail")
            ->select("renstra_detail.uraian,
                CONCAT( renstra_detail.kode_urut, '.', renstra_detail.urut ) as urut_real_anggaran,
                renstra_detail.satuan, renstra_detail.definisi_operasional, 
                renstra_detail.cara_pengukuran, 
                renstra_detail.sumber_data")
            ->where("renstra_detail.kategori IN ($indikatorDetailIn)")
            ->where("renstra_detail.is_aktif", 1)
            ->where("renstra_detail.id_renstra", $id_renstra)
            ->where("renstra_detail.id_unit", $id_unit);
        $builder->join("vw_rekap_anggaran", "vw_rekap_anggaran.id_detail_renstra = renstra_detail.id_detail_renstra
                 AND vw_rekap_anggaran.tahun='$tahun'", "left");
        $builder->join("m_kategori_renstra", "m_kategori_renstra.kategori = renstra_detail.kategori");
        $builder->select("FORMAT(vw_rekap_anggaran.pagu_anggaran,0) as pagu_anggaran,
            FORMAT(vw_rekap_anggaran.realisasi_anggaran,0) as realisasi_anggaran,
            ROUND((vw_rekap_anggaran.realisasi_anggaran / vw_rekap_anggaran.pagu_anggaran * 100),2) as persen_anggaran");
        $builder->orderBy("m_kategori_renstra.urut, renstra_detail.urut");
//        $builder->orderBy("RPAD( REPLACE ( CONCAT( renstra_detail.kode_urut, '.', renstra_detail.urut ), '.', '0' ), 20, '0' ) ASC");
        return $builder->get()->getResultArray();
    }

    /** rata outcome */
    function getRataOutcome($data=null){
        $where ='';
        if(!empty($data['id_renstra']))  $where .= " AND a.id_renstra='". $data['id_renstra']."' ";
        if(!empty($data['id_unit']))    $where .= " AND renstra_kinerja.id_unit='". $data['id_unit']."' ";
        if(!empty($data['id_tmp']))   $where .= " AND m_unit.id_tmp='". $data['id_tmp']."' ";
        if(!empty($data['tahun']))  $where .= " AND renstra_kinerja.tahun='". $data['tahun']."' ";
        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])) {
            // $builder->where('id_unit',$data['id_unit']);
            $where .= " AND (mid(md5(m_unit.id_unit),9,6)='".$data['id_unit_hash']."') ";
        }
        $sql = "SELECT
                        tmp.tahun,
                        tmp.id_unit,
                        tmp.id_renstra,
                        (SUM(tmp.rata) / 4) AS rata
                    FROM
                        (
                            SELECT DISTINCT
                                renstra_kinerja.tahun,
                                a.id_unit,
                                avg(
                                    (
                                        renstra_kinerja.realisasi_renstra / renstra_kinerja.target_renstra
                                    ) * 100
                                ) AS rata2,
                                avg(
                                    (
                                        (

                                            IF (
                                                renstra_kinerja.realisasi_renstra IS NULL,
                                                0,
                                                renstra_kinerja.realisasi_renstra
                                            )
                                        ) / renstra_kinerja.target_renstra
                                    ) * 100
                                ) AS ratas,
                                round(avg((if(renstra_kinerja.realisasi_renstra IS NULL, 0, if(renstra_detail.is_min=1,renstra_kinerja.target_renstra/renstra_kinerja.realisasi_renstra,renstra_kinerja.realisasi_renstra)/renstra_kinerja.target_renstra))*100),2) as rata,
                                a.id_renstra,
                                a.kategori
                            FROM
                                renstra_detail
                            INNER JOIN vw_renstra_kinerja as renstra_kinerja ON renstra_kinerja.id_detail_renstra = renstra_detail.id_detail_renstra
                            AND renstra_kinerja.id_semester IS NULL
                            INNER JOIN renstra_detail a ON a.id_detail_renstra = renstra_detail.id_parent
                            inner JOIN m_unit ON a.id_unit = m_unit.id_unit
                            WHERE
                                a.kategori NOT IN ('SK')
                            AND renstra_kinerja.id_semester IS NULL AND a.is_aktif='1' AND renstra_detail.is_aktif=1
                            $where
                            GROUP BY
                                renstra_kinerja.tahun,
                                a.id_unit,
                                a.id_renstra,
                                a.kategori
                        ) AS tmp
                    GROUP BY
                        tmp.tahun,
                        tmp.id_unit,
                        tmp.id_renstra ";

        $dt = $this->db->query($sql)->getResult();
        return $dt;
    }

    function getRataKinerja($data=null){
        $builder = $this->db->table('renstra_detail');
        $builder->select("renstra_kinerja.tahun,renstra_kinerja.id_unit,m_unit.id_tmp, m_unit.keterangan as unit,
                count(renstra_kinerja.id_unit) as jml, sum((renstra_kinerja.realisasi_renstra/renstra_kinerja.target_renstra)*100) AS rata2,
                if(renstra_detail.is_min=1,avg((renstra_kinerja.target_renstra/renstra_kinerja.realisasi_renstra)*100),
               avg((if(renstra_kinerja.realisasi_renstra IS NULL, 0, renstra_kinerja.realisasi_renstra)/renstra_kinerja.target_renstra)*100)) as ratas ,
              round(avg((if(renstra_kinerja.realisasi_renstra IS NULL, 0, if(renstra_detail.is_min=1,(renstra_kinerja.target_renstra/renstra_kinerja.realisasi_renstra),(renstra_kinerja.realisasi_renstra)/renstra_kinerja.target_renstra)))*100),2) as rata,
                a.id_renstra");
        $builder->join('vw_renstra_kinerja as renstra_kinerja', 'renstra_kinerja.id_detail_renstra = renstra_detail.id_detail_renstra', 'inner');
        $builder->join('renstra_detail a', 'a.id_detail_renstra = renstra_detail.id_parent', 'inner');
        $builder->join('m_unit', 'renstra_kinerja.id_unit = m_unit.id_unit', 'inner');
        $builder->where("renstra_kinerja.id_semester IS NULL AND a.is_aktif='1' AND renstra_detail.is_aktif=1");
        if(isset($data['kategori']) &&!empty($data['kategori'])){
            $builder->where('a.kategori', $data['kategori']);
        }else $builder->where(" a.kategori IN ('TJ','SS') ");


        if(!empty($data['id_renstra']))   $builder->where('a.id_renstra', $data['id_renstra']);
        if(!empty($data['id_unit']))   $builder->where('renstra_kinerja.id_unit', $data['id_unit']);
        if(!empty($data['id_tmp']))   $builder->where('m_unit.id_tmp', $data['id_tmp']);
        if(!empty($data['tahun']))   $builder->where('renstra_kinerja.tahun', $data['tahun']);
        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])) {
            // $builder->where('id_unit',$data['id_unit']);
            $where = " (mid(md5(m_unit.id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }
        $builder->groupBy("renstra_kinerja.tahun,renstra_kinerja.id_unit,a.id_renstra");
        //return $builder->getCompiledSelect();
        // exit;
        return  $builder->get()->getResult();
    }

    function getRataSimbangda($data=null){
        $builder = $this->db->table('_simbangda_zoning');
        $builder->select("_simbangda_zoning.tahun,
                                Avg(_simbangda_zoning.persen_keuangan) AS rata_kas,
                                Avg(_simbangda_zoning.realisasi_fisik) AS rata_fisik,
                                _simbangda_zoning.kd_sub_unit,
                                m_unit.id_unit,
                                m_unit.id_tmp,
                                m_unit.keterangan as unit");
        $builder->join('m_unit', '_simbangda_zoning.kd_sub_unit = m_unit.id_tmp', 'inner');
        if(!empty($data['id_unit']))   $builder->where('m_unit.id_unit', $data['id_unit']);
        if(!empty($data['id_tmp']))   $builder->where('m_unit.id_tmp', $data['id_tmp']);
        if(!empty($data['tahun']))   $builder->where('_simbangda_zoning.tahun', $data['tahun']);
        if(isset($data['id_unit_hash']) && !empty($data['id_unit_hash'])) {
            // $builder->where('id_unit',$data['id_unit']);
            $where = " (mid(md5(m_unit.id_unit),9,6)='".$data['id_unit_hash']."')";
            $builder->where($where);
        }
        $builder->groupBy("_simbangda_zoning.tahun,m_unit.id_unit,_simbangda_zoning.kd_sub_unit");

        return  $builder->get()->getResult();
    }

}
