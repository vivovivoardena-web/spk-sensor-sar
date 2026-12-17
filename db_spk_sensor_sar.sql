-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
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


-- Dumping database structure for db_spk_sensor_sar
CREATE DATABASE IF NOT EXISTS `db_spk_sensor_sar` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `db_spk_sensor_sar`;

-- Dumping structure for table db_spk_sensor_sar.jenis_sensor
CREATE TABLE IF NOT EXISTS `jenis_sensor` (
  `id_jenis` int(11) NOT NULL AUTO_INCREMENT,
  `kode_jenis` varchar(10) NOT NULL,
  `nama_jenis` varchar(50) NOT NULL,
  PRIMARY KEY (`id_jenis`),
  UNIQUE KEY `kode_jenis` (`kode_jenis`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.jenis_sensor: ~4 rows (approximately)
INSERT INTO `jenis_sensor` (`id_jenis`, `kode_jenis`, `nama_jenis`) VALUES
	(1, 'JNS-01', 'LiDAR 2D/3D'),
	(2, 'JNS-02', 'IMU / AHRS'),
	(3, 'JNS-03', 'Depth / RGB-D Camera'),
	(4, 'JNS-04', 'Ultrasonic / Radar');

-- Dumping structure for table db_spk_sensor_sar.kategori_misi
CREATE TABLE IF NOT EXISTS `kategori_misi` (
  `id_misi` int(11) NOT NULL AUTO_INCREMENT,
  `nama_misi` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id_misi`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.kategori_misi: ~2 rows (approximately)
INSERT INTO `kategori_misi` (`id_misi`, `nama_misi`, `deskripsi`) VALUES
	(1, 'Runtuhan Gedung & Asap Tebal', 'Navigasi dalam ruangan sempit, gelap, berdebu, dan berasap.'),
	(2, 'Area Terbuka & Medan Berbukit', 'Pemetaan jarak jauh dan penghindaran rintangan di luar ruangan.');

-- Dumping structure for table db_spk_sensor_sar.kriteria
CREATE TABLE IF NOT EXISTS `kriteria` (
  `id_kriteria` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `tipe_kriteria` enum('benefit','cost') NOT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_kriteria`),
  UNIQUE KEY `kode_kriteria` (`kode_kriteria`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.kriteria: ~5 rows (approximately)
INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `tipe_kriteria`, `satuan`) VALUES
	(1, 'C1', 'Jangkauan Deteksi', 'benefit', 'meter'),
	(2, 'C2', 'Akurasi / Presisi', 'benefit', 'skor (1-10)'),
	(3, 'C3', 'Ketahanan Debu & Asap', 'benefit', 'skor (1-10)'),
	(4, 'C4', 'Konsumsi Daya', 'cost', 'watt'),
	(5, 'C5', 'Biaya Modul', 'cost', 'juta Rp');

-- Dumping structure for table db_spk_sensor_sar.pengguna
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nip_nim` varchar(30) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `nip_nim` (`nip_nim`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `pengguna_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.pengguna: ~1 rows (approximately)
INSERT INTO `pengguna` (`id_pengguna`, `id_user`, `nama_lengkap`, `nip_nim`, `no_hp`, `jabatan`) VALUES
	(1, 1, 'Administrator SAR', 'SAR-001', '081234567890', 'Lead Robotics Engineer');

-- Dumping structure for table db_spk_sensor_sar.sensor
CREATE TABLE IF NOT EXISTS `sensor` (
  `id_sensor` int(11) NOT NULL AUTO_INCREMENT,
  `id_jenis` int(11) NOT NULL,
  `kode_sensor` varchar(20) NOT NULL,
  `nama_sensor` varchar(150) NOT NULL,
  `pabrikan` varchar(100) DEFAULT NULL,
  `antarmuka` varchar(50) DEFAULT NULL,
  `file_datasheet` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_sensor`),
  UNIQUE KEY `kode_sensor` (`kode_sensor`),
  KEY `idx_nama_sensor` (`nama_sensor`),
  KEY `idx_pabrikan` (`pabrikan`),
  KEY `id_jenis` (`id_jenis`),
  CONSTRAINT `sensor_ibfk_1` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_sensor` (`id_jenis`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.sensor: ~4 rows (approximately)
INSERT INTO `sensor` (`id_sensor`, `id_jenis`, `kode_sensor`, `nama_sensor`, `pabrikan`, `antarmuka`, `file_datasheet`) VALUES
	(1, 1, 'SNR-01', 'RPLIDAR A2M12', 'Slamtec', 'UART / USB', 'rplidar_a2m12.pdf'),
	(2, 2, 'SNR-02', 'BNO085 9-DOF IMU', 'Adafruit / CEVA', 'I2C / SPI', 'bno085.pdf'),
	(3, 3, 'SNR-03', 'Intel RealSense D435i', 'Intel', 'USB 3.2', 'd435i.pdf'),
	(4, 4, 'SNR-04', 'mmWave IWR6843AOP', 'Texas Instruments', 'UART / SPI', 'iwr6843aop.pdf');

-- Dumping structure for table db_spk_sensor_sar.sensor_nilai
CREATE TABLE IF NOT EXISTS `sensor_nilai` (
  `id_snilai` int(11) NOT NULL AUTO_INCREMENT,
  `id_sensor` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai_riil` decimal(10,3) NOT NULL,
  PRIMARY KEY (`id_snilai`),
  KEY `id_sensor` (`id_sensor`),
  KEY `id_kriteria` (`id_kriteria`),
  CONSTRAINT `sensor_nilai_ibfk_1` FOREIGN KEY (`id_sensor`) REFERENCES `sensor` (`id_sensor`) ON DELETE CASCADE,
  CONSTRAINT `sensor_nilai_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.sensor_nilai: ~40 rows (approximately)
INSERT INTO `sensor_nilai` (`id_snilai`, `id_sensor`, `id_kriteria`, `nilai_riil`) VALUES
	(1, 1, 1, 12.000),
	(2, 1, 2, 8.500),
	(3, 1, 3, 7.000),
	(4, 1, 4, 2.500),
	(5, 1, 5, 2.200),
	(6, 2, 1, 5.000),
	(7, 2, 2, 9.000),
	(8, 2, 3, 9.500),
	(9, 2, 4, 0.350),
	(10, 2, 5, 0.650),
	(11, 3, 1, 10.000),
	(12, 3, 2, 8.800),
	(13, 3, 3, 4.500),
	(14, 3, 4, 3.500),
	(15, 3, 5, 4.500),
	(16, 4, 1, 20.000),
	(17, 4, 2, 8.200),
	(18, 4, 3, 9.800),
	(19, 4, 4, 1.800),
	(20, 4, 5, 3.800),
	(21, 1, 1, 12.000),
	(22, 1, 2, 8.500),
	(23, 1, 3, 7.000),
	(24, 1, 4, 2.500),
	(25, 1, 5, 2.200),
	(26, 2, 1, 5.000),
	(27, 2, 2, 9.000),
	(28, 2, 3, 9.500),
	(29, 2, 4, 0.350),
	(30, 2, 5, 0.650),
	(31, 3, 1, 10.000),
	(32, 3, 2, 8.800),
	(33, 3, 3, 4.500),
	(34, 3, 4, 3.500),
	(35, 3, 5, 4.500),
	(36, 4, 1, 20.000),
	(37, 4, 2, 8.200),
	(38, 4, 3, 9.800),
	(39, 4, 4, 1.800),
	(40, 4, 5, 3.800);

-- Dumping structure for table db_spk_sensor_sar.spk_analisis
CREATE TABLE IF NOT EXISTS `spk_analisis` (
  `id_analisis` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_misi` int(11) NOT NULL,
  `tgl_analisis` timestamp NOT NULL DEFAULT current_timestamp(),
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`id_analisis`),
  KEY `id_user` (`id_user`),
  KEY `id_misi` (`id_misi`),
  CONSTRAINT `spk_analisis_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  CONSTRAINT `spk_analisis_ibfk_2` FOREIGN KEY (`id_misi`) REFERENCES `kategori_misi` (`id_misi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.spk_analisis: ~0 rows (approximately)

-- Dumping structure for table db_spk_sensor_sar.spk_bobot
CREATE TABLE IF NOT EXISTS `spk_bobot` (
  `id_bobot` int(11) NOT NULL AUTO_INCREMENT,
  `id_misi` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai_bobot` decimal(5,4) NOT NULL,
  PRIMARY KEY (`id_bobot`),
  KEY `id_misi` (`id_misi`),
  KEY `id_kriteria` (`id_kriteria`),
  CONSTRAINT `spk_bobot_ibfk_1` FOREIGN KEY (`id_misi`) REFERENCES `kategori_misi` (`id_misi`) ON DELETE CASCADE,
  CONSTRAINT `spk_bobot_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.spk_bobot: ~20 rows (approximately)
INSERT INTO `spk_bobot` (`id_bobot`, `id_misi`, `id_kriteria`, `nilai_bobot`) VALUES
	(1, 1, 1, 0.2000),
	(2, 1, 2, 0.2500),
	(3, 1, 3, 0.3000),
	(4, 1, 4, 0.1500),
	(5, 1, 5, 0.1000),
	(6, 2, 1, 0.3000),
	(7, 2, 2, 0.2500),
	(8, 2, 3, 0.1500),
	(9, 2, 4, 0.1500),
	(10, 2, 5, 0.1500),
	(11, 1, 1, 0.2000),
	(12, 1, 2, 0.2500),
	(13, 1, 3, 0.3000),
	(14, 1, 4, 0.1500),
	(15, 1, 5, 0.1000),
	(16, 2, 1, 0.3000),
	(17, 2, 2, 0.2500),
	(18, 2, 3, 0.1500),
	(19, 2, 4, 0.1500),
	(20, 2, 5, 0.1500);

-- Dumping structure for table db_spk_sensor_sar.spk_hasil_rank
CREATE TABLE IF NOT EXISTS `spk_hasil_rank` (
  `id_hasil` int(11) NOT NULL AUTO_INCREMENT,
  `id_analisis` int(11) NOT NULL,
  `id_sensor` int(11) NOT NULL,
  `nilai_preferensi` decimal(6,4) NOT NULL,
  `peringkat` int(11) NOT NULL,
  PRIMARY KEY (`id_hasil`),
  KEY `id_analisis` (`id_analisis`),
  KEY `id_sensor` (`id_sensor`),
  CONSTRAINT `spk_hasil_rank_ibfk_1` FOREIGN KEY (`id_analisis`) REFERENCES `spk_analisis` (`id_analisis`) ON DELETE CASCADE,
  CONSTRAINT `spk_hasil_rank_ibfk_2` FOREIGN KEY (`id_sensor`) REFERENCES `sensor` (`id_sensor`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.spk_hasil_rank: ~0 rows (approximately)

-- Dumping structure for table db_spk_sensor_sar.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','engineer','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_spk_sensor_sar.users: ~1 rows (approximately)
INSERT INTO `users` (`id_user`, `email`, `password`, `role`, `created_at`) VALUES
	(1, 'vivo@gmail.com', 'vivo140307', 'admin', '2026-12-17 11:24:36');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
