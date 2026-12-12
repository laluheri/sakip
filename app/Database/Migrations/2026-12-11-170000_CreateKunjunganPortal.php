<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKunjunganPortal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tanggal' => ['type' => 'DATE'],
            'penanda' => ['type' => 'CHAR', 'constraint' => 64],
        ]);
        $this->forge->addKey(['tanggal', 'penanda'], true);
        if (!$this->forge->createTable('kunjungan_portal', true, ['ENGINE' => 'InnoDB'])) {
            throw new \RuntimeException('Tabel kunjungan portal gagal dibuat.');
        }
    }

    public function down()
    {
        $this->forge->dropTable('kunjungan_portal', true);
    }
}
