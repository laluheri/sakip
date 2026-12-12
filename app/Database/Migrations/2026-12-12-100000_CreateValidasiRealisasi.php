<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateValidasiRealisasi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_renstra' => ['type' => 'VARCHAR', 'constraint' => 50],
            'id_unit' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun' => ['type' => 'SMALLINT', 'unsigned' => true],
            'bulan' => ['type' => 'TINYINT', 'unsigned' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 16],
            'revisi' => ['type' => 'INT', 'unsigned' => true],
            'versi_data' => ['type' => 'CHAR', 'constraint' => 64],
            'pengaju' => ['type' => 'INT'],
            'diajukan' => ['type' => 'DATETIME'],
            'pimpinan' => ['type' => 'INT', 'null' => true],
            'diputuskan' => ['type' => 'DATETIME', 'null' => true],
            'catatan' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey(['id_renstra', 'id_unit', 'tahun', 'bulan'], true);
        if (!$this->forge->createTable('validasi_realisasi_opd', true, ['ENGINE' => 'InnoDB'])) {
            throw new \RuntimeException('Tabel validasi realisasi gagal dibuat.');
        }
    }

    public function down()
    {
        $this->forge->dropTable('validasi_realisasi_opd', true);
    }
}
