<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeIdKendaraanNullableInTransaksi extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('tb_transaksi', [
            'id_kendaraan' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('tb_transaksi', [
            'id_kendaraan' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
        ]);
    }
}
