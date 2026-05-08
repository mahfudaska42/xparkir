<?php

namespace App\Models;

use CodeIgniter\Model;

class TempTransaksiModel extends Model
{
    protected $table = 'tb_tempTransaksi';
    protected $primaryKey = 'id_temp';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_parkir',
        'no_plat',
        'foto',
        'created_at'
    ];

    protected $useTimestamps = false; // Kita set manual atau gunakan DB default
}
