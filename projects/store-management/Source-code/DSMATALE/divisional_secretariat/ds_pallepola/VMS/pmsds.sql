-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2020 at 12:07 PM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pmsds`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'admin', '202cb962ac59075b964b07152d234b70', '2020-05-13 08:41:30');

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
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `EmpId`, `userName`, `Password`, `roleId`, `RegDate`) VALUES
(7, '', '', 'd41d8cd98f00b204e9800998ecf8427e', 0, '2020-05-22 09:20:22'),
(4, 'Emp111', '1111', 'b59c67bf196a4758191e42f76670ceba', 5, '2020-05-19 03:30:16'),
(3, 'EMP123', '1234', '202cb962ac59075b964b07152d234b70', 7, '2020-05-18 08:04:36'),
(1, 'EMP10806121', '12345678', '202cb962ac59075b964b07152d234b70', 7, '2017-11-10 11:29:59'),
(2, 'DEMP2132', '12345678910', '202cb962ac59075b964b07152d234b70', 1, '2017-11-10 13:40:02'),
(5, 'xxx', '222', 'bcbe3365e6ac95ea2c0343a2395834dd', 5, '2020-05-19 04:35:28'),
(6, 'Emp456', '789456', '202cb962ac59075b964b07152d234b70', 6, '2020-05-22 07:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE `tbldepartments` (
  `id` int(11) NOT NULL,
  `DepartmentName` varchar(150) DEFAULT NULL,
  `DepartmentShortName` varchar(100) NOT NULL,
  `DepartmentCode` varchar(50) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `DepartmentName`, `DepartmentShortName`, `DepartmentCode`, `CreationDate`) VALUES
(1, 'Human Resource', 'HR', 'HR001', '2017-11-01 07:16:25'),
(5, 'Operation', 'OP', 'OP01', '2020-05-21 10:22:35'),
(6, 'Information Technology', 'IT', 'IT001', '2020-05-21 10:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) NOT NULL,
  `FirstName` varchar(150) NOT NULL,
  `NIC` varchar(15) NOT NULL,
  `EmailId` varchar(200) NOT NULL,
  `Gender` varchar(100) NOT NULL,
  `Dob` varchar(100) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `designation` varchar(150) NOT NULL,
  `DateofAppointment` varchar(100) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `City` varchar(100) NOT NULL,
  `Phonenumber` char(11) NOT NULL,
  `roleId` int(1) NOT NULL,
  `ImgFile` varchar(100) NOT NULL,
  `ImgFilePath` varchar(100) NOT NULL,
  `ImgFileType` varchar(50) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `NIC`, `EmailId`, `Gender`, `Dob`, `Department`, `designation`, `DateofAppointment`, `Address`, `City`, `Phonenumber`, `roleId`, `ImgFile`, `ImgFilePath`, `ImgFileType`, `RegDate`) VALUES
(5, 'Emp111', '1111', '1111', '11@gmail.com', 'Male', '1962-06-14', 'HR001', '1111', '15 May, 2013', '1111', '', '1111', 5, '', '', '', '2020-05-19 03:30:16'),
(3, 'aaa', 'aaa', '123', '1112@gmail.com', 'Female', '10 May, 2006', 'IT001', '1111', '0000-00-00', 'aaa', '', '12345678', 5, '', '', '', '2020-05-18 08:01:39'),
(4, 'EMP123', 'MayaNelum', '1234', 'xx@gmail.com', 'Female', '2006-02-08', 'HR001', 'ICTA', '0000-00-00', 'Matale', '', '1234', 7, 'Desert.jpg', 'assets/profile_images/Desert.jpg', 'image/jpeg', '2020-05-18 08:04:36'),
(1, 'EMP10806121', 'Johnny', '12345678', '12345678@gmail.com', 'Male', '13 May, 1992', 'HR001', 'ICTA', '0000-00-00', 'N NEPO', '', '9857555555', 8, 'Chrysanthemum.jpg', 'assets/profile_images/Chrysanthemum.jpg', 'image/jpeg', '2017-11-10 11:29:59'),
(2, 'DEMP2132', 'James', '12345678910', '12345678910', 'Male', '10 May, 2006', 'IT001', '', '0000-00-00', 'N NEPO', '', '8587944255', 1, '', '', '', '2017-11-10 13:40:02'),
(6, 'xxx', 'xxx', '222', '22@gmail.com', 'Female', '10 May, 2006', 'IT001', '222', '0000-00-00', 'xxxx', '', '2222', 5, '', '', '', '2020-05-19 04:35:28'),
(7, 'Emp456', 'nimal@gmail.com', '789456', 'nimal@gmail.com', 'Male', '1962-06-14', 'HR001', 'MA', '2011-06-09', 'xxxxxffff', 'Matale', '7894561', 6, '', '', '', '2020-05-22 07:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `tblleaves`
--

CREATE TABLE `tblleaves` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(110) NOT NULL,
  `ToDate` varchar(120) NOT NULL,
  `FromDate` varchar(120) NOT NULL,
  `Description` mediumtext NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `AdminRemark` mediumtext,
  `AdminRemarkDate` varchar(120) DEFAULT NULL,
  `Status` int(1) NOT NULL,
  `IsRead` int(1) NOT NULL,
  `NIC` bigint(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleaves`
