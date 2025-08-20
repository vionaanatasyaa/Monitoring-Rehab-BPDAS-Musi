-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2025 at 09:37 AM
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
-- Database: `lavio`
--

-- --------------------------------------------------------

--
-- Table structure for table `instansi`
--

CREATE TABLE `instansi` (
  `id_instansi` int(11) NOT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `tentang` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `nama_pengirim` varchar(255) NOT NULL,
  `subjek` varchar(255) NOT NULL,
  `isi_pesan` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('PENDING','SELESAI') NOT NULL DEFAULT 'PENDING',
  `admin_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `user_id`, `nama_pengirim`, `subjek`, `isi_pesan`, `created_at`, `updated_at`, `status`, `admin_notes`) VALUES
(14, 3, 'Zidhan', 'Eror sistem', 'saya perlu banyak data', '2025-06-17 16:58:41', '2025-06-17 16:58:59', 'SELESAI', NULL),
(15, 3, 'Zidhan', 'Eror sistem', 'berikan data lengkap', '2025-06-17 17:03:36', '2025-06-17 17:07:29', 'SELESAI', NULL),
(16, 3, 'Zidhan', 'saya tidak bisa menginput data ke sistem', 'saya tidak bisa menginput data ke sistem', '2025-06-17 17:16:04', '2025-06-17 17:16:34', 'SELESAI', 'perbaiki'),
(17, 3, 'Zidhan', 'saya tidak bisa menginput data ke sistem', 'saya tidak bisa menginput data ke sistem', '2025-06-17 17:16:11', '2025-06-17 17:16:11', 'PENDING', NULL),
(18, 3, 'Zidhan', 'saya tidak bisa menginput data ke sistem', 'saya tidak bisa menginput data ke sistem', '2025-06-17 17:16:16', '2025-06-17 17:16:16', 'PENDING', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tahap1`
--

CREATE TABLE `tahap1` (
  `id_rehabilitasi` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nama_pemegang` varchar(50) NOT NULL,
  `alamat_kantor` varchar(100) NOT NULL,
  `narahubung` varchar(30) NOT NULL,
  `nomor_HP` int(13) NOT NULL,
  `jenis_PPKH` varchar(100) NOT NULL,
  `luas` varchar(20) NOT NULL,
  `no_SK` varchar(20) NOT NULL,
  `tanggal_SK` date NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `desa` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `kabupaten` varchar(50) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `file_sk` varchar(1000) NOT NULL,
  `peta_PPKH` varchar(1000) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `no_surat_usulan_penlok` varchar(255) NOT NULL,
  `tanggal_surat_usulan_penlok` date NOT NULL,
  `file_surat_usulan_penlok` varchar(255) NOT NULL,
  `no_sk_penlok` varchar(255) NOT NULL,
  `tanggal_sk_penlok` date NOT NULL,
  `luas_penlok` decimal(10,2) NOT NULL,
  `desa_penlok1` varchar(255) NOT NULL,
  `kecamatan_penlok1` varchar(255) NOT NULL,
  `kabupaten_penlok1` varchar(255) NOT NULL,
  `provinsi_penlok1` varchar(255) NOT NULL,
  `desa_penlok2` varchar(255) DEFAULT NULL,
  `kecamatan_penlok2` varchar(255) DEFAULT NULL,
  `kabupaten_penlok2` varchar(255) DEFAULT NULL,
  `provinsi_penlok2` varchar(255) DEFAULT NULL,
  `desa_penlok3` varchar(255) DEFAULT NULL,
  `kecamatan_penlok3` varchar(255) DEFAULT NULL,
  `kabupaten_penlok3` varchar(255) DEFAULT NULL,
  `provinsi_penlok3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahap1`
--

INSERT INTO `tahap1` (`id_rehabilitasi`, `email`, `nama_pemegang`, `alamat_kantor`, `narahubung`, `nomor_HP`, `jenis_PPKH`, `luas`, `no_SK`, `tanggal_SK`, `lokasi`, `desa`, `kecamatan`, `kabupaten`, `provinsi`, `user_id`, `file_sk`, `peta_PPKH`, `created_at`, `updated_at`, `no_surat_usulan_penlok`, `tanggal_surat_usulan_penlok`, `file_surat_usulan_penlok`, `no_sk_penlok`, `tanggal_sk_penlok`, `luas_penlok`, `desa_penlok1`, `kecamatan_penlok1`, `kabupaten_penlok1`, `provinsi_penlok1`, `desa_penlok2`, `kecamatan_penlok2`, `kabupaten_penlok2`, `provinsi_penlok2`, `desa_penlok3`, `kecamatan_penlok3`, `kabupaten_penlok3`, `provinsi_penlok3`) VALUES
(26, 'pionath30@gmail.com', 'Viona Anatasya', 'Jalan Lunjuk Jaya, Palembang', '', 89676388, '[]', '', '', '2025-07-24', '', '', '', 'Kota Palembang', 'sumatera selatan', 3, '', '', '2025-07-24 17:21:25', '2025-07-24 17:21:25', '', '0000-00-00', '', '', '0000-00-00', 0.00, '', '', 'Kota Palembang', 'sumatera selatan', '', '', 'Kota Palembang', 'sumatera selatan', '', '', 'Kota Palembang', 'sumatera selatan'),
(27, 'pionath30@gmail.com', '', 'Jalan Lunjuk Jaya, Palembang', '', 89676388, '[]', '', '', '0000-00-00', '', '', '', 'Kota Palembang', 'sumatera selatan', 3, '', '', '2025-07-24 17:22:08', '2025-07-24 17:22:08', '', '0000-00-00', '', '', '0000-00-00', 0.00, '', '', 'Kota Palembang', 'sumatera selatan', '', '', 'Kota Palembang', 'sumatera selatan', '', '', 'Kota Palembang', 'sumatera selatan');

-- --------------------------------------------------------

--
-- Table structure for table `tahap2`
--

CREATE TABLE `tahap2` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `status` enum('Pending','diproses','Disetujui','Ditolak') DEFAULT 'diproses',
  `catatan_admin` text DEFAULT NULL,
  `file_sk_penlok` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahap2`
--

INSERT INTO `tahap2` (`id`, `submission_id`, `status`, `catatan_admin`, `file_sk_penlok`, `created_at`, `updated_at`) VALUES
(3, 26, 'diproses', NULL, NULL, '2025-07-24 17:21:25', '2025-07-24 17:21:25'),
(4, 27, 'diproses', NULL, NULL, '2025-07-24 17:22:08', '2025-07-24 17:22:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status_user` enum('user','admin','pimpinan') NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `foto_profil` varchar(255) DEFAULT 'uploads/default_profile.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `status_user`, `full_name`, `email`, `created_at`, `updated_at`, `foto_profil`) VALUES
(2, 'dirjen', '$2y$10$cqYYfFr2z/A8sDwWEGpPiuUomh1VcSC6O3PgVt4XAI/AoNvtYhzpa', 'admin', 'DIRJEN PDASRH', 'dirjenpdasrh@gmail.com', '2025-06-04 02:30:24', '2025-07-23 09:34:48', 'uploads/profiles/1750182946_cb7e83de837c728a2f83.jpg'),
(3, 'ppkh', '$2y$10$g41aMjS4B.nAncqdiH5hX.SjEVHnofZRsrob3eHlFRnQ81ZxTjnNm', 'user', 'PEMEGANG PPKH', 'Pemegangppkh@gmail.com', '2025-06-04 03:29:36', '2025-07-24 03:22:15', 'uploads/profiles/1753352535_fa7a8761a16f9342a5e9.jpg'),
(9, 'bpdas', '$2y$10$X1sjJTM/UJNNIFqetd30w.71UsLR.ZxwrzQMUkO1oIM45WKwgOQTK', 'pimpinan', 'BPDAS MUSI', 'bpdasmusi@gmail.com', '2025-06-16 11:43:57', '2025-07-23 09:33:39', 'uploads/profiles/1750163326_d4b6f61c0324819e0995.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `instansi`
--
ALTER TABLE `instansi`
  ADD PRIMARY KEY (`id_instansi`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tahap1`
--
ALTER TABLE `tahap1`
  ADD PRIMARY KEY (`id_rehabilitasi`),
  ADD KEY `fk_tahap1_user_id` (`user_id`);

--
-- Indexes for table `tahap2`
--
ALTER TABLE `tahap2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `submission_id` (`submission_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_status_user` (`status_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `instansi`
--
ALTER TABLE `instansi`
  MODIFY `id_instansi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tahap1`
--
ALTER TABLE `tahap1`
  MODIFY `id_rehabilitasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tahap2`
--
ALTER TABLE `tahap2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tahap1`
--
ALTER TABLE `tahap1`
  ADD CONSTRAINT `fk_tahap1_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tahap2`
--
ALTER TABLE `tahap2`
  ADD CONSTRAINT `fk_submission_id_tahap1` FOREIGN KEY (`submission_id`) REFERENCES `tahap1` (`id_rehabilitasi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
