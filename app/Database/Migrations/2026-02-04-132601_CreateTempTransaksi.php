<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTempTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_temp' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_parkir' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'no_plat' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'foto' => [
                'type' => 'TEXT', // Untuk menyimpan base64 atau path foto
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_temp', true);
        $this->forge->addForeignKey('id_parkir', 'tb_transaksi', 'id_parkir', 'CASCADE', 'SET NULL');
        $this->forge->createTable('tb_tempTransaksi');
    }

    public function down()
    {
        $this->forge->dropTable('tb_tempTransaksi');
    }
}
