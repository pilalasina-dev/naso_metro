-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 06:41 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `naso`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `cat` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `cat`, `name`, `price`) VALUES
(1, 'BAKSO', 'Bakso Malang Na.So', 19000),
(2, 'BAKSO', 'Bakso Komplit Na.So', 26000),
(3, 'BAKSO', 'Bakso Malang Bakungan Na.So', 24000),
(4, 'MIE', 'Mie Yamin Manis', 17000),
(5, 'MIE', 'Mie Yamin Gurih', 17000),
(6, 'MIE', 'Mie Yamin Pedas (Chili Oil)', 17000),
(7, 'MIE', 'Kwetiau Goreng', 18000),
(8, 'MIE', 'Indomie Geprek', 17000),
(9, 'MIE', 'Indomie Goreng', 10000),
(10, 'NASI', 'Nasi Geprek', 16000),
(11, 'COFFEE', 'Kopi Na.So', 16000),
(12, 'COFFEE', 'Americano', 15000),
(13, 'NON COFFEE', 'Matcha Latte', 18000),
(14, 'NON COFFEE', 'Taro Latte', 15000),
(15, 'NON COFFEE', 'Strawberry Susu', 13000),
(16, 'TEA', 'Thai Tea', 13000),
(17, 'TEA', 'Lychee Tea', 13000),
(18, 'TEA', 'Lemon Tea', 11000),
(19, 'TEA', 'Ice Tea', 5000),
(20, 'ALA CARTE', 'French Fries', 13000),
(21, 'ALA CARTE', 'Bakso Tahu', 4000),
(22, 'ALA CARTE', 'Pangsit Gulung', 4000),
(23, 'ALA CARTE', 'Bakwan Pangsit', 3000),
(24, 'ALA CARTE', 'Siomay Goreng', 3000),
(25, 'ALA CARTE', 'Pangsit Lipat', 3000),
(26, 'ALA CARTE', 'Ekstra Chili Oil', 3000),
(27, 'ALA CARTE', 'Nasi Putih', 5000),
(28, 'ALA CARTE', 'Piscok', 13000);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `table` varchar(50) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `cart` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`cart`)),
  `total` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `status` enum('pending','preparing','ready','completed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `phone`, `table`, `note`, `cart`, `total`, `time`, `status`) VALUES
(1, 'yuv', '', '8', '', '{\"Piscok\":{\"price\":13000,\"qty\":1},\"Bakso Tahu\":{\"price\":4000,\"qty\":1},\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":1},\"Kwetiau Goreng\":{\"price\":18000,\"qty\":2}}', 79000, '2025-12-10 15:00:35', 'pending'),
(2, 'yayan', '', '4', '', '{\"Strawberry Susu\":{\"price\":13000,\"qty\":3}}', 39000, '2025-12-10 15:21:09', 'pending'),
(3, 'yayan', '', '4', '', '{\"Strawberry Susu\":{\"price\":13000,\"qty\":3}}', 39000, '2025-12-10 15:21:13', 'pending'),
(4, 'yayan', '', '5', '', '{\"Mie Yamin Pedas (Chili Oil)\":{\"price\":17000,\"qty\":3}}', 51000, '2025-12-10 15:26:57', 'ready'),
(5, 'fito', '', '5', '', '{\"Bakso Malang Na.So\":{\"price\":19000,\"qty\":1}}', 19000, '2025-12-10 15:49:56', 'completed'),
(6, 'shanum', '', '1', '', '{\"Bakso Malang Na.So\":{\"price\":19000,\"qty\":2}}', 38000, '2025-12-10 16:00:01', 'pending'),
(7, 'alpan', '', '5', '', '{\"French Fries\":{\"price\":13000,\"qty\":1},\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":1}}', 39000, '2025-12-10 16:09:46', 'pending'),
(8, 'luthfia', '', '6', '', '{\"Indomie Goreng\":{\"price\":10000,\"qty\":1},\"Indomie Geprek\":{\"price\":17000,\"qty\":1}}', 27000, '2025-12-10 16:14:15', 'pending'),
(9, 'alpan', '', '4', '', '{\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":2}}', 52000, '2025-12-10 16:28:17', 'ready'),
(10, 'dinda', '', '3', '', '{\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":2}}', 52000, '2025-12-10 09:42:32', 'ready'),
(11, 'yuvita', '', '3', '', '{\"Mie Yamin Manis\":{\"price\":17000,\"qty\":2}}', 34000, '2025-12-10 09:46:30', 'ready'),
(12, 'vita', '', '4', '', '{\"Indomie Goreng\":{\"price\":10000,\"qty\":2}}', 20000, '2025-12-10 09:52:01', 'preparing'),
(13, 'fito', '', '5', '', '{\"Indomie Geprek\":{\"price\":17000,\"qty\":2}}', 34000, '2025-12-10 16:56:59', 'completed'),
(14, 'yuv', '', '4', '', '{\"Bakso Malang Bakungan Na.So\":{\"price\":24000,\"qty\":2}}', 48000, '2025-12-10 11:24:28', 'cancelled'),
(15, 'riyan', '', '3', '', '{\"Kopi Na.So\":{\"price\":16000,\"qty\":1}}', 16000, '2025-12-10 11:41:30', 'completed'),
(16, 'sari', '', '4', '', '{\"Mie Yamin Gurih\":{\"price\":17000,\"qty\":2}}', 34000, '2025-12-10 11:48:56', 'completed'),
(17, 'vita', '', '5', '', '{\"Bakso Malang Bakungan Na.So\":{\"price\":24000,\"qty\":1}}', 24000, '2025-12-10 12:32:23', 'pending'),
(18, 'tama', '', '4', '', '{\"Mie Yamin Gurih\":{\"price\":17000,\"qty\":2}}', 34000, '2025-12-10 13:02:57', 'pending'),
(19, 'rehan', '', '4', '', '{\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":1}}', 26000, '2025-12-10 13:16:56', 'completed'),
(20, 'fito', '', '6', '', '{\"Bakso Komplit Na.So\":{\"price\":26000,\"qty\":1},\"Bakso Malang Bakungan Na.So\":{\"price\":24000,\"qty\":1}}', 50000, '2025-12-11 04:09:23', 'completed'),
(21, 'y', '', '5', '', '{\"Bakso Tahu\":{\"price\":4000,\"qty\":2}}', 8000, '2025-12-11 05:22:58', 'completed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
