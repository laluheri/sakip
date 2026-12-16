<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilaiLhe extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS nilai_lhe (
            id_unit VARCHAR(50) NOT NULL,
            tahun SMALLINT UNSIGNED NOT NULL,
            nilai DECIMAL(5,2) NOT NULL CHECK (nilai BETWEEN 0 AND 100),
            id_user VARCHAR(50) NOT NULL,
            versi INT UNSIGNED NOT NULL DEFAULT 1,
            diperbarui DATETIME NOT NULL,
            PRIMARY KEY (tahun, id_unit)
        ) ENGINE=InnoDB");
    }

    public function down()
    {
        $this->forge->dropTable('nilai_lhe', true);
    }
}
