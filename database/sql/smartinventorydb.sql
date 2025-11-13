-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 13, 2025 at 01:50 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smartinventorydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `opening_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `is_deleted`, `opening_balance`, `created_at`, `updated_at`, `deleted_at`) VALUES
(7, 'Raw Material', 0, '200.00', '2025-11-12 11:13:15', '2025-11-13 06:00:40', NULL),
(8, 'Finished Goods', 0, '300.00', '2025-11-12 11:13:15', '2025-11-13 06:00:32', NULL),
(9, 'Machine Parts', 0, '100.00', '2025-11-12 11:13:15', '2025-11-12 11:13:15', NULL),
(10, 'Electrical Items1', 0, '245.00', '2025-11-12 11:13:15', '2025-11-13 06:40:45', NULL),
(11, 'Paper', 0, '199.00', '2025-11-12 11:13:15', '2025-11-13 06:01:07', NULL),
(13, 'new tissue', 0, '699.00', '2025-11-12 08:46:28', '2025-11-12 08:46:28', NULL),
(14, 'new category', 0, '0.00', '2025-11-13 06:40:57', '2025-11-13 06:40:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `internal_material_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `opening_balance` decimal(12,2) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `internal_material_id`, `category_id`, `name`, `opening_balance`, `is_deleted`, `deleted_at`, `created_at`, `updated_at`) VALUES
(13, 'MAT-000013', 7, 'Iron Rod', '999.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-13 06:40:05'),
(14, 'MAT-000014', 7, 'Steel Plate', '250.00', 0, '2025-11-13 06:09:08', '2025-11-12 11:16:38', '2025-11-13 06:09:08'),
(15, 'MAT-000015', 7, 'Copper Wire', '100.00', 0, '2025-11-13 06:17:28', '2025-11-12 11:16:38', '2025-11-13 06:17:28'),
(16, 'MAT-000016', 8, 'Soap Box', '155.00', 0, '2025-11-13 06:23:03', '2025-11-12 11:16:38', '2025-11-13 06:23:03'),
(17, 'MAT-000017', 8, 'Toothpaste', '90.00', 0, '2025-11-13 06:23:12', '2025-11-12 11:16:38', '2025-11-13 06:23:12'),
(18, 'MAT-000018', 9, 'Gear Shaft', '80.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-12 11:16:38'),
(19, 'MAT-000019', 9, 'Bearing', '40.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-12 11:16:38'),
(20, 'MAT-000020', 10, 'LED Light', '200.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-13 06:40:45'),
(21, 'MAT-000021', 10, 'Switch Board', '150.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-13 06:40:45'),
(22, 'MAT-000022', 11, 'Sodium Chloride', '300.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-13 06:01:06'),
(23, 'MAT-000023', 11, 'Hydrochloric Acid', '80.00', 0, NULL, '2025-11-12 11:16:38', '2025-11-13 06:01:06'),
(24, 'MAT-022', 13, 'tissue 12', '699.00', 0, NULL, '2025-11-12 14:11:24', '2025-11-12 14:11:24'),
(25, 'MAT-025', 9, 'New item', '300.00', 0, NULL, '2025-11-12 14:15:57', '2025-11-12 14:15:57'),
(26, 'MAT-026', 13, 'tis', '400.00', 0, NULL, '2025-11-13 06:24:46', '2025-11-13 06:24:46');

-- --------------------------------------------------------

--
-- Table structure for table `material_transactions`
--

CREATE TABLE `material_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `internal_inward_id` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_date` date DEFAULT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `material_transactions`
--

INSERT INTO `material_transactions` (`id`, `internal_inward_id`, `material_id`, `transaction_date`, `quantity`, `created_at`, `updated_at`) VALUES
(16, 'TXN-000016', 13, '2025-11-09', '20.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(17, 'TXN-000017', 13, '2025-11-11', '-5.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(18, 'TXN-000018', 14, '2025-11-02', '30.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(19, 'TXN-000019', 14, '2025-11-07', '-15.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(20, 'TXN-000020', 15, '2025-11-05', '10.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(21, 'TXN-000021', 15, '2025-11-10', '-2.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(22, 'TXN-000022', 16, '2025-11-06', '15.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(23, 'TXN-000023', 17, '2025-11-08', '-10.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(24, 'TXN-000024', 18, '2025-11-10', '25.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(25, 'TXN-000025', 19, '2025-11-04', '-8.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(26, 'TXN-000026', 20, '2025-11-03', '40.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(27, 'TXN-000027', 21, '2025-11-10', '-12.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(28, 'TXN-000028', 22, '2025-11-11', '60.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(29, 'TXN-000029', 23, '2025-11-09', '-20.00', '2025-11-12 11:18:59', '2025-11-12 11:18:59'),
(30, 'TXN-000030', 20, '2025-11-21', '12.00', '2025-11-12 08:16:00', '2025-11-12 08:16:00'),
(31, 'TXN-000031', 17, '2025-11-30', '99.00', '2025-11-12 08:29:52', '2025-11-12 08:29:52'),
(32, 'TXN-000032', 21, '2025-11-12', '21.00', '2025-11-12 14:15:28', '2025-11-12 14:15:28'),
(33, 'TXN-000033', 13, '2025-11-12', '1.00', '2025-11-12 14:17:57', '2025-11-12 14:17:57'),
(34, 'TXN-000034', 26, '2025-11-13', '20.00', '2025-11-13 06:26:34', '2025-11-13 06:26:34'),
(35, 'TXN-000035', 20, '2025-11-13', '-20.00', '2025-11-13 06:41:32', '2025-11-13 06:41:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_11_12_100929_create_categories_table', 1),
(6, '2025_11_12_100929_create_materials_table', 1),
(8, '2025_11_12_144306_add_opening_balance_to_categories_table', 2),
(9, '2025_11_12_155354_add_soft_delete_to_categories_table', 3),
(10, '2025_11_12_155456_update_materials_table_add_internal_id_and_softdelete', 4),
(14, '2025_11_12_100929_create_transactions_table', 5),
(15, '2025_11_12_172659_update_material_transactions_add_internal_id_and_fix_fk', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_category_id_name_unique` (`category_id`,`name`),
  ADD UNIQUE KEY `materials_category_id_name_deleted_at_unique` (`category_id`,`name`,`deleted_at`);

--
-- Indexes for table `material_transactions`
--
ALTER TABLE `material_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `material_transactions_material_id_foreign` (`material_id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `material_transactions`
--
ALTER TABLE `material_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `materials_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `material_transactions`
--
ALTER TABLE `material_transactions`
  ADD CONSTRAINT `material_transactions_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `transactions_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