--

INSERT INTO `tblleaves` (`id`, `LeaveType`, `ToDate`, `FromDate`, `Description`, `PostingDate`, `AdminRemark`, `AdminRemarkDate`, `Status`, `IsRead`, `NIC`) VALUES
(7, 'Casual Leave', '30/11/2017', '29/10/2017', 'test description test descriptiontest descriptiontest descriptiontest descriptiontest descriptiontest descriptiontest description', '2017-11-19 13:11:21', 'Lorem Ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts and visual mockups.\r\n', '2017-12-02 23:26:27 ', 2, 1, 12345678),
(8, 'Medical Leave test', '21/10/2017', '25/10/2017', 'test description test descriptiontest descriptiontest descriptiontest descriptiontest descriptiontest descriptiontest description', '2017-11-20 11:14:14', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '2017-12-02 23:24:39 ', 1, 1, 12345678),
(9, 'Medical Leave test', '08/12/2017', '12/12/2017', 'Lorem Ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts and visual mockups.\r\n', '2017-12-02 18:26:01', NULL, NULL, 0, 1, 12345678910),
(10, 'Restricted Holiday(RH)', '25/12/2017', '25/12/2017', 'Lorem Ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts and visual mockups.', '2017-12-03 08:29:07', 'Lorem Ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts and visual mockups.', '2017-12-03 14:06:12 ', 1, 1, 12345678),
(11, 'Casual Leave', '2020/05/19', '2020/05/20', ' dddddd', '2020-05-18 06:30:10', NULL, NULL, 0, 1, 12345678),
(12, 'Casual Leave', '2020/05/19', '2020/05/20', 'xxxxx', '2020-05-20 04:53:22', NULL, NULL, 0, 1, 1234),
(13, 'Medical Leave test', '2020/05/19', '2020/05/22', 'zzz', '2020-05-20 04:54:24', NULL, NULL, 0, 1, 1234),
(14, 'Medical Leave test', '2020-05-26', '2020-05-26', 'cccc', '2020-05-21 09:39:44', 'NOT APPROVEd', '2020-05-22 10:54:44 ', 2, 1, 1234);

-- --------------------------------------------------------

--
-- Table structure for table `tblleavetype`
--

CREATE TABLE `tblleavetype` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(200) DEFAULT NULL,
  `Description` mediumtext,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleavetype`
--

INSERT INTO `tblleavetype` (`id`, `LeaveType`, `Description`, `CreationDate`) VALUES
(1, 'Casual Leave', 'Casual Leave ', '2017-11-01 12:07:56'),
(2, 'Medical Leave test', 'Medical Leave  test', '2017-11-06 13:16:09'),
(3, 'Restricted Holiday(RH)', 'Restricted Holiday(RH)', '2017-11-06 13:16:38');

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
(1, 3, 1, 2),
(3, 5, 1, 2),
(4, 5, 2, 1),
(123, 5, 7, 2),
(222, 5, 7, 2),
(1111, 5, 7, 2),
(1234, 7, 7, 2),
(1234, 7, 7, 3),
(12345678, 8, 8, 1),
(12345678910, 1, 7, 1);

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
(7, 9, 1, 'Mail Management Operator'),
(4, 8, 2, 'Store Items Request'),
(8, 9, 2, 'Mail Distribution'),
(5, 7, 3, 'Leave System Operator');

-- --------------------------------------------------------

--
-- Table structure for table `tblrole`
--

CREATE TABLE `tblrole` (
  `roleId` int(11) NOT NULL,
  `roleName` varchar(100) NOT NULL,
  `roleDesc` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`roleId`, `roleName`, `roleDesc`) VALUES
(1, 'Senior Level1', 'District Secretary'),
(2, 'Senior Level2', 'Additional DS/Additional DS(Land)/Chef Internal Auditor/Distrct Eng/Director(Planning)'),
(3, 'Senior Level3', 'Assistant DS/Assistant Director(planning)/Assistant Director(Super grade)'),
(4, 'Tertiary Level1', 'Administrative Officer(AO)'),
(5, 'Tertiary level2', 'Government Translator(S/E)/Government Translator(S/T)/ICT Officer'),
(6, 'Secondary', 'Secondary Officers'),
(7, 'Leave Officer', 'Leave Management System Operator'),
(8, 'Store Keeper', 'Store Keeper'),
(9, 'Record Room', 'Record Room Management System Operator'),
(10, 'Mail', 'Mail Management System Operator'),
(12, 'CC', 'Chef Clark'),
(13, 'Primary', 'Driver/Electrical technician/OES/OES(Departmental)/Circuit Keeper');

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
-- Indexes for table `tblleaves`
--
ALTER TABLE `tblleaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `UserEmail` (`NIC`);

--
-- Indexes for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblleaves`
--
ALTER TABLE `tblleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
