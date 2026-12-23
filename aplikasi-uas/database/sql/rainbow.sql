-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for rainbow
CREATE DATABASE IF NOT EXISTS `rainbow` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `rainbow`;

-- Dumping structure for table rainbow.barang
CREATE TABLE IF NOT EXISTS `barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `alamat_gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status_po` enum('pre_order','non_pre_order') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non_pre_order',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.barang: ~5 rows (approximately)
INSERT INTO `barang` (`id`, `nama`, `harga_beli`, `harga_jual`, `alamat_gambar`, `deskripsi`, `status_po`, `created_at`, `updated_at`) VALUES
	(1, 'Rainbow Swiss Roll', 25000.00, 45000.00, 'barang/8zP7vy9qQTzUifXgU3GwXhfyDIRBSYY22byHCJyC.jpg', 'Rainbow ukuran besar, cocok untuk gift', 'pre_order', '2026-12-16 14:49:54', '2026-12-20 08:07:44'),
	(2, 'Mile Crepes Rainbow', 28000.00, 50000.00, 'barang/9O42cW9Sk25CZhEX7LF9LUC6IW2DljnzJtlgtYc8.jpg', 'Krim keju manis mellow', 'pre_order', '2026-12-16 14:49:54', '2026-12-20 08:17:46'),
	(3, 'Rainbow Roll Keju', 30000.00, 52000.00, 'barang/65Mwz2H6M0mnScsO6T6ApI88eQe15QVSxihvdypx.jpg', 'Perpaduan krim keju gurih-manis dengan taburan parutan keju cheddar melimpah di bagian dalam dan atas.', 'pre_order', '2026-12-16 14:49:54', '2026-12-20 18:45:36'),
	(5, 'Rainbow Donuts', 38000.00, 65000.00, 'barang/rUFDOTrhDNR7tBNmKUxpa2rkkFFtdGDyvskjGQ2N.jpg', 'Satu kotak berisi empat donuts ukuran mini dengan empat varian rasa pilihan dalam satu kloter PO.', 'pre_order', '2026-12-16 14:49:54', '2026-12-20 08:14:07'),
	(7, 'Roll Cake Starwbery', 12000.00, 15000.00, 'barang/8l4EcsA9ZKEgAM8KM4SR8O7eWihbIa3pO3Zzpgjl.png', 'enak', 'pre_order', '2026-12-16 15:15:36', '2026-12-16 15:15:36');

-- Dumping structure for table rainbow.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.cache: ~0 rows (approximately)

-- Dumping structure for table rainbow.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.cache_locks: ~0 rows (approximately)

-- Dumping structure for table rainbow.detail_transaksi
CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_transaksi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_barang` bigint unsigned NOT NULL,
  `qty` int NOT NULL,
  `subtotal_harga` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_transaksi_id_transaksi_foreign` (`id_transaksi`),
  KEY `detail_transaksi_id_barang_foreign` (`id_barang`),
  CONSTRAINT `detail_transaksi_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `detail_transaksi_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.detail_transaksi: ~23 rows (approximately)
INSERT INTO `detail_transaksi` (`id`, `id_transaksi`, `id_barang`, `qty`, `subtotal_harga`, `created_at`, `updated_at`) VALUES
	('DTL-0WSJFIX6', 'TRX-20261217061429-EXJ', 3, 1, 52000.00, '2026-12-16 23:14:29', '2026-12-16 23:14:29'),
	('DTL-5LWJD54F', 'TRX-20261219204643-3XO', 3, 1, 52000.00, '2026-12-19 13:46:43', '2026-12-19 13:46:43'),
	('DTL-6X0NLH8Z', 'TRX-20261216220144-960', 2, 1, 50000.00, '2026-12-16 15:01:44', '2026-12-16 15:01:44'),
	('DTL-DJXCGN39', 'TRX-20261216220329-0SS', 5, 1, 65000.00, '2026-12-16 15:03:29', '2026-12-16 15:03:29'),
	('DTL-EMEAWFZY', 'TRX-20261217061635-8VI', 5, 1, 65000.00, '2026-12-16 23:16:35', '2026-12-16 23:16:35'),
	('DTL-FHSRODDV', 'TRX-20261217015955-FPT', 3, 1, 52000.00, '2026-12-16 18:59:55', '2026-12-16 18:59:55'),
	('DTL-KJOT51BU', 'TRX-20261220152000-PGR', 5, 15, 975000.00, '2026-12-20 08:20:00', '2026-12-20 08:20:00'),
	('DTL-M9LDFQCF', 'TRX-20261221015901-SVE', 7, 1, 15000.00, '2026-12-20 18:59:01', '2026-12-20 18:59:01'),
	('DTL-N6ZVLMAJ', 'TRX-20261219204643-3XO', 7, 1, 15000.00, '2026-12-19 13:46:43', '2026-12-19 13:46:43'),
	('DTL-ONFIXYKP', 'TRX-20261219205035-GGH', 5, 1, 65000.00, '2026-12-19 13:50:35', '2026-12-19 13:50:35'),
	('DTL-PBB7F2GZ', 'TRX-20261216221710-JBP', 7, 1, 15000.00, '2026-12-16 15:17:10', '2026-12-16 15:17:10'),
	('DTL-PNT13MO0', 'TRX-20261220152000-PGR', 1, 4, 180000.00, '2026-12-20 08:20:00', '2026-12-20 08:20:00'),
	('DTL-PYTJ3FSD', 'TRX-20261219205035-GGH', 2, 1, 50000.00, '2026-12-19 13:50:35', '2026-12-19 13:50:35'),
	('DTL-QAKQ2FZI', 'TRX-20261217061635-8VI', 7, 1, 15000.00, '2026-12-16 23:16:35', '2026-12-16 23:16:35'),
	('DTL-QDNHPGD5', 'TRX-20261217052239-VNC', 5, 1, 65000.00, '2026-12-16 22:22:39', '2026-12-16 22:22:39'),
	('DTL-QSEW0N3R', 'TRX-20261220151032-PSD', 3, 1, 52000.00, '2026-12-20 08:10:32', '2026-12-20 08:10:32'),
	('DTL-R0DEND1H', 'TRX-20261221033856-SNF', 5, 1, 65000.00, '2026-12-20 20:38:56', '2026-12-20 20:38:56'),
	('DTL-R3U21AP8', 'TRX-20261219204912-F0N', 2, 1, 50000.00, '2026-12-19 13:49:12', '2026-12-19 13:49:12'),
	('DTL-TV03K6PP', 'TRX-20261217052239-VNC', 7, 1, 15000.00, '2026-12-16 22:22:39', '2026-12-16 22:22:39'),
	('DTL-V2FNBZYV', 'TRX-20261220152000-PGR', 3, 9, 468000.00, '2026-12-20 08:20:00', '2026-12-20 08:20:00'),
	('DTL-VNVDSEBX', 'TRX-20261220152000-PGR', 2, 5, 250000.00, '2026-12-20 08:20:00', '2026-12-20 08:20:00'),
	('DTL-VP4EOIGS', 'TRX-20261217061429-EXJ', 2, 1, 50000.00, '2026-12-16 23:14:29', '2026-12-16 23:14:29'),
	('DTL-WXNKDWVG', 'TRX-20261219204912-F0N', 3, 1, 52000.00, '2026-12-19 13:49:12', '2026-12-19 13:49:12'),
	('DTL-XXVOCCE8', 'TRX-20261216220329-0SS', 2, 1, 50000.00, '2026-12-16 15:03:29', '2026-12-16 15:03:29'),
	('DTL-ZA6DKYHL', 'TRX-20261221033856-SNF', 3, 1, 52000.00, '2026-12-20 20:38:56', '2026-12-20 20:38:56'),
	('DTL-ZZOMFXYR', 'TRX-20261217052408-DE5', 3, 1, 52000.00, '2026-12-16 22:24:08', '2026-12-16 22:24:08');

-- Dumping structure for table rainbow.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table rainbow.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.jobs: ~0 rows (approximately)

-- Dumping structure for table rainbow.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.job_batches: ~0 rows (approximately)

-- Dumping structure for table rainbow.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.migrations: ~7 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_16_204253_create_pengguna_table', 1),
	(5, '2026_12_16_204443_create_barang_table', 2),
	(6, '2026_12_16_204724_create_transaksi_table', 3),
	(7, '2026_12_16_205018_create_detail_transaksi_table', 4);

-- Dumping structure for table rainbow.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table rainbow.pengguna
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomer_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('pelanggan','kasir','manajer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelanggan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_nomer_telepon_unique` (`nomer_telepon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.pengguna: ~3 rows (approximately)
INSERT INTO `pengguna` (`id`, `nama`, `nomer_telepon`, `password`, `role`, `created_at`, `updated_at`) VALUES
	('USR-KSR01', 'Kasir Rainbow', '0823456789', '$2y$12$v1n0Fty9QElIYYpViyKFdO1oTlHc3QKEdsvq3xXdN4oGcibOwn7V.', 'kasir', '2026-12-16 14:22:16', '2026-12-16 14:22:16'),
	('USR-MGR01', 'Manajer Rainbow', '0812345678', '$2y$12$4pHsj9KTcH.mpj86VtxfeeNrIh4Qw6XzeDUY.RwaFnAPQEV6LL5Em', 'manajer', '2026-12-16 14:22:16', '2026-12-16 14:22:16'),
	('USR-OWKRAP', 'Ailsa', '0897654321', '$2y$12$kLApyT.skn8lDuYWsus5EejJl58c9/yRmk90pDC9592ebwoYy/0Yu', 'pelanggan', '2026-12-16 18:30:25', '2026-12-20 07:38:10'),
	('USR-PLG01', 'Pelanggan Contoh', '0834567890', '$2y$12$XU.hzgWLtLio6NrsjJ0Wd.ji.BCof8xmJU4s/IPCqAnTt8KdlLAEu', 'pelanggan', '2026-12-16 14:22:17', '2026-12-16 14:22:17'),
	('USR-VWB9C0', 'Pelanggan Offline', '085678905432', '$2y$12$A32GrqmcrDDsZyE5ovcoe.n3xv9TP4HZC1NJmbvVClb8FPB0StGnG', 'pelanggan', '2026-12-20 16:50:05', '2026-12-20 16:50:05');

-- Dumping structure for table rainbow.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.sessions: ~4 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('6sYS44wL7pkeaWB14wmziD6NneDcYb4e5LkxZXZt', NULL, '127.0.0.1', '', 'eyJfdG9rZW4iOiJRM3ZGNVdmZkN1WTBrVUVpNTY0N29xWUFXYnlHbXp6d3RsaVZsMHJEIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL3BlbGFuZ2dhblwvbWVudSJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797458033),
	('NE7fhHGPJ6xpv208FIEhwjinmlvjs0HzXUmlM57J', NULL, '127.0.0.1', '', 'eyJfdG9rZW4iOiJnc0JpcGFFTTZSTllwTklhNmxQSUpQR2Q5OXNQZVAxSldZN1FIYktrIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL3BlbGFuZ2dhblwvbWVudSJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797457999),
	('pJSi4R87fF1Vb2NgfGGSUrtRilGVJlRdSYtaP57r', NULL, '127.0.0.1', '', 'eyJfdG9rZW4iOiJVc2dXZ3M5Vk5ISmVKaDRKT3lMOXhBenJEcm1iMURCYW9JV3NIUEhHIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL21hbmFqZXJcL2Rhc2hib2FyZCJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL21hbmFqZXJcL2Rhc2hib2FyZCIsInJvdXRlIjoibWFuYWplci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797458094),
	('pSBaFmRFVTOaAXdwyAbA2x3uZp9YQodDzwSxPsPS', NULL, '127.0.0.1', '', 'eyJfdG9rZW4iOiJkSnoxam1Kb3dZMnhMU3Z5YUdQWnBmbVBEc0dwQTJHdkF1YjE4M3EwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL3BlbGFuZ2dhblwvbWVudSJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTlcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797458056),
	('xjMnWo4E6NOLOx4hjJYw6JDjZuXPWCmUkX2VsFYH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxRkN1dHhvS0NoRHVTNjFzbUZFRE5yVVZYSksyVTI3NDlPajIwZkZEIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21hbmFqZXJcL2Rhc2hib2FyZCJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3JlZ2lzdGVyIiwicm91dGUiOiJyZWdpc3RlciJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797457636);

-- Dumping structure for table rainbow.transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kasir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_pelanggan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` enum('tunai','qris') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pesanan` enum('pesanan_masuk','diproses','siap_diambil','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pesanan_masuk',
  `waktu_tanggal_transaksi` datetime NOT NULL,
  `tanggal_ambil` datetime DEFAULT NULL,
  `qty_harga` decimal(12,2) NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `kembalian` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaksi_id_kasir_foreign` (`id_kasir`),
  KEY `transaksi_id_pelanggan_foreign` (`id_pelanggan`),
  CONSTRAINT `transaksi_id_kasir_foreign` FOREIGN KEY (`id_kasir`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transaksi_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.transaksi: ~9 rows (approximately)
INSERT INTO `transaksi` (`id`, `id_kasir`, `id_pelanggan`, `metode_pembayaran`, `status_pesanan`, `waktu_tanggal_transaksi`, `tanggal_ambil`, `qty_harga`, `nominal`, `kembalian`, `created_at`, `updated_at`) VALUES
	('TRX-20261216220144-960', 'USR-KSR01', NULL, 'qris', 'diproses', '2026-12-16 22:01:44', '2026-12-17 05:01:00', 50000.00, 50000.00, 0.00, '2026-12-16 15:01:44', '2026-12-16 15:01:44'),
	('TRX-20261216220329-0SS', 'USR-KSR01', 'USR-PLG01', 'tunai', 'diproses', '2026-12-16 22:03:29', '2026-12-17 07:02:00', 115000.00, 115000.00, 0.00, '2026-12-16 15:03:29', '2026-12-16 15:07:18'),
	('TRX-20261216221710-JBP', 'USR-KSR01', 'USR-PLG01', 'tunai', 'siap_diambil', '2026-12-16 22:17:10', '2026-12-17 07:16:00', 15000.00, 15000.00, 0.00, '2026-12-16 15:17:10', '2026-12-16 18:19:38'),
	('TRX-20261217015955-FPT', 'USR-KSR01', NULL, 'tunai', 'diproses', '2026-12-17 01:59:55', '2026-12-17 08:59:00', 52000.00, 90000.00, 38000.00, '2026-12-16 18:59:55', '2026-12-16 18:59:55'),
	('TRX-20261217052239-VNC', 'USR-KSR01', 'USR-OWKRAP', 'tunai', 'selesai', '2026-12-17 05:22:39', '2026-12-18 18:24:00', 80000.00, 80000.00, 0.00, '2026-12-16 22:22:39', '2026-12-16 22:23:30'),
	('TRX-20261217052408-DE5', 'USR-KSR01', NULL, 'tunai', 'diproses', '2026-12-17 05:24:08', '2026-12-17 12:23:00', 52000.00, 80000.00, 28000.00, '2026-12-16 22:24:08', '2026-12-16 22:24:08'),
	('TRX-20261217061429-EXJ', 'USR-KSR01', NULL, 'tunai', 'diproses', '2026-12-17 06:14:29', '2026-12-17 13:13:00', 102000.00, 102000.00, 0.00, '2026-12-16 23:14:29', '2026-12-16 23:14:29'),
	('TRX-20261217061635-8VI', 'USR-KSR01', 'USR-OWKRAP', 'tunai', 'diproses', '2026-12-17 06:16:35', '2026-12-20 06:18:00', 80000.00, 80000.00, 0.00, '2026-12-16 23:16:35', '2026-12-19 13:48:43'),
	('TRX-20261219204643-3XO', 'USR-KSR01', NULL, 'tunai', 'diproses', '2026-12-19 20:46:43', '2026-12-22 03:46:00', 67000.00, 100000.00, 33000.00, '2026-12-19 13:46:43', '2026-12-19 13:46:43'),
	('TRX-20261219204912-F0N', 'USR-KSR01', NULL, 'qris', 'diproses', '2026-12-19 20:49:12', '2026-12-31 03:49:00', 102000.00, 102000.00, 0.00, '2026-12-19 13:49:12', '2026-12-19 13:49:12'),
	('TRX-20261219205035-GGH', NULL, 'USR-PLG01', 'qris', 'pesanan_masuk', '2026-12-19 20:50:35', '2026-12-20 05:50:00', 115000.00, 115000.00, 0.00, '2026-12-19 13:50:35', '2026-12-19 13:50:35'),
	('TRX-20261220151032-PSD', 'USR-KSR01', NULL, 'tunai', 'siap_diambil', '2026-12-20 15:10:32', '2026-12-20 22:10:00', 52000.00, 100000.00, 48000.00, '2026-12-20 08:10:32', '2026-12-20 08:11:14'),
	('TRX-20261220152000-PGR', 'USR-KSR01', NULL, 'tunai', 'diproses', '2026-12-20 15:20:00', '2026-12-12 22:19:00', 1873000.00, 2000000.00, 127000.00, '2026-12-20 08:20:00', '2026-12-20 08:20:00'),
	('TRX-20261221015901-SVE', NULL, 'USR-PLG01', 'qris', 'pesanan_masuk', '2026-12-21 01:59:01', '2026-12-21 10:55:00', 15000.00, 15000.00, 0.00, '2026-12-20 18:59:01', '2026-12-20 18:59:01'),
	('TRX-20261221033856-SNF', NULL, 'USR-PLG01', 'qris', 'pesanan_masuk', '2026-12-21 03:38:56', '2026-12-21 12:35:00', 117000.00, 117000.00, 0.00, '2026-12-20 20:38:56', '2026-12-20 20:38:56');

-- Dumping structure for table rainbow.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rainbow.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
