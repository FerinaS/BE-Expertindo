<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffAhliModel extends Model
{
    protected $table = 'staff_ahli';
    protected $primaryKey = 'id_staff';
    protected $allowedFields = ['nama', 'jabatan'];
        protected $useTimestamps = false; // ubah ke true jika ada created_at & updated_at

}
