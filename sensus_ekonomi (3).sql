-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 03, 2026 at 08:15 AM
-- Server version: 8.0.30
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sensus_ekonomi`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_petugas`
--

CREATE TABLE `tabel_petugas` (
  `id_petugas` varchar(50) NOT NULL,
  `nama_petugas` varchar(150) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_petugas`
--

INSERT INTO `tabel_petugas` (`id_petugas`, `nama_petugas`, `jabatan`, `no_hp`, `email`) VALUES
('124578', 'Budi Santoso', 'Admin Wilayah', '081234567890', 'budi@gmail.com'),
('1246', 'salsaa', 'aaaa', '08217287912', 'aaa@gmail.com'),
('2222', 'ijull', 'ppl', '081234567800', 'ijul2020@gmail.com'),
('356471', 'Hendra Wijaya', 'Lapangan', '087811223344', 'hen@gmail.com'),
('985632', 'Siti Rahma', 'Supervisor', '085298765432', 'siti@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_usaha`
--

CREATE TABLE `tabel_usaha` (
  `id_usaha` varchar(50) NOT NULL,
  `nama_usaha` varchar(150) NOT NULL,
  `nama_pemilik` varchar(150) NOT NULL,
  `alamat_usaha` text NOT NULL,
  `kbli` varchar(20) NOT NULL,
  `bentuk_usaha` varchar(100) NOT NULL,
  `jumlah_tenaga_kerja` int NOT NULL,
  `status_aktif` varchar(50) NOT NULL,
  `id_petugas` varchar(50) NOT NULL,
  `id_wilayah` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_usaha`
--

INSERT INTO `tabel_usaha` (`id_usaha`, `nama_usaha`, `nama_pemilik`, `alamat_usaha`, `kbli`, `bentuk_usaha`, `jumlah_tenaga_kerja`, `status_aktif`, `id_petugas`, `id_wilayah`) VALUES
('255599', 'bakwan kampung', 'Tio', 'jl.cempaka', '4585', 'Perseroan Terbatas', 23, '23', '124578', '1971010003');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_users`
--

CREATE TABLE `tabel_users` (
  `Id_user` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('admin','petugas') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_users`
--

INSERT INTO `tabel_users` (`Id_user`, `Username`, `Password`, `Role`) VALUES
(2, 'MARSYA', '12345', 'admin'),
(10, '586849', '12345', 'petugas'),
(11, '586850', '12345', 'petugas'),
(12, '586849', '12345', 'petugas'),
(13, '586849', '12345', 'petugas'),
(14, '586840', '12345', 'petugas'),
(15, '478878', '12345', 'petugas'),
(16, '586849', '12345', 'petugas'),
(17, '586850', '12345', 'petugas'),
(18, '586841', '12345', 'petugas'),
(19, '8989', '12345', 'petugas'),
(20, '124578', '12345', 'petugas'),
(21, '985632', '12345', 'petugas'),
(22, '356471', '12345', 'petugas'),
(23, '1246', '12345', 'petugas'),
(24, '2222', '12345', 'petugas');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_wilayah`
--

CREATE TABLE `tabel_wilayah` (
  `id_wilayah` varchar(50) NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `nama_kecamatan` varchar(100) NOT NULL,
  `kode_pos` varchar(10) NOT NULL,
  `nama_kabupaten` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_wilayah`
--

INSERT INTO `tabel_wilayah` (`id_wilayah`, `nama_desa`, `nama_kecamatan`, `kode_pos`, `nama_kabupaten`, `provinsi`) VALUES
('1971010003', 'Air Itam', 'Bukit Intan', '33149', 'Kota Pangkalpinang', 'Kep.Bangka Belitung'),
('1971030002', 'Gedung Nasional', 'Taman Sari', '33121', 'Kota Pangkalpinang', 'Kep.Bangka Belitung'),
('1971040001', 'Air Kepala Tujuh', 'Gerunggang', '33123', 'Kota Pangkalpinang', 'Kep.Bangka Belitung');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_petugas`
--
ALTER TABLE `tabel_petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `tabel_usaha`
--
ALTER TABLE `tabel_usaha`
  ADD PRIMARY KEY (`id_usaha`),
  ADD KEY `fk_usaha_petugas` (`id_petugas`),
  ADD KEY `fk_usaha_wilayah` (`id_wilayah`);

--
-- Indexes for table `tabel_users`
--
ALTER TABLE `tabel_users`
  ADD PRIMARY KEY (`Id_user`);

--
-- Indexes for table `tabel_wilayah`
--
ALTER TABLE `tabel_wilayah`
  ADD PRIMARY KEY (`id_wilayah`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_users`
--
ALTER TABLE `tabel_users`
  MODIFY `Id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tabel_usaha`
--
ALTER TABLE `tabel_usaha`
  ADD CONSTRAINT `fk_usaha_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `tabel_petugas` (`id_petugas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usaha_wilayah` FOREIGN KEY (`id_wilayah`) REFERENCES `tabel_wilayah` (`id_wilayah`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
