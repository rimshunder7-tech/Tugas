-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 22, 2026 at 12:07 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

CREATE DATABASE IF NOT EXISTS bulan_bakery;
USE bulan_bakery;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bulan_bakery`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `berat` int NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `masa_simpan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `deskripsi`, `gambar`, `berat`, `status`, `masa_simpan`) VALUES
(1, 'Coffee Buns', 'Roti manis', 15000, 'Roti manis bertekstur kontras, memadukan kelembutan roti di dalam dengan kerenyahan lapisan kopi di luar.', 'img/COFFEE_BUNS_ROTI_BOY.jpg', 80, 'aktif', '3–5 hari di dalam kulkas jika disimpan dalam wadah kedap udara'),
(2, 'Kornet Coklat', 'Roti manis', 22000, 'Roti manis bergaya Jepang berbentuk tanduk dengan isian krim atau selai cokelat di dalamnya.', 'img/chocolate_cornet.jpg', 80, 'aktif', '5–7 hari di dalam kulkas, tekstur bisa lebih kering akibat pendinginan'),
(3, 'Croissant', 'Pastry', 20000, 'Kue kering berlapis asal Prancis yang terkenal dengan bentuk bulan sabit.', 'img/molen.jpg', 70, 'menipis', '5–7 hari, tekstur bisa agak melempem'),
(4, 'Cromboloni', 'Pastry', 32000, 'Pastry berbentuk bulat padat, memadukan tekstur renyah berlapis khas croissant dengan isian krim lumer ala bomboloni.', 'img/cromboloni.jpg', 110, 'aktif', '3–4 hari di dalam kulkas jika disimpan dalam wadah kedap udara'),
(5, 'Pretzel', 'Pastry', 24000, 'Kue panggang tradisional khas Eropa, terkenal dengan bentuknya yang unik menyerupai simpul tali.', 'img/pretzel.jpg', 70, 'habis', '2–3 hari di dalam kulkas jika disimpan dalam wadah kedap udara');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

ALTER TABLE produk
  ADD COLUMN alt VARCHAR(255) NULL,
  ADD COLUMN terlaris TINYINT NOT NULL DEFAULT 0;
UPDATE produk SET terlaris = 1 WHERE id = 1;
UPDATE produk SET alt = 'Coffee buns, roti manis dengan lapisan kopi renyah di luar' WHERE id = 1;
UPDATE produk SET alt = 'Kornet roti coklat dengan isian yang lumer' WHERE id = 2;
UPDATE produk SET alt = 'Croissant dengan tekstur luar renyah dan bagian dalam lembut' WHERE id = 3;
UPDATE produk SET alt = 'Cromboloni, pastry bulat dengan isian krim lumer' WHERE id = 4;
UPDATE produk SET alt = 'Pretzel dengan tekstur renyah dan bentuk simpul tali khas' WHERE id = 5;
