<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nama_lengkap', 'username', 'password', 'role', 'status_aktif'];

    protected $useTimestamps = false; // Initial migration doesn't have created_at/updated_at for tb_user
}
