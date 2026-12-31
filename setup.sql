CREATE DATABASE IF NOT EXISTS `ppdbonline` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ppdbonline`;

--
-- Table structure for table `tbl_admin`
--
CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--
INSERT INTO `tbl_admin` (`username`, `password`) VALUES
('admin', '$2y$10$lQXL5WOxa58qCkIMZV/Viu9A.Uch8r58WWzYUrHaK54C98DeWT9E6'); -- password: admin

--
-- Table structure for table `tbl_siswa`
--
CREATE TABLE `tbl_siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jalur` enum('Prestasi Akademik','Prestasi Non-Akademik','Afirmasi') NOT NULL,
  `nilai_raport` decimal(5,2) DEFAULT NULL,
  `file_raport` varchar(255) DEFAULT NULL,
  `prestasi` varchar(255) DEFAULT NULL,
  `file_prestasi` varchar(255) DEFAULT NULL,
  `file_kip` varchar(255) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `status` enum('Pending','Diterima','Ditolak') NOT NULL DEFAULT 'Pending',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  UNIQUE KEY `nisn` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

