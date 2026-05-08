<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialUserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_lengkap' => 'Administrator',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'status_aktif' => 1,
            ],
            [
                'nama_lengkap' => 'Petugas Parkir',
                'username' => 'petugas',
                'password' => password_hash('petugas123', PASSWORD_DEFAULT),
                'role' => 'petugas',
                'status_aktif' => 1,
            ],
            [
                'nama_lengkap' => 'Owner Bisnis',
                'username' => 'owner',
                'password' => password_hash('owner123', PASSWORD_DEFAULT),
                'role' => 'owner',
                'status_aktif' => 1,
            ],
        ];

        $this->db->table('tb_user')->insertBatch($data);
    }
}
