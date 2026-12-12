<?php

namespace App\Database\Migrations;

use App\Filters\AksesKepalaDaerah;
use CodeIgniter\Database\Migration;

class CreateRoleKepalaDaerah extends Migration
{
    public function up()
    {
        $roles = $this->db->table('coms_role');
        $existing = $roles->where('id_role', AksesKepalaDaerah::ROLE)->get()->getRow();
        if ($existing && $existing->role !== 'Kepala Daerah') {
            throw new \RuntimeException('ID peran Kepala Daerah sudah digunakan.');
        }
        if (!$existing && !$roles->insert(['id_role' => AksesKepalaDaerah::ROLE, 'role' => 'Kepala Daerah'])) {
            throw new \RuntimeException('Peran Kepala Daerah gagal dibuat.');
        }
    }

    public function down()
    {
        if ($this->db->table('coms_user')->where('id_role', AksesKepalaDaerah::ROLE)->countAllResults()) {
            throw new \RuntimeException('Peran Kepala Daerah masih digunakan oleh akun.');
        }
        $this->db->table('coms_role')->where('id_role', AksesKepalaDaerah::ROLE)->where('role', 'Kepala Daerah')->delete();
    }
}
