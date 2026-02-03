-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2026 at 08:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `module` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'export_database', NULL, 'Database exported: backup_2026-02-01_01-55-01.sql', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-01-31 18:55:01', '2026-01-31 18:55:01'),
(2, 1, 'import_database', NULL, 'Database imported: backup_2026-02-01_12-53-56.sql', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 05:54:20', '2026-02-01 05:54:20'),
(3, 1, 'import', 'system', 'Imported database', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 05:54:20', '2026-02-01 05:54:20'),
(4, 1, 'save_settings', NULL, 'Settings saved to config file', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:06:22', '2026-02-01 06:06:22'),
(5, 1, 'update_settings', NULL, 'System settings updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:06:22', '2026-02-01 06:06:22'),
(6, 1, 'POST', 'system', 'Updated system settings', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:06:22', '2026-02-01 06:06:22'),
(7, 1, 'update_menu_access', NULL, 'Menu access permissions updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:11:50', '2026-02-01 06:11:50'),
(8, 1, 'POST', 'system', 'Performed POST action', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:11:50', '2026-02-01 06:11:50'),
(9, 2, 'update_menu_access', NULL, 'Menu access permissions updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:13:12', '2026-02-01 06:13:12'),
(10, 2, 'POST', 'system', 'Performed POST action', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:13:12', '2026-02-01 06:13:12'),
(11, 2, 'update_menu_access', NULL, 'Menu access permissions updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:13:19', '2026-02-01 06:13:19'),
(12, 2, 'POST', 'system', 'Performed POST action', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:13:19', '2026-02-01 06:13:19'),
(13, 2, 'save_settings', NULL, 'Settings saved to config file', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:20:28', '2026-02-01 06:20:28'),
(14, 2, 'update_settings', NULL, 'System settings updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:20:28', '2026-02-01 06:20:28'),
(15, 2, 'POST', 'system', 'Updated system settings', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:20:28', '2026-02-01 06:20:28'),
(16, 1, 'save_settings', NULL, 'Settings saved to config file', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:26', '2026-02-01 06:59:26'),
(17, 1, 'update_settings', NULL, 'System settings updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:26', '2026-02-01 06:59:26'),
(18, 1, 'POST', 'system', 'Updated system settings', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:26', '2026-02-01 06:59:26'),
(19, 1, 'save_settings', NULL, 'Settings saved to config file', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:34', '2026-02-01 06:59:34'),
(20, 1, 'update_settings', NULL, 'System settings updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:34', '2026-02-01 06:59:34'),
(21, 1, 'POST', 'system', 'Updated system settings', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 06:59:34', '2026-02-01 06:59:34'),
(22, 1, 'update_menu_access', NULL, 'Menu access permissions updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 07:00:56', '2026-02-01 07:00:56'),
(23, 1, 'POST', 'system', 'Performed POST action', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 07:00:56', '2026-02-01 07:00:56'),
(24, 1, 'update_menu_access', NULL, 'Menu access permissions updated', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 07:02:24', '2026-02-01 07:02:24'),
(25, 1, 'POST', 'system', 'Performed POST action', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-01 07:02:24', '2026-02-01 07:02:24');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Stationeryy', 'art supplies dan books', '2026-01-28 08:34:55', '2026-01-28 08:35:06', NULL),
(2, 'waa', 'a', '2026-01-28 08:35:19', '2026-01-28 08:35:25', '2026-01-28 08:35:25'),
(3, 'minuman', 'minum', '2026-02-01 06:43:24', '2026-02-01 06:43:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `custom_menus`
--

CREATE TABLE `custom_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_key` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `route` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_accesses`
--

CREATE TABLE `menu_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `has_access` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_accesses`
--

INSERT INTO `menu_accesses` (`id`, `role_name`, `menu_name`, `has_access`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'dashboard', 1, '2026-01-31 17:30:21', '2026-01-31 18:16:28'),
(2, 'admin', 'pos', 0, '2026-01-31 17:30:21', '2026-01-31 18:14:39'),
(3, 'admin', 'gudang_lihat', 1, '2026-01-31 17:30:21', '2026-01-31 17:30:21'),
(4, 'admin', 'gudang_kelola', 1, '2026-01-31 17:30:21', '2026-01-31 17:30:21'),
(5, 'admin', 'kategori', 1, '2026-01-31 17:30:21', '2026-02-01 06:13:19'),
(6, 'admin', 'metode_pembayaran', 1, '2026-01-31 17:30:21', '2026-01-31 17:30:21'),
(7, 'admin', 'stok_masuk', 1, '2026-01-31 17:30:21', '2026-01-31 17:30:21'),
(8, 'admin', 'riwayat_transaksi', 1, '2026-01-31 17:30:21', '2026-01-31 17:30:21'),
(9, 'leader_kasir', 'dashboard', 1, '2026-01-31 17:30:22', '2026-02-01 07:00:56'),
(10, 'leader_kasir', 'pos', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(11, 'leader_kasir', 'gudang_lihat', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(12, 'leader_kasir', 'gudang_kelola', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(13, 'leader_kasir', 'kategori', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(14, 'leader_kasir', 'metode_pembayaran', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(15, 'leader_kasir', 'stok_masuk', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(16, 'leader_kasir', 'riwayat_transaksi', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(17, 'kasir', 'dashboard', 1, '2026-01-31 17:30:22', '2026-02-01 07:00:56'),
(18, 'kasir', 'pos', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(19, 'kasir', 'gudang_lihat', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(20, 'kasir', 'gudang_kelola', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(21, 'kasir', 'kategori', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(22, 'kasir', 'metode_pembayaran', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(23, 'kasir', 'stok_masuk', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(24, 'kasir', 'riwayat_transaksi', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(25, 'manajer', 'dashboard', 1, '2026-01-31 17:30:22', '2026-02-01 07:00:56'),
(26, 'manajer', 'pos', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(27, 'manajer', 'gudang_lihat', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(28, 'manajer', 'gudang_kelola', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(29, 'manajer', 'kategori', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(30, 'manajer', 'metode_pembayaran', 0, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(31, 'manajer', 'stok_masuk', 1, '2026-01-31 17:30:22', '2026-02-01 07:00:56'),
(32, 'manajer', 'riwayat_transaksi', 1, '2026-01-31 17:30:22', '2026-01-31 17:30:22'),
(33, 'admin', 'laporan_penjualan', 1, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(34, 'admin', 'laporan_stok', 1, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(35, 'admin', 'laporan_keuangan', 1, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(36, 'admin', 'manajemen_hak_akses', 0, '2026-01-31 17:57:26', '2026-02-01 07:00:56'),
(37, 'admin', 'pengaturan', 0, '2026-01-31 17:57:26', '2026-02-01 07:00:56'),
(38, 'admin', 'backup_restore', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(39, 'admin', 'log_activity', 1, '2026-01-31 17:57:26', '2026-01-31 18:26:12'),
(40, 'admin', 'manajemen_user', 0, '2026-01-31 17:57:26', '2026-02-01 07:02:24'),
(41, 'leader_kasir', 'laporan_penjualan', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(42, 'leader_kasir', 'laporan_stok', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(43, 'leader_kasir', 'laporan_keuangan', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(44, 'leader_kasir', 'pengaturan', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(45, 'leader_kasir', 'backup_restore', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(46, 'leader_kasir', 'log_activity', 1, '2026-01-31 17:57:26', '2026-02-01 07:00:56'),
(47, 'leader_kasir', 'manajemen_user', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(48, 'leader_kasir', 'manajemen_hak_akses', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(49, 'kasir', 'laporan_penjualan', 0, '2026-01-31 17:57:26', '2026-01-31 17:57:26'),
(50, 'kasir', 'laporan_stok', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(51, 'kasir', 'laporan_keuangan', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(52, 'kasir', 'pengaturan', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(53, 'kasir', 'backup_restore', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(54, 'kasir', 'log_activity', 1, '2026-01-31 17:57:27', '2026-02-01 07:00:56'),
(55, 'kasir', 'manajemen_user', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(56, 'kasir', 'manajemen_hak_akses', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(57, 'manajer', 'laporan_penjualan', 1, '2026-01-31 17:57:27', '2026-02-01 07:00:56'),
(58, 'manajer', 'laporan_stok', 1, '2026-01-31 17:57:27', '2026-02-01 07:00:56'),
(59, 'manajer', 'laporan_keuangan', 1, '2026-01-31 17:57:27', '2026-02-01 07:00:56'),
(60, 'manajer', 'pengaturan', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(61, 'manajer', 'backup_restore', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(62, 'manajer', 'log_activity', 1, '2026-01-31 17:57:27', '2026-02-01 07:00:56'),
(63, 'manajer', 'manajemen_user', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27'),
(64, 'manajer', 'manajemen_hak_akses', 0, '2026-01-31 17:57:27', '2026-01-31 17:57:27');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_01_22_023848_create_transactions_table', 1),
(3, '2026_01_22_101249_create_expenses_table', 1),
(4, '2026_01_26_125548_create_settings_table', 1),
(5, '2026_01_27_000100_create_categories_table', 1),
(6, '2026_01_27_000200_create_payment_methods_table', 1),
(7, '2026_01_27_140741_create_menu_accesses_table', 1),
(8, '2026_01_27_140744_create_activity_logs_table', 1),
(9, '2026_01_27_145043_create_role_permissions_table', 1),
(10, '2026_01_28_130743_create_products_table', 1),
(11, '2026_01_28_130841_create_transaction_items_table', 1),
(12, '2026_01_28_130936_create_stock_movements_table', 1),
(13, '2026_01_28_131120_add_soft_deletes_to_tables', 1),
(14, '2026_01_28_140000_add_soft_deletes_to_categories_and_payment_methods', 2),
(15, '2026_01_28_150000_add_photo_and_update_role_to_users_table', 3),
(16, '2026_01_28_180735_create_cache_table', 4),
(17, '2026_01_29_035535_add_is_active_to_users_table', 5),
(18, '2024_01_01_000001_create_custom_menus_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `code`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BCAA', '121311', 1, '2026-01-28 08:43:32', '2026-01-28 08:43:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `barcode` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `buy_price` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `barcode`, `description`, `price`, `buy_price`, `stock`, `image`, `category_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'A5 Binder Notebook', '1701010010004', 'Artist books', 40000, 23000, 27, 'uploads/products/1769610532.jpg', NULL, '2026-01-28 07:28:52', '2026-02-01 06:57:39', NULL),
(2, 'Snowman drawing pen', '4970129028512', 'pena', 23000, 12000, 10, 'uploads/products/1769629328.jpg', 1, '2026-01-28 19:42:08', '2026-01-28 19:53:22', NULL),
(3, 'sanford water', '8886008101053', 'minuman', 8, 5, 5, 'uploads/products/1769928516.png', 3, '2026-02-01 06:48:36', '2026-02-01 06:48:36', NULL),
(5, 'produk', '12121313', 'sdewfef', 32000, 24000, 43, 'uploads/products/1769928732.png', 3, '2026-02-01 06:52:12', '2026-02-01 06:52:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7ohkaqf5BtpRIx1xo9hiHIlFVPB6QhYsI1Sj03MU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiem8xNXNhQnlmR2t5TktpNG1xVkVxd1huZDhScW5iS0JNTFA4SnNTViI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3RyYW5zYWN0aW9uLWhpc3RvcnkiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769616998),
('eldSOM8uYPI3GJS58juEitMdxrZKryFwHYcYRGOD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaGIyeE5LVWsyb1E5bFdER0JDbXpJR2FDUW9oZ3R1a0loblAyM2xUOSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2thc2lyIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769617926),
('IhTO1aLPsWFU8DzDij5LE0uBYJz522SB4pMhGOp9', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNDVseVlZNklPQVF4bTJOdFZNaWFsZ2RxNHZmcmhzUmFmRG5oUG5uTiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYXNpciI7czo1OiJyb3V0ZSI7czoxMToia2FzaXIuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1769624379),
('NuJIY3pbAN0s3XeT6QaE4edSbJiODL7TJcagQAyC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYVd3NmxNc0ozYWc1N2ZUQVF6SDNsNHhRWTlxZGFCNUl2S0J4RFB1ciI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2thc2lyIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769616994),
('rpwWZaDlDJdgyRRDdp5xmEn3dcNIwFLgGKATwc5r', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoia0RIWUNiWnNiWnQ0UkJZYnF4M00zUW4wZWJwWWRYRk9lVURMaE0zdyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769623077),
('SBtUg0dXyru4rEeREkpfDyMyoISmdRTRVgTPstcF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM01xOVZ6MHppTWJ1WFlST0VNM2ZMaXRvbnRjNVhLZExHNTE0endMMSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769621389),
('VgiDN8cEnk4KJ3rCLWF4T18tHpTzp1LeE41As7Gt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUW5BR0tXVWlubXpibDBRVFJzVHY1dWhLZDFjSGNnR0xRQ2FhellEbiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3Byb2R1Y3RzIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769617922),
('zC42pnKuAwTapJU5giFlVxvymv3fCE70lKZSnzvW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVFGMGxYcTFKV3lGcEpqTHBmN0N5eGU3QTdWQ3hmT1RpMDVsT0xGMyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769621389),
('zkqlPSCkSnSvvNMcB38ckhiYD7wD49IV9RZlzOWn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRFNvQkZLejZrQkRjenJQRmtLSDliRURyMHlDZlZWeDFTTU5RZXZhQSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3Byb2R1Y3RzIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769618368);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `app_name` varchar(255) NOT NULL DEFAULT 'POS Application',
  `app_logo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `app_name`, `app_logo`, `address`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'POS System', 'logo.png', '123 Main St', '123-456-7890', '2026-01-28 06:20:40', '2026-01-28 06:20:40');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `type`, `quantity`, `reference_type`, `reference_id`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 'in', 5, 'manual', 1, 'aa', '2026-01-28 09:07:47', '2026-01-28 09:07:47'),
(2, 1, 'in', 2, 'bulk', 1, 'aa', '2026-01-28 09:08:06', '2026-01-28 09:08:06'),
(3, 1, 'in', 1, 'bulk', 1, 'a', '2026-01-28 19:24:44', '2026-01-28 19:24:44'),
(4, 1, 'in', 3, 'manual', 1, 'w', '2026-02-01 06:55:46', '2026-02-01 06:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_code` varchar(255) NOT NULL,
  `total_amount` int(11) NOT NULL,
  `pay_amount` int(11) NOT NULL,
  `change_amount` int(11) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_code`, `total_amount`, `pay_amount`, `change_amount`, `payment_method`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'TRX202601280001', 40000, 50000, 10000, 'BCAA', '2026-01-28 12:10:30', '2026-01-28 12:10:30', NULL),
(2, 'TRX202601280002', 120000, 300000, 180000, 'BCAA', '2026-01-28 12:17:09', '2026-01-28 12:17:09', NULL),
(3, 'TRX202601280003', 80000, 80000, 0, 'BCAA', '2026-01-28 12:18:56', '2026-01-28 12:18:56', NULL),
(4, 'TRX202601290004', 46000, 47000, 1000, 'BCAA', '2026-01-28 19:53:22', '2026-01-28 19:53:22', NULL),
(5, 'TRX202602010005', 40000, 340000, 300000, 'BCAA', '2026-02-01 06:57:39', '2026-02-01 06:57:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `buy_price` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `quantity`, `price`, `buy_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 40000, 23000, 40000, '2026-01-28 12:10:30', '2026-01-28 12:10:30'),
(2, 2, 1, 3, 40000, 23000, 120000, '2026-01-28 12:17:09', '2026-01-28 12:17:09'),
(3, 3, 1, 2, 40000, 23000, 80000, '2026-01-28 12:18:56', '2026-01-28 12:18:56'),
(4, 4, 2, 2, 23000, 12000, 46000, '2026-01-28 19:53:22', '2026-01-28 19:53:22'),
(5, 5, 1, 1, 40000, 23000, 40000, '2026-02-01 06:57:39', '2026-02-01 06:57:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','leader_kasir','kasir','manajer') NOT NULL DEFAULT 'kasir',
  `photo` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `photo`, `permissions`, `is_active`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Superadmin', 'superadmin@pos.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'superadmin', 'uploads/users/1769628321_Art trade again with mah friend 😋✨. . .  arttrade  art  digitalart  ibispaintx.png', NULL, 1, 'o6HNsw3U4sr3TTrLHvhmTRelzKh4nLth8PVDQKEgSsKFSMvQ0gC2hSzRFWNu', '2026-01-28 06:20:39', '2026-01-28 19:25:21', NULL),
(2, 'Admin', 'admin@pos.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'admin', 'uploads/users/1769628312_87a005e0-f7d6-4690-81a8-4f0a808811d8.jpg', NULL, 1, NULL, '2026-01-28 06:20:39', '2026-01-28 19:25:12', NULL),
(3, 'Leader Kasir', 'leader@pos.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'leader_kasir', NULL, NULL, 1, NULL, '2026-01-28 06:20:39', '2026-01-28 06:20:39', NULL),
(4, 'Kasir', 'kasir@pos.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'kasir', NULL, NULL, 1, NULL, '2026-01-28 06:20:40', '2026-01-28 06:20:40', NULL),
(5, 'Manajer', 'manajer@pos.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'manajer', NULL, NULL, 1, NULL, '2026-01-28 06:20:40', '2026-01-28 06:20:40', NULL),
(6, 'AAAAA', 'aaaa@gmail.com', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 'kasir', 'uploads/users/1769929333_50.jpg', NULL, 1, NULL, '2026-02-01 07:02:13', '2026-02-01 07:02:13', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `custom_menus`
--
ALTER TABLE `custom_menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `custom_menus_menu_key_unique` (`menu_key`),
  ADD KEY `custom_menus_menu_key_index` (`menu_key`),
  ADD KEY `custom_menus_is_active_index` (`is_active`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menu_accesses_role_name_menu_name_unique` (`role_name`,`menu_name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_name_unique` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_barcode_unique` (`barcode`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_name_unique` (`role_name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_product_id_foreign` (`product_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_transaction_code_unique` (`transaction_code`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_items_transaction_id_foreign` (`transaction_id`),
  ADD KEY `transaction_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `custom_menus`
--
ALTER TABLE `custom_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
