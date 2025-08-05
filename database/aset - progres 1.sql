-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2025 at 04:44 PM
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
-- Database: `visitsalesbiasa`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_consumables`
--

CREATE TABLE `barang_consumables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(15,2) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_consumables`
--

INSERT INTO `barang_consumables` (`id`, `kode`, `nama`, `kategori_id`, `brand_id`, `supplier_id`, `stok`, `harga_beli`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'BC001', 'Kertas A4 80gsm', 2, 2, 2, 500, 60000.00, 'Kertas untuk printer laser', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluars`
--

CREATE TABLE `barang_keluars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_consumable_id` bigint(20) UNSIGNED NOT NULL,
  `departemen_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_keluar` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_keluars`
--

INSERT INTO `barang_keluars` (`id`, `barang_consumable_id`, `departemen_id`, `tanggal_keluar`, `jumlah`, `keperluan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-07-25', 50, 'Cetak dokumen', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar_asets`
--

CREATE TABLE `barang_keluar_asets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_tetap_id` bigint(20) UNSIGNED NOT NULL,
  `departemen_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_keluar` date NOT NULL,
  `jam_keluar` time NOT NULL,
  `jam_kembali` time DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'dipinjam',
  `pengguna` varchar(255) DEFAULT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_keluar_asets`
--

INSERT INTO `barang_keluar_asets` (`id`, `barang_tetap_id`, `departemen_id`, `tanggal_keluar`, `jam_keluar`, `jam_kembali`, `status`, `pengguna`, `keperluan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-07-25', '08:00:00', NULL, 'dipinjam', 'Andi Wijaya', 'Presentasi', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuks`
--

CREATE TABLE `barang_masuks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_consumable_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_masuks`
--

