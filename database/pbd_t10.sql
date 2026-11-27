-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 03:33 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pbd_t10`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `kode_mk` varchar(10) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruang` varchar(20) NOT NULL,
  `dosen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `kode_mk`, `hari`, `jam_mulai`, `jam_selesai`, `ruang`, `dosen`) VALUES
(1, 'TI501', 'Senin', '08:00:00', '10:30:00', 'Lab Mobile', 'Dr. Ahmad Fauzi'),
(2, 'TI502', 'Senin', '13:00:00', '15:30:00', 'R.204', 'Ir. Sari Wulandari'),
(3, 'TI503', 'Selasa', '08:00:00', '10:30:00', 'Lab Data', 'Dr. Rina Marlina'),
(4, 'TI504', 'Rabu', '10:00:00', '12:30:00', 'Lab Cloud', 'Budi Hartono, M.Kom'),
(5, 'TI505', 'Kamis', '08:00:00', '10:30:00', 'R.301', 'Dewi Anggraini, M.T.'),
(6, 'TI506', 'Jumat', '09:00:00', '10:40:00', 'R.105', 'Prof. Hendra Saputra');

-- --------------------------------------------------------

--
-- Table structure for table `keaktifan`
--

CREATE TABLE `keaktifan` (
  `id` int(11) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `semester` tinyint(4) NOT NULL,
  `persen` tinyint(4) NOT NULL,
  `ips` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keaktifan`
--

