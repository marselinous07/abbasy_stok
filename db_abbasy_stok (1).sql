-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2026 at 04:36 AM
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
-- Database: `db_abbasy_stok`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_sku` varchar(20) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `satuan_id` int(11) NOT NULL,
  `harga_beli` decimal(15,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_sku`, `nama_barang`, `kategori_id`, `satuan_id`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `created_at`, `updated_at`) VALUES
(4, 'STC-001', 'Cromo', 1, 1, 2000.00, 5000.00, 100, 50, '2026-05-11 15:15:10', '2026-05-18 11:26:20'),
(5, 'STC-002', 'Vinily glossy', 1, 1, 2500.00, 5000.00, 79, 50, '2026-05-11 15:16:06', '2026-05-18 12:05:08'),
(6, 'STC-003', 'Vinily doff', 1, 1, 2500.00, 5000.00, 360, 50, '2026-05-11 15:17:10', '2026-05-18 12:04:50'),
(7, 'STC-004', 'Vinily Transparant', 1, 1, 2500.00, 5000.00, 350, 50, '2026-05-11 15:17:48', '2026-05-18 12:42:02'),
(8, 'STC-005', 'Sticker Hologram', 1, 1, 2500.00, 5000.00, 100, 50, '2026-05-11 15:18:26', '2026-05-18 12:02:47'),
(9, 'STC-006', 'Sticker Gold', 1, 1, 2500.00, 5000.00, 250, 50, '2026-05-11 15:19:02', '2026-05-18 12:02:30'),
(10, 'STC-007', 'Sticker Doff', 1, 1, 2500.00, 5000.00, 400, 50, '2026-05-11 15:20:02', '2026-05-18 12:02:11'),
(11, 'KTS-001', 'Art Paper 120', 2, 1, 2000.00, 3000.00, 146, 50, '2026-05-11 15:21:35', '2026-05-18 12:01:34'),
(12, 'KTS-002', 'Art Paper 150', 2, 1, 2000.00, 3000.00, 57, 50, '2026-05-11 15:22:16', '2026-05-18 12:01:03'),
(13, 'KTS-003', 'Art Carton 210', 2, 1, 4500.00, 5500.00, 78, 50, '2026-05-11 15:22:53', '2026-05-18 11:59:08'),
(14, 'KTS-004', 'Art Carton 230', 2, 1, 4500.00, 5500.00, 64, 50, '2026-05-11 15:23:24', '2026-05-18 11:59:38'),
(15, 'KTS-005', 'Art Carton 260', 2, 1, 4000.00, 5000.00, 89, 50, '2026-05-11 15:24:14', '2026-05-18 12:00:40'),
(16, 'KTS-006', 'Kertas Tik 200 gr', 2, 1, 2500.00, 3000.00, 43, 50, '2026-05-11 15:24:50', '2026-05-18 12:00:12');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `no_job_order` varchar(50) DEFAULT NULL,
  `pemohon` varchar(100) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id`, `tanggal`, `no_job_order`, `pemohon`, `user_id`, `created_at`) VALUES
(2, '2026-05-11', 'Opsional', 'Budi', 1, '2026-05-11 15:36:19'),
(3, '2026-05-18', 'Opsional', 'Agus', 1, '2026-05-18 10:52:13'),
(4, '2026-05-18', 'Opsional', 'Agus', 1, '2026-05-18 12:42:02');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar_detail`
--

