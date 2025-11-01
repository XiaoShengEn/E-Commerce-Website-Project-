-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 01:35 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_efsf`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_catalogues`
--

CREATE TABLE `tb_catalogues` (
  `catalogue_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `jasa_name` varchar(256) NOT NULL,
  `description` text NOT NULL,
  `price` int(11) NOT NULL,
  `status_publish` enum('Y','N') NOT NULL,
  `user_id` int(5) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_catalogues`
--

INSERT INTO `tb_catalogues` (`catalogue_id`, `image`, `jasa_name`, `description`, `price`, `status_publish`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '20250615_971709079.jpg', 'SD Grade Gunpla', 'Ukuran kecil, gaya super-deformed, dan tampilan lucu yang ikonik. Cocok untuk pemula atau kolektor yang ingin sesuatu yang simpel namun tetap keren.', 50000, 'Y', 1, '2025-06-15 13:54:18', NULL),
(6, '20250615_1654190534.jpg', 'HG Grade Gunpla', 'Grade paling populer dengan detail seimbang dan perakitan yang menyenangkan. Ideal untuk semua level, dari pemula hingga veteran.                                        ', 100000, 'Y', 1, '2025-06-15 15:08:43', NULL),
(8, '20250615_2108050957.jpg', 'RG Grade Gunpla', 'Detail tinggi, inner frame kompleks, dan mekanisme realistis dalam skala kecil. Tantangan dan hasil akhir yang memuaskan bagi para kolektor serius.', 200000, 'Y', 1, '2025-06-15 15:07:44', NULL),
(9, '20250615_1228251563.jpg', 'MG Grade Gunpla', 'Gunpla dengan tingkat detail dan artikulasi tinggi, lengkap dengan inner frame dan part kompleks. Ukuran 1/100 membuatnya ideal untuk pajangan kelas menengah ke atas.', 300000, 'Y', 1, '2025-06-15 15:08:30', NULL),
(11, '20250615_2048789028.jpeg', 'PG Grade Gunpla', 'Puncak dari dunia Gunpla. Skala besar 1/60 dengan mekanisme rumit, part super detail, dan tingkat kesulitan tinggi.', 500000, 'Y', 1, '2025-06-15 15:09:17', NULL),
(12, '20250615_21605462.jpeg', 'Mega Size Gunpla', 'Ukuran super besar (1/48) dengan desain sederhana namun sangat mencolok. Cocok untuk display besar atau koleksi ikonik.', 350000, 'Y', 1, '2025-06-15 15:09:46', NULL),
(14, '20250615_1589291602.jpg', 'Panel Lining', '<p>Menambahkan garis-garis halus pada lekukan panel untuk mempertegas detail dan memberi kesan lebih hidup pada Gunpla-mu.</p>                                                                                ', 50000, 'Y', 1, '2025-06-15 15:10:22', NULL),
(15, '20250615_1856840738.jpg', 'Top Coating', '<p>Finishing akhir untuk melindungi dan menyempurnakan tampilan Gunpla. Tersedia dalam varian <strong data-start=\"541\" data-end=\"550\">matte</strong>, <strong data-start=\"552\" data-end=\"566\">semi-gloss</strong>, atau <strong data-start=\"573\" data-end=\"583\">glossy</strong>.</p>                                                                                ', 150000, 'Y', 1, '2025-06-15 15:10:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_order`
--

CREATE TABLE `tb_order` (
  `order_id` int(11) NOT NULL,
  `catalogue_id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(256) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `nama_modelkit` varchar(120) NOT NULL,
  `metode_pengiriman` varchar(120) NOT NULL,
  `bukti_transfer` varchar(256) NOT NULL,
  `status` enum('pending','accepted','rejected','') NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_order`
--

INSERT INTO `tb_order` (`order_id`, `catalogue_id`, `name`, `email`, `phone_number`, `nama_modelkit`, `metode_pengiriman`, `bukti_transfer`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, 'Shaun Patrick Hendra', 'matiusshaunpatrickhendra@gmail.com', '082123641726', 'HG Mighty Strike Freedom', 'Pick Up Sendiri', '20250615_684f31beebc1d.jpg', 'accepted', '2025-06-15 22:49:02', '2025-06-16 00:12:05'),
(2, 1, 'Shaun Patrick Hendra', 'matiusshaunpatrickhendra@gmail.com', '082123641726', 'SD Aerial Gundam', 'Pick Up Sendiri', '20250615_684f3265cc8f6.jpg', 'pending', '2025-06-15 22:51:49', NULL),
(4, 9, 'Sismul', 'glaxlovato@gmail.com', '082123641726', 'MG Vidar', 'Pick Up Sendiri', '20250615_684f3514314f3.jpg', 'pending', '2025-06-15 23:03:16', NULL),
(6, 14, 'Shaun Patrick Hendra', 'matiusshaunpatrickhendra@gmail.com', '082123641726', 'HG Barbatos', 'Kurir', '20250615_684f35a6b4402.jpg', 'pending', '2025-06-15 23:05:42', NULL),
(7, 15, 'Johan', 'johanlim@gmail.com', '0821696420', 'MGSD Wing Gundam', 'Pick Up Sendiri', '20250616_684f439c2af1e.jpg', 'pending', '2025-06-16 00:05:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_settings`
--

CREATE TABLE `tb_settings` (
  `id` int(2) NOT NULL,
  `website_name` varchar(256) NOT NULL,
  `phone_number1` varchar(15) NOT NULL,
  `phone_number2` varchar(15) NOT NULL,
  `email1` varchar(80) NOT NULL,
  `email2` varchar(80) NOT NULL,
  `address` text NOT NULL,
  `maps` text NOT NULL,
  `logo` varchar(80) NOT NULL,
  `facebook_url` varchar(256) NOT NULL,
  `instagram_url` varchar(256) NOT NULL,
  `youtube_url` varchar(256) NOT NULL,
  `header_business_hour` varchar(160) NOT NULL,
  `time_business_hour` text NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_settings`
--

INSERT INTO `tb_settings` (`id`, `website_name`, `phone_number1`, `phone_number2`, `email1`, `email2`, `address`, `maps`, `logo`, `facebook_url`, `instagram_url`, `youtube_url`, `header_business_hour`, `time_business_hour`, `created_at`, `updated_at`) VALUES
(1, 'E.F.S.F. Builds Admin', '082123641726', '', 'efsfbuilds@gmail.com', '', '', '', '', '', '', '', '', '', '2025-06-14 10:23:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `user_id` int(5) NOT NULL,
  `name` varchar(80) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password` varchar(256) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`user_id`, `name`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$Bpac5PXgLIKvtVrngg3onOoTzfLMduiw2bkxZEJI2aCY3Nc2nm09m', '2025-06-14 08:33:55', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_catalogues`
--
ALTER TABLE `tb_catalogues`
  ADD PRIMARY KEY (`catalogue_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `catalogue_id` (`catalogue_id`);

--
-- Indexes for table `tb_settings`
--
ALTER TABLE `tb_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_catalogues`
--
ALTER TABLE `tb_catalogues`
  MODIFY `catalogue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_order`
--
ALTER TABLE `tb_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_settings`
--
ALTER TABLE `tb_settings`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `user_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_catalogues`
--
ALTER TABLE `tb_catalogues`
  ADD CONSTRAINT `user_id_catalogue_idx` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD CONSTRAINT `catalogue_id_order_idx` FOREIGN KEY (`catalogue_id`) REFERENCES `tb_catalogues` (`catalogue_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
