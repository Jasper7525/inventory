-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3309
-- Generation Time: Sep 05, 2025 at 02:37 PM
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
-- Database: `kab_inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `deployments`
--

CREATE TABLE `deployments` (
  `deployment_id` int(11) NOT NULL,
  `device_id` int(11) NOT NULL,
  `deployed_to_user_name` varchar(100) NOT NULL,
  `deployer_name` varchar(100) NOT NULL,
  `deployment_date` date DEFAULT current_timestamp(),
  `section` varchar(100) DEFAULT NULL,
  `problem` varchar(255) NOT NULL DEFAULT 'No problem',
  `remarks` text DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  `other` varchar(255) NOT NULL,
  `deployment_form_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deployments`
--

INSERT INTO `deployments` (`deployment_id`, `device_id`, `deployed_to_user_name`, `deployer_name`, `deployment_date`, `section`, `problem`, `remarks`, `location`, `other`, `deployment_form_id`) VALUES
(1, 6, 'james', 'frank', '2025-07-19', 'operations', '', 'The vhgj', '', '', ''),
(2, 1, 'james', 'frank', '2025-07-19', 'operations', '', 'The vhgj', '', '', ''),
(3, 7, 'james', 'frank', '2025-07-19', 'operations', '', 'The vhgj', '', '', ''),
(4, 5, 'ggh', 'hjkgv', '2025-07-14', 'gh', '', 'hndgbcvkbj', '', '', ''),
(5, 3, 'digfkhgj', 'yfhgjkl', '2025-07-19', 'fhgk', '', '', '', '', ''),
(6, 2, 'bcnvbm', 'xfkgjh,b', '2025-07-10', 'nbm', '', 'jkkjlgvbn', '', '', ''),
(7, 9, 'djbf', 'fkgj', '2025-07-18', 'hjvdn', '', '', '', '', ''),
(8, 8, 'hgjh', 'vbnm', '2025-07-17', 'bkdm', '', '', '', '', ''),
(9, 4, 'kj', 'hv', '2025-07-24', 'kb', '', '', '', '', ''),
(10, 10, 'hgfghg', 'Hzyf', '2025-07-25', 'operations', '', '', '', '', ''),
(11, 18, 'fahad', 'buule', '2025-07-11', 'jhbk', '', '', '', '', ''),
(13, 11, 'vb', 'hvjh', '2025-07-16', 'ghcjv', '', '', '', '', ''),
(14, 21, 'sghrsg', 'ghnhdrhs', '2025-07-25', 'operations', '', '', '', '', ''),
(15, 20, 'gfhj', 'svhc', '2025-07-01', 'dsg', '', '', '', '', ''),
(16, 17, 'hjvdg', 'hsjv', '2025-07-17', 'qkgr', '', '', '', '', ''),
(17, 22, 'salmaaa', 'tervh', '2025-07-23', 'hkjdf', '', '', '', '', ''),
(18, 16, 'meeee', 'uuuuuu', '2025-07-08', 'operations', '', 'hjvkisfdygk,g', '', '', ''),
(19, 26, 'sarah', 'meuuu', '2025-07-04', 'dkb,cc', '', '', '', '', ''),
(20, 23, 'youuuu', 'ddddd', '2025-08-06', 'jkbsfd', 'No problem', 'who who who', '', '', ''),
(24, 25, 'pretty', 'HZYF', '2025-07-16', 'dbko', 'No problem', '', 'Airside', '', ''),
(25, 27, 'mine', 'yours', '2025-07-01', 'cjhckd', 'my may may may', 'jajajajaja', 'rhjfg', '', ''),
(26, 29, 'iuiu', 'iuiu', '2025-07-27', 'yyyyyy', 'NONE', 'why you', 'mineeeee', '', ''),
(27, 24, 'james', 'peter', '2025-08-05', 'ops', 'it was faulty', 'ur so good', 'ndejje', 'Switch with  16 ports', ''),
(29, 28, 'sowed', 'atwif', '2025-07-01', 'numee', 'No problem', 'djvhbsyus', '', '', ''),
(32, 47, 'ssasas', 'passss', '2025-07-14', 'KIT', 'NONE', 'hfgsdhgfgjhk', 'Air side', '', ''),
(33, 39, 'ssasas', 'passss', '2025-07-14', 'KIT', 'No problem', 'hfgsdhgfgjhk', '', '', ''),
(34, 51, 'dad', 'mum', '2025-08-05', 'dddddd', 'NONE', '', 'gggg', '', ''),
(35, 60, 'dad', 'mum', '2025-08-05', 'dddddd', 'NONE', '', 'gggg', '', ''),
(36, 48, 'shuuuu', 'debbbbbb', '2025-07-15', 'yqyqyqyq', 'NONE', '', 'yqyqyq', 'hdfg', ''),
(37, 38, 'shuuuu', 'debbbbbb', '2025-07-15', 'yqyqyqyq', 'NONE', '', 'yqyqyq', 'hdfg', ''),
(38, 49, 'mreeeee', 'mhfjkhvf', '2025-07-17', 'gte', 'jdhbkgldkd', 'gfyfdhfiud', 'mbarara', 'trhey', ''),
(39, 58, 'mreeeee', 'mhfjkhvf', '2025-07-17', 'gte', 'No problem', 'gfyfdhfiud', '', '', ''),
(40, 54, 'sowe', 'raniii', '2025-07-04', 'operations', 'NONE', '', 'yumbe', 'bsgcdvjbx', ''),
(41, 64, 'sowe', 'raniii', '2025-07-04', 'operations', 'No problem', '', '', '', ''),
(42, 68, 'hakim', 'sowed', '2025-07-21', 'gcjvchk', 'NONE', '', 'ndejje', 'router', ''),
(43, 61, 'hakim', 'sowed', '2025-07-21', 'gcjvchk', 'No problem', '', '', '', ''),
(44, 59, 'atwif', 'swidiq', '2025-07-15', 'zana', 'NONE', '', 'zanta', 'fhbfl', 'deploy_form_687939fa2301b'),
(45, 69, 'atwif', 'swidiq', '2025-07-15', 'zana', 'NONE', '', 'zanta', 'fhbfl', 'deploy_form_687939fa2301b'),
(46, 70, 'gannn', 'foiii', '2025-07-29', 'bjlbg', 'NONE', '', 'gjbbf', 'fhbg', ''),
(47, 75, 'Simon', 'Hzyf', '2025-07-18', 'IT', 'NONE', '', 'HQ', '', ''),
(48, 71, 'Simon', 'Hzyf', '2025-07-18', 'IT', 'No problem', '', '', '', ''),
(49, 50, 'pretty', 'Martha', '2025-07-18', 'IT', 'faulty', 'i wasnt around', 'PTB', 'switch 8ports', ''),
(50, 55, 'fgjdvf', 'mmmmmm', '2025-07-29', 'fgjkhf', 'NONE', '', 'ghjbf', 'fudj', ''),
(51, 52, 'james', 'fgskdjkl', '2025-09-05', 'IT', 'NONE', 'none', 'Air side', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `device_id` int(11) NOT NULL,
  `device_type` varchar(50) NOT NULL,
  `make_model` varchar(100) DEFAULT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'In Stock',
  `purchase_date` date DEFAULT NULL,
  `processor` varchar(100) DEFAULT NULL,
  `ram_gb` int(11) DEFAULT NULL,
  `storage_gb` int(11) DEFAULT NULL,
  `storage_type` varchar(20) DEFAULT NULL,
  `screen_size_inch` int(11) DEFAULT NULL,
  `printer_type` varchar(50) DEFAULT NULL,
  `capacity_va` int(11) DEFAULT NULL,
  `capacity_gb` int(11) DEFAULT NULL,
  `interface_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`device_id`, `device_type`, `make_model`, `serial_number`, `status`, `purchase_date`, `processor`, `ram_gb`, `storage_gb`, `storage_type`, `screen_size_inch`, `printer_type`, `capacity_va`, `capacity_gb`, `interface_type`) VALUES
