<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $table = 'testimoni';
    protected $primaryKey = 'id_testimoni';
    protected $allowedFields = ['nama', 'jabatan', 'isi'];
        protected $useTimestamps = false; // ubah ke true jika ada created_at & updated_at

}