INSERT INTO `barang_masuks` (`id`, `barang_consumable_id`, `supplier_id`, `tanggal_masuk`, `jumlah`, `harga_satuan`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2025-07-25', 200, 58000.00, 'Pengadaan awal', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `barang_tetaps`
--

CREATE TABLE `barang_tetaps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `lokasi_id` bigint(20) UNSIGNED NOT NULL,
  `kondisi_id` bigint(20) UNSIGNED NOT NULL,
  `pemilik_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `tahun_perolehan` int(11) DEFAULT NULL,
  `harga_beli` decimal(15,2) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_tetaps`
--

INSERT INTO `barang_tetaps` (`id`, `kode`, `nama`, `kategori_id`, `brand_id`, `tipe_id`, `lokasi_id`, `kondisi_id`, `pemilik_id`, `supplier_id`, `serial_number`, `warna`, `tahun_perolehan`, `harga_beli`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'AT001', 'Laptop Lenovo', 1, 1, 1, 1, 1, 1, 1, 'SN1234567890', 'Hitam', 2022, 15000000.00, 'Laptop untuk kebutuhan administrasi.', NULL, '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'HP', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Canon', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `departemens`
--

CREATE TABLE `departemens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departemens`
--

INSERT INTO `departemens` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'IT Support', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Keuangan', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `histori_stoks`
--

CREATE TABLE `histori_stoks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_consumables_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `sumber` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `waktu` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_barangs`
--

CREATE TABLE `kategori_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_barangs`
--

INSERT INTO `kategori_barangs` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Peralatan Kantor', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `kondisis`
--

CREATE TABLE `kondisis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kondisis`
--

INSERT INTO `kondisis` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Baik', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Rusak Ringan', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `lokasis`
--

CREATE TABLE `lokasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasis`
--

INSERT INTO `lokasis` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Gudang A', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Ruang Server', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `status` enum('aktif','cuti','lulus') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswas`
--

INSERT INTO `mahasiswas` (`id`, `nim`, `nama`, `status`, `created_at`, `updated_at`) VALUES
(1, '1234567890', 'Andi Wijaya', 'aktif', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_07_16_075101_create_brands_table', 1),
(6, '2025_07_16_080206_create_suppliers_table', 1),
(7, '2025_07_16_081258_create_kategori_barangs_table', 1),
(8, '2025_07_16_081635_create_lokasis_table', 1),
(9, '2025_07_16_081943_create_kondisis_table', 1),
(10, '2025_07_16_082301_create_tipe_barangs_table', 1),
(11, '2025_07_16_082742_create_departemens_table', 1),
(12, '2025_07_16_083112_create_pemilik_asets_table', 1),
(13, '2025_07_16_154006_create_barang_tetaps_table', 1),
(14, '2025_07_16_184228_create_barang_consumables_table', 1),
(15, '2025_07_16_190421_create_barang_masuks_table', 1),
(16, '2025_07_16_192016_create_barang_keluars_table', 1),
(17, '2025_07_16_202606_create_barang_keluar_asets_table', 1),
(18, '2025_07_16_203855_create_perawatans_table', 1),
(19, '2025_07_16_204643_create_mahasiswas_table', 1),
(20, '2025_07_16_205417_create_histori_stoks_table', 1),
(21, '2025_07_16_221220_create_permission_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `pemilik_asets`
--

CREATE TABLE `pemilik_asets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemilik_asets`
--

INSERT INTO `pemilik_asets` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Universitas X', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Fakultas Teknik', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `perawatans`
--

CREATE TABLE `perawatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_tetap_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `deskripsi_kerusakan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'perbaikan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perawatans`
--

INSERT INTO `perawatans` (`id`, `barang_tetap_id`, `tanggal_masuk`, `tanggal_selesai`, `deskripsi_kerusakan`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-07-25', NULL, 'Laptop tidak bisa menyala', 'perbaikan', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, 'PT. Teknologi Jaya', '08123456789', 'info@tekjaya.com', 'Jl. Merdeka No. 12', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'PT. Paperindo', NULL, NULL, NULL, '2025-07-25 07:43:59', '2025-07-25 07:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `tipe_barangs`
--

CREATE TABLE `tipe_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tipe_barangs`
--

INSERT INTO `tipe_barangs` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Laptop', '2025-07-25 07:43:59', '2025-07-25 07:43:59'),
(2, 'Printer', '2025-07-25 07:43:59', '2025-07-25 07:43:59');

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Utama', 'admin@gmail.com', NULL, '$2y$12$iDQfq8T1tZk7ybwtZj9cNeQ7Rcu52Ed42oz3kV4IvoKKHxQgkyHla', NULL, '2025-07-25 07:43:58', '2025-07-25 07:43:58'),
(2, 'Staf Gudang', 'gudang@gmail.com', NULL, '$2y$12$aUi/Vn8WCR/cJyQA3Ok5EO2MAa6epXPuQf2A5g86CzIlvvxR8NiJq', NULL, '2025-07-25 07:43:59', '2025-07-25 07:43:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_consumables`
--
ALTER TABLE `barang_consumables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_consumables_kode_unique` (`kode`),
  ADD KEY `barang_consumables_kategori_id_foreign` (`kategori_id`),
  ADD KEY `barang_consumables_brand_id_foreign` (`brand_id`),
  ADD KEY `barang_consumables_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_keluars_barang_consumable_id_foreign` (`barang_consumable_id`),
  ADD KEY `barang_keluars_departemen_id_foreign` (`departemen_id`);

--
-- Indexes for table `barang_keluar_asets`
--
ALTER TABLE `barang_keluar_asets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_keluar_asets_barang_tetap_id_foreign` (`barang_tetap_id`),
  ADD KEY `barang_keluar_asets_departemen_id_foreign` (`departemen_id`);

--
-- Indexes for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_masuks_barang_consumable_id_foreign` (`barang_consumable_id`),
  ADD KEY `barang_masuks_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `barang_tetaps`
--
ALTER TABLE `barang_tetaps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_tetaps_kode_unique` (`kode`),
  ADD KEY `barang_tetaps_kategori_id_foreign` (`kategori_id`),
  ADD KEY `barang_tetaps_brand_id_foreign` (`brand_id`),
  ADD KEY `barang_tetaps_tipe_id_foreign` (`tipe_id`),
  ADD KEY `barang_tetaps_lokasi_id_foreign` (`lokasi_id`),
  ADD KEY `barang_tetaps_kondisi_id_foreign` (`kondisi_id`),
  ADD KEY `barang_tetaps_pemilik_id_foreign` (`pemilik_id`),
  ADD KEY `barang_tetaps_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departemens`
--
ALTER TABLE `departemens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `histori_stoks`
--
ALTER TABLE `histori_stoks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `histori_stoks_barang_consumables_id_foreign` (`barang_consumables_id`);

--
-- Indexes for table `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kondisis`
--
ALTER TABLE `kondisis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasis`
--
ALTER TABLE `lokasis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahasiswas_nim_unique` (`nim`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemilik_asets`
--
ALTER TABLE `pemilik_asets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perawatans`
--
ALTER TABLE `perawatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `perawatans_barang_tetap_id_foreign` (`barang_tetap_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tipe_barangs`
--
ALTER TABLE `tipe_barangs`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `barang_consumables`
--
ALTER TABLE `barang_consumables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang_keluar_asets`
--
ALTER TABLE `barang_keluar_asets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang_tetaps`
--
ALTER TABLE `barang_tetaps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `departemens`
--
ALTER TABLE `departemens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histori_stoks`
--
ALTER TABLE `histori_stoks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kondisis`
--
ALTER TABLE `kondisis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lokasis`
--
ALTER TABLE `lokasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pemilik_asets`
--
ALTER TABLE `pemilik_asets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `perawatans`
--
ALTER TABLE `perawatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tipe_barangs`
--
ALTER TABLE `tipe_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_consumables`
--
ALTER TABLE `barang_consumables`
  ADD CONSTRAINT `barang_consumables_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_consumables_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_barangs` (`id`),
  ADD CONSTRAINT `barang_consumables_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  ADD CONSTRAINT `barang_keluars_barang_consumable_id_foreign` FOREIGN KEY (`barang_consumable_id`) REFERENCES `barang_consumables` (`id`),
  ADD CONSTRAINT `barang_keluars_departemen_id_foreign` FOREIGN KEY (`departemen_id`) REFERENCES `departemens` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barang_keluar_asets`
--
ALTER TABLE `barang_keluar_asets`
  ADD CONSTRAINT `barang_keluar_asets_barang_tetap_id_foreign` FOREIGN KEY (`barang_tetap_id`) REFERENCES `barang_tetaps` (`id`),
  ADD CONSTRAINT `barang_keluar_asets_departemen_id_foreign` FOREIGN KEY (`departemen_id`) REFERENCES `departemens` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  ADD CONSTRAINT `barang_masuks_barang_consumable_id_foreign` FOREIGN KEY (`barang_consumable_id`) REFERENCES `barang_consumables` (`id`),
  ADD CONSTRAINT `barang_masuks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barang_tetaps`
--
ALTER TABLE `barang_tetaps`
  ADD CONSTRAINT `barang_tetaps_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_tetaps_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_barangs` (`id`),
  ADD CONSTRAINT `barang_tetaps_kondisi_id_foreign` FOREIGN KEY (`kondisi_id`) REFERENCES `kondisis` (`id`),
  ADD CONSTRAINT `barang_tetaps_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasis` (`id`),
  ADD CONSTRAINT `barang_tetaps_pemilik_id_foreign` FOREIGN KEY (`pemilik_id`) REFERENCES `pemilik_asets` (`id`),
  ADD CONSTRAINT `barang_tetaps_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_tetaps_tipe_id_foreign` FOREIGN KEY (`tipe_id`) REFERENCES `tipe_barangs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `histori_stoks`
--
ALTER TABLE `histori_stoks`
  ADD CONSTRAINT `histori_stoks_barang_consumables_id_foreign` FOREIGN KEY (`barang_consumables_id`) REFERENCES `barang_consumables` (`id`);

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `perawatans`
--
ALTER TABLE `perawatans`
  ADD CONSTRAINT `perawatans_barang_tetap_id_foreign` FOREIGN KEY (`barang_tetap_id`) REFERENCES `barang_tetaps` (`id`);

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
