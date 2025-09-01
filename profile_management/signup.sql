-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2025 at 03:26 PM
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
-- Database: `login`
--

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `roll_number` varchar(50) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `mail_id` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','faculty','hod') NOT NULL DEFAULT 'student',
  `gender` enum('male','female','other') DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `full_name`, `roll_number`, `phone_number`, `mail_id`, `password`, `role`, `gender`, `photo`) VALUES
(16, 'S D Sathya', '22G01A4346', '6305456559', 'sdsathya2004@gmail.com', '$2y$10$aGMYHEh9opoQR/wwi41B3Oo5Y/Dg7XyhyVqkbo/6fp8HzPFGwYFau', 'student', 'male', 'uploads/img_68601e2f4b1d87.72638917.jpeg'),
(34, 'V Janardhan Babu', 'NA', '9014933497', 'sdsathya20042@gmail.com', '$2y$10$tH5a8nh829dHngueWm2h2O4iY9J20xkGM3MXIuuYPO63ICLPymKB6', 'hod', 'male', 'uploads/img_686cd58fcf2f02.67846699.jpeg'),
(35, 'P P Chandru', '23G01A4346', '7997023150', 'chandru171018@gmail.com', '$2y$10$NLQN5AlZOc9SfoInN2Zno.5OE6kTlYJJFzm4JfjbXKifMXOXnpyae', 'student', 'male', 'uploads/img_6870ae51c96bb5.47654094.jpeg'),
(36, 'S D Santhosh', '24G01A4345', '7981612577', 'sdsathya200434@gmail.com', '$2y$10$rBqQ9KxDW8t5YGnE/K7OJuSRwOPiW1XCXe9KZp8RZmOF3PBVqwSBy', 'student', 'male', 'uploads/img_68739cb21b55b3.09069864.jpeg'),
(37, 'R Tharun', '23G05A4342', '6305456558', 'sdsathya2005@gmail.com', '$2y$10$o6orXNnOgV04sNKQjmitRuyq6tD7pw7M1i8H.CvjRpFeAtXyp5RPO', 'student', 'male', 'uploads/img_68739d18430147.96319858.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail_id` (`mail_id`),
  ADD UNIQUE KEY `full_name` (`full_name`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
