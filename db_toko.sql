-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 01:05 PM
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
-- Database: `db_toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `kasir_barang`
--

CREATE TABLE `kasir_barang` (
  `id_barang` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `hargaPGS` double NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kasir_detail_transaksi`
--

CREATE TABLE `kasir_detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `hargaPCS` double NOT NULL,
  `subtotal` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_detail_transaksi`
--

INSERT INTO `kasir_detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `nama_produk`, `jumlah`, `hargaPCS`, `subtotal`) VALUES
(1, 1, 2, 'ASUS ROG STRIX G16', 2, 10000000, 20000000),
(2, 2, 2, 'ASUS ROG STRIX G16', 2, 10000000, 20000000),
(3, 3, 2, 'ASUS ROG STRIX G16', 1, 10000000, 10000000),
(4, 4, 2, 'ASUS ROG STRIX G16', 1, 10000000, 10000000),
(5, 5, 2, 'ASUS ROG STRIX G16', 2, 10000000, 20000000);

-- --------------------------------------------------------

--
-- Table structure for table `kasir_keranjang`
--

CREATE TABLE `kasir_keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `tanggal` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kasir_produk`
--

CREATE TABLE `kasir_produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga_produk` double NOT NULL,
  `deskripsi` varchar(555) NOT NULL,
  `stok` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_produk`
--

INSERT INTO `kasir_produk` (`id_produk`, `nama_produk`, `harga_produk`, `deskripsi`, `stok`, `tanggal`, `foto`) VALUES
(2, 'ASUS ROG STRIX G16', 10000000, 'Laptop gaming kenceng banget', 5, '2025-10-10', '1760075542_ASUSROGStrixG162023i913980HX24CoreGamingLaptop.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `kasir_transaksi`
--

CREATE TABLE `kasir_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `total_kos` double NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `bayar` int(11) NOT NULL,
  `kembalian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_transaksi`
--

INSERT INTO `kasir_transaksi` (`id_transaksi`, `id_user`, `tanggal`, `total_kos`, `metode_pembayaran`, `bayar`, `kembalian`) VALUES
(1, 2, '2025-10-10', 20000000, '', 0, 0),
(2, 2, '2025-10-10', 20000000, '', 0, 0),
(3, 2, '2025-10-10', 10000000, '', 0, 0),
(4, 2, '2025-10-10', 10000000, '', 0, 0),
(5, 2, '2025-10-10', 20000000, '', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kasir_user`
--

CREATE TABLE `kasir_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Admin','Kasir') NOT NULL DEFAULT 'Kasir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_user`
--

INSERT INTO `kasir_user` (`id_user`, `username`, `password`, `level`) VALUES
(1, 'admin', 'admin123', 'Admin'),
(2, 'kasir', 'kasir123', 'Kasir');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kasir_barang`
--
ALTER TABLE `kasir_barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `fk_barang_produk` (`id_produk`);

--
-- Indexes for table `kasir_detail_transaksi`
--
ALTER TABLE `kasir_detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_transaksi` (`id_transaksi`),
  ADD KEY `fk_detail_produk` (`id_produk`);

--
-- Indexes for table `kasir_keranjang`
--
ALTER TABLE `kasir_keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `kasir_produk`
--
ALTER TABLE `kasir_produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `kasir_transaksi`
--
ALTER TABLE `kasir_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_transaksi_user` (`id_user`);

--
-- Indexes for table `kasir_user`
--
ALTER TABLE `kasir_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kasir_barang`
--
ALTER TABLE `kasir_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kasir_detail_transaksi`
--
ALTER TABLE `kasir_detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kasir_keranjang`
--
ALTER TABLE `kasir_keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kasir_produk`
--
ALTER TABLE `kasir_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kasir_transaksi`
--
ALTER TABLE `kasir_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kasir_user`
--
ALTER TABLE `kasir_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kasir_barang`
--
ALTER TABLE `kasir_barang`
  ADD CONSTRAINT `fk_barang_produk` FOREIGN KEY (`id_produk`) REFERENCES `kasir_produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kasir_detail_transaksi`
--
ALTER TABLE `kasir_detail_transaksi`
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `kasir_produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `kasir_transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kasir_keranjang`
--
ALTER TABLE `kasir_keranjang`
  ADD CONSTRAINT `kasir_keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `kasir_user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `kasir_keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `kasir_produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `kasir_transaksi`
--
ALTER TABLE `kasir_transaksi`
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `kasir_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

