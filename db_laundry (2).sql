-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2026 pada 16.54
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_laundry`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `address`, `points`, `created_at`, `updated_at`) VALUES
(1, 'yunita', '081325631300', 'pml', 0, '2026-12-11 20:55:01', '2026-12-11 20:55:01'),
(3, 'rahma', '081222805623', 'cpdy', 0, '2026-12-11 20:58:09', '2026-12-11 20:58:09'),
(4, 'eca', '083120260534', 'cpd', 0, '2026-12-11 21:09:30', '2026-12-11 21:09:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer_points`
--

CREATE TABLE `customer_points` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `saldo_poin` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customer_points`
--

INSERT INTO `customer_points` (`id`, `user_id`, `saldo_poin`, `created_at`, `updated_at`) VALUES
(1, 5, 10, '2026-12-11 20:55:01', '2026-12-11 20:55:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `fabric_tips`
--

CREATE TABLE `fabric_tips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `jenis_kain` varchar(80) NOT NULL,
  `isi_tips` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `financial_transactions`
--

CREATE TABLE `financial_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipe` enum('pemasukan','pengeluaran') NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `metode_pembayaran` enum('qris','transfer','cash') NOT NULL DEFAULT 'cash',
  `nominal` bigint(20) NOT NULL DEFAULT 0,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `financial_transactions`
--

