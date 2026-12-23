-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2024 at 11:17 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bms`
--

-- --------------------------------------------------------

--
-- Table structure for table `inv_catagory`
--

CREATE TABLE `inv_catagory` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(100) NOT NULL,
  `cat_description` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_catagory`
--

INSERT INTO `inv_catagory` (`cat_id`, `cat_name`, `cat_description`) VALUES
(1, 'Cupboard', 'Wooden Cupboard');

-- --------------------------------------------------------

--
-- Table structure for table `inv_issue_item`
--

CREATE TABLE `inv_issue_item` (
  `issue_item_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `voucher_no` varchar(250) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `issue_item_remarks` varchar(250) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `issue_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rep_status` int(11) NOT NULL,
  `issue_qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_issue_item`
--

INSERT INTO `inv_issue_item` (`issue_item_id`, `item_id`, `voucher_no`, `issue_item_remarks`, `issue_date`, `rep_status`, `issue_qty`) VALUES
(1, 1, '4/8/is1', 'have given to 1-A class', '2022-04-24 08:42:12', 0, 1),
(2, 1, '4/8/is2', 'have given to 11-A class', '2022-04-24 08:46:43', 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `inv_item`
--

CREATE TABLE `inv_item` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `serial_No` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `date` date NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `total_qty` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_item`
--

INSERT INTO `inv_item` (`item_id`, `item_name`, `serial_No`, `date`, `price`, `cat_id`, `total_qty`) VALUES
(1, 'රාක්ක', '1/1/1', '2022-04-22', '76000.00', 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `inv_received_item`
--

CREATE TABLE `inv_received_item` (
  `inv_received_item_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `voucher_no` varchar(250) COLLATE utf8_bin NOT NULL,
  `r_qty` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remarks` varchar(250) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `inv_received_item`
--

INSERT INTO `inv_received_item` (`inv_received_item_id`, `item_id`, `voucher_no`, `r_qty`, `date`, `remarks`) VALUES
(1, 1, '1/rec/1', 10, '2022-04-23 03:39:53', 'nil'),
(2, 1, '1/rec/2', 2, '2022-04-23 03:41:51', 'nil'),
(3, 1, '4/rec3', 1, '2022-04-24 08:27:56', 'bundle 20');

-- --------------------------------------------------------

--
-- Table structure for table `inv_stock`
--

CREATE TABLE `inv_stock` (
  `inv_stock_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `received_voucher_no` varchar(250) COLLATE utf8_bin NOT NULL,
  `issued_voucher_no` varchar(250) COLLATE utf8_bin NOT NULL,
  `received_from` varchar(250) COLLATE utf8_bin NOT NULL,
  `issued_to` varchar(250) COLLATE utf8_bin NOT NULL,
  `r_qty` int(11) NOT NULL,
  `issue_qty` int(11) NOT NULL,
  `remove_qty` int(11) NOT NULL,
  `total_qty` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `received_date` datetime DEFAULT NULL,
  `issue_date` datetime DEFAULT NULL,
  `remove_date` datetime DEFAULT NULL,
  `remark_type` varchar(11) COLLATE utf8_bin NOT NULL,
  `remark` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `remark_status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `inv_stock`
--

INSERT INTO `inv_stock` (`inv_stock_id`, `item_id`, `received_voucher_no`, `issued_voucher_no`, `received_from`, `issued_to`, `r_qty`, `issue_qty`, `remove_qty`, `total_qty`, `date`, `received_date`, `issue_date`, `remove_date`, `remark_type`, `remark`, `remark_status`) VALUES
(1, 1, '1/rec/1', '', 'nil', '', 10, 0, 0, 10, '2022-04-23 03:39:53', '2022-04-23 09:09:53', NULL, NULL, '', NULL, 0),
(2, 1, '1/rec/2', '', 'nil', '', 2, 0, 0, 12, '2022-04-23 03:41:51', '2022-04-23 09:11:51', NULL, NULL, '', NULL, 0),
(3, 1, '4/rec3', '', 'bundle 20', '', 1, 0, 0, 13, '2022-04-24 08:27:56', '2022-04-24 01:57:56', NULL, NULL, '', NULL, 0),
(4, 1, '', '4/8/is1', '', 'have given to 1-A class', 0, 1, 0, 12, '2022-04-24 08:46:14', NULL, '2022-04-24 02:12:12', NULL, '', NULL, 0),
(5, 1, '', '4/8/is2', '', 'have given to 11-A class', 0, 2, 0, 10, '2022-04-24 08:46:43', NULL, '2022-04-24 02:16:43', NULL, '', NULL, 0),
(6, 1, '', '', '', '', 0, 0, 1, 9, '2022-04-24 08:55:51', NULL, NULL, '2022-04-24 02:25:51', 'T', 'transfer to zonal office', 0);

-- --------------------------------------------------------

--
-- Table structure for table `inv_sub_item`
--

CREATE TABLE `inv_sub_item` (
  `sub_item_id` int(11) NOT NULL,
  `sub_item_name` varchar(50) NOT NULL DEFAULT '0',
  `sub_serial_No` varchar(20) NOT NULL,
  `item_id` int(11) NOT NULL DEFAULT 0,
  `cat_id` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_sub_item`
--

INSERT INTO `inv_sub_item` (`sub_item_id`, `sub_item_name`, `sub_serial_No`, `item_id`, `cat_id`) VALUES
(1, 'cupboard', 'sub/1', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `inv_supplier`
--

CREATE TABLE `inv_supplier` (
  `sup_id` int(11) NOT NULL,
  `sup_Name` varchar(50) NOT NULL,
  `sup_Address` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `mobile` char(10) DEFAULT NULL,
  `landphone` char(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_supplier`
--

INSERT INTO `inv_supplier` (`sup_id`, `sup_Name`, `sup_Address`, `email`, `mobile`, `landphone`) VALUES
(1, 'zonal education office', 'Matale', 'zonal@gmail.com', '0771236548', '066');

-- --------------------------------------------------------

--
-- Table structure for table `inv_supply`
--

CREATE TABLE `inv_supply` (
  `id` int(11) NOT NULL,
  `sup_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `received_date` date NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inv_supply`
--

INSERT INTO `inv_supply` (`id`, `sup_id`, `item_id`, `received_date`, `price`) VALUES
(1, 0, 1, '2022-04-22', '75000.00');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) COLLATE utf8_bin NOT NULL,
  `userName` varchar(250) COLLATE utf8_bin NOT NULL,
  `Password` varchar(250) COLLATE utf8_bin NOT NULL,
  `confirm_pw` varchar(250) COLLATE utf8_bin NOT NULL,
  `roleId` int(11) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `EmpId`, `userName`, `Password`, `confirm_pw`, `roleId`, `reg_date`) VALUES
(1, 'Admin', 'admin@wms', '202cb962ac59075b964b07152d234b70', '202cb962ac59075b964b07152d234b70', 1000, '2022-03-16 16:51:44'),
(5, '3', '2222V', 'db17d5bff662ae2d6bbb766ce85bda1b', '', 2, '2022-07-04 15:52:39'),
(6, '2', '1111V', '2c9630dd91fc72e0b487b0a2246043a3', '', 1, '2023-02-02 13:10:42'),
(7, '4', '5555V', '8c8a3b85942bc99cd7f4f6a3ce38abb9', '8c8a3b85942bc99cd7f4f6a3ce38abb9', 7, '2023-02-02 13:08:39'),
(8, '5', '8888V', '59103a6e369f34a0e604fd5e754244f1', '59103a6e369f34a0e604fd5e754244f1', 8, '2023-02-02 13:12:48');

-- --------------------------------------------------------

--
-- Table structure for table `login2`
--

CREATE TABLE `login2` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) COLLATE utf8_bin NOT NULL,
  `userName` varchar(250) COLLATE utf8_bin NOT NULL,
  `Password` varchar(250) COLLATE utf8_bin NOT NULL,
  `confirm_pw` varchar(250) COLLATE utf8_bin NOT NULL,
  `roleId` int(11) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `login2`
--

INSERT INTO `login2` (`id`, `EmpId`, `userName`, `Password`, `confirm_pw`, `roleId`, `reg_date`) VALUES
(1, 'Admin', 'admin@ims', '202cb962ac59075b964b07152d234b70', '202cb962ac59075b964b07152d234b70', 1000, '2022-04-04 15:14:39');

-- --------------------------------------------------------

--
-- Table structure for table `log_file`
--

CREATE TABLE `log_file` (
  `id` int(11) NOT NULL,
  `loginID` varchar(15) COLLATE utf8_bin NOT NULL,
  `login_date` datetime NOT NULL DEFAULT current_timestamp(),
  `logout_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `log_file`
--

INSERT INTO `log_file` (`id`, `loginID`, `login_date`, `logout_time`) VALUES
(1, 'admin@wms', '2022-03-28 20:09:06', '0000-00-00 00:00:00'),
(2, 'admin@wms', '2022-03-28 21:00:41', '0000-00-00 00:00:00'),
(3, 'admin@wms', '2022-03-28 21:53:45', '0000-00-00 00:00:00'),
(4, 'admin@wms', '2022-03-29 01:00:28', '0000-00-00 00:00:00'),
(5, 'admin@wms', '2022-03-29 17:51:17', '0000-00-00 00:00:00'),
(6, 'admin@wms', '2022-03-31 14:53:35', '2022-03-31 14:53:42'),
(7, 'admin@wms', '2022-03-31 14:55:49', '0000-00-00 00:00:00'),
(8, 'admin@wms', '2022-03-31 17:52:15', '0000-00-00 00:00:00'),
(9, 'admin@wms', '2022-03-31 17:52:15', '2022-03-31 18:22:11'),
(10, '1111V', '2022-03-31 18:22:40', '2022-03-31 18:23:26'),
(11, 'admin@wms', '2022-03-31 18:23:31', '2022-03-31 18:25:54'),
(12, 'admin@wms', '2022-03-31 18:26:14', '2022-03-31 18:26:27'),
(13, '2222V', '2022-03-31 18:27:03', '2022-03-31 18:30:22'),
(14, 'admin@wms', '2022-03-31 18:30:30', '0000-00-00 00:00:00'),
(15, 'admin@wms', '2022-04-01 10:55:33', '0000-00-00 00:00:00'),
(16, 'admin@wms', '2022-04-01 22:14:43', '0000-00-00 00:00:00'),
(17, 'admin@wms', '2022-04-04 18:49:55', '2022-04-04 20:42:07'),
(18, 'admin@ims', '2022-04-04 20:46:30', '2022-04-04 21:47:23'),
(19, 'admin@ims', '2022-04-04 21:47:39', '2022-04-04 21:52:19'),
(20, 'admin@ims', '2022-04-04 21:56:46', '0000-00-00 00:00:00'),
(21, 'admin@ims', '2022-04-05 11:38:20', '0000-00-00 00:00:00'),
(22, 'admin@ims', '2022-04-05 13:19:17', '0000-00-00 00:00:00'),
(23, 'admin@ims', '2022-04-14 20:06:52', '0000-00-00 00:00:00'),
(24, 'admin@ims', '2022-04-14 22:01:36', '0000-00-00 00:00:00'),
(25, 'admin@ims', '2022-04-16 21:06:57', '0000-00-00 00:00:00'),
(26, 'admin@ims', '2022-04-19 09:16:25', '0000-00-00 00:00:00'),
(27, 'admin@ims', '2022-04-19 14:45:04', '0000-00-00 00:00:00'),
(28, 'admin@ims', '2022-04-19 20:25:48', '0000-00-00 00:00:00'),
(29, 'admin@ims', '2022-04-20 10:03:57', '0000-00-00 00:00:00'),
(30, 'admin@ims', '2022-04-20 17:58:01', '0000-00-00 00:00:00'),
(31, 'admin@wms', '2022-04-20 20:55:50', '2022-04-20 20:58:05'),
(32, 'admin@ims', '2022-04-20 20:58:16', '0000-00-00 00:00:00'),
(33, 'admin@ims', '2022-04-21 13:40:38', '0000-00-00 00:00:00'),
(34, 'admin@ims', '2022-04-22 12:19:01', '0000-00-00 00:00:00'),
(35, 'admin@ims', '2022-04-22 15:04:03', '0000-00-00 00:00:00'),
(36, 'admin@ims', '2022-04-22 15:05:02', '0000-00-00 00:00:00'),
(37, 'admin@ims', '2022-04-22 15:06:06', '0000-00-00 00:00:00'),
(38, 'admin@wms', '2022-04-22 15:39:06', '0000-00-00 00:00:00'),
(39, 'admin@wms', '2022-04-22 15:59:28', '2022-04-22 16:04:32'),
(40, 'admin@ims', '2022-04-22 16:04:42', '0000-00-00 00:00:00'),
(41, 'admin@wms', '2022-04-22 16:06:33', '2022-04-22 16:08:56'),
(42, 'admin@ims', '2022-04-22 16:09:10', '0000-00-00 00:00:00'),
(43, 'admin@wms', '2022-04-22 16:14:24', '0000-00-00 00:00:00'),
(44, 'admin@ims', '2022-04-22 18:07:05', '0000-00-00 00:00:00'),
(45, 'admin@wms', '2022-04-23 07:59:26', '2022-04-23 08:16:09'),
(46, 'admin@ims', '2022-04-23 08:19:39', '0000-00-00 00:00:00'),
(47, 'admin@ims', '2022-04-24 13:47:40', '0000-00-00 00:00:00'),
(48, 'admin@ims', '2022-04-24 20:22:25', '0000-00-00 00:00:00'),
(49, 'admin@wms', '2022-04-25 20:35:34', '0000-00-00 00:00:00'),
(50, 'admin@wms', '2022-04-26 18:36:53', '2022-04-26 18:37:14'),
(51, 'admin@wms', '2022-04-26 18:37:26', '0000-00-00 00:00:00'),
(52, 'admin@wms', '2022-05-01 17:19:45', '0000-00-00 00:00:00'),
(53, 'admin@wms', '2022-05-02 09:37:41', '2022-05-02 10:46:03'),
(54, 'admin@ims', '2022-05-02 10:46:15', '0000-00-00 00:00:00'),
(55, 'admin@ims', '2022-05-02 12:48:54', '0000-00-00 00:00:00'),
(56, 'admin@wms', '2022-05-02 22:52:27', '0000-00-00 00:00:00'),
(57, 'admin@ims', '2022-05-03 12:59:06', '0000-00-00 00:00:00'),
(58, 'admin@ims', '2022-07-02 20:42:58', '0000-00-00 00:00:00'),
(59, 'admin@ims', '2022-07-02 20:42:58', '0000-00-00 00:00:00'),
(60, 'admin@ims', '2022-07-03 10:35:25', '0000-00-00 00:00:00'),
(61, 'admin@wms', '2022-07-04 20:03:18', '0000-00-00 00:00:00'),
(62, 'admin@wms', '2022-07-04 23:20:05', '0000-00-00 00:00:00'),
(63, 'admin@wms', '2022-07-06 19:27:01', '0000-00-00 00:00:00'),
(64, 'admin@wms', '2023-02-02 18:32:53', '0000-00-00 00:00:00'),
(65, 'admin@wms', '2024-11-21 15:43:45', '2024-11-21 15:46:47'),
(66, '5555V', '2024-11-21 15:46:52', '2024-11-21 15:47:11'),
(67, '2222V', '2024-11-21 15:47:14', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE `tbldepartments` (
  `id` int(11) NOT NULL,
  `DepartmentName` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `DepartmentShortName` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `DepartmentCode` varchar(50) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `DepartmentName`, `DepartmentShortName`, `DepartmentCode`, `CreationDate`) VALUES
(1, 'ප්‍රාථමික (1-5 ශ්‍රේණි)', 'ප්‍රාථමික', 'PR001', '2022-02-01 15:36:02'),
(2, 'ද්වීතියික (6-11 ශ්‍රේණි)', 'ද්වීතියික', 'SC002', '2022-02-01 15:37:11'),
(3, 'උසස් පෙළ (12-13 ශ්‍රේණි)', 'උසස් පෙළ', 'AD003', '2022-02-01 15:37:11'),
(4, 'වෙනත් විශේෂිත රාජකාරී', 'වෙනත්', 'OT004', '2022-02-01 15:37:47');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) COLLATE utf8_bin NOT NULL,
  `level` varchar(100) COLLATE utf8_bin NOT NULL,
  `FirstName` varchar(150) COLLATE utf8_bin NOT NULL,
  `InitialName` varchar(250) COLLATE utf8_bin NOT NULL,
  `type_of_appoinment` varchar(250) COLLATE utf8_bin NOT NULL,
  `nicType` varchar(50) COLLATE utf8_bin NOT NULL,
  `NIC` varchar(15) CHARACTER SET latin1 NOT NULL,
  `EmailId` varchar(200) CHARACTER SET latin1 DEFAULT NULL,
  `Gender` varchar(100) COLLATE utf8_bin NOT NULL,
  `Dob` date DEFAULT NULL,
  `ethnic_group` varchar(50) COLLATE utf8_bin NOT NULL,
  `religion` varchar(50) COLLATE utf8_bin NOT NULL,
  `marital_status` varchar(100) COLLATE utf8_bin NOT NULL,
  `edu_q` varchar(250) COLLATE utf8_bin NOT NULL,
  `prof_q` varchar(250) COLLATE utf8_bin NOT NULL,
  `service` varchar(250) COLLATE utf8_bin NOT NULL,
  `grade` varchar(50) COLLATE utf8_bin NOT NULL,
  `Department` varchar(255) COLLATE utf8_bin NOT NULL,
  `designation` varchar(150) COLLATE utf8_bin NOT NULL,
  `DateofAppointment` date NOT NULL,
  `language` varchar(150) COLLATE utf8_bin NOT NULL,
  `classi_appo_sub` varchar(150) COLLATE utf8_bin NOT NULL,
  `work_prograss_1` varchar(250) COLLATE utf8_bin NOT NULL,
  `section_1` varchar(150) COLLATE utf8_bin NOT NULL,
  `subject_1` varchar(150) COLLATE utf8_bin NOT NULL,
  `sub_lang_1` varchar(150) COLLATE utf8_bin NOT NULL,
  `period_week_1` int(11) NOT NULL,
  `work_prograss_2` varchar(250) COLLATE utf8_bin NOT NULL,
  `section_2` varchar(250) COLLATE utf8_bin NOT NULL,
  `subject_2` varchar(150) COLLATE utf8_bin NOT NULL,
  `sub_lang_2` varchar(150) COLLATE utf8_bin NOT NULL,
  `period_week_2` int(11) NOT NULL,
  `Address` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `Phonenumber` varchar(15) CHARACTER SET latin1 NOT NULL,
  `roleId` int(1) NOT NULL,
  `supervise` varchar(15) COLLATE utf8_bin NOT NULL,
  `casual_leave` varchar(50) CHARACTER SET latin1 NOT NULL,
  `vacation_leave` varchar(50) CHARACTER SET latin1 NOT NULL,
  `study_leave` varchar(50) CHARACTER SET latin1 NOT NULL,
  `meternity_leave` varchar(50) CHARACTER SET latin1 NOT NULL,
  `other_leave` varchar(50) CHARACTER SET latin1 NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_attached` date DEFAULT NULL,
  `city` varchar(100) CHARACTER SET latin1 NOT NULL,
  `permission_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `level`, `FirstName`, `InitialName`, `type_of_appoinment`, `nicType`, `NIC`, `EmailId`, `Gender`, `Dob`, `ethnic_group`, `religion`, `marital_status`, `edu_q`, `prof_q`, `service`, `grade`, `Department`, `designation`, `DateofAppointment`, `language`, `classi_appo_sub`, `work_prograss_1`, `section_1`, `subject_1`, `sub_lang_1`, `period_week_1`, `work_prograss_2`, `section_2`, `subject_2`, `sub_lang_2`, `period_week_2`, `Address`, `Phonenumber`, `roleId`, `supervise`, `casual_leave`, `vacation_leave`, `study_leave`, `meternity_leave`, `other_leave`, `RegDate`, `date_attached`, `city`, `permission_status`) VALUES
(2, '1', 'Mrs', 'Chathuri perera', 'C.Perera', 'මෙම පාසලින් වැටුප් ලබන හා පාසලේ පූර්ණකාලීනව සේවය කරන', 'නව', '1111V', 'c@gmail.com', 'Female', '2019-06-11', 'සිංහල', 'බෞද්ධ', 'විවාහක', 'ශාස්ත්‍රපති හා ඊට සමාන්තර (MA/MSc/MEd)', 'අධ්‍යාපනපති උපාධි (M.Ed)', '', '', 'OT004', 'විදුහල්පති', '0000-00-00', '', '', '', '', '', '', 0, '', '', '', '', 0, 'Matale', '0778996561', 1, '0', '', '', '', '', '', '2022-03-29 12:22:36', '2021-05-18', 'Matale', 0),
(3, '3', 'Mrs', 'Sayuni Anusadi Jayasooriya', 'S.A Jayasooriya', 'මෙම පාසලින් වැටුප් ලබන හා පාසලේ පූර්ණකාලීනව සේවය කරන', 'පැරණි', '2222V', 's@gmail.com', 'Female', '2019-01-22', 'සිංහල', 'බෞද්ධ', 'විවාහක', 'උපාධි හා ඊට සමාන (BA/BSc/BEd)', 'අධ්‍යාපනපති උපාධි (M.Ed)', '', '', 'OT004', 'වැඩබලන විදුහල්පති', '0000-00-00', '', '', '', '', '', '', 0, '', '', '', '', 0, 'matale', '0718529634', 2, '0', '', '', '', '', '', '2022-03-31 12:55:45', '2021-06-15', 'Kandy', 0),
(5, '4', 'Ms', 'ccc', 'ccc', 'මෙම පාසලින් වැටුප් ලබන හා පාසලේ පූර්ණකාලීනව සේවය කරන', 'පැරණි', '5555V', 'c@gmail.com', 'Female', '1988-01-29', 'සිංහල', 'බෞද්ධ', 'විවාහක', '', '', '', '', 'OT004', 'අංශ ප්‍රධාන', '0000-00-00', '', '', '', '', '', '', 0, '', '', '', '', 0, 'Matale', '0777', 7, '2', '', '', '', '', '', '2023-02-02 13:08:39', '0000-00-00', 'Matale', 0),
(6, '5', 'Mr', 'dddd', 'ddd', 'පාසලකට/ආයතනයකට/කාර්යාලයකට/සේවයකට පූර්ණකාලීනව නිදහස් කර ඇති', 'නව', '8888V', 'd@gmail.com', 'Male', '1987-03-25', 'සිංහල', 'බෞද්ධ', 'විවාහක', 'උපාධි හා ඊට සමාන (BA/BSc/BEd)', 'අධ්‍යාපනපති උපාධි (M.Ed)', 'SLAS', 'ශ්‍රී ලංකා අධ්‍යාපන ප.සේ II (SLEAS II)', 'AD003', 'ගුරුවරයා', '2017-05-02', 'සිංහල මාධ්‍යය', '', '', '', '', '', 0, '', '', '', '', 0, 'kandy', '0888', 8, '2', '', '', '', '', '', '2023-02-02 13:12:47', '2001-01-02', 'kandy', 0),
(1, 'Admin', '', 'ADMIN', 'ADMIN', '', '', 'admin@wms', 'adminwms@gmail.com', '', '1907-07-14', '', '', '', '', '', '', '', 'Admin', '', '0000-00-00', '', '', '', '', '', '', 0, '', '', '', '', 0, 'Matale', '066222222', 1000, '', '', '', '', '', '', '2022-03-16 16:57:22', NULL, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblpermission`
--

CREATE TABLE `tblpermission` (
  `NIC` bigint(11) NOT NULL,
  `perRoleId` int(11) NOT NULL,
  `perModule` int(11) NOT NULL,
  `perId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpermission`
--

INSERT INTO `tblpermission` (`NIC`, `perRoleId`, `perModule`, `perId`) VALUES
(0, 1, 7, 1),
(1111, 1, 7, 1),
(1111, 1, 8, 2),
(2222, 2, 7, 1),
(2222, 2, 8, 2),
(2222, 8, 8, 1),
(3333, 12, 8, 2),
(3333, 12, 9, 2),
(5555, 7, 8, 2),
(5555, 12, 8, 2),
(5555, 12, 9, 2),
(8888, 8, 8, 2),
(123456789, 2, 7, 1),
(617072998, 12, 8, 2),
(617072998, 12, 9, 2),
(625911753, 12, 8, 2),
(625911753, 12, 9, 2),
(666890108, 2, 7, 1),
(667530660, 3, 7, 1),
(675530050, 12, 8, 2),
(675530050, 12, 9, 2),
(678162639, 3, 7, 1),
(680080259, 3, 7, 1),
(687131231, 12, 8, 2),
(687131231, 12, 9, 2),
(691932796, 12, 8, 2),
(691932796, 12, 9, 2),
(706052437, 12, 8, 2),
(706052437, 12, 9, 2),
(706421394, 2, 7, 1),
(718451469, 12, 8, 2),
(718451469, 12, 9, 2),
(725983581, 10, 9, 1),
(727321950, 12, 8, 2),
(727321950, 12, 9, 2),
(738260880, 12, 8, 2),
(738260880, 12, 9, 2),
(743242319, 2, 7, 1),
(780843462, 3, 7, 1),
(788412037, 3, 7, 1),
(792974546, 11, 7, 1),
(856013561, 7, 7, 3),
(858640032, 7, 7, 3),
(866532036, 7, 7, 3),
(895850063, 7, 7, 3),
(196228101529, 11, 7, 1),
(197601502501, 2, 7, 1),
(197732003148, 8, 8, 1),
(199174000806, 3, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblpermissionmodule`
--

CREATE TABLE `tblpermissionmodule` (
  `id` int(11) NOT NULL,
  `perModule` int(11) NOT NULL,
  `perId` int(11) NOT NULL,
  `perName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpermissionmodule`
--

INSERT INTO `tblpermissionmodule` (`id`, `perModule`, `perId`, `perName`) VALUES
(1, 7, 1, 'Leave Approval'),
(2, 8, 1, 'Store Management System Operator'),
(4, 8, 2, 'Store Items Request'),
(5, 7, 3, 'Leave System Operator');

-- --------------------------------------------------------

--
-- Table structure for table `tblrole`
--

CREATE TABLE `tblrole` (
  `roleId` int(11) NOT NULL,
  `roleName` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `roleDesc` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`roleId`, `roleName`, `roleDesc`) VALUES
(1, 'Senior Level', 'විදුහල්පති'),
(2, 'Senior Level', 'වැඩබලන විදුහල්පති'),
(3, 'Senior Level', 'නියෝජ්‍ය විදුහල්පති'),
(4, 'Senior Level', 'වැඩබලන නියෝජ්‍ය විදුහල්පති'),
(5, 'Senior Level', 'සහකාර විදුහල්පති'),
(6, 'Senior Level ', 'වැඩබලන සහකාර විදුහල්පති'),
(7, 'Tertiary level', 'අංශ ප්‍රධාන'),
(8, 'Secondary', 'ගුරුවරයා'),
(9, 'Secondary', 'අනධ්‍යන කාර්යමණ්ඩල'),
(10, 'Secondary', 'Store Management System Operator'),
(11, 'Secondary', 'Leave Management System Operator');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_leave`
--

CREATE TABLE `tbl_leave` (
  `leave_id` int(11) NOT NULL,
  `name` varchar(250) COLLATE utf8_bin NOT NULL,
  `date_of_appo` date NOT NULL,
  `reg_no` varchar(250) COLLATE utf8_bin NOT NULL,
  `ToDate` date NOT NULL,
  `FromDate` date NOT NULL,
  `leave_type` varchar(250) COLLATE utf8_bin NOT NULL,
  `leave_days` int(11) NOT NULL,
  `reason` varchar(250) COLLATE utf8_bin NOT NULL,
  `medical_status` varchar(250) COLLATE utf8_bin NOT NULL,
  `acting_des` varchar(250) COLLATE utf8_bin NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `principal_remark` varchar(250) COLLATE utf8_bin NOT NULL,
  `leave_status` int(11) NOT NULL,
  `remark_date` datetime DEFAULT NULL,
  `nic` varchar(20) COLLATE utf8_bin NOT NULL,
  `approve_officer` varchar(250) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_leave`
--

INSERT INTO `tbl_leave` (`leave_id`, `name`, `date_of_appo`, `reg_no`, `ToDate`, `FromDate`, `leave_type`, `leave_days`, `reason`, `medical_status`, `acting_des`, `PostingDate`, `principal_remark`, `leave_status`, `remark_date`, `nic`, `approve_officer`) VALUES
(1, 'ADMIN', '2022-03-29', '78575', '2022-03-31', '2022-03-29', 'Casual', 1, 'පෞද්ගලික', 'no', 'නැත', '2022-03-28 04:24:32', '', 0, NULL, 'admin@wms', ''),
(2, 'ADMIN', '2022-03-29', '78575', '2022-03-31', '2022-03-29', 'Casual', 1, 'පෞද්ගලික', 'no', 'නැත', '2022-03-28 18:24:34', '2', 2, '2022-03-28 23:34:03', 'admin@wms', ''),
(3, 'ADMIN', '2020-06-09', '78575', '2022-04-02', '2022-03-30', 'Medical', 4, 'පෞද්ගලික', 'adcac', 'dfv', '2022-03-28 19:31:21', '2', 2, '2022-03-29 01:21:03', 'admin@wms', ''),
(4, 'ADMIN', '2020-07-09', '78575', '2022-04-07', '2022-04-05', 'Medical', 2, 'පෞද්ගලික', 'නැත', 'නැත', '2022-03-28 19:31:09', '', 0, NULL, 'admin@wms', ''),
(5, 'S.A Jayasooriya', '2019-06-04', '4444', '2022-04-02', '2022-04-01', 'Casual', 1, 'පෞද්ගලික', 'නැත', 'නැත', '2022-03-31 13:00:11', '2', 2, '2022-03-31 18:11:03', '2222V', ''),
(6, 'S.A Jayasooriya', '2019-06-04', '4444', '2022-04-06', '2022-04-05', 'Medical', 2, 'පෞද්ගලික', 'නැත', 'nil', '2022-07-04 14:34:03', '1', 1, '2022-07-04 20:03:07', '2222V', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_leavetype`
--

CREATE TABLE `tbl_leavetype` (
  `leavetype_id` int(11) NOT NULL,
  `leave_type` varchar(100) COLLATE utf8_bin NOT NULL,
  `description` varchar(100) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_leavetype`
--

INSERT INTO `tbl_leavetype` (`leavetype_id`, `leave_type`, `description`) VALUES
(1, 'Casual', 'Casual leave'),
(2, 'Medical', 'Medical leave'),
(3, 'Duty', 'Duty leave'),
(4, 'Other', 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sections`
--

CREATE TABLE `tbl_sections` (
  `section_id` int(11) NOT NULL,
  `section_name` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `section_shortname` varchar(250) COLLATE utf8_bin NOT NULL,
  `section_code` varchar(100) COLLATE utf8_bin DEFAULT NULL,
  `creation_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `tbl_sections`
--

INSERT INTO `tbl_sections` (`section_id`, `section_name`, `section_shortname`, `section_code`, `creation_date`) VALUES
(1, 'ප්‍රාථමික (1-5 ශ්‍රේණි)', 'ප්‍රාථමික (1-5 ශ්‍රේණි)', 'PR001', '2022-01-02 18:45:59'),
(2, 'ද්වීතියික (6-11 ශ්‍රේණි)', 'ද්වීතියික (6-11 ශ්‍රේණි)', 'OL002', '2022-01-02 18:46:48'),
(3, 'උසස් පෙළ (12-13 ශ්‍රේණි)', 'උසස් පෙළ (12-13 ශ්‍රේණි)', 'AL003', '2022-01-02 18:47:16'),
(4, 'කාර්යාලය', 'කාර්යාලය', 'OC004', '2022-01-02 19:00:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inv_catagory`
--
ALTER TABLE `inv_catagory`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `inv_issue_item`
--
ALTER TABLE `inv_issue_item`
  ADD PRIMARY KEY (`issue_item_id`),
  ADD KEY `issue_date` (`issue_date`),
  ADD KEY `voucher_no` (`voucher_no`),
  ADD KEY `issue_item_remarks` (`issue_item_remarks`),
  ADD KEY `issue_qty` (`issue_qty`);

--
-- Indexes for table `inv_item`
--
ALTER TABLE `inv_item`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `inv_received_item`
--
ALTER TABLE `inv_received_item`
  ADD PRIMARY KEY (`inv_received_item_id`),
  ADD KEY `date` (`date`),
  ADD KEY `voucher_no` (`voucher_no`),
  ADD KEY `remarks` (`remarks`),
  ADD KEY `r_qty` (`r_qty`);

--
-- Indexes for table `inv_stock`
--
ALTER TABLE `inv_stock`
  ADD PRIMARY KEY (`inv_stock_id`);

--
-- Indexes for table `inv_sub_item`
--
ALTER TABLE `inv_sub_item`
  ADD PRIMARY KEY (`sub_item_id`);

--
-- Indexes for table `inv_supplier`
--
ALTER TABLE `inv_supplier`
  ADD PRIMARY KEY (`sup_id`);

--
-- Indexes for table `inv_supply`
--
ALTER TABLE `inv_supply`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login2`
--
ALTER TABLE `login2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log_file`
--
ALTER TABLE `log_file`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `tblpermission`
--
ALTER TABLE `tblpermission`
  ADD PRIMARY KEY (`NIC`,`perRoleId`,`perModule`,`perId`);

--
-- Indexes for table `tblpermissionmodule`
--
ALTER TABLE `tblpermissionmodule`
  ADD PRIMARY KEY (`perId`,`perModule`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tblrole`
--
ALTER TABLE `tblrole`
  ADD PRIMARY KEY (`roleId`);

--
-- Indexes for table `tbl_leave`
--
ALTER TABLE `tbl_leave`
  ADD PRIMARY KEY (`leave_id`);

--
-- Indexes for table `tbl_leavetype`
--
ALTER TABLE `tbl_leavetype`
  ADD PRIMARY KEY (`leavetype_id`);

--
-- Indexes for table `tbl_sections`
--
ALTER TABLE `tbl_sections`
  ADD PRIMARY KEY (`section_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inv_catagory`
--
ALTER TABLE `inv_catagory`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inv_issue_item`
--
ALTER TABLE `inv_issue_item`
  MODIFY `issue_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inv_item`
--
ALTER TABLE `inv_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inv_received_item`
--
ALTER TABLE `inv_received_item`
  MODIFY `inv_received_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inv_stock`
--
ALTER TABLE `inv_stock`
  MODIFY `inv_stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inv_sub_item`
--
ALTER TABLE `inv_sub_item`
  MODIFY `sub_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inv_supplier`
--
ALTER TABLE `inv_supplier`
  MODIFY `sup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inv_supply`
--
ALTER TABLE `inv_supply`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `login2`
--
ALTER TABLE `login2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `log_file`
--
ALTER TABLE `log_file`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100002;

--
-- AUTO_INCREMENT for table `tblpermissionmodule`
--
ALTER TABLE `tblpermissionmodule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblrole`
--
ALTER TABLE `tblrole`
  MODIFY `roleId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_leave`
--
ALTER TABLE `tbl_leave`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_leavetype`
--
ALTER TABLE `tbl_leavetype`
  MODIFY `leavetype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_sections`
--
ALTER TABLE `tbl_sections`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
