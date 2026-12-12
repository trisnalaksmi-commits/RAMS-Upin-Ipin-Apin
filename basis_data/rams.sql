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


-- Dumping database structure for rams
CREATE DATABASE IF NOT EXISTS `rams` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `rams`;

-- Dumping structure for table rams.pengajuan
CREATE TABLE IF NOT EXISTS `pengajuan` (
  `id_pengajuan` int NOT NULL AUTO_INCREMENT,
  `id_pengguna` int NOT NULL,
  `kategori` enum('akademik','nonakademik') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subkategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyelenggara` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tingkat_kegiatan` enum('institusi','kabupaten_kota','provinsi','nasional','internasional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `capaian` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tautan_bukti` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('terkirim','tolak','terbit') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terkirim',
  `dibuat_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  `diubah_pada` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengajuan`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rams.pengajuan: ~6 rows (approximately)
INSERT INTO `pengajuan` (`id_pengajuan`, `id_pengguna`, `kategori`, `subkategori`, `judul`, `nama_kegiatan`, `penyelenggara`, `tanggal_kegiatan`, `lokasi`, `tingkat_kegiatan`, `capaian`, `deskripsi`, `tautan_bukti`, `status`, `dibuat_pada`, `diubah_pada`) VALUES
	(1, 1, 'akademik', 'Karya Tulis Ilmiah', 'Juara I Lomba Karya Tulis Ilmiah Nasional', 'Lomba Karya Tulis Ilmiah Nasional 2026', 'Panitia Kompetisi Nasional', '2026-02-15', 'Denpasar, Bali', 'nasional', 'Juara I', 'Data dummy untuk pengujian halaman publik RAMS.', '', 'terbit', '2026-12-12 01:46:30', '2026-12-12 01:46:30'),
	(2, 3, 'nonakademik', 'Kewirausahaan', 'Finalis Kompetisi Business Plan Mahasiswa', 'Kompetisi Business Plan Mahasiswa 2026', 'Panitia Kompetisi Wirausaha', '2026-03-10', 'Singaraja, Bali', 'provinsi', 'Finalis', 'Data dummy untuk pengujian halaman publik RAMS.', '', 'terbit', '2026-12-12 01:46:30', '2026-12-12 01:46:30'),
	(3, 1, 'akademik', 'Kompetisi Pemrograman', 'Juara II Kompetisi Pemrograman Mahasiswa', 'Kompetisi Pemrograman Mahasiswa 2026', 'UKM Teknologi Informasi', '2026-04-12', 'Denpasar, Bali', 'institusi', 'Juara II', 'Data dummy untuk pengujian status terkirim.', '', 'terkirim', '2026-12-12 01:46:31', '2026-12-12 01:46:31'),
	(4, 3, 'akademik', 'Inovasi', 'Peserta Program Inovasi Mahasiswa', 'Program Inovasi Mahasiswa 2026', 'Universitas', '2026-05-20', 'Bali', 'kabupaten_kota', 'Peserta', 'Data dummy untuk pengujian status terkirim.', '', 'terkirim', '2026-12-12 01:46:31', '2026-12-12 01:46:31'),
	(5, 1, 'nonakademik', 'Kewirausahaan', 'Finalis Program Wirausaha Mahasiswa', 'Program Wirausaha Mahasiswa 2026', 'Panitia Kewirausahaan', '2026-06-15', 'Bali', 'provinsi', 'Finalis', 'Data dummy untuk pengujian status ditolak.', '', 'tolak', '2026-12-12 01:46:31', '2026-12-12 01:46:31'),
	(6, 3, 'nonakademik', 'Olahraga', 'Juara III Turnamen Futsal Antar Fakultas', 'Turnamen Futsal Antar Fakultas 2026', 'Panitia Olahraga', '2026-07-10', 'Singaraja, Bali', 'institusi', 'Juara III', 'Data dummy untuk pengujian status ditolak.', '', 'tolak', '2026-12-12 01:46:31', '2026-12-12 01:46:31');

-- Dumping structure for table rams.pengguna
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id_pengguna` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_identitas` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surel` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kata_sandi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peran` enum('mahasiswa','media') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibuat_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `surel` (`surel`),
  UNIQUE KEY `nomor_identitas` (`nomor_identitas`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rams.pengguna: ~4 rows (approximately)
INSERT INTO `pengguna` (`id_pengguna`, `nama_lengkap`, `nomor_identitas`, `surel`, `kata_sandi`, `peran`, `dibuat_pada`) VALUES
	(1, 'Komang Ade Rizky', '2515091025', 'mang@ade.com', '$2y$10$3Sxfz7xHSb/BE.5O4oPkg.ItxCUK2NcFmN6/akwxocykZVCdvuInK', 'mahasiswa', '2026-12-12 01:19:29'),
	(2, 'Komang Trisna', '2515091149', 'ina@ami.com', '$2y$10$/zOzyR7c4bkilSit.ucNZO4f/Arix2oB0LRjArxjCB6ovMCveLdhy', 'mahasiswa', '2026-12-12 01:41:10'),
	(3, 'Mahasiswa Demo 2', 'DEMO-RAMS-002', 'mahasiswa.demo2@rams.test', '$2y$10$5D4TWnjRvc5n1c6gdbNuEORHb777xvuINalro7CLHj4jpXXhDAv5C', 'mahasiswa', '2026-12-12 01:46:30'),
	(4, 'Tim Media Demo', NULL, 'media.demo@rams.test', '$2y$10$yRF3XpuXOkqdqtCw30LL6uEMvRZVlQyFALgOVn52WhHDCqhfhOzu6', 'media', '2026-12-12 01:46:30');

-- Dumping structure for table rams.publikasi
CREATE TABLE IF NOT EXISTS `publikasi` (
  `id_publikasi` int NOT NULL AUTO_INCREMENT,
  `id_pengajuan` int NOT NULL,
  `id_penerbit` int NOT NULL,
  `media_publikasi` enum('instagram','situs_web','facebook','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tautan_publikasi` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diterbitkan_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_publikasi`),
  KEY `id_pengajuan` (`id_pengajuan`),
  KEY `id_penerbit` (`id_penerbit`),
  CONSTRAINT `publikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`),
  CONSTRAINT `publikasi_ibfk_2` FOREIGN KEY (`id_penerbit`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rams.publikasi: ~2 rows (approximately)
INSERT INTO `publikasi` (`id_publikasi`, `id_pengajuan`, `id_penerbit`, `media_publikasi`, `tautan_publikasi`, `diterbitkan_pada`) VALUES
	(1, 1, 4, 'situs_web', 'https://example.com/rams-demo/prestasi-1', '2026-12-12 01:46:30'),
	(2, 2, 4, 'instagram', 'https://example.com/rams-demo/prestasi-2', '2026-12-12 01:46:30');

-- Dumping structure for table rams.riwayat_verifikasi
CREATE TABLE IF NOT EXISTS `riwayat_verifikasi` (
  `id_verifikasi` int NOT NULL AUTO_INCREMENT,
  `id_pengajuan` int NOT NULL,
  `id_pemeriksa` int NOT NULL,
  `keputusan` enum('tolak','terbit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diperiksa_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_verifikasi`),
  KEY `id_pengajuan` (`id_pengajuan`),
  KEY `id_pemeriksa` (`id_pemeriksa`),
  CONSTRAINT `riwayat_verifikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`),
  CONSTRAINT `riwayat_verifikasi_ibfk_2` FOREIGN KEY (`id_pemeriksa`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rams.riwayat_verifikasi: ~4 rows (approximately)
INSERT INTO `riwayat_verifikasi` (`id_verifikasi`, `id_pengajuan`, `id_pemeriksa`, `keputusan`, `catatan`, `diperiksa_pada`) VALUES
	(1, 1, 4, 'terbit', 'Data dummy: prestasi berhasil diterbitkan.', '2026-12-12 01:46:30'),
	(2, 2, 4, 'terbit', 'Data dummy: prestasi berhasil diterbitkan.', '2026-12-12 01:46:30'),
	(3, 5, 4, 'tolak', 'Tautan bukti pendukung belum dapat diverifikasi.', '2026-12-12 01:46:31'),
	(4, 6, 4, 'tolak', 'Informasi penyelenggara belum lengkap.', '2026-12-12 01:46:31');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
