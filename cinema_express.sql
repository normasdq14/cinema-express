-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2026 at 05:26 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinema_express`
--

-- --------------------------------------------------------

--
-- Table structure for table `approval_logs`
--

CREATE TABLE `approval_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module` varchar(100) NOT NULL,
  `reference_id` bigint(20) UNSIGNED NOT NULL,
  `action` enum('submitted','approved','rejected','revision') DEFAULT NULL,
  `performed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--

CREATE TABLE `app_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_settings`
--

INSERT INTO `app_settings` (`id`, `setting_key`, `setting_value`, `description`, `created_at`, `updated_at`) VALUES
(1, 'food_delivery_fee', '5000', 'Biaya pengantaran Food & Beverage ke studio', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `correlation_id` varchar(100) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(150) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `cinema_id` int(11) UNSIGNED DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `request_url` varchar(255) DEFAULT NULL,
  `severity` varchar(20) DEFAULT 'info',
  `reference_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `correlation_id`, `user_id`, `user_name`, `action`, `module`, `description`, `cinema_id`, `department`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `request_url`, `severity`, `reference_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, NULL, NULL, 'logout', 'auth', NULL, NULL, NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'http://localhost:8080/logout', 'info', NULL, '2026-07-08 15:22:59', NULL, NULL),
(2, NULL, NULL, NULL, 'login', 'auth', NULL, NULL, NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'http://localhost:8080/login', 'info', NULL, '2026-07-08 15:23:12', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_uuid` varchar(100) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `booking_code` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled','expired') NOT NULL DEFAULT 'pending',
  `midtrans_transaction_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_seats`
--

CREATE TABLE `booking_seats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `seat_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cinemas`
--

CREATE TABLE `cinemas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cinema_registrations`
--

CREATE TABLE `cinema_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_user_id` bigint(20) UNSIGNED NOT NULL,
  `cinema_name` varchar(150) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `nib` varchar(100) DEFAULT NULL,
  `npwp` varchar(100) DEFAULT NULL,
  `business_license` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `document_path` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','revision','approved','rejected') DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Jakarta', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'Surabaya', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'Bandung', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(4, 'Medan', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(5, 'Semarang', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(6, 'Makassar', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(7, 'Palembang', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(8, 'Tangerang', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(9, 'Depok', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(10, 'Bekasi', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Owner', 'OWNER', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(2, 'Branch Manager', 'BRANCH', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(3, 'Cashier', 'CASHIER', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(4, 'Kitchen', 'KITCHEN', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(5, 'Food and Beverage', 'FNB', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(6, 'Finance', 'FINANCE', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(7, 'Warehouse', 'WAREHOUSE', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(8, 'Customer Service', 'CS', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47'),
(9, 'Marketing', 'MARKETING', NULL, 1, '2026-06-27 06:13:47', '2026-06-27 06:13:47');

-- --------------------------------------------------------

--
-- Table structure for table `food_beverages`
--

CREATE TABLE `food_beverages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('food','beverage','combo','snack') NOT NULL DEFAULT 'food',
  `image_url` varchar(500) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_categories`
--

CREATE TABLE `food_categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `category_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_item_cinemas`
--

CREATE TABLE `food_item_cinemas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_item_id` int(11) UNSIGNED NOT NULL,
  `cinema_id` bigint(20) UNSIGNED NOT NULL,
  `selling_price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_item_cinemas`
--

INSERT INTO `food_item_cinemas` (`id`, `food_item_id`, `cinema_id`, `selling_price`, `stock`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 10000.00, 975, 1, 0, '2026-07-04 16:39:02', '2026-07-04 16:39:46'),
(2, 2, 1, 8000.00, 0, 0, 0, '2026-07-05 08:02:10', '2026-07-05 08:02:10'),
(3, 2, 2, 8000.00, 98, 1, 0, '2026-07-05 08:02:10', '2026-07-05 08:05:04'),
(4, 1, 2, 10000.00, 99, 1, 0, '2026-07-05 08:04:53', '2026-07-05 08:04:53'),
(5, 3, 1, 10000.00, 0, 0, 0, '2026-07-05 22:05:05', '2026-07-05 22:05:05'),
(6, 3, 3, 10000.00, 97, 1, 0, '2026-07-05 22:05:05', '2026-07-05 22:05:31'),
(7, 3, 2, 10000.00, 0, 0, 0, '2026-07-05 22:05:05', '2026-07-05 22:05:05'),
(8, 1, 3, 10000.00, 96, 1, 0, '2026-07-05 22:05:40', '2026-07-05 22:05:40'),
(9, 2, 3, 8000.00, 99, 1, 0, '2026-07-05 22:05:50', '2026-07-05 22:05:50');

-- --------------------------------------------------------

--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_uuid` varchar(100) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` varchar(100) NOT NULL,
  `booking_code` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_type` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed','expired') NOT NULL DEFAULT 'pending',
  `midtrans_transaction_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_order_items`
--

CREATE TABLE `food_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_order_id` bigint(20) UNSIGNED NOT NULL,
  `food_item_id` int(11) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_order_status_logs`
--

CREATE TABLE `food_order_status_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_order_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Action', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'Drama', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'Comedy', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(4, 'Horror', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(5, 'Romance', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(6, 'Sci-Fi', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(7, 'Thriller', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(8, 'Animation', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(9, 'Documentary', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(10, 'Fantasy', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `membership_levels`
--

CREATE TABLE `membership_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `min_transactions` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_levels`
--

INSERT INTO `membership_levels` (`id`, `name`, `min_transactions`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Silver', 0, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'Gold', 11, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'Platinum', 31, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(112, '2024-01-01-000001', 'App\\Database\\Migrations\\CreateRolesTable', 'default', 'App', 1783524151, 1),
(113, '2024-01-01-000002', 'App\\Database\\Migrations\\CreatePermissionsTable', 'default', 'App', 1783524151, 1),
(114, '2024-01-01-000003', 'App\\Database\\Migrations\\CreateRolePermissionsTable', 'default', 'App', 1783524151, 1),
(115, '2024-01-01-000004', 'App\\Database\\Migrations\\CreateMembershipLevelsTable', 'default', 'App', 1783524151, 1),
(116, '2024-01-01-000005', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1783524151, 1),
(117, '2024-01-01-000006', 'App\\Database\\Migrations\\CreateUserRolesTable', 'default', 'App', 1783524151, 1),
(118, '2024-01-01-000007', 'App\\Database\\Migrations\\CreateCitiesTable', 'default', 'App', 1783524151, 1),
(119, '2024-01-01-000008', 'App\\Database\\Migrations\\CreateGenresTable', 'default', 'App', 1783524151, 1),
(120, '2024-01-01-000009', 'App\\Database\\Migrations\\CreateMoviesTable', 'default', 'App', 1783524151, 1),
(121, '2024-01-01-000010', 'App\\Database\\Migrations\\CreateMovieGenresTable', 'default', 'App', 1783524151, 1),
(122, '2024-01-01-000011', 'App\\Database\\Migrations\\CreateCinemasTable', 'default', 'App', 1783524151, 1),
(123, '2024-01-01-000012', 'App\\Database\\Migrations\\CreateStudiosTable', 'default', 'App', 1783524151, 1),
(124, '2024-01-01-000013', 'App\\Database\\Migrations\\CreateSeatsTable', 'default', 'App', 1783524151, 1),
(125, '2024-01-01-000014', 'App\\Database\\Migrations\\CreateSchedulesTable', 'default', 'App', 1783524151, 1),
(126, '2024-01-01-000015', 'App\\Database\\Migrations\\CreateVouchersTable', 'default', 'App', 1783524151, 1),
(127, '2024-01-01-000016', 'App\\Database\\Migrations\\CreateBookingsTable', 'default', 'App', 1783524151, 1),
(128, '2024-01-01-000017', 'App\\Database\\Migrations\\CreateBookingSeatsTable', 'default', 'App', 1783524151, 1),
(129, '2024-01-01-000018', 'App\\Database\\Migrations\\CreatePaymentsTable', 'default', 'App', 1783524151, 1),
(130, '2024-01-01-000019', 'App\\Database\\Migrations\\CreateTicketsTable', 'default', 'App', 1783524151, 1),
(131, '2024-01-01-000020', 'App\\Database\\Migrations\\CreateVoucherUsagesTable', 'default', 'App', 1783524151, 1),
(132, '2024-01-01-000021', 'App\\Database\\Migrations\\CreatePromotionsTable', 'default', 'App', 1783524151, 1),
(133, '2024-01-01-000022', 'App\\Database\\Migrations\\CreateAuditLogsTable', 'default', 'App', 1783524151, 1),
(134, '2024-01-01-000023', 'App\\Database\\Migrations\\CreatePasswordResetsTable', 'default', 'App', 1783524151, 1),
(135, '2024-01-01-000024', 'App\\Database\\Migrations\\CreateLoginAttemptsTable', 'default', 'App', 1783524152, 1),
(136, '2026-06-24-000001', 'App\\Database\\Migrations\\AddVoucherConstraintColumns', 'default', 'App', 1783524152, 1),
(137, '2026-06-24-170752', 'App\\Database\\Migrations\\CreateFoodCategoriesTable', 'default', 'App', 1783524152, 1),
(138, '2026-06-24-170756', 'App\\Database\\Migrations\\CreateFoodItemsTable', 'default', 'App', 1783524152, 1),
(139, '2026-06-24-170800', 'App\\Database\\Migrations\\CreateFoodOrdersTable', 'default', 'App', 1783524152, 1),
(140, '2026-06-24-170807', 'App\\Database\\Migrations\\CreateFoodOrderItemsTable', 'default', 'App', 1783524152, 1),
(141, '2026-06-27-042703', 'App\\Database\\Migrations\\AlterAuditLogsForOperations', 'default', 'App', 1783524152, 1),
(142, '2026-06-27-042714', 'App\\Database\\Migrations\\CreateNotificationsTable', 'default', 'App', 1783524152, 1),
(143, '2026-06-27-043812', 'App\\Database\\Migrations\\AddTransactionUuid', 'default', 'App', 1783524152, 1),
(144, '2026-06-27-043834', 'App\\Database\\Migrations\\CreateQueueTables', 'default', 'App', 1783524152, 1),
(145, '2026-06-27-062524', 'App\\Database\\Migrations\\AddEmploymentHistoryToUserCinemas', 'default', 'App', 1783524152, 1),
(146, '2026-06-27-120000', 'App\\Database\\Migrations\\AddAuditLogExtraColumns', 'default', 'App', 1783524152, 1),
(147, '2026-07-01-102800', 'App\\Database\\Migrations\\AddSnapTokenToBookings', 'default', 'App', 1783524152, 1),
(148, '2026-07-01-114743', 'App\\Database\\Migrations\\AddDirectorAndActorsToMovies', 'default', 'App', 1783524152, 1),
(149, '2026-07-03-075428', 'App\\Database\\Migrations\\AddRatingToMovies', 'default', 'App', 1783524152, 1),
(150, '2026-07-04-082030', 'App\\Database\\Migrations\\CreateMovieReviewsTable', 'default', 'App', 1783524152, 1),
(151, '2026-07-04-143751', 'App\\Database\\Migrations\\CreateWatchlistsTable', 'default', 'App', 1783524152, 1),
(152, '2026-07-04-150250', 'App\\Database\\Migrations\\AddBookingCodeToFoodOrders', 'default', 'App', 1783524152, 1),
(153, '2026-07-07-000001', 'App\\Database\\Migrations\\AddRowsColsToStudios', 'default', 'App', 1783524152, 1);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `director` varchar(255) DEFAULT NULL,
  `actors` text DEFAULT NULL,
  `duration` int(11) NOT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `rating` varchar(50) DEFAULT NULL,
  `status` enum('now_playing','coming_soon','archived') NOT NULL DEFAULT 'coming_soon',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `director`, `actors`, `duration`, `poster_url`, `trailer_url`, `rating`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'The Grand Adventure', 'A thrilling journey across the world.', NULL, NULL, 120, 'https://via.placeholder.com/300x450.png?text=The+Grand+Adventure', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 'now_playing', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL),
(2, 'Romantic Sunset', 'A beautiful love story.', NULL, NULL, 95, 'https://via.placeholder.com/300x450.png?text=Romantic+Sunset', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 'now_playing', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL),
(3, 'Galactic Wars', 'Sci-fi epic space battle.', NULL, NULL, 150, 'https://via.placeholder.com/300x450.png?text=Galactic+Wars', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 'coming_soon', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL),
(4, 'Laugh Out Loud', 'Hilarious comedy of the year.', NULL, NULL, 105, 'https://via.placeholder.com/300x450.png?text=Laugh+Out+Loud', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 'now_playing', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL),
(5, 'Mystery House', 'A terrifying horror story.', NULL, NULL, 110, 'https://via.placeholder.com/300x450.png?text=Mystery+House', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 'coming_soon', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `movie_genres`
--

CREATE TABLE `movie_genres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `genre_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `movie_reviews`
--

CREATE TABLE `movie_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) UNSIGNED NOT NULL,
  `transaction_uuid` varchar(100) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `target_user_id` int(11) UNSIGNED DEFAULT NULL,
  `target_role` varchar(100) DEFAULT NULL,
  `target_cinema_id` int(11) UNSIGNED DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(50) DEFAULT 'pending',
  `retry_count` int(11) DEFAULT 0,
  `error_message` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','settlement','expired','failed','cancel') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'movies.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'movies.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'movies.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(4, 'movies.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(5, 'cinemas.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(6, 'cinemas.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(7, 'cinemas.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(8, 'cinemas.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(9, 'studios.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(10, 'studios.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(11, 'studios.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(12, 'studios.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(13, 'seats.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(14, 'seats.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(15, 'seats.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(16, 'seats.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(17, 'schedules.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(18, 'schedules.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(19, 'schedules.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(20, 'schedules.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(21, 'bookings.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(22, 'bookings.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(23, 'bookings.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(24, 'bookings.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(25, 'payments.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(26, 'payments.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(27, 'payments.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(28, 'payments.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(29, 'tickets.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(30, 'tickets.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(31, 'tickets.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(32, 'tickets.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(33, 'vouchers.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(34, 'vouchers.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(35, 'vouchers.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(36, 'vouchers.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(37, 'users.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(38, 'users.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(39, 'users.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(40, 'users.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(41, 'reports.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(42, 'reports.create', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(43, 'reports.edit', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(44, 'reports.delete', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(45, 'tickets.validate', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(46, 'dashboard.view', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `print_jobs`
--

CREATE TABLE `print_jobs` (
  `id` int(11) UNSIGNED NOT NULL,
  `transaction_uuid` varchar(100) DEFAULT NULL,
  `driver` varchar(50) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `retry_count` int(11) NOT NULL DEFAULT 0,
  `error_message` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cinema_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'customer', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'cashier', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'branch_manager', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(4, 'owner', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(5, 'super_admin', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 5, 1, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 4, 1, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 3, 1, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(4, 5, 2, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(5, 3, 2, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(6, 5, 3, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(7, 3, 3, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(8, 5, 4, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(9, 3, 4, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(10, 5, 5, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(11, 4, 5, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(12, 3, 5, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(13, 5, 6, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(14, 3, 6, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(15, 5, 7, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(16, 3, 7, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(17, 5, 8, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(18, 3, 8, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(19, 5, 9, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(20, 4, 9, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(21, 3, 9, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(22, 5, 10, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(23, 3, 10, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(24, 5, 11, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(25, 3, 11, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(26, 5, 12, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(27, 3, 12, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(28, 5, 13, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(29, 4, 13, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(30, 3, 13, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(31, 5, 14, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(32, 3, 14, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(33, 5, 15, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(34, 3, 15, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(35, 5, 16, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(36, 3, 16, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(37, 5, 17, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(38, 4, 17, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(39, 3, 17, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(40, 5, 18, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(41, 3, 18, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(42, 5, 19, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(43, 3, 19, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(44, 5, 20, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(45, 3, 20, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(46, 5, 21, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(47, 4, 21, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(48, 3, 21, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(49, 5, 22, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(50, 3, 22, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(51, 5, 23, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(52, 3, 23, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(53, 5, 24, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(54, 3, 24, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(55, 5, 25, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(56, 4, 25, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(57, 3, 25, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(58, 5, 26, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(59, 3, 26, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(60, 5, 27, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(61, 3, 27, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(62, 5, 28, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(63, 3, 28, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(64, 5, 29, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(65, 4, 29, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(66, 3, 29, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(67, 5, 30, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(68, 3, 30, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(69, 5, 31, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(70, 3, 31, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(71, 5, 32, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(72, 3, 32, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(73, 5, 33, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(74, 4, 33, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(75, 3, 33, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(76, 5, 34, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(77, 3, 34, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(78, 5, 35, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(79, 3, 35, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(80, 5, 36, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(81, 3, 36, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(82, 5, 37, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(83, 4, 37, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(84, 3, 37, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(85, 5, 38, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(86, 5, 39, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(87, 5, 40, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(88, 5, 41, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(89, 4, 41, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(90, 3, 41, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(91, 5, 42, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(92, 4, 42, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(93, 3, 42, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(94, 5, 43, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(95, 4, 43, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(96, 3, 43, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(97, 5, 44, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(98, 4, 44, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(99, 3, 44, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(100, 5, 45, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(101, 3, 45, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(102, 2, 45, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(103, 5, 46, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(104, 4, 46, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(105, 3, 46, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(106, 2, 46, '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `studio_id` bigint(20) UNSIGNED NOT NULL,
  `show_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `studio_id` bigint(20) UNSIGNED NOT NULL,
  `row_letter` varchar(2) NOT NULL,
  `seat_number` int(10) UNSIGNED NOT NULL,
  `status` enum('available','maintenance') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_invitations`
--

CREATE TABLE `staff_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cinema_id` bigint(20) UNSIGNED NOT NULL,
  `invited_by` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(150) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `role` varchar(50) NOT NULL,
  `department` varchar(50) NOT NULL,
  `invitation_token` varchar(255) NOT NULL,
  `status` enum('pending','pending_admin','pending_user','accepted','expired','cancelled','rejected') DEFAULT 'pending_admin',
  `expires_at` datetime NOT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `studios`
--

CREATE TABLE `studios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cinema_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `type` enum('Regular','Premium','IMAX','4DX') NOT NULL DEFAULT 'Regular',
  `capacity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `total_rows` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `total_columns` int(10) UNSIGNED NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `seat_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` varchar(50) NOT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `status` enum('unused','used','cancelled') NOT NULL DEFAULT 'unused',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `membership_level_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','banned') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `phone`, `membership_level_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin@cinemaexpress.id', '$2y$10$KyOB2WfWeiJwNQq5tc5nXO.2Jdh83fQA2zR7XkOVS25YMttSDDQZq', 'Super Administrator', NULL, NULL, 'active', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(2, 'owner@cinemaexpress.id', '$2y$10$urWuBVN8OCDiUFiXAKBWLeY96XVpWG16J1aVB/Q0qnFO6sx6LOVIe', 'Cinema Owner', NULL, NULL, 'active', '2026-07-08 15:22:40', '2026-07-08 15:22:40', NULL),
(3, 'customer@test.com', '$2y$10$ZDBb5WjwsJKr8TQUubDWUetILSvStKBvf1qZr055DjQ0WvBsz4tlu', 'Test Customer', NULL, NULL, 'active', '2026-07-08 15:22:41', '2026-07-08 15:22:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_cinemas`
--

CREATE TABLE `user_cinemas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assignment_uuid` char(36) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cinema_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `assignment_status` enum('active','inactive','transferred','terminated') DEFAULT 'active',
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_claimed_vouchers`
--

CREATE TABLE `user_claimed_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `claimed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_claimed_vouchers`
--

INSERT INTO `user_claimed_vouchers` (`id`, `user_id`, `voucher_id`, `booking_id`, `is_used`, `claimed_at`, `used_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, 2, 23, 1, '2026-07-05 01:14:22', '2026-07-05 01:24:02', '2026-07-05 01:14:22', '2026-07-05 01:24:02', NULL),
(2, 4, 3, 26, 1, '2026-07-05 15:07:18', '2026-07-05 15:12:26', '2026-07-05 15:07:18', '2026-07-05 15:12:26', NULL),
(3, 2, 3, NULL, 0, '2026-07-05 15:14:07', NULL, '2026-07-05 15:14:07', '2026-07-05 15:14:07', NULL),
(4, 2, 2, NULL, 0, '2026-07-05 15:14:12', NULL, '2026-07-05 15:14:12', '2026-07-05 15:14:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 5, NULL, NULL, NULL),
(2, 2, 4, NULL, NULL, NULL),
(3, 3, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `type` enum('percentage','nominal') NOT NULL DEFAULT 'nominal',
  `discount_value` decimal(10,2) NOT NULL,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `min_purchase` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `usage_per_user` int(10) UNSIGNED DEFAULT NULL COMMENT 'Max uses per user. NULL = unlimited',
  `first_booking_only` tinyint(1) DEFAULT 0 COMMENT '1 = only usable if user has never booked before',
  `valid_days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON array of valid day abbreviations. NULL = all days' CHECK (json_valid(`valid_days`)),
  `movie_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Restrict to specific movie. NULL = all movies',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `voucher_statistics`
-- (See below for the actual view)
--
CREATE TABLE `voucher_statistics` (
`id` bigint(20) unsigned
,`code` varchar(50)
,`total_claimed` bigint(21)
,`total_used` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `voucher_usages`
--

CREATE TABLE `voucher_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `discount_applied` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `watchlists`
--

CREATE TABLE `watchlists` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure for view `voucher_statistics`
--
DROP TABLE IF EXISTS `voucher_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `voucher_statistics`  AS SELECT `v`.`id` AS `id`, `v`.`code` AS `code`, count(distinct `ucv`.`id`) AS `total_claimed`, count(distinct case when `ucv`.`is_used` = 1 then `ucv`.`id` end) AS `total_used` FROM (`vouchers` `v` left join `user_claimed_vouchers` `ucv` on(`ucv`.`voucher_id` = `v`.`id` and `ucv`.`deleted_at` is null)) GROUP BY `v`.`id`, `v`.`code` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approval_logs`
--
ALTER TABLE `approval_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_approval_user` (`performed_by`);

--
-- Indexes for table `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `idx_audit_correlation` (`correlation_id`),
  ADD KEY `idx_audit_cinema` (`cinema_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_schedule_id_foreign` (`schedule_id`),
  ADD KEY `idx_bookings_txn_uuid` (`transaction_uuid`);

--
-- Indexes for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_seats_booking_id_foreign` (`booking_id`),
  ADD KEY `booking_seats_seat_id_foreign` (`seat_id`);

--
-- Indexes for table `cinemas`
--
ALTER TABLE `cinemas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cinemas_city_id_foreign` (`city_id`);

--
-- Indexes for table `cinema_registrations`
--
ALTER TABLE `cinema_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_registration_owner` (`owner_user_id`),
  ADD KEY `fk_registration_verifier` (`verified_by`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `food_beverages`
--
ALTER TABLE `food_beverages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_categories`
--
ALTER TABLE `food_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_items_category_id_foreign` (`category_id`);

--
-- Indexes for table `food_item_cinemas`
--
ALTER TABLE `food_item_cinemas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_food_cinema` (`food_item_id`,`cinema_id`),
  ADD KEY `idx_fic_cinema` (`cinema_id`),
  ADD KEY `idx_fic_food` (`food_item_id`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `food_orders_user_id_foreign` (`user_id`),
  ADD KEY `food_orders_booking_id_foreign` (`booking_id`),
  ADD KEY `idx_food_orders_txn_uuid` (`transaction_uuid`),
  ADD KEY `fk_food_orders_booking_code` (`booking_code`);

--
-- Indexes for table `food_order_items`
--
ALTER TABLE `food_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_order_items_food_order_id_foreign` (`food_order_id`),
  ADD KEY `food_order_items_food_item_id_foreign` (`food_item_id`);

--
-- Indexes for table `food_order_status_logs`
--
ALTER TABLE `food_order_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_order_id` (`food_order_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ip_address` (`ip_address`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `membership_levels`
--
ALTER TABLE `membership_levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_genres_movie_id_foreign` (`movie_id`),
  ADD KEY `movie_genres_genre_id_foreign` (`genre_id`);

--
-- Indexes for table `movie_reviews`
--
ALTER TABLE `movie_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `movie_id_user_id` (`movie_id`,`user_id`),
  ADD KEY `movie_reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `target_user_id` (`target_user_id`),
  ADD KEY `target_cinema_id` (`target_cinema_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `idx_notif_txn_uuid` (`transaction_uuid`),
  ADD KEY `idx_notif_status` (`status`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `print_jobs`
--
ALTER TABLE `print_jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_uuid` (`transaction_uuid`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promotions_cinema_id_foreign` (`cinema_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_permissions_role_id_foreign` (`role_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_movie_id_foreign` (`movie_id`),
  ADD KEY `schedules_studio_id_foreign` (`studio_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seats_studio_id_foreign` (`studio_id`);

--
-- Indexes for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_staff_invitation_cinema` (`cinema_id`),
  ADD KEY `fk_staff_invitation_owner` (`invited_by`);

--
-- Indexes for table `studios`
--
ALTER TABLE `studios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `studios_cinema_id_foreign` (`cinema_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_number` (`ticket_number`),
  ADD KEY `tickets_booking_id_foreign` (`booking_id`),
  ADD KEY `tickets_seat_id_foreign` (`seat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `users_membership_level_id_foreign` (`membership_level_id`);

--
-- Indexes for table `user_cinemas`
--
ALTER TABLE `user_cinemas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_cinema` (`user_id`,`cinema_id`),
  ADD UNIQUE KEY `assignment_uuid` (`assignment_uuid`),
  ADD KEY `fk_uc_cinema` (`cinema_id`),
  ADD KEY `fk_uc_assigner` (`assigned_by`);

--
-- Indexes for table `user_claimed_vouchers`
--
ALTER TABLE `user_claimed_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_voucher_claim` (`user_id`,`voucher_id`),
  ADD KEY `fk_ucv_booking` (`booking_id`),
  ADD KEY `idx_ucv_user` (`user_id`),
  ADD KEY `idx_ucv_voucher` (`voucher_id`),
  ADD KEY `idx_ucv_used` (`is_used`),
  ADD KEY `idx_ucv_user_voucher` (`user_id`,`voucher_id`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_roles_user_id_foreign` (`user_id`),
  ADD KEY `user_roles_role_id_foreign` (`role_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `vouchers_movie_id_foreign` (`movie_id`);

--
-- Indexes for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_usages_booking_id_foreign` (`booking_id`),
  ADD KEY `voucher_usages_voucher_id_foreign` (`voucher_id`),
  ADD KEY `voucher_usages_user_id_foreign` (`user_id`);

--
-- Indexes for table `watchlists`
--
ALTER TABLE `watchlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_movie_id` (`user_id`,`movie_id`),
  ADD KEY `watchlists_movie_id_foreign` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approval_logs`
--
ALTER TABLE `approval_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `app_settings`
--
ALTER TABLE `app_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_seats`
--
ALTER TABLE `booking_seats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cinemas`
--
ALTER TABLE `cinemas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cinema_registrations`
--
ALTER TABLE `cinema_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `food_beverages`
--
ALTER TABLE `food_beverages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_categories`
--
ALTER TABLE `food_categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_item_cinemas`
--
ALTER TABLE `food_item_cinemas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `food_orders`
--
ALTER TABLE `food_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_order_items`
--
ALTER TABLE `food_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_order_status_logs`
--
ALTER TABLE `food_order_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `membership_levels`
--
ALTER TABLE `membership_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `movie_genres`
--
ALTER TABLE `movie_genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `movie_reviews`
--
ALTER TABLE `movie_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `print_jobs`
--
ALTER TABLE `print_jobs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `studios`
--
ALTER TABLE `studios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_cinemas`
--
ALTER TABLE `user_cinemas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_claimed_vouchers`
--
ALTER TABLE `user_claimed_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `watchlists`
--
ALTER TABLE `watchlists`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `approval_logs`
--
ALTER TABLE `approval_logs`
  ADD CONSTRAINT `fk_approval_user` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD CONSTRAINT `booking_seats_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_seats_seat_id_foreign` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cinemas`
--
ALTER TABLE `cinemas`
  ADD CONSTRAINT `cinemas_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cinema_registrations`
--
ALTER TABLE `cinema_registrations`
  ADD CONSTRAINT `fk_registration_owner` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_registration_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `food_items`
--
ALTER TABLE `food_items`
  ADD CONSTRAINT `food_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `food_categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `food_item_cinemas`
--
ALTER TABLE `food_item_cinemas`
  ADD CONSTRAINT `fk_fic_cinema` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fic_food` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD CONSTRAINT `fk_food_orders_booking_code` FOREIGN KEY (`booking_code`) REFERENCES `bookings` (`booking_code`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `food_orders_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `food_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `food_order_items`
--
ALTER TABLE `food_order_items`
  ADD CONSTRAINT `food_order_items_food_item_id_foreign` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `food_order_items_food_order_id_foreign` FOREIGN KEY (`food_order_id`) REFERENCES `food_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `food_order_status_logs`
--
ALTER TABLE `food_order_status_logs`
  ADD CONSTRAINT `food_order_status_logs_ibfk_1` FOREIGN KEY (`food_order_id`) REFERENCES `food_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_order_status_logs_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `movie_genres_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `movie_reviews`
--
ALTER TABLE `movie_reviews`
  ADD CONSTRAINT `movie_reviews_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `movie_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `promotions_cinema_id_foreign` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_studio_id_foreign` FOREIGN KEY (`studio_id`) REFERENCES `studios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_studio_id_foreign` FOREIGN KEY (`studio_id`) REFERENCES `studios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  ADD CONSTRAINT `fk_staff_invitation_cinema` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_staff_invitation_owner` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `studios`
--
ALTER TABLE `studios`
  ADD CONSTRAINT `studios_cinema_id_foreign` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tickets_seat_id_foreign` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_membership_level_id_foreign` FOREIGN KEY (`membership_level_id`) REFERENCES `membership_levels` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `user_cinemas`
--
ALTER TABLE `user_cinemas`
  ADD CONSTRAINT `fk_uc_assigner` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_uc_cinema` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_uc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_claimed_vouchers`
--
ALTER TABLE `user_claimed_vouchers`
  ADD CONSTRAINT `fk_ucv_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ucv_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ucv_voucher` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD CONSTRAINT `vouchers_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD CONSTRAINT `voucher_usages_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `voucher_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `voucher_usages_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `watchlists`
--
ALTER TABLE `watchlists`
  ADD CONSTRAINT `watchlists_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `watchlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
