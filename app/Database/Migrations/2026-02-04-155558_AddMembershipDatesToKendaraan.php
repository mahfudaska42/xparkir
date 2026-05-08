<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMembershipDatesToKendaraan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_kendaraan', [
            'tgl_mulai' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tgl_akhir' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_kendaraan', ['tgl_mulai', 'tgl_akhir']);
    }
}
