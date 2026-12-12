<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriDokumenModel extends Model
{
    protected $table = 'm_kategori_dokumen';
    protected $primaryKey = 'id_kategori_dokumen';
    protected $allowedFields = ['id_kategori_dokumen', 'kategori_dokumen', 'urut', 'is_aktif'];
}
