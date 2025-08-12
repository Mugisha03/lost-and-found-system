-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2025 at 08:04 AM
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
-- Database: `lost_found`
--

-- --------------------------------------------------------

--
-- Table structure for table `claim_items`
--

CREATE TABLE `claim_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `claim_message` text NOT NULL,
  `place_lost` varchar(255) DEFAULT NULL,
  `student_id_number` varchar(50) NOT NULL,
  `proof_photo` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `share_info_consent` tinyint(1) DEFAULT 0,
  `witness_name` varchar(100) DEFAULT NULL,
  `witness_contact` varchar(100) DEFAULT NULL,
  `witness_message` text DEFAULT NULL,
  `returned_status` enum('Pending','Returned') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claim_items`
--

INSERT INTO `claim_items` (`id`, `user_id`, `item_id`, `claim_message`, `place_lost`, `student_id_number`, `proof_photo`, `status`, `admin_note`, `created_at`, `share_info_consent`, `witness_name`, `witness_contact`, `witness_message`, `returned_status`) VALUES
(9, 22, 13, 'This is My student Card i lost it in library', 'Library', 'BIT/2023/51541', 'image/685f805d1deda_1749966824_images (2).jfif', 'Approved', 'You can come pick it up at the office', '2025-06-28 05:40:45', 1, '', '', '', 'Returned'),
(10, 21, 13, 'thhhhhhhhh', 'Library', 'BIT/2023/51543', NULL, 'Rejected', '', '2025-06-28 06:15:04', 1, '', '', '', 'Pending'),
(11, 22, 12, 'This is my phone cover which i lost in library its mine', 'Library', 'BIT/2023/51541', NULL, 'Approved', '', '2025-07-16 03:16:46', 1, 'Sammy', '', '', 'Pending'),
(12, 21, 10, 'This is my Watch', 'Library', 'BIT/2023/51542', NULL, 'Pending', NULL, '2025-07-16 03:21:47', 1, '', '', '', 'Pending'),
(13, 21, 12, 'This is my item', 'Library', 'BIT/2023/51541', NULL, 'Pending', NULL, '2025-07-16 03:40:04', 1, 'sammy', '0706149346', 'this is his item', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_found` date NOT NULL,
  `location_found` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `contact_info` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`id`, `item_name`, `description`, `date_found`, `location_found`, `photo`, `contact_info`, `status`) VALUES
(10, 'Watch', 'Black Smart Watch', '2025-06-14', 'CTA 5', 'image/1749882508_1747201306_Kw19-smart-watch.jpg', '+254706149346', 'approved'),
(12, 'Phone cover ', 'White Phone cover', '2025-06-12', 'Library', 'image/1749962418_1747202823_phone cover.webp', '+254706149444', 'approved'),
(13, 'Sudent Card', 'Mku Student Card', '2025-06-14', 'Hostels', 'image/1749966824_images (2).jfif', '+254706149322', 'approved'),
(14, 'Headphones', 'Black Headphones ', '2025-07-15', 'Hostel', 'image/1752635556_images 3.webp', '+254720871722', 'pending'),
(15, 'PowerBank', 'Black with colored red Power bank', '2025-07-14', 'CTA', 'image/1752635621_images (3).jfif', '+254720871723', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `place_lost` varchar(255) DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `user_id`, `item_name`, `description`, `place_lost`, `date_lost`, `photo`, `created_at`) VALUES
(1, 22, 'watch', 'bbbbbbbbbbbb', 'libarry', '2025-06-19', 'image/1751099534_1750661749_Kw19-smart-watch.jpg', '2025-06-28 08:32:14'),
(2, 22, 'watch', 'bbbbbbbbbbbb', 'libarry', '2025-06-19', 'image/1751099750_1750661749_Kw19-smart-watch.jpg', '2025-06-28 08:35:50');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `phone`, `password`) VALUES
(21, 'Mugisha Sammy', 'mugishasammy03@gmail.com', '+254706149346', '$2y$10$642RIF7bdl66uLld6Jb/8u4R0HlxLyu58iSztxvHvd4wfhICKGqXq'),
(22, 'Mugisha', 'mugisammy111@gmail.com', '+254706149344', '$2y$10$KeCAbNERWKUsWYAicrOwaOY8sabqF2yPoOM5RBUHTlYw.Vp8HyCou'),
(24, 'sammy', 'mugishasammy01@gmail.com', '+254706149999', '$2y$10$/hk5PSIws2L5Rpy2gKkF/elMjaOVso5.VL.PHqSBxZa3RLYOSMy/S');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claim_items`
--
ALTER TABLE `claim_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `found_items`
--
ALTER TABLE `found_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `claim_items`
--
ALTER TABLE `claim_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claim_items`
--
ALTER TABLE `claim_items`
  ADD CONSTRAINT `claim_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `claim_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `found_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD CONSTRAINT `lost_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
