<?php

namespace App\Models;

use CodeIgniter\Model;

class KendaraanModel extends Model
{
    protected $table = 'tb_kendaraan';
    protected $primaryKey = 'id_kendaraan';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik', 'tgl_mulai', 'tgl_akhir'];

    protected $useTimestamps = false;
}
