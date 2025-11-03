-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 02:55 PM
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
-- Database: `payrollrecords`
--

-- --------------------------------------------------------

--
-- Table structure for table `myrecords`
--

CREATE TABLE `myrecords` (
  `id` int(11) NOT NULL,
  `s_name` varchar(20) NOT NULL,
  `f_name` varchar(20) NOT NULL,
  `m_name` varchar(20) NOT NULL,
  `d_rate` int(11) NOT NULL,
  `h_work` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `myrecords`
--

INSERT INTO `myrecords` (`id`, `s_name`, `f_name`, `m_name`, `d_rate`, `h_work`, `created_at`) VALUES
(1, 'Escoton', 'Jay', 'M.', 800, 31, '2025-11-03 13:49:51'),
(2, 'Osama', 'Bin', 'L.', 1000, 29, '2025-11-03 13:50:15'),
(3, 'Hitler', 'Adolf', '', 1200, 31, '2025-11-03 13:50:45'),
(4, 'Hirohito', 'Showa', '', 600, 20, '2025-11-03 13:51:59'),
(5, 'Rochefort', 'Emilie', 'D.', 2000, 31, '2025-11-03 13:54:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `myrecords`
--
ALTER TABLE `myrecords`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `myrecords`
--
ALTER TABLE `myrecords`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
