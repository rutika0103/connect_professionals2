-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2025 at 01:28 PM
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
-- Database: `connect_professionals`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `full_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@connectpros.com', '$2y$10$FPjjc471M8.rb99uZHa4M.s2z8LGHxT0Yl.yvoLTdbfVbSxbetnCe', 'System Administrator', '2025-06-27 04:09:18', '2025-06-27 04:09:18');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `status` enum('pending','confirmed','in_progress','completed','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `service_id`, `booking_date`, `booking_time`, `status`, `total_amount`, `special_instructions`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-01-15', '10:00:00', 'confirmed', 1500.00, NULL, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(2, 1, 5, '2025-01-20', '14:00:00', 'pending', 300.00, NULL, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(3, 3, 1, '2025-06-28', '22:10:00', 'confirmed', NULL, NULL, '2025-06-27 04:39:57', '2025-06-27 04:44:11'),
(4, 3, 4, '2025-06-28', '10:18:00', 'pending', NULL, NULL, '2025-06-27 04:46:39', '2025-06-27 07:24:16');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `image`, `category`, `duration`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Deep House Cleaning', 'Complete deep cleaning of your entire house including all rooms, kitchen, and bathrooms', 1500.00, 'deep-cleaning.jpg', 'Home Cleaning', '4-6 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(2, 'Regular House Cleaning', 'Regular maintenance cleaning for your home', 800.00, 'regular-cleaning.jpg', 'Home Cleaning', '2-3 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(3, 'Kitchen Deep Clean', 'Thorough cleaning of kitchen including appliances, cabinets, and surfaces', 600.00, 'kitchen-cleaning.jpg', 'Home Cleaning', '2-3 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(4, 'Electrical Wiring', 'Complete electrical wiring for new installations or repairs', 2000.00, 'electrical-wiring.jpg', 'Electrical', '4-8 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(5, 'Fan Installation', 'Installation of ceiling fans with proper wiring', 300.00, 'fan-installation.jpg', 'Electrical', '1-2 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(6, 'Switch & Socket Repair', 'Repair or replacement of electrical switches and sockets', 200.00, 'switch-repair.jpg', 'Electrical', '1 hour', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(7, 'Hair Cut & Styling', 'Professional hair cutting and styling at your home', 500.00, 'hair-styling.jpg', 'Beauty & Wellness', '1-2 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(8, 'Facial Treatment', 'Relaxing facial treatment with premium products', 800.00, 'facial-treatment.jpg', 'Beauty & Wellness', '1.5 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(9, 'Manicure & Pedicure', 'Complete nail care service at your convenience', 600.00, 'manicure-pedicure.jpg', 'Beauty & Wellness', '1.5 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(10, 'Pipe Repair', 'Repair of leaking or damaged pipes', 400.00, 'pipe-repair.jpg', 'Plumbing', '1-3 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(11, 'Toilet Installation', 'Complete toilet installation and setup', 800.00, 'toilet-installation.jpg', 'Plumbing', '2-4 hours', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(12, 'Tap Repair', 'Repair or replacement of kitchen and bathroom taps', 250.00, 'tap-repair.jpg', 'Plumbing', '1 hour', 1, '2025-06-27 03:31:38', '2025-06-27 03:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `description`, `icon`, `created_at`) VALUES
(1, 'Home Cleaning', 'Professional cleaning services for your home', 'cleaning', '2025-06-27 03:31:38'),
(2, 'Electrical', 'Electrical repairs and installations', 'electrical', '2025-06-27 03:31:38'),
(3, 'Beauty & Wellness', 'Beauty and wellness services at home', 'beauty', '2025-06-27 03:31:38'),
(4, 'Plumbing', 'Plumbing repairs and maintenance', 'plumbing', '2025-06-27 03:31:38'),
(5, 'Appliance Repair', 'Home appliance repair services', 'repair', '2025-06-27 03:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+91 9876543210', '123 Main Street, Mumbai, India', '2025-06-27 03:31:38', '2025-06-27 03:31:38'),
(2, 'advith', 'advith@gmail.com', '$2y$10$wrpTsE57dgNZMuZGFi.ik.lHvbpjiq9QWhQ2cJ0OaAq07b.itkaMW', '07620684635', NULL, '2025-06-27 03:37:33', '2025-06-27 03:37:33'),
(3, 'aniket', 'aniket@gmail.com', '$2y$10$C3AhSx.m6ehPPrzCnvSFROAYJjF0DMlIsK7oa.WqXOjUhZBB0/Z/K', '07895462221', NULL, '2025-06-27 03:38:22', '2025-06-27 03:38:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