CREATE TABLE `barang_keluar_detail` (
  `id` int(11) NOT NULL,
  `barang_keluar_id` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar_detail`
--

INSERT INTO `barang_keluar_detail` (`id`, `barang_keluar_id`, `barang_id`, `qty`, `keterangan`) VALUES
(2, 2, 4, 1, ''),
(3, 3, 13, 150, 'Lunas'),
(4, 4, 7, 50, 'Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `no_referensi` varchar(50) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `total_nilai` decimal(15,2) DEFAULT 0.00,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id`, `tanggal`, `no_referensi`, `supplier_id`, `total_nilai`, `user_id`, `created_at`) VALUES
(5, '2026-05-11', 'INV-22277651', 3, 500000.00, 1, '2026-05-11 15:33:49'),
(6, '2026-05-11', 'INV-22277651', 3, 500000.00, 1, '2026-05-11 15:35:27'),
(7, '2026-05-18', 'INV-22277651', 3, 150000.00, 1, '2026-05-18 10:51:39'),
(8, '2026-05-18', 'INV-22277651', 3, 200000.00, 1, '2026-05-18 11:26:20'),
(9, '2026-05-18', 'INV-22277651', 3, 351000.00, 1, '2026-05-18 11:59:08'),
(10, '2026-05-18', 'INV-22277651', 3, 288000.00, 1, '2026-05-18 11:59:38'),
(11, '2026-05-18', 'INV-22277651', 3, 107500.00, 1, '2026-05-18 12:00:12'),
(12, '2026-05-18', 'INV-22277651', 3, 356000.00, 1, '2026-05-18 12:00:40'),
(13, '2026-05-18', 'INV-22277651', 3, 114000.00, 1, '2026-05-18 12:01:03'),
(14, '2026-05-18', 'INV-22277651', 3, 292000.00, 1, '2026-05-18 12:01:34'),
(15, '2026-05-18', 'INV-22277651', 3, 1000000.00, 1, '2026-05-18 12:02:11'),
(16, '2026-05-18', 'INV-22277651', 3, 625000.00, 1, '2026-05-18 12:02:30'),
(17, '2026-05-18', 'INV-22277651', 3, 250000.00, 1, '2026-05-18 12:02:47'),
(18, '2026-05-18', 'INV-22277651', 3, 900000.00, 1, '2026-05-18 12:04:50'),
(19, '2026-05-18', 'INV-22277651', 3, 197500.00, 1, '2026-05-18 12:05:08'),
(20, '2026-05-18', 'INV-22277651', 3, 1000000.00, 1, '2026-05-18 12:05:40');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk_detail`
--

CREATE TABLE `barang_masuk_detail` (
  `id` int(11) NOT NULL,
  `barang_masuk_id` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_beli` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk_detail`
--

INSERT INTO `barang_masuk_detail` (`id`, `barang_masuk_id`, `barang_id`, `qty`, `harga_beli`, `subtotal`) VALUES
(1, 5, 13, 100, 5000.00, 500000.00),
(2, 6, 4, 1, 500000.00, 500000.00),
(3, 7, 13, 50, 3000.00, 150000.00),
(4, 8, 4, 100, 2000.00, 200000.00),
(5, 9, 13, 78, 4500.00, 351000.00),
(6, 10, 14, 64, 4500.00, 288000.00),
(7, 11, 16, 43, 2500.00, 107500.00),
(8, 12, 15, 89, 4000.00, 356000.00),
(9, 13, 12, 57, 2000.00, 114000.00),
(10, 14, 11, 146, 2000.00, 292000.00),
(11, 15, 10, 400, 2500.00, 1000000.00),
(12, 16, 9, 250, 2500.00, 625000.00),
(13, 17, 8, 100, 2500.00, 250000.00),
(14, 18, 6, 360, 2500.00, 900000.00),
(15, 19, 5, 79, 2500.00, 197500.00),
(16, 20, 7, 400, 2500.00, 1000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Sticker'),
(2, 'Kertas'),
(3, 'Tinta'),
(4, 'Sticker Roll');

-- --------------------------------------------------------

--
-- Table structure for table `log_stok`
--

CREATE TABLE `log_stok` (
  `id` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `jenis_transaksi` enum('Masuk','Keluar','Edit Stok') NOT NULL,
  `qty` int(11) NOT NULL,
  `stok_sebelum` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_stok`
--

