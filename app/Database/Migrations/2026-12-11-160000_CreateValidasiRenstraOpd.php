<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateValidasiRenstraOpd extends Migration
{
    private const DETAIL_FIELDS = ['id_detail_renstra', 'id_renstra', 'id_unit', 'id_daerah', 'id_parent', 'id_ik', 'id_rpjmd',
        'is_rpjmd', 'kategori', 'kode_unsur', 'kode_urut', 'kode_rpjmd', 'urut', 'uraian', 'definisi_operasional',
        'sasaran_strategis', 'formula', 'satuan', 'penanggung_jawab', 'unit_penanggung_jawab', 'cara_pengukuran',
        'kriteria', 'sumber_data', 'is_iku', 'is_pk', 'is_aktif', 'is_min', 'is_all', 'konsolidasi'];
    private const RELATIONS = ['renstra_detail_periode', 'renstra_penanggungjawab', 'renstra_penanggungjawab_unit', 'renstra_indikator_variabel'];

    public function up()
    {
        $roles = $this->db->table('coms_role');
        $role = $roles->where('id_role', 5)->get()->getRow();
        if (($role && $role->role !== 'Pimpinan OPD') || (!$role && !$roles->insert(['id_role' => 5, 'role' => 'Pimpinan OPD']))) {
            throw new \RuntimeException('Peran Pimpinan OPD gagal disiapkan.');
        }

        $this->forge->addField([
            'id_renstra' => ['type' => 'VARCHAR', 'constraint' => 50],
            'id_unit' => ['type' => 'VARCHAR', 'constraint' => 20],
            'status' => ['type' => 'VARCHAR', 'constraint' => 16],
            'revisi' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'pengaju' => ['type' => 'INT', 'null' => true],
            'diajukan' => ['type' => 'DATETIME', 'null' => true],
            'pimpinan' => ['type' => 'INT', 'null' => true],
            'diputuskan' => ['type' => 'DATETIME', 'null' => true],
            'catatan' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey(['id_renstra', 'id_unit'], true);
        if (!$this->forge->createTable('validasi_renstra_opd', true, [
            'ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'latin1', 'COLLATE' => 'latin1_swedish_ci',
        ])) {
            throw new \RuntimeException('Tabel validasi Renstra gagal dibuat.');
        }

        // Also enforce the lock for legacy planning routes and indirect changes from RPJMD.
        foreach (['INSERT', 'UPDATE', 'DELETE'] as $event) {
            $this->createTrigger('renstra_detail', $event, static function ($alias) {
                return "v.id_renstra = $alias.id_renstra AND v.id_unit = $alias.id_unit";
            }, self::DETAIL_FIELDS);
            foreach (self::RELATIONS as $table) {
                $this->createTrigger($table, $event, [$this, 'detailMatch']);
            }
            foreach (['renstra_kinerja' => ['target_renstra', 'target_rpjmd'], 'renstra_anggaran' => ['target_renstra', 'sumber_dana']] as $table => $fields) {
                $this->createTrigger($table, $event, function ($alias) use ($fields) {
                    $present = implode(' OR ', array_map(static function ($field) use ($alias) {
                        return "$alias.$field IS NOT NULL";
                    }, $fields));
                    return "$alias.id_semester IS NULL AND $alias.bulan IS NULL AND ($present) AND " . $this->detailMatch($alias);
                }, array_merge($fields, ['id_detail_renstra', 'tahun', 'id_semester', 'bulan', 'is_aktif']));
            }
        }
    }

    public function down()
    {
        foreach (array_merge(['renstra_detail', 'renstra_kinerja', 'renstra_anggaran'], self::RELATIONS) as $table) {
            foreach (['INSERT', 'UPDATE', 'DELETE'] as $event) {
                $this->db->query('DROP TRIGGER IF EXISTS ' . $this->triggerName($table, $event));
            }
        }
        $this->forge->dropTable('validasi_renstra_opd', true);
        if (!$this->db->table('coms_user')->where('id_role', 5)->countAllResults()) {
            $this->db->table('coms_role')->where('id_role', 5)->where('role', 'Pimpinan OPD')->delete();
        }
    }

    private function detailMatch(string $alias): string
    {
        return "EXISTS (SELECT 1 FROM renstra_detail d WHERE d.id_detail_renstra = $alias.id_detail_renstra
            AND d.id_renstra = v.id_renstra AND d.id_unit = v.id_unit)";
    }

    private function triggerName(string $table, string $event): string
    {
        return 'lock_opd_' . $table . '_' . strtolower($event);
    }

    private function createTrigger(string $table, string $event, callable $match, array $fields = []): void
    {
        $sources = $event === 'UPDATE' ? ['OLD', 'NEW'] : [$event === 'INSERT' ? 'NEW' : 'OLD'];
        $conditions = implode(' OR ', array_map(static function ($alias) use ($match) {
            return '(' . $match($alias) . ')';
        }, $sources));
        $changed = $event === 'UPDATE' && $fields ? '(' . implode(' OR ', array_map(static function ($field) {
            return "NOT (OLD.$field <=> NEW.$field)";
        }, $fields)) . ') AND ' : '';

        $name = $this->triggerName($table, $event);
        if (!$this->db->query("CREATE TRIGGER IF NOT EXISTS $name BEFORE $event ON $table FOR EACH ROW
            BEGIN
                IF ${changed}EXISTS (SELECT 1 FROM validasi_renstra_opd v
                    WHERE ($conditions) AND v.status IN ('diajukan', 'disetujui') FOR UPDATE) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Renstra OPD terkunci oleh validasi';
                END IF;
            END")) {
            throw new \RuntimeException('Pelindung perubahan Renstra gagal dipasang: ' . $name);
        }
    }
}
