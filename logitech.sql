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


-- Dumping database structure for logitech
DROP DATABASE IF EXISTS `logitech`;
CREATE DATABASE IF NOT EXISTS `logitech` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `logitech`;

-- Dumping structure for table logitech.admin
DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table logitech.admin: ~1 rows (approximately)
INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
	(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Dumping structure for table logitech.customers
DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table logitech.customers: ~2 rows (approximately)
INSERT INTO `customers` (`id`, `nama`, `email`, `password`, `created_at`) VALUES
	(1, 'gjgf', 'kyradatmjaa21@gmail.com', '$2y$10$TxinKq3HmY6BDjUYpyOaP.QmDQMiyY2Q9JC7OulFQNt0ZEn8AG9eS', '2026-11-10 08:00:12'),
	(2, 'Bryan', 'berries2109@gmail.com', '$2y$12$.ta6eNuaK7FWfdgiDKb0vO55h4SrEBC2FLmgH14jKBQ8Juv1xiuta', '2026-11-29 01:15:52');

-- Dumping structure for table logitech.pesanan
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `alamat_pickup` text NOT NULL,
  `alamat_tujuan` text NOT NULL,
  `jenis_barang` varchar(50) NOT NULL,
  `berat` decimal(10,2) NOT NULL,
  `layanan` varchar(30) NOT NULL,
  `catatan` text,
  `harga` int NOT NULL,
  `status` varchar(30) DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table logitech.pesanan: ~6 rows (approximately)
INSERT INTO `pesanan` (`id`, `customer_id`, `nama_pengirim`, `nomor_telepon`, `alamat_pickup`, `alamat_tujuan`, `jenis_barang`, `berat`, `layanan`, `catatan`, `harga`, `status`, `created_at`) VALUES
	(1, NULL, 'jdgasgdjgasj', '09893797', 'ghedhejhgjds', 'hgsdjjsgjs', 'Lainnya', 2.00, 'pickup', '', 13000, 'Menunggu', '2026-10-08 09:31:43'),
	(2, NULL, 'jdgasgdjgasj', '09893797', 'Nusa Tenggara Barat, Kota Bima, Rasanae Timur, Oimbo, Kode Pos: 84114, jhiuehauheau', 'Jawa Tengah, Kabupaten Karanganyar, Kerjo, Botok, Kode Pos: 57753, bjsgfgues', 'Dokumen', 3.00, 'pickup', '', 16000, 'Menunggu', '2026-11-10 07:03:02'),
	(3, NULL, 'hfsef', '09893797', 'Banten, Kota Tangerang Selatan, Pondok Aren, Jurangmangu Timur, Kode Pos: 15222, nvh', 'Aceh, Kabupaten Aceh Timur, Ranto Peureulak, Mata Ie, Kode Pos: 24441, juiuse', 'Dokumen', 1.00, 'pickup', 'jgdus', 10000, 'Menunggu', '2026-11-10 08:17:22'),
	(4, NULL, 'Bryan', '0889278394', 'mnbbj, Kel. LABUHAN BAKTI, Kec. TEUPAH SELATAN, KABUPATEN SIMEULUE, ACEH', 'bvvghv, Kel. SANUR KAUH, Kec. DENPASAR SELATAN, KOTA DENPASAR, BALI', 'Pakaian', 3.00, 'packing', '', 21000, 'Menunggu', '2026-11-29 01:52:44'),
	(5, 2, 'Bryan', '0889278394', 'djgdgjsgs, Kel. MUARA AMAN, Kec. TELUK DALAM, KABUPATEN SIMEULUE, ACEH', 'bdhsgjchsvchdsv, Kel. KESIMAN PETILAN, Kec. DENPASAR TIMUR, KOTA DENPASAR, BALI', 'Pakaian', 3.00, 'pickup', '', 16000, 'Menunggu', '2026-11-29 02:31:05'),
	(6, 2, 'Bryan', '0889278394', 'navdvahghdhydhyd, Kel. MURONG COT, Kec. SAKTI, KABUPATEN PIDIE, ACEH', 'nvndvhvhdH, Kel. BHUANA GIRI, Kec. BEBANDEM, KABUPATEN KARANG ASEM, BALI', 'Lainnya', 3.00, 'pickup', '', 16000, 'Menunggu', '2026-11-29 02:36:46');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
