<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialParkingDB extends Migration
{
    public function up()
    {
        // 1. tb_user
        $this->forge->addField([
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nama_lengkap' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['admin', 'petugas', 'owner'],
            ],
            'status_aktif' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
        ]);
        $this->forge->addKey('id_user', true);
        $this->forge->createTable('tb_user');

        // 2. tb_area_parkir
        $this->forge->addField([
            'id_area' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nama_area' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'kapasitas' => [
                'type' => 'INT',
                'constraint' => 5,
            ],
            'terisi' => [
                'type' => 'INT',
                'constraint' => 5,
                'default' => 0,
            ],
        ]);
        $this->forge->addKey('id_area', true);
        $this->forge->createTable('tb_area_parkir');

        // 3. tb_tarif
        $this->forge->addField([
            'id_tarif' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'jenis_kendaraan' => [
                'type' => 'ENUM',
                'constraint' => ['motor', 'mobil', 'lainnya'],
            ],
            'tarif_per_jam' => [
                'type' => 'DECIMAL',
                'constraint' => '10,0',
            ],
        ]);
        $this->forge->addKey('id_tarif', true);
        $this->forge->createTable('tb_tarif');

        // 4. tb_kendaraan
        $this->forge->addField([
            'id_kendaraan' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'plat_nomor' => [
                'type' => 'VARCHAR',
                'constraint' => '15',
            ],
            'jenis_kendaraan' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'warna' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'pemilik' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_kendaraan', true);
        $this->forge->addForeignKey('id_user', 'tb_user', 'id_user', 'CASCADE', 'SET NULL');
        $this->forge->createTable('tb_kendaraan');

        // 5. tb_transaksi
        $this->forge->addField([
            'id_parkir' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_kendaraan' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'waktu_masuk' => [
                'type' => 'DATETIME',
            ],
            'waktu_keluar' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'id_tarif' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'durasi_jam' => [
                'type' => 'INT',
                'constraint' => 5,
                'default' => 0,
            ],
            'biaya_total' => [
                'type' => 'DECIMAL',
                'constraint' => '10,0',
                'default' => 0,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['masuk', 'keluar'],
                'default' => 'masuk',
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'id_area' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_parkir', true);
        $this->forge->addForeignKey('id_kendaraan', 'tb_kendaraan', 'id_kendaraan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_tarif', 'tb_tarif', 'id_tarif', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'tb_user', 'id_user', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('id_area', 'tb_area_parkir', 'id_area', 'CASCADE', 'SET NULL');
        $this->forge->createTable('tb_transaksi');

        // 6. tb_log_aktivitas
        $this->forge->addField([
            'id_log' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'aktivitas' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'waktu_aktivitas' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('id_log', true);
        $this->forge->addForeignKey('id_user', 'tb_user', 'id_user', 'CASCADE', 'SET NULL');
        $this->forge->createTable('tb_log_aktivitas');
    }

    public function down()
    {
        $this->forge->dropTable('tb_log_aktivitas', true);
        $this->forge->dropTable('tb_transaksi', true);
        $this->forge->dropTable('tb_kendaraan', true);
        $this->forge->dropTable('tb_tarif', true);
        $this->forge->dropTable('tb_area_parkir', true);
        $this->forge->dropTable('tb_user', true);
    }
}
