-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 20, 2026 at 03:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.5.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `koperasiku`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `no_anggota` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` char(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','aktif','nonaktif','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tanggal_bergabung` date DEFAULT NULL,
  `diverifikasi_oleh` bigint UNSIGNED DEFAULT NULL,
  `diverifikasi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `user_id`, `no_anggota`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `pekerjaan`, `status`, `tanggal_bergabung`, `diverifikasi_oleh`, `diverifikasi_pada`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 'AGT00001', '3238181839791060', 'Budi Santoso', 'L', 'Bukittinggi', '1994-07-14', 'Kpg. Bagas Pati No. 241, Magelang 34759, Kepri', '083193235538', 'Karyawan Swasta', 'aktif', '2026-04-03', 2, '2026-04-03 02:54:00', '2026-04-03 02:54:00', '2026-04-03 02:54:00', NULL),
(2, 4, 'AGT00002', '3251347262415900', 'Syahrini Maimunah Widiastuti M.Ak', 'P', 'Batam', '1970-12-19', 'Kpg. Bakti No. 680, Pagar Alam 46736, NTT', '086406679409', 'Pedagang', 'aktif', '2026-04-07', 2, '2026-04-07 02:20:00', '2026-04-07 02:20:00', '2026-04-07 02:20:00', NULL),
(3, 5, 'AGT00003', '3293164795532034', 'Faizah Halima Mulyani M.Ak', 'P', 'Parepare', '1970-07-22', 'Gg. Sutami No. 783, Sorong 11325, Sulut', '083409771669', 'Buruh', 'aktif', '2026-04-11', 2, '2026-04-11 02:12:00', '2026-04-11 02:12:00', '2026-04-11 02:12:00', NULL),
(4, 6, 'AGT00004', '3201134060558468', 'Caket Iswahyudi', 'L', 'Ternate', '1978-02-15', 'Dk. Aceh No. 783, Prabumulih 30243, Pabar', '080102957961', 'Wiraswasta', 'aktif', '2026-04-15', 2, '2026-04-15 08:10:00', '2026-04-15 08:10:00', '2026-04-15 08:10:00', NULL),
(5, 7, 'AGT00005', '3279954872779621', 'Zahra Ika Wahyuni', 'P', 'Mojokerto', '1976-11-18', 'Kpg. Wahidin Sudirohusodo No. 434, Administrasi Jakarta Utara 47110, Kalsel', '087368861793', 'Karyawan Swasta', 'aktif', '2026-04-19', 2, '2026-04-19 03:05:00', '2026-04-19 03:05:00', '2026-04-19 03:05:00', NULL),
(6, 8, 'AGT00006', '3272244540778948', 'Kala Mahendra', 'L', 'Kupang', '1972-11-21', 'Jr. Zamrud No. 345, Pagar Alam 75913, Sumut', '080611559291', 'Wiraswasta', 'aktif', '2026-04-23', 2, '2026-04-23 04:41:00', '2026-04-23 04:41:00', '2026-04-23 04:41:00', NULL),
(7, 9, 'AGT00007', '3224632827742164', 'Laras Melani', 'P', 'Bukittinggi', '2005-05-23', 'Gg. Salatiga No. 780, Administrasi Jakarta Pusat 21992, Maluku', '085663729237', 'PNS', 'aktif', '2026-04-27', 2, '2026-04-27 08:46:00', '2026-04-27 08:46:00', '2026-04-27 08:46:00', NULL),
(8, NULL, 'AGT00008', '3225097464263910', 'Carla Patricia Yulianti S.Sos', 'P', 'Bekasi', '1969-10-12', 'Psr. Gading No. 723, Pekalongan 73647, Kalbar', '084718606217', 'Pedagang', 'aktif', '2026-05-01', 2, '2026-05-01 04:52:00', '2026-05-01 04:52:00', '2026-05-01 04:52:00', NULL),
(9, NULL, 'AGT00009', '3278001797764225', 'Darimin Waluyo', 'L', 'Tasikmalaya', '1996-11-15', 'Jr. Labu No. 93, Tebing Tinggi 59441, NTT', '089227243157', 'Karyawan Swasta', 'aktif', '2026-05-05', 2, '2026-05-05 04:00:00', '2026-05-05 04:00:00', '2026-05-05 04:00:00', NULL),
(10, NULL, 'AGT00010', '3255823370822486', 'Kurnia Jati Tampubolon M.M.', 'L', 'Padangpanjang', '1993-04-23', 'Gg. Bahagia  No. 182, Payakumbuh 82724, Sumut', '083122493342', 'Wiraswasta', 'aktif', '2026-05-09', 2, '2026-05-09 04:22:00', '2026-05-09 04:22:00', '2026-05-09 04:22:00', NULL),
(11, NULL, 'AGT00011', '3294371914328176', 'Hafshah Pudjiastuti S.T.', 'P', 'Bontang', '1999-12-27', 'Jr. Bah Jaya No. 98, Cilegon 15358, Kalteng', '089194323129', 'Petani', 'aktif', '2026-05-13', 2, '2026-05-13 06:37:00', '2026-05-13 06:37:00', '2026-05-13 06:37:00', NULL),
(12, NULL, 'AGT00012', '3296453335226206', 'Paiman Zulkarnain', 'L', 'Sabang', '1998-12-26', 'Ds. Monginsidi No. 405, Banda Aceh 99220, Jambi', '082277454437', 'Petani', 'nonaktif', '2026-05-17', 2, '2026-05-17 04:39:00', '2026-05-17 04:39:00', '2026-10-10 04:23:00', NULL),
(13, 10, NULL, '3230883346552870', 'Gamani Lazuardi', 'L', 'Administrasi Jakarta Selatan', '1989-01-21', 'Psr. Bazuka Raya No. 117, Serang 54173, Maluku', '089439301226', 'Petani', 'pending', NULL, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00', NULL),
(14, 11, NULL, '3264558478745653', 'Clara Vivi Mardhiyah S.Pt', 'P', 'Sawahlunto', '1967-01-27', 'Jln. Pacuan Kuda No. 94, Pekanbaru 13061, Banten', '085396169935', 'Wiraswasta', 'pending', NULL, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00', NULL),
(15, 12, NULL, '3205315278981244', 'Liman Ozy Saptono', 'L', 'Blitar', '2000-08-22', 'Jln. Untung Suropati No. 510, Makassar 78968, Sulteng', '080057186063', 'Petani', 'pending', NULL, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `angsuran`
--

CREATE TABLE `angsuran` (
  `id` bigint UNSIGNED NOT NULL,
  `pinjaman_id` bigint UNSIGNED NOT NULL,
  `angsuran_ke` smallint UNSIGNED NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `pokok` decimal(15,2) NOT NULL,
  `bunga` decimal(15,2) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `status` enum('belum_bayar','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `kode_transaksi` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `denda` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_bayar` decimal(15,2) DEFAULT NULL,
  `petugas_id` bigint UNSIGNED DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `angsuran`
--

INSERT INTO `angsuran` (`id`, `pinjaman_id`, `angsuran_ke`, `jatuh_tempo`, `pokok`, `bunga`, `jumlah`, `status`, `kode_transaksi`, `tanggal_bayar`, `denda`, `total_bayar`, `petugas_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-10', '833333.00', '150000.00', '983333.00', 'lunas', 'ANG-20260610-0001', '2026-06-10', '0.00', '983333.00', 2, NULL, '2026-05-10 07:28:00', '2026-06-10 03:45:00'),
(2, 1, 2, '2026-07-10', '833333.00', '150000.00', '983333.00', 'lunas', 'ANG-20260710-0001', '2026-07-10', '0.00', '983333.00', 2, NULL, '2026-05-10 07:28:00', '2026-07-10 06:46:00'),
(3, 1, 3, '2026-08-10', '833333.00', '150000.00', '983333.00', 'lunas', 'ANG-20260807-0001', '2026-08-07', '0.00', '983333.00', 2, NULL, '2026-05-10 07:28:00', '2026-08-07 07:29:00'),
(4, 1, 4, '2026-09-10', '833333.00', '150000.00', '983333.00', 'lunas', 'ANG-20260908-0001', '2026-09-08', '0.00', '983333.00', 2, NULL, '2026-05-10 07:28:00', '2026-09-08 08:32:00'),
(5, 1, 5, '2026-10-10', '833333.00', '150000.00', '983333.00', 'lunas', 'ANG-20261007-0001', '2026-10-07', '0.00', '983333.00', 2, NULL, '2026-05-10 07:28:00', '2026-10-07 02:19:00'),
(6, 1, 6, '2026-11-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(7, 1, 7, '2026-12-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(8, 1, 8, '2027-01-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(9, 1, 9, '2027-02-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(10, 1, 10, '2027-03-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(11, 1, 11, '2027-04-10', '833333.00', '150000.00', '983333.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(12, 1, 12, '2027-05-10', '833337.00', '150000.00', '983337.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
(13, 2, 1, '2026-07-05', '500000.00', '75000.00', '575000.00', 'lunas', 'ANG-20260705-0001', '2026-07-05', '0.00', '575000.00', 2, NULL, '2026-06-05 07:30:00', '2026-07-05 06:32:00'),
(14, 2, 2, '2026-08-05', '500000.00', '75000.00', '575000.00', 'lunas', 'ANG-20260811-0001', '2026-08-11', '3450.00', '578450.00', 2, NULL, '2026-06-05 07:30:00', '2026-08-11 05:47:00'),
(15, 2, 3, '2026-09-05', '500000.00', '75000.00', '575000.00', 'lunas', 'ANG-20260904-0001', '2026-09-04', '0.00', '575000.00', 2, NULL, '2026-06-05 07:30:00', '2026-09-04 07:14:00'),
(16, 2, 4, '2026-10-05', '500000.00', '75000.00', '575000.00', 'lunas', 'ANG-20261002-0001', '2026-10-02', '0.00', '575000.00', 2, NULL, '2026-06-05 07:30:00', '2026-10-02 04:05:00'),
(17, 2, 5, '2026-11-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(18, 2, 6, '2026-12-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(19, 2, 7, '2027-01-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(20, 2, 8, '2027-02-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(21, 2, 9, '2027-03-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(22, 2, 10, '2027-04-05', '500000.00', '75000.00', '575000.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00'),
(23, 3, 1, '2026-05-25', '625000.00', '112500.00', '737500.00', 'lunas', 'ANG-20260522-0001', '2026-05-22', '0.00', '737500.00', 2, NULL, '2026-04-25 03:55:00', '2026-05-22 08:42:00'),
(24, 3, 2, '2026-06-25', '625000.00', '112500.00', '737500.00', 'lunas', 'ANG-20260625-0001', '2026-06-25', '0.00', '737500.00', 2, NULL, '2026-04-25 03:55:00', '2026-06-25 02:23:00'),
(25, 3, 3, '2026-07-25', '625000.00', '112500.00', '737500.00', 'lunas', 'ANG-20260722-0001', '2026-07-22', '0.00', '737500.00', 2, NULL, '2026-04-25 03:55:00', '2026-07-22 05:15:00'),
(26, 3, 4, '2026-08-25', '625000.00', '112500.00', '737500.00', 'lunas', 'ANG-20260824-0001', '2026-08-24', '0.00', '737500.00', 2, NULL, '2026-04-25 03:55:00', '2026-08-24 02:54:00'),
(27, 3, 5, '2026-09-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(28, 3, 6, '2026-10-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(29, 3, 7, '2026-11-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(30, 3, 8, '2026-12-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(31, 3, 9, '2027-01-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(32, 3, 10, '2027-02-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(33, 3, 11, '2027-03-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(34, 3, 12, '2027-04-25', '625000.00', '112500.00', '737500.00', 'belum_bayar', NULL, NULL, '0.00', NULL, NULL, NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
(35, 4, 1, '2026-05-20', '1000000.00', '45000.00', '1045000.00', 'lunas', 'ANG-20260520-0001', '2026-05-20', '0.00', '1045000.00', 2, NULL, '2026-04-20 04:10:00', '2026-05-20 03:58:00'),
(36, 4, 2, '2026-06-20', '1000000.00', '45000.00', '1045000.00', 'lunas', 'ANG-20260620-0001', '2026-06-20', '0.00', '1045000.00', 2, NULL, '2026-04-20 04:10:00', '2026-06-20 05:30:00'),
(37, 4, 3, '2026-07-20', '1000000.00', '45000.00', '1045000.00', 'lunas', 'ANG-20260718-0001', '2026-07-18', '0.00', '1045000.00', 2, NULL, '2026-04-20 04:10:00', '2026-07-18 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `aksi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subjek_id` bigint UNSIGNED DEFAULT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_lama` json DEFAULT NULL,
  `data_baru` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `aksi`, `subjek_type`, `subjek_id`, `deskripsi`, `data_lama`, `data_baru`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'anggota.tambah', 'anggota', 1, 'Menambahkan anggota AGT00001 - Budi Santoso', NULL, '{\"id\": 1, \"nik\": \"3238181839791060\", \"nama\": \"Budi Santoso\", \"no_hp\": \"083193235538\", \"alamat\": \"Kpg. Bagas Pati No. 241, Magelang 34759, Kepri\", \"status\": \"aktif\", \"user_id\": 3, \"pekerjaan\": \"Karyawan Swasta\", \"created_at\": \"2026-04-03T09:54:00.000000Z\", \"no_anggota\": \"AGT00001\", \"updated_at\": \"2026-04-03T09:54:00.000000Z\", \"tempat_lahir\": \"Bukittinggi\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1994-07-14T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-03T09:54:00.000000Z\", \"tanggal_bergabung\": \"2026-04-03T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-03 02:54:00'),
