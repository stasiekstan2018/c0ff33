-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 11, 2026 at 12:16 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `c0ff33`
--
DROP DATABASE IF EXISTS 'c0ff33';
CREATE DATABASE IF NOT EXISTS `c0ff33` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `c0ff33`;

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `place_id` int(8) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` int(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `street_number` int(3) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `user_id` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`place_id`, `name`, `type`, `city`, `street`, `street_number`, `note`, `user_id`) VALUES
(1, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
(2, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
(3, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
(4, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1);

-- --------------------------------------------------------

--
-- Table structure for table `place_type`
--

CREATE TABLE `place_type` (
  `type_id` int(8) NOT NULL,
  `type_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `place_type`
--

INSERT INTO `place_type` (`type_id`, `type_name`) VALUES
(1, 'Restauracje'),
(2, 'Kawiarnie'),
(3, 'Sklepy'),
(4, 'Fikusne'),
(5, 'Inne');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(10) NOT NULL,
  `review_place_id` int(8) DEFAULT NULL,
  `review_user_id` int(8) DEFAULT NULL,
  `review_value` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `review_place_id`, `review_user_id`, `review_value`) VALUES
(1, 1, 1, 100);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(3) NOT NULL,
  `username` varchar(255) NOT NULL,
  `hashes` varchar(255) NOT NULL,
  `is_allowed` int(1) DEFAULT NULL,
  `is_admin` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `hashes`, `is_allowed`, `is_admin`) VALUES
(1, 'rudy', '$2y$10$6Zk//pOh9FiwUm8p6XndAuY0MtkODpEgeD8MJQuRU2KL8s5bio41m', 1, 1),
(2, "asdfghjkl;'\", '$2y$10$LxHTuhknrHkAgKk1.yEjbeFq0Jhl8zBBCVcH1VXUwRmiezxbTjLpe', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`place_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `place_type`
--
ALTER TABLE `place_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `review_place_id` (`review_place_id`),
  ADD KEY `review_user_id` (`review_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `place_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `place_type`
--
ALTER TABLE `place_type`
  MODIFY `type_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `places`
--
ALTER TABLE `places`
  ADD CONSTRAINT `places_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `places_ibfk_2` FOREIGN KEY (`type`) REFERENCES `place_type` (`type_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`review_place_id`) REFERENCES `places` (`place_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`review_user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
