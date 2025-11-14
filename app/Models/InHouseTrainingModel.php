<?php

namespace App\Models;

use CodeIgniter\Model;

class InHouseTrainingModel extends Model
{
    protected $table = 'in_house_training';
    protected $primaryKey = 'id_training';
    protected $allowedFields = ['judul', 'isi', 'tgl_rilis'];
    protected $useTimestamps = false; // ubah ke true jika tabel punya kolom created_at & updated_at
}