(2, 2, 'simpanan.setor', 'simpanan', 1, 'Setoran Simpanan Pokok Rp 100.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-03T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260403-0001\"}', '127.0.0.1', 'Symfony', '2026-04-03 02:54:00'),
(3, 2, 'anggota.tambah', 'anggota', 2, 'Menambahkan anggota AGT00002 - Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"id\": 2, \"nik\": \"3251347262415900\", \"nama\": \"Syahrini Maimunah Widiastuti M.Ak\", \"no_hp\": \"086406679409\", \"alamat\": \"Kpg. Bakti No. 680, Pagar Alam 46736, NTT\", \"status\": \"aktif\", \"user_id\": 4, \"pekerjaan\": \"Pedagang\", \"created_at\": \"2026-04-07T09:20:00.000000Z\", \"no_anggota\": \"AGT00002\", \"updated_at\": \"2026-04-07T09:20:00.000000Z\", \"tempat_lahir\": \"Batam\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1970-12-19T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-07T09:20:00.000000Z\", \"tanggal_bergabung\": \"2026-04-07T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-07 02:20:00'),
(4, 2, 'simpanan.setor', 'simpanan', 2, 'Setoran Simpanan Pokok Rp 100.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-07T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260407-0001\"}', '127.0.0.1', 'Symfony', '2026-04-07 02:20:00'),
(5, 2, 'anggota.tambah', 'anggota', 3, 'Menambahkan anggota AGT00003 - Faizah Halima Mulyani M.Ak', NULL, '{\"id\": 3, \"nik\": \"3293164795532034\", \"nama\": \"Faizah Halima Mulyani M.Ak\", \"no_hp\": \"083409771669\", \"alamat\": \"Gg. Sutami No. 783, Sorong 11325, Sulut\", \"status\": \"aktif\", \"user_id\": 5, \"pekerjaan\": \"Buruh\", \"created_at\": \"2026-04-11T09:12:00.000000Z\", \"no_anggota\": \"AGT00003\", \"updated_at\": \"2026-04-11T09:12:00.000000Z\", \"tempat_lahir\": \"Parepare\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1970-07-22T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-11T09:12:00.000000Z\", \"tanggal_bergabung\": \"2026-04-11T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-11 02:12:00'),
(6, 2, 'simpanan.setor', 'simpanan', 3, 'Setoran Simpanan Pokok Rp 100.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-11T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260411-0001\"}', '127.0.0.1', 'Symfony', '2026-04-11 02:12:00'),
(7, 2, 'anggota.tambah', 'anggota', 4, 'Menambahkan anggota AGT00004 - Caket Iswahyudi', NULL, '{\"id\": 4, \"nik\": \"3201134060558468\", \"nama\": \"Caket Iswahyudi\", \"no_hp\": \"080102957961\", \"alamat\": \"Dk. Aceh No. 783, Prabumulih 30243, Pabar\", \"status\": \"aktif\", \"user_id\": 6, \"pekerjaan\": \"Wiraswasta\", \"created_at\": \"2026-04-15T15:10:00.000000Z\", \"no_anggota\": \"AGT00004\", \"updated_at\": \"2026-04-15T15:10:00.000000Z\", \"tempat_lahir\": \"Ternate\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1978-02-15T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-15T15:10:00.000000Z\", \"tanggal_bergabung\": \"2026-04-15T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-15 08:10:00'),
(8, 2, 'simpanan.setor', 'simpanan', 4, 'Setoran Simpanan Pokok Rp 100.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-15T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260415-0001\"}', '127.0.0.1', 'Symfony', '2026-04-15 08:10:00'),
(9, 2, 'anggota.tambah', 'anggota', 5, 'Menambahkan anggota AGT00005 - Zahra Ika Wahyuni', NULL, '{\"id\": 5, \"nik\": \"3279954872779621\", \"nama\": \"Zahra Ika Wahyuni\", \"no_hp\": \"087368861793\", \"alamat\": \"Kpg. Wahidin Sudirohusodo No. 434, Administrasi Jakarta Utara 47110, Kalsel\", \"status\": \"aktif\", \"user_id\": 7, \"pekerjaan\": \"Karyawan Swasta\", \"created_at\": \"2026-04-19T10:05:00.000000Z\", \"no_anggota\": \"AGT00005\", \"updated_at\": \"2026-04-19T10:05:00.000000Z\", \"tempat_lahir\": \"Mojokerto\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1976-11-18T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-19T10:05:00.000000Z\", \"tanggal_bergabung\": \"2026-04-19T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-19 03:05:00'),
(10, 2, 'simpanan.setor', 'simpanan', 5, 'Setoran Simpanan Pokok Rp 100.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-19T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260419-0001\"}', '127.0.0.1', 'Symfony', '2026-04-19 03:05:00'),
(11, 2, 'anggota.tambah', 'anggota', 6, 'Menambahkan anggota AGT00006 - Kala Mahendra', NULL, '{\"id\": 6, \"nik\": \"3272244540778948\", \"nama\": \"Kala Mahendra\", \"no_hp\": \"080611559291\", \"alamat\": \"Jr. Zamrud No. 345, Pagar Alam 75913, Sumut\", \"status\": \"aktif\", \"user_id\": 8, \"pekerjaan\": \"Wiraswasta\", \"created_at\": \"2026-04-23T11:41:00.000000Z\", \"no_anggota\": \"AGT00006\", \"updated_at\": \"2026-04-23T11:41:00.000000Z\", \"tempat_lahir\": \"Kupang\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1972-11-21T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-23T11:41:00.000000Z\", \"tanggal_bergabung\": \"2026-04-23T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-23 04:41:00'),
(12, 2, 'simpanan.setor', 'simpanan', 6, 'Setoran Simpanan Pokok Rp 100.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-23T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260423-0001\"}', '127.0.0.1', 'Symfony', '2026-04-23 04:41:00'),
(13, 2, 'anggota.tambah', 'anggota', 7, 'Menambahkan anggota AGT00007 - Laras Melani', NULL, '{\"id\": 7, \"nik\": \"3224632827742164\", \"nama\": \"Laras Melani\", \"no_hp\": \"085663729237\", \"alamat\": \"Gg. Salatiga No. 780, Administrasi Jakarta Pusat 21992, Maluku\", \"status\": \"aktif\", \"user_id\": 9, \"pekerjaan\": \"PNS\", \"created_at\": \"2026-04-27T15:46:00.000000Z\", \"no_anggota\": \"AGT00007\", \"updated_at\": \"2026-04-27T15:46:00.000000Z\", \"tempat_lahir\": \"Bukittinggi\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"2005-05-23T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-04-27T15:46:00.000000Z\", \"tanggal_bergabung\": \"2026-04-27T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-04-27 08:46:00'),
(14, 2, 'simpanan.setor', 'simpanan', 7, 'Setoran Simpanan Pokok Rp 100.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-04-27T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260427-0001\"}', '127.0.0.1', 'Symfony', '2026-04-27 08:46:00'),
(15, 2, 'anggota.tambah', 'anggota', 8, 'Menambahkan anggota AGT00008 - Carla Patricia Yulianti S.Sos', NULL, '{\"id\": 8, \"nik\": \"3225097464263910\", \"nama\": \"Carla Patricia Yulianti S.Sos\", \"no_hp\": \"084718606217\", \"alamat\": \"Psr. Gading No. 723, Pekalongan 73647, Kalbar\", \"status\": \"aktif\", \"user_id\": null, \"pekerjaan\": \"Pedagang\", \"created_at\": \"2026-05-01T11:52:00.000000Z\", \"no_anggota\": \"AGT00008\", \"updated_at\": \"2026-05-01T11:52:00.000000Z\", \"tempat_lahir\": \"Bekasi\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1969-10-12T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-05-01T11:52:00.000000Z\", \"tanggal_bergabung\": \"2026-05-01T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-05-01 04:52:00'),
(16, 2, 'simpanan.setor', 'simpanan', 8, 'Setoran Simpanan Pokok Rp 100.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-05-01T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260501-0001\"}', '127.0.0.1', 'Symfony', '2026-05-01 04:52:00'),
(17, 2, 'anggota.tambah', 'anggota', 9, 'Menambahkan anggota AGT00009 - Darimin Waluyo', NULL, '{\"id\": 9, \"nik\": \"3278001797764225\", \"nama\": \"Darimin Waluyo\", \"no_hp\": \"089227243157\", \"alamat\": \"Jr. Labu No. 93, Tebing Tinggi 59441, NTT\", \"status\": \"aktif\", \"user_id\": null, \"pekerjaan\": \"Karyawan Swasta\", \"created_at\": \"2026-05-05T11:00:00.000000Z\", \"no_anggota\": \"AGT00009\", \"updated_at\": \"2026-05-05T11:00:00.000000Z\", \"tempat_lahir\": \"Tasikmalaya\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1996-11-15T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-05-05T11:00:00.000000Z\", \"tanggal_bergabung\": \"2026-05-05T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-05-05 04:00:00'),
(18, 2, 'simpanan.setor', 'simpanan', 9, 'Setoran Simpanan Pokok Rp 100.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-05-05T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260505-0001\"}', '127.0.0.1', 'Symfony', '2026-05-05 04:00:00'),
(19, 2, 'anggota.tambah', 'anggota', 10, 'Menambahkan anggota AGT00010 - Kurnia Jati Tampubolon M.M.', NULL, '{\"id\": 10, \"nik\": \"3255823370822486\", \"nama\": \"Kurnia Jati Tampubolon M.M.\", \"no_hp\": \"083122493342\", \"alamat\": \"Gg. Bahagia  No. 182, Payakumbuh 82724, Sumut\", \"status\": \"aktif\", \"user_id\": null, \"pekerjaan\": \"Wiraswasta\", \"created_at\": \"2026-05-09T11:22:00.000000Z\", \"no_anggota\": \"AGT00010\", \"updated_at\": \"2026-05-09T11:22:00.000000Z\", \"tempat_lahir\": \"Padangpanjang\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1993-04-23T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-05-09T11:22:00.000000Z\", \"tanggal_bergabung\": \"2026-05-09T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-05-09 04:22:00'),
(20, 2, 'simpanan.setor', 'simpanan', 10, 'Setoran Simpanan Pokok Rp 100.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-05-09T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260509-0001\"}', '127.0.0.1', 'Symfony', '2026-05-09 04:22:00'),
(21, 2, 'anggota.tambah', 'anggota', 11, 'Menambahkan anggota AGT00011 - Hafshah Pudjiastuti S.T.', NULL, '{\"id\": 11, \"nik\": \"3294371914328176\", \"nama\": \"Hafshah Pudjiastuti S.T.\", \"no_hp\": \"089194323129\", \"alamat\": \"Jr. Bah Jaya No. 98, Cilegon 15358, Kalteng\", \"status\": \"aktif\", \"user_id\": null, \"pekerjaan\": \"Petani\", \"created_at\": \"2026-05-13T13:37:00.000000Z\", \"no_anggota\": \"AGT00011\", \"updated_at\": \"2026-05-13T13:37:00.000000Z\", \"tempat_lahir\": \"Bontang\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1999-12-27T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-05-13T13:37:00.000000Z\", \"tanggal_bergabung\": \"2026-05-13T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-05-13 06:37:00'),
(22, 2, 'simpanan.setor', 'simpanan', 11, 'Setoran Simpanan Pokok Rp 100.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-05-13T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260513-0001\"}', '127.0.0.1', 'Symfony', '2026-05-13 06:37:00'),
(23, 2, 'anggota.tambah', 'anggota', 12, 'Menambahkan anggota AGT00012 - Paiman Zulkarnain', NULL, '{\"id\": 12, \"nik\": \"3296453335226206\", \"nama\": \"Paiman Zulkarnain\", \"no_hp\": \"082277454437\", \"alamat\": \"Ds. Monginsidi No. 405, Banda Aceh 99220, Jambi\", \"status\": \"aktif\", \"user_id\": null, \"pekerjaan\": \"Petani\", \"created_at\": \"2026-05-17T11:39:00.000000Z\", \"no_anggota\": \"AGT00012\", \"updated_at\": \"2026-05-17T11:39:00.000000Z\", \"tempat_lahir\": \"Sabang\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1998-12-26T00:00:00.000000Z\", \"diverifikasi_oleh\": 2, \"diverifikasi_pada\": \"2026-05-17T11:39:00.000000Z\", \"tanggal_bergabung\": \"2026-05-17T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-05-17 04:39:00'),
(24, 2, 'simpanan.setor', 'simpanan', 12, 'Setoran Simpanan Pokok Rp 100.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"pokok\", \"jumlah\": \"100000.00\", \"tanggal\": \"2026-05-17T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260517-0001\"}', '127.0.0.1', 'Symfony', '2026-05-17 04:39:00'),
(25, 2, 'simpanan.setor', 'simpanan', 13, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-03T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260503-0001\"}', '127.0.0.1', 'Symfony', '2026-05-03 03:38:00'),
(26, 2, 'simpanan.setor', 'simpanan', 14, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-06T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260506-0001\"}', '127.0.0.1', 'Symfony', '2026-05-06 03:14:00'),
(27, 2, 'simpanan.setor', 'simpanan', 15, 'Setoran Simpanan Sukarela Rp 550.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"550000.00\", \"tanggal\": \"2026-05-06T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"550000.00\", \"kode_transaksi\": \"STR-20260506-0002\"}', '127.0.0.1', 'Symfony', '2026-05-06 03:14:00'),
(28, 2, 'simpanan.setor', 'simpanan', 16, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-10T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260510-0001\"}', '127.0.0.1', 'Symfony', '2026-05-10 04:29:00'),
(29, 2, 'simpanan.setor', 'simpanan', 17, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-04T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260504-0001\"}', '127.0.0.1', 'Symfony', '2026-05-04 08:41:00'),
(30, 2, 'simpanan.setor', 'simpanan', 18, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-03T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260503-0002\"}', '127.0.0.1', 'Symfony', '2026-05-03 07:49:00'),
(31, 2, 'simpanan.setor', 'simpanan', 19, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-05T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260505-0002\"}', '127.0.0.1', 'Symfony', '2026-05-05 05:21:00'),
(32, 2, 'simpanan.setor', 'simpanan', 20, 'Setoran Simpanan Sukarela Rp 700.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"700000.00\", \"tanggal\": \"2026-05-05T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"700000.00\", \"kode_transaksi\": \"STR-20260505-0003\"}', '127.0.0.1', 'Symfony', '2026-05-05 05:21:00'),
(33, 2, 'simpanan.setor', 'simpanan', 21, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-06T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260506-0003\"}', '127.0.0.1', 'Symfony', '2026-05-06 02:00:00'),
(34, 2, 'simpanan.setor', 'simpanan', 22, 'Setoran Simpanan Sukarela Rp 450.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"450000.00\", \"tanggal\": \"2026-05-06T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"450000.00\", \"kode_transaksi\": \"STR-20260506-0004\"}', '127.0.0.1', 'Symfony', '2026-05-06 02:00:00'),
(35, 2, 'simpanan.setor', 'simpanan', 23, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-07T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260507-0001\"}', '127.0.0.1', 'Symfony', '2026-05-07 04:21:00'),
(36, 2, 'simpanan.setor', 'simpanan', 24, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-03T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260503-0003\"}', '127.0.0.1', 'Symfony', '2026-05-03 02:15:00'),
(37, 2, 'simpanan.setor', 'simpanan', 25, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-08T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260508-0001\"}', '127.0.0.1', 'Symfony', '2026-05-08 01:05:00'),
(38, 2, 'simpanan.setor', 'simpanan', 26, 'Setoran Simpanan Sukarela Rp 350.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"350000.00\", \"tanggal\": \"2026-05-08T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"350000.00\", \"kode_transaksi\": \"STR-20260508-0002\"}', '127.0.0.1', 'Symfony', '2026-05-08 01:05:00'),
(39, 2, 'simpanan.setor', 'simpanan', 27, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-07T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260507-0002\"}', '127.0.0.1', 'Symfony', '2026-05-07 04:50:00'),
(40, 2, 'simpanan.setor', 'simpanan', 28, 'Setoran Simpanan Sukarela Rp 150.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"150000.00\", \"tanggal\": \"2026-05-07T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260507-0003\"}', '127.0.0.1', 'Symfony', '2026-05-07 04:50:00'),
(41, 2, 'simpanan.setor', 'simpanan', 29, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-05-01T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"50000.00\", \"kode_transaksi\": \"STR-20260501-0002\"}', '127.0.0.1', 'Symfony', '2026-05-01 01:50:00'),
(42, 2, 'simpanan.setor', 'simpanan', 30, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-02T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260602-0001\"}', '127.0.0.1', 'Symfony', '2026-06-02 08:04:00'),
(43, 2, 'simpanan.setor', 'simpanan', 31, 'Setoran Simpanan Sukarela Rp 1.000.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"1000000.00\", \"tanggal\": \"2026-06-02T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"1000000.00\", \"kode_transaksi\": \"STR-20260602-0002\"}', '127.0.0.1', 'Symfony', '2026-06-02 08:04:00'),
(44, 2, 'simpanan.setor', 'simpanan', 32, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-09T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260609-0001\"}', '127.0.0.1', 'Symfony', '2026-06-09 03:18:00'),
(45, 2, 'simpanan.setor', 'simpanan', 33, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-02T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260602-0003\"}', '127.0.0.1', 'Symfony', '2026-06-02 01:23:00'),
(46, 2, 'simpanan.setor', 'simpanan', 34, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-05T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260605-0001\"}', '127.0.0.1', 'Symfony', '2026-06-05 06:46:00'),
(47, 2, 'simpanan.setor', 'simpanan', 35, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-09T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260609-0002\"}', '127.0.0.1', 'Symfony', '2026-06-09 07:33:00'),
(48, 2, 'simpanan.setor', 'simpanan', 36, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-08T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260608-0001\"}', '127.0.0.1', 'Symfony', '2026-06-08 03:08:00'),
(49, 2, 'simpanan.setor', 'simpanan', 37, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-04T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260604-0001\"}', '127.0.0.1', 'Symfony', '2026-06-04 03:38:00'),
(50, 2, 'simpanan.setor', 'simpanan', 38, 'Setoran Simpanan Sukarela Rp 500.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"500000.00\", \"tanggal\": \"2026-06-04T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"950000.00\", \"kode_transaksi\": \"STR-20260604-0002\"}', '127.0.0.1', 'Symfony', '2026-06-04 03:38:00'),
(51, 2, 'simpanan.setor', 'simpanan', 39, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-02T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260602-0004\"}', '127.0.0.1', 'Symfony', '2026-06-02 03:00:00'),
(52, 2, 'simpanan.setor', 'simpanan', 40, 'Setoran Simpanan Sukarela Rp 300.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"300000.00\", \"tanggal\": \"2026-06-02T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20260602-0005\"}', '127.0.0.1', 'Symfony', '2026-06-02 03:00:00'),
(53, 2, 'simpanan.setor', 'simpanan', 41, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-06T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260606-0001\"}', '127.0.0.1', 'Symfony', '2026-06-06 06:02:00'),
(54, 2, 'simpanan.setor', 'simpanan', 42, 'Setoran Simpanan Sukarela Rp 800.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"800000.00\", \"tanggal\": \"2026-06-06T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"800000.00\", \"kode_transaksi\": \"STR-20260606-0002\"}', '127.0.0.1', 'Symfony', '2026-06-06 06:02:00'),
(55, 2, 'simpanan.setor', 'simpanan', 43, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-03T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260603-0001\"}', '127.0.0.1', 'Symfony', '2026-06-03 07:25:00'),
(56, 2, 'simpanan.setor', 'simpanan', 44, 'Setoran Simpanan Sukarela Rp 900.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"900000.00\", \"tanggal\": \"2026-06-03T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"1250000.00\", \"kode_transaksi\": \"STR-20260603-0002\"}', '127.0.0.1', 'Symfony', '2026-06-03 07:25:00'),
(57, 2, 'simpanan.setor', 'simpanan', 45, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-09T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260609-0003\"}', '127.0.0.1', 'Symfony', '2026-06-09 04:46:00'),
(58, 2, 'simpanan.setor', 'simpanan', 46, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-06-04T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"100000.00\", \"kode_transaksi\": \"STR-20260604-0003\"}', '127.0.0.1', 'Symfony', '2026-06-04 01:38:00'),
(59, 2, 'simpanan.setor', 'simpanan', 47, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-07T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260707-0001\"}', '127.0.0.1', 'Symfony', '2026-07-07 02:14:00'),
(60, 2, 'simpanan.setor', 'simpanan', 48, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-07T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260707-0002\"}', '127.0.0.1', 'Symfony', '2026-07-07 02:00:00'),
(61, 2, 'simpanan.setor', 'simpanan', 49, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-08T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260708-0001\"}', '127.0.0.1', 'Symfony', '2026-07-08 07:37:00'),
(62, 2, 'simpanan.setor', 'simpanan', 50, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-05T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260705-0001\"}', '127.0.0.1', 'Symfony', '2026-07-05 05:59:00'),
(63, 2, 'simpanan.setor', 'simpanan', 51, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-04T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260704-0001\"}', '127.0.0.1', 'Symfony', '2026-07-04 01:36:00'),
(64, 2, 'simpanan.setor', 'simpanan', 52, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-04T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260704-0002\"}', '127.0.0.1', 'Symfony', '2026-07-04 06:02:00'),
(65, 2, 'simpanan.setor', 'simpanan', 53, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-09T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260709-0001\"}', '127.0.0.1', 'Symfony', '2026-07-09 06:26:00'),
(66, 2, 'simpanan.setor', 'simpanan', 54, 'Setoran Simpanan Sukarela Rp 800.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"800000.00\", \"tanggal\": \"2026-07-09T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"1750000.00\", \"kode_transaksi\": \"STR-20260709-0002\"}', '127.0.0.1', 'Symfony', '2026-07-09 06:26:00'),
(67, 2, 'simpanan.setor', 'simpanan', 55, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-01T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260701-0001\"}', '127.0.0.1', 'Symfony', '2026-07-01 04:55:00'),
(68, 2, 'simpanan.setor', 'simpanan', 56, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-05T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260705-0002\"}', '127.0.0.1', 'Symfony', '2026-07-05 04:07:00'),
(69, 2, 'simpanan.setor', 'simpanan', 57, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-01T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260701-0002\"}', '127.0.0.1', 'Symfony', '2026-07-01 03:19:00'),
(70, 2, 'simpanan.setor', 'simpanan', 58, 'Setoran Simpanan Sukarela Rp 150.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"150000.00\", \"tanggal\": \"2026-07-01T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"1400000.00\", \"kode_transaksi\": \"STR-20260701-0003\"}', '127.0.0.1', 'Symfony', '2026-07-01 03:19:00'),
(71, 2, 'simpanan.setor', 'simpanan', 59, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-01T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260701-0004\"}', '127.0.0.1', 'Symfony', '2026-07-01 06:54:00'),
(72, 2, 'simpanan.setor', 'simpanan', 60, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-07-02T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"150000.00\", \"kode_transaksi\": \"STR-20260702-0001\"}', '127.0.0.1', 'Symfony', '2026-07-02 01:12:00'),
(73, 2, 'simpanan.setor', 'simpanan', 61, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-10T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260810-0001\"}', '127.0.0.1', 'Symfony', '2026-08-10 05:27:00'),
(74, 2, 'simpanan.setor', 'simpanan', 62, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-06T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260806-0001\"}', '127.0.0.1', 'Symfony', '2026-08-06 01:48:00'),
(75, 2, 'simpanan.setor', 'simpanan', 63, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-01T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260801-0001\"}', '127.0.0.1', 'Symfony', '2026-08-01 05:02:00'),
(76, 2, 'simpanan.setor', 'simpanan', 64, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-05T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260805-0001\"}', '127.0.0.1', 'Symfony', '2026-08-05 08:21:00'),
(77, 2, 'simpanan.setor', 'simpanan', 65, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-01T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260801-0002\"}', '127.0.0.1', 'Symfony', '2026-08-01 04:09:00'),
(78, 2, 'simpanan.setor', 'simpanan', 66, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-02T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260802-0001\"}', '127.0.0.1', 'Symfony', '2026-08-02 04:07:00'),
(79, 2, 'simpanan.setor', 'simpanan', 67, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-02T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260802-0002\"}', '127.0.0.1', 'Symfony', '2026-08-02 02:02:00'),
(80, 2, 'simpanan.setor', 'simpanan', 68, 'Setoran Simpanan Sukarela Rp 400.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"400000.00\", \"tanggal\": \"2026-08-02T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"2150000.00\", \"kode_transaksi\": \"STR-20260802-0003\"}', '127.0.0.1', 'Symfony', '2026-08-02 02:02:00'),
(81, 2, 'simpanan.setor', 'simpanan', 69, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-02T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260802-0004\"}', '127.0.0.1', 'Symfony', '2026-08-02 06:36:00'),
(82, 2, 'simpanan.setor', 'simpanan', 70, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-06T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260806-0002\"}', '127.0.0.1', 'Symfony', '2026-08-06 03:10:00'),
(83, 2, 'simpanan.setor', 'simpanan', 71, 'Setoran Simpanan Sukarela Rp 600.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"600000.00\", \"tanggal\": \"2026-08-06T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"1400000.00\", \"kode_transaksi\": \"STR-20260806-0003\"}', '127.0.0.1', 'Symfony', '2026-08-06 03:10:00'),
(84, 2, 'simpanan.setor', 'simpanan', 72, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-03T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260803-0001\"}', '127.0.0.1', 'Symfony', '2026-08-03 01:45:00'),
(85, 2, 'simpanan.setor', 'simpanan', 73, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-04T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260804-0001\"}', '127.0.0.1', 'Symfony', '2026-08-04 05:44:00'),
(86, 2, 'simpanan.setor', 'simpanan', 74, 'Setoran Simpanan Sukarela Rp 450.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"450000.00\", \"tanggal\": \"2026-08-04T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"600000.00\", \"kode_transaksi\": \"STR-20260804-0002\"}', '127.0.0.1', 'Symfony', '2026-08-04 05:44:00'),
(87, 2, 'simpanan.setor', 'simpanan', 75, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-08-09T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"200000.00\", \"kode_transaksi\": \"STR-20260809-0001\"}', '127.0.0.1', 'Symfony', '2026-08-09 03:44:00'),
(88, 2, 'simpanan.setor', 'simpanan', 76, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-09T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260909-0001\"}', '127.0.0.1', 'Symfony', '2026-09-09 07:01:00'),
(89, 2, 'simpanan.setor', 'simpanan', 77, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-06T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260906-0001\"}', '127.0.0.1', 'Symfony', '2026-09-06 06:51:00'),
(90, 2, 'simpanan.setor', 'simpanan', 78, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-01T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260901-0001\"}', '127.0.0.1', 'Symfony', '2026-09-01 04:14:00'),
(91, 2, 'simpanan.setor', 'simpanan', 79, 'Setoran Simpanan Sukarela Rp 400.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"400000.00\", \"tanggal\": \"2026-09-01T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"400000.00\", \"kode_transaksi\": \"STR-20260901-0002\"}', '127.0.0.1', 'Symfony', '2026-09-01 04:14:00'),
(92, 2, 'simpanan.setor', 'simpanan', 80, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-04T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260904-0001\"}', '127.0.0.1', 'Symfony', '2026-09-04 02:34:00'),
(93, 2, 'simpanan.setor', 'simpanan', 81, 'Setoran Simpanan Sukarela Rp 800.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"800000.00\", \"tanggal\": \"2026-09-04T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"800000.00\", \"kode_transaksi\": \"STR-20260904-0002\"}', '127.0.0.1', 'Symfony', '2026-09-04 02:34:00'),
(94, 2, 'simpanan.setor', 'simpanan', 82, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-03T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260903-0001\"}', '127.0.0.1', 'Symfony', '2026-09-03 07:53:00'),
(95, 2, 'simpanan.setor', 'simpanan', 83, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-04T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260904-0003\"}', '127.0.0.1', 'Symfony', '2026-09-04 04:14:00'),
(96, 2, 'simpanan.setor', 'simpanan', 84, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-09T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260909-0002\"}', '127.0.0.1', 'Symfony', '2026-09-09 03:44:00'),
(97, 2, 'simpanan.setor', 'simpanan', 85, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-07T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260907-0001\"}', '127.0.0.1', 'Symfony', '2026-09-07 05:56:00'),
(98, 2, 'simpanan.setor', 'simpanan', 86, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-03T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260903-0002\"}', '127.0.0.1', 'Symfony', '2026-09-03 05:01:00'),
(99, 2, 'simpanan.setor', 'simpanan', 87, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-09T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260909-0003\"}', '127.0.0.1', 'Symfony', '2026-09-09 08:12:00'),
(100, 2, 'simpanan.setor', 'simpanan', 88, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-08T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260908-0001\"}', '127.0.0.1', 'Symfony', '2026-09-08 06:03:00'),
(101, 2, 'simpanan.setor', 'simpanan', 89, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-09-05T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"250000.00\", \"kode_transaksi\": \"STR-20260905-0001\"}', '127.0.0.1', 'Symfony', '2026-09-05 06:08:00'),
(102, 2, 'simpanan.setor', 'simpanan', 90, 'Setoran Simpanan Wajib Rp 50.000 untuk Budi Santoso', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-08T00:00:00.000000Z\", \"anggota_id\": 1, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261008-0001\"}', '127.0.0.1', 'Symfony', '2026-10-08 06:00:00'),
(103, 2, 'simpanan.setor', 'simpanan', 91, 'Setoran Simpanan Wajib Rp 50.000 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-04T00:00:00.000000Z\", \"anggota_id\": 2, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261004-0001\"}', '127.0.0.1', 'Symfony', '2026-10-04 08:45:00'),
(104, 2, 'simpanan.setor', 'simpanan', 92, 'Setoran Simpanan Wajib Rp 50.000 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-09T00:00:00.000000Z\", \"anggota_id\": 3, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261009-0001\"}', '127.0.0.1', 'Symfony', '2026-10-09 03:53:00'),
(105, 2, 'simpanan.setor', 'simpanan', 93, 'Setoran Simpanan Wajib Rp 50.000 untuk Caket Iswahyudi', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-09T00:00:00.000000Z\", \"anggota_id\": 4, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261009-0002\"}', '127.0.0.1', 'Symfony', '2026-10-09 08:40:00'),
(106, 2, 'simpanan.setor', 'simpanan', 94, 'Setoran Simpanan Wajib Rp 50.000 untuk Zahra Ika Wahyuni', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-06T00:00:00.000000Z\", \"anggota_id\": 5, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261006-0001\"}', '127.0.0.1', 'Symfony', '2026-10-06 05:19:00'),
(107, 2, 'simpanan.setor', 'simpanan', 95, 'Setoran Simpanan Wajib Rp 50.000 untuk Kala Mahendra', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-04T00:00:00.000000Z\", \"anggota_id\": 6, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261004-0002\"}', '127.0.0.1', 'Symfony', '2026-10-04 08:13:00'),
(108, 2, 'simpanan.setor', 'simpanan', 96, 'Setoran Simpanan Wajib Rp 50.000 untuk Laras Melani', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-08T00:00:00.000000Z\", \"anggota_id\": 7, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261008-0002\"}', '127.0.0.1', 'Symfony', '2026-10-08 03:49:00'),
(109, 2, 'simpanan.setor', 'simpanan', 97, 'Setoran Simpanan Wajib Rp 50.000 untuk Carla Patricia Yulianti S.Sos', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-08T00:00:00.000000Z\", \"anggota_id\": 8, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261008-0003\"}', '127.0.0.1', 'Symfony', '2026-10-08 01:59:00'),
(110, 2, 'simpanan.setor', 'simpanan', 98, 'Setoran Simpanan Wajib Rp 50.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-03T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261003-0001\"}', '127.0.0.1', 'Symfony', '2026-10-03 02:35:00'),
(111, 2, 'simpanan.setor', 'simpanan', 99, 'Setoran Simpanan Wajib Rp 50.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-02T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261002-0001\"}', '127.0.0.1', 'Symfony', '2026-10-02 02:51:00'),
(112, 2, 'simpanan.setor', 'simpanan', 100, 'Setoran Simpanan Sukarela Rp 500.000 untuk Kurnia Jati Tampubolon M.M.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"500000.00\", \"tanggal\": \"2026-10-02T00:00:00.000000Z\", \"anggota_id\": 10, \"saldo_setelah\": \"1900000.00\", \"kode_transaksi\": \"STR-20261002-0002\"}', '127.0.0.1', 'Symfony', '2026-10-02 02:51:00'),
(113, 2, 'simpanan.setor', 'simpanan', 101, 'Setoran Simpanan Wajib Rp 50.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-09T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261009-0003\"}', '127.0.0.1', 'Symfony', '2026-10-09 04:17:00'),
(114, 2, 'simpanan.setor', 'simpanan', 102, 'Setoran Simpanan Sukarela Rp 700.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"setor\", \"jenis\": \"sukarela\", \"jumlah\": \"700000.00\", \"tanggal\": \"2026-10-09T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"1300000.00\", \"kode_transaksi\": \"STR-20261009-0004\"}', '127.0.0.1', 'Symfony', '2026-10-09 04:17:00'),
(115, 2, 'simpanan.setor', 'simpanan', 103, 'Setoran Simpanan Wajib Rp 50.000 untuk Paiman Zulkarnain', NULL, '{\"tipe\": \"setor\", \"jenis\": \"wajib\", \"jumlah\": \"50000.00\", \"tanggal\": \"2026-10-02T00:00:00.000000Z\", \"anggota_id\": 12, \"saldo_setelah\": \"300000.00\", \"kode_transaksi\": \"STR-20261002-0003\"}', '127.0.0.1', 'Symfony', '2026-10-02 06:38:00'),
(116, 2, 'simpanan.tarik', 'simpanan', 104, 'Penarikan Simpanan Sukarela Rp 700.000 untuk Darimin Waluyo', NULL, '{\"tipe\": \"tarik\", \"jenis\": \"sukarela\", \"jumlah\": \"700000.00\", \"tanggal\": \"2026-10-16T00:00:00.000000Z\", \"anggota_id\": 9, \"saldo_setelah\": \"700000.00\", \"kode_transaksi\": \"TRK-20261016-0001\"}', '127.0.0.1', 'Symfony', '2026-10-16 04:01:00'),
(117, 2, 'simpanan.tarik', 'simpanan', 105, 'Penarikan Simpanan Sukarela Rp 650.000 untuk Hafshah Pudjiastuti S.T.', NULL, '{\"tipe\": \"tarik\", \"jenis\": \"sukarela\", \"jumlah\": \"650000.00\", \"tanggal\": \"2026-10-19T00:00:00.000000Z\", \"anggota_id\": 11, \"saldo_setelah\": \"650000.00\", \"kode_transaksi\": \"TRK-20261019-0001\"}', '127.0.0.1', 'Symfony', '2026-10-19 06:04:00'),
(118, 2, 'pinjaman.ajukan', 'pinjaman', 1, 'Pengajuan pinjaman PJM-20260508-0001 untuk Budi Santoso', NULL, '{\"tenor_bulan\": 12, \"total_bunga\": 1800000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 10000000, \"total_kewajiban\": 11800000, \"angsuran_per_bulan\": 983333}', '127.0.0.1', 'Symfony', '2026-05-08 06:00:00'),
(119, 1, 'pinjaman.setujui', 'pinjaman', 1, 'Menyetujui pinjaman PJM-20260508-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"disetujui\", \"catatan\": null}', '127.0.0.1', 'Symfony', '2026-05-09 03:52:00'),
(120, 2, 'pinjaman.cairkan', 'pinjaman', 1, 'Mencairkan pinjaman PJM-20260508-0001 sebesar Rp 10.000.000', '{\"status\": \"disetujui\"}', '{\"status\": \"dicairkan\", \"tanggal_pencairan\": \"2026-05-10\"}', '127.0.0.1', 'Symfony', '2026-05-10 07:28:00'),
(121, 2, 'angsuran.bayar', 'angsuran', 1, 'Pembayaran angsuran ke-1 pinjaman PJM-20260508-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"983333.00\", \"angsuran_ke\": 1, \"total_bayar\": \"983333.00\", \"tanggal_bayar\": \"2026-06-10T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260610-0001\"}', '127.0.0.1', 'Symfony', '2026-06-10 03:45:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `aksi`, `subjek_type`, `subjek_id`, `deskripsi`, `data_lama`, `data_baru`, `ip_address`, `user_agent`, `created_at`) VALUES
(122, 2, 'angsuran.bayar', 'angsuran', 2, 'Pembayaran angsuran ke-2 pinjaman PJM-20260508-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"983333.00\", \"angsuran_ke\": 2, \"total_bayar\": \"983333.00\", \"tanggal_bayar\": \"2026-07-10T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260710-0001\"}', '127.0.0.1', 'Symfony', '2026-07-10 06:46:00'),
(123, 2, 'angsuran.bayar', 'angsuran', 3, 'Pembayaran angsuran ke-3 pinjaman PJM-20260508-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"983333.00\", \"angsuran_ke\": 3, \"total_bayar\": \"983333.00\", \"tanggal_bayar\": \"2026-08-07T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260807-0001\"}', '127.0.0.1', 'Symfony', '2026-08-07 07:29:00'),
(124, 2, 'angsuran.bayar', 'angsuran', 4, 'Pembayaran angsuran ke-4 pinjaman PJM-20260508-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"983333.00\", \"angsuran_ke\": 4, \"total_bayar\": \"983333.00\", \"tanggal_bayar\": \"2026-09-08T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260908-0001\"}', '127.0.0.1', 'Symfony', '2026-09-08 08:32:00'),
(125, 2, 'angsuran.bayar', 'angsuran', 5, 'Pembayaran angsuran ke-5 pinjaman PJM-20260508-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"983333.00\", \"angsuran_ke\": 5, \"total_bayar\": \"983333.00\", \"tanggal_bayar\": \"2026-10-07T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20261007-0001\"}', '127.0.0.1', 'Symfony', '2026-10-07 02:19:00'),
(126, 2, 'pinjaman.ajukan', 'pinjaman', 2, 'Pengajuan pinjaman PJM-20260603-0001 untuk Syahrini Maimunah Widiastuti M.Ak', NULL, '{\"tenor_bulan\": 10, \"total_bunga\": 750000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 5000000, \"total_kewajiban\": 5750000, \"angsuran_per_bulan\": 575000}', '127.0.0.1', 'Symfony', '2026-06-03 01:23:00'),
(127, 1, 'pinjaman.setujui', 'pinjaman', 2, 'Menyetujui pinjaman PJM-20260603-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"disetujui\", \"catatan\": null}', '127.0.0.1', 'Symfony', '2026-06-04 05:57:00'),
(128, 2, 'pinjaman.cairkan', 'pinjaman', 2, 'Mencairkan pinjaman PJM-20260603-0001 sebesar Rp 5.000.000', '{\"status\": \"disetujui\"}', '{\"status\": \"dicairkan\", \"tanggal_pencairan\": \"2026-06-05\"}', '127.0.0.1', 'Symfony', '2026-06-05 07:30:00'),
(129, 2, 'angsuran.bayar', 'angsuran', 13, 'Pembayaran angsuran ke-1 pinjaman PJM-20260603-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"575000.00\", \"angsuran_ke\": 1, \"total_bayar\": \"575000.00\", \"tanggal_bayar\": \"2026-07-05T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260705-0001\"}', '127.0.0.1', 'Symfony', '2026-07-05 06:32:00'),
(130, 2, 'angsuran.bayar', 'angsuran', 14, 'Pembayaran angsuran ke-2 pinjaman PJM-20260603-0001', NULL, '{\"denda\": \"3450.00\", \"jumlah\": \"575000.00\", \"angsuran_ke\": 2, \"total_bayar\": \"578450.00\", \"tanggal_bayar\": \"2026-08-11T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260811-0001\"}', '127.0.0.1', 'Symfony', '2026-08-11 05:47:00'),
(131, 2, 'angsuran.bayar', 'angsuran', 15, 'Pembayaran angsuran ke-3 pinjaman PJM-20260603-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"575000.00\", \"angsuran_ke\": 3, \"total_bayar\": \"575000.00\", \"tanggal_bayar\": \"2026-09-04T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260904-0001\"}', '127.0.0.1', 'Symfony', '2026-09-04 07:14:00'),
(132, 2, 'angsuran.bayar', 'angsuran', 16, 'Pembayaran angsuran ke-4 pinjaman PJM-20260603-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"575000.00\", \"angsuran_ke\": 4, \"total_bayar\": \"575000.00\", \"tanggal_bayar\": \"2026-10-02T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20261002-0001\"}', '127.0.0.1', 'Symfony', '2026-10-02 04:05:00'),
(133, 2, 'pinjaman.ajukan', 'pinjaman', 3, 'Pengajuan pinjaman PJM-20260423-0001 untuk Faizah Halima Mulyani M.Ak', NULL, '{\"tenor_bulan\": 12, \"total_bunga\": 1350000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 7500000, \"total_kewajiban\": 8850000, \"angsuran_per_bulan\": 737500}', '127.0.0.1', 'Symfony', '2026-04-23 05:40:00'),
(134, 1, 'pinjaman.setujui', 'pinjaman', 3, 'Menyetujui pinjaman PJM-20260423-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"disetujui\", \"catatan\": null}', '127.0.0.1', 'Symfony', '2026-04-24 07:25:00'),
(135, 2, 'pinjaman.cairkan', 'pinjaman', 3, 'Mencairkan pinjaman PJM-20260423-0001 sebesar Rp 7.500.000', '{\"status\": \"disetujui\"}', '{\"status\": \"dicairkan\", \"tanggal_pencairan\": \"2026-04-25\"}', '127.0.0.1', 'Symfony', '2026-04-25 03:55:00'),
(136, 2, 'angsuran.bayar', 'angsuran', 23, 'Pembayaran angsuran ke-1 pinjaman PJM-20260423-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"737500.00\", \"angsuran_ke\": 1, \"total_bayar\": \"737500.00\", \"tanggal_bayar\": \"2026-05-22T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260522-0001\"}', '127.0.0.1', 'Symfony', '2026-05-22 08:42:00'),
(137, 2, 'angsuran.bayar', 'angsuran', 24, 'Pembayaran angsuran ke-2 pinjaman PJM-20260423-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"737500.00\", \"angsuran_ke\": 2, \"total_bayar\": \"737500.00\", \"tanggal_bayar\": \"2026-06-25T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260625-0001\"}', '127.0.0.1', 'Symfony', '2026-06-25 02:23:00'),
(138, 2, 'angsuran.bayar', 'angsuran', 25, 'Pembayaran angsuran ke-3 pinjaman PJM-20260423-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"737500.00\", \"angsuran_ke\": 3, \"total_bayar\": \"737500.00\", \"tanggal_bayar\": \"2026-07-22T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260722-0001\"}', '127.0.0.1', 'Symfony', '2026-07-22 05:15:00'),
(139, 2, 'angsuran.bayar', 'angsuran', 26, 'Pembayaran angsuran ke-4 pinjaman PJM-20260423-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"737500.00\", \"angsuran_ke\": 4, \"total_bayar\": \"737500.00\", \"tanggal_bayar\": \"2026-08-24T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260824-0001\"}', '127.0.0.1', 'Symfony', '2026-08-24 02:54:00'),
(140, 2, 'pinjaman.ajukan', 'pinjaman', 4, 'Pengajuan pinjaman PJM-20260418-0001 untuk Caket Iswahyudi', NULL, '{\"tenor_bulan\": 3, \"total_bunga\": 135000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 3000000, \"total_kewajiban\": 3135000, \"angsuran_per_bulan\": 1045000}', '127.0.0.1', 'Symfony', '2026-04-18 01:20:00'),
(141, 1, 'pinjaman.setujui', 'pinjaman', 4, 'Menyetujui pinjaman PJM-20260418-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"disetujui\", \"catatan\": null}', '127.0.0.1', 'Symfony', '2026-04-19 07:13:00'),
(142, 2, 'pinjaman.cairkan', 'pinjaman', 4, 'Mencairkan pinjaman PJM-20260418-0001 sebesar Rp 3.000.000', '{\"status\": \"disetujui\"}', '{\"status\": \"dicairkan\", \"tanggal_pencairan\": \"2026-04-20\"}', '127.0.0.1', 'Symfony', '2026-04-20 04:10:00'),
(143, 2, 'angsuran.bayar', 'angsuran', 35, 'Pembayaran angsuran ke-1 pinjaman PJM-20260418-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"1045000.00\", \"angsuran_ke\": 1, \"total_bayar\": \"1045000.00\", \"tanggal_bayar\": \"2026-05-20T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260520-0001\"}', '127.0.0.1', 'Symfony', '2026-05-20 03:58:00'),
(144, 2, 'angsuran.bayar', 'angsuran', 36, 'Pembayaran angsuran ke-2 pinjaman PJM-20260418-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"1045000.00\", \"angsuran_ke\": 2, \"total_bayar\": \"1045000.00\", \"tanggal_bayar\": \"2026-06-20T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260620-0001\"}', '127.0.0.1', 'Symfony', '2026-06-20 05:30:00'),
(145, 2, 'angsuran.bayar', 'angsuran', 37, 'Pembayaran angsuran ke-3 pinjaman PJM-20260418-0001', NULL, '{\"denda\": \"0.00\", \"jumlah\": \"1045000.00\", \"angsuran_ke\": 3, \"total_bayar\": \"1045000.00\", \"tanggal_bayar\": \"2026-07-18T00:00:00.000000Z\", \"kode_transaksi\": \"ANG-20260718-0001\"}', '127.0.0.1', 'Symfony', '2026-07-18 03:49:00'),
(146, 7, 'pinjaman.ajukan', 'pinjaman', 5, 'Pengajuan pinjaman PJM-20261016-0001 untuk Zahra Ika Wahyuni', NULL, '{\"tenor_bulan\": 8, \"total_bunga\": 480000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 4000000, \"total_kewajiban\": 4480000, \"angsuran_per_bulan\": 560000}', '127.0.0.1', 'Symfony', '2026-10-16 02:50:00'),
(147, 1, 'pinjaman.setujui', 'pinjaman', 5, 'Menyetujui pinjaman PJM-20261016-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"disetujui\", \"catatan\": \"Riwayat simpanan baik\"}', '127.0.0.1', 'Symfony', '2026-10-17 01:09:00'),
(148, 8, 'pinjaman.ajukan', 'pinjaman', 6, 'Pengajuan pinjaman PJM-20261019-0001 untuk Kala Mahendra', NULL, '{\"tenor_bulan\": 12, \"total_bunga\": 1080000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 6000000, \"total_kewajiban\": 7080000, \"angsuran_per_bulan\": 590000}', '127.0.0.1', 'Symfony', '2026-10-19 07:07:00'),
(149, 2, 'pinjaman.ajukan', 'pinjaman', 7, 'Pengajuan pinjaman PJM-20260925-0001 untuk Laras Melani', NULL, '{\"tenor_bulan\": 24, \"total_bunga\": 9000000, \"bunga_persen\": 1.5, \"jumlah_pinjaman\": 25000000, \"total_kewajiban\": 34000000, \"angsuran_per_bulan\": 1416666}', '127.0.0.1', 'Symfony', '2026-09-25 02:09:00'),
(150, 1, 'pinjaman.tolak', 'pinjaman', 7, 'Menolak pinjaman PJM-20260925-0001', '{\"status\": \"diajukan\"}', '{\"status\": \"ditolak\", \"catatan\": \"Plafon melebihi kemampuan bayar berdasarkan simpanan\"}', '127.0.0.1', 'Symfony', '2026-09-26 06:17:00'),
(151, 10, 'anggota.registrasi', 'anggota', 13, 'Registrasi anggota baru Gamani Lazuardi', NULL, '{\"id\": 13, \"nik\": \"3230883346552870\", \"nama\": \"Gamani Lazuardi\", \"no_hp\": \"089439301226\", \"alamat\": \"Psr. Bazuka Raya No. 117, Serang 54173, Maluku\", \"status\": \"pending\", \"user_id\": 10, \"pekerjaan\": \"Petani\", \"created_at\": \"2026-10-18T11:10:00.000000Z\", \"updated_at\": \"2026-10-18T11:10:00.000000Z\", \"tempat_lahir\": \"Administrasi Jakarta Selatan\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"1989-01-21T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-10-18 04:10:00'),
(152, 11, 'anggota.registrasi', 'anggota', 14, 'Registrasi anggota baru Clara Vivi Mardhiyah S.Pt', NULL, '{\"id\": 14, \"nik\": \"3264558478745653\", \"nama\": \"Clara Vivi Mardhiyah S.Pt\", \"no_hp\": \"085396169935\", \"alamat\": \"Jln. Pacuan Kuda No. 94, Pekanbaru 13061, Banten\", \"status\": \"pending\", \"user_id\": 11, \"pekerjaan\": \"Wiraswasta\", \"created_at\": \"2026-10-18T11:10:00.000000Z\", \"updated_at\": \"2026-10-18T11:10:00.000000Z\", \"tempat_lahir\": \"Sawahlunto\", \"jenis_kelamin\": \"P\", \"tanggal_lahir\": \"1967-01-27T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-10-18 04:10:00'),
(153, 12, 'anggota.registrasi', 'anggota', 15, 'Registrasi anggota baru Liman Ozy Saptono', NULL, '{\"id\": 15, \"nik\": \"3205315278981244\", \"nama\": \"Liman Ozy Saptono\", \"no_hp\": \"080057186063\", \"alamat\": \"Jln. Untung Suropati No. 510, Makassar 78968, Sulteng\", \"status\": \"pending\", \"user_id\": 12, \"pekerjaan\": \"Petani\", \"created_at\": \"2026-10-18T11:10:00.000000Z\", \"updated_at\": \"2026-10-18T11:10:00.000000Z\", \"tempat_lahir\": \"Blitar\", \"jenis_kelamin\": \"L\", \"tanggal_lahir\": \"2000-08-22T00:00:00.000000Z\"}', '127.0.0.1', 'Symfony', '2026-10-18 04:10:00'),
(154, NULL, 'anggota.status', 'anggota', 12, 'Mengubah status anggota Paiman Zulkarnain menjadi nonaktif', '{\"status\": \"aktif\"}', '{\"status\": \"nonaktif\"}', '127.0.0.1', 'Symfony', '2026-10-10 04:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_20_000100_create_anggota_table', 1),
(5, '2026_10_20_000200_create_simpanan_table', 1),
(6, '2026_10_20_000300_create_pinjaman_table', 1),
(7, '2026_10_20_000400_create_angsuran_table', 1),
(8, '2026_10_20_000500_create_audit_logs_table', 1),
(9, '2026_10_20_132637_create_notifications_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('2c1b9b90-2cf6-404f-aea3-20e47d1c729f', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 7, '{\"pinjaman_id\":5,\"status\":\"disetujui\",\"pesan\":\"Pengajuan pinjaman PJM-20261016-0001 disetujui dan menunggu pencairan.\",\"url\":\"\\/pinjaman\\/5\"}', NULL, '2026-10-17 01:09:00', '2026-10-17 01:09:00'),
('41756ec4-f4a4-4baa-ba55-99cc4987d737', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 6, '{\"pinjaman_id\":4,\"status\":\"disetujui\",\"pesan\":\"Pengajuan pinjaman PJM-20260418-0001 disetujui dan menunggu pencairan.\",\"url\":\"\\/pinjaman\\/4\"}', NULL, '2026-04-19 07:13:00', '2026-04-19 07:13:00'),
('6a730890-ca9b-4e5d-8a8d-62df71550419', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 6, '{\"pinjaman_id\":4,\"status\":\"dicairkan\",\"pesan\":\"Dana pinjaman PJM-20260418-0001 telah dicairkan. Jadwal angsuran sudah tersedia.\",\"url\":\"\\/pinjaman\\/4\"}', NULL, '2026-04-20 04:10:00', '2026-04-20 04:10:00'),
('7d4fd7a7-8326-4d44-add2-93c0c425d5ed', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 3, '{\"pinjaman_id\":1,\"status\":\"disetujui\",\"pesan\":\"Pengajuan pinjaman PJM-20260508-0001 disetujui dan menunggu pencairan.\",\"url\":\"\\/pinjaman\\/1\"}', NULL, '2026-05-09 03:52:00', '2026-05-09 03:52:00'),
('85b27b3f-91c9-49fc-b6e6-e66aee4e927d', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 3, '{\"pinjaman_id\":1,\"status\":\"dicairkan\",\"pesan\":\"Dana pinjaman PJM-20260508-0001 telah dicairkan. Jadwal angsuran sudah tersedia.\",\"url\":\"\\/pinjaman\\/1\"}', NULL, '2026-05-10 07:28:00', '2026-05-10 07:28:00'),
('a7f6fcca-787d-4efa-9ac7-f4359b53417a', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 5, '{\"pinjaman_id\":3,\"status\":\"disetujui\",\"pesan\":\"Pengajuan pinjaman PJM-20260423-0001 disetujui dan menunggu pencairan.\",\"url\":\"\\/pinjaman\\/3\"}', NULL, '2026-04-24 07:25:00', '2026-04-24 07:25:00'),
('b5d4d048-bba7-4fdf-a92d-ad12b07d96d3', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 6, '{\"pinjaman_id\":4,\"status\":\"lunas\",\"pesan\":\"Selamat, pinjaman PJM-20260418-0001 telah lunas.\",\"url\":\"\\/pinjaman\\/4\"}', NULL, '2026-07-18 03:49:00', '2026-07-18 03:49:00'),
('b792360b-ac8c-4a6d-baba-a9e719463001', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 5, '{\"pinjaman_id\":3,\"status\":\"dicairkan\",\"pesan\":\"Dana pinjaman PJM-20260423-0001 telah dicairkan. Jadwal angsuran sudah tersedia.\",\"url\":\"\\/pinjaman\\/3\"}', NULL, '2026-04-25 03:55:00', '2026-04-25 03:55:00'),
('bf4d07b7-6c27-471c-8137-a4adbd30681d', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 4, '{\"pinjaman_id\":2,\"status\":\"disetujui\",\"pesan\":\"Pengajuan pinjaman PJM-20260603-0001 disetujui dan menunggu pencairan.\",\"url\":\"\\/pinjaman\\/2\"}', NULL, '2026-06-04 05:57:00', '2026-06-04 05:57:00'),
('d3b24ab4-4c06-49dd-9edb-62526770ded8', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 9, '{\"pinjaman_id\":7,\"status\":\"ditolak\",\"pesan\":\"Pengajuan pinjaman PJM-20260925-0001 ditolak.\",\"url\":\"\\/pinjaman\\/7\"}', NULL, '2026-09-26 06:17:00', '2026-09-26 06:17:00'),
('dfd033ef-fd6a-43aa-bc2c-0725f2d3a4ff', 'App\\Notifications\\StatusPinjamanDiperbarui', 'user', 4, '{\"pinjaman_id\":2,\"status\":\"dicairkan\",\"pesan\":\"Dana pinjaman PJM-20260603-0001 telah dicairkan. Jadwal angsuran sudah tersedia.\",\"url\":\"\\/pinjaman\\/2\"}', NULL, '2026-06-05 07:30:00', '2026-06-05 07:30:00');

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
-- Table structure for table `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_pinjaman` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anggota_id` bigint UNSIGNED NOT NULL,
  `jumlah_pinjaman` decimal(15,2) NOT NULL,
  `tenor_bulan` smallint UNSIGNED NOT NULL,
  `bunga_persen` decimal(5,2) NOT NULL,
  `total_bunga` decimal(15,2) NOT NULL,
  `total_kewajiban` decimal(15,2) NOT NULL,
  `angsuran_per_bulan` decimal(15,2) NOT NULL,
  `sisa_kewajiban` decimal(15,2) NOT NULL,
  `tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('diajukan','disetujui','ditolak','dicairkan','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `tanggal_pengajuan` date NOT NULL,
  `diajukan_oleh` bigint UNSIGNED NOT NULL,
  `diputuskan_oleh` bigint UNSIGNED DEFAULT NULL,
  `diputuskan_pada` timestamp NULL DEFAULT NULL,
  `catatan_keputusan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dicairkan_oleh` bigint UNSIGNED DEFAULT NULL,
  `tanggal_pencairan` date DEFAULT NULL,
  `tanggal_lunas` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `kode_pinjaman`, `anggota_id`, `jumlah_pinjaman`, `tenor_bulan`, `bunga_persen`, `total_bunga`, `total_kewajiban`, `angsuran_per_bulan`, `sisa_kewajiban`, `tujuan`, `status`, `tanggal_pengajuan`, `diajukan_oleh`, `diputuskan_oleh`, `diputuskan_pada`, `catatan_keputusan`, `dicairkan_oleh`, `tanggal_pencairan`, `tanggal_lunas`, `created_at`, `updated_at`) VALUES
(1, 'PJM-20260508-0001', 1, '10000000.00', 12, '1.50', '1800000.00', '11800000.00', '983333.00', '6883335.00', 'Modal usaha dan kebutuhan produktif', 'dicairkan', '2026-05-08', 2, 1, '2026-05-09 03:52:00', NULL, 2, '2026-05-10', NULL, '2026-05-08 06:00:00', '2026-10-07 02:19:00'),
(2, 'PJM-20260603-0001', 2, '5000000.00', 10, '1.50', '750000.00', '5750000.00', '575000.00', '3450000.00', 'Modal usaha dan kebutuhan produktif', 'dicairkan', '2026-06-03', 2, 1, '2026-06-04 05:57:00', NULL, 2, '2026-06-05', NULL, '2026-06-03 01:23:00', '2026-10-02 04:05:00'),
(3, 'PJM-20260423-0001', 3, '7500000.00', 12, '1.50', '1350000.00', '8850000.00', '737500.00', '5900000.00', 'Modal usaha dan kebutuhan produktif', 'dicairkan', '2026-04-23', 2, 1, '2026-04-24 07:25:00', NULL, 2, '2026-04-25', NULL, '2026-04-23 05:40:00', '2026-08-24 02:54:00'),
(4, 'PJM-20260418-0001', 4, '3000000.00', 3, '1.50', '135000.00', '3135000.00', '1045000.00', '0.00', 'Modal usaha dan kebutuhan produktif', 'lunas', '2026-04-18', 2, 1, '2026-04-19 07:13:00', NULL, 2, '2026-04-20', '2026-07-18', '2026-04-18 01:20:00', '2026-07-18 03:49:00'),
(5, 'PJM-20261016-0001', 5, '4000000.00', 8, '1.50', '480000.00', '4480000.00', '560000.00', '4480000.00', 'Tambahan modal warung sembako', 'disetujui', '2026-10-16', 7, 1, '2026-10-17 01:09:00', 'Riwayat simpanan baik', NULL, NULL, NULL, '2026-10-16 02:50:00', '2026-10-17 01:09:00'),
(6, 'PJM-20261019-0001', 6, '6000000.00', 12, '1.50', '1080000.00', '7080000.00', '590000.00', '7080000.00', 'Biaya pendidikan anak masuk kuliah', 'diajukan', '2026-10-19', 8, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-19 07:07:00', '2026-10-19 07:07:00'),
(7, 'PJM-20260925-0001', 7, '25000000.00', 24, '1.50', '9000000.00', '34000000.00', '1416666.00', '34000000.00', 'Renovasi rumah', 'ditolak', '2026-09-25', 2, 1, '2026-09-26 06:17:00', 'Plafon melebihi kemampuan bayar berdasarkan simpanan', NULL, NULL, NULL, '2026-09-25 02:09:00', '2026-09-26 06:17:00');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `simpanan`
--

CREATE TABLE `simpanan` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_transaksi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anggota_id` bigint UNSIGNED NOT NULL,
  `jenis` enum('pokok','wajib','sukarela') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('setor','tarik') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `saldo_setelah` decimal(15,2) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `petugas_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `simpanan`
--

INSERT INTO `simpanan` (`id`, `kode_transaksi`, `anggota_id`, `jenis`, `tipe`, `jumlah`, `saldo_setelah`, `tanggal`, `keterangan`, `petugas_id`, `created_at`, `updated_at`) VALUES
(1, 'STR-20260403-0001', 1, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-03', 'Simpanan pokok saat bergabung', 2, '2026-04-03 02:54:00', '2026-04-03 02:54:00'),
(2, 'STR-20260407-0001', 2, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-07', 'Simpanan pokok saat bergabung', 2, '2026-04-07 02:20:00', '2026-04-07 02:20:00'),
(3, 'STR-20260411-0001', 3, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-11', 'Simpanan pokok saat bergabung', 2, '2026-04-11 02:12:00', '2026-04-11 02:12:00'),
(4, 'STR-20260415-0001', 4, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-15', 'Simpanan pokok saat bergabung', 2, '2026-04-15 08:10:00', '2026-04-15 08:10:00'),
(5, 'STR-20260419-0001', 5, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-19', 'Simpanan pokok saat bergabung', 2, '2026-04-19 03:05:00', '2026-04-19 03:05:00'),
(6, 'STR-20260423-0001', 6, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-23', 'Simpanan pokok saat bergabung', 2, '2026-04-23 04:41:00', '2026-04-23 04:41:00'),
(7, 'STR-20260427-0001', 7, 'pokok', 'setor', '100000.00', '100000.00', '2026-04-27', 'Simpanan pokok saat bergabung', 2, '2026-04-27 08:46:00', '2026-04-27 08:46:00'),
(8, 'STR-20260501-0001', 8, 'pokok', 'setor', '100000.00', '100000.00', '2026-05-01', 'Simpanan pokok saat bergabung', 2, '2026-05-01 04:52:00', '2026-05-01 04:52:00'),
(9, 'STR-20260505-0001', 9, 'pokok', 'setor', '100000.00', '100000.00', '2026-05-05', 'Simpanan pokok saat bergabung', 2, '2026-05-05 04:00:00', '2026-05-05 04:00:00'),
(10, 'STR-20260509-0001', 10, 'pokok', 'setor', '100000.00', '100000.00', '2026-05-09', 'Simpanan pokok saat bergabung', 2, '2026-05-09 04:22:00', '2026-05-09 04:22:00'),
(11, 'STR-20260513-0001', 11, 'pokok', 'setor', '100000.00', '100000.00', '2026-05-13', 'Simpanan pokok saat bergabung', 2, '2026-05-13 06:37:00', '2026-05-13 06:37:00'),
(12, 'STR-20260517-0001', 12, 'pokok', 'setor', '100000.00', '100000.00', '2026-05-17', 'Simpanan pokok saat bergabung', 2, '2026-05-17 04:39:00', '2026-05-17 04:39:00'),
(13, 'STR-20260503-0001', 1, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-03', 'Simpanan wajib Mei 2026', 2, '2026-05-03 03:38:00', '2026-05-03 03:38:00'),
(14, 'STR-20260506-0001', 2, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-06', 'Simpanan wajib Mei 2026', 2, '2026-05-06 03:14:00', '2026-05-06 03:14:00'),
(15, 'STR-20260506-0002', 2, 'sukarela', 'setor', '550000.00', '550000.00', '2026-05-06', NULL, 2, '2026-05-06 03:14:00', '2026-05-06 03:14:00'),
(16, 'STR-20260510-0001', 3, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-10', 'Simpanan wajib Mei 2026', 2, '2026-05-10 04:29:00', '2026-05-10 04:29:00'),
(17, 'STR-20260504-0001', 4, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-04', 'Simpanan wajib Mei 2026', 2, '2026-05-04 08:41:00', '2026-05-04 08:41:00'),
(18, 'STR-20260503-0002', 5, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-03', 'Simpanan wajib Mei 2026', 2, '2026-05-03 07:49:00', '2026-05-03 07:49:00'),
(19, 'STR-20260505-0002', 6, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-05', 'Simpanan wajib Mei 2026', 2, '2026-05-05 05:21:00', '2026-05-05 05:21:00'),
(20, 'STR-20260505-0003', 6, 'sukarela', 'setor', '700000.00', '700000.00', '2026-05-05', NULL, 2, '2026-05-05 05:21:00', '2026-05-05 05:21:00'),
(21, 'STR-20260506-0003', 7, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-06', 'Simpanan wajib Mei 2026', 2, '2026-05-06 02:00:00', '2026-05-06 02:00:00'),
(22, 'STR-20260506-0004', 7, 'sukarela', 'setor', '450000.00', '450000.00', '2026-05-06', NULL, 2, '2026-05-06 02:00:00', '2026-05-06 02:00:00'),
(23, 'STR-20260507-0001', 8, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-07', 'Simpanan wajib Mei 2026', 2, '2026-05-07 04:21:00', '2026-05-07 04:21:00'),
(24, 'STR-20260503-0003', 9, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-03', 'Simpanan wajib Mei 2026', 2, '2026-05-03 02:15:00', '2026-05-03 02:15:00'),
(25, 'STR-20260508-0001', 10, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-08', 'Simpanan wajib Mei 2026', 2, '2026-05-08 01:05:00', '2026-05-08 01:05:00'),
(26, 'STR-20260508-0002', 10, 'sukarela', 'setor', '350000.00', '350000.00', '2026-05-08', NULL, 2, '2026-05-08 01:05:00', '2026-05-08 01:05:00'),
(27, 'STR-20260507-0002', 11, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-07', 'Simpanan wajib Mei 2026', 2, '2026-05-07 04:50:00', '2026-05-07 04:50:00'),
(28, 'STR-20260507-0003', 11, 'sukarela', 'setor', '150000.00', '150000.00', '2026-05-07', NULL, 2, '2026-05-07 04:50:00', '2026-05-07 04:50:00'),
(29, 'STR-20260501-0002', 12, 'wajib', 'setor', '50000.00', '50000.00', '2026-05-01', 'Simpanan wajib Mei 2026', 2, '2026-05-01 01:50:00', '2026-05-01 01:50:00'),
(30, 'STR-20260602-0001', 1, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-02', 'Simpanan wajib Juni 2026', 2, '2026-06-02 08:04:00', '2026-06-02 08:04:00'),
(31, 'STR-20260602-0002', 1, 'sukarela', 'setor', '1000000.00', '1000000.00', '2026-06-02', NULL, 2, '2026-06-02 08:04:00', '2026-06-02 08:04:00'),
(32, 'STR-20260609-0001', 2, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-09', 'Simpanan wajib Juni 2026', 2, '2026-06-09 03:18:00', '2026-06-09 03:18:00'),
(33, 'STR-20260602-0003', 3, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-02', 'Simpanan wajib Juni 2026', 2, '2026-06-02 01:23:00', '2026-06-02 01:23:00'),
(34, 'STR-20260605-0001', 4, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-05', 'Simpanan wajib Juni 2026', 2, '2026-06-05 06:46:00', '2026-06-05 06:46:00'),
(35, 'STR-20260609-0002', 5, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-09', 'Simpanan wajib Juni 2026', 2, '2026-06-09 07:33:00', '2026-06-09 07:33:00'),
(36, 'STR-20260608-0001', 6, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-08', 'Simpanan wajib Juni 2026', 2, '2026-06-08 03:08:00', '2026-06-08 03:08:00'),
(37, 'STR-20260604-0001', 7, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-04', 'Simpanan wajib Juni 2026', 2, '2026-06-04 03:38:00', '2026-06-04 03:38:00'),
(38, 'STR-20260604-0002', 7, 'sukarela', 'setor', '500000.00', '950000.00', '2026-06-04', NULL, 2, '2026-06-04 03:38:00', '2026-06-04 03:38:00'),
(39, 'STR-20260602-0004', 8, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-02', 'Simpanan wajib Juni 2026', 2, '2026-06-02 03:00:00', '2026-06-02 03:00:00'),
(40, 'STR-20260602-0005', 8, 'sukarela', 'setor', '300000.00', '300000.00', '2026-06-02', NULL, 2, '2026-06-02 03:00:00', '2026-06-02 03:00:00'),
(41, 'STR-20260606-0001', 9, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-06', 'Simpanan wajib Juni 2026', 2, '2026-06-06 06:02:00', '2026-06-06 06:02:00'),
(42, 'STR-20260606-0002', 9, 'sukarela', 'setor', '800000.00', '800000.00', '2026-06-06', NULL, 2, '2026-06-06 06:02:00', '2026-06-06 06:02:00'),
(43, 'STR-20260603-0001', 10, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-03', 'Simpanan wajib Juni 2026', 2, '2026-06-03 07:25:00', '2026-06-03 07:25:00'),
(44, 'STR-20260603-0002', 10, 'sukarela', 'setor', '900000.00', '1250000.00', '2026-06-03', NULL, 2, '2026-06-03 07:25:00', '2026-06-03 07:25:00'),
(45, 'STR-20260609-0003', 11, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-09', 'Simpanan wajib Juni 2026', 2, '2026-06-09 04:46:00', '2026-06-09 04:46:00'),
(46, 'STR-20260604-0003', 12, 'wajib', 'setor', '50000.00', '100000.00', '2026-06-04', 'Simpanan wajib Juni 2026', 2, '2026-06-04 01:38:00', '2026-06-04 01:38:00'),
(47, 'STR-20260707-0001', 1, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-07', 'Simpanan wajib Juli 2026', 2, '2026-07-07 02:14:00', '2026-07-07 02:14:00'),
(48, 'STR-20260707-0002', 2, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-07', 'Simpanan wajib Juli 2026', 2, '2026-07-07 02:00:00', '2026-07-07 02:00:00'),
(49, 'STR-20260708-0001', 3, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-08', 'Simpanan wajib Juli 2026', 2, '2026-07-08 07:37:00', '2026-07-08 07:37:00'),
(50, 'STR-20260705-0001', 4, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-05', 'Simpanan wajib Juli 2026', 2, '2026-07-05 05:59:00', '2026-07-05 05:59:00'),
(51, 'STR-20260704-0001', 5, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-04', 'Simpanan wajib Juli 2026', 2, '2026-07-04 01:36:00', '2026-07-04 01:36:00'),
(52, 'STR-20260704-0002', 6, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-04', 'Simpanan wajib Juli 2026', 2, '2026-07-04 06:02:00', '2026-07-04 06:02:00'),
(53, 'STR-20260709-0001', 7, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-09', 'Simpanan wajib Juli 2026', 2, '2026-07-09 06:26:00', '2026-07-09 06:26:00'),
(54, 'STR-20260709-0002', 7, 'sukarela', 'setor', '800000.00', '1750000.00', '2026-07-09', NULL, 2, '2026-07-09 06:26:00', '2026-07-09 06:26:00'),
(55, 'STR-20260701-0001', 8, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-01', 'Simpanan wajib Juli 2026', 2, '2026-07-01 04:55:00', '2026-07-01 04:55:00'),
(56, 'STR-20260705-0002', 9, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-05', 'Simpanan wajib Juli 2026', 2, '2026-07-05 04:07:00', '2026-07-05 04:07:00'),
(57, 'STR-20260701-0002', 10, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-01', 'Simpanan wajib Juli 2026', 2, '2026-07-01 03:19:00', '2026-07-01 03:19:00'),
(58, 'STR-20260701-0003', 10, 'sukarela', 'setor', '150000.00', '1400000.00', '2026-07-01', NULL, 2, '2026-07-01 03:19:00', '2026-07-01 03:19:00'),
(59, 'STR-20260701-0004', 11, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-01', 'Simpanan wajib Juli 2026', 2, '2026-07-01 06:54:00', '2026-07-01 06:54:00'),
(60, 'STR-20260702-0001', 12, 'wajib', 'setor', '50000.00', '150000.00', '2026-07-02', 'Simpanan wajib Juli 2026', 2, '2026-07-02 01:12:00', '2026-07-02 01:12:00'),
(61, 'STR-20260810-0001', 1, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-10', 'Simpanan wajib Agustus 2026', 2, '2026-08-10 05:27:00', '2026-08-10 05:27:00'),
(62, 'STR-20260806-0001', 2, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-06', 'Simpanan wajib Agustus 2026', 2, '2026-08-06 01:48:00', '2026-08-06 01:48:00'),
(63, 'STR-20260801-0001', 3, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-01', 'Simpanan wajib Agustus 2026', 2, '2026-08-01 05:02:00', '2026-08-01 05:02:00'),
(64, 'STR-20260805-0001', 4, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-05', 'Simpanan wajib Agustus 2026', 2, '2026-08-05 08:21:00', '2026-08-05 08:21:00'),
(65, 'STR-20260801-0002', 5, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-01', 'Simpanan wajib Agustus 2026', 2, '2026-08-01 04:09:00', '2026-08-01 04:09:00'),
(66, 'STR-20260802-0001', 6, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-02', 'Simpanan wajib Agustus 2026', 2, '2026-08-02 04:07:00', '2026-08-02 04:07:00'),
(67, 'STR-20260802-0002', 7, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-02', 'Simpanan wajib Agustus 2026', 2, '2026-08-02 02:02:00', '2026-08-02 02:02:00'),
(68, 'STR-20260802-0003', 7, 'sukarela', 'setor', '400000.00', '2150000.00', '2026-08-02', NULL, 2, '2026-08-02 02:02:00', '2026-08-02 02:02:00'),
(69, 'STR-20260802-0004', 8, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-02', 'Simpanan wajib Agustus 2026', 2, '2026-08-02 06:36:00', '2026-08-02 06:36:00'),
(70, 'STR-20260806-0002', 9, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-06', 'Simpanan wajib Agustus 2026', 2, '2026-08-06 03:10:00', '2026-08-06 03:10:00'),
(71, 'STR-20260806-0003', 9, 'sukarela', 'setor', '600000.00', '1400000.00', '2026-08-06', NULL, 2, '2026-08-06 03:10:00', '2026-08-06 03:10:00'),
(72, 'STR-20260803-0001', 10, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-03', 'Simpanan wajib Agustus 2026', 2, '2026-08-03 01:45:00', '2026-08-03 01:45:00'),
(73, 'STR-20260804-0001', 11, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-04', 'Simpanan wajib Agustus 2026', 2, '2026-08-04 05:44:00', '2026-08-04 05:44:00'),
(74, 'STR-20260804-0002', 11, 'sukarela', 'setor', '450000.00', '600000.00', '2026-08-04', NULL, 2, '2026-08-04 05:44:00', '2026-08-04 05:44:00'),
(75, 'STR-20260809-0001', 12, 'wajib', 'setor', '50000.00', '200000.00', '2026-08-09', 'Simpanan wajib Agustus 2026', 2, '2026-08-09 03:44:00', '2026-08-09 03:44:00'),
(76, 'STR-20260909-0001', 1, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-09', 'Simpanan wajib September 2026', 2, '2026-09-09 07:01:00', '2026-09-09 07:01:00'),
(77, 'STR-20260906-0001', 2, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-06', 'Simpanan wajib September 2026', 2, '2026-09-06 06:51:00', '2026-09-06 06:51:00'),
(78, 'STR-20260901-0001', 3, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-01', 'Simpanan wajib September 2026', 2, '2026-09-01 04:14:00', '2026-09-01 04:14:00'),
(79, 'STR-20260901-0002', 3, 'sukarela', 'setor', '400000.00', '400000.00', '2026-09-01', NULL, 2, '2026-09-01 04:14:00', '2026-09-01 04:14:00'),
(80, 'STR-20260904-0001', 4, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-04', 'Simpanan wajib September 2026', 2, '2026-09-04 02:34:00', '2026-09-04 02:34:00'),
(81, 'STR-20260904-0002', 4, 'sukarela', 'setor', '800000.00', '800000.00', '2026-09-04', NULL, 2, '2026-09-04 02:34:00', '2026-09-04 02:34:00'),
(82, 'STR-20260903-0001', 5, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-03', 'Simpanan wajib September 2026', 2, '2026-09-03 07:53:00', '2026-09-03 07:53:00'),
(83, 'STR-20260904-0003', 6, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-04', 'Simpanan wajib September 2026', 2, '2026-09-04 04:14:00', '2026-09-04 04:14:00'),
(84, 'STR-20260909-0002', 7, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-09', 'Simpanan wajib September 2026', 2, '2026-09-09 03:44:00', '2026-09-09 03:44:00'),
(85, 'STR-20260907-0001', 8, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-07', 'Simpanan wajib September 2026', 2, '2026-09-07 05:56:00', '2026-09-07 05:56:00'),
(86, 'STR-20260903-0002', 9, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-03', 'Simpanan wajib September 2026', 2, '2026-09-03 05:01:00', '2026-09-03 05:01:00'),
(87, 'STR-20260909-0003', 10, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-09', 'Simpanan wajib September 2026', 2, '2026-09-09 08:12:00', '2026-09-09 08:12:00'),
(88, 'STR-20260908-0001', 11, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-08', 'Simpanan wajib September 2026', 2, '2026-09-08 06:03:00', '2026-09-08 06:03:00'),
(89, 'STR-20260905-0001', 12, 'wajib', 'setor', '50000.00', '250000.00', '2026-09-05', 'Simpanan wajib September 2026', 2, '2026-09-05 06:08:00', '2026-09-05 06:08:00'),
(90, 'STR-20261008-0001', 1, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-08', 'Simpanan wajib Oktober 2026', 2, '2026-10-08 06:00:00', '2026-10-08 06:00:00'),
(91, 'STR-20261004-0001', 2, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-04', 'Simpanan wajib Oktober 2026', 2, '2026-10-04 08:45:00', '2026-10-04 08:45:00'),
(92, 'STR-20261009-0001', 3, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-09', 'Simpanan wajib Oktober 2026', 2, '2026-10-09 03:53:00', '2026-10-09 03:53:00'),
(93, 'STR-20261009-0002', 4, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-09', 'Simpanan wajib Oktober 2026', 2, '2026-10-09 08:40:00', '2026-10-09 08:40:00'),
(94, 'STR-20261006-0001', 5, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-06', 'Simpanan wajib Oktober 2026', 2, '2026-10-06 05:19:00', '2026-10-06 05:19:00'),
(95, 'STR-20261004-0002', 6, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-04', 'Simpanan wajib Oktober 2026', 2, '2026-10-04 08:13:00', '2026-10-04 08:13:00'),
(96, 'STR-20261008-0002', 7, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-08', 'Simpanan wajib Oktober 2026', 2, '2026-10-08 03:49:00', '2026-10-08 03:49:00'),
(97, 'STR-20261008-0003', 8, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-08', 'Simpanan wajib Oktober 2026', 2, '2026-10-08 01:59:00', '2026-10-08 01:59:00'),
(98, 'STR-20261003-0001', 9, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-03', 'Simpanan wajib Oktober 2026', 2, '2026-10-03 02:35:00', '2026-10-03 02:35:00'),
(99, 'STR-20261002-0001', 10, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-02', 'Simpanan wajib Oktober 2026', 2, '2026-10-02 02:51:00', '2026-10-02 02:51:00'),
(100, 'STR-20261002-0002', 10, 'sukarela', 'setor', '500000.00', '1900000.00', '2026-10-02', NULL, 2, '2026-10-02 02:51:00', '2026-10-02 02:51:00'),
(101, 'STR-20261009-0003', 11, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-09', 'Simpanan wajib Oktober 2026', 2, '2026-10-09 04:17:00', '2026-10-09 04:17:00'),
(102, 'STR-20261009-0004', 11, 'sukarela', 'setor', '700000.00', '1300000.00', '2026-10-09', NULL, 2, '2026-10-09 04:17:00', '2026-10-09 04:17:00'),
(103, 'STR-20261002-0003', 12, 'wajib', 'setor', '50000.00', '300000.00', '2026-10-02', 'Simpanan wajib Oktober 2026', 2, '2026-10-02 06:38:00', '2026-10-02 06:38:00'),
(104, 'TRK-20261016-0001', 9, 'sukarela', 'tarik', '700000.00', '700000.00', '2026-10-16', 'Penarikan kebutuhan keluarga', 2, '2026-10-16 04:01:00', '2026-10-16 04:01:00'),
(105, 'TRK-20261019-0001', 11, 'sukarela', 'tarik', '650000.00', '650000.00', '2026-10-19', 'Penarikan kebutuhan keluarga', 2, '2026-10-19 06:04:00', '2026-10-19 06:04:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Koperasi', 'admin@koperasiku.test', '2026-10-20 08:05:40', '$2y$12$gDgdZpMzwssAs60iAilW3.PYDyihaQVNcLe0fH4mXVOJbxaRDP87a', 'admin', 1, NULL, 'dQYUOG7MUU', '2026-10-20 08:05:41', '2026-10-20 08:05:41'),
(2, 'Siti Rahmawati', 'petugas@koperasiku.test', '2026-10-20 08:05:41', '$2y$12$cGDjCUOmQk3R31sMggIsUuIbsoNrpIxKnFO01huILYiFcOdr.eFeC', 'petugas', 1, NULL, 'OnDEXVfjLj', '2026-10-20 08:05:41', '2026-10-20 08:05:41'),
(3, 'Budi Santoso', 'anggota@koperasiku.test', NULL, '$2y$12$UXQL.cdz9q6YIbziPiIzke8PyfcyHKUsRClHcn6UUK1ix0XAD4pou', 'anggota', 1, NULL, NULL, '2026-04-03 02:54:00', '2026-04-03 02:54:00'),
(4, 'Syahrini Maimunah Widiastuti M.Ak', 'anggota1@koperasiku.test', NULL, '$2y$12$a4PNeIvAVSAF.Xo47EVoPuxrX7KlSQLUc0z6KvCNeott.iM/O1VYS', 'anggota', 1, NULL, NULL, '2026-04-07 02:20:00', '2026-04-07 02:20:00'),
(5, 'Faizah Halima Mulyani M.Ak', 'anggota2@koperasiku.test', NULL, '$2y$12$6A7wBCpDMeyn1D6MevYn3OMrk6DLdYY.75v0CNFiCVEyFRc9A4M1K', 'anggota', 1, NULL, NULL, '2026-04-11 02:12:00', '2026-04-11 02:12:00'),
(6, 'Caket Iswahyudi', 'anggota3@koperasiku.test', NULL, '$2y$12$VJkpG4M/J2l/j7BiCXV/2er/HMilQIoZA1RIBy7p8hWu5Pc3/gv5y', 'anggota', 1, NULL, NULL, '2026-04-15 08:10:00', '2026-04-15 08:10:00'),
(7, 'Zahra Ika Wahyuni', 'anggota4@koperasiku.test', NULL, '$2y$12$lL1Pr1dq.WLIR/gDHqoLQ.HtRB1bDKdBmJL15Y.CNBadpsDwiiJF2', 'anggota', 1, NULL, NULL, '2026-04-19 03:05:00', '2026-04-19 03:05:00'),
(8, 'Kala Mahendra', 'anggota5@koperasiku.test', NULL, '$2y$12$IKhnwIrkwgtZPhvUUhm8Fuqn4kOfEvh6L0xefFq6czA5cN9SiezkC', 'anggota', 1, NULL, NULL, '2026-04-23 04:41:00', '2026-04-23 04:41:00'),
(9, 'Laras Melani', 'anggota6@koperasiku.test', NULL, '$2y$12$NQRcwdcv7MQpgFEBg18ovO2CYYuLaJ3swDzT0tZzh1tIqyRJG9fkC', 'anggota', 1, NULL, NULL, '2026-04-27 08:46:00', '2026-04-27 08:46:00'),
(10, 'Gamani Lazuardi', 'pendaftar1@koperasiku.test', NULL, '$2y$12$UUfKRVbWT6/PPR6RqH.ke.ZZtG2H.gq9XAJC3LYNeDSYvE2pXBrS.', 'anggota', 1, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00'),
(11, 'Clara Vivi Mardhiyah S.Pt', 'pendaftar2@koperasiku.test', NULL, '$2y$12$gSfqe5boA8Ua8G8IZ2i2LuOU8k69cCtc5xqCA8/eStGbOte8n8XtS', 'anggota', 1, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00'),
(12, 'Liman Ozy Saptono', 'pendaftar3@koperasiku.test', NULL, '$2y$12$jh/XGcM7BN.QE2O/FLOQUuuCwNvUhofWKuteFOgAcd7rZal9KlV02', 'anggota', 1, NULL, NULL, '2026-10-18 04:10:00', '2026-10-18 04:10:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anggota_nik_unique` (`nik`),
  ADD UNIQUE KEY `anggota_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `anggota_no_anggota_unique` (`no_anggota`),
  ADD KEY `anggota_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  ADD KEY `anggota_nama_index` (`nama`),
  ADD KEY `anggota_status_index` (`status`);

--
-- Indexes for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `angsuran_pinjaman_id_angsuran_ke_unique` (`pinjaman_id`,`angsuran_ke`),
  ADD UNIQUE KEY `angsuran_kode_transaksi_unique` (`kode_transaksi`),
  ADD KEY `angsuran_petugas_id_foreign` (`petugas_id`),
  ADD KEY `angsuran_jatuh_tempo_index` (`jatuh_tempo`),
  ADD KEY `angsuran_tanggal_bayar_index` (`tanggal_bayar`),
  ADD KEY `angsuran_status_index` (`status`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_subjek_type_subjek_id_index` (`subjek_type`,`subjek_id`),
  ADD KEY `audit_logs_aksi_index` (`aksi`),
  ADD KEY `audit_logs_created_at_index` (`created_at`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pinjaman_kode_pinjaman_unique` (`kode_pinjaman`),
  ADD KEY `pinjaman_diajukan_oleh_foreign` (`diajukan_oleh`),
  ADD KEY `pinjaman_diputuskan_oleh_foreign` (`diputuskan_oleh`),
  ADD KEY `pinjaman_dicairkan_oleh_foreign` (`dicairkan_oleh`),
  ADD KEY `pinjaman_anggota_id_status_index` (`anggota_id`,`status`),
  ADD KEY `pinjaman_status_index` (`status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `simpanan_kode_transaksi_unique` (`kode_transaksi`),
  ADD KEY `simpanan_petugas_id_foreign` (`petugas_id`),
  ADD KEY `simpanan_anggota_id_jenis_index` (`anggota_id`,`jenis`),
  ADD KEY `simpanan_tanggal_index` (`tanggal`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `angsuran`
--
ALTER TABLE `angsuran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `simpanan`
--
ALTER TABLE `simpanan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `anggota_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `anggota_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `angsuran_pinjaman_id_foreign` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `pinjaman_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pinjaman_diajukan_oleh_foreign` FOREIGN KEY (`diajukan_oleh`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pinjaman_dicairkan_oleh_foreign` FOREIGN KEY (`dicairkan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pinjaman_diputuskan_oleh_foreign` FOREIGN KEY (`diputuskan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD CONSTRAINT `simpanan_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `simpanan_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
