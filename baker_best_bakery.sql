-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2025 at 07:43 AM
-- Server version: 8.0.25
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `baker_best_bakery`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `birth_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `email`, `full_name`, `phone`, `address`, `birth_date`, `created_at`) VALUES
(1, 'Anojan', '$2y$10$7D6Bx8ohnqBA58PGMRmJXOjbEovry15ga3XW0ep5VNRlXTkzYSGyK', 'ano@gmail.com', 'Vasantharasa Anojan', '0773019400', 'Kopay center kopay', '1999-12-04', '2025-11-23 07:54:56'),
(2, 'Thushani', '$2a$12$YvC0jxlwiEddR9G/6ZVf8.1YICfSxWMsmYq/Ugs/F7hNzVlewwGFO', 'thusha@gmail.com', 'Vasantharasa Thushani', '0774186861', 'Kopay center kopay', '2001-03-14', '2025-11-23 08:15:48'),
(3, 'Nithushan', '$2a$12$zyfYnCrEmuHp/YtDKmdIpOTlBOmkst4nXvcEG8ct0aWdHzh97DCaC', 'nithu@gmail.com', 'Vasantharasa Nithushan', '0707576607', 'Kopay center Kopay', '2004-05-06', '2025-11-23 08:17:47'),
(4, 'admin', '$2a$12$D1HSwj8f0dtE7xX7hQVrtOK.dEcUcuWypikvHHixwj3DSfVlTcScO', 'nithu@gmail.com', 'Vasantharasa Nithushan', '0774186861', 'kopay', '2004-05-06', '2025-11-23 07:43:36');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `Rating` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'unread',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`, `Rating`, `status`) VALUES
(53, 'shana', 'shana@gmail.com', 'Offers', 'nice', '2025-11-14 16:52:36', '0', 'read'),
(54, 'thushani', 'sharu@gmail.com', 'Location', 'Near', '2025-11-14 17:52:01', '0', 'unread'),
(55, 'Thush', 'jakee@gmail.com', 'Offers', 'awesome', '2025-11-14 17:54:18', '5', 'replied'),
(56, 'jakeepan', 'jakee@gmail.com', 'Location', 'Near', '2025-11-16 07:57:38', '4', 'unread'),
(57, 'sharu', 'sharu@gmail.com', 'Offers', 'New', '2025-11-16 08:01:29', '5', 'unread'),
(60, 'thuva', 'thuva@gmail.com', 'Best Bakery', 'Awesome', '2025-11-24 16:02:43', '0', 'replied'),
(61, 'thuva', 'nithu@gmail.com', 'Location', 'near', '2025-11-24 16:03:07', '5', 'read'),
(64, 'sayan', 'sayan@gmail.com', 'Offers', 'Any offers going?', '2025-11-29 06:14:05', '5', 'read'),
(66, 'sayan', 'thuva@gmail.com', 'Offers', 'new', '2025-11-29 09:03:10', '4', 'unread'),
(67, 'thusha', 'thusha@gmail.com', 'Offers', 'nice', '2025-11-29 09:23:11', '2', 'unread'),
(69, 'ano', 'ano@gmail.com', 'Offers', 'nice', '2025-11-29 13:17:51', '2', 'unread'),
(70, 'vithu', 'vithu@gmail.com', 'Offers', 'new', '2025-11-29 17:17:13', '1', 'unread'),
(71, 'thenu', 'thenu@gmail.com', 'Offers', 'nice', '2025-11-30 07:42:45', '3', 'unread'),
(72, 'vithu', 'thuva@gmail.com', 'sharu', 'hu', '2025-11-30 07:45:46', '3', 'unread'),
(73, 'Vasantharasa Nithushan', 'sharu@gmail.com', 'Offers', 'hello', '2025-11-30 07:57:23', '3', 'unread'),
(74, 'vithu', 'sharu@gmail.com', 'sharu', 'hi', '2025-12-01 05:49:36', '3', 'unread'),
(75, 'Vasantharasa Thushani', 'vasantharasanithushan06@gmail.com', 'Offers', 'wow', '2025-12-01 09:53:12', '4', 'unread'),
(76, 'vithu', 'jakee@gmail.com', 'Offers', 'Any offers going?', '2025-12-01 13:46:44', '3', 'unread'),
(77, 'vithu', 'sharu@gmail.com', 'Offers', 'awesome', '2025-12-01 16:57:38', '3', 'read'),
(78, 'Vasantharasa Thushani', 'sharu@gmail.com', 'Offers', 'wow', '2025-12-01 16:58:28', '4', 'unread'),
(79, 'sayan', 'vasantharasanithushan06@gmail.com', 'Offers', 'wow', '2025-12-01 16:58:52', '3', 'unread'),
(80, 'Nithushan', 'sharu@gmail.com', 'Offers', 'wow', '2025-12-02 18:12:48', '3', 'unread'),
(81, 'Nithushan', 'nithu@gmail.com', 'Offers', 'Any offers going?', '2025-12-02 19:17:22', '5', 'unread'),
(82, 'Vasantharasa Nithushan', 'nithu@gmail.com', 'Offers', 'i need to get more offers', '2025-12-03 07:38:17', '5', 'unread'),
(83, 'thusha', 'jakee@gmail.com', 'nice', 'gfmnjvgklmf', '2025-12-03 09:46:02', '5', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` varchar(20) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_time` time NOT NULL,
  `order_details` text NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','confirmed','ready','completed','cancelled') DEFAULT 'pending',
  `order_date` date NOT NULL,
  `order_time` time NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `customer_name`, `email`, `phone`, `pickup_date`, `pickup_time`, `order_details`, `quantity`, `total_amount`, `status`, `order_date`, `order_time`) VALUES
