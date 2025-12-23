-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2024 at 04:22 PM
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
-- Database: `smartpark_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_clients`
--

CREATE TABLE `tbl_clients` (
  `clients_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `client_name` varchar(50) NOT NULL,
  `plate_number` varchar(100) NOT NULL,
  `entry_zone` varchar(24) NOT NULL,
  `status` varchar(24) NOT NULL,
  `created_date` date NOT NULL DEFAULT current_timestamp(),
  `rfid_number` varchar(55) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_clients`
--

INSERT INTO `tbl_clients` (`clients_id`, `employee_id`, `client_name`, `plate_number`, `entry_zone`, `status`, `created_date`, `rfid_number`, `email`) VALUES
(53, 29, 'TROILUS SEDOGUIO', 'AKJH32', 'A', 'In', '2024-05-31', 'c49dcdcf', 'troilussedoguio@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_history`
--

CREATE TABLE `tbl_history` (
  `history_id` int(11) NOT NULL,
  `tnx_id` int(11) NOT NULL,
  `clients_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_history`
--

INSERT INTO `tbl_history` (`history_id`, `tnx_id`, `clients_id`) VALUES
(23, 27, 46),
(24, 33, 47),
(25, 0, 48),
(26, 34, 49),
(27, 37, 51),
(28, 38, 52),
(29, 47, 53),
(30, 46, 54);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_log`
--

CREATE TABLE `tbl_log` (
  `log_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `in` datetime NOT NULL DEFAULT current_timestamp(),
  `out` datetime DEFAULT NULL,
  `log_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_log`
--

INSERT INTO `tbl_log` (`log_id`, `employee_id`, `name`, `in`, `out`, `log_date`) VALUES
(20, 29, 'teller 1', '2024-04-01 13:56:24', '2024-05-06 05:04:35', '2024-04-01'),
(21, 29, 'teller 1', '2024-04-01 14:17:20', '2024-05-06 05:04:35', '2024-04-01'),
(22, 29, 'teller 1', '2024-04-01 14:24:32', '2024-05-06 05:04:35', '2024-04-01'),
(23, 29, 'teller 1', '2024-04-04 16:18:26', '2024-05-06 05:04:35', '2024-04-04'),
(24, 29, 'teller 1', '2024-04-07 23:17:31', '2024-05-06 05:04:35', '2024-04-07'),
(25, 29, 'teller 1', '2024-04-09 13:47:21', '2024-05-06 05:04:35', '2024-04-09'),
(26, 29, 'teller 1', '2024-05-06 08:29:48', '2024-05-06 05:04:35', '2024-05-06'),
(27, 29, 'teller 1', '2024-05-06 10:59:50', '2024-05-06 05:04:35', '2024-05-06'),
(28, 29, 'teller 1', '2024-05-06 11:13:38', NULL, '2024-05-06'),
(29, 29, 'teller 1', '2024-05-14 13:56:23', NULL, '2024-05-14'),
(30, 29, 'teller 1', '2024-05-16 11:56:16', NULL, '2024-05-16'),
(31, 29, 'teller 1', '2024-05-17 02:17:36', NULL, '2024-05-17'),
(32, 29, 'teller 1', '2024-05-17 13:20:55', NULL, '2024-05-17'),
(33, 29, 'teller 1', '2024-05-17 16:12:51', NULL, '2024-05-17'),
(34, 29, 'teller 1', '2024-05-19 17:15:14', NULL, '2024-05-19'),
(35, 29, 'teller 1', '2024-05-20 12:39:59', NULL, '2024-05-20'),
(36, 29, 'teller 1', '2024-05-20 15:29:23', NULL, '2024-05-20'),
(37, 29, 'teller 1', '2024-05-28 15:23:18', NULL, '2024-05-28'),
(38, 29, 'teller 1', '2024-05-29 11:03:06', NULL, '2024-05-29'),
(39, 29, 'teller 1', '2024-05-29 22:05:53', NULL, '2024-05-29'),
(40, 29, 'teller 1', '2024-05-30 00:23:16', NULL, '2024-05-30'),
(41, 29, 'teller 1', '2024-05-31 20:43:59', NULL, '2024-05-31'),
(42, 29, 'teller 1', '2024-06-01 22:15:26', NULL, '2024-06-01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rfid`
--

CREATE TABLE `tbl_rfid` (
  `rfid_id` int(11) NOT NULL,
  `rfid_number` varchar(55) NOT NULL,
  `status` varchar(55) DEFAULT NULL,
  `created_at` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rfid`
--

INSERT INTO `tbl_rfid` (`rfid_id`, `rfid_number`, `status`, `created_at`) VALUES
(380, 'c49dcdcf', 'expired', '2024-05-31'),
(381, '3047d0cf', NULL, '2024-05-31');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_space`
--

CREATE TABLE `tbl_space` (
  `space_id` int(11) NOT NULL,
  `slots` varchar(55) NOT NULL,
  `location` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_space`
--

INSERT INTO `tbl_space` (`space_id`, `slots`, `location`) VALUES
(13, 'empty', 'A1'),
(15, 'empty', 'A2'),
(57, 'empty', 'A3');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaction`
--

CREATE TABLE `tbl_transaction` (
  `tnx_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `rfid_number` varchar(50) NOT NULL,
  `vehicle_type` varchar(24) NOT NULL,
  `time_in` time NOT NULL DEFAULT current_timestamp(),
  `time_out` time DEFAULT NULL,
  `amount` double NOT NULL,
  `parking_date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(25) NOT NULL DEFAULT 'out',
  `balance` double NOT NULL,
  `updates` text NOT NULL DEFAULT 'invalid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transaction`
--

INSERT INTO `tbl_transaction` (`tnx_id`, `employee_id`, `rfid_number`, `vehicle_type`, `time_in`, `time_out`, `amount`, `parking_date`, `status`, `balance`, `updates`) VALUES
(47, 29, 'c49dcdcf', 'Car', '22:19:45', NULL, 2000, '2024-06-01', 'parked', 2000, 'invalid');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `employee_id` int(11) NOT NULL,
  `role` varchar(25) NOT NULL DEFAULT 'teller' COMMENT '1=admin | 2=teller',
  `username` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(55) NOT NULL,
  `status` varchar(25) NOT NULL DEFAULT 'Offline',
  `created_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`employee_id`, `role`, `username`, `email`, `password`, `fullname`, `status`, `created_date`) VALUES
(28, 'admin', 'admin', 'admin@gmail.com', '$2y$10$ihldc7764F.DikrECrp8mOzKBn1SYjhyZiZvFHqjv4H9xtVgmEsrW', '', '', '2024-04-01'),
(29, 'teller', 'teller1', 'troilussedoguio@gmail.com', '$2y$10$p6K6oyIq9UE9kaaxuxiHk.0FoLXWTUTp7uGSKpPNwuIYLOFTcEWDu', 'teller 1', 'Active', '2024-04-01'),
(30, 'teller', 'teller1', 'troilussedoguio@gmail.com', '$2y$10$p6K6oyIq9UE9kaaxuxiHk.0FoLXWTUTp7uGSKpPNwuIYLOFTcEWDu', 'teller 1', 'Active', '2024-04-01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_violation`
--

CREATE TABLE `tbl_violation` (
  `penalty_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `violation` varchar(255) NOT NULL,
  `fee` float NOT NULL,
  `employee_id` int(11) NOT NULL,
  `violation_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_violation`
--

INSERT INTO `tbl_violation` (`penalty_id`, `client_id`, `violation`, `fee`, `employee_id`, `violation_date`) VALUES
(18, 46, 'You are in violation for losing your RFID card.', 500, 29, '2024-04-01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  ADD PRIMARY KEY (`clients_id`);

--
-- Indexes for table `tbl_history`
--
ALTER TABLE `tbl_history`
  ADD PRIMARY KEY (`history_id`);

--
-- Indexes for table `tbl_log`
--
ALTER TABLE `tbl_log`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `tbl_rfid`
--
ALTER TABLE `tbl_rfid`
  ADD PRIMARY KEY (`rfid_id`);

--
-- Indexes for table `tbl_space`
--
ALTER TABLE `tbl_space`
  ADD PRIMARY KEY (`space_id`);

--
-- Indexes for table `tbl_transaction`
--
ALTER TABLE `tbl_transaction`
  ADD PRIMARY KEY (`tnx_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `tbl_violation`
--
ALTER TABLE `tbl_violation`
  ADD PRIMARY KEY (`penalty_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  MODIFY `clients_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `tbl_history`
--
ALTER TABLE `tbl_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_log`
--
ALTER TABLE `tbl_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_rfid`
--
ALTER TABLE `tbl_rfid`
  MODIFY `rfid_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=382;

--
-- AUTO_INCREMENT for table `tbl_space`
--
ALTER TABLE `tbl_space`
  MODIFY `space_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `tbl_transaction`
--
ALTER TABLE `tbl_transaction`
  MODIFY `tnx_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_violation`
--
ALTER TABLE `tbl_violation`
  MODIFY `penalty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
