<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLkeAkip extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_unit' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun' => ['type' => 'SMALLINT', 'unsigned' => true],
            'lembar' => ['type' => 'LONGTEXT'],
            'versi' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'id_user' => ['type' => 'VARCHAR', 'constraint' => 64],
            'diperbarui' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey(['id_unit', 'tahun'], true);
        if (!$this->forge->createTable('lke_akip', true, [
            'ENGINE' => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ])) {
            throw new \RuntimeException('Tabel lke_akip gagal dibuat.');
        }
    }

    public function down()
    {
        $this->forge->dropTable('lke_akip', true);
    }
}
