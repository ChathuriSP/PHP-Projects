-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2020 at 05:08 AM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'VMSadmin', '202cb962ac59075b964b07152d234b70', '2020-07-13 05:22:45');

-- --------------------------------------------------------

--
-- Table structure for table `files_file`
--

CREATE TABLE `files_file` (
  `id` int(11) NOT NULL,
  `sub_id` varchar(5) COLLATE utf8_bin NOT NULL,
  `file_no` varchar(25) COLLATE utf8_bin NOT NULL,
  `emp_no` varchar(10) COLLATE utf8_bin NOT NULL,
  `sent_status` varchar(11) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `files_file`
--

INSERT INTO `files_file` (`id`, `sub_id`, `file_no`, `emp_no`, `sent_status`) VALUES
(1, '7', '1/3/10/12', '25', '1'),
(2, '7', '1/3/10/13', '25', '100'),
(5, '7', '1/3/10/14', '25', '134'),
(3, '7', '1/3/10/3', '25', '0');

-- --------------------------------------------------------

--
-- Table structure for table `inv_catagory`
--

CREATE TABLE `inv_catagory` (
  `catid` int(11) NOT NULL,
  `cat_name` char(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_item`
--

CREATE TABLE `inv_item` (
  `itemid` int(11) NOT NULL,
  `item_name` varchar(50) NOT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `serialno` varchar(50) DEFAULT NULL,
  `rdate` date NOT NULL,
  `location` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `warranty` date DEFAULT NULL,
  `catid` int(11) NOT NULL,
  `empid` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_repair`
--

CREATE TABLE `inv_repair` (
  `rid` int(11) NOT NULL,
  `fault` varchar(200) NOT NULL DEFAULT '0',
  `reqdate` date NOT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `comdate` date DEFAULT NULL,
  `solution` varchar(200) DEFAULT NULL,
  `itemid` int(11) NOT NULL,
  `empid` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_rep_item`
--

CREATE TABLE `inv_rep_item` (
  `repitemid` int(11) NOT NULL,
  `repItemName` varchar(50) NOT NULL DEFAULT '0',
  `itemcost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `repid` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_sub_item`
--

CREATE TABLE `inv_sub_item` (
  `subitemid` int(11) NOT NULL,
  `subitemname` varchar(50) NOT NULL DEFAULT '0',
  `itemid` int(11) NOT NULL DEFAULT 0,
  `catid` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_supplier`
--

CREATE TABLE `inv_supplier` (
  `supid` int(11) NOT NULL,
  `supName` varchar(50) NOT NULL,
  `supAddress` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `mobile` char(10) DEFAULT NULL,
  `landphone` char(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `inv_supply`
--

CREATE TABLE `inv_supply` (
  `supid` int(11) NOT NULL,
  `itemid` int(11) NOT NULL,
  `recdate` date NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `EmpId`, `userName`, `Password`, `roleId`, `RegDate`) VALUES
(227, '8', ' 743242319V', '5f24bbf3fc1655a16af098d1454046d4', 2, '2020-09-17 09:34:36'),
(24, '1', '0000v', '202cb962ac59075b964b07152d234b70', 1, '2020-07-09 09:13:56'),
(25, '4', '196228101529', '4051d7ee74d16c7d0dda744b3a30dd1b', 11, '2020-09-17 07:58:18'),
(35, '261', '196854903110', '680f8333b13f582849d156dfe5de2594', 6, '2020-09-17 08:48:02'),
(27, '15', '197183003087', '25373b3f832f6af48bb59492cb290029', 4, '2020-09-17 08:08:10'),
(28, '287', '197205703326', '81d8a36d0697cc5cebc10b6b8c181713', 13, '2020-09-17 08:09:18'),
(34, '75', '197265801860', 'a19129f0d24a8660e7a5c24a5bff4ded', 6, '2020-09-17 08:47:49'),
(31, '68', '197266500187', '5248306883ef73a3389b06e5959f0467', 6, '2020-09-17 08:40:41'),
(32, '269', '197366802001', 'ab3eb1b81ab9959d89ff7b6c98a7b524', 6, '2020-09-17 08:45:20'),
(33, '40', '197456702477', 'b45090b22bbf10032ad4a39505299cfa', 6, '2020-09-17 08:47:30'),
(36, '2', '197601502501', '5f99ad3b5f60fa21ff7b03d2cae19c4e', 2, '2020-09-17 08:50:01'),
(37, '301', '197602703449', '132c83185642833f70a5fc5ee20b7778', 13, '2020-09-17 08:50:15'),
(38, '71', '197732003148', '24579982cadbd2b83296a274185c1386', 8, '2020-09-17 08:50:37'),
(39, '60', '198000310032', 'cedf3003abf666947c23ead1012957b4', 13, '2020-09-17 08:51:16'),
(46, '111', '198163700906', '6e17512b3bd024bea09ad6a7d73941b6', 6, '2020-09-17 08:56:26'),
(52, '165', '198274003458', 'c2139b15534364758d31fedabb8096fd', 6, '2020-09-17 08:57:39'),
(55, '105', '198405801292', '803253afe9233688e815bea9c785d9af', 6, '2020-09-17 08:58:05'),
(65, '11', '199174000806', '13ed2392ae2d6350055d1fafcf8c9bd1', 3, '2020-09-17 08:59:03'),
(69, '216', '199855700086', 'fcff81f496385de4d8018cec23900fc2', 13, '2020-09-17 08:59:34'),
(75, '66', '603241703V', '3d8ef66781086f7a0a71427d82d7ae48', 6, '2020-09-17 09:00:26'),
(80, '202', '611180810v', '5590d30eb34ad236e5749aaf8cb01553', 3, '2020-09-17 09:00:53'),
(228, '21', '617072998V', 'a5b3419c4235d547f0667db2fa16c7ed', 12, '2020-09-17 09:40:25'),
(83, '267', '623283275V', 'b9d0dc487671c11eb7cfb388c6aa5d1f', 6, '2020-09-17 09:01:12'),
(92, '19', '625911753V', '8df29e3fa6c116b13ff1c5cf5265dc37', 6, '2020-09-17 09:02:50'),
(101, '58', '628011460V', '0696077eaead7395e7ca6921fc5efd29', 6, '2020-09-17 09:04:25'),
(102, '279', '630582830V', 'fe4852eedfa65b21d73af585a15b2bff', 6, '2020-09-17 09:04:36'),
(105, '300', '632932103V', '1c6bf495e24295f5149b332c52ac80cf', 6, '2020-09-17 09:04:47'),
(118, '264', '640323876V', 'e5d575a0d07acb73ad9695a845ae9def', 6, '2020-09-17 09:06:19'),
(120, '52', '640583347 V', '58335f1f41ab16b4ddc4cbc48e0557bc', 13, '2020-09-17 09:06:28'),
(147, '69', '641471364V', '1ee53af4ff760acb85abcba8c3cf0dbc', 6, '2020-09-17 09:12:40'),
(149, '293', '642072129V', 'b22305154575684c800566b45ac68bc2', 13, '2020-09-17 09:12:47'),
(151, '99', '648401418V', '93c14340c561d523cf352b4666b202ae', 6, '2020-09-17 09:13:00'),
(152, '282', '648612770V', '873834a41e674e3781667c8cce5037bb', 6, '2020-09-17 09:13:11'),
(154, '53', '651774080v', '22d15b6d02753f2e30271fae52b3461f', 13, '2020-09-17 09:13:19'),
(158, '246', '658321528V', 'd0cf00bcaa128d144fab6c09c1530eda', 6, '2020-09-17 09:13:48'),
(161, '235', '665060390V', '5ab7210b9d78f0b105326f931330b5bc', 6, '2020-09-17 09:14:02'),
(169, '289', '667530660V', '010d6d2d131f2e1676363023c5263552', 3, '2020-09-17 09:14:48'),
(172, '94', '672640938V', 'dfb6dbbe0cf4183c7b0556c1566f6dad', 3, '2020-09-17 09:15:01'),
(180, '178', '672820847V', '10e908486395f6b63719f5f086b39937', 3, '2020-09-17 09:19:24'),
(184, '285', '675010285V', 'b3fadc6229ad564aca3b9c95580e25d8', 6, '2020-09-17 09:20:04'),
(229, '77', '677102233V', '7b0037a82a8653f61576fc73154a9535', 6, '2020-09-17 09:46:47'),
(45, '237', '677690364V', '4a73fd4a27b0a3af735426b33dd8bb4c', 6, '2020-09-17 08:56:19'),
(47, '353', '677858080V', '3117321802eb2adae68455a5e56c11f6', 6, '2020-09-17 08:56:31'),
(51, '201', '678162639v', '4e3d15b1a3ce71f6e0de29f82c835d7c', 2, '2020-09-17 08:57:35'),
(53, '319', '680623864V', 'ed393f974acdf5427360ed42a80f872f', 6, '2020-09-17 08:57:53'),
(56, '148', '680970270 V', 'eb59e22a5abd0d4621ad72bc5460840a', 13, '2020-09-17 08:58:05'),
(59, '6', '683140619V', '86b3d1fb04c66a1e211b34e3ad4f2308', 2, '2020-09-17 08:58:26'),
(60, '268', '685584255V', '423019924232ad0258f6aca013cdb16c', 6, '2020-09-17 08:58:35'),
(62, '247', '686230031V', '592ceafbb1e647055eda59a02c6a417c', 6, '2020-09-17 08:58:43'),
(64, '32', '687131231V', 'ec7f79a6dd3376ae3ebc1a1e8c82a310', 6, '2020-09-17 08:58:57'),
(66, '143', '688001242V', '4f51423ffd0010dfb1bd6898e99a99c1', 6, '2020-09-17 08:59:08'),
(71, '34', '691932796V', '9ee17f0ae7fcce81140d5a4624650522', 6, '2020-09-17 08:59:49'),
(72, '85', '692981090V', 'c88f90df650a1973d9b4d1ffc48d91fd', 6, '2020-09-17 09:00:00'),
(74, '54', '701381378V', '5e13fddb063b92111edee631fb04620f', 6, '2020-09-17 09:00:14'),
(76, '115', '702190223V', 'b0792aacd1125010ef0886b7401b7a81', 6, '2020-09-17 09:00:31'),
(79, '116', '705070156V', 'b871145608f94d13e062c7c01dd28f5e', 3, '2020-09-17 09:00:50'),
(81, '43', '706052437v', 'd6253e3e7607c767edb559b1d829aeb4', 6, '2020-09-17 09:00:59'),
(84, '320', '712810335V', '8572b2eec51fd0d6b16e52a0744badcf', 6, '2020-09-17 09:01:14'),
(85, '321', '715211602v', 'af51b061a9797a12a5d451ac4124794a', 6, '2020-09-17 09:01:29'),
(87, '103', '718090679V', '75f29dca4222727e2f925e6c0b1a653d', 6, '2020-09-17 09:01:42'),
(88, '65', '7226033701V', 'b995fd7c5efccf10ccd4496ea928d234', 6, '2020-09-17 09:02:01'),
(30, '129', '725983581V', 'd757b26f49fd9b223c6b91d44875e10e', 10, '2020-09-17 08:33:40'),
(90, '78', '727071768V', '05a0ef8182b74f93733d77c400766950', 6, '2020-09-17 09:02:16'),
(91, '270', '727200460V', '89ff5818f06fd4ad60e3184926a08c64', 6, '2020-09-17 09:02:40'),
(94, '294', '727240250V', '151f190315e30342629ec7ed39d92f6e', 6, '2020-09-17 09:03:03'),
(95, '107', '727321950 V', 'c115d6d8f29aed4398dffc097361e620', 6, '2020-09-17 09:03:10'),
(96, '299', '728611928V', 'c55fb5b935a7fbf019e9dc83535fe127', 6, '2020-09-17 09:03:17'),
(97, '272', '730231555V', '771bc9821f0df4d8a3100470be1c3782', 6, '2020-09-17 09:03:41'),
(98, '288', '731152870V', '049346dad6e3285c275cafd78e66d176', 6, '2020-09-17 09:04:05'),
(99, '281', '731233225V', '65bc289379b67c3fe39304b302c9c5ee', 6, '2020-09-17 09:04:10'),
(104, '323', '731251584v', '1d6841cd442e6da74ad03c5284f23019', 13, '2020-09-17 09:04:47'),
(106, '108', '733353058 V', 'a914b0c00b97760de9fa933160f20957', 6, '2020-09-17 09:04:51'),
(108, '91', '736841860', '0923bc0d38f034874458b4f440c45c87', 6, '2020-09-17 09:04:58'),
(110, '100', '737761150V', 'f82d15e2feb7d75a0ed65aa927f94ce8', 6, '2020-09-17 09:05:05'),
(111, '80', '737991156V ', '41ed60b85c42f14fda069ec7a3c3b5ee', 6, '2020-09-17 09:05:11'),
(112, '47', '738260880V', 'ac2cbaff86525cf2ae08622379dcc1cf', 6, '2020-09-17 09:05:34'),
(113, '273', '741120550V', '1922cc4f24d0b5c8b64bf96944f1f304', 6, '2020-09-17 09:05:41'),
(114, '303', '743051556V', '79879e8b2f62be5a33eb391507a54587', 6, '2020-09-17 09:05:56'),
(115, '232', '743423992V', 'a116198106ca5e708c55759f36f5ff85', 6, '2020-09-17 09:06:01'),
(117, '275', '743640683V', '6dd9979375a30b02c4e2bdb26c600a8b', 6, '2020-09-17 09:06:09'),
(121, '277', '745501915V', 'eb6c679b3e861e50bfd28c0358f18f96', 6, '2020-09-17 09:07:36'),
(122, '295', '746372213V', '981560fd78eb48451b854fcb5442e4ed', 6, '2020-09-17 09:07:42'),
(123, '42', '747162360v', 'cf9eeb092f5fb9ad994dbe45df76fda7', 6, '2020-09-17 09:07:58'),
(215, '182', '751080514v', 'cf433e673130ee59fb4242eba7acfecc', 6, '2020-09-17 09:29:46'),
(124, '95', '752073465V', '57b8af560d144b3a5b8e912bd0d3b03d', 6, '2020-09-17 09:10:15'),
(125, '326', '755161560V', '018ca7c3820214ac8137ba25703c6624', 6, '2020-09-17 09:10:25'),
(126, '55', '760591750v', 'f426a30480a14fe2e9bd6528f45817ef', 13, '2020-09-17 09:10:29'),
(127, '179', '762340577V', '428c75a131887e612253cf3f78d075ea', 6, '2020-09-17 09:10:36'),
(128, '238', '765562058V', '337346c61e494cb15a20d12714143b62', 6, '2020-09-17 09:10:41'),
(129, '307', '765790336V', '1f3cc89daf6e3c7179749460013f75fb', 6, '2020-09-17 09:10:49'),
(133, '276', '766622437V', 'ad1c02a815599076fae0a52ed943507a', 6, '2020-09-17 09:11:39'),
(135, '25', '767101988V', '0823fcec4e28207469be17f349fc0c9e', 5, '2020-09-17 09:11:52'),
(136, '120', '767680325V', '588a691d86ef8b81904845960c279735', 6, '2020-09-17 09:12:07'),
(138, '127', '767732759V', '361da2eaa96dbdf599ceb84e57a9919d', 6, '2020-09-17 09:12:11'),
(139, '203', '771791280', '7c52b71378d2a81010bbe8715dcf0202', 6, '2020-09-17 09:12:15'),
(141, '278', '772482183V', '988fe70d8aff8bcaf99e5eec171c6b63', 6, '2020-09-17 09:12:19'),
(142, '67', '773530959V', 'c8f7b510a119104acbf6fc59edb3031e', 6, '2020-09-17 09:12:23'),
(144, '79', '776101400V', '1c3a27fb9efc8f59e706e5220854f446', 6, '2020-09-17 09:12:29'),
(145, '133', '776822205V', '92436c481033ae7501b9bbf0f395f946', 6, '2020-09-17 09:12:33'),
(148, '24', '776893307V', 'f3dc4fb012892bd3ffe418b3d5e05407', 6, '2020-09-17 09:12:47'),
(157, '74', '778591871V', '1c5239af70f464451cefd176d99b39a3', 6, '2020-09-17 09:13:46'),
(160, '46', '778623226V', '838f5b157078c55b86c4e5e608ba462e', 6, '2020-09-17 09:14:01'),
(163, '123', '780194065 V', 'c679d8b8706da4c88a5b1f9de45c3f2a', 6, '2020-09-17 09:14:06'),
(164, '245', '785503511V', '27d6a366f2e196ce3bbeae5e4760411a', 6, '2020-09-17 09:14:10'),
(165, '274', '785723627V', 'e235a46f130069b685797664bc6576a1', 6, '2020-09-17 09:14:15'),
(167, '298', '790274865V', 'b1f4a41dad10bdf51fe15073bb15bab1', 13, '2020-09-17 09:14:19'),
(168, ' 7', '792974546V', '62f5c5c7fa57c2ec00d92bc2f1a74e17', 11, '2020-09-17 09:14:27'),
(226, '170', '795851208V', '08720c9201797788e9c05531c907ae5f', 6, '2020-09-17 09:32:19'),
(170, '231', '796470437V', 'a81b01782c24aa39447c3766acbcc0a8', 2, '2020-09-17 09:14:53'),
(175, '280', '796892641V', '5d8023e38757d05c5051eb0270ed1774', 6, '2020-09-17 09:16:22'),
(205, '35', '797242403V', '6bb35d5ac81f2678c71ffe8912525959', 6, '2020-09-17 09:28:27'),
(206, '61', '802392702v', '629980ccf77d71d0d19591b447cb5dd0', 13, '2020-09-17 09:28:31'),
(208, '139', '805223685V', 'ac497cea47aea8b991ecfb51e321ce12', 6, '2020-09-17 09:28:35'),
(209, '291', '806022934V', '68e41495abb3226100c413c7a774504f', 6, '2020-09-17 09:28:41'),
(210, '149', '806510343V', 'abe8308740554a689f820a4a55a7a013', 6, '2020-09-17 09:28:45'),
(211, '183', '807813374v', 'cdcd9140fb629bab018da7a396ce563d', 6, '2020-09-17 09:28:49'),
(218, '802', '813900130v', '24647e58e54f87477ea72d085a59fac4', 6, '2020-09-17 09:30:14'),
(225, '81', '815111494V', 'bea17522b9dd9068fd11867a3fb68052', 6, '2020-09-17 09:32:05'),
(224, '169', '815921313V', '107da623862e1772ee7ba355bd44a4e7', 6, '2020-09-17 09:31:48'),
(223, '284', '815932056V', '2daf014a37e62ba111e24ce8c12b83c9', 6, '2020-09-17 09:31:28'),
(222, '292', '816953189V', '1261c2d31c4972694585f0bb90ab8762', 6, '2020-09-17 09:31:13'),
(221, '359', '817560563V', 'ba0b11757d3fdf7dc10dcb3d60d0ba7d', 6, '2020-09-17 09:30:58'),
(220, '211', '817950329v', 'ead3812292037997ed44073c2521f9f1', 6, '2020-09-17 09:30:45'),
(219, '87', '820532260V', 'eb55bebf878950d616f321b0c7a6da8d', 6, '2020-09-17 09:30:32'),
(217, '97', '820591321v', 'ce0b453bee0af6afc23a68e3386afbcb', 13, '2020-09-17 09:30:09'),
(216, '432', '821341550v', 'c13746c25289b881a029f45c630720df', 13, '2020-09-17 09:29:58'),
(214, '146', '823531303V', 'daf9ff439c11f4551bd7247b4e2960de', 6, '2020-09-17 09:29:40'),
(193, '36', '825542523V', 'a9af634be33c6bae16838899adad7441', 13, '2020-09-17 09:24:37'),
(213, '193', '825582487V', '8c552be7b6256f94c0e365a977a34ea2', 6, '2020-09-17 09:29:12'),
(212, '26', '827442887V', '77748429eab595e4646abf61e5a0f490', 6, '2020-09-17 09:28:58'),
(207, '92', '828275127V', '11b2d10beaa5b79dc3d650cd40c4f2e5', 6, '2020-09-17 09:28:34'),
(204, '218', '830573372v', '5fa0532a4a8e821e1f006e00ffee9c7e', 13, '2020-09-17 09:28:18'),
(203, '297', '830762906V', '0f42e7a27126b50e2f4d2e6e6a8b3c5a', 6, '2020-09-17 09:27:44'),
(202, '318', '832774464V', 'dd514c202bf1a6a8c5587e5df293aab6', 6, '2020-09-17 09:27:26'),
(201, '296', '832960365V', '70c8a95933e3867a8c107959e14a352f', 6, '2020-09-17 09:27:04'),
(200, '271', '836762045V', 'ae2a55c87cf625ecbc528fc7871872ca', 6, '2020-09-17 09:26:47'),
(199, '45', '837443407V', '6ae09d0ffb5f96bb4372310ab8b82508', 6, '2020-09-17 09:26:24'),
(198, '145', '83760626V', '16b0bc83bf871cf988ae5e4d5f8d3243', 6, '2020-09-17 09:25:57'),
(197, '174', '838160565V', 'a93d1176b186bb2f9898abdf08e231c0', 6, '2020-09-17 09:25:46'),
(196, '454', '842392730v', 'cbcc740d29ff8e81cee500270bd2adb3', 6, '2020-09-17 09:25:28'),
(195, '208', '845292248v', 'ec7e44ba3b700cd50d96fc5234234ee2', 6, '2020-09-17 09:25:16'),
(194, '167', '845523606V', '82aaf043fbd2dd788cad216aaa362db9', 6, '2020-09-17 09:25:04'),
(192, '207', '847060492v', '0a501b5714adefd94fc69cbc54edce73', 6, '2020-09-17 09:24:25'),
(191, '209', '847751894V', 'b1f92a5e9c3083d49756c7618644f1d1', 6, '2020-09-17 09:24:14'),
(190, '112', '847843284V', 'e065509469000565fb47308074abb715', 6, '2020-09-17 09:24:02'),
(189, '290', '847982268V', '321f9b071f2214627a2e8eb6b960ee04', 6, '2020-09-17 09:23:41'),
(188, '386', '848362824v', '6b28e7d5a8a73c60517b1f53dc1fe2df', 6, '2020-09-17 09:23:11'),
(187, '206', '848422886v', '4bfb22f038d630da3a5179997afaeb0f', 6, '2020-09-17 09:22:56'),
(186, '440', '8515533981v', '8b038681882e297ad415dba6c8e84e43', 6, '2020-09-17 09:22:42'),
(185, '212', '851741316V', '20d56f6aaeb0bf834398406f9538bc94', 6, '2020-09-17 09:22:22'),
(183, '144', '852051582V', '08ca29595f53f056850eda42d4bc7492', 6, '2020-09-17 09:19:52'),
(182, '256', '853211354v', '3894f480b5713d444c53aeb0a4f65823', 6, '2020-09-17 09:19:37'),
(181, '166', '855110237V', '571428537e3ed47594630ac3a5b67948', 6, '2020-09-17 09:19:24'),
(179, '404', '856244040V', 'e4ae3f4923dfaa453c1fbb6319e4a716', 6, '2020-09-17 09:17:25'),
(178, '132', '856802728V', 'e5bf8a9bfc33a2f6dfc875692b19c5c1', 6, '2020-09-17 09:16:59'),
(177, '258', '857040449v', 'abbc7ce621e4054953d449aa61abc776', 6, '2020-09-17 09:16:40'),
(176, '109', '857531590 V', '394c3573f8dd94490c267e35c6d6c21c', 6, '2020-09-17 09:16:26'),
(29, '168', '858640032V', 'b8152d97b0cb91ca0c15f4c1e5af8f40', 7, '2020-09-17 08:12:53'),
(174, '118', '862683080V', '40f6ab0e7e64f66eb488c0c4de08a2c6', 6, '2020-09-17 09:15:37'),
(173, '147', '865170475V', '0bdb0bc26e7cff184254ca478a9e34cf', 6, '2020-09-17 09:15:18'),
(171, '33', '866091587V', '65af4edfab7520e419a5545360699f35', 6, '2020-09-17 09:14:57'),
(166, '376', '866462097 V', 'd227952d7feef0baf9997519bdb6c2cd', 6, '2020-09-17 09:14:19'),
(162, '119', '866563420V', 'ccedd4ee0005008eaf338c634119d086', 6, '2020-09-17 09:14:04'),
(159, '357', '867553569V', '824e183db9300eec8e75779496bd5baf', 6, '2020-09-17 09:13:53'),
(156, '406', '867563687 V ', 'f8c359b4f6131d051d0f62cf2e27e171', 6, '2020-09-17 09:13:42'),
(155, '447', '867651993v', '82b39896a53a35cb43c76dcbecc0f42f', 6, '2020-09-17 09:13:31'),
(153, '137', '872422765V', '8b18dddbdf647285248d9bd3e9237a41', 6, '2020-09-17 09:13:18'),
(150, '88', '873023210 V', '891fa794bdb1425547b5daa9c21359b6', 6, '2020-09-17 09:12:59'),
(146, '215', '873331632v', '2fe670b6cf60530403a50cb0c9792a38', 13, '2020-09-17 09:12:40'),
(143, '302', '875152467V', '10c02134f8c947c50b2ea5cd986cc117', 6, '2020-09-17 09:12:29'),
(140, '173', '876552892V', '3e576f50f8bb1b6252b482fc8f4379c2', 6, '2020-09-17 09:12:18'),
(137, '407', '876710544 V', '2adca799e4c03dbf4e21f40f80969237', 6, '2020-09-17 09:12:08'),
(57, '204', '876791714v', 'a2dbb461b3f2162bec14c120dd27159b', 6, '2020-09-17 08:58:18'),
(134, '743', '8824300472v', '49e69b8684d5e0c9ca2317c9ff091cb8', 6, '2020-09-17 09:11:43'),
(132, '234', '885071520V', '984dd661e4b332b9561a5c66af82eaec', 6, '2020-09-17 09:11:24'),
(131, '364', '885542859V', 'a49e140d7b9eec9a2d59cb7ce6472789', 6, '2020-09-17 09:11:11'),
(130, '409', '886491301V', 'f6c8624cfe6d9ad0394fea11670d7363', 6, '2020-09-17 09:10:50'),
(119, '520', '886980515v', '9a0d527b0361e753bc35868417d1a9ad', 6, '2020-09-17 09:06:23'),
(116, '82', '887823626V', '63946740ecb17b6c3475f55be3f7b4a1', 6, '2020-09-17 09:06:09'),
(109, '365', '895751260V', '899eac33d6d1ec551329ee4acf664879', 6, '2020-09-17 09:05:02'),
(107, '325', '897580357V', '3f33a4664cc2af74ab29052f0c10c923', 6, '2020-09-17 09:04:53'),
(103, '164', '898492206V', '00fe50cdd3964491808049c044f596b7', 6, '2020-09-17 09:04:43'),
(100, '362', '902030832v', '98d090629e2d1d7516a7a1066b40c63b', 6, '2020-09-17 09:04:10'),
(93, '369', '905713167v', 'd689322164e4b0ffc93dc559c5dc0986', 6, '2020-09-17 09:02:59'),
(26, '134', '905832166V', '2bd618f7873b482faed69a62f112d0ce', 13, '2020-09-17 08:07:37'),
(89, '366', '906562065 V ', '726b71a147fd2e05e8da410e676fbde3', 6, '2020-09-17 09:02:06'),
(86, '89', '907291359V', 'd300647f3a178245012be18e8bc9ea7a', 6, '2020-09-17 09:01:33'),
(82, '361', '907551431v', '4d96d8b717a99163972053cadcfcd505', 6, '2020-09-17 09:01:10'),
(78, '39', '908101570V', 'fb11a3ef08d28c616cde67c1561cc790', 6, '2020-09-17 09:00:45'),
(77, '367', '908151410v', 'e720fbf9205fe661ff116a0e6ee61040', 6, '2020-09-17 09:00:31'),
(73, '162', '908282582V', '2f306b1fddd97e56503889aa155c94f2', 6, '2020-09-17 09:00:11'),
(70, '854', '910711024v', '86d16c435315909854e2ce580c367542', 6, '2020-09-17 08:59:44'),
(68, '41', '910902857V', 'a8bb69d2ca79a8d3b509083ff3d22ffa', 6, '2020-09-17 08:59:29'),
(67, '314', '912973875v', '49dfd5f26995842fc54d1a1fb79299ad', 13, '2020-09-17 08:59:08'),
(63, '368', '91318339v', '65a9de9fd471c739aced24ad5d3a23ab', 6, '2020-09-17 08:58:49'),
(61, '76', '915092748V', '1e2497562ae2cf9cd100e4cbd1666eea', 6, '2020-09-17 08:58:35'),
(58, '356', '917002029v', '07a0d7883a75bf1c8a0f4f29eb600a6b', 6, '2020-09-17 08:58:21'),
(54, '172', '917392595V', 'b985759bcb2455e1ed56bb2e6302b0b9', 6, '2020-09-17 08:57:58'),
(50, '360', '918601414V', 'e1917140bb19518b2a3189f6c102d7eb', 6, '2020-09-17 08:57:31'),
(49, '217', '920020275v ', 'be905a8aea699fba44cf1d226debca5e', 13, '2020-09-17 08:57:06'),
(48, '853', '920380760v', '664416d2ffeffa28d7c1e1c725d83cbb', 6, '2020-09-17 08:56:51'),
(44, '327', '926930672V', '472d70a1b976ee30a5bddb0358d7afa8', 6, '2020-09-17 08:55:41'),
(43, '236', '937911025V', '35124ab5f94f56e380792e82575c64a9', 13, '2020-09-17 08:55:13'),
(42, '427', '938021007V ', '94363fb1314748c41dece16bd46ca471', 13, '2020-09-17 08:54:44'),
(41, '328', '948202875v', '0bf5648ca0cce16e86f621131f3b682d', 13, '2020-09-17 08:54:30'),
(40, '98', '951233099V', '29d07568a68790b817331b9fb74ae9ff', 13, '2020-09-17 08:54:03'),
(1, '', 'admin@wmsds', 'fb45f2c374d11cb6fb357ed20d773381', 1000, '2020-05-29 08:40:20');

-- --------------------------------------------------------

--
-- Table structure for table `postal_address`
--

CREATE TABLE `postal_address` (
  `id` int(11) NOT NULL,
  `address` varchar(150) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `postal_address`
--

INSERT INTO `postal_address` (`id`, `address`) VALUES
(1, 'test'),
(2, 'Matale'),
(3, 'test12');

-- --------------------------------------------------------

--
-- Table structure for table `postal_letter_details`
--

CREATE TABLE `postal_letter_details` (
  `id` int(11) NOT NULL,
  `l_date` date NOT NULL,
  `l_reg_no` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `l_my_no` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `receive_type` varchar(15) NOT NULL,
  `l_recieve_date` date NOT NULL,
  `l_topic` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `l_from` varchar(250) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `division` varchar(15) NOT NULL,
  `subject` varchar(15) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `isRead` int(11) NOT NULL,
  `action_file` varchar(100) NOT NULL,
  `tempory_action` varchar(500) NOT NULL,
  `action_taken` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `order_action` varchar(500) DEFAULT NULL,
  `important` varchar(10) DEFAULT NULL,
  `l_file` varchar(200) DEFAULT NULL,
  `l_file_path` varchar(200) DEFAULT NULL,
  `l_file_type` varchar(50) DEFAULT NULL,
  `created_date` date NOT NULL,
  `created_id` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `postal_letter_details`
--

INSERT INTO `postal_letter_details` (`id`, `l_date`, `l_reg_no`, `l_my_no`, `receive_type`, `l_recieve_date`, `l_topic`, `l_from`, `division`, `subject`, `isRead`, `action_file`, `tempory_action`, `action_taken`, `order_action`, `important`, `l_file`, `l_file_path`, `l_file_type`, `created_date`, `created_id`) VALUES
(1, '2020-07-02', '123/1', '11/11', '', '2020-07-07', 'test', 'යටවත්ත', 'AC002', NULL, 0, '', '', NULL, NULL, NULL, 'Koala.jpg', 'Letters/Koala.jpg', 'image/jpeg', '2020-07-07', '1111v'),
(2, '2020-07-08', '123/1', '11/11', '', '2020-07-01', 'test', 'යටවත්ත', 'AD001', '9', 2, '', 'test temporary 2020-07-10', NULL, NULL, NULL, 'Lighthouse.jpg', 'Letters/Lighthouse.jpg', 'image/jpeg', '2020-07-08', '1111v'),
(4, '2020-07-09', NULL, '111/ff', '', '2020-07-07', 'vcvxcvxcvxcv', 'dgsg', '', '1', 2, '', '', NULL, NULL, NULL, 'prospectus.pdf', 'Letters/prospectus.pdf', 'application/pdf', '2020-07-08', '1111v'),
(5, '2020-07-08', 'R1234', 'VV/12/05', '', '2020-07-09', 'Test Invoice', 'Home Affairs Ministry', 'AD001', '9', 1, 'file/10/12/9', 'test temporary', 'Letter Sent', NULL, NULL, 'Doc1.docx', 'Letters/Doc1.docx', 'application/vnd.openxmlformats-officedocument.word', '2020-07-09', '1111V'),
(6, '2020-07-10', 'R3214', '1/13/04', '', '2020-07-13', 'පරිගණක පුහුණු ව සඳහා ඉල්ලීම', 'සමන් පෙරේරා', 'TR004', '12', 1, '', '', 'පුහුණුව සඳහා 2020.11.10 දින සිට කැදවන ලදි.', 'test-Nishantha Karunathilaka', NULL, 'scan4440001 (1).pdf', 'Letters/scan4440001 (1).pdf', 'application/pdf', '2020-07-13', '1111V'),
(7, '2020-07-08', 'R446', '1/13/04', '', '2020-07-13', 'මාරුවීමක් ', 'සමන් පෙරේරා', 'TR004', '13', 1, '', '', 'එහඑහඑහ', 'dgsfgf-Nishantha Karunathilaka', NULL, 'scan4440001 (1).pdf', 'Letters/scan4440001 (1).pdf', 'application/pdf', '2020-07-13', '1111V'),
(8, '2020-07-14', '123/1', '11/11', '', '2020-07-14', 'test', 'යටවත්ත', 'AD001', NULL, 0, '', '', NULL, NULL, NULL, '', 'Letters/', '', '2020-07-31', '1111v'),
(9, '2020-07-10', '111', '11/11', '', '2020-07-21', 'test', 'dgsg', 'TR004', NULL, 0, '', '', NULL, NULL, NULL, '', 'Letters/', '', '2020-07-31', '1111v'),
(10, '2020-07-09', '111', '41gv', '', '2020-07-21', '‍ෛ', 'dgsg', 'TR004', NULL, 0, '', '', NULL, NULL, NULL, '1595397928_fr-sinhala.pdf', 'Letters/1595397928_fr-sinhala.pdf', '', '2020-07-31', '1111v'),
(11, '2020-08-19', 'o', '', '', '2020-12-23', '', 'Matale', '', NULL, 0, '', '', NULL, 'sasd', NULL, '', 'Letters/', '', '2020-08-20', '1111v'),
(12, '2020-08-18', '', 'xx/dd', 'Normal', '2020-08-20', 'test1', 'Matale', 'AD001', NULL, 0, '', '', NULL, 'sdasda.-.Nishantha Karunathilaka', 'important', '1.jpg', 'Letters/1.jpg', 'image/jpeg', '2020-08-20', '1111v'),
(13, '2020-08-20', '', 'cc/ff/12', 'Fax', '2020-08-20', 'test12', 'test12', 'AD001', NULL, 0, '', '', NULL, NULL, '', '4.jpg', 'Letters/4.jpg', 'image/jpeg', '2020-08-20', '1111v');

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
(1, 'Admin', 'ADMIN', 'AD001', '2020-05-29 09:47:46'),
(2, 'Account Division', 'ACC', 'AC002', '2020-05-29 09:48:06'),
(3, 'Planning Division', 'PLAN', 'PL003', '2020-05-29 09:48:24'),
(4, 'Training  Division', 'TRAINNING', 'TR004', '2020-05-29 09:49:26'),
(7, 'Land Divison', 'Land', 'LA006', '2020-06-12 09:51:31'),
(8, 'Samurdhi', 'Samurdhi', 'SA007', '2020-06-18 06:39:01'),
(9, 'Agriculture Divition ', 'AGRI', 'AG008', '2020-08-28 08:52:55'),
(10, 'Development Division', 'DEVELOPMENT', 'DE009', '2020-08-28 08:55:12'),
(11, 'Engineering Division', 'ENGINEERING', 'ENG010', '2020-08-28 08:57:53'),
(12, 'Consumer Affairs Authority', 'CAA', 'CO011', '2020-08-28 09:00:52'),
(13, 'Information Technology Unit', 'IT', 'IT012', '2020-08-28 09:03:06'),
(14, 'Small Enterprises Development Division ', 'SEDD', 'SM013', '2020-08-28 09:04:03'),
(15, 'Job center', 'JC', 'JO014', '2020-08-28 09:25:49');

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
  `Gender` varchar(100) NOT NULL,
  `Dob` date NOT NULL,
  `Department` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `designation` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `DateofAppointment` date NOT NULL,
  `Address` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `City` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `Phonenumber` varchar(15) NOT NULL,
  `roleId` int(1) NOT NULL,
  `supervise` varchar(15) NOT NULL,
  `ImgFile` varchar(100) NOT NULL,
  `ImgFilePath` varchar(100) NOT NULL,
  `ImgFileType` varchar(50) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `NIC`, `EmailId`, `Gender`, `Dob`, `Department`, `designation`, `DateofAppointment`, `Address`, `City`, `Phonenumber`, `roleId`, `supervise`, `ImgFile`, `ImgFilePath`, `ImgFileType`, `RegDate`) VALUES
(637, '8', 'I D P WIJETHILAKA', ' 743242319V', 'ishan_wijethilake@yahoo.com', 'Male', '0000-00-00', 'LA006', 'Additional District Secretary (Land)', '0000-00-00', 'Matale', 'Matale', '0714471119', 2, '1', '', '', '', '2020-09-17 09:34:36'),
(23, '1', 'S.M.G.K.Perera', '0000v', 'test@gmail.com', 'Male', '2020-07-22', '', 'District Secretary', '2020-07-15', 'Matale', 'Matale', '123', 1, '0', '', '', '', '2020-07-09 09:13:56'),
(471, '4', 'S.K.Thilakarathna', '196228101529', 'sisiramatale@gmail.com', ' Male', '1962-10-07', 'AC002', 'Chief Accountant', '1985-12-16', 'No.191/1-A, Kotuwegedara, Matale.', NULL, '710980878', 11, '1', '', '', '', '2020-09-03 05:52:36'),
(536, '261', 'Mrs.R.W.M.O.W.A.K.RATHNADIWAKARA', '196854903110', 'samurdhimatale@gmail.com', '1994-09-20 12:00:00 AM', '1968-02-18', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-09-20', '', NULL, '717787062', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(81, '134', 'A Rifaza', '197085600979', 'arifaza12@gmail.com', 'Female', '1970-12-21', 'ENG010', 'MANAGEMENT SERVISE OFFICER', '1991-03-18', 'No.184/B/1 Raitalawela, Ukuwela', NULL, '778576781', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(309, '15', 'MRS .HUNUKUBURA', '197183003087', 'Shiromihunukubura @ gmail.com ', 'Female', '1971-11-25', 'AD001', 'Administrative Officer ', '1993-09-10', 'No 845/ B , Aluviharaya, Matale ', NULL, '714471329', 4, '11', '', '', '', '2020-09-03 05:30:52'),
(624, '287', 'N.H.L.SENADEERA WILFRAD', '197205703326', 'samurdhimatale@gmail.com', 'Male', '1972-02-26', 'SA007', 'DRIVER', '2014-10-24', '', NULL, '714780505', 13, '231', '', '', '', '2020-09-08 07:39:43'),
(291, '75', 'P.G.Y.S.KUMARILATHA', '197265801860', 'kumarilathayamuna@gmail.com', 'Female', '1972-06-06', 'DE009', 'ELDER RIGHT PROMOTION ASSISTANT', '2005-10-18', '47-2,IHALAMULLA,ANKUMBURA', NULL, '717451583', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(510, '68', 'T.G.D.N Ekanayaka', '197266500187', 'nilanthiekanayaka@gmail.com', 'Female', '1972-06-13', 'JO014', 'Project Officer', '1999-05-16', 'Nimalamariya mawatha,Busaranapitiya,wasalakootte', NULL, '778108944', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(535, '269', 'Mrs A.G.S.W.KUMARI', '197366802001', 'wkrathnayaka73@gmial.com', '2000-08-01 12:00:00 AM', '1973-06-16', 'SA007', 'DISTRICT OFFICE MANAGER', '2000-08-01', '', NULL, '713683285', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(478, '40', 'B.G.N.Thushari', '197456702477', 'nilminithushari74@gmail.com', 'Female', '1974-03-07', 'AC002', 'Management Service Assistant', '1996-09-16', '51/2,sapuwatta,palapathwala.', NULL, '714427343', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(330, '2', 'MR. N.KARUNATHILAKA', '197601502501', '', 'Male', '1976-01-15', 'AD001', 'AD, GA. Admin ', '0000-00-00', '114/1 Raithalawela, Ukuwela', NULL, '703554943', 2, '1', '', '', '', '2020-09-03 05:31:30'),
(626, '301', 'W.M.U.LWERASEKARA', '197602703449', NULL, 'Male', '1976-01-28', 'SA007', 'DRIVER', '2017-08-10', '', NULL, '775670385', 13, '231', '', '', '', '2020-09-08 07:40:58'),
(490, '71', 'K.D.G.A Karunathilalake', '197732003148', NULL, 'Male', '1977-11-15', 'AC002', 'Management service Assistant ', '2000-09-05', 'no 12, mc road,matale', NULL, '7103266891', 8, '19', '', '', '', '2020-09-03 05:52:36'),
(489, '60', 'M.Rajan', '198000310032', NULL, 'Male', '1980-08-03', 'AC002', 'OEA', '2007-08-30', 'No.30/14,MC Rd,Matale.', NULL, '775137969', 13, '19', '', '', '', '2020-09-03 05:52:36'),
(522, '111', 'Mrs.K.W.S.G.Fonseka ', '198163700906', 'shayamali26@gmail.com', 'Female', '1981-05-16', 'SM013', 'Entreprenureship Development Training Officer', '2013-03-24', '125/B, 16/10, Kuriwela , Ukuwela .', NULL, '714804898', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(474, '165', 'P.P.G.K.S.S.Chinthika', '198274003458', 'ksschinthika@gmail.com', 'Female', '1982-08-27', 'AC002', 'Management Service Assistant', '2004-12-02', '465/42,Highway park,Palapathwala', NULL, '761492633', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(481, '105', 'M.Dhanaraj', '198405801292', NULL, 'Male', '1984-02-27', 'AC002', ' Management Service Assistant', '2011-04-11', '124,Dikkiriya Rd,Aluwihare,Matale.', NULL, '719620627', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(308, '11', 'MISS.W.M.P.S.WIJESOORIYA', '199174000806', 'Wmprathibha1991@ gmail.com ', 'Female', '1991-08-24', 'AD001', 'Assistant  district secretary', '2019-03-05', '68/A , Gannoruwa, peradeniya', NULL, '701526876', 3, '2', '', '', '', '2020-09-03 05:30:52'),
(74, '216', 'Sulochana Samarasigha', '199855700086', '', 'Female', '0000-00-00', 'AG008', 'Office Employees Service (Temporary Attachment Up To 2020.09.23)', '0000-00-00', '158/1 Aluwihare, Matale', NULL, '711537183', 13, '201', '', '', '', '2020-08-28 10:18:12'),
(504, '66', 'S.M.T De Alwis', '603241703V', 'smthissaalwis@gmail.com', 'Male', '1960-11-19', 'JO014', 'District Coordinating Officer', '1999-05-16', '446,Alawathugoda', NULL, '778707256', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(76, '202', 'M.M.S.Senarathna', '611180810v', ' ', 'Male', '0000-00-00', 'AG008', 'Assistant Director ', '0000-00-00', 'Doluwa,Gampala', NULL, '779814807', 3, '201', '', '', '', '2020-08-28 10:18:12'),
(638, '21', 'S.M.M. Kumarihamy', '617072998V', '', 'Male', '0000-00-00', 'LA006', 'Management service officer', '0000-00-00', 'Matale', 'Matale', '00000000', 12, '8', '', '', '', '2020-09-17 09:40:25'),
(582, '267', 'Mr.D.G.J.PREMALAL', '623283275V', 'gamagedara62@gmial.com', 'Male', '1962-11-23', 'SA007', 'DISTRICT OFFICE MANAGER', '1999-05-17', '', NULL, '714459395', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(477, '19', 'A.M.L.S.Premasuriya', '625911753V', NULL, 'Female', '1962-03-31', 'AC002', 'Management Service Assistant', '1991-03-08', '48/12,Hulangamuwa RD,Matale.', NULL, '779411767', 6, '7', '', '', '', '2020-09-03 05:52:36'),
(516, '58', 'Priyani Samarasinghe', '628011460V', 'priyanisamarasinghe@yahoo.com', 'Female', '1962-10-27', 'IT012', 'Information & Comunication Technology Assistant', '1987-08-17', 'No 4/A,            1st Lane, Malwatta Road, Matale', NULL, '718097608', 6, '', '', '', '', '2020-09-08 06:30:56'),
(614, '279', 'Mr.H.H.B.A.KOTHALAWALA', '630582830V', 'samurdhimatale@gmail.com', 'Male', '1963-02-27', 'SA007', 'DISTRICT OFFICE SDO', '1996-06-01', '', NULL, '779847677', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(581, '300', 'Mrs.P.K.G.GUNARATHNE', '632932103V', '1963gunarathne@gmail.com', 'Male', '1963-10-19', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-07-27', '', NULL, '718123235', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(583, '264', 'Mr.H.M.P.HERATH', '640323876V', 'palitha953@gmail.com', 'Male', '1964-02-01', 'SA007', 'DISTRICT OFFICE MANAGER', '1996-05-01', '', NULL, '779864064', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(306, '52', 'R.A.D.J.RANASINGHE', '640583347 V', '', 'Male', '1964-02-27', 'DE009', 'K.K.S. - III', '1992-01-15', '08,MARUKONA,UKUWELA', NULL, '726043790', 13, '32', '', '', '', '2020-09-03 05:28:25'),
(505, '69', 'I.M.D.A.B Rathwita', '641471364V', 'bandararathwita@gmail.com', 'Male', '1964-05-25', 'JO014', 'CGO', '1999-05-16', 'Ihalarathwita,Rathwita', NULL, '773945580', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(627, '293', 'Mr.P.G.NAWARATHNA', '642072129V', NULL, 'Male', '1964-07-25', 'SA007', 'DRIVER', '2007-07-01', '', NULL, '770397374', 13, '231', '', '', '', '2020-09-08 07:41:58'),
(292, '99', 'D.Y.DE S.RANAWEERA', '648401418V', '', 'Female', '1964-05-12', 'DE009', 'SOCIAL SERVICE OFFICER', '1989-01-11', 'KEDANGAMUWA,MADIPOLA', NULL, '718413231', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(549, '282', 'Mrs.T.P.RENUKA NILMINI', '648612770V', 'samurdhimatale@gmail.com', 'Female', '1964-01-26', 'SA007', 'DISTRICT OFFICE SDO', '2000-03-01', '', NULL, '711776276', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(344, '53', 'MR G.G.A.PREMATHIALAKE', '651774080v', '', 'Male', '1965-06-25', 'AD001', 'K.k.S', '1985-09-01', '6/27, ratthta   kolaniya, rattota', NULL, '716331714', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(532, '246', 'MrsA.S.M.RAJAPAKSHA', '658321528V', 'malkanthirajapaksha1965@gmail.com', '1994-12-01 12:00:00 AM', '1965-11-27', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-12-01', '', NULL, '716324463', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(546, '235', 'Mrs.O.W.S.N.K RATHNADIWAKARA', '665060390V', 'samurdhimatale@gmail.com', 'Female', '1966-01-06', 'SA007', 'PUBLIC MANAGEMENT ASSISTANT', '1993-01-04', '', NULL, '718048878', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(530, '289', 'Mrs.W.G.S.WICRAMASINGHA', '667530660V', NULL, '2005-06-22 12:00:00 AM', '1966-09-09', 'SA007', 'DISTRICT ASSISTANT  DIRECTOR ', '2005-06-22', '', NULL, '777301708', 3, '231', '', '', '', '2020-09-08 07:13:29'),
(518, '94', 'Mr. A. Nihumaththulla ', '672640938V', 'abdeen123new@gmail.com ', 'Male', '1967-09-20', 'SM013', 'Assistant Director ', '1999-05-19', '72, Gonagawela Road, Matale .', NULL, '717126088', 3, '116', '', '', '', '2020-09-08 06:45:22'),
(515, '178', 'W.W.P.W.M.R. Wijesundara', '672820847V', 'wwijesundara@yahoo.com', 'Male', '1967-10-08', 'IT012', 'Assistant Director (Planning)', '1999-01-04', 'No 95/6,  Wawannawatta Road, Sappuwatta Palapathwala', NULL, '778066310', 3, '', '', '', '', '2020-09-08 06:30:56'),
(537, '285', 'Mrs.S.P.M. JAYASINGHE', '675010285V', 'samurdhimatale@gmail.com', '1994-08-01 12:00:00 AM', '1967-01-01', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-08-01', '', NULL, '775230025', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(318, '77', 'MRS  S. ADHIKARANAYAKE', '677102233V', 'Adhikaranaka Sepalika@ gmail.com', 'Female', '1967-07-28', 'AD001', 'Translator Assistant ', '1999-05-16', '10/7 Situwara, Asapuwa,Udupitiya, Ukuwela', NULL, '718481520', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(533, '237', 'MrsW.M.K.KARUNARATHNA', '677690364V', 'samurdhimatale@gmail.com', '1995-02-01 12:00:00 AM', '1967-09-25', 'SA007', 'DISTRICT OFFICE MANAGER', '1995-02-01', '', NULL, '718381685', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(630, '353', 'C.N.M.Asdeniya', '677858080V', NULL, 'Female', '1967-12-23', 'LA006', 'Management Service Officer', '1993-09-10', 'No 90/3, Sir Richard mawatha,Aluwihara, Matale', NULL, '703319526', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(67, '201', 'A.Manikkrama', '678162639v', 'agrimataleds@gamail.com', 'Female', '0000-00-00', 'AG008', 'Distict Director of Agriculture', '0000-00-00', 'No. 12,Udatanna Road, Godapola, Kvula,Matale', NULL, '712989146', 2, '1', '', '', '', '2020-08-28 10:18:12'),
(612, '319', 'Mr.H.A.S.HETTIARACHCHI', '680623864V', 'samurdhimatale@gmail.com', 'Male', '1968-03-02', 'SA007', 'DISTRICT OFFICE SDO', '1998-11-01', '', NULL, '713098731', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(305, '148', 'D.M.A.G.DHARMAPALA ', '680970270 V', '', 'Male', '1968-06-04', 'DE009', 'K.K.S. - I', '1996-04-03', 'MURUTHOLUWA,MAILPITIYA', NULL, '712421075', 13, '32', '', '', '', '2020-09-03 05:28:25'),
(75, '204', 'G.Dissanayaka', '681570438v', 'disanayakag@gamail.com', 'Male', '0000-00-00', 'AG008', 'Assistant Director ', '0000-00-00', 'Buluwala, Rideegama,', NULL, '779315268', 3, '201', '', '', '', '2020-08-28 10:18:12'),
(86, '6', 'K.P.B Pallekumbura', '683140619V', 'kpbpandula8@yahoo.com', 'Male', '1968-11-09', 'ENG010', 'District Engineer', '1996-12-26', 'No.17/10A,Walagamba place, Hulangamuwa road, Matale', NULL, '777187130', 2, '1', '', '', '', '2020-08-28 10:29:38'),
(534, '268', 'MrsH.M.K.K.HULANGAMUWA', '685584255V', 'samurdhimatale@gmail.com', '1994-07-27 12:00:00 AM', '1968-02-27', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-07-27', '', NULL, '766743269', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(531, '247', 'MrsW.M.K.P.WICKRAMASINGHE', '686230031V', 'samurdhimatale@gmail.com', '1994-07-26 12:00:00 AM', '1968-05-02', 'SA007', 'DISTRICT OFFICE MANAGER', '1994-07-26', '', NULL, '718012387', 6, '231', '', '', '', '2020-09-08 07:13:29'),
(277, '32', 'K.K.P.D.AMARASINGHA', '687131231V', 'priyanthideepika@gmail.com', 'Female', '1968-07-31', 'DE009', 'MANAGEMENT SERVISE OFFICER', '1991-03-14', '10-13,KOHOBILIWELA,MATALE', NULL, '769797296', 6, '15', '', '', '', '2020-09-03 05:28:25'),
(475, '143', 'J.K.Wijesundara', '688001242V', NULL, 'Female', '1968-10-26', 'AC002', 'Management Service Assistant', '1993-03-15', '219/9,Galoya,Ukuwela.', NULL, '716604701', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(87, '34', 'E.A.M.C.N.K Elahena', '691932796V', 'chamindaelahena@gmail.com', 'Male', '1969-07-11', 'ENG010', 'MANAGEMENT SERVISE OFFICER', '1991-11-01', 'No.39, Koongahamula, Palapathwela', NULL, '712884900', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(511, '85', 'S.H Newil Kumara', '692981090V', 'nevilkumara1969@gmail.com', 'Male', '1969-08-21', 'JO014', 'Development Officer', '2005-08-25', '20/4,Kurundugahamada,Kulugammana.', NULL, '719177675', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(636, '54', 'M.M.Prasanna kumara', '701381378V', NULL, 'Male', '1970-05-17', 'LA006', 'K.K.S', '2001-08-01', 'No 92,Asiriuyana, galwadu kumbura,Kaudupellella', NULL, '715529253', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(523, '115', 'K.G.D.Thilakarathna', '702190223V', '    ', 'Male', '1970-08-06', 'SM013', 'Entreprenureship Development Training Officer', '1999-05-17', 'No.453, Wawathanna Wattha , Ehelepola , Pallepola .', NULL, '778442330', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(517, '116', ' Mrs. K.R.N. Malkanthi ', '705070156V', 'nmalkanthi29@gmail.com', 'Female', '1970-01-07', 'SM013', 'Assistant Director ', '1997-11-24', '21/3, Purijjala ,Matale .', NULL, '718228874', 3, '1', '', '', '', '2020-09-08 06:45:22'),
(68, '43', 'S.N.Malwattage', '706052437v', ' ', 'Female', '0000-00-00', 'AG008', 'Management Service Officer', '0000-00-00', '62/4,Makulgaharuppa,  Palapathwala,Matale', NULL, '714427430', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(588, '320', 'P.K.G.W.K.KODITHWAKKU', '712810335V', 'wkksrima@gmail.com', 'Male', '1971-10-07', 'SA007', 'INTERNAL AUDIT ASSISTANT', '1995-05-02', '', NULL, '777204865', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(494, '321', 'H.M.R.N.Herath', '715211602v', NULL, 'Female', '1971-01-21', 'CO011', 'Management Assistant', '2010-07-19', 'Kahawatta, godella, weuda', NULL, '0702 547327', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(283, '103', 'D.G.RAMYALATHA', '718090679V', '', 'Female', '1971-04-11', 'DE009', 'COODINATER OF BUDDHIST ASSISTANT', '2005-10-18', '173,PALLEGAMA,ANKUMBURA', NULL, '711385230', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(513, '65', 'A.G.S Talawathura', '7226033701V', 'sp16.first@gmail.com', 'Male', '1972-09-08', 'JO014', 'HRDA', '2005-09-08', 'No:90,Kanamulayaya,Naula', NULL, '710925767', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(317, '129', 'MRS W.M.T.K.WANNINAYAKE', '725983581V', 'Kenlatharanda @ gmail.com', 'Female', '1972-04-07', 'AD001', 'MSO', '1997-11-03', '10/7 Kaludawela, circular road, Matale', NULL, '718155641', 10, '47', '', '', '', '2020-09-03 05:31:12'),
(288, '78', 'K.G.PRIYANKA KUMARI', '727071768V', 'priyankakumari1972@gmail.com', 'Female', '1972-07-25', 'DE009', 'DISTRICT CHILD RIGHTS PROMOTION OFFICER', '1999-05-16', '95-5,PAHALA YATAWARA,WATTEGAMA', NULL, '718481350', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(542, '270', 'Mrs.U.M.I.T.WIJESIRI', '727200460V', 'samurdhimatale@gmail.com', 'Female', '1972-09-07', 'SA007', 'DISTRICT OFFICE MANAGER', '2001-05-02', '', NULL, '714459394', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(543, '294', 'Mrs.G.G.J.KULATHILAKA', '727240250V', 'kulathilakej@gmail.com', 'Female', '1972-08-11', 'SA007', 'DISTRICT OFFICE MANAGER', '1995-04-17', '', NULL, '711973124', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(298, '107', 'A.P.S.K.PERERA', '727321950 V', 'prabashini72@gmail.com', 'Female', '1972-08-19', 'DE009', 'CULTUREL OFFICER', '2001-08-20', '4 th MAIL POST,BULANAWEWA,DEWAHUWA', NULL, '7173194995', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(556, '299', 'Mrs.W.G.KUSUMARANI', '728611928V', 'samurdhimatale@gmail.com', 'Female', '1972-12-26', 'SA007', 'DISTRICT OFFICE SDO', '2001-10-10', '', NULL, '716466698', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(610, '272', 'R.G.S.K.DARMARATHNA', '730231555V', 'samurdhimatale@gmail.com', 'Male', '1973-01-23', 'SA007', 'INTERNAL AUDIT OFFICER', '1995-05-02', '', NULL, '777204866', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(615, '288', 'Mr.W.M.G.ARIYAWANSA', '731152870V', 'ariyawansawmg@gmail.com', 'Male', '1973-04-24', 'SA007', 'DISTRICT OFFICE SDO', '2014-01-03', '', NULL, '701858255', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(611, '281', 'Mr.W.R.M.K.W.M.POTUWILA', '731233225V', 'manjula@pothuwila.yahoo.com', 'Male', '1973-05-02', 'SA007', 'DISTRICT OFFICE SDO', '2014-01-03', '', NULL, '716391177', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(341, '323', 'MR P.G.L.WIJERATHNA', '731251584v', '', 'Male', '1973-05-04', 'AD001', 'Driver', '2009-03-23', '256, katuwelaanda,wahakotte', NULL, '714655818', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(300, '108', 'A.N.UPUL KUMARA', '733353058 V', 'nandanaupul@gmail.com', 'Male', '1973-11-30', 'DE009', 'CULTUREL OFFICER', '0000-00-00', '263,AMBOKKADENA,AKURAMBODA', NULL, '712447503', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(508, '91', 'R.S.S Rajapaksha', '736841860', 'sepalikarajapaksha99@gmail.com', 'Female', '1973-07-02', 'JO014', 'HRDA', '2005-07-15', '16,Atharagolla,pahala menikhinna', NULL, '717004025', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(282, '100', 'P.H.N.K.ADIKARI', '737761150V', 'niroshaadikarinayaka@gmail.com', 'Female', '1973-02-10', 'DE009', 'COODINATER OF BUDDHIST ASSISTANT', '2005-07-25', '81,RRIGETION OFFICE ROAD,MATALE', NULL, '717411189', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(290, '80', 'M.G.SUNETHRA KUMARIHAMI', '737991156V ', 'sunethra60@gmail.com', 'Female', '1973-10-25', 'DE009', 'DISTRICT EARLY CHILD DEVELOPMENT OFFICER', '2005-01-07', '99-14,DARMAPALA MAWATHA,MATALE', NULL, '718112357', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(311, '47', 'MRS  K.G.P.K.K.EKANAYAKE', '738260880V', 'Priyanwada elanayaka123@ gmail.com', 'Female', '1973-11-21', 'AD001', 'M.S.O', '1997-11-03', 'NO.17/1 Ganegoda, thenna, Matale', NULL, '718658185', 6, '15', '', '', '', '2020-09-03 05:30:52'),
(584, '273', 'Mr.W.G.P.P.K.PURIJJALA', '741120550V', 'pradeeppurijjala@gmail.com', 'Male', '1974-04-21', 'SA007', 'DISTRICT OFFICE MANAGER', '2004-07-01', '', NULL, '718667945', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(587, '303', 'Mr.D.A.L DEWASINGHE', '743051556V', 'matale593@gmail.com', 'Male', '1974-10-31', 'SA007', 'DEVELOPMENT OFFRCER', '2013-05-03', '', NULL, '754308521', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(586, '232', 'Mr.P.M.K DINANGAMUWA', '743423992V', 'dinan2007@gmail.com', 'Male', '1974-12-07', 'SA007', 'PROMOSIONAL OFFICER', '2005-07-01', '', NULL, '761285637', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(585, '275', 'Mr.A.P.S.HEWAPATHIRANA', '743640683V', 'asela2winil@gmail.com', 'Male', '1974-12-29', 'SA007', 'DISTRICT OFFICE MANAGER', '1995-04-17', '', NULL, '77 0289600', 6, '231', '', '', '', '2020-09-08 07:29:05'),
(555, '277', 'Mrs.D.J.C. KANNANGARA', '745501915V', 'samurdhimatale@gmail.com', 'Female', '1974-02-19', 'SA007', 'DISTRICT OFFICE SDO', '1999-08-02', '', NULL, '717895130', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(539, '295', 'Mrs.K.M.M.R.R.M.N.D.K.SIRIWARDHANA', '746372213V', 'nayanasiriwardana@gmail.com', 'Female', '1974-05-16', 'SA007', 'DISTRICT OFFICE MANAGER', '1995-05-02', '', NULL, '715267282', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(323, '42', 'MRS G.G.I.D.PRIYADARSHANI', '747162360v', 'Iresika jayarathna @ gmail.com', 'Female', '1974-08-03', 'AD001', 'M.S.O', '2004-03-01', 'Nuwara gedara, lenadora', NULL, '718049637', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(496, '182', 'M.G.N.R.Kumara', '751080514v', NULL, 'Male', '1975-04-11', 'CO011', 'Senior Investigation Officer', '0000-00-00', '46, Aiththaliyadda, 2 milepost,matale', NULL, '0714 870502', 6, '', '', '', '', '2020-09-03 05:56:11'),
(507, '95', 'S.R Subhasingha', '752073465V', 'subasinghasr@gmail.com', 'Male', '1975-07-27', 'JO014', 'HRDA', '2005-10-18', '52,Mawathupola,Matale', NULL, '704702412', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(526, '326', 'Mrs .M.M.S.N.Senadheera ', '755161560V', 'mmsnilanthi@yahoo.com', 'Female', '1975-01-16', 'SM013', 'Graduate Trainee', '2019-08-01', '172, Warakanda , Warakamura , Matale .', NULL, '765634400', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(343, '55', 'MR H.M.G.G.EKANAYAKE', '760591750v', '', 'Male', '1976-02-28', 'AD001', 'K.k.S', '1998-04-25', '250/A , bogambara, matale ', NULL, '714791810', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(88, '179', 'W.M.D Suraweera', '762340577V', 'msuraweera@gmail.com', 'Male', '1976-08-21', 'ENG010', 'Development Field Assistant', '2005-08-01', 'No32, \"Yasisura\" Pattiyatenna Road, Walala', NULL, '715467831', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(540, '238', 'Mrs.K.M.N.K.KARUNATHILAKA', '765562058V', 'samurdhimatale@gmail.com', 'Female', '1976-02-25', 'SA007', 'DISTRICT OFFICE MANAGER', '2000-08-21', '', NULL, '703582024', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(557, '307', 'Mrs.R.M.I.S.K.RANASINGHE', '765790336V', 'rmisk1976@gmail.com', 'Female', '1976-03-19', 'SA007', 'DISTRICT OFFICE SDO', '2000-07-31', '', NULL, '714728412', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(551, '276', 'Mrs.H.M.T.D.MALWATHTHAGE', '766622437V', 'samurdhimatale@gmail.com', 'Female', '1976-06-10', 'SA007', 'DISTRICT OFFICE SDO', '2001-02-08', '', NULL, '716412338', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(310, '25', 'MRS D.M.M.M.DISSANAYAKE', '767101988V', 'Manoji dissanayake2@ gmail.com ', 'Female', '1976-07-28', 'AD001', 'Government Translator', '2000-04-20', '‘GANGA’ Domawela, Mahawela', NULL, '777212102', 5, '11', '', '', '', '2020-09-03 05:30:52'),
(285, '120', 'L.S.KUMARI', '767680325V', 'sumithrakumari769@gmail.com', 'Female', '1976-09-24', 'DE009', 'DISTRIC COORDINATING OFFICER', '2017-01-08', 'KEHELWALA,KIRIBATHKUMBURA,KANDY', NULL, '703390091', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(83, '127', 'J.M Kumarasinghe', '767732759V', 'jayanthikumarasinghe100@gmail.com', 'Female', '1976-09-29', 'ENG010', 'Technical Officer', '2006-10-02', 'No.8, Govt quarters M.C Road, Matale', NULL, '775899954', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(512, '203', 'M.D.T Wipulasiri', '771791280', 'wipulasiri77@gmail.com', 'Male', '1977-06-27', 'JO014', 'Development Officer', '2013-03-18', '179B,kinigama,Narawaththa', NULL, '715737191', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(613, '278', 'Mr.T.G.A.B. ABEYRATHNE', '772482183V', '772482183v@gmail.com', 'Male', '1977-09-04', 'SA007', 'DISTRICT OFFICE SDO', '2001-01-17', '', NULL, '71 6391432', 6, '231', '', '', '', '2020-09-08 07:34:42'),
(506, '67', 'K.P.D kumarapathirana', '773530959V', 'dineshpathirana52@gmail.com', 'Male', '1977-12-18', 'JO014', 'Development Officer', '2005-07-15', '11/7 B,kotuwegedara,Matale', NULL, '719562720', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(293, '79', 'E.G.N.P.KARUNANAYAKA', '776101400V', 'nayaniwdo@gmail.com', 'Female', '1977-04-19', 'DE009', 'DISTRICT WOMEN DEVELOPMENT OFFICER', '2005-01-08', '29-2,SIR RICHARD ALUWIHARAYA MAWATHA,MATALE', NULL, '719444870', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(484, '133', 'M.G.C.D.A.Medagedara', '776822205V', NULL, 'Female', '1977-06-30', 'AC002', 'Development Officer', '2013-03-20', 'Sonduru sewana,Pallepola,Matale.', NULL, '716608729', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(315, '24', 'MISS.A.M.I.D.K.ABESINGHE', '776893307V', 'Dilhani abeysinghe1977 @ gmail.com', 'Female', '1977-07-07', 'AD001', 'M.S.O', '2006-05-08', 'No’100 Melpitiya, Matale', NULL, '714410161', 6, '47', '', '', '', '2020-09-03 05:30:52'),
(287, '74', 'C.D.DE COSTA', '778591871V', 'chaminivihara@gmail.com', 'Female', '1977-12-24', 'DE009', 'NATIONAL INTEGATION PROMOTION ASSISTANT', '2005-08-24', '7-4,BOMALUWA ROAD,MATALE', NULL, '718506024', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(82, '46', 'J.M.R.S Jayasekara', '778623226V', 'rasngiejayasekara@yahoo.com', 'Female', '1977-12-27', 'ENG010', 'Technical Officer', '2006-10-02', 'No.295/4, Nikawella Road, Rattota', NULL, '779998948', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(297, '123', 'U.C.N.B.WICKRAMASINGHE', '780194065 V', 'udcchaminda@gmail.com', 'Male', '1978-01-19', 'DE009', 'NGO COORDINATIOR', '2013-03-25', '44-3,OWILLA,TENNA,MATALE', NULL, '711966214', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(548, '245', 'Mrs.M.M.A.A.K.KARUNARATHNA', '785503511V', 'samurdhimatale@gmail.com', 'Female', '1978-02-19', 'SA007', 'DISTRICT OFFICE SDO', '2001-10-10', '', NULL, '714794168', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(547, '274', 'Mrs.D.A.C.DHANUSHKI', '785723627V', 'samurdhimatale@gmail.com', 'Female', '1978-03-12', 'SA007', 'DISTRICT OFFICE SDO', '2001-10-10', '', NULL, '774724151', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(625, '298', 'Mr.D.M.P.BANDARA', '790274865V', NULL, 'Male', '1979-01-27', 'SA007', 'OFFICE LEABER', '2007-01-18', '', NULL, '702270687', 13, '231', '', '', '', '2020-09-08 07:39:43'),
(472, ' 7', 'B.G.S.Suraweera', '792974546V', 'bgssuraweera23@gmail.com', ' Male', '1979-10-23', 'AC002', 'Accountant', '2010-07-01', '273/B/2,Elagallegedara,Munwathugoda,Danthure', NULL, '718378523', 11, '4', '', '', '', '2020-09-03 05:52:36'),
(631, '170', 'P.K.J.N.M.U.G.K.Navaratne', '795851208V', NULL, 'Female', '1979-03-25', 'LA006', 'Development Officer', '2017-01-20', 'No 7,Rahula mawatha,Matale', NULL, '718188087', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(529, '231', 'Mrs.F.R.M.RIYALDEEN', '796470437V', 'riyaldeenfrm@gmail.com', '2006-10-02 12:00:00 AM', '1979-05-26', 'SA007', 'DISTRICT DIRECTOR', '2006-10-02', '', NULL, '711394823', 2, '1', '', '', '', '2020-09-08 07:13:29'),
(554, '280', 'Mrs.W.N.N.FERNANDO', '796892641V', 'nsleweerppulige@yahoo.com.uk', 'Female', '1979-07-07', 'SA007', 'DISTRICT OFFICE SDO', '2005-10-03', '', NULL, '775917531', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(485, '35', 'K.U.D.D.N.De Alwis', '797242403V', NULL, 'Female', '1979-08-11', 'AC002', 'Management Service Assistant', '2000-06-05', '111/11,Nikakotuwa,Aluwihare.', NULL, '714410178', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(339, '61', 'MR  A. WITHARANA', '802392702v', '', 'Male', '1980-08-26', 'AD001', 'Driver', '2011-11-08', 'Udabotawa, rathnapura', NULL, '712803923', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(633, '139', 'D.S.Jeyasundara', '805223685V', 'hansi.jeyasundara@gmail.com', 'Female', '1980-01-22', 'LA006', 'Development Officer', '2013-03-18', 'No 17/6, Welikanda,balakaduwa, Alawathugoda', NULL, '778837955', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(552, '291', 'Mrs.R.E.C.S.H.SAMARAWEERA', '806022934V', 'samurdhimatale@gmail.com', 'Female', '1980-04-11', 'SA007', 'DISTRICT OFFICE SDO', '2001-02-10', '', NULL, '717980558', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(279, '149', 'J.M.CHAMARIKA MADHURANI', '806510343V', 'chamarika.madhurani@yahoo.com', 'Female', '1980-05-30', 'DE009', 'DEVELOPMENT OFFICER', '2013-10-15', '53,NAGOLLA ROAD,MATALE', NULL, '712770336', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(328, '183', 'MRS  R.M.K.RATHNAYAKA', '807813374v', '', 'Female', '1980-10-07', 'AD001', 'M.S.O', '2006-06-01', 'No.25/6, clinic road, matale', NULL, '714410168', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(501, '802', 'A.A.M.Mubassir', '813900130v', 'ammubashir@gmail.com', 'Male', '1989-05-18', 'CO011', 'Investigation officer', '2018-01-15', '321, Rambana, sunandapura', NULL, '0777 581734', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(295, '81', 'M.V.S.MUNASINGHA', '815111494V', 'ncpavishaka@gmail.com', 'Female', '1981-11-01', 'DE009', 'DISTRICT CHILD PROTECTION OFFICER', '2007-03-09', '49-1,EGODA NIWASA,BEBALAGAMA,GALAGEDARA', NULL, '718421896', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(289, '169', 'L.G.A.N.THILAKARATHNA', '815921313V', 'achalathilakarathna8159@gmail.com', 'Female', '1981-01-04', 'DE009', 'DISTRICT COUNSELLING OFFICER', '2008-01-12', 'DADUHELA,OWILIKANDA,MATALE', NULL, '719554249', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(550, '284', 'Mrs.S.T.GUNASEKARA', '815932056V', 'samurdhimatale@gmail.com', 'Female', '1981-04-02', 'SA007', 'DISTRICT OFFICE SDO', '2005-10-03', '', NULL, '719835393', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(541, '292', 'Mrs.E.U.G.SHILANI  RATHNASIRI', '816953189V', 'shilanirathnasiri@gmail.com', 'Female', '1981-07-13', 'SA007', 'DISTRICT OFFICE MANAGER', '2006-02-01', '', NULL, '718422029', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(487, '359', 'K.R.M.S.Rathnaweera', '817560563V', NULL, 'Female', '1981-09-12', 'AC002', ' Graduate Trainee', '2019-08-01', 'No.20/5,Nagollagama Rd,Matale.', NULL, '776362730', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(71, '211', 'B.M.Chandima Basnayaka', '817950329v', 'bmcbasnayaka81@gamail.com', 'Female', '0000-00-00', 'AG008', 'Development Officer', '0000-00-00', 'Araliya Sewana,  Kotuhena,    Maduragoda,                      Kurunagala', NULL, '776369911', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(483, '87', 'M.S.M.Riyasdeen', '820532260V', 'msmriyas222@gmail.com', 'Male', '1982-02-22', 'AC002', 'Pension Officer', '2011-01-10', '62,Dolawatta,Matale.', NULL, '779674720', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(345, '97', 'MR C.KARUNARATHNE', '820591321v', '', 'Male', '1982-02-28', 'AD001', 'K.k.S', '2014-11-18', 'No, 81 Elwela, ukuwela', NULL, '714600514', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(340, '432', 'MR D.JAYASIGHA', '821341550v', 'daminda Jayasinghe @ gmail.com', 'Male', '1982-05-13', 'AD001', 'Driver', '2017-07-12', '241/A, Somarama mawatha, ginthota, Galle', NULL, '712011020', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(367, '146', 'A.S.I. Daya Beddage', '823531303V', 'sribeddage@gmail.com', 'Male', '1982-12-18', 'AD001', 'Development Officer', '2013-02-18', 'No 38/16, Vihara Road, Matale', NULL, '715534683', 6, '47', '', '', '', '2020-09-03 05:34:25'),
(80, '36', 'H.G.G.M Dharmarathna', '825542523V', 'ngskb82@gmail.com', 'Female', '1982-02-23', 'ENG010', 'Technical Assistant', '2014-07-15', 'No.317/1, Maradurawala, Kaikawala', NULL, '702545854', 13, '6', '', '', '', '2020-08-28 10:29:38'),
(632, '193', 'G.P.G.H.Balasuriya', '825582487V', 'hemamalbalasuriya@gmail.com', 'Female', '1982-02-27', 'LA006', 'Development Officer', '2013-09-17', 'No 106/1,                      Pahala kithulgolla,Ankubura', NULL, '715917813', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(312, '26', 'MRS  W.M.L.WIJERATHNA', '827442887V', 'Lakmali K Wijerathne @ gmail.com', 'Female', '1982-08-31', 'AD001', 'M.S.O', '2007-10-10', '358/1,pasal watta,uda weragama,kaikawela', NULL, '779226432', 6, '47', '', '', '', '2020-09-03 05:30:52'),
(514, '92', 'B.M.W.P Bandaranayake', '828275127V', 'prasadikawarnamali8219@gmail.com', 'Female', '1982-11-22', 'JO014', 'Development Officer', '2013-04-25', '115/1,Hapugoda,Ambathenna.', NULL, '711717461', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(338, '218', 'MR R.DHARMASIRI', '830573372v', '', 'Male', '1983-02-26', 'AD001', 'Driver', '2008-07-01', 'No 49 Sakura uyana, palapathawala, matale ', NULL, '710590504', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(333, '297', 'MISS  D.CHANDRASEKARA', '830762906V', 'Malithdesh @ gmail.com', 'Male', '1983-03-16', 'AD001', 'D.O', '2013-05-27', '42,mahawali  complx, pallecale', NULL, '778774115', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(332, '318', 'MR  H.M.G.D.HERATH', '832774464V', 'Gayan herath @ gmail.com', 'Male', '1983-10-03', 'AD001', 'D.O', '2013-05-03', '63/1,Thanna ,Matale', NULL, '718229457', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(335, '296', 'MR R.M.M.PUSHPAKUMARA', '832960365V', 'Manjulanps @ gmail.com', 'Male', '1983-10-22', 'AD001', 'D.O', '2013-04-16', '51/5,sappuwathwala,palapathwala, malale', NULL, '715722891', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(553, '271', 'Mrs.A.M.J.C ABEYRATHNE', '836762045V', 'chathuraniaj@gmail.com', 'Female', '1983-06-24', 'SA007', 'DISTRICT OFFICE SDO', '2005-10-23', '', NULL, '770372008', 6, '231', '', '', '', '2020-09-08 07:18:05'),
(473, '45', 'A.U.P.K.Senavirathna', '837443407V', 'priyanthisenavirathna2@gmail.com', 'Female', '1983-08-31', 'AC002', 'Development Officer', '2012-03-19', '26,Moragaskotuwa,Jambugahapitiya.', NULL, '776348228', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(79, '145', 'K.A.D.S.C Kularathne', '83760626V', 'chathu.bach83@gmail.com', 'Female', '1983-03-16', 'ENG010', 'Development Officer', '2013-09-12', 'Gampaha Dispensary, Matale Road, Ukuwela', NULL, '772663120', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(321, '174', 'MRS  B.R.C.BASNAYAKA', '838160565V', 'Thilankact @ gmail.com', 'Female', '1983-11-11', 'AD001', 'D.O', '2013-03-19', '24,galwadukubura,kawdupelalla', NULL, '702691224', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(497, '454', 'L.A.A. Athukorala', '842392730v', 'amilaathukorala.caa@gmail.com', 'Male', '1984-08-26', 'CO011', 'Investigation officer', '2013-02-15', '11, Pahalagama, uhumeeya', NULL, '0770 139288', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(73, '208', 'T.G.Nilmini Rupasingha', '845292248v', 'nilminirupasinha1984@gamail.com', 'Female', '0000-00-00', 'AG008', 'Development Officer', '0000-00-00', '13/2, Thotagamuwa Watta,Palapathwala  ,Matale', NULL, '779301503', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(320, '167', 'MRS  S.A.G.K.K.SAMARASINGHE', '845523606V', 'Kanchana samarashighe @ yahoo.com', 'Female', '1984-02-21', 'AD001', 'D.O', '2016-01-20', '18/A,sudugangawatta,kaludewala, matale', NULL, '775960950', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(486, '36', 'D.M.T.M.Dissanayake', '845823502V', NULL, 'Female', '1984-03-22', 'AC002', 'Development Officer', '2013-09-12', '140/1,Matale watta,Dunkolawatta,Matale.', NULL, '705959330', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(72, '207', 'K.M.Wilasani Kulathunga ', '847060492v', 'wilasanikulatunga@gamail.com', 'Female', '0000-00-00', 'AG008', 'Development Officer', '0000-00-00', 'No.13, 02 Janapadaya, Aluwihare', NULL, '712713354', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(509, '209', 'W.A.R.D Bandara', '847751894V', 'rasadaribandara2015@gmail.com', 'Female', '1984-10-01', 'JO014', 'Development Officer', '2013-02-27', '168,Deewilla,yatawaththa', NULL, '717295821', 6, '2', '', '', '', '2020-09-08 06:19:49'),
(520, '112', 'Mrs.V.K.Gunarathne ', '847843284V', 'vajirakumari@yahoo.com', 'Female', '1984-10-10', 'SM013', 'Entreprenureship Development Training Officer', '2011-04-11', '1/43, Sri Vijitha Mawatha , Konakalagala , Alawathugoda .', NULL, '718392697', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(538, '290', 'Mrs.U.G.A.ANUSHANI', '847982268V', 'asnkaanushani@yahoo.com', 'Female', '1984-10-24', 'SA007', 'DISTRICT OFFICE MANAGER', '2005-10-03', '', NULL, '718378447', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(493, '386', 'G.D.D.S Alwis', '848362824v', 'alwissene@gmail.com', 'Female', '1984-12-01', 'CO011', 'Investigation officer', '2010-10-01', '22, 4th lane, welangolla rd, kurunegala', NULL, '0772 356146', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(70, '206', 'Noyelin Maheshika Kodithuwakku', '848422886v', 'noelene_k@yahoo.com', 'Female', '0000-00-00', 'AG008', 'Development Officer', '0000-00-00', 'Hulangamuwa,  Matale', NULL, '702532855', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(499, '440', 'W.U.D.W.M.R.B.Hapuhinne', '8515533981v', 'ravindra193@Yahoo.com', 'Male', '1985-06-03', 'CO011', 'Investigation officer', '2013-02-15', '49, Gurudeniya rd, ampitiya', NULL, '0770 139304', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(331, '212', 'MRS  W.G.K.AMARASINGHE', '851741316V', 'Kamal amarsinghe @ gmail.com', 'Male', '1985-06-22', 'AD001', '', '2013-04-16', '89/2 Ihalamulla, Ankubura', NULL, '', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(280, '144', 'A.M.P.K.RATNAYAKE', '852051582V', 'doprasanna@gmail.com', 'Female', '1985-07-23', 'DE009', 'DEVELOPMENT OFFICER (FOREIGN EMPLOY)', '2013-09-26', '58,DOMBAWELA,MAHAWELA,MATALE', NULL, '702571513', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(503, '256', 'A.M.G.C.N.K.Thilakarathne', '853211354v', 'acnuwant@gmail.com', 'Male', '1985-11-16', 'CO011', 'Development officer', '2013-04-16', '05,Haliella,akurana', NULL, '0178 355622', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(313, '166', 'MRS  M.M.J.T.MULLEKUBURA', '855110237V', '', 'Female', '1985-01-11', 'AD001', 'D.O', '2013-05-02', '25/A, Pushpadana Road, kandy ', NULL, '777365828', 6, '47', '', '', '', '2020-09-03 05:30:52'),
(84, '404', 'W.H Dammika Udayangani', '856244040V', 'pdammika@gmail.com', 'Female', '1985-05-03', 'ENG010', 'GRADUATE TRAINEE', '2019-09-18', 'Dallanda, Akuramboda', NULL, '704486628', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(319, '132', 'MRS  A.W.N.N.FERNANDO ', '856802728V', 'Nisha kinkini @ gmail.com', 'Female', '1985-06-28', 'AD001', 'D.O', '2013-02-18', '388/6, palapathwala, Matale ', NULL, '', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(495, '258', 'R.N.G.K.I.Madushani', '857040449v', 'makanchana85@gmail.com', 'Female', '1985-07-22', 'CO011', 'Development officer', '2013-07-04', '74/4, Guralawela, ukuwela', NULL, '0714 622700', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(299, '109', 'N.SANGEETHA', '857531590 V', 'sangeetha.namban@gmail.com', 'Female', '1985-09-09', 'DE009', 'DEVELOPMENT OFFICER', '2013-04-16', '158-8,ALUVIHARAYA,MATALE', NULL, '0771725290', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(314, '168', 'MRS   D.G.A.I.CHANDRASENA', '858640032V', '', 'Female', '1985-12-29', 'AD001', 'D.O', '2017-01-20', 'No.43/1Nawarathnagoda,Madagama,Udathanna,Matale', NULL, '717703025', 7, '47', '', '', '', '2020-09-03 05:30:52'),
(524, '118', 'Mr.G.N.C.S.Bandara ', '862683080V', 'nishanthasenevirathna1986@gmail.com', 'Male', '1986-09-24', 'SM013', 'Entreprenureship Development Training Officer', '2014-02-03', 'No.145,71 Janapadaya , Matihakka , Matale .', NULL, '715696990', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(278, '147', 'E.G.D.S.ATTANAYAKA', '865170475V', 'danuattanayaka@gmail.com', 'Female', '1986-01-17', 'DE009', 'DEVELOPMENT OFFICER', '2013-04-16', '101-4,DOLE ROAD,MATALE', NULL, '774978336', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(322, '33', 'MRS E.K.G.E.M.DHARMARATHNA', '866091587V', 'Erandi darmarathna @ gmail.com', 'Female', '1986-04-18', 'AD001', 'M.S.O', '2013-11-18', '16,ankumbura  road, alawathugoda', NULL, '702040092', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(304, '376', 'R.M.T.D.JAYASURIYA', '866462097 V', '', 'Female', '1986-05-25', 'DE009', 'GRADUATE TRAINEE', '2019-09-18', '20,POTHUBOWA,MAWATHAGAMA', NULL, '719506678', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(286, '119', 'L.S.EDIRISINGHE', '866563420V', '', 'Female', '1986-04-06', 'DE009', 'MANAGEMENT ASSISTANT ', '2006-10-19', '114,SUNIMAL,THOTAGAMUWATTA', NULL, '703535106', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(480, '357', 'A.H.M.N.R.Atapattu', '867553569V', 'nelushicriwmp@gmail.com', 'Female', '1986-09-11', 'AC002', 'Graduate Trainee', '2019-08-01', 'Malpolayaya,Galagedara.', NULL, '768710429', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(303, '406', 'K.G.N.S.JAYAWICKRAMA', '867563687 V ', 'NJayawickrama98@gmail.com', 'Female', '1986-12-09', 'DE009', 'GRADUATE TRAINEE', '2019-09-18', '87-1,GALALIYADDA,MAHAWELA', NULL, '774394216', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(491, '447', 'D.M.N.Kumari', '867651993v', NULL, 'Female', '1986-09-21', 'CO011', 'Investigation officer', '2013-02-15', '174/14, Pussawatta, Polgolla', NULL, '0770 139294', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(334, '137', 'MR  M.R.N.JAYARATHA', '872422765V', 'Rasika jayarathna 5 @ gmail.com', 'Male', '1987-08-29', 'AD001', 'D.O', '2013-02-27', '116/2,meegolla road,nalanda', NULL, '767960044', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(296, '88', 'W.G.B.S.L.PREMARATHNA', '873023210 V', 'buddhika871028@gmail.com', 'Male', '1987-10-28', 'DE009', 'DIVISIONAL CHILD PROTECTION OFFICER', '2014-09-30', '329-2,UKUWELAWATTA,NAGOLLA,UKUWELA', NULL, '717312557', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(78, '215', 'W.L.D.S.I. Nanayakkara', '873331632v', 'samannanayakkar@gamail.com', 'M', '0000-00-00', 'AG008', 'Driver', '0000-00-00', '17/1, Matale Watta,  Dunkola watta,Matale', NULL, '711349907', 13, '201', '', '', '', '2020-08-28 10:18:12'),
(544, '302', 'Mrs.T.D RANKOTHGE', '875152467V', 'samurdhimatale@gmail.com', 'Female', '1987-01-15', 'SA007', 'DEVELOPMENT OFFRCER', '2013-03-15', '', NULL, '715745871', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(482, '173', 'E.H.M.H.K.Ekanayake', '876552892V', 'hekanayake10@gmail.com', 'Female', '1986-06-03', 'AC002', 'Development Officer', '2013-03-25', '40/29/3,MC Rd,Matale.', NULL, '779599953', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(301, '407', 'A.M.C.P.ADIKARI', '876710544 V', 'chaturikaadokaricp@gmail.com', 'Female', '1987-06-19', 'DE009', 'GRADUATE TRAINEE', '2001-09-18', '228-6,MOTTUWELA,UDASGIRIYA,MATALE', NULL, '701915091', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(69, '204', 'Rasangika Ranawakaarachchi', '876791714v', 'rasangika.arachchi@gamail.com', 'Female', '0000-00-00', 'AG008', 'Development Officer', '0000-00-00', 'Ankumbura, kandy', NULL, '719309016', 6, '201', '', '', '', '2020-08-28 10:18:12'),
(498, '743', 'D.M.G.R.Dissanayake', '8824300472v', 'gayan.ridma.@gmail.com', 'Male', '1988-08-30', 'CO011', 'Investigation officer', '2018-01-15', '202/1, Parakum mw, madalanawtta, kurunegala', NULL, '0714 792151', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(545, '234', 'Mrs.G.K.N.J JINARATHANA', '885071520V', 'nadeeshajayakalani@gmail.com', 'Female', '1988-01-07', 'SA007', 'PUBLIC MANAGEMENT ASSISTANT', '2017-01-16', '', NULL, '712558124', 6, '231', '', '', '', '2020-09-08 07:15:29'),
(634, '364', 'A.C.Dilhani', '885542859V', 'cdilhani544@gmail.com', 'Female', '1988-02-23', 'LA006', 'Graduate Trainee', '2019-08-01', 'No 22,Rahula mawatha,Matale', NULL, '702771924', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(284, '409', 'P.G.N.R.JAYARATHNE', '886491301V', 'nadeeka88rohini@gmail.com', 'Female', '1988-05-28', 'DE009', 'GRADUATE TRAINEE', '2019-09-16', '20 YAYA, SELAGAMA,MATALE', NULL, '721408356', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(492, '520', 'H.M.M.P.Somarathne', '886980515v', 'madhutoprabha@gmail.com', 'Female', '1988-07-16', 'CO011', 'Investigation officer', '2014-07-21', 'Madushika\', Pussellagama,melsiripura', NULL, '0765 423114', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(294, '82', 'K.A.W.A.K.KOHONA', '887823626V', 'kumarikohona@gmail.com', 'Female', '1988-08-10', 'DE009', 'DISTRICT PSYCHOSOCIAL OFFICER', '2013-05-08', '2 nd MAIL POST,MADAMULLA WATTA,KADUNDAWA ROAD,DAMBULLA', NULL, '710533240', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(635, '365', 'V.Sudharshini', '895751260V', 'sudharshysnt@gmail.com', 'Female', '1989-03-15', 'LA006', 'Graduate Trainee', '2019-08-02', 'No 469, 2nd lane, circular road, kaludhawela, Matale', NULL, '704513004', 6, '21', '', '', '', '2020-09-08 08:12:50'),
(528, '325', 'Mrs.L.G.A.M.Wanasinghe ', '897580357V', 'anushamadavi3@gmail.com', 'Female', '1989-09-14', 'SM013', 'Graduate Trainee', '2019-08-02', 'Kadurugasyaya , Aluthgama , Mananwatta .', NULL, '712717634', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(281, '164', 'A.W.N.THANUJA DARSHANI KUMARI', '898492206V', 'thunujadarshani9@gmail.com', 'Female', '1989-12-14', 'DE009', 'PROGRAME OFFICER', '2016-06-22', '9,AGALAWATTA ROAD,MATALE', NULL, '712027449', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(336, '362', 'MR  K.U.USILVA ', '902030832v', 'Udara20kuus@ gmail.com', 'Male', '1990-07-21', 'AD001', 'Graduate Trainee', '2019-08-01', '147/76, Nawagammanaya,Katudeniya, Matale', NULL, '712364002', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(326, '369', 'MRS D.R.P.H.BANDARA', '905713167v', 'Pavithra7harshani@ gmail.com', 'Female', '1990-03-11', 'AD001', 'Graduate Trainee', '2019-08-01', 'No331,Rusiraugama, Udathenna,  Matale', NULL, '716316867', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(579, '134', 'Mrs.P.G.D.M.T.M.M.DASANAYAKA', '905832166V', 'samurdhimatale@gmail.com', 'Female', '1990-03-23', 'SA007', 'OFFICE ASSISTANT', '2018-04-16', '', NULL, '713743442', 13, '231', '', '', '', '2020-09-08 07:29:05'),
(302, '366', 'K.G.S.S.GUNATATHNE', '906562065 V ', 'sulogunarathne@gmail.com', 'Female', '1990-04-06', 'DE009', 'GRADUATE TRAINEE', '2019-01-08', '18,THALINGAMADA,ELKADUWA,MATALE', NULL, '710639078', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(316, '89', 'MRS  V.D.N.K.FONSEKA', '907291359V', 'Nnirosha.Fonseka @ gmail.com', 'Female', '1990-08-16', 'AD001', 'M.S.O', '2015-09-15', '99/10,Dharmapala Road, Matale', NULL, '715786465', 6, '47', '', '', '', '2020-09-03 05:30:52'),
(324, '361', 'MRS  A.S.C.S.SENARATHNA', '907551431v', 'Chathurikasenarathna20180417@ gmail.com', 'Female', '1990-09-11', 'AD001', 'Graduate Trainee', '2019-08-01', 'NO  82/C Ulpathapitiya, Ukuwela', NULL, '714753554', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(476, '39', 'P.G.K.S.Kalhari', '908101570V', 'pgkskalhari25@gmail.com', 'Female', '1990-11-05', 'AC002', 'Management Service Assistant', '2018-05-15', '120,nikaloya rd,rattota,matale', NULL, '711431657', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(327, '367', 'MISS N.C.A.C.SURAWEERA', '908151410v', 'akilani suraweera@ gmail.com', 'Female', '1990-11-10', 'AD001', 'Graduate Trainee', '2019-08-01', 'No.07 Rusiraugama, Udathenna,  Matale', NULL, '713332162', 6, '47', '', '', '', '2020-09-03 05:31:30'),
(479, '162', 'K.M.G.M.Madubhashini', '908282582V', 'madubashinimayomi@gmail.com', 'Female', '1990-11-23', 'AC002', 'Management Service Assistant', '2015-09-15', 'No.33,N.H.S.Kotuwegedara, Matale.', NULL, '771258807', 6, '19', '', '', '', '2020-09-03 05:52:36'),
(500, '854', 'A.L.M.Nirosh', '910711024v', 'niroshki@gmail.com', 'Male', '1991-03-11', 'CO011', 'Investigation officer', '2018-01-15', 'Manatkulam, chilawathurai, mannar', NULL, '0713 949706', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(89, '41', 'U.G.P.C Abeywickrama', '910902857V', 'pubuduflash@gmail.com', 'Male', '1991-03-18', 'ENG010', 'Development Officer', '2020-01-01', 'No.52,Nagollagama Road, Matale', NULL, '777360599', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(342, '314', 'MR S.PIYARATHNA ', '912973875v', '', 'Male', '1991-10-23', 'AD001', 'O.E', '2019-02-20', 'No.143/3 , mirissala, mirissala, kurunegala', NULL, '715240143', 13, '47', '', '', '', '2020-09-03 05:32:10'),
(337, '368', 'MR P.G.D.P.WIMALARATHNE', '91318339v', 'Dilanimale2@gmail.com', 'Male', '1991-11-13', 'AD001', 'Graduate Trainee', '2019-08-01', 'No 44 .sewaua uyana, mahawela’ matale', NULL, '716092470', 6, '47', '', '', '', '2020-09-03 05:32:10'),
(307, '76', 'B.H.A.U.RUPIKA  JAYATHILAKE', '915092748V', '', 'Female', '1991-09-01', 'DE009', 'MANAGEMENT SERVISE OFFICER', '0000-00-00', 'NO 65,KATAWALA, MADAWALA-ULPOTHA', NULL, '', 6, '32', '', '', '', '2020-09-03 05:28:25'),
(325, '356', 'MRS M.H.M.T.M.DOBAWELA', '917002029v', 'Dombawelatm @ gmail.com', 'Female', '1991-07-18', 'AD001', 'Graduate Trainee', '2019-08-01', 'Hurigolla,Dombawela,Mahawela', NULL, '711348356', 6, '47', '', '', '', '2020-09-03 05:31:12'),
(521, '172', 'Miss.B.H.M.A.Sadamalee', '917392595V', 'arundathisadamali@gmail.com', 'Female', '1991-08-26', 'SM013', 'Entreprenureship Development Training Officer', '2018-02-15', 'No.95, Nishshanka Mawatha , Dambulla .', NULL, '703294226', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(85, '360', 'W.D.S.K Manathunga', '918601414V', 'sanjeewanimanathunga@gmail.com', 'Female', '1991-12-25', 'ENG010', 'GRADUATE TRAINEE', '2019-08-01', 'No.42/2, Kohobiliwela, Matale', NULL, '788382085', 6, '6', '', '', '', '2020-08-28 10:29:38'),
(77, '217', 'W.K.N.T. Weerasingha', '920020275v ', 'thilinaweerasinha@gamail.com', 'Male', '0000-00-00', 'AG008', 'Office Employees Service', '0000-00-00', 'Daya Sewana,Nadugala,     Matara', NULL, '719453511', 13, '201', '', '', '', '2020-08-28 10:18:12'),
(502, '853', 'H.M.Sahib', '920380760v', NULL, 'Male', '1992-02-07', 'CO011', 'Investigation officer', '2018-01-15', 'Koolankulam, chilawathrai, mannar', NULL, '0715 950866', 6, '182', '', '', '', '2020-09-03 05:56:11'),
(527, '327', ' Mrs.L.W.M.S.Wijerathne', '926930672V', 'madhushishanika5@gmail.com', 'Female', '1992-07-11', 'SM013', 'Graduate Trainee', '2019-08-01', 'Kadiharaya , Bamunakotuwa , Kurunagala .', NULL, '717944603', 6, '116', '', '', '', '2020-09-08 06:45:22'),
(580, '236', 'Mrs.A.A.D.SARALA NILUKSHIKA', '937911025V', 'sharalanilukshika@gmail.com', 'Female', '1993-10-17', 'SA007', 'OFFICE ASSISTANT', '2018-04-16', '', NULL, '712805324', 13, '231', '', '', '', '2020-09-08 07:29:05'),
(525, '427', ' Miss. K.D.H.Wickramarathne', '938021007V ', 'dulakshihacinthara59@gmail.com', 'Female', '1993-10-28', 'SM013', 'Office Work Assistant', '2018-10-03', '58/6, Dodandeniya , Matale .', NULL, '719263875', 13, '116', '', '', '', '2020-09-08 06:45:22'),
(329, '328', 'MISS  Y.G.A.D.SAMARANAKE ', '948202875v', '', 'Female', '1994-11-15', 'AD001', 'K.k.S', '2019-08-28', 'Welikanda, danumawa, alawathuwala', NULL, '716377868', 13, '47', '', '', '', '2020-09-03 05:31:30'),
(488, '98', 'P.B.W.N.Mahesha', '951233099V', 'wasikamahesha@gmail.com', 'Male', '1995-05-02', 'AC002', 'OEA', '2014-11-18', 'Ruwanvilla,Udahoaupe,Kahawatta.', NULL, '711702535', 13, '19', '', '', '', '2020-09-03 05:52:36'),
(1, 'Admin', 'WMSDS ADMIN', 'admin@wmsds', 'adminwmsds@gmail.com', '', '1970-01-01', '', '', '0000-00-00', 'Matale District Secretariat', '', '066222222', 1000, '', 'imgbackground.png', 'assets/profile_images/imgbackground.png', 'image/png', '2020-05-29 09:27:15');

-- --------------------------------------------------------

--
-- Table structure for table `tblleaves`
--

CREATE TABLE `tblleaves` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(110) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `leave_days` float NOT NULL,
  `ToDate` date NOT NULL,
  `FromDate` date NOT NULL,
  `Description` mediumtext CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `AdminRemarkDate` varchar(120) DEFAULT NULL,
  `Status` int(1) DEFAULT NULL,
  `ActingRemark` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `ActingRemarkDate` varchar(45) DEFAULT NULL,
  `ActingStatus` int(11) NOT NULL,
  `SupervicerRemark` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `SupervicerRemarkDate` varchar(45) DEFAULT NULL,
  `SupervicerStatus` int(11) NOT NULL,
  `IsRead` int(1) DEFAULT NULL,
  `NIC` varchar(15) NOT NULL,
  `acting_empID` varchar(15) NOT NULL,
  `approve_officer` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleaves`
--

INSERT INTO `tblleaves` (`id`, `LeaveType`, `leave_days`, `ToDate`, `FromDate`, `Description`, `PostingDate`, `AdminRemark`, `AdminRemarkDate`, `Status`, `ActingRemark`, `ActingRemarkDate`, `ActingStatus`, `SupervicerRemark`, `SupervicerRemarkDate`, `SupervicerStatus`, `IsRead`, `NIC`, `acting_empID`, `approve_officer`) VALUES
(2, 'Casual', 1, '2020-06-29', '2020-06-28', 'personal', '2020-06-25 10:06:20', '', '2020-06-25 16:05:05 ', 1, '', '2020-06-25 16:03:39 ', 1, '', '2020-06-25 16:03:58 ', 1, 1, '977772354v', '300', '100'),
(3, 'Casual', 1, '2020-06-29', '2020-08-09', 'cccc', '2020-06-25 10:09:17', '', '2020-07-23 10:23:30 ', 1, NULL, '', 0, NULL, NULL, 0, 1, '885291287v', '200', '100'),
(5, 'Casual', 1, '2020-06-30', '2020-08-04', 'පෞද්ගලික', '2020-08-02 05:58:14', '', '2020-06-26 11:31:40 ', 1, '', '2020-06-26 11:29:16 ', 1, '', '2020-06-26 11:30:37 ', 1, 1, '845951888v', '300', '100'),
(6, 'Casual', 1, '2020-06-30', '2020-08-09', 'personal', '2020-08-10 06:06:55', '', '2020-07-23 10:24:09 ', 1, '', '2020-06-26 11:37:31 ', 1, NULL, NULL, 0, 1, '885291287v', '50', '100'),
(9, 'Medical', 3, '2020-07-15', '2020-07-10', 'vcbc', '2020-07-07 03:51:26', NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, 1, '895850063v', '20', '100'),
(10, 'Casual', 1, '2020-07-08', '2020-07-07', 'personal', '2020-07-07 08:36:54', NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, 1, '885291287v', '20', '100'),
(11, 'Casual', 1, '2020-08-03', '2020-08-02', 'Private', '2020-07-31 06:27:45', NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, 1, '895850063v', '300', '100'),
(12, 'Casual', 2.5, '2020-08-20', '2020-08-18', 'xxx', '2020-08-13 05:57:40', NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, 0, '895850063v', '300', '100'),
(13, 'Casual', 5, '2020-08-28', '2020-08-24', 'fffffffffffffff', '2020-08-13 06:26:02', NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, 1, '895850063v', '300', '100');

-- --------------------------------------------------------

--
-- Table structure for table `tblleavetype`
--

CREATE TABLE `tblleavetype` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `Description` mediumtext CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblleavetype`
--

INSERT INTO `tblleavetype` (`id`, `LeaveType`, `Description`, `CreationDate`) VALUES
(1, 'Casual', 'Casual Leave', '2020-06-16 08:00:56'),
(2, 'Medical', 'Medical Leave', '2020-06-16 08:01:08'),
(3, 'Other', 'other', '2020-08-12 08:56:26');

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
(1111, 10, 9, 1),
(2222, 8, 8, 1),
(3333, 12, 8, 2),
(3333, 12, 9, 2),
(5555, 12, 8, 2),
(5555, 12, 9, 2),
(123456789, 2, 7, 1),
(617072998, 12, 8, 2),
(617072998, 12, 9, 2),
(667530660, 3, 7, 1),
(725983581, 10, 9, 1),
(858640032, 7, 7, 3),
(895850063, 7, 7, 3),
(197601502501, 2, 7, 1),
(197732003148, 8, 8, 1);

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
(1, 'Senior Level', 'District Secretary'),
(2, 'Senior Level', 'Additional DS/Additional DS(Land)/Chef Internal Auditor/Distrct Eng/Director(Planning)'),
(3, 'Senior Level', 'Assistant DS/Assistant Director(planning)/Assistant Director(Super grade)'),
(4, 'Tertiary Level', 'Administrative Officer(AO)'),
(5, 'Tertiary level', 'Government Translator(S/E)/Government Translator(S/T)/ICT Officer'),
(6, 'Secondary', 'Secondary Officers(ICTA /MA /DO /OTHER)'),
(7, 'Secondary', 'Leave Management System Operator'),
(8, 'Secondary', 'Store Management System Operator'),
(9, 'Secondary', 'Record Room Management System Operator'),
(10, 'Secondary', 'Postal Management System Operator'),
(11, 'Senior Level ', 'Cheif Accountant/Accountant'),
(12, 'Secondary', 'Cheif Clark'),
(13, 'Primary', 'Driver/Electrical technician/OES/OES(Departmental)/Circuit Keeper');

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_categories`
--

CREATE TABLE `tblstores_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_description` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_categories`
--

INSERT INTO `tblstores_categories` (`category_id`, `category_name`, `category_description`, `status`) VALUES
(1, 'Office Stationary', 'Office Stationary', 1),
(2, 'Electronics Items', 'Electronics Items', 1),
(4, 'Printers', 'Printers', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_items`
--

CREATE TABLE `tblstores_items` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `uom_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `total_qty` float NOT NULL,
  `buffer_stock` float NOT NULL,
  `reorder_quantity` float NOT NULL,
  `reorder_level` float NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1,
  `deleted` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_items`
--

INSERT INTO `tblstores_items` (`item_id`, `item_name`, `description`, `uom_id`, `category_id`, `total_qty`, `buffer_stock`, `reorder_quantity`, `reorder_level`, `date`, `status`, `deleted`) VALUES
(1, 'CR 1', 'CR 1', 3, 1, 295, 5, 100, 10, '2020-09-08 04:26:57', 1, 0),
(2, 'A3 sheets', 'A3 sheets', 1, 1, 48, 10, 50, 15, '2020-09-08 04:27:27', 1, 0),
(3, 'A4 sheets', 'A4 sheets', 1, 1, 49, 10, 50, 15, '2020-09-08 04:27:52', 1, 0),
(4, 'Legal Sheets', 'Legal Sheets', 1, 1, 47, 10, 50, 15, '2020-09-08 04:28:14', 1, 0),
(5, 'Pen -Blue', 'Pen -Blue', 3, 1, 295, 50, 250, 75, '2020-09-08 04:28:39', 1, 0),
(6, 'Pen -Black', 'Pen -Black', 3, 1, 249, 50, 300, 75, '2020-09-08 04:29:04', 1, 0),
(7, 'Marker Pen', 'Marker Pen', 3, 1, 98, 5, 50, 15, '2020-09-08 04:29:34', 1, 0),
(8, 'Ink Pad', 'Ink Pad', 3, 1, 30, 4, 20, 10, '2020-09-08 04:30:03', 1, 0),
(9, 'Ink Bottle', 'Ink Bottle', 3, 1, 27, 4, 20, 10, '2020-09-08 04:30:25', 1, 0),
(10, '1\'\' sellotape', '1\'\' sellotape', 3, 1, 145, 20, 175, 50, '2020-09-08 04:30:54', 1, 0),
(11, 'Double tape', 'Double tape', 3, 1, 99, 10, 150, 25, '2020-09-08 04:31:28', 1, 0),
(12, 'Pencil', 'Pencil', 4, 1, 288, 50, 300, 75, '2020-09-08 04:31:54', 1, 0),
(13, 'Stapler Machine', 'Stapler Machine', 3, 1, 49, 5, 25, 10, '2020-09-08 04:32:37', 1, 0),
(14, '369 Stapler pin', '369 Stapler pin', 4, 1, 198, 25, 75, 50, '2020-09-08 04:33:12', 1, 0),
(15, 'Box File', 'Box File', 3, 1, 297, 20, 100, 50, '2020-09-08 04:33:37', 1, 0),
(16, 'File Folder', 'File Folder', 3, 1, 50, 15, 100, 30, '2020-09-08 04:34:05', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_order`
--

CREATE TABLE `tblstores_order` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `dept_id` varchar(15) NOT NULL,
  `status` int(11) NOT NULL,
  `ordered_date` datetime NOT NULL DEFAULT current_timestamp(),
  `approved_date` datetime NOT NULL,
  `issue_date` datetime NOT NULL,
  `issue_status` int(11) NOT NULL,
  `comment` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_order`
--

INSERT INTO `tblstores_order` (`id`, `order_id`, `dept_id`, `status`, `ordered_date`, `approved_date`, `issue_date`, `issue_status`, `comment`) VALUES
(1, 1, 'AD001', 1, '2020-09-11 11:48:57', '2020-09-11 11:19:09', '2020-09-11 11:02:09', 1, ''),
(2, 2, 'AD001', 1, '2020-09-11 11:49:13', '2020-09-11 11:38:09', '2020-09-11 11:17:09', 1, ''),
(3, 3, 'AD001', 1, '2020-09-11 11:49:29', '2020-09-11 11:41:09', '2020-09-11 11:04:09', 1, ''),
(4, 4, 'AD001', 1, '2020-09-11 11:49:42', '2020-09-11 11:45:09', '2020-09-11 15:31:09', 1, ''),
(5, 5, 'AD001', 1, '2020-09-11 11:50:16', '2020-09-11 11:48:09', '0000-00-00 00:00:00', 0, ''),
(6, 6, 'TR004', 0, '2020-09-11 11:50:47', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, ''),
(7, 7, 'TR004', 0, '2020-09-11 11:51:03', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, ''),
(8, 8, 'TR004', 0, '2020-09-11 11:51:17', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, ''),
(9, 9, 'TR004', 1, '2020-09-15 10:18:43', '2020-09-15 10:48:09', '2020-09-15 10:48:09', 1, 'comment');

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_order_items`
--

CREATE TABLE `tblstores_order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` varchar(20) NOT NULL,
  `order_quantity` int(11) NOT NULL,
  `approved_quantity` int(11) NOT NULL,
  `issue_quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_order_items`
--

INSERT INTO `tblstores_order_items` (`id`, `order_id`, `item_id`, `order_quantity`, `approved_quantity`, `issue_quantity`) VALUES
(1, 1, '1', 2, 2, 2),
(3, 1, '11', 1, 1, 1),
(2, 1, '5', 5, 5, 5),
(4, 2, '1', 1, 1, 1),
(6, 2, '10', 2, 2, 2),
(7, 2, '15', 3, 3, 3),
(5, 2, '3', 1, 1, 1),
(10, 3, '10', 3, 3, 3),
(11, 3, '12', 2, 2, 2),
(8, 3, '2', 2, 2, 2),
(9, 3, '7', 2, 2, 2),
(13, 4, '12', 5, 5, 5),
(14, 4, '13', 1, 1, 1),
(15, 4, '14', 1, 1, 1),
(12, 4, '6', 1, 1, 1),
(18, 5, '14', 1, 1, 0),
(16, 5, '4', 2, 2, 0),
(17, 5, '9', 3, 3, 0),
(19, 6, '1', 3, 0, 0),
(23, 6, '11', 1, 0, 0),
(24, 6, '14', 1, 0, 0),
(20, 6, '5', 1, 0, 0),
(21, 6, '6', 1, 0, 0),
(22, 6, '7', 2, 0, 0),
(26, 7, '12', 5, 0, 0),
(27, 7, '15', 10, 0, 0),
(25, 7, '4', 1, 0, 0),
(28, 8, '1', 5, 0, 0),
(29, 8, '8', 5, 0, 0),
(30, 9, '1', 2, 2, 2),
(32, 9, '12', 8, 5, 5),
(31, 9, '4', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_receive_items`
--

CREATE TABLE `tblstores_receive_items` (
  `received_item_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `invoice_no` varchar(150) NOT NULL,
  `quantity` float(10,2) NOT NULL,
  `rate` float(10,2) NOT NULL,
  `issue_qty` int(11) NOT NULL,
  `received_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_receive_items`
--

INSERT INTO `tblstores_receive_items` (`received_item_id`, `item_id`, `supplier_id`, `invoice_no`, `quantity`, `rate`, `issue_qty`, `received_date`) VALUES
(1, 1, 1, '1/1/1/1', 300.00, 200.00, 298, '2020-09-11'),
(2, 2, 1, '1/1/1/1', 50.00, 250.00, 48, '2020-09-11'),
(3, 3, 1, '1/1/1/1', 50.00, 275.00, 49, '2020-09-11'),
(4, 4, 1, '1/1/1/1', 50.00, 300.00, 49, '2020-09-11'),
(5, 5, 1, '1/1/1/1', 300.00, 15.00, 295, '2020-09-11'),
(6, 6, 2, '1/1/1/2', 100.00, 12.00, 99, '2020-09-14'),
(7, 7, 2, '1/1/1/2', 100.00, 45.00, 98, '2020-09-14'),
(8, 8, 2, '1/1/1/2', 30.00, 150.00, 0, '2020-09-14'),
(9, 9, 2, '1/1/1/2', 30.00, 200.00, 27, '2020-09-14'),
(10, 10, 2, '1/1/1/2', 50.00, 25.00, 47, '2020-09-14'),
(11, 11, 3, '1/1/1/3', 50.00, 45.00, 49, '2020-09-17'),
(12, 12, 3, '1/1/1/3', 300.00, 12.00, 295, '2020-09-17'),
(13, 13, 3, '1/1/1/3', 50.00, 45.00, 49, '2020-09-17'),
(14, 14, 3, '1/1/1/3', 30.00, 35.00, 0, '2020-09-17'),
(15, 15, 3, '1/1/1/3', 300.00, 200.00, 297, '2020-09-17'),
(16, 16, 3, '1/1/1/3', 50.00, 150.00, 0, '2020-09-17'),
(17, 6, 5, '1/1/1/4', 150.00, 15.00, 0, '2020-09-22'),
(18, 10, 5, '1/1/1/4', 100.00, 35.00, 0, '2020-09-22'),
(19, 14, 5, '1/1/1/4', 150.00, 45.00, 149, '2020-09-22'),
(20, 11, 1, '1/1/1/5', 50.00, 45.00, 0, '2020-09-10'),
(21, 14, 3, '1/1/1/6', 10.00, 45.00, 0, '2021-02-02'),
(22, 14, 3, '1/1/1/6', 10.00, 45.00, 0, '2021-02-02');

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_stock_book`
--

CREATE TABLE `tblstores_stock_book` (
  `stock_book_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `received_issued_date` date NOT NULL,
  `received_issued_name` varchar(150) NOT NULL,
  `order_invoice_no` varchar(150) NOT NULL,
  `received_qty` int(11) NOT NULL,
  `issue_qty` int(11) NOT NULL,
  `total_qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_stock_book`
--

INSERT INTO `tblstores_stock_book` (`stock_book_id`, `item_id`, `received_issued_date`, `received_issued_name`, `order_invoice_no`, `received_qty`, `issue_qty`, `total_qty`) VALUES
(1, 1, '2019-09-11', 'Atles', '1/1/1/1', 300, 0, 0),
(2, 2, '2020-09-11', 'Atles', '1/1/1/1', 50, 0, 0),
(3, 3, '2020-09-11', 'Atles', '1/1/1/1', 50, 0, 0),
(4, 4, '2020-09-11', 'Atles', '1/1/1/1', 50, 0, 0),
(5, 5, '2020-09-11', 'Atles', '1/1/1/1', 300, 0, 0),
(6, 6, '2020-09-14', 'Weerodara', '1/1/1/2', 100, 0, 0),
(7, 7, '2020-09-14', 'Weerodara', '1/1/1/2', 100, 0, 0),
(8, 8, '2020-09-14', 'Weerodara', '1/1/1/2', 30, 0, 0),
(9, 9, '2020-09-14', 'Weerodara', '1/1/1/2', 30, 0, 0),
(10, 10, '2020-09-14', 'Weerodara', '1/1/1/2', 50, 0, 0),
(17, 6, '2020-09-22', 'AOPO', '1/1/1/4', 150, 0, 0),
(18, 10, '2020-09-22', 'AOPO', '1/1/1/4', 100, 0, 0),
(19, 14, '2020-09-22', 'AOPO', '1/1/1/4', 150, 0, 0),
(20, 1, '2020-09-11', 'Admin', 'AD0011', 0, 2, 0),
(21, 11, '2020-09-11', 'Admin', 'AD0011', 0, 1, 0),
(22, 5, '2020-09-11', 'Admin', 'AD0011', 0, 5, 0),
(23, 1, '2020-09-11', 'Admin', 'AD0012', 0, 1, 0),
(24, 10, '2020-09-11', 'Admin', 'AD0012', 0, 2, 0),
(25, 15, '2020-09-11', 'Admin', 'AD0012', 0, 3, 0),
(26, 3, '2020-09-11', 'Admin', 'AD0012', 0, 1, 0),
(27, 10, '2020-09-11', 'Admin', 'AD0013', 0, 3, 0),
(28, 12, '2020-09-11', 'Admin', 'AD0013', 0, 2, 0),
(29, 2, '2020-09-11', 'Admin', 'AD0013', 0, 2, 0),
(30, 7, '2020-09-11', 'Admin', 'AD0013', 0, 2, 0),
(31, 11, '2020-09-10', 'Atles', '1/1/1/5', 50, 0, 0),
(34, 12, '2020-09-11', 'Admin', 'AD0014', 0, 5, 0),
(35, 13, '2020-09-11', 'Admin', 'AD0014', 0, 1, 0),
(36, 14, '2020-09-11', 'Admin', 'AD0014', 0, 1, 0),
(37, 6, '2020-09-11', 'Admin', 'AD0014', 0, 1, 0),
(38, 1, '2020-09-15', 'Training  Division', 'TR0049', 0, 2, 0),
(39, 12, '2020-09-15', 'Training  Division', 'TR0049', 0, 5, 0),
(40, 4, '2020-09-15', 'Training  Division', 'TR0049', 0, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_suppliers`
--

CREATE TABLE `tblstores_suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(150) NOT NULL,
  `supplier_address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_suppliers`
--

INSERT INTO `tblstores_suppliers` (`supplier_id`, `supplier_name`, `supplier_address`, `phone`, `mobile`, `email`, `created_date`, `status`) VALUES
(1, 'Atles', 'Colombo 1', '0112123456', '0771234567', 'atles@gmail.com', '2020-07-07 08:25:13', 1),
(2, 'Weerodara', 'Colombo 2', '0114567890', '0771237870', 'weerodara@gmail.com', '2020-07-07 08:25:48', 1),
(3, 'Promate', 'Colombo 3', '0664569872', '0771234570', 'promate@gmail.com', '2020-07-07 08:26:37', 1),
(4, 'Great Wall', 'Colombo 4', '0662212345', '0771237844', 'greatwall@gmail.com', '2020-07-07 08:27:24', 1),
(5, 'AOPO', 'Matale', '0662212346', '0771237855', 'aopo@gmail.com', '2020-07-07 08:31:14', 1),
(6, 'Rotomac', 'Matale', '0662215647', '0771237857', 'rotomac@gmail.com', '2020-07-07 08:31:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblstores_uom`
--

CREATE TABLE `tblstores_uom` (
  `uom_id` int(11) NOT NULL,
  `uom_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstores_uom`
--

INSERT INTO `tblstores_uom` (`uom_id`, `uom_name`, `description`, `status`) VALUES
(1, 'Bundle', 'Bundle', 1),
(2, 'Packs', 'Packs', 1),
(3, 'No\'s', 'No\'s', 1),
(4, 'Packets', 'Packets', 1),
(5, 'Kg', 'Kilogram', 1),
(6, 'Meters', 'Meters', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblsubject`
--

CREATE TABLE `tblsubject` (
  `id` int(11) NOT NULL,
  `dep_id` int(11) NOT NULL,
  `sub_id` varchar(5) NOT NULL,
  `sub_name` varchar(200) NOT NULL,
  `emp_no` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblsubject`
--

INSERT INTO `tblsubject` (`id`, `dep_id`, `sub_id`, `sub_name`, `emp_no`) VALUES
(1, 1, '1', 'Income Certificate', '300'),
(9, 1, '9', 'zzz', '20'),
(2, 2, '2', 'Pension', '400'),
(7, 2, '7', 'Procument', '102'),
(8, 3, '8', 'Projects', '300'),
(10, 4, '10', 'Masters Degree', '200'),
(12, 4, '11', 'DO Training (13/05/06)', '50'),
(13, 4, '13', 'New Training ', '50');

-- --------------------------------------------------------

--
-- Table structure for table `vms_meet`
--

CREATE TABLE `vms_meet` (
  `id` int(11) NOT NULL,
  `nic` varchar(15) NOT NULL,
  `dep_id` int(11) NOT NULL,
  `sub_id` int(11) NOT NULL,
  `ReasontoMeet` varchar(120) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `remark` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `EnterDate` datetime NOT NULL DEFAULT current_timestamp(),
  `outtime` datetime NOT NULL,
  `feedback` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vms_meet`
--

INSERT INTO `vms_meet` (`id`, `nic`, `dep_id`, `sub_id`, `ReasontoMeet`, `remark`, `EnterDate`, `outtime`, `feedback`) VALUES
(1, '1111v', 1, 9, 'dffsf', NULL, '2020-07-09 09:57:09', '2020-07-09 12:17:07', ''),
(2, '1234v', 1, 1, 'ආදායම් සහතික ලබා ගැනීම', NULL, '2020-07-10 11:23:22', '0000-00-00 00:00:00', NULL),
(13, '1234v', 1, 1, 'ආදායම් සහතික ලබා ගැනීම', NULL, '2020-07-10 11:39:18', '0000-00-00 00:00:00', NULL),
(14, '1234v', 1, 9, 'Regitration', NULL, '2020-07-10 11:39:38', '0000-00-00 00:00:00', NULL),
(15, '200167902670', 1, 9, 'ඉඩම් ආරවුල්', NULL, '2020-07-10 11:40:08', '0000-00-00 00:00:00', NULL),
(16, '1234v', 1, 1, 'Regitration', NULL, '2020-07-10 11:40:38', '0000-00-00 00:00:00', NULL),
(17, '1234v', 1, 1, 'ආදායම් සහතික ලබා ගැනීම', NULL, '2020-07-10 11:41:14', '0000-00-00 00:00:00', NULL),
(18, '200167902670', 1, 9, 'Regitration', NULL, '2020-07-10 11:43:23', '0000-00-00 00:00:00', NULL),
(19, '200167902670', 1, 1, 'ආදායම් සහතික ලබා ගැනීම', NULL, '2020-07-10 11:43:57', '0000-00-00 00:00:00', NULL),
(20, '1234v', 1, 9, 'wwwwww', NULL, '2020-07-10 11:44:15', '0000-00-00 00:00:00', NULL),
(21, '200167902670', 1, 1, 'අදායම් බලපත්‍ර ලබා ගැනීම', NULL, '2020-07-10 11:44:50', '0000-00-00 00:00:00', NULL),
(22, '200167902670', 1, 9, 'sssssss', NULL, '2020-07-10 11:45:06', '0000-00-00 00:00:00', ''),
(23, '1234v', 1, 1, 'wwwwww', NULL, '2020-07-10 11:45:23', '0000-00-00 00:00:00', ''),
(24, '200167902670', 1, 1, 'dffsf', NULL, '2020-06-10 11:03:33', '0000-00-00 00:00:00', NULL),
(25, '200167902670', 4, 10, 'test ', NULL, '2020-08-12 16:11:20', '0000-00-00 00:00:00', NULL),
(26, '200167902670', 0, 0, '', NULL, '2005-01-01 04:56:10', '0000-00-00 00:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vms_reasons`
--

CREATE TABLE `vms_reasons` (
  `id` int(11) NOT NULL,
  `reasons` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vms_reasons`
--

INSERT INTO `vms_reasons` (`id`, `reasons`) VALUES
(1, 'ආදායම් සහතික ලබා ගැනීම'),
(2, 'ඉඩම් ආරවුල්'),
(4, 'Regitration'),
(15, 'wwwwww'),
(16, 'අදායම් බලපත්‍ර ලබා ගැනීම'),
(17, 'sssssss'),
(18, 'dffsf'),
(19, 'test '),
(20, '');

-- --------------------------------------------------------

--
-- Table structure for table `vms_visitor`
--

CREATE TABLE `vms_visitor` (
  `ID` int(5) NOT NULL,
  `FullName` varchar(120) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `nic` varchar(15) NOT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(11) DEFAULT NULL,
  `Institute` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `gs_division` varchar(40) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `Address` varchar(250) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `EnterDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vms_visitor`
--

INSERT INTO `vms_visitor` (`ID`, `FullName`, `nic`, `Email`, `MobileNumber`, `Institute`, `gs_division`, `Address`, `EnterDate`) VALUES
(1, 'fdfd', '1111v', NULL, 123, NULL, 'matale', 'matale', '2020-07-09 04:27:09'),
(2, 'චතුරි පෙරේරා', '1234v', NULL, 774145123, '', 'දොඩම්දෙනිය', '', '2020-07-10 05:53:22'),
(3, 'මායා ෙනලුම්', '23456v', NULL, 774145123, '', 'dambulla', '', '2020-07-10 05:56:09'),
(4, 'nilma chi', '200167902670', NULL, 22, '', 'දොඩම්දෙනිය', '', '2020-07-10 05:56:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `files_file`
--
ALTER TABLE `files_file`
  ADD PRIMARY KEY (`sub_id`,`file_no`,`emp_no`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `inv_catagory`
--
ALTER TABLE `inv_catagory`
  ADD PRIMARY KEY (`catid`);

--
-- Indexes for table `inv_item`
--
ALTER TABLE `inv_item`
  ADD PRIMARY KEY (`itemid`);

--
-- Indexes for table `inv_repair`
--
ALTER TABLE `inv_repair`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `inv_rep_item`
--
ALTER TABLE `inv_rep_item`
  ADD PRIMARY KEY (`repitemid`);

--
-- Indexes for table `inv_sub_item`
--
ALTER TABLE `inv_sub_item`
  ADD PRIMARY KEY (`subitemid`);

--
-- Indexes for table `inv_supplier`
--
ALTER TABLE `inv_supplier`
  ADD PRIMARY KEY (`supid`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`userName`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `postal_address`
--
ALTER TABLE `postal_address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `postal_letter_details`
--
ALTER TABLE `postal_letter_details`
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
-- Indexes for table `tblleaves`
--
ALTER TABLE `tblleaves`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `tblstores_categories`
--
ALTER TABLE `tblstores_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tblstores_items`
--
ALTER TABLE `tblstores_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `uom_id` (`uom_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `tblstores_order`
--
ALTER TABLE `tblstores_order`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tblstores_order_items`
--
ALTER TABLE `tblstores_order_items`
  ADD PRIMARY KEY (`order_id`,`item_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tblstores_receive_items`
--
ALTER TABLE `tblstores_receive_items`
  ADD PRIMARY KEY (`received_item_id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `tblstores_stock_book`
--
ALTER TABLE `tblstores_stock_book`
  ADD PRIMARY KEY (`stock_book_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `tblstores_suppliers`
--
ALTER TABLE `tblstores_suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `tblstores_uom`
--
ALTER TABLE `tblstores_uom`
  ADD PRIMARY KEY (`uom_id`);

--
-- Indexes for table `tblsubject`
--
ALTER TABLE `tblsubject`
  ADD PRIMARY KEY (`dep_id`,`sub_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `vms_meet`
--
ALTER TABLE `vms_meet`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `vms_reasons`
--
ALTER TABLE `vms_reasons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vms_visitor`
--
ALTER TABLE `vms_visitor`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `files_file`
--
ALTER TABLE `files_file`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inv_catagory`
--
ALTER TABLE `inv_catagory`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inv_item`
--
ALTER TABLE `inv_item`
  MODIFY `itemid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inv_repair`
--
ALTER TABLE `inv_repair`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inv_rep_item`
--
ALTER TABLE `inv_rep_item`
  MODIFY `repitemid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inv_sub_item`
--
ALTER TABLE `inv_sub_item`
  MODIFY `subitemid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=230;

--
-- AUTO_INCREMENT for table `postal_address`
--
ALTER TABLE `postal_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `postal_letter_details`
--
ALTER TABLE `postal_letter_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=639;

--
-- AUTO_INCREMENT for table `tblleaves`
--
ALTER TABLE `tblleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
-- AUTO_INCREMENT for table `tblstores_categories`
--
ALTER TABLE `tblstores_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblstores_items`
--
ALTER TABLE `tblstores_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblstores_order`
--
ALTER TABLE `tblstores_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblstores_order_items`
--
ALTER TABLE `tblstores_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tblstores_receive_items`
--
ALTER TABLE `tblstores_receive_items`
  MODIFY `received_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tblstores_stock_book`
--
ALTER TABLE `tblstores_stock_book`
  MODIFY `stock_book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tblstores_suppliers`
--
ALTER TABLE `tblstores_suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblstores_uom`
--
ALTER TABLE `tblstores_uom`
  MODIFY `uom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblsubject`
--
ALTER TABLE `tblsubject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vms_meet`
--
ALTER TABLE `vms_meet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `vms_reasons`
--
ALTER TABLE `vms_reasons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `vms_visitor`
--
ALTER TABLE `vms_visitor`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
