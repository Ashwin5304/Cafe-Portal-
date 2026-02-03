-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Feb 02, 2026 at 04:11 PM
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
-- Database: `coffee_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `token_number` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `token_number`, `user_id`, `total_price`, `status`, `created_at`) VALUES
(6, 6, 4, 160, 'accepted', '2026-01-31 13:32:24'),
(7, 7, 4, 200, 'accepted', '2026-01-31 13:38:54'),
(8, 8, 4, 450, 'accepted', '2026-01-31 13:45:54'),
(9, NULL, 7, 235, '', '2026-01-31 14:02:53'),
(10, NULL, 8, 670, '', '2026-01-31 14:12:48'),
(11, NULL, 8, 150, '', '2026-01-31 14:16:39'),
(12, 12, 9, 280, 'accepted', '2026-01-31 17:03:41'),
(13, 13, 8, 940, 'accepted', '2026-02-02 07:49:46'),
(14, 14, 10, 20, 'accepted', '2026-02-02 10:28:54');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `item_name`, `price`) VALUES
(7, 6, 'Veg Burger', 160),
(8, 7, 'Latte', 200),
(9, 8, 'Latte (Medium Sugar, Large)', 260),
(10, 8, 'Grilled Cheese', 150),
(11, 8, 'Filter Coffee', 20),
(12, 8, 'Filter Coffee', 20),
(13, 9, 'Grilled Cheese', 150),
(14, 9, 'Sauce Packet', 5),
(15, 9, 'Water Bottle', 20),
(16, 9, 'Gulab Jamun', 60),
(17, 10, 'Latte', 200),
(18, 10, 'Espresso', 150),
(19, 10, 'Americano', 170),
(20, 10, 'Grilled Cheese', 150),
(21, 11, 'Grilled Cheese', 150),
(22, 12, 'Cappuccino (Medium Sugar, Large)', 240),
(23, 12, 'Filter Coffee', 20),
(24, 12, 'Vada Pav', 20),
(25, 13, 'Water Bottle (500ml)', 30),
(26, 13, 'Espresso', 150),
(27, 13, 'Veg Burger', 160),
(28, 13, 'Cappuccino (Normal Sugar, Regular)', 180),
(29, 13, 'Latte (Normal Sugar, Large)', 260),
(30, 13, 'Red Velvet Cake', 160),
(31, 14, 'Water Bottle (250ml)', 20);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, NULL, 'admin@gmail.com', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, NULL, 'client@gmail.com', '3677b23baa08f74c28aba07f0cb6554e', 'client'),
(4, 'Ashwin ', 'client2@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'client'),
(7, 'Starc', 'client5@gmail.com', 'b53b3a3d6ab90ce0268229151c9bde11', 'client'),
(8, 'Kiran ', 'client3@gmail.com', '202cb962ac59075b964b07152d234b70', 'client'),
(9, 'Srikanth', 'client6@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'client'),
(10, 'Habeeb', 'client7@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759', 'client');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
