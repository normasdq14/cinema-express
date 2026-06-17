-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 07:48 PM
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
-- Database: `ticketing_bioskop`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `booking_code` varchar(50) NOT NULL,
  `total_tickets` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled','expired') NOT NULL DEFAULT 'pending',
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

--
-- Dumping data for table `cinemas`
--

INSERT INTO `cinemas` (`id`, `city_id`, `name`, `address`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10, 'Cinema Express', 'Bantar Gebang Kota Bekasi', '2026-06-16 07:36:02', '2026-06-16 07:36:02', NULL);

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
(1, 'Jakarta', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'Surabaya', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'Bandung', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'Medan', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 'Semarang', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(6, 'Makassar', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(7, 'Palembang', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(8, 'Tangerang', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(9, 'Depok', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(10, 'Bekasi', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
(1, 'Action', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'Drama', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'Comedy', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'Horror', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 'Romance', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(6, 'Sci-Fi', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(7, 'Thriller', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(8, 'Animation', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(9, 'Documentary', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(10, 'Fantasy', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `ip_address`, `email`, `created_at`) VALUES
(5, '::1', 'customer@cinemaexpress.id', '2026-06-16 06:41:33'),
(8, '::1', 'test1@example.com', '2026-06-16 08:39:36'),
(9, '::1', 'customer@example.com', '2026-06-16 08:40:57'),
(10, '::1', 'admin@example.com', '2026-06-16 08:41:25');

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
(1, 'Silver', 0, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'Gold', 11, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'Platinum', 31, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
(1, '2024-01-01-000001', 'App\\Database\\Migrations\\CreateRolesTable', 'default', 'App', 1781614929, 1),
(2, '2024-01-01-000002', 'App\\Database\\Migrations\\CreatePermissionsTable', 'default', 'App', 1781614929, 1),
(3, '2024-01-01-000003', 'App\\Database\\Migrations\\CreateRolePermissionsTable', 'default', 'App', 1781614929, 1),
(4, '2024-01-01-000004', 'App\\Database\\Migrations\\CreateMembershipLevelsTable', 'default', 'App', 1781614929, 1),
(5, '2024-01-01-000005', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1781614930, 1),
(6, '2024-01-01-000006', 'App\\Database\\Migrations\\CreateUserRolesTable', 'default', 'App', 1781614930, 1),
(7, '2024-01-01-000007', 'App\\Database\\Migrations\\CreateCitiesTable', 'default', 'App', 1781614930, 1),
(8, '2024-01-01-000008', 'App\\Database\\Migrations\\CreateGenresTable', 'default', 'App', 1781614930, 1),
(9, '2024-01-01-000009', 'App\\Database\\Migrations\\CreateMoviesTable', 'default', 'App', 1781614930, 1),
(10, '2024-01-01-000010', 'App\\Database\\Migrations\\CreateMovieGenresTable', 'default', 'App', 1781614930, 1),
(11, '2024-01-01-000011', 'App\\Database\\Migrations\\CreateCinemasTable', 'default', 'App', 1781614930, 1),
(12, '2024-01-01-000012', 'App\\Database\\Migrations\\CreateStudiosTable', 'default', 'App', 1781614930, 1),
(13, '2024-01-01-000013', 'App\\Database\\Migrations\\CreateSeatsTable', 'default', 'App', 1781614930, 1),
(14, '2024-01-01-000014', 'App\\Database\\Migrations\\CreateSchedulesTable', 'default', 'App', 1781614930, 1),
(15, '2024-01-01-000015', 'App\\Database\\Migrations\\CreateVouchersTable', 'default', 'App', 1781614930, 1),
(16, '2024-01-01-000016', 'App\\Database\\Migrations\\CreateBookingsTable', 'default', 'App', 1781614930, 1),
(17, '2024-01-01-000017', 'App\\Database\\Migrations\\CreateBookingSeatsTable', 'default', 'App', 1781614930, 1),
(18, '2024-01-01-000018', 'App\\Database\\Migrations\\CreatePaymentsTable', 'default', 'App', 1781614930, 1),
(19, '2024-01-01-000019', 'App\\Database\\Migrations\\CreateTicketsTable', 'default', 'App', 1781614930, 1),
(20, '2024-01-01-000020', 'App\\Database\\Migrations\\CreateVoucherUsagesTable', 'default', 'App', 1781614930, 1),
(21, '2024-01-01-000021', 'App\\Database\\Migrations\\CreatePromotionsTable', 'default', 'App', 1781614930, 1),
(22, '2024-01-01-000022', 'App\\Database\\Migrations\\CreateAuditLogsTable', 'default', 'App', 1781614930, 1),
(23, '2024-01-01-000023', 'App\\Database\\Migrations\\CreatePasswordResetsTable', 'default', 'App', 1781614930, 1),
(24, '2024-01-01-000024', 'App\\Database\\Migrations\\CreateLoginAttemptsTable', 'default', 'App', 1781614930, 1);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) NOT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `status` enum('now_playing','coming_soon','archived') NOT NULL DEFAULT 'coming_soon',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `duration`, `poster_url`, `trailer_url`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'The Grand Adventure', 'A thrilling journey across the world.', 120, 'https://via.placeholder.com/300x450.png?text=The+Grand+Adventure', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'now_playing', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'Romantic Sunset', 'A beautiful love story.', 95, 'https://via.placeholder.com/300x450.png?text=Romantic+Sunset', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'now_playing', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'Galactic Wars', 'Sci-fi epic space battle.', 150, 'https://via.placeholder.com/300x450.png?text=Galactic+Wars', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'coming_soon', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'Laugh Out Loud', 'Hilarious comedy of the year.', 105, 'https://via.placeholder.com/300x450.png?text=Laugh+Out+Loud', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'now_playing', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 'Mystery House', 'A terrifying horror story.', 110, 'https://via.placeholder.com/300x450.png?text=Mystery+House', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'coming_soon', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
(1, 'movies.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'movies.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'movies.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'movies.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 'cinemas.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(6, 'cinemas.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(7, 'cinemas.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(8, 'cinemas.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(9, 'studios.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(10, 'studios.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(11, 'studios.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(12, 'studios.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(13, 'seats.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(14, 'seats.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(15, 'seats.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(16, 'seats.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(17, 'schedules.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(18, 'schedules.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(19, 'schedules.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(20, 'schedules.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(21, 'bookings.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(22, 'bookings.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(23, 'bookings.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(24, 'bookings.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(25, 'payments.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(26, 'payments.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(27, 'payments.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(28, 'payments.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(29, 'tickets.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(30, 'tickets.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(31, 'tickets.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(32, 'tickets.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(33, 'vouchers.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(34, 'vouchers.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(35, 'vouchers.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(36, 'vouchers.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(37, 'users.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(38, 'users.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(39, 'users.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(40, 'users.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(41, 'reports.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(42, 'reports.create', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(43, 'reports.edit', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(44, 'reports.delete', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(45, 'tickets.validate', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(46, 'dashboard.view', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
(1, 'customer', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'cashier', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'branch_manager', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'owner', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 'super_admin', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
(1, 5, 1, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 4, 1, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 3, 1, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 5, 2, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(5, 3, 2, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(6, 5, 3, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(7, 3, 3, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(8, 5, 4, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(9, 3, 4, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(10, 5, 5, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(11, 4, 5, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(12, 3, 5, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(13, 5, 6, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(14, 3, 6, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(15, 5, 7, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(16, 3, 7, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(17, 5, 8, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(18, 3, 8, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(19, 5, 9, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(20, 4, 9, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(21, 3, 9, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(22, 5, 10, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(23, 3, 10, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(24, 5, 11, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(25, 3, 11, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(26, 5, 12, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(27, 3, 12, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(28, 5, 13, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(29, 4, 13, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(30, 3, 13, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(31, 5, 14, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(32, 3, 14, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(33, 5, 15, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(34, 3, 15, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(35, 5, 16, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(36, 3, 16, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(37, 5, 17, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(38, 4, 17, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(39, 3, 17, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(40, 5, 18, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(41, 3, 18, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(42, 5, 19, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(43, 3, 19, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(44, 5, 20, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(45, 3, 20, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(46, 5, 21, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(47, 4, 21, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(48, 3, 21, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(49, 5, 22, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(50, 3, 22, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(51, 5, 23, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(52, 3, 23, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(53, 5, 24, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(54, 3, 24, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(55, 5, 25, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(56, 4, 25, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(57, 3, 25, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(58, 5, 26, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(59, 3, 26, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(60, 5, 27, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(61, 3, 27, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(62, 5, 28, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(63, 3, 28, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(64, 5, 29, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(65, 4, 29, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(66, 3, 29, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(67, 5, 30, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(68, 3, 30, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(69, 5, 31, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(70, 3, 31, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(71, 5, 32, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(72, 3, 32, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(73, 5, 33, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(74, 4, 33, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(75, 3, 33, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(76, 5, 34, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(77, 3, 34, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(78, 5, 35, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(79, 3, 35, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(80, 5, 36, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(81, 3, 36, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(82, 5, 37, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(83, 4, 37, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(84, 3, 37, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(85, 5, 38, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(86, 5, 39, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(87, 5, 40, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(88, 5, 41, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(89, 4, 41, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(90, 3, 41, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(91, 5, 42, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(92, 4, 42, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(93, 3, 42, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(94, 5, 43, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(95, 4, 43, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(96, 3, 43, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(97, 5, 44, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(98, 4, 44, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(99, 3, 44, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(100, 5, 45, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(101, 3, 45, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(102, 2, 45, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(103, 5, 46, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(104, 4, 46, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(105, 3, 46, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(106, 2, 46, '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL);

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
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `movie_id`, `studio_id`, `show_date`, `start_time`, `end_time`, `price`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2026-06-16', '22:30:00', '23:30:00', 35000.00, 'active', '2026-06-16 08:10:33', '2026-06-16 08:20:46', NULL),
(2, 1, 1, '2026-06-17', '09:00:00', '10:30:00', 35000.00, 'active', '2026-06-16 08:16:09', '2026-06-16 08:16:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `studio_id` bigint(20) UNSIGNED NOT NULL,
  `seat_row` varchar(5) NOT NULL,
  `type` enum('regular','sweetbox','wheelchair') NOT NULL DEFAULT 'regular',
  `seat_number` int(10) UNSIGNED NOT NULL,
  `status` enum('active','maintenance') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `studio_id`, `seat_row`, `type`, `seat_number`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'A', 'regular', 1, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(2, 1, 'A', 'regular', 2, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(3, 1, 'A', 'regular', 3, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(4, 1, 'A', 'regular', 4, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(5, 1, 'A', 'regular', 5, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(6, 1, 'A', 'regular', 6, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(7, 1, 'A', 'regular', 7, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(8, 1, 'A', 'regular', 8, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(9, 1, 'A', 'regular', 9, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(10, 1, 'A', 'regular', 10, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(11, 1, 'B', 'regular', 1, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(12, 1, 'B', 'regular', 2, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(13, 1, 'B', 'regular', 3, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(14, 1, 'B', 'regular', 4, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(15, 1, 'B', 'regular', 5, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(16, 1, 'B', 'regular', 6, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(17, 1, 'B', 'regular', 7, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(18, 1, 'B', 'regular', 8, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(19, 1, 'B', 'regular', 9, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(20, 1, 'B', 'regular', 10, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(21, 1, 'C', 'regular', 1, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(22, 1, 'C', 'regular', 2, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(23, 1, 'C', 'regular', 3, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(24, 1, 'C', 'regular', 4, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(25, 1, 'C', 'regular', 5, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(26, 1, 'C', 'regular', 6, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(27, 1, 'C', 'regular', 7, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(28, 1, 'C', 'regular', 8, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(29, 1, 'C', 'regular', 9, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(30, 1, 'C', 'regular', 10, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(31, 1, 'D', 'regular', 1, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(32, 1, 'D', 'regular', 2, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(33, 1, 'D', 'regular', 3, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(34, 1, 'D', 'regular', 4, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(35, 1, 'D', 'regular', 5, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(36, 1, 'D', 'regular', 6, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(37, 1, 'D', 'regular', 7, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(38, 1, 'D', 'regular', 8, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(39, 1, 'D', 'regular', 9, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(40, 1, 'D', 'regular', 10, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(41, 1, 'E', 'regular', 1, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(42, 1, 'E', 'regular', 2, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(43, 1, 'E', 'regular', 3, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(44, 1, 'E', 'regular', 4, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(45, 1, 'E', 'regular', 5, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(46, 1, 'E', 'regular', 6, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(47, 1, 'E', 'regular', 7, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(48, 1, 'E', 'regular', 8, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(49, 1, 'E', 'regular', 9, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL),
(50, 1, 'E', 'regular', 10, 'active', '2026-06-16 15:56:12', '2026-06-16 15:56:12', NULL);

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
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studios`
--

INSERT INTO `studios` (`id`, `cinema_id`, `name`, `type`, `capacity`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Teater 1', '', 50, '2026-06-16 08:09:42', '2026-06-16 08:09:42', NULL);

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
(1, 'admin@cinemaexpress.id', '$2y$10$1Ex1PXD17Ts/ZtN.VD5.UOsDk6U137xGU.YhvSx/vA8hBCFJ.SPw6', 'Super Administrator', NULL, NULL, 'active', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(2, 'owner@cinemaexpress.id', '$2y$10$FZkG7PIECpZ0qp7WNc4e8.XFvysUOm1iZch1M4K1Bid52GsxAbtV2', 'Cinema Owner', NULL, NULL, 'active', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(3, 'customer@test.com', '$2y$10$oMq8UkuKxvB0NnTiO.HfL.ongceW/urSMp54e5WaE4.siXR8Q2LFK', 'Test Customer', NULL, NULL, 'active', '2026-06-16 06:02:11', '2026-06-16 06:02:11', NULL),
(4, 'cashier@cinemaexpress.id', '$2y$10$p1YOUjRYljz3Gs217D7Mh.HkJ33cNEouMUWl9XIO4jZFD.diz9gkO', 'Cashier Staff', NULL, NULL, 'active', '2026-06-16 13:15:58', '2026-06-16 13:15:58', NULL),
(5, 'manager@cinemaexpress.id', '$2y$10$p1YOUjRYljz3Gs217D7Mh.HkJ33cNEouMUWl9XIO4jZFD.diz9gkO', 'Branch Manager', NULL, NULL, 'active', '2026-06-16 13:15:58', '2026-06-16 13:15:58', NULL);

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
(3, 3, 1, NULL, NULL, NULL),
(4, 4, 2, NULL, NULL, NULL),
(5, 5, 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('percentage','nominal') NOT NULL DEFAULT 'nominal',
  `discount_value` decimal(10,2) NOT NULL,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `min_purchase` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_schedule_id_foreign` (`schedule_id`),
  ADD KEY `fk_bookings_voucher` (`voucher_id`);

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
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_usages_booking_id_foreign` (`booking_id`),
  ADD KEY `voucher_usages_voucher_id_foreign` (`voucher_id`),
  ADD KEY `voucher_usages_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `membership_levels`
--
ALTER TABLE `membership_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `studios`
--
ALTER TABLE `studios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
-- Constraints for dumped tables
--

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
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_voucher` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL;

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
-- Constraints for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `movie_genres_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD CONSTRAINT `voucher_usages_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `voucher_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `voucher_usages_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
