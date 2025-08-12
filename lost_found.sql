-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 09:12 AM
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claim_items`
--

INSERT INTO `claim_items` (`id`, `user_id`, `item_id`, `claim_message`, `place_lost`, `student_id_number`, `proof_photo`, `status`, `admin_note`, `created_at`) VALUES
(1, 22, 10, 'This is my item i lost it last week', 'Library', 'BIT/2023/51541', 'image/6858eeb864cd2_Kw19-smart-watch.jpg', 'Rejected', 'please you can appeal', '2025-06-23 06:05:44'),
(2, 22, 13, 'This is my Student Card That\'s is my name', 'Library', 'BIT/2023/51541', 'image/6858ef8899fbb_images (2).jfif', 'Approved', 'Your Item has been approved , you can come to pick it up at the office', '2025-06-23 06:09:12'),
(3, 22, 12, 'bbbbbbbbbbbbbb', 'Library', 'BIT/2023/51543', 'image/685a4a8323cd9_phone cover.webp', 'Approved', 'come to pick it up', '2025-06-24 06:49:39');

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
(13, 'Sudent Card', 'Mku Student Card', '2025-06-14', 'Hostels', 'image/1749966824_images (2).jfif', '+254706149322', 'approved');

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
(22, 'Mugisha', 'mugisammy111@gmail.com', '+254706149344', '$2y$10$KeCAbNERWKUsWYAicrOwaOY8sabqF2yPoOM5RBUHTlYw.Vp8HyCou');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claim_items`
--
ALTER TABLE `claim_items`
  ADD CONSTRAINT `claim_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `claim_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `found_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
