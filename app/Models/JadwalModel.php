<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_kategori';
    protected $allowedFields = ['kategori', 'tema'];
    protected $useTimestamps = false; // ubah ke true jika ada created_at & updated_at

}
