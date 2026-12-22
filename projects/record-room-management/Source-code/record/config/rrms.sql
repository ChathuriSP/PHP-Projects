-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2026 at 07:18 AM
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
-- Database: `rrms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'rrmsadmin', '202cb962ac59075b964b07152d234b70', '2026-07-05 09:53:43');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) NOT NULL,
  `userName` varchar(15) NOT NULL,
  `Password` varchar(180) NOT NULL,
  `roleId` int(1) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `EmpId`, `userName`, `Password`, `roleId`, `RegDate`) VALUES
(2, '1', '0000v', '202cb962ac59075b964b07152d234b70', 1, '2020-07-09 09:13:56'),
(1, '', 'rrmsadmin', '92d0694392f1754b2f51d5f6d115859b', 1000, '2020-05-29 08:40:20'),
(3, '3', 'rrmsuser', 'ebd31eaab750844372c1f25431d2dd92', 1, '2021-02-22 15:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE `tbldepartments` (
  `id` int(11) NOT NULL,
  `DepartmentName` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `DepartmentName`) VALUES
(1, 'Admin Section'),
(2, 'Account Section'),
(3, 'Planning Section'),
(4, 'Land Section'),
(5, 'Samurdhi Section'),
(6, 'Field Section'),
(7, 'Social Development Section'),
(8, 'Information Technology & Media Unit'),
(9, 'Identity Card Section'),
(10, 'Registrar Section');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `FirstName` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `NIC` varchar(15) NOT NULL,
  `EmailId` varchar(200) DEFAULT NULL,
  `Address` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `City` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `NIC`, `EmailId`, `Address`, `City`, `RegDate`) VALUES
(1, '3', 'User', 'rrmsuser', 'rrmsuser@gmail.com', 'Pallepola', 'Matale', '2021-03-15 06:22:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_record`
--

CREATE TABLE `tbl_record` (
  `tbl_record_id` int(11) NOT NULL,
  `record_room_no` varchar(250) NOT NULL,
  `file_no` varchar(250) NOT NULL,
  `shelf_no` int(11) NOT NULL,
  `file_name` varchar(250) NOT NULL,
  `duration` varchar(200) NOT NULL,
  `date_destroy` date NOT NULL,
  `destroyed` int(10) NOT NULL,
  `section` varchar(250) NOT NULL,
  `other` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_record`
--

INSERT INTO `tbl_record` (`tbl_record_id`, `record_room_no`, `file_no`, `shelf_no`, `file_name`, `duration`, `date_destroy`, `destroyed`, `section`, `other`) VALUES
(1, '1/1/1', '1/1/7', 1, 'old personal files', '7', '2030-10-15', 2, '1', 'no'),
(2, '2', '2/5/9', 2, 'old claims', '2000-2011', '2037-10-07', 1, '2', ''),
(3, '4/5/8', '2/6/8', 4, 'permit', '2010-2015', '2031-10-14', 2, '4', 'nil');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`userName`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblemployees`
--
ALTER TABLE `tblemployees`
  ADD PRIMARY KEY (`NIC`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tbl_record`
--
ALTER TABLE `tbl_record`
  ADD PRIMARY KEY (`tbl_record_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_record`
--
ALTER TABLE `tbl_record`
  MODIFY `tbl_record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
