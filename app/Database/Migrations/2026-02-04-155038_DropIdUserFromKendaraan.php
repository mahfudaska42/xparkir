<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropIdUserFromKendaraan extends Migration
{
    public function up()
    {
        // 1. Drop Foreign Key
        $this->forge->dropForeignKey('tb_kendaraan', 'tb_kendaraan_id_user_foreign');

        // 2. Drop Column
        $this->forge->dropColumn('tb_kendaraan', 'id_user');
    }

    public function down()
    {
        $this->forge->addColumn('tb_kendaraan', [
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
        $this->forge->addForeignKey('id_user', 'tb_user', 'id_user', 'CASCADE', 'SET NULL');
    }
}
