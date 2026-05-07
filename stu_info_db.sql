-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 01:51 PM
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
-- Database: `stu_info_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) UNSIGNED NOT NULL,
  `student_number` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_initial` varchar(10) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `guardian_name` varchar(150) NOT NULL,
  `guardian_contact` varchar(20) NOT NULL,
  `gender` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `birthdate` date NOT NULL,
  `department` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `course` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `year_level` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `section` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `student_status` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `cor` varchar(255) NOT NULL,
  `cor_status` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_number`, `last_name`, `first_name`, `middle_initial`, `contact_number`, `address`, `guardian_name`, `guardian_contact`, `gender`, `birthdate`, `department`, `course`, `year_level`, `section`, `student_status`, `email`, `cor`, `cor_status`, `created_at`, `user_id`) VALUES
(143, '3240895', 'Woodrow', 'Quirol', 'J', '09273524128', 'cabadiang, liloan, cebu', 'nesan quirol', '09273524128', 'Male', '2006-10-16', 'COT', 'BSIT', '3rd Year', 'BSIT-3A-DAY', 'Regular', 'woodrowquirol@gmail.com', '1777610864_Screenshot 2026-04-29 204753.png', 'Approved', '2026-04-30 22:24:21', 14),
(144, '5343432', 'Lucero', 'Hannah', 'L', '0987676566', 'Carmen,Cebu', 'Victoria Lucero', '1234567890', 'Male', '2006-04-21', 'COT', 'BSIT', '2nd Year', 'BSIT-2A-DAY', 'Irregular', 'hannahlucero873@gmail.com', '1777638129_1774143971_PrintCOR.pdf', 'Approved', '2026-05-01 05:24:37', 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `role` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(9, 'Super Admin', 'admin@example.com', '$2y$10$LAdWWFX0tLfLqvWR.MFbC.Se/8Fh0var27E54ESFig4wCaufm2PUu', 'admin', '2026-03-18 13:29:00'),
(14, '', 'woodrowquirol@gmail.com', '$2y$10$lhmg72qo2K.ti2D4rh556OL93k/ZSpFUjdt2DlkTNvrNjEDx6fbbO', 'student', '2026-05-01 04:24:21'),
(15, '', 'hannahlucero873@gmail.com', '$2y$10$4IFqZjFVjMvBcZb252BEzO/EPmPBbOTIyz3EzMMAHboRHeBtlPpEK', 'student', '2026-05-01 11:24:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
