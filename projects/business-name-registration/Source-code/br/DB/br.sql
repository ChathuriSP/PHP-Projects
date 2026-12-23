-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 09:52 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `br`
--

-- --------------------------------------------------------

--
-- Table structure for table `applogin`
--

CREATE TABLE `applogin` (
  `id` int(11) NOT NULL,
  `username` varchar(15) COLLATE utf8_bin NOT NULL,
  `password` varchar(100) COLLATE utf8_bin NOT NULL,
  `roleId` int(1) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `applogin`
--

INSERT INTO `applogin` (`id`, `username`, `password`, `roleId`, `date`) VALUES
(1, 'Admin', '202cb962ac59075b964b07152d234b70', 1, '2025-06-09 09:08:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_reg_member`
--

CREATE TABLE `tbl_reg_member` (
  `mid` int(11) NOT NULL,
  `b_name` varchar(500) COLLATE utf8_bin NOT NULL,
  `b_nature` varchar(500) COLLATE utf8_bin NOT NULL,
  `b_type` int(11) NOT NULL,
  `place` varchar(250) COLLATE utf8_bin NOT NULL,
  `com_date` date NOT NULL,
  `no_application` varchar(50) COLLATE utf8_bin NOT NULL,
  `no_certificate` varchar(50) COLLATE utf8_bin NOT NULL,
  `other_bussiness_name` varchar(500) COLLATE utf8_bin NOT NULL,
  `name` varchar(250) COLLATE utf8_bin NOT NULL,
  `nic` varchar(12) COLLATE utf8_bin NOT NULL,
  `former_name` varchar(250) COLLATE utf8_bin NOT NULL,
  `gn_division` varchar(50) COLLATE utf8_bin NOT NULL,
  `nationality` varchar(50) COLLATE utf8_bin NOT NULL,
  `bfr_nationality` varchar(50) COLLATE utf8_bin NOT NULL,
  `residency` varchar(250) COLLATE utf8_bin NOT NULL,
  `other_bussiness_occ` varchar(250) COLLATE utf8_bin NOT NULL,
  `submit_date` date NOT NULL,
  `activation` int(2) NOT NULL,
  `co_names_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `former_names_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `partner_nationality_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `origin_nationality_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `resi_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `other_busi_firm` varchar(250) COLLATE utf8_bin NOT NULL,
  `district` varchar(200) COLLATE utf8_bin NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_reg_member`
--

INSERT INTO `tbl_reg_member` (`mid`, `b_name`, `b_nature`, `b_type`, `place`, `com_date`, `no_application`, `no_certificate`, `other_bussiness_name`, `name`, `nic`, `former_name`, `gn_division`, `nationality`, `bfr_nationality`, `residency`, `other_bussiness_occ`, `submit_date`, `activation`, `co_names_firm`, `former_names_firm`, `partner_nationality_firm`, `origin_nationality_firm`, `resi_firm`, `other_busi_firm`, `district`, `date`) VALUES
(2, 'JS Softwear Solution', 'Software', 2, 'Pallepola', '2025-08-06', 'Reg/PL/001', 'Reg/PL/1000', 'No', 'Sayuni Perera', '885693657V', 'No', 'Pallepola North', 'Sri Lankan', '-', 'Pallepola', 'No', '2025-08-13', 1, '', '', '', '', '', '', '', '2025-08-13 02:37:08'),
(3, 'Isuru Mushrooms', 'Mushroom business', 1, 'Pallepola', '2025-06-25', 'Reg/PL/1001', 'Reg/PL/1001', '-', 'H.M. Disanayaka', '868523697V', '-', 'Aluthgama', 'Sri Lankan', '-', 'Aluthgama, Pallepola', '-', '2025-08-13', 0, '', '', '', '', '', '', 'Matale', '2025-08-13 05:23:08'),
(4, 'AC Communication', 'Shop', 1, 'Pallepola', '2026-01-07', 'Reg/PL/1003', 'Reg/PL/1003', '-', 'A Perera', '785236925V', '-', 'Pallepola North', 'Sri Lanka', '-', 'Pallepola', '-', '2026-01-20', 1, 'S Perera', '-', 'Sri Lankan', '', '', '', 'Matale', '2026-01-20 03:12:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applogin`
--
ALTER TABLE `applogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_reg_member`
--
ALTER TABLE `tbl_reg_member`
  ADD PRIMARY KEY (`mid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applogin`
--
ALTER TABLE `applogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_reg_member`
--
ALTER TABLE `tbl_reg_member`
  MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