(50, 'BB20251123145736518', 'jakeepan', 'jakee@gmail.com', '0774186861', '2025-11-26', '23:30:00', 'Curry Bun - Quantity: 1 - LKR 100.00\r\nBlueberry Cupcake - Quantity: 1 - LKR 200.00\r\n', 2, 300.00, 'completed', '2025-11-23', '20:27:36'),
(52, 'BB20251124051559869', 'shana', 'shana@gmail.com', '0773019400', '2025-11-26', '01:00:00', 'Curry Bun - Quantity: 1 - LKR 100.00\r\nRoast Bread - Quantity: 1 - LKR 130.00\r\n', 2, 230.00, 'confirmed', '2025-11-24', '10:45:59'),
(53, 'BB20251124061325333', 'Alex Abishan', 'alex@gmail.com', '0759675721', '2025-11-26', '02:40:00', 'Curry Bun - Quantity: 1 - LKR 100.00\r\nSlice Bread - Quantity: 1 - LKR 150.00\r\nBlueberry Cupcake - Quantity: 1 - LKR 200.00\r\n', 3, 450.00, 'confirmed', '2025-11-24', '11:43:25'),
(55, 'BB20251124123749765', 'Saravanai Vasantharasa', 'vamirtha09@gmail.com', '0779235649', '2025-11-27', '10:00:00', 'Red Velvet Cupcake - Quantity: 1 - LKR 170.00\r\nStrawberry Cupcake - Quantity: 1 - LKR 250.00\r\nBlueberry Cupcake - Quantity: 1 - LKR 200.00\r\n', 3, 620.00, 'confirmed', '2025-11-24', '18:07:49'),
(56, 'BB20251124124008727', 'Vasantharasa Anojan', 'anojan@gmail.com', '0761342171', '2025-11-26', '10:00:00', 'Curry Bun - Quantity: 4 - LKR 400.00\r\nTea Bun - Quantity: 3 - LKR 240.00\r\nVanilla Cupcake - Quantity: 3 - LKR 450.00\r\n', 10, 1090.00, 'confirmed', '2025-11-24', '18:10:08'),
(58, 'BB20251124154722159', 'thuva', 'thuva@gmail.com', '0760576607', '2025-11-26', '12:00:00', 'Curry Bun - Quantity: 1 - LKR 100.00\r\nRoast Bread - Quantity: 1 - LKR 130.00\r\nSlice Bread - Quantity: 1 - LKR 150.00\r\n', 3, 380.00, 'pending', '2025-11-24', '21:17:22'),
(59, 'BB20251126141950119', 'V.Anojan', 'ano@gmail.com', '0760576607', '2025-11-27', '22:00:00', 'Roast Bread - Quantity: 3 - LKR 390.00\r\nSlice Bread - Quantity: 1 - LKR 150.00\r\n', 4, 540.00, 'pending', '2025-11-26', '19:49:50'),
(60, 'BB20251126175527612', 'Vasantharasa Thushani', 'nithu@gmail.com', '0773019400', '2025-11-28', '13:00:00', 'Curry Bun - Quantity: 9 - LKR 1080.00\r\nRoast Bread - Quantity: 4 - LKR 520.00\r\nBlueberry Cupcake - Quantity: 5 - LKR 1000.00\r\n', 18, 2600.00, 'pending', '2025-11-26', '23:25:27'),
(61, 'BB20251129061117459', 'sayan', 'sayan@gmail.com', '0774186861', '2025-11-30', '13:00:00', 'Curry Bun - Quantity: 2 - LKR 240.00\r\nRoast Bread - Quantity: 2 - LKR 260.00\r\nTea Bun - Quantity: 2 - LKR 160.00\r\nPuff - Quantity: 5 - LKR 650.00\r\nDanish Pastry - Quantity: 1 - LKR 230.00\r\nVanilla Cupcake - Quantity: 1 - LKR 150.00\r\nStrawberry Cupcake - Quantity: 2 - LKR 500.00\r\nRed Velvet Cupcake - Quantity: 2 - LKR 340.00\r\n', 17, 2530.00, 'confirmed', '2025-11-29', '11:41:17'),
(62, 'BB20251129083701629', 'sayan', 'ano@gmail.com', '0773019400', '2025-11-30', '18:00:00', 'Curry Bun - Quantity: 2 - LKR 240.00\r\nRoast Bread - Quantity: 2 - LKR 260.00\r\n', 4, 500.00, 'pending', '2025-11-29', '14:07:01'),
(63, 'BB20251129092234701', 'thusha', 'thusha@gmail.com', '0773019400', '2025-11-30', '17:59:00', 'Curry Bun - Quantity: 7 - LKR 840.00\r\nRoast Bread - Quantity: 5 - LKR 650.00\r\nSlice Bread - Quantity: 4 - LKR 600.00\r\n', 16, 2090.00, 'pending', '2025-11-29', '14:52:34'),
(64, 'BB20251129131844292', 'ano', 'ano@gmail.com', '0772673852', '2025-11-30', '19:00:00', 'Roast Bread - Quantity: 2 - LKR 260.00\r\nTea Bun - Quantity: 2 - LKR 160.00\r\n', 4, 420.00, 'pending', '2025-11-29', '18:48:44'),
(65, 'BB20251129170836742', 'vithu', 'vithu@gmail.com', '0760576607', '2025-11-30', '22:38:00', 'Curry Bun - Quantity: 1 - LKR 120.00\r\nRoast Bread - Quantity: 1 - LKR 130.00\r\nSlice Bread - Quantity: 8 - LKR 1200.00\r\n', 10, 1450.00, 'confirmed', '2025-11-29', '22:38:36'),
(66, 'BB20251130045228806', 'vithu', 'thuva@gmail.com', '0772673852', '2025-12-01', '15:31:00', 'Puff - Quantity: 3 - LKR 390.00\r\n', 3, 390.00, 'pending', '2025-11-30', '10:22:28'),
(67, 'BB20251130051951512', 'puvi', 'puvi@gmail.com', '0772673852', '2025-12-02', '14:00:00', 'Cream Bun - Quantity: 4 - LKR 400.00\r\nRed Velvet Cupcake - Quantity: 3 - LKR 510.00\r\nDanish Pastry - Quantity: 3 - LKR 690.00\r\n', 10, 1600.00, 'pending', '2025-11-30', '10:49:51'),
(68, 'BB20251130074209584', 'thenu', 'thenu@gmail.com', '0760576607', '2025-12-03', '16:00:00', 'Chocolate Bun - Quantity: 3 - LKR 480.00\r\nCream Bun - Quantity: 1 - LKR 100.00\r\nCurry Bun - Quantity: 1 - LKR 120.00\r\nJam Bun - Quantity: 3 - LKR 270.00\r\nBlueberry Cupcake - Quantity: 1 - LKR 200.00\r\nChocolate Cake - Quantity: 1 - LKR 1500.00\r\nChocolate Swiss roll - Quantity: 1 - LKR 400.00\r\nRed Velvet Cupcake - Quantity: 1 - LKR 170.00\r\nDanish Pastry - Quantity: 1 - LKR 230.00\r\nPatties - Quantity: 1 - LKR 100.00\r\nPuff - Quantity: 1 - LKR 130.00\r\nSamosa - Quantity: 5 - LKR 500.00\r\n', 20, 4200.00, 'pending', '2025-11-30', '13:12:09'),
(69, 'BB20251130074654769', 'Vasantharasa Thushani', 'jakee@gmail.com', '0772673852', '2025-12-01', '18:00:00', 'Cream Bun - Quantity: 2 - LKR 200.00\r\n', 2, 200.00, 'pending', '2025-11-30', '13:16:54'),
(70, 'BB20251130075655921', 'Vasantharasa Thushani', 'sharu@gmail.com', '0774186861', '2025-12-03', '16:30:00', 'Bread - Quantity: 1 - LKR 150.00\r\nChocolate Bun - Quantity: 1 - LKR 160.00\r\nBlueberry Cupcake - Quantity: 1 - LKR 200.00\r\nChocolate Cake - Quantity: 1 - LKR 1500.00\r\nDanish Pastry - Quantity: 1 - LKR 230.00\r\nPatties - Quantity: 1 - LKR 100.00\r\n', 6, 2340.00, 'ready', '2025-11-30', '13:26:55'),
(71, 'BB20251201054858142', 'Vasantharasa Nithushan', 'sharu@gmail.com', '0707576607', '2025-12-03', '11:20:00', 'Blueberry Cupcake - Quantity: 8 - LKR 1600.00\r\n', 8, 1600.00, 'pending', '2025-12-01', '11:18:58'),
(72, 'BB20251201104547599', 'sayan', 'sharu@gmail.com', '0772673852', '2025-12-11', '20:15:00', 'Bread - Quantity: 2 - LKR 300.00\r\nChocolate Bun - Quantity: 2 - LKR 320.00\r\n', 4, 620.00, 'pending', '2025-12-01', '16:15:47'),
(73, 'BB20251201CA6HIL', 'laksu', 'nithu@gmail.com', '0774186861', '2025-12-03', '19:30:00', 'Customer: laksu\nPhone: 0774186861\nPickup: 2025-12-03 at 19:30\n\nORDER ITEMS:\nChocolate Bun x2 = LKR 320.00\nCream Bun x1 = LKR 100.00\n\nTOTAL QUANTITY: 3 items\nTOTAL AMOUNT: LKR 420.00', 1, 0.00, 'pending', '2025-12-01', '10:51:58'),
(74, 'BB20251201114223864', 'Vasantharasa Nithushan', 'nithu@gmail.com', '0779235649', '2025-12-11', '15:00:00', 'Tea Bun - Quantity: 1 - LKR 80.00\r\nSlice Bread - Quantity: 5 - LKR 1000.00\r\n', 6, 1080.00, 'pending', '2025-12-01', '17:12:23'),
(75, 'BB20251201115806155', 'sayan', 'sharu@gmail.com', '0773019400', '2025-12-02', '19:30:00', 'Chocolate Bun - Quantity: 1 - LKR 160.00\r\nCurry Bun - Quantity: 1 - LKR 120.00\r\n', 2, 280.00, 'pending', '2025-12-01', '17:28:06'),
(76, 'BB20251201121543901', 'laksu', 'jakee@gmail.com', '0760576607', '2025-12-18', '17:47:00', 'Blueberry Cupcake - Quantity: 1 - LKR 200.00\r\nChocolate Cake - Quantity: 1 - LKR 1500.00\r\nChocolate Swiss roll - Quantity: 1 - LKR 400.00\r\n', 3, 2100.00, 'confirmed', '2025-12-01', '17:45:43'),
(77, 'BB20251201134534261', 'vithu', 'jakee@gmail.com', '0772673852', '2025-12-03', '09:15:00', 'Bread - Quantity: 3 - LKR 450.00\r\nCurry Bun - Quantity: 8 - LKR 960.00\r\n', 11, 1410.00, 'pending', '2025-12-01', '19:15:34'),
(78, 'BB20251202180841823', 'Nithushan', 'jakee@gmail.com', '0773019400', '2025-12-04', '13:00:00', 'Bread - Quantity: 1 - LKR 150.00\r\nChocolate Bun - Quantity: 4 - LKR 640.00\r\nCream Bun - Quantity: 3 - LKR 300.00\r\nVanilla Cupcake - Quantity: 1 - LKR 150.00\r\n', 9, 1240.00, 'pending', '2025-12-02', '23:38:41'),
(79, 'BB20251202191930470', 'Nithushan', 'nithu@gmail.com', '0772673852', '2025-12-05', '14:00:00', 'Chocolate Bun - Quantity: 1 - LKR 160.00\r\nTea Bun - Quantity: 1 - LKR 80.00\r\nRoast Bread - Quantity: 4 - LKR 520.00\r\n', 6, 760.00, 'pending', '2025-12-03', '00:49:30'),
(80, 'BB20251203073512523', 'sayan', 'nithu@gmail.com', '0707576607', '2026-01-01', '18:04:00', 'Bread - Quantity: 6 - LKR 900.00\r\nChocolate Bun - Quantity: 2 - LKR 320.00\r\n', 8, 1220.00, 'pending', '2025-12-03', '13:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_available` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_path`, `category`, `created_at`, `updated_at`, `is_available`) VALUES
(11, 'Puff', 'A light, flaky, and buttery pastry made from many thin layers of dough.', 130.00, 'assets/products/69098ed2d1115.jpg', 'Pastries', '2025-11-04 05:27:46', '2025-11-29 11:40:02', 1),
(12, 'Blueberry Cupcake', 'A moist, fluffy cupcake bursting with sweet blueberry flavor and topped with creamy frosting.', 200.00, 'assets/products/692bc530c1767.jpg', 'Cakes', '2025-11-04 05:28:53', '2025-11-30 14:15:17', 1),
(13, 'Red Velvet Cupcake', 'A classic crimson cupcake with a subtle cocoa flavor and a signature tangy cream cheese frosting.', 170.00, 'assets/products/692bc4dbe56ec.jpg', 'Cakes', '2025-11-04 05:30:19', '2025-11-30 04:15:23', 1),
(14, 'Vanilla Cupcake', 'A soft, buttery classic with the sweet, comforting aroma of pure vanilla.', 150.00, 'assets/products/692bc5b739e33.jpg', 'Cakes', '2025-11-04 05:31:52', '2025-11-30 04:19:03', 1),
(15, 'Strawberry Cupcake', 'A sweet, fruity cupcake infused with fresh strawberry flavor and crowned with pink strawberry frostingg.', 250.00, 'assets/products/692bc5f0cbdf0.jpg', 'Cakes', '2025-11-04 05:33:18', '2025-11-30 04:20:00', 1),
(16, 'Danish Pastry', 'A buttery, flaky pastry, often layered with fruit, cheese, or sweet custard.', 230.00, 'assets/products/6909908432973.jpg', 'Pastries', '2025-11-04 05:35:00', '2025-11-15 05:00:32', 1),
(19, 'Roast Bread', 'A golden-brown, crusty loaf with a soft, airy interior and warm, toasty aroma.', 130.00, 'assets/products/690994d3b8885.jpg', 'Breads', '2025-11-04 05:53:23', '2025-11-15 05:00:35', 1),
(20, 'Bread', 'A soft, pre-sliced loaf perfect for quick sandwiches and easy toasting.', 150.00, 'assets/products/69105814c8c6a.jpg', 'Breads', '2025-11-04 05:54:18', '2025-12-01 09:36:01', 1),
(21, 'Tea Bun', 'A soft, sweet, individually-sized bun perfect for pairing with tea or coffee.', 80.00, 'assets/products/691058280b9ab.jpg', 'Breads', '2025-11-04 05:55:30', '2025-11-29 17:10:06', 1),
(22, 'Curry Bun', 'A fluffy bun filled with savory, spiced curry—a perfect handheld savory snack.', 120.00, 'assets/products/6909957620d44.jpg', 'Breads', '2025-11-04 05:56:06', '2025-11-29 17:10:03', 1),
(29, 'Chocolate Swiss roll', 'Indulge in this rich chocolate sponge cake, perfectly rolled with a luxurious white and dark cream filling.', 400.00, 'assets/products/692a98d3f1fb9.jpg', 'Cakes', '2025-11-20 14:06:48', '2025-11-29 06:55:15', 1),
(31, 'Cream Bun', 'A soft, fluffy bun filled with or topped with sweet, creamy delight.', 100.00, 'assets/products/692bc1e8b0716.jpg', 'Breads', '2025-11-30 04:02:48', '2025-11-30 04:02:48', 1),
(32, 'Chocolate Bun', 'A soft, chocolate-infused bun with a rich, decadent cocoa filling.', 160.00, 'assets/products/692bc29b42bd7.jpg', 'Breads', '2025-11-30 04:05:47', '2025-11-30 04:05:47', 1),
(33, 'Jam Bun', 'A soft, sweet bun filled with fruity jam bursting in every bite.', 90.00, 'assets/products/692bc3170bc29.jpg', 'Breads', '2025-11-30 04:07:51', '2025-11-30 04:07:51', 1),
(34, 'Slice Bread', 'Fresh, soft sliced bread perfect for toasting or sandwiches.', 200.00, 'assets/products/692bc3a5061f2.jpg', 'Breads', '2025-11-30 04:10:13', '2025-11-30 04:10:13', 1),
(35, 'Slice Cake', 'Moist, tender cake slices perfect for individual indulgence.', 150.00, 'assets/products/692bc6854c833.jpg', 'Cakes', '2025-11-30 04:22:29', '2025-11-30 04:22:29', 1),
(36, 'Chocolate Cake', 'Rich, moist chocolate cake layered with creamy chocolate frosting.', 1500.00, 'assets/products/692bc71871988.jpg', 'Cakes', '2025-11-30 04:24:56', '2025-11-30 04:24:56', 1),
(37, 'Roll', 'A fiery, spice-packed roll with a bold and zesty kick.', 100.00, 'assets/products/692bc7bad189d.jpg', 'Pastries', '2025-11-30 04:27:38', '2025-11-30 04:27:38', 1),
(38, 'Samosa', 'Crispy, golden pastry triangles filled with spiced potatoes and peas.', 100.00, 'assets/products/692bc809d7ffe.jpg', 'Pastries', '2025-11-30 04:28:57', '2025-11-30 04:28:57', 1),
(39, 'Patties', 'Crispy, deep-fried savory balls filled with spiced ingredients.', 100.00, 'assets/products/692bc876c3da2.jpg', 'Pastries', '2025-11-30 04:30:46', '2025-11-30 04:30:46', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