INSERT INTO `keaktifan` (`id`, `nim`, `semester`, `persen`, `ips`) VALUES
(1, '20240002', 1, 96, NULL),
(2, '20240002', 2, 92, NULL),
(3, '20240002', 3, 88, NULL),
(4, '20240002', 4, 94, NULL),
(5, '20240002', 5, 85, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran`
--

CREATE TABLE `kehadiran` (
  `id` int(11) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `kode_mk` varchar(10) NOT NULL,
  `hadir` tinyint(4) NOT NULL DEFAULT 0,
  `izin` tinyint(4) NOT NULL DEFAULT 0,
  `sakit` tinyint(4) NOT NULL DEFAULT 0,
  `alpha` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kehadiran`
--

INSERT INTO `kehadiran` (`id`, `nim`, `kode_mk`, `hadir`, `izin`, `sakit`, `alpha`) VALUES
(1, '20240002', 'TI501', 12, 1, 0, 0),
(2, '20240002', 'TI502', 11, 1, 1, 0),
(3, '20240002', 'TI503', 13, 0, 0, 0),
(4, '20240002', 'TI504', 10, 1, 1, 1),
(5, '20240002', 'TI505', 12, 0, 1, 0),
(6, '20240002', 'TI506', 9, 2, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `krs`
--

CREATE TABLE `krs` (
  `id` int(11) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `kode_mk` varchar(10) NOT NULL,
  `semester` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `krs`
--

INSERT INTO `krs` (`id`, `nim`, `kode_mk`, `semester`) VALUES
(1, '20240002', 'TI101', 1),
(2, '20240002', 'TI102', 1),
(3, '20240002', 'TI103', 1),
(4, '20240002', 'TI104', 1),
(5, '20240002', 'TI105', 1),
(6, '20240002', 'TI201', 2),
(7, '20240002', 'TI202', 2),
(8, '20240002', 'TI203', 2),
(9, '20240002', 'TI204', 2),
(10, '20240002', 'TI205', 2),
(11, '20240002', 'TI301', 3),
(12, '20240002', 'TI302', 3),
(13, '20240002', 'TI303', 3),
(14, '20240002', 'TI304', 3),
(15, '20240002', 'TI305', 3),
(16, '20240002', 'TI401', 4),
(17, '20240002', 'TI402', 4),
(18, '20240002', 'TI403', 4),
(19, '20240002', 'TI404', 4),
(20, '20240002', 'TI405', 4),
(21, '20240002', 'TI501', 5),
(22, '20240002', 'TI502', 5),
(23, '20240002', 'TI503', 5),
(24, '20240002', 'TI504', 5),
(25, '20240002', 'TI505', 5),
(26, '20240002', 'TI506', 5);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(12) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Aktif','Cuti','Lulus','Non-Aktif') NOT NULL DEFAULT 'Aktif',
  `semester` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `prodi`, `email`, `password`, `status`, `semester`) VALUES
('20240002', 'Muhammad Khafid', 'Teknik Informatika', 'm.khafid@kampus.com', '$2y$10$cajqYpYeeqy9iM3o4PIRPu7WYKwADqk5D8p8V3e9Q6m55H6.2cgW.', 'Aktif', 5);

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `sks` tinyint(4) NOT NULL,
  `semester` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`kode`, `nama`, `sks`, `semester`) VALUES
('TI101', 'Algoritma dan Pemrograman', 3, 1),
('TI102', 'Matematika Diskrit', 3, 1),
('TI103', 'Pengantar Teknologi Informasi', 2, 1),
('TI104', 'Bahasa Inggris', 2, 1),
('TI105', 'Pendidikan Pancasila', 2, 1),
('TI201', 'Struktur Data', 3, 2),
('TI202', 'Basis Data', 3, 2),
('TI203', 'Aljabar Linear', 3, 2),
('TI204', 'Arsitektur Komputer', 3, 2),
('TI205', 'Statistika', 2, 2),
('TI301', 'Pemrograman Berorientasi Objek', 3, 3),
('TI302', 'Sistem Operasi', 3, 3),
('TI303', 'Jaringan Komputer', 3, 3),
('TI304', 'Analisis dan Desain Sistem', 3, 3),
('TI305', 'Interaksi Manusia dan Komputer', 2, 3),
('TI401', 'Pemrograman Web', 3, 4),
('TI402', 'Basis Data Lanjut', 3, 4),
('TI403', 'Rekayasa Perangkat Lunak', 3, 4),
('TI404', 'Kecerdasan Buatan', 3, 4),
('TI405', 'Keamanan Informasi', 2, 4),
('TI501', 'Pemrograman Mobile', 3, 5),
('TI502', 'Pengujian Perangkat Lunak', 3, 5),
('TI503', 'Data Mining', 3, 5),
('TI504', 'Komputasi Awan', 3, 5),
('TI505', 'Manajemen Proyek TI', 3, 5),
('TI506', 'Etika Profesi', 2, 5),
('TI601', 'Machine Learning', 3, 6),
('TI602', 'Internet of Things', 3, 6),
('TI603', 'Metodologi Penelitian', 3, 6),
('TI604', 'Sistem Terdistribusi', 3, 6),
('TI605', 'Kewirausahaan', 2, 6),
('TI701', 'Kerja Praktik', 2, 7),
('TI702', 'Big Data', 3, 7),
('TI703', 'Pemrograman Paralel', 3, 7),
('TI704', 'Computer Vision', 3, 7),
('TI705', 'Audit Sistem Informasi', 2, 7),
('TI801', 'Skripsi', 6, 8),
('TI802', 'Seminar Hasil', 2, 8);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_tugas`
--

CREATE TABLE `nilai_tugas` (
  `id` int(11) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `kode_mk` varchar(10) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_tugas`
--

INSERT INTO `nilai_tugas` (`id`, `nim`, `kode_mk`, `judul`, `nilai`, `tanggal`) VALUES
(1, '20240002', 'TI501', 'Tugas 1 - Layout Aplikasi', 85.00, '2026-09-22'),
(2, '20240002', 'TI501', 'Tugas 2 - Navigasi dan State', 90.00, '2026-10-13'),
(3, '20240002', 'TI501', 'Tugas 3 - Integrasi API', 88.00, '2026-11-10'),
(4, '20240002', 'TI502', 'Tugas 1 - Test Case Login', 80.00, '2026-09-24'),
(5, '20240002', 'TI502', 'Tugas 2 - Laporan Black Box', 85.00, '2026-10-15'),
(6, '20240002', 'TI502', 'Tugas 3 - Unit Test', 78.00, '2026-11-12'),
(7, '20240002', 'TI503', 'Tugas 1 - Preprocessing Data', 92.00, '2026-09-23'),
(8, '20240002', 'TI503', 'Tugas 2 - Decision Tree', 86.00, '2026-10-14'),
(9, '20240002', 'TI503', 'Tugas 3 - Clustering K-Means', 89.00, '2026-11-11'),
(10, '20240002', 'TI504', 'Tugas 1 - Deploy VM Cloud', 84.00, '2026-09-25'),
(11, '20240002', 'TI504', 'Tugas 2 - Studi Kasus AWS vs GCP', 90.00, '2026-10-16'),
(12, '20240002', 'TI504', 'Tugas 3 - Container Docker', 87.00, '2026-11-13'),
(13, '20240002', 'TI505', 'Tugas 1 - Project Charter', 91.00, '2026-09-26'),
(14, '20240002', 'TI505', 'Tugas 2 - WBS dan Jadwal', 85.00, '2026-10-17'),
(15, '20240002', 'TI505', 'Tugas 3 - Manajemen Risiko', 88.00, '2026-11-14'),
(16, '20240002', 'TI506', 'Tugas 1 - Kasus Etika Profesi', 82.00, '2026-09-27'),
(17, '20240002', 'TI506', 'Tugas 2 - Resume Kode Etik', 90.00, '2026-10-18'),
(18, '20240002', 'TI506', 'Tugas 3 - Presentasi Kelompok', 86.00, '2026-11-15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `keaktifan`
--
ALTER TABLE `keaktifan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aktif` (`nim`,`semester`);

--
-- Indexes for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hadir` (`nim`,`kode_mk`),
  ADD KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_krs` (`nim`,`kode_mk`),
  ADD KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`kode`);

--
-- Indexes for table `nilai_tugas`
--
ALTER TABLE `nilai_tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nim` (`nim`),
  ADD KEY `kode_mk` (`kode_mk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `keaktifan`
--
ALTER TABLE `keaktifan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kehadiran`
--
ALTER TABLE `kehadiran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `krs`
--
ALTER TABLE `krs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `nilai_tugas`
--
ALTER TABLE `nilai_tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode`);

--
-- Constraints for table `keaktifan`
--
ALTER TABLE `keaktifan`
  ADD CONSTRAINT `keaktifan_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`);

--
-- Constraints for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `kehadiran_ibfk_2` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode`);

--
-- Constraints for table `krs`
--
ALTER TABLE `krs`
  ADD CONSTRAINT `krs_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `krs_ibfk_2` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode`);

--
-- Constraints for table `nilai_tugas`
--
ALTER TABLE `nilai_tugas`
  ADD CONSTRAINT `nilai_tugas_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `nilai_tugas_ibfk_2` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
