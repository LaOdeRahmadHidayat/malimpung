-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 11, 2024 at 08:12 AM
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
-- Database: `db_malimpung`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `username`, `password`, `level`) VALUES
(1, 'admin', 'admin123', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tb_akta`
--

CREATE TABLE `tb_akta` (
  `id_akta` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tempat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jkl` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `agama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `anak` int NOT NULL,
  `ayah` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `ibu` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pdf` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_akta`
--

INSERT INTO `tb_akta` (`id_akta`, `nama`, `tempat`, `tanggal`, `jkl`, `agama`, `anak`, `ayah`, `ibu`, `pdf`, `keterangan`) VALUES
(3, 'nisa', 'Makassar', '2023-09-08', 'Laki-laki', 'Islam', 8, 'jjj', 'hhd', 'SKRIPSI ELYANA DAN ALIF FAHILLAH.pdf', 'Terima');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pindah`
--

CREATE TABLE `tb_pindah` (
  `id_pindah` int NOT NULL,
  `nik` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telepon` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `desa` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kec` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kab` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prov` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `alasan` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `pdf` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pindah`
--

INSERT INTO `tb_pindah` (`id_pindah`, `nik`, `nama`, `alamat`, `pekerjaan`, `telepon`, `desa`, `kec`, `kab`, `prov`, `alasan`, `pdf`, `keterangan`) VALUES
(2, '908', 'nisa', 'Tamalanrea', 'Mhs', '08968675768', 'Wawesa', 'Batalaiworu', 'Muna', 'Sulawesi Tenggara', 'jjjj', '4231-12713-1-PB.pdf', 'Terima');

-- --------------------------------------------------------

--
-- Table structure for table `tb_skck`
--

CREATE TABLE `tb_skck` (
  `id_skck` int NOT NULL,
  `nik` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jkl` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `agama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pdf` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_skck`
--

INSERT INTO `tb_skck` (`id_skck`, `nik`, `nama`, `jkl`, `agama`, `alamat`, `pekerjaan`, `pdf`, `keterangan`) VALUES
(7, '908', 'nisa', 'Perempuan', 'Islam', 'Tamalanrea', 'developer', 'SKRIPSI ELYANA DAN ALIF FAHILLAH.pdf', 'Terima');

-- --------------------------------------------------------

--
-- Table structure for table `tb_usaha`
--

CREATE TABLE `tb_usaha` (
  `id_usaha` int NOT NULL,
  `nik` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jkl` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_usaha` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_usaha` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pdf` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_usaha`
--

INSERT INTO `tb_usaha` (`id_usaha`, `nik`, `nama`, `jkl`, `alamat`, `jenis_usaha`, `nama_usaha`, `pdf`, `keterangan`) VALUES
(9, '908', 'nisa', 'Perempuan', 'Tamalanrea', 'Pedagang', 'Hidayat Collection', '4231-12713-1-PB.pdf', ''),
(10, '74848', 'La Ode', 'Laki-laki', 'Tamalanrea', 'Pedagang', 'Hidayat Collection', '4231-12713-1-PB.pdf', 'Tolak');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `username`, `password`, `level`) VALUES
(1, 'Astri', 'astri', '1234', 'user'),
(2, 'nisa', 'nisa', '12345', 'user'),
(3, 'La Ode', 'ode', 'ode', 'user'),
(4, 'nisa', 'nisa', 'nisa', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_akta`
--
ALTER TABLE `tb_akta`
  ADD PRIMARY KEY (`id_akta`);

--
-- Indexes for table `tb_pindah`
--
ALTER TABLE `tb_pindah`
  ADD PRIMARY KEY (`id_pindah`);

--
-- Indexes for table `tb_skck`
--
ALTER TABLE `tb_skck`
  ADD PRIMARY KEY (`id_skck`);

--
-- Indexes for table `tb_usaha`
--
ALTER TABLE `tb_usaha`
  ADD PRIMARY KEY (`id_usaha`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_akta`
--
ALTER TABLE `tb_akta`
  MODIFY `id_akta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_pindah`
--
ALTER TABLE `tb_pindah`
  MODIFY `id_pindah` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_skck`
--
ALTER TABLE `tb_skck`
  MODIFY `id_skck` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_usaha`
--
ALTER TABLE `tb_usaha`
  MODIFY `id_usaha` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
