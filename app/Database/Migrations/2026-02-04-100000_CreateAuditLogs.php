<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuditLogs extends Migration
{
    public function up()
    {
        // 1. Modify tb_log_aktivitas (using existing table)
        // We will improve the triggers to capture specific column changes

        $triggers = [];

        // --- tb_user Triggers ---
        $triggers[] = "
            CREATE TRIGGER tr_user_insert AFTER INSERT ON tb_user
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menambah User Baru: ', NEW.username, ' (', NEW.role, ')'), NOW());
            END
        ";

        // Detailed Update Trigger for User
        $triggers[] = "
            CREATE TRIGGER tr_user_update AFTER UPDATE ON tb_user
            FOR EACH ROW
            BEGIN
                DECLARE changes TEXT DEFAULT '';
                
                IF OLD.username != NEW.username THEN
                    SET changes = CONCAT(changes, 'Username: ', OLD.username, ' -> ', NEW.username, '. ');
                END IF;
                IF OLD.nama_lengkap != NEW.nama_lengkap THEN
                    SET changes = CONCAT(changes, 'Nama: ', OLD.nama_lengkap, ' -> ', NEW.nama_lengkap, '. ');
                END IF;
                IF OLD.role != NEW.role THEN
                    SET changes = CONCAT(changes, 'Role: ', OLD.role, ' -> ', NEW.role, '. ');
                END IF;
                IF OLD.status_aktif != NEW.status_aktif THEN
                    SET changes = CONCAT(changes, 'Status: ', OLD.status_aktif, ' -> ', NEW.status_aktif, '. ');
                END IF;

                IF changes != '' THEN
                    INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                    VALUES (CONCAT('Update User ', OLD.username, ': ', changes), NOW());
                END IF;
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_user_delete AFTER DELETE ON tb_user
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menghapus User: ', OLD.username), NOW());
            END
        ";

        // --- tb_tarif Triggers ---
        $triggers[] = "
            CREATE TRIGGER tr_tarif_insert AFTER INSERT ON tb_tarif
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menambah Tarif Baru: ', NEW.jenis_kendaraan, ' (Rp ', NEW.tarif_per_jam, ')'), NOW());
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_tarif_update AFTER UPDATE ON tb_tarif
            FOR EACH ROW
            BEGIN
                DECLARE changes TEXT DEFAULT '';

                IF OLD.jenis_kendaraan != NEW.jenis_kendaraan THEN
                    SET changes = CONCAT(changes, 'Jenis: ', OLD.jenis_kendaraan, ' -> ', NEW.jenis_kendaraan, '. ');
                END IF;
                IF OLD.tarif_per_jam != NEW.tarif_per_jam THEN
                    SET changes = CONCAT(changes, 'Tarif: Rp ', OLD.tarif_per_jam, ' -> Rp ', NEW.tarif_per_jam, '. ');
                END IF;

                IF changes != '' THEN
                    INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                    VALUES (CONCAT('Update Tarif ', OLD.jenis_kendaraan, ': ', changes), NOW());
                END IF;
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_tarif_delete AFTER DELETE ON tb_tarif
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menghapus Tarif: ', OLD.jenis_kendaraan), NOW());
            END
        ";

        // --- tb_kendaraan Triggers ---
        $triggers[] = "
            CREATE TRIGGER tr_kendaraan_insert AFTER INSERT ON tb_kendaraan
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menambah Kendaraan Baru: ', NEW.plat_nomor, ' (', NEW.jenis_kendaraan, ')'), NOW());
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_kendaraan_update AFTER UPDATE ON tb_kendaraan
            FOR EACH ROW
            BEGIN
                DECLARE changes TEXT DEFAULT '';

                IF OLD.plat_nomor != NEW.plat_nomor THEN
                    SET changes = CONCAT(changes, 'Plat: ', OLD.plat_nomor, ' -> ', NEW.plat_nomor, '. ');
                END IF;
                IF OLD.jenis_kendaraan != NEW.jenis_kendaraan THEN
                    SET changes = CONCAT(changes, 'Jenis: ', OLD.jenis_kendaraan, ' -> ', NEW.jenis_kendaraan, '. ');
                END IF;
                IF OLD.warna != NEW.warna THEN
                    SET changes = CONCAT(changes, 'Warna: ', OLD.warna, ' -> ', NEW.warna, '. ');
                END IF;
                IF OLD.pemilik != NEW.pemilik THEN
                    SET changes = CONCAT(changes, 'Pemilik: ', OLD.pemilik, ' -> ', NEW.pemilik, '. ');
                END IF;

                IF changes != '' THEN
                    INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                    VALUES (CONCAT('Update Kendaraan ', OLD.plat_nomor, ': ', changes), NOW());
                END IF;
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_kendaraan_delete AFTER DELETE ON tb_kendaraan
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menghapus Kendaraan: ', OLD.plat_nomor), NOW());
            END
        ";

        // --- tb_area_parkir Triggers ---
        $triggers[] = "
            CREATE TRIGGER tr_area_insert AFTER INSERT ON tb_area_parkir
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menambah Area Baru: ', NEW.nama_area, ' (Kap: ', NEW.kapasitas, ')'), NOW());
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_area_update AFTER UPDATE ON tb_area_parkir
            FOR EACH ROW
            BEGIN
                DECLARE changes TEXT DEFAULT '';

                IF OLD.nama_area != NEW.nama_area THEN
                    SET changes = CONCAT(changes, 'Nama Area: ', OLD.nama_area, ' -> ', NEW.nama_area, '. ');
                END IF;
                IF OLD.kapasitas != NEW.kapasitas THEN
                    SET changes = CONCAT(changes, 'Kapasitas: ', OLD.kapasitas, ' -> ', NEW.kapasitas, '. ');
                END IF;

                IF changes != '' THEN
                    INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                    VALUES (CONCAT('Update Area ', OLD.nama_area, ': ', changes), NOW());
                END IF;
            END
        ";

        $triggers[] = "
            CREATE TRIGGER tr_area_delete AFTER DELETE ON tb_area_parkir
            FOR EACH ROW
            BEGIN
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas)
                VALUES (CONCAT('Menghapus Area: ', OLD.nama_area), NOW());
            END
        ";

        // Execute all triggers
        foreach ($triggers as $sql) {
            $this->db->query($sql);
        }
    }

    public function down()
    {
        // Drop triggers
        $triggerNames = [
            'tr_user_insert',
            'tr_user_update',
            'tr_user_delete',
            'tr_tarif_insert',
            'tr_tarif_update',
            'tr_tarif_delete',
            'tr_kendaraan_insert',
            'tr_kendaraan_update',
            'tr_kendaraan_delete',
            'tr_area_insert',
            'tr_area_update',
            'tr_area_delete'
        ];

        foreach ($triggerNames as $trigger) {
            $this->db->query("DROP TRIGGER IF EXISTS $trigger");
        }
    }
}
