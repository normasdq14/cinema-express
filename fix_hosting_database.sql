-- =====================================================================
-- CINEMA EXPRESS - COMPLETE DATABASE FIX SCRIPT
-- Jalankan script ini di phpMyAdmin cPanel (tab SQL)
-- Script ini akan memperbaiki SEMUA kolom yang hilang/berbeda nama
-- =====================================================================

-- Disable foreign key checks during alterations
SET FOREIGN_KEY_CHECKS = 0;

-- =====================================================================
-- 1. TABEL: users
-- Migration: hanya punya 'status', kode butuh 'account_status'
-- =====================================================================
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `account_status` ENUM('active','pending','suspended','locked') NOT NULL DEFAULT 'active' AFTER `status`;

-- =====================================================================
-- 2. TABEL: cinemas
-- Migration: tidak punya 'owner_user_id' dan 'registration_id'
-- =====================================================================
ALTER TABLE `cinemas` ADD COLUMN IF NOT EXISTS `owner_user_id` BIGINT UNSIGNED NULL AFTER `address`;
ALTER TABLE `cinemas` ADD COLUMN IF NOT EXISTS `registration_id` BIGINT UNSIGNED NULL AFTER `owner_user_id`;

-- =====================================================================
-- 3. TABEL: studios
-- Pastikan kolom total_rows dan total_columns ada
-- =====================================================================
ALTER TABLE `studios` ADD COLUMN IF NOT EXISTS `total_rows` INT UNSIGNED NOT NULL DEFAULT 10 AFTER `capacity`;
ALTER TABLE `studios` ADD COLUMN IF NOT EXISTS `total_columns` INT UNSIGNED NOT NULL DEFAULT 10 AFTER `total_rows`;

-- =====================================================================
-- 4. TABEL: seats
-- (SUDAH DIKERJAKAN SEBELUMNYA)
-- =====================================================================
-- ALTER TABLE `seats` CHANGE COLUMN `row_letter` `seat_row` VARCHAR(5) NOT NULL;
-- ALTER TABLE `seats` ADD COLUMN IF NOT EXISTS `type` ENUM('regular','vip','premium','sweetbox','disabled') NOT NULL DEFAULT 'regular' AFTER `seat_number`;

-- =====================================================================
-- 5. TABEL: schedules
-- Migration: tidak punya 'status'
-- =====================================================================
ALTER TABLE `schedules` ADD COLUMN IF NOT EXISTS `status` ENUM('active','cancelled') NOT NULL DEFAULT 'active' AFTER `price`;

-- =====================================================================
-- 6. TABEL: food_items
-- (SUDAH DIKERJAKAN SEBELUMNYA)
-- =====================================================================
-- ALTER TABLE `food_items` CHANGE COLUMN `price` `default_price` DECIMAL(10,2) NOT NULL;
-- ALTER TABLE `food_items` DROP COLUMN IF EXISTS `stock`;

-- =====================================================================
-- 7. TABEL: food_item_cinemas
-- Tambah kolom 'display_order'
-- =====================================================================
ALTER TABLE `food_item_cinemas` ADD COLUMN IF NOT EXISTS `display_order` INT NOT NULL DEFAULT 0 AFTER `is_active`;

-- =====================================================================
-- 8. TABEL: vouchers
-- Tambah semua kolom yang dibutuhkan
-- =====================================================================
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `status` ENUM('active','inactive') NOT NULL DEFAULT 'active' AFTER `code`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `voucher_type` ENUM('auto','claim') NOT NULL DEFAULT 'auto' AFTER `usage_limit`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `claim_limit` INT UNSIGNED NULL AFTER `voucher_type`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `usage_per_user` INT UNSIGNED NULL DEFAULT NULL AFTER `claim_limit`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `first_booking_only` TINYINT(1) NOT NULL DEFAULT 0 AFTER `usage_per_user`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `valid_days` JSON NULL DEFAULT NULL AFTER `first_booking_only`;
ALTER TABLE `vouchers` ADD COLUMN IF NOT EXISTS `movie_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `valid_days`;

-- =====================================================================
-- 9. TABEL: bookings
-- Tambah kolom yang belum ada
-- =====================================================================
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `transaction_uuid` VARCHAR(36) NULL AFTER `id`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `voucher_id` BIGINT UNSIGNED NULL AFTER `schedule_id`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `total_tickets` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `booking_code`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `total_price` DECIMAL(10,2) NULL AFTER `total_tickets`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER `total_price`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `final_amount` DECIMAL(10,2) NULL AFTER `discount_amount`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `snap_token` VARCHAR(255) NULL AFTER `status`;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `midtrans_transaction_id` VARCHAR(255) NULL AFTER `snap_token`;
ALTER TABLE `bookings` MODIFY COLUMN `status` ENUM('pending','paid','approved','rejected','cancelled','expired') NOT NULL DEFAULT 'pending';

-- =====================================================================
-- 10. TABEL: cinema_registrations (buat jika belum ada)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `cinema_registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_user_id` BIGINT UNSIGNED NOT NULL,
  `cinema_name` VARCHAR(100) NOT NULL,
  `city_id` BIGINT UNSIGNED NOT NULL,
  `address` TEXT NULL,
  `status` ENUM('pending','approved','rejected','revision') NOT NULL DEFAULT 'pending',
  `admin_notes` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================================
-- 11. TABEL: user_claimed_vouchers (buat jika belum ada)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `user_claimed_vouchers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `voucher_id` BIGINT UNSIGNED NOT NULL,
  `booking_id` BIGINT UNSIGNED NULL,
  `is_used` TINYINT(1) NOT NULL DEFAULT 0,
  `claimed_at` TIMESTAMP NULL,
  `used_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================================
-- 12. TABEL: user_cinemas (manajemen staf per-bioskop)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `user_cinemas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `cinema_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `joined_at` TIMESTAMP NULL,
  `left_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================================
-- 13. TABEL: departments
-- =====================================================================
CREATE TABLE IF NOT EXISTS `departments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================================
-- 14. TABEL: food_order_status_logs
-- =====================================================================
CREATE TABLE IF NOT EXISTS `food_order_status_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `food_order_id` BIGINT UNSIGNED NOT NULL,
  `old_status` VARCHAR(50) NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `changed_by` BIGINT UNSIGNED NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- SELESAI! Semua kolom dan tabel yang hilang sudah ditambahkan.
-- =====================================================================
