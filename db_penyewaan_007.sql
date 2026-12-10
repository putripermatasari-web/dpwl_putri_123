-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 04:00 AM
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
-- Database: `db_penyewaan_007`
--

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int NOT NULL,
  `user_plg007` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Sandi007` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `Nik007` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nm_lngkp007` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp007` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `almt_lngkp007` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `ft_ktp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ft_sim_a` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `user_plg007`, `Sandi007`, `Nik007`, `nm_lngkp007`, `no_hp007`, `almt_lngkp007`, `ft_ktp`, `ft_sim_a`) VALUES
(4, 'U0007', '$2y$10$KctajjB.fwBw3RhKedzs9ORNcUJH6/jKXG.WVb.rQ5.Gc3M8X.VeC', '1921098765', 'Pitriyani', '0819557312', 'Belitung', 'ft_ktp_6b0ea3e145a63.png', 'ft_sim_a_6b0ea3e146532.jpg'),
(5, 'U0002', '$2y$10$eYKJpr02GAu8G5PLajEBy.yEF.SoIUmu6.4DjePq4OSq8gc/SXfYG', '1982104789', 'Riri', '0819876902', 'Dendang', 'ft_ktp_6b0eacbcace0a.png', 'ft_sim_a_6b0eacbcadb7a.jpg'),
(6, 'U0024', '$2y$10$vR9.QXzPGgFFEwueNeKpVO7B9y7pfYsuUo2xk7/D1Ixw9MotTcDRK', '198676435809', 'Putra Aldita Rajani', '0812456790', 'Jawa Timur', 'ft_ktp_6b0ead577bbc2.png', 'ft_sim_a_6b0ead577cb23.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