INSERT INTO `financial_transactions` (`id`, `tipe`, `kategori`, `metode_pembayaran`, `nominal`, `tanggal`, `keterangan`, `order_id`, `created_at`, `updated_at`) VALUES
(1, 'pemasukan', 'transaksi_laundry', 'cash', 30000, '2026-12-12', 'Order ORD-6B1CBCC325EA2 (yunita)', 5, '2026-12-11 20:55:01', '2026-12-11 20:55:01'),
(2, 'pemasukan', 'transaksi_laundry', 'cash', 125000, '2026-12-12', 'Order ORD-6B1CC639D0F61 (rahma)', 6, '2026-12-11 20:58:09', '2026-12-11 20:58:09'),
(3, 'pemasukan', 'transaksi_laundry', 'cash', 70000, '2026-12-12', 'Order ORD-6B1CC8E2AF78E (eca)', 7, '2026-12-11 21:09:30', '2026-12-11 21:09:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_item` varchar(255) NOT NULL,
  `kategori` enum('detergen','pewangi','plastik','lainnya') NOT NULL DEFAULT 'lainnya',
  `stok` decimal(10,2) NOT NULL DEFAULT 0.00,
  `satuan` varchar(20) NOT NULL DEFAULT 'pcs',
  `batas_minimum` decimal(10,2) NOT NULL DEFAULT 5.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_30_012019_create_services_table', 1),
(5, '2026_09_30_012046_create_customers_table', 1),
(6, '2026_09_30_012207_create_transactions_table', 1),
(7, '2026_09_30_012301_create_transaction_items_table', 1),
(8, '2026_09_30_051513_create_orders_table', 1),
(9, '2026_12_01_131411_add_tracking_poin_and_payment_to_orders_table', 1),
(10, '2026_12_01_131504_create_laundry_extra_tables', 1),
(11, '2026_12_10_055719_add_kode_transaksi_to_transactions_table', 2),
(12, '2026_12_10_055916_add_missing_columns_to_transactions_table', 2),
(13, '2026_12_10_061235_add_nama_layanan_to_transaction_items_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_tracking` varchar(40) DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `estimated_weight` double NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_time` varchar(255) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `poin_didapat` int(11) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'Menunggu Jemput',
  `order_type` enum('online','offline') NOT NULL DEFAULT 'online',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status_pembayaran` varchar(30) NOT NULL DEFAULT 'Belum Bayar',
  `status_antar_jemput` varchar(40) NOT NULL DEFAULT 'Menunggu Kurir',
  `poin_ditukar` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `kode_tracking`, `order_number`, `customer_name`, `customer_phone`, `address`, `service_name`, `estimated_weight`, `pickup_date`, `pickup_time`, `total_price`, `poin_didapat`, `status`, `order_type`, `created_at`, `updated_at`, `status_pembayaran`, `status_antar_jemput`, `poin_ditukar`) VALUES
(1, NULL, 'ORD-6B0EE59DCADCE', 'kipli santoso', '082123456789', 'mars', 'Bedcover / Sepatu', 2, '2026-12-01', 'Siang (11:00 - 15:00)', 50000.00, 0, 'Diproses', 'online', '2026-12-01 08:19:57', '2026-12-01 08:21:19', 'Belum Bayar', 'Menunggu Kurir', 0),
(2, NULL, 'ORD-6B0EE5C8083D0', 'yunita', '082123456789', 'kklkl', 'Cuci Komplit Reguler', 3, '2026-12-01', 'Siang (11:00 - 15:00)', 21000.00, 0, 'Menunggu Jemput', 'online', '2026-12-01 08:20:40', '2026-12-01 08:20:40', 'Belum Bayar', 'Menunggu Kurir', 0),
(3, NULL, 'ORD-6B1437CA62CEA', 'gisel', '081313311632', 'pgb', 'Cuci Komplit Reguler', 2, '2026-12-06', 'Sore (15:00 - 18:00)', 14000.00, 0, 'Menunggu Jemput', 'online', '2026-12-05 09:11:54', '2026-12-05 09:11:54', 'Belum Bayar', 'Menunggu Kurir', 0),
(4, NULL, 'ORD-6B14614151DA0', 'yunita', '081325631300', 'pml', 'Express 1 Hari', 3, '2026-12-05', 'Siang (11:00 - 15:00)', 30000.00, 0, 'Menunggu Jemput', 'online', '2026-12-05 12:08:49', '2026-12-05 12:08:49', 'Belum Bayar', 'Menunggu Kurir', 0),
(5, NULL, 'ORD-6B1CBCC325EA2', 'yunita', '081325631300', 'pml', 'Express 1 Hari', 3, '2026-12-12', 'Siang (11:00 - 15:00)', 30000.00, 0, 'Selesai', 'online', '2026-12-11 20:17:23', '2026-12-11 20:55:01', 'Belum Bayar', 'Menunggu Kurir', 0),
(6, NULL, 'ORD-6B1CC639D0F61', 'rahma', '081222805623', 'cpdy', 'Bedcover / Sepatu', 5, '2026-12-12', 'Siang (11:00 - 15:00)', 125000.00, 0, 'Selesai', 'online', '2026-12-11 20:57:45', '2026-12-11 20:58:09', 'Belum Bayar', 'Menunggu Kurir', 0),
(7, NULL, 'ORD-6B1CC8E2AF78E', 'eca', '083120260534', 'cpd', 'Cuci Komplit Reguler', 10, '2026-12-12', 'Siang (11:00 - 15:00)', 70000.00, 0, 'Selesai', 'online', '2026-12-11 21:09:06', '2026-12-11 21:09:30', 'Belum Bayar', 'Menunggu Kurir', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_trackings`
--

CREATE TABLE `order_trackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_trackings`
--

INSERT INTO `order_trackings` (`id`, `order_id`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B0EE59DCADCE) - Jadwal jemput: 2026-12-01 Siang (11:00 - 15:00)', '2026-12-01 08:19:57', '2026-12-01 08:19:57'),
(2, 2, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B0EE5C8083D0) - Jadwal jemput: 2026-12-01 Siang (11:00 - 15:00)', '2026-12-01 08:20:40', '2026-12-01 08:20:40'),
(3, 1, 'Diproses', 'Status diubah dari Menunggu Jemput menjadi Diproses', '2026-12-01 08:21:19', '2026-12-01 08:21:19'),
(4, 3, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B1437CA62CEA) - Jadwal jemput: 2026-12-06 Sore (15:00 - 18:00)', '2026-12-05 09:11:54', '2026-12-05 09:11:54'),
(5, 4, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B14614151DA0) - Jadwal jemput: 2026-12-05 Siang (11:00 - 15:00)', '2026-12-05 12:08:49', '2026-12-05 12:08:49'),
(6, 5, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B1CBCC325EA2) - Jadwal jemput: 2026-12-12 Siang (11:00 - 15:00)', '2026-12-11 20:17:23', '2026-12-11 20:17:23'),
(7, 5, 'Diproses', 'Status diubah dari Menunggu Jemput menjadi Diproses', '2026-12-11 20:54:47', '2026-12-11 20:54:47'),
(8, 5, 'Selesai', 'Status diubah dari Diproses menjadi Selesai', '2026-12-11 20:55:01', '2026-12-11 20:55:01'),
(9, 6, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B1CC639D0F61) - Jadwal jemput: 2026-12-12 Siang (11:00 - 15:00)', '2026-12-11 20:57:45', '2026-12-11 20:57:45'),
(10, 6, 'Selesai', 'Status diubah dari Menunggu Jemput menjadi Selesai', '2026-12-11 20:58:09', '2026-12-11 20:58:09'),
(11, 7, 'Menunggu Jemput', 'Pesanan masuk (ORD-6B1CC8E2AF78E) - Jadwal jemput: 2026-12-12 Siang (11:00 - 15:00)', '2026-12-11 21:09:06', '2026-12-11 21:09:06'),
(12, 7, 'Selesai', 'Status diubah dari Menunggu Jemput menjadi Selesai', '2026-12-11 21:09:30', '2026-12-11 21:09:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit` enum('kg','pcs') NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6MFnguh2e0DDFgXPdbo23kZ0PC8sY2Efdupnq7xE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiMlpvWUdSOFVSa2lpd2FxSEZOUlNRODJ0dEQ1ZVVaeXJHZXFFVXRRVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797053814),
('b0sJpLDJrrZ2vujoG92IZdxiRJtUX6986zjDJz5n', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib29QeUt6VTZWZUdpaHQ5eWM3M3B0U3RsTmV6M29XbHdZUWdzRGN3MyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJ3ZWxjb21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797263615),
('khx1XkTN13Pn0K975vtcIxEu4hSpzCerMMeC5itY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic3VVV0xURUpDTTE4V3Y5M3A2Z203OW1Id3hmNEZ6VkQ5TDExbmZ4TyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJ3ZWxjb21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797263626),
('kqHAc5jMldJpedF6afXEnvm4G8lyfV1ehyysLgml', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicWduMzE0MzdlcEc3SVByYzJnakFPdXVIT2lHdW1MSnBsRmc2M1dBayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797047048),
('uaLdG8E0KJC3dUiOGNajlCujtkwVtmTORsEZwngW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiM25xaFBiMklNSUVaQ01vdzF2c3BReFYyeWFIYkNZZUtqTnJNeVdNQiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797053817);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(50) DEFAULT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(150) DEFAULT NULL,
  `customer_phone` varchar(30) DEFAULT NULL,
  `metode_pembayaran` varchar(30) DEFAULT NULL,
  `subtotal` int(11) NOT NULL DEFAULT 0,
  `diskon` int(11) NOT NULL DEFAULT 0,
  `total_harga` int(11) NOT NULL DEFAULT 0,
  `tanggal` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('diterima','dicuci','disetrika','selesai','diambil') NOT NULL DEFAULT 'diterima',
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `total_amount` decimal(12,2) NOT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `nama_layanan` varchar(150) DEFAULT NULL,
  `qty` decimal(8,2) NOT NULL,
  `harga_satuan` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Pemilik Laundry', 'owner@freshlaundry.com', '081234567890', NULL, '$2y$12$FdOimPq60UKMepwbLnTUNOpLHR/l4sdKVns/hlnvmfQS.YoH48oou', 'owner', 'Kantor Pusat FreshLaundry', 'AFeyP3x18JBd8d2WFhngZenamoYau4W4AZ9b3yWigXu6qv2JG2qNDpTAl8tZ', '2026-12-01 07:49:59', '2026-12-11 20:10:34'),
(2, 'Siti Kasir', 'kasir@freshlaundry.com', '081298765432', NULL, '$2y$12$b5Z8Q1lM9W1hfzOt10yOdO.gHOzJu6xcCPevy19DxDRpRyxMZP2ga', 'kasir', 'Outlet Cabang Utama', NULL, '2026-12-01 07:49:59', '2026-12-11 20:10:34'),
(3, 'Ahmad Pelanggan', 'ahmad@gmail.com', '085712345678', NULL, '$2y$12$bUtjEi20tI4XTplgL74dLeH3IaBoA4uzNj4fKdGKEllnQ62d8bmoO', 'pelanggan', 'Jl. Mawar No. 12', NULL, '2026-12-01 07:49:59', '2026-12-11 20:10:34'),
(4, 'KIPLI', 'muhammadrafi@gmail.com', '081234578907', NULL, '$2y$12$15jbSMnQ5YFRL8G/wUStiu9qjgcV4vcnKbkeppb3h8HPUu6xvbt1S', 'pelanggan', NULL, NULL, '2026-12-01 08:16:14', '2026-12-01 08:16:14'),
(5, 'yunita', 'pixieehow@gmail.com', '081325631300', NULL, '$2y$12$vbzX6TJrBny11eiDSCLUMuRN48BA62KobeOMQFtPRX0fVxo2vJ8/i', 'pelanggan', NULL, NULL, '2026-12-05 12:05:38', '2026-12-05 12:05:38');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_phone_unique` (`phone`);

--
-- Indeks untuk tabel `customer_points`
--
ALTER TABLE `customer_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_points_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `fabric_tips`
--
ALTER TABLE `fabric_tips`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `financial_transactions_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD UNIQUE KEY `orders_kode_tracking_unique` (`kode_tracking`);

--
-- Indeks untuk tabel `order_trackings`
--
ALTER TABLE `order_trackings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_trackings_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_invoice_number_unique` (`invoice_number`),
  ADD KEY `transactions_customer_id_foreign` (`customer_id`),
  ADD KEY `transactions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_items_transaction_id_foreign` (`transaction_id`),
  ADD KEY `transaction_items_service_id_foreign` (`service_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `customer_points`
--
ALTER TABLE `customer_points`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `fabric_tips`
--
ALTER TABLE `fabric_tips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `financial_transactions`
--
ALTER TABLE `financial_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `order_trackings`
--
ALTER TABLE `order_trackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `customer_points`
--
ALTER TABLE `customer_points`
  ADD CONSTRAINT `customer_points_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD CONSTRAINT `financial_transactions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `order_trackings`
--
ALTER TABLE `order_trackings`
  ADD CONSTRAINT `order_trackings_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `transaction_items_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
