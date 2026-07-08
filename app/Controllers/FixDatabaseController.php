<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FixDatabaseController extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $success = [];
        $errors = [];

        try {
            // 1. Fix food_orders
            $foodOrdersColumns = [
                'transaction_uuid' => 'VARCHAR(100) NULL AFTER `id`',
                'booking_code' => 'VARCHAR(50) NULL AFTER `booking_id`',
                'studio_id' => 'INT UNSIGNED NULL AFTER `booking_code`',
                'seat_number' => 'VARCHAR(20) NULL AFTER `studio_id`',
                'special_request' => 'TEXT NULL AFTER `seat_number`',
                'pickup_method' => 'VARCHAR(50) NULL AFTER `special_request`',
                'delivery_fee' => 'DECIMAL(10,2) DEFAULT 0 AFTER `pickup_method`',
                'cinema_id' => 'INT UNSIGNED NULL AFTER `notes`',
                'receipt_number' => 'VARCHAR(100) NULL AFTER `cinema_id`'
            ];
            
            foreach ($foodOrdersColumns as $col => $def) {
                if (!$db->fieldExists($col, 'food_orders')) {
                    $db->query("ALTER TABLE `food_orders` ADD COLUMN `$col` $def");
                    $success[] = "Ditambahkan kolom $col pada tabel food_orders";
                }
            }
            
            // 2. Fix audit_logs
            if (!$db->fieldExists('cinema_id', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `cinema_id` INT UNSIGNED NULL AFTER `module`");
                $success[] = "Ditambahkan kolom cinema_id pada tabel audit_logs";
            }
            if (!$db->fieldExists('correlation_id', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `correlation_id` VARCHAR(100) NULL AFTER `id`");
                $success[] = "Ditambahkan kolom correlation_id pada tabel audit_logs";
            }
            if (!$db->fieldExists('department', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `department` VARCHAR(50) NULL AFTER `cinema_id`");
                $success[] = "Ditambahkan kolom department pada tabel audit_logs";
            }
            if (!$db->fieldExists('request_url', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `request_url` VARCHAR(255) NULL AFTER `user_agent`");
                $success[] = "Ditambahkan kolom request_url pada tabel audit_logs";
            }
            if (!$db->fieldExists('severity', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `severity` VARCHAR(20) DEFAULT 'info' AFTER `request_url`");
                $success[] = "Ditambahkan kolom severity pada tabel audit_logs";
            }
            if (!$db->fieldExists('reference_id', 'audit_logs')) {
                $db->query("ALTER TABLE `audit_logs` ADD COLUMN `reference_id` VARCHAR(100) NULL AFTER `severity`");
                $success[] = "Ditambahkan kolom reference_id pada tabel audit_logs";
            }
            
            // 3. Fix notifications
            if (!$db->tableExists('notifications')) {
                $db->query("CREATE TABLE `notifications` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `title` VARCHAR(255) NOT NULL,
                    `message` TEXT NOT NULL,
                    `type` VARCHAR(50) NOT NULL,
                    `priority` VARCHAR(20) DEFAULT 'normal',
                    `target_user_id` INT(11) UNSIGNED NULL,
                    `target_role` VARCHAR(100) NULL,
                    `target_cinema_id` INT(11) UNSIGNED NULL,
                    `payload` JSON NULL,
                    `is_read` TINYINT(1) DEFAULT 0,
                    `created_at` DATETIME NULL,
                    `updated_at` DATETIME NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
                $success[] = "Tabel notifications berhasil dibuat";
            }

            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                throw new \Exception("Transaction failed");
            }
            
            echo "<h1>Database Fix Completed!</h1><ul style='font-family:sans-serif;'>";
            foreach ($success as $msg) {
                echo "<li style='color:green;'>✅ $msg</li>";
            }
            if (empty($success)) {
                echo "<li style='color:blue;'>Semua tabel sudah up to date!</li>";
            }
            echo "</ul><p style='font-family:sans-serif;'>Silakan kembali ke halaman pemesanan tiket dan coba tekan tombol <b>Bayar Sekarang</b> lagi.</p>";
            
        } catch (\Exception $e) {
            echo "<h1>Error</h1><p>" . $e->getMessage() . "</p>";
        }
    }
}
