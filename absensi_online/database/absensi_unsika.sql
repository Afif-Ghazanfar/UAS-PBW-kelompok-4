-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 16, 2026 at 06:26 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi_unsika`
--

CREATE DATABASE IF NOT EXISTS `absensi_unsika` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `absensi_unsika`;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `absensi`;
DROP TABLE IF EXISTS `jadwal`;
DROP TABLE IF EXISTS `mata_kuliah`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS=1;

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `jadwal_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_absen` time NOT NULL,
  `status` enum('hadir','telat','alpha','sakit','izin') DEFAULT 'hadir',
  `lokasi` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int NOT NULL,
  `mk_id` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(20) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `mk_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`, `jurusan`) VALUES
(1, 1, 'Senin', '07:30:00', '10:00:00', 'Lab Dasar 2', 'Informatika'),
(2, 2, 'Selasa', '10:00:00', '12:30:00', 'Lab Dasar 2', 'Informatika'),
(3, 3, 'Selasa', '13:00:00', '15:30:00', 'Ruang 4.77', 'Informatika'),
(4, 4, 'Rabu', '10:00:00', '12:30:00', 'Ruang 4.78', 'Informatika'),
(5, 5, 'Rabu', '12:30:00', '15:00:00', 'Ruang 4.77', 'Informatika'),
(6, 6, 'Kamis', '10:00:00', '12:30:00', 'Lab Dasar 1', 'Informatika'),
(7, 7, 'Kamis', '13:20:00', '15:50:00', 'Ruang 4.75', 'Informatika'),
(8, 8, 'Senin', '12:30:00', '15:00:00', 'Ruangan 4.77', 'Informatika');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id` int NOT NULL,
  `kode_mk` varchar(10) NOT NULL,
  `nama_mk` varchar(100) NOT NULL,
  `semester` int DEFAULT NULL,
  `dosen_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id`, `kode_mk`, `nama_mk`, `semester`, `dosen_id`) VALUES
(1, 'IF2301', 'Sistem Operasi', 4, 4),
(2, 'IF2302', 'Pemrograman Berbasis Web', 4, 5),
(3, 'IF2303', 'Analisis Desain Algoritma', 4, 6),
(4, 'IF2304', 'Rekayasa Perangkat Lunak', 4, 7),
(5, 'IF2305', 'Embedded Intelligent Systems', 4, 8),
(6, 'IF2306', 'Kecerdasan Buatan', 4, 9),
(7, 'IF2307', 'Statistika dan Probabilitas', 4, 10),
(8, 'IF2308', 'Basis Data', 4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `npm` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `password_asli` varchar(100) DEFAULT NULL,
  `role` enum('mahasiswa','dosen','admin') DEFAULT 'mahasiswa',
  `jurusan` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `npm`, `nama`, `password`, `password_asli`, `role`, `jurusan`, `tgl_lahir`) VALUES
(1, 'Abdul.Aziz@gmail.com', '2410631170051', 'Abdul Aziz Awan', 'd33f67c5652acb3fac99b9dc16bea0c1', '0051', 'mahasiswa', 'Informatika', '2000-01-01'),
(2, 'Afif.Ghazanfar@gmail.com', '2410631170054', 'Afif Ghazanfar', '028f7ee9eb0c0994a8ba1e60bcffd09e', '0054', 'mahasiswa', 'Informatika', '2000-01-01'),
(3, 'Inong.Zahra@gmail.com', '2410631170145', 'Inong Muliya Zahra', 'be30a998b7393750806a3058d926469f', '0145', 'mahasiswa', 'Informatika', '2000-01-01'),
(4, 'Agung.Susilo@gmail.com', NULL, 'Agung Susilo', '1d0d2cade49078f9d43bbdfab67abbc0', '0030', 'dosen', 'Informatika', NULL),
(5, 'Dadang.Yusup@gmail.com', NULL, 'Dadang Yusup', 'bb332482a638036ca44965c5f069d197', '0057', 'dosen', 'Informatika', NULL),
(6, 'Haodudin.Nurkifli@gmail.com', NULL, 'Haodudin Nurkifli', 'c2e38e55597ae43748ae552b614f5317', '0042', 'dosen', 'Informatika', NULL),
(7, 'Jajam.Haerul@gmail.com', NULL, 'Jajam Haerul', '162b0ab69006ee0640bbbaafc81041f4', '0070', 'dosen', 'Informatika', NULL),
(8, 'Susilawati@gmail.com', NULL, 'Susilawati', '75f56f82bbabc12898b7ff63ebebe482', '0067', 'dosen', 'Informatika', NULL),
(9, 'Ratna.Mufidah@gmail.com', NULL, 'Ratna Mufidah', '2f8639feef43f2964be0cee184dad78c', '0130', 'dosen', 'Informatika', NULL),
(10, 'Iqbal.Maulana@gmail.com', NULL, 'Iqbal Maulana', 'cccc8bc3d6630bf84a08f9ba361baea0', '0085', 'dosen', 'Informatika', NULL),
(11, 'admin@gmail.com', 'ADMIN001', 'Admin Sistem', '19539a09b6f6bd269cb86d66127da3ee', 'pengelola123', 'admin', 'Sistem Informasi', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `npm` (`npm`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;


--
-- Relasi / Foreign Key untuk phpMyAdmin Designer
--
ALTER TABLE `mata_kuliah`
  ADD CONSTRAINT `fk_mk_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `jadwal`
  ADD CONSTRAINT `fk_jadwal_mk` FOREIGN KEY (`mk_id`) REFERENCES `mata_kuliah` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `absensi`
  ADD CONSTRAINT `fk_absensi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `absensi`
  ADD CONSTRAINT `fk_absensi_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
