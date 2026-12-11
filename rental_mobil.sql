-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 02:47 AM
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
-- Database: `rental_mobil`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status_akun` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`, `status_akun`) VALUES
('putri@atmaluhur.ac.id', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `bayar`
--

CREATE TABLE `bayar` (
  `kode_bayar` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_wkt_byr` datetime NOT NULL,
  `ft_byr` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mtode_byr` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `jns_byr` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `sttus_byr` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_wkt_ver` datetime DEFAULT NULL,
  `kode_sewa` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `kode_denda` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `telat_jam` int NOT NULL,
  `tarif_per_jam` decimal(12,2) NOT NULL,
  `kode_kembali` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kembali`
--

CREATE TABLE `kembali` (
  `kode_kembali` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_wkt_blk` datetime NOT NULL,
  `stts_blk` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `ket_blk` text COLLATE utf8mb4_general_ci,
  `kode_bayar` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `no_plat` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `nm_mobil` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nkursi` int NOT NULL,
  `nbagasi` int NOT NULL,
  `jns_mobil` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `transmisi` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `thn_buat` year NOT NULL,
  `ft_depan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ft_blkg` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ft_interior` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hrg_hari` decimal(12,2) NOT NULL,
  `cttn_unit` text COLLATE utf8mb4_general_ci,
  `status_unit` varchar(30) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`no_plat`, `nm_mobil`, `nkursi`, `nbagasi`, `jns_mobil`, `transmisi`, `thn_buat`, `ft_depan`, `ft_blkg`, `ft_interior`, `hrg_hari`, `cttn_unit`, `status_unit`) VALUES
('B 3478 XAN', 'XL7', 6, 3, 'Minibus', 'Manual', 2021, '0', 'BelakangB 3478 XAN', 'InteriorB 3478 XAN', '1200000000.00', '', 'Tersedia'),
('BN 1234P', 'AVANZA', 3, 1, 'Minibus', 'Manual', 1975, '0', 'BelakangBN 1234P', 'InteriorBN 1234P', '1000000000.00', '', 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `user_plg` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `sandi` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nik` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nm_lngkp` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `almt_lngkp` text COLLATE utf8mb4_general_ci NOT NULL,
  `ft_ktp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ft_sim_a` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`user_plg`, `sandi`, `nik`, `nm_lngkp`, `no_hp`, `almt_lngkp`, `ft_ktp`, `ft_sim_a`) VALUES
('U0002', '1234', '198676435809', 'RIRI SEPTIARI', '0819557312', 'BELITUNG', 'ft_ktp_6b1b5d81c9f48.png', 'ft_sim_a_6b1b5d81cb388.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pilih`
--

CREATE TABLE `pilih` (
  `kode_sewa` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `no_plat` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `hrg_sewa` decimal(12,2) NOT NULL,
  `n_hari` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sewa`
--

CREATE TABLE `sewa` (
  `kode_sewa` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `wkt_ambil` time NOT NULL,
  `status_sewa` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `user_plg` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `bayar`
--
ALTER TABLE `bayar`
  ADD PRIMARY KEY (`kode_bayar`),
  ADD KEY `fk_bayar_sewa` (`kode_sewa`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`kode_denda`),
  ADD KEY `fk_denda_kembali` (`kode_kembali`);

--
-- Indexes for table `kembali`
--
ALTER TABLE `kembali`
  ADD PRIMARY KEY (`kode_kembali`),
  ADD KEY `fk_kembali_bayar` (`kode_bayar`);

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`no_plat`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`user_plg`);

--
-- Indexes for table `pilih`
--
ALTER TABLE `pilih`
  ADD PRIMARY KEY (`kode_sewa`,`no_plat`),
  ADD KEY `fk_pilih_mobil` (`no_plat`);

--
-- Indexes for table `sewa`
--
ALTER TABLE `sewa`
  ADD PRIMARY KEY (`kode_sewa`),
  ADD KEY `fk_sewa_penyewa` (`user_plg`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bayar`
--
ALTER TABLE `bayar`
  ADD CONSTRAINT `fk_bayar_sewa` FOREIGN KEY (`kode_sewa`) REFERENCES `sewa` (`kode_sewa`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `fk_denda_kembali` FOREIGN KEY (`kode_kembali`) REFERENCES `kembali` (`kode_kembali`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kembali`
--
ALTER TABLE `kembali`
  ADD CONSTRAINT `fk_kembali_bayar` FOREIGN KEY (`kode_bayar`) REFERENCES `bayar` (`kode_bayar`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `pilih`
--
ALTER TABLE `pilih`
  ADD CONSTRAINT `fk_pilih_mobil` FOREIGN KEY (`no_plat`) REFERENCES `mobil` (`no_plat`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pilih_sewa` FOREIGN KEY (`kode_sewa`) REFERENCES `sewa` (`kode_sewa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sewa`
--
ALTER TABLE `sewa`
  ADD CONSTRAINT `fk_sewa_penyewa` FOREIGN KEY (`user_plg`) REFERENCES `penyewa` (`user_plg`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