INSERT INTO `log_stok` (`id`, `barang_id`, `jenis_transaksi`, `qty`, `stok_sebelum`, `stok_sesudah`, `keterangan`, `user_id`, `created_at`) VALUES
(1, 13, 'Masuk', 100, 0, 100, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-11 15:33:49'),
(2, 4, 'Masuk', 1, 0, 1, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-11 15:35:27'),
(3, 4, 'Keluar', 1, 1, 0, 'Pemakaian Job: Opsional', 1, '2026-05-11 15:36:19'),
(4, 13, 'Masuk', 50, 100, 150, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 10:51:39'),
(5, 13, 'Keluar', 150, 150, 0, 'Pemakaian Job: Opsional', 1, '2026-05-18 10:52:13'),
(6, 4, 'Masuk', 100, 0, 100, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 11:26:20'),
(7, 13, 'Masuk', 78, 0, 78, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 11:59:08'),
(8, 14, 'Masuk', 64, 0, 64, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 11:59:38'),
(9, 16, 'Masuk', 43, 0, 43, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:00:12'),
(10, 15, 'Masuk', 89, 0, 89, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:00:40'),
(11, 12, 'Masuk', 57, 0, 57, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:01:03'),
(12, 11, 'Masuk', 146, 0, 146, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:01:34'),
(13, 10, 'Masuk', 400, 0, 400, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:02:11'),
(14, 9, 'Masuk', 250, 0, 250, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:02:30'),
(15, 8, 'Masuk', 100, 0, 100, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:02:47'),
(16, 6, 'Masuk', 360, 0, 360, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:04:50'),
(17, 5, 'Masuk', 79, 0, 79, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:05:08'),
(18, 7, 'Masuk', 400, 0, 400, 'Penerimaan No.Ref: INV-22277651', 1, '2026-05-18 12:05:40'),
(19, 7, 'Keluar', 50, 400, 350, 'Pemakaian Job: Opsional', 1, '2026-05-18 12:42:02');

-- --------------------------------------------------------

--
-- Table structure for table `satuan`
--

CREATE TABLE `satuan` (
  `id` int(11) NOT NULL,
  `nama_satuan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `satuan`
--

INSERT INTO `satuan` (`id`, `nama_satuan`) VALUES
(1, 'Lembar'),
(2, 'Liter'),
(3, 'Meter'),
(4, 'Pack');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `kontak_person` varchar(50) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `nama_supplier`, `kontak_person`, `telepon`, `alamat`, `created_at`) VALUES
(3, 'JOSSPRINT', 'JOSPRINT', '0977762551', 'BSD', '2026-05-11 10:57:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Operator','Pemimpin') NOT NULL DEFAULT 'Operator',
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Administrator', 'admin@abbasy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Aktif', '2026-05-08 15:10:19'),
(2, 'Pimpinan', 'Pimpinan@gmail.com', '$2y$10$pI1uf1NH9KeQh7wxRXweROAzchlpdziianhU75WypPPumV8c.RZ22', 'Admin', 'Aktif', '2026-05-20 07:32:30'),
(4, 'piya', 'piya@gmail.com', '$2y$10$OCNJfs64LF8GLQSkCu/uJeVUL71/7fO2O8HorYWO1WD1QC7TIoDh6', 'Operator', 'Aktif', '2026-05-20 07:36:45'),
(6, 'caca', 'caca@gmail.com', '$2y$10$eh1Qqz9lM/3hdFWJdMQmeOQgpI82uxrUobrl1hvXIPQKISsagf9YO', 'Pemimpin', 'Aktif', '2026-05-20 10:39:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_sku` (`kode_sku`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `satuan_id` (`satuan_id`);

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `barang_keluar_detail`
--
ALTER TABLE `barang_keluar_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_keluar_id` (`barang_keluar_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `barang_masuk_detail`
--
ALTER TABLE `barang_masuk_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_masuk_id` (`barang_masuk_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log_stok`
--
ALTER TABLE `log_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_id` (`barang_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `satuan`
--
ALTER TABLE `satuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `barang_keluar_detail`
--
ALTER TABLE `barang_keluar_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `barang_masuk_detail`
--
ALTER TABLE `barang_masuk_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `log_stok`
--
ALTER TABLE `log_stok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `satuan`
--
ALTER TABLE `satuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  ADD CONSTRAINT `barang_ibfk_2` FOREIGN KEY (`satuan_id`) REFERENCES `satuan` (`id`);

--
-- Constraints for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `barang_keluar_detail`
--
ALTER TABLE `barang_keluar_detail`
  ADD CONSTRAINT `barang_keluar_detail_ibfk_1` FOREIGN KEY (`barang_keluar_id`) REFERENCES `barang_keluar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_keluar_detail_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);

--
-- Constraints for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_masuk_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `barang_masuk_detail`
--
ALTER TABLE `barang_masuk_detail`
  ADD CONSTRAINT `barang_masuk_detail_ibfk_1` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_masuk_detail_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);

--
-- Constraints for table `log_stok`
--
ALTER TABLE `log_stok`
  ADD CONSTRAINT `log_stok_ibfk_1` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `log_stok_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
