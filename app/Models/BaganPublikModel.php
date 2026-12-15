<?php
namespace App\Models;

use CodeIgniter\Model;

class BaganPublikModel extends Model
{
    public function nodes(string $chart, string $period, object $unit): array
    {
        if ($chart === 'pohon') {
            $rows = $this->db->table('renstra_draft')
                ->select('id_draft_renstra AS id, id_parent AS parent, uraian, indikator')
                ->where(['id_renstra' => $period, 'id_unit' => $unit->id_unit])
                ->orderBy('urut')->orderBy('id_draft_renstra')->get()->getResult();
        } else {
            $pemda = $unit->kategori === 'pemda';
            $query = $this->db->table('renstra_detail d')
                ->select('d.id_detail_renstra AS id, d.id_parent AS parent, d.id_rpjmd, d.kategori,
                    d.uraian, k.uraian AS jenis, k.is_indikator, u.keterangan AS unit')
                ->join('m_kategori_renstra k', 'k.kategori = d.kategori')
                ->join('m_unit u', 'u.id_unit = d.id_unit')
                ->where(['d.is_aktif' => 1, 'u.is_aktif' => 1, 'd.id_renstra' => $period])
                ->groupStart()->where('u.id_unit', $unit->id_unit);
            if ($pemda) {
                $query->orWhere('u.id_parent', $unit->id_unit);
            } else {
                $query->orGroupStart()->where('u.id_unit', $unit->id_parent)
                    ->whereIn('d.kategori', ['VS', 'MS'])->groupEnd();
            }
            $rows = $query->groupEnd()->orderBy('k.urut')->orderBy('d.urut')
                ->orderBy('d.id_detail_renstra')->get()->getResult();
            foreach ($rows as $row) {
                if ($pemda && $row->kategori === 'TJ' && !empty($row->id_rpjmd)) {
                    $row->parent = $row->id_rpjmd;
                }
            }
        }

        // Only expose display text and relative positions, never full records.
        $positions = [];
        $nodes = [];
        foreach ($rows as $row) {
            if (!empty($row->is_indikator)) continue;
            $positions[$row->id] = count($nodes);
            $nodes[] = [
                'label' => $this->plain($row->jenis ?? 'Simpul'),
                'title' => $this->plain($row->uraian),
                'unit' => $this->plain($row->unit ?? ''),
                'indicators' => empty($row->indikator) ? [] : [$this->plain($row->indikator)],
                'parent' => null,
            ];
        }
        foreach ($rows as $row) {
            $parent = $positions[$row->parent] ?? null;
            if (!empty($row->is_indikator)) {
                if ($parent !== null) $nodes[$parent]['indicators'][] = $this->plain($row->uraian);
            } else {
                $nodes[$positions[$row->id]]['parent'] = $parent;
            }
        }
        return $nodes;
    }

    private function plain($value): string
    {
        return trim(html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}
