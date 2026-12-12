<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvaluasiInspektorat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_detail_renstra' => ['type' => 'VARCHAR', 'constraint' => 64],
            'status' => ['type' => 'VARCHAR', 'constraint' => 24],
            'catatan' => ['type' => 'TEXT'],
            'id_user' => ['type' => 'VARCHAR', 'constraint' => 64],
            'evaluasi_terakhir' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id_detail_renstra', true);
        $this->forge->createTable('evaluasi_inspektorat', true);

        $categories = $this->db->table('m_kategori_dokumen');
        if (!$categories->where('kategori_dokumen', 'LHE AKIP')->countAllResults()) {
            $categories->insert(['kategori_dokumen' => 'LHE AKIP', 'is_aktif' => 1, 'urut' => 98]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('evaluasi_inspektorat', true);
    }
}