(1, 'Laptop', 'Dell', '56576875-1', 'Deployed', NULL, '14', 32, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(2, 'Laptop', 'Dell', '56576875-2', 'Deployed', NULL, '14', 32, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(3, 'Laptop', 'Dell', '56576875-3', 'Deployed', NULL, '14', 32, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(4, 'Laptop', 'Dell', '56576875-4', 'Deployed', NULL, '14', 32, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(5, 'Laptop', 'Dell', '56576875-5', 'Deployed', NULL, '14', 32, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(6, 'Mouse', 'Dell', '576847-1', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'Mouse', 'Dell', '576847-2', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Mouse', 'Dell', '576847-3', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'Mouse', 'Dell', '576847-4', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'Mouse', 'Dell', '576847-5', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'Mouse', 'Dell', '576847-6', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'Keyboard', 'hp', '75636557', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'Printer', 'kyocera', '678054', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, 'kyocera', NULL, NULL, NULL),
(18, 'Projector', 'hger', '367906', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Laptop', 'hp', '45689THSG6', 'Deployed', NULL, '14', 16, 100000, 'SSD', NULL, NULL, NULL, NULL, NULL),
(21, 'Printer', 'dell', '5324365jsjjrt', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, 'kyocera', NULL, NULL, NULL),
(22, 'Keyboard', 'Lenovo', '43876643', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'Monitor', 'Lenovo', '32685-1', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(24, 'Monitor', 'Lenovo', '32685-2', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(25, 'Monitor', 'Lenovo', '32685-3', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(26, 'Monitor', 'Lenovo', '32685-4', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(27, 'Monitor', 'Lenovo', '32685-5', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(28, 'Monitor', 'Lenovo', '32685-6', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(29, 'Monitor', 'Lenovo', '32685-7', 'Deployed', NULL, NULL, NULL, NULL, NULL, 32, NULL, NULL, NULL, NULL),
(37, 'Projector', 'lenovo', '3245-1', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 'Projector', 'lenovo', '3245-2', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 'Projector', 'lenovo', '3245-3', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 'Projector', 'lenovo', '3245-4', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 'Projector', 'lenovo', '3245-5', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 'Projector', 'lenovo', '3245-6', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 'Projector', 'lenovo', '3245-7', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 'Projector', 'lenovo', '3245-8', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 'Projector', 'lenovo', '3245-9', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(46, 'Projector', 'lenovo', '3245-10', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 'Scanner', 'dell', '653-1', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 'Scanner', 'dell', '653-2', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 'Scanner', 'dell', '653-3', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 'Scanner', 'dell', '653-4', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(51, 'Scanner', 'dell', '653-5', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 'Scanner', 'dell', '653-6', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 'Scanner', 'dell', '653-7', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 'Scanner', 'dell', '653-8', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(55, 'Scanner', 'dell', '653-9', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(56, 'Scanner', 'dell', '653-10', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(57, 'Scanner', 'dell', '653-11', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(58, 'Keyboard', 'Toshiba', '8797866-1', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(59, 'Keyboard', 'Toshiba', '8797866-2', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(60, 'Keyboard', 'Toshiba', '8797866-3', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(61, 'Keyboard', 'Toshiba', '8797866-4', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(62, 'Keyboard', 'Toshiba', '8797866-5', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(63, 'Keyboard', 'Toshiba', '8797866-6', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(64, 'Keyboard', 'Toshiba', '8797866-7', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(65, 'Keyboard', 'Toshiba', '8797866-8', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(66, 'Keyboard', 'Toshiba', '8797866-9', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(67, 'Keyboard', 'Toshiba', '8797866-10', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(68, 'Laptop', 'Alcatel', '646t783-1', 'Deployed', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(69, 'Laptop', 'Alcatel', '646t783-2', 'Deployed', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(70, 'Laptop', 'Alcatel', '646t783-3', 'Deployed', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(71, 'Laptop', 'Alcatel', '646t783-4', 'Deployed', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(72, 'Laptop', 'Alcatel', '646t783-5', 'In Stock', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(73, 'Laptop', 'Alcatel', '646t783-6', 'In Stock', NULL, '4', 32, 500, 'SSD', NULL, NULL, NULL, NULL, NULL),
(74, 'Monitor', 'DL-Lite', '763547gyd7', 'In Stock', NULL, NULL, NULL, NULL, NULL, 55, NULL, NULL, NULL, NULL),
(75, 'Keyboard', 'Toshiba', 'key', 'Deployed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(76, 'Laptop', 'Dell', '5324365jsjjrt-1', 'In Stock', NULL, '4', 5, 6, 'SSD', NULL, NULL, NULL, NULL, NULL),
(77, 'Laptop', 'Dell', '5324365jsjjrt-2', 'In Stock', NULL, '4', 5, 6, 'SSD', NULL, NULL, NULL, NULL, NULL),
(79, 'UPS', 'hp', '5436778u', 'In Stock', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `section_id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`) VALUES
(3, 'rania', '$2y$10$ZVAi3Bv7x.acLJj/C0ueh.pajGkpac8GQh2jGE58AfzMuFkpNLqyO'),
(4, 'Hzyf', '$2y$10$68m.dzaJOBNENrmUIH90e.hvlxcXYjMLENgyBhd0IbGZN1Th0Imb6'),
(5, 'TOMATO', '$2y$10$BqnvRKZK/OHOK3uPgxbt/ugaSQLFTHRgnRGSVbQ6RBl2mt3B2NVjm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `deployments`
--
ALTER TABLE `deployments`
  ADD PRIMARY KEY (`deployment_id`),
  ADD KEY `deployments_ibfk_1` (`device_id`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`device_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`section_id`),
  ADD UNIQUE KEY `section_name` (`section_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `deployments`
--
ALTER TABLE `deployments`
  MODIFY `deployment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `device_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `deployments`
--
ALTER TABLE `deployments`
  ADD CONSTRAINT `deployments_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`device_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
