<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id_artikel';
    protected $allowedFields = ['judul', 'tgl_rilis', 'isi'];
    protected $useTimestamps = false; // ubah ke true jika ada created_at & updated_at
}
