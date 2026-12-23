-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 12:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik_annisa`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_kwitansi`
--

CREATE TABLE `detail_kwitansi` (
  `id_detail` int(11) NOT NULL,
  `no_kwitansi` varchar(25) NOT NULL,
  `kode_obat` varchar(15) NOT NULL,
  `qty` int(11) NOT NULL,
  `jumlah` decimal(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_kwitansi`
--

INSERT INTO `detail_kwitansi` (`id_detail`, `no_kwitansi`, `kode_obat`, `qty`, `jumlah`) VALUES
(6, 'Inv/001/12/2026', 'Obt-002', 34, 850000);

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `kode_dokter` varchar(15) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(50) NOT NULL,
  `tarif` decimal(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`kode_dokter`, `nama_dokter`, `spesialis`, `tarif`) VALUES
('Dr-001', 'dr. Hendra', 'Umum', 40000),
('Dr-002', 'dr. Dewi', 'Anak', 60000);

-- --------------------------------------------------------

--
-- Table structure for table `identitas_klinik`
--

CREATE TABLE `identitas_klinik` (
  `id_klinik` int(11) NOT NULL,
  `nama_klinik` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL,
  `telp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `identitas_klinik`
--

INSERT INTO `identitas_klinik` (`id_klinik`, `nama_klinik`, `alamat`, `kota`, `telp`) VALUES
(1, 'Klinik Annisa', 'Jl Percetakan Negara NO 2', 'Jakarta', '(021) 4248900');

-- --------------------------------------------------------

--
-- Table structure for table `kwitansi`
--

CREATE TABLE `kwitansi` (
  `no_kwitansi` varchar(25) NOT NULL,
  `tgl_kwitansi` date NOT NULL,
  `no_pasien` varchar(15) NOT NULL,
  `kode_dokter` varchar(15) NOT NULL,
  `total_obat` decimal(12,0) NOT NULL DEFAULT 0,
  `total_bayar` decimal(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kwitansi`
--

INSERT INTO `kwitansi` (`no_kwitansi`, `tgl_kwitansi`, `no_pasien`, `kode_dokter`, `total_obat`, `total_bayar`) VALUES
('Inv/001/12/2026', '2026-12-20', 'Ps-003', 'Dr-002', 850000, 910000);

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `kode_obat` varchar(15) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `harga` decimal(12,0) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`kode_obat`, `nama_obat`, `harga`, `stok`) VALUES
('Obt-001', 'Amoxilin', 2000, 89),
('Obt-002', 'Bisolvon', 25000, 10);

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_pasien` varchar(15) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `JK` varchar(20) NOT NULL DEFAULT '',
  `pekerjaan` varchar(100) NOT NULL DEFAULT '',
  `alamat` text NOT NULL,
  `telp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_pasien`, `nama_pasien`, `JK`, `pekerjaan`, `alamat`, `telp`) VALUES
('Ps-001', 'Budi Santoso', 'Laki-laki', 'Karyawan', 'Cempaka Putih', '4210099'),
('Ps-002', 'Hanifah', 'Perempuan', 'Ibu Rumah Tangga', 'Rawasari', '4248951'),
('Ps-003', 'Asep', 'Laki-laki', 'Wiraswasta', 'Ampera', '123123');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'kasir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$10$ZRh7kZ7bBmnCJ1w.dQvEK.dnaXt/mRwXl0UsoQ9Xt1BIYLjOzIqZS', 'Administrator Klinik', 'admin'),
(2, 'kasir', '$2y$10$HiygMHvw0bxC2Yuh1enbAuFarAlCDSYY/RzNxVYHuAr8ympdapiRG', 'Staf Kasir', 'kasir');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_kwitansi`
--
ALTER TABLE `detail_kwitansi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `no_kwitansi` (`no_kwitansi`),
  ADD KEY `kode_obat` (`kode_obat`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`kode_dokter`);

--
-- Indexes for table `identitas_klinik`
--
ALTER TABLE `identitas_klinik`
  ADD PRIMARY KEY (`id_klinik`);

--
-- Indexes for table `kwitansi`
--
ALTER TABLE `kwitansi`
  ADD PRIMARY KEY (`no_kwitansi`),
  ADD KEY `no_pasien` (`no_pasien`),
  ADD KEY `kode_dokter` (`kode_dokter`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`kode_obat`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_pasien`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_kwitansi`
--
ALTER TABLE `detail_kwitansi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `identitas_klinik`
--
ALTER TABLE `identitas_klinik`
  MODIFY `id_klinik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_kwitansi`
--
ALTER TABLE `detail_kwitansi`
  ADD CONSTRAINT `detail_kwitansi_ibfk_1` FOREIGN KEY (`no_kwitansi`) REFERENCES `kwitansi` (`no_kwitansi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_kwitansi_ibfk_2` FOREIGN KEY (`kode_obat`) REFERENCES `obat` (`kode_obat`) ON UPDATE CASCADE;

--
-- Constraints for table `kwitansi`
--
ALTER TABLE `kwitansi`
  ADD CONSTRAINT `kwitansi_ibfk_1` FOREIGN KEY (`no_pasien`) REFERENCES `pasien` (`no_pasien`) ON UPDATE CASCADE,
  ADD CONSTRAINT `kwitansi_ibfk_2` FOREIGN KEY (`kode_dokter`) REFERENCES `dokter` (`kode_dokter`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
