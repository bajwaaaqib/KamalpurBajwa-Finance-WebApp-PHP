-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2025 at 10:50 AM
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
-- Database: `kamalpir_finance`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `account_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `account_name`) VALUES
(1, 'kashif bajwa'),
(2, 'Ali Butt'),
(3, 'Ali Bajwa'),
(4, 'Javed Bajwa');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'aaqib@gmail.com', '$2y$10$bYHIZUmhYPDcS8k1.fY4mujrgHiQiOuEQeVyEzCscJieC0BbTyAI2');

-- --------------------------------------------------------

--
-- Table structure for table `major_monthly_funds`
--

CREATE TABLE `major_monthly_funds` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `credit_account` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `major_monthly_funds`
--

INSERT INTO `major_monthly_funds` (`id`, `date`, `name`, `father_name`, `amount`, `credit_account`) VALUES
(2, '2022-10-02', 'Umar', 'Bajwa', 500.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_debit`
--

CREATE TABLE `monthly_debit` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `details` text NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `debit_account` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monthly_debit`
--

INSERT INTO `monthly_debit` (`id`, `date`, `details`, `amount`, `debit_account`) VALUES
(2, '2025-02-02', 'road', 1500.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_funds`
--

CREATE TABLE `monthly_funds` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `credit_account` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monthly_funds`
--

INSERT INTO `monthly_funds` (`id`, `date`, `name`, `father_name`, `amount`, `credit_account`) VALUES
(5, '2025-02-13', 'Aaqib', 'samiullah', 10000.00, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `major_monthly_funds`
--
ALTER TABLE `major_monthly_funds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credit_account` (`credit_account`);

--
-- Indexes for table `monthly_debit`
--
ALTER TABLE `monthly_debit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `debit_account` (`debit_account`);

--
-- Indexes for table `monthly_funds`
--
ALTER TABLE `monthly_funds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credit_account` (`credit_account`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `major_monthly_funds`
--
ALTER TABLE `major_monthly_funds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `monthly_debit`
--
ALTER TABLE `monthly_debit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `monthly_funds`
--
ALTER TABLE `monthly_funds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `major_monthly_funds`
--
ALTER TABLE `major_monthly_funds`
  ADD CONSTRAINT `major_monthly_funds_ibfk_1` FOREIGN KEY (`credit_account`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `monthly_debit`
--
ALTER TABLE `monthly_debit`
  ADD CONSTRAINT `monthly_debit_ibfk_1` FOREIGN KEY (`debit_account`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `monthly_funds`
--
ALTER TABLE `monthly_funds`
  ADD CONSTRAINT `monthly_funds_ibfk_1` FOREIGN KEY (`credit_account`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
