-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2026 at 10:16 AM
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
-- Database: `habits_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

CREATE TABLE `habits` (
  `id` int(11) NOT NULL,
  `habit_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `target_value` int(50) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `frequency` varchar(255) NOT NULL,
  `selected_days` varchar(255) NOT NULL,
  `reminder_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`id`, `habit_name`, `category`, `target_value`, `unit`, `frequency`, `selected_days`, `reminder_time`, `created_at`) VALUES
(27, 'Reading', 'Health & Fitness', 2000, 'Steps', 'daily', '', '21:35:00', '2026-08-19 09:31:58'),
(28, 'Reading', 'Career & Study', 16, 'Pages', 'daily', '', '21:41:00', '2026-08-19 09:37:09'),
(29, 'Learning', 'Career & Study', 8, 'Hours', 'weekends', '', '16:58:00', '2026-08-19 15:21:45'),
(31, 'Swimming', 'Mind & Mental Health', 1, 'Hour', 'weekdays', '', '19:51:00', '2026-08-19 15:46:51'),
(32, 'Running', 'Health & Fitness', 1000, 'Steps', 'weekdays', '', '06:13:00', '2026-08-19 16:07:21'),
(33, 'Drinking Water', 'Health & Fitness', 8000, 'ML', 'specific_days', 'mon,tue,wed', '17:45:00', '2026-08-19 16:39:52'),
(34, 'Reading', 'Health & Fitness', 4, 'Pages', 'weekdays', '', '04:45:00', '2026-08-19 16:40:23');

-- --------------------------------------------------------

--
-- Table structure for table `habit_log`
--

CREATE TABLE `habit_log` (
  `id` int(11) NOT NULL,
  `habit_id` int(11) NOT NULL,
  `log_date` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('In Progress','Completed','Failed') NOT NULL DEFAULT 'In Progress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `habit_log`
--

INSERT INTO `habit_log` (`id`, `habit_id`, `log_date`, `status`) VALUES
(17, 27, '2026-08-20', 'Failed'),
(18, 28, '2026-08-20', 'In Progress'),
(19, 31, '2026-08-20', 'In Progress'),
(20, 32, '2026-08-20', 'In Progress'),
(21, 34, '2026-08-20', 'Failed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `habits`
--
ALTER TABLE `habits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `habit_log`
--
ALTER TABLE `habit_log`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `habits`
--
ALTER TABLE `habits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `habit_log`
--
ALTER TABLE `habit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
