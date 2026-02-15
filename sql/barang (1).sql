-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3325
-- Generation Time: Dec 07, 2025 at 01:24 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(10) NOT NULL,
  `nama_barang` varchar(50) NOT NULL,
  `harga` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `harga`) VALUES
(1, 'BRG001', 'Buku Tulis', 5000),
(2, 'BRG002', 'Pensil 2B', 2000),
(3, 'BRG003', 'Penghapus', 1500),
(4, 'BRG004', 'Penggaris 30cm', 3000),
(5, 'BRG005', 'Pulpen Hitam', 4000),
(6, 'BRG006', 'Staples Mini', 12000),
(7, 'BRG007', 'Lem Kertas', 7000),
(8, 'BRG008', 'Map Plastik', 2500),
(9, 'BRG009', 'Kertas HVS A4', 55000),
(10, 'BRG010', 'Spidol Hitam', 8000),
(11, 'BRG011', 'Highlighter Kuning', 6000),
(12, 'BRG012', 'Gunting Kecil', 10000),
(13, 'BRG013', 'Corrector Cair', 9000),
(14, 'BRG014', 'Pita Koreksi', 5500),
(15, 'BRG015', 'Klip Kertas', 3000),
(16, 'BRG016', 'Buku Gambar', 12000),
(17, 'BRG017', 'Pensil Warna (12 warna)', 18000),
(18, 'BRG018', 'Kotak Pensil', 15000),
(19, 'BRG019', 'Binder Kecil', 20000),
(20, 'BRG020', 'Sticky Notes', 6500),
(21, 'BRG021', 'Penggaris Segitiga', 4000),
(22, 'BRG022', 'Pena Gel Biru', 5000),
(23, 'BRG023', 'Amplop Coklat', 2000),
(24, 'BRG024', 'Kertas Karton', 3500),
(25, 'BRG025', 'Lem UHU', 14000),
(26, 'BRG026', 'Penggaris Fleksibel', 7500),
(27, 'BRG027', 'Stempel Karet', 25000),
(28, 'BRG028', 'Tinta Stempel', 10000),
(29, 'BRG029', 'Buku Catatan', 8000),
(30, 'BRG030', 'Stiker Label', 4500);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kodebrg` (`kode_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
