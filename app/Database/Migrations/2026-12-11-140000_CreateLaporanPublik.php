<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLaporanPublik extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_unit' => ['type' => 'VARCHAR', 'constraint' => 20],
            'jenis' => ['type' => 'VARCHAR', 'constraint' => 5],
            'tahun' => ['type' => 'SMALLINT', 'unsigned' => true],
            'berkas' => ['type' => 'CHAR', 'constraint' => 36],
            'id_user' => ['type' => 'VARCHAR', 'constraint' => 64],
            'diunggah' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_unit', 'jenis', 'tahun']);
        if (!$this->forge->createTable('laporan_publik', true, ['ENGINE' => 'InnoDB'])) {
            throw new \RuntimeException('Tabel laporan_publik gagal dibuat.');
        }
    }

    public function down()
    {
        $this->forge->dropTable('laporan_publik', true);
    }
}
