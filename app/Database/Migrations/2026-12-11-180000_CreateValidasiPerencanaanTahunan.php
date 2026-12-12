<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class CreateValidasiPerencanaanTahunan extends Migration
{
    private const FIELDS = [
        'renstra_kinerja' => ['id_detail_renstra', 'tahun', 'id_semester', 'bulan', 'target_renstra', 'is_aktif',
            'rumus_hitung_pembilang', 'rumus_hitung_penyebut', 'nilai_pembilang', 'nilai_penyebut'],
        'renstra_anggaran' => ['id_detail_renstra', 'tahun', 'id_semester', 'bulan', 'target_renstra', 'sumber_dana', 'is_aktif'],
        'renstra_anggaran_bulan' => ['id_detail_renstra', 'id_anggaran_renstra', 'id_bulan', 'id_semester', 'target_bulan'],
    ];
    private const LEGACY_TABLES = ['renstra_detail', 'renstra_kinerja', 'renstra_anggaran', 'renstra_detail_periode',
        'renstra_penanggungjawab', 'renstra_penanggungjawab_unit', 'renstra_indikator_variabel'];

    public function up()
    {
        $this->forge->addField([
            'id_renstra' => ['type' => 'VARCHAR', 'constraint' => 50],
            'id_unit' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun' => ['type' => 'SMALLINT', 'unsigned' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 16],
            'revisi' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'pengaju' => ['type' => 'INT', 'null' => true],
            'diajukan' => ['type' => 'DATETIME', 'null' => true],
            'pimpinan' => ['type' => 'INT', 'null' => true],
            'diputuskan' => ['type' => 'DATETIME', 'null' => true],
            'catatan' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey(['id_renstra', 'id_unit', 'tahun'], true);
        if (!$this->forge->createTable('validasi_perencanaan_tahunan', true, [
            'ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'latin1', 'COLLATE' => 'latin1_swedish_ci',
        ])) {
            throw new RuntimeException('Tabel validasi perencanaan tahunan gagal dibuat.');
        }
        foreach (['INSERT', 'UPDATE', 'DELETE'] as $event) {
            foreach (self::FIELDS as $table => $fields) {
                $this->guard($table, $event, $fields);
            }
        }
        $this->guardDetails();
        $this->dropTriggers('lock_opd_', self::LEGACY_TABLES);
    }

    public function down()
    {
        require_once __DIR__ . '/2026-12-11-160000_CreateValidasiRenstraOpd.php';
        (new CreateValidasiRenstraOpd($this->forge))->up();
        $this->dropTriggers('lock_tahunan_', array_merge(array_keys(self::FIELDS), ['renstra_detail']));
        $this->forge->dropTable('validasi_perencanaan_tahunan', true);
    }

    private function dropTriggers(string $prefix, array $tables): void
    {
        foreach ($tables as $table) {
            foreach (['insert', 'update', 'delete'] as $event) {
                if (!$this->db->query("DROP TRIGGER IF EXISTS {$prefix}{$table}_{$event}")) {
                    throw new RuntimeException('Pelindung perencanaan tidak dapat diperbarui.');
                }
            }
        }
    }

    private function guard(string $table, string $event, array $fields): void
    {
        $names = $event === 'UPDATE' ? ['OLD', 'NEW'] : [$event === 'INSERT' ? 'NEW' : 'OLD'];
        $lookups = array_map(static function ($alias) use ($table) {
            $monthly = $table === 'renstra_anggaran_bulan';
            $year = $monthly ? "(SELECT a.tahun FROM renstra_anggaran a WHERE a.id_anggaran_renstra = $alias.id_anggaran_renstra)" : "$alias.tahun";
            $target = $monthly ? 'target_bulan' : 'target_renstra';
            return "EXISTS (SELECT 1 FROM validasi_perencanaan_tahunan v
                WHERE v.tahun = $year AND $alias.$target IS NOT NULL AND v.status IN ('diajukan', 'disetujui')
                AND EXISTS (SELECT 1 FROM renstra_detail d WHERE d.id_detail_renstra = $alias.id_detail_renstra
                    AND d.id_renstra = v.id_renstra AND d.id_unit = v.id_unit) FOR UPDATE)";
        }, $names);
        $changed = $event === 'UPDATE' ? '(' . implode(' OR ', array_map(static function ($field) {
            return "NOT (OLD.$field <=> NEW.$field)";
        }, $fields)) . ') AND ' : '';
        $this->createTrigger($table, $event, $changed . '(' . implode(' OR ', $lookups) . ')');
    }

    private function guardDetails(): void
    {
        $reference = "EXISTS (SELECT 1 FROM validasi_perencanaan_tahunan v
            WHERE v.id_renstra = OLD.id_renstra AND v.id_unit = OLD.id_unit AND v.status IN ('diajukan', 'disetujui')
            AND (EXISTS (SELECT 1 FROM renstra_kinerja k WHERE k.id_detail_renstra = OLD.id_detail_renstra
                AND k.tahun = v.tahun AND k.target_renstra IS NOT NULL)
            OR EXISTS (SELECT 1 FROM renstra_anggaran a WHERE a.id_detail_renstra = OLD.id_detail_renstra
                AND a.tahun = v.tahun AND (a.target_renstra IS NOT NULL OR EXISTS (
                    SELECT 1 FROM renstra_anggaran_bulan b WHERE b.id_anggaran_renstra = a.id_anggaran_renstra
                    AND b.target_bulan IS NOT NULL)))) FOR UPDATE)";
        $this->createTrigger('renstra_detail', 'DELETE', $reference);
        $this->createTrigger('renstra_detail', 'UPDATE', '(NOT (OLD.id_detail_renstra <=> NEW.id_detail_renstra)
            OR NOT (OLD.id_renstra <=> NEW.id_renstra) OR NOT (OLD.id_unit <=> NEW.id_unit)
            OR (OLD.is_aktif = 1 AND NEW.is_aktif <> 1)) AND ' . $reference);
    }

    private function createTrigger(string $table, string $event, string $condition): void
    {
        $name = 'lock_tahunan_' . $table . '_' . strtolower($event);
        if (!$this->db->query("DROP TRIGGER IF EXISTS $name")
            || !$this->db->query("CREATE TRIGGER $name BEFORE $event ON $table FOR EACH ROW
            BEGIN
                IF $condition THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Rencana Tahunan dan Pagu Anggaran terkunci oleh validasi';
                END IF;
            END")) {
            throw new RuntimeException('Pelindung perencanaan gagal dipasang: ' . $name);
        }
    }
}
