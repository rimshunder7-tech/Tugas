-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 22, 2026 at 12:12 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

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
-- Table structure for table `bulan_bakery`
--

CREATE TABLE `bulan_bakery` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kategori` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `harga` int NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `berat` int NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'aktif',
  `masa_simpan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bulan_bakery`
--

INSERT INTO `bulan_bakery` (`id`, `nama`, `kategori`, `harga`, `deskripsi`, `gambar`, `berat`, `status`, `masa_simpan`) VALUES
(1, 'Coffee Buns', 'Roti manis', 15000, 'Roti manis bertekstur kontras, memadukan kelembutan roti di dalam dengan kerenyahan lapisan kopi di luar.', 'img/COFFEE_BUNS_ROTI_BOY.jpg', 80, 'aktif', '3–5 hari di dalam kulkas jika disimpan dalam wadah kedap udara'),
(2, 'Kornet Coklat', 'Roti manis', 22000, 'Roti manis bergaya Jepang berbentuk tanduk dengan isian krim atau selai cokelat di dalamnya.', 'img/chocolate_cornet.jpg', 80, 'aktif', '5–7 hari di dalam kulkas, tekstur bisa lebih kering akibat pendinginan'),
(3, 'Croissant', 'Pastry', 20000, 'Kue kering berlapis asal Prancis yang terkenal dengan bentuk bulan sabit.', 'img/molen.jpg', 70, 'menipis', '5–7 hari, tekstur bisa agak melempem'),
(4, 'Cromboloni', 'Pastry', 32000, 'Pastry berbentuk bulat padat, memadukan tekstur renyah berlapis khas croissant dengan isian krim lumer ala bomboloni.', 'img/cromboloni.jpg', 110, 'aktif', '3–4 hari di dalam kulkas jika disimpan dalam wadah kedap udara'),
(5, 'Pretzel', 'Pastry', 24000, 'Kue panggang tradisional khas Eropa, terkenal dengan bentuknya yang unik menyerupai simpul tali.', 'img/pretzel.jpg', 70, 'habis', '2–3 hari di dalam kulkas jika disimpan dalam wadah kedap udara');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bulan_bakery`
--
ALTER TABLE `bulan_bakery`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bulan_bakery`
--
ALTER TABLE `bulan_bakery`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
