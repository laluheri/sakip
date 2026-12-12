<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class IndexAksesPeriode extends Migration
{
    private const INDEXES = [
        'renstra_detail' => ['idx_detail_periode_aktif_kategori', 'id_renstra, is_aktif, kategori'],
        'renstra_kinerja' => ['idx_kinerja_detail_tahun_semester', 'id_detail_renstra, tahun, id_semester, bulan'],
        'renstra_anggaran' => ['idx_anggaran_detail_tahun_semester', 'id_detail_renstra, tahun, id_semester, bulan'],
    ];

    public function up()
    {
        foreach (self::INDEXES as $table => [$name, $columns]) {
            $this->db->query("CREATE INDEX IF NOT EXISTS {$name} ON {$table} ({$columns})");
        }
    }

    public function down()
    {
        foreach (self::INDEXES as $table => [$name]) {
            $this->db->query("DROP INDEX IF EXISTS {$name} ON {$table}");
        }
    }
}
