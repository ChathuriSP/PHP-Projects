-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2020 at 12:21 PM
-- Server version: 5.6.17
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `doms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'VMSadmin', '202cb962ac59075b964b07152d234b70', '2020-07-13 05:22:45');

-- --------------------------------------------------------

--
-- Table structure for table `do_ad_programs`
--

CREATE TABLE IF NOT EXISTS `do_ad_programs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nic` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `program` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `program_date` date NOT NULL,
  `program_place` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`nic`,`program_date`),
  UNIQUE KEY `id` (`id`),
  UNIQUE KEY `id_2` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=105 ;

--
-- Dumping data for table `do_ad_programs`
--

INSERT INTO `do_ad_programs` (`id`, `nic`, `program`, `program_date`, `program_place`, `modified`, `status`) VALUES
(42, '2222v', '', '0000-00-00', '', '2020-09-03 14:01:51', 1),
(1, '2222v', 'dfsg', '2020-01-01', 'fgsdf', '2020-09-02 15:17:43', 1),
(3, '2222v', 'df', '2020-01-03', 'sgfghfghfghfhggf', '2020-09-02 15:17:43', 1),
(4, '2222v', 'dsfgf', '2020-01-10', 'dfsg', '2020-09-02 15:17:43', 1),
(2, '2222v', 'sf', '2020-01-15', 'dfs', '2020-09-02 15:17:43', 1),
(13, '2222v', 'sdv', '2020-02-01', 'sdfdv', '2020-09-03 14:01:50', 1),
(14, '2222v', 'sdv', '2020-02-02', 'sdv', '2020-09-03 14:01:50', 1),
(15, '2222v', '', '2020-02-03', '', '2020-09-03 14:01:50', 1),
(16, '2222v', '', '2020-02-04', '', '2020-09-03 14:01:50', 1),
(17, '2222v', 'dsv', '2020-02-05', 'sdv', '2020-09-03 14:01:50', 1),
(18, '2222v', '', '2020-02-06', '', '2020-09-03 14:01:50', 1),
(19, '2222v', '', '2020-02-07', '', '2020-09-03 14:01:50', 1),
(20, '2222v', 'sdv', '2020-02-08', 'sdv', '2020-09-03 14:01:50', 1),
(21, '2222v', '', '2020-02-09', '', '2020-09-03 14:01:50', 1),
(22, '2222v', '', '2020-02-10', '', '2020-09-03 14:01:50', 1),
(23, '2222v', '', '2020-02-11', '', '2020-09-03 14:01:50', 1),
(24, '2222v', '', '2020-02-12', '', '2020-09-03 14:01:50', 1),
(25, '2222v', '', '2020-02-13', '', '2020-09-03 14:01:50', 1),
(26, '2222v', '', '2020-02-14', '', '2020-09-03 14:01:50', 1),
(27, '2222v', '', '2020-02-15', '', '2020-09-03 14:01:50', 1),
(28, '2222v', '', '2020-02-16', '', '2020-09-03 14:01:50', 1),
(29, '2222v', 'sdv', '2020-02-17', 'ds', '2020-09-03 14:01:50', 1),
(30, '2222v', '', '2020-02-18', '', '2020-09-03 14:01:50', 1),
(31, '2222v', '', '2020-02-19', '', '2020-09-03 14:01:50', 1),
(32, '2222v', '', '2020-02-20', '', '2020-09-03 14:01:50', 1),
(33, '2222v', '', '2020-02-21', '', '2020-09-03 14:01:50', 1),
(34, '2222v', 'sdvsd', '2020-02-22', 'sdvsdvs', '2020-09-03 14:01:50', 1),
(35, '2222v', '', '2020-02-23', '', '2020-09-03 14:01:50', 1),
(36, '2222v', '', '2020-02-24', '', '2020-09-03 14:01:50', 1),
(37, '2222v', '', '2020-02-25', '', '2020-09-03 14:01:50', 1),
(38, '2222v', '', '2020-02-26', '', '2020-09-03 14:01:50', 1),
(39, '2222v', '', '2020-02-27', '', '2020-09-03 14:01:51', 1),
(40, '2222v', '', '2020-02-28', '', '2020-09-03 14:01:51', 1),
(41, '2222v', '', '2020-02-29', '', '2020-09-03 14:01:51', 1),
(43, '2222v', 'ggggggggggggggggggg', '2020-09-01', 'dgggggggg', '2020-09-03 15:09:16', 1),
(44, '2222v', 'fsdfgggggggggggsd', '2020-09-02', 'gggggggggggggggg', '2020-09-03 15:09:16', 1),
(45, '2222v', 'erytreyrtr', '2020-09-03', 'retee', '2020-09-03 15:09:16', 1),
(46, '2222v', 'reyryertyert', '2020-09-04', 'rtyrey', '2020-09-03 15:09:16', 1),
(47, '2222v', '', '2020-09-05', '', '2020-09-03 15:09:16', 1),
(48, '2222v', '', '2020-09-06', '', '2020-09-03 15:09:16', 1),
(49, '2222v', '', '2020-09-07', '', '2020-09-03 15:09:16', 1),
(50, '2222v', '', '2020-09-08', '', '2020-09-03 15:09:16', 1),
(51, '2222v', '', '2020-09-09', '', '2020-09-03 15:09:16', 1),
(52, '2222v', '', '2020-09-10', '', '2020-09-03 15:09:16', 1),
(53, '2222v', '', '2020-09-11', '', '2020-09-03 15:09:16', 1),
(54, '2222v', '', '2020-09-12', '', '2020-09-03 15:09:16', 1),
(55, '2222v', '', '2020-09-13', '', '2020-09-03 15:09:16', 1),
(56, '2222v', '', '2020-09-14', '', '2020-09-03 15:09:16', 1),
(57, '2222v', '', '2020-09-15', '', '2020-09-03 15:09:16', 1),
(58, '2222v', '', '2020-09-16', '', '2020-09-03 15:09:16', 1),
(59, '2222v', '', '2020-09-17', '', '2020-09-03 15:09:16', 1),
(60, '2222v', '', '2020-09-18', '', '2020-09-03 15:09:16', 1),
(61, '2222v', '', '2020-09-19', '', '2020-09-03 15:09:16', 1),
(62, '2222v', '', '2020-09-20', '', '2020-09-03 15:09:16', 1),
(63, '2222v', '', '2020-09-21', '', '2020-09-03 15:09:16', 1),
(64, '2222v', '', '2020-09-22', '', '2020-09-03 15:09:16', 1),
(65, '2222v', '', '2020-09-23', '', '2020-09-03 15:09:16', 1),
(66, '2222v', '', '2020-09-24', '', '2020-09-03 15:09:16', 1),
(67, '2222v', '', '2020-09-25', '', '2020-09-03 15:09:16', 1),
(68, '2222v', '', '2020-09-26', '', '2020-09-03 15:09:16', 1),
(69, '2222v', 'tryertrtyrty', '2020-09-27', 'rteyer', '2020-09-03 15:09:16', 1),
(70, '2222v', 'rtytreytrytry', '2020-09-28', 'rtytryrty', '2020-09-03 15:09:16', 1),
(71, '2222v', '', '2020-09-29', '', '2020-09-03 15:09:16', 1),
(72, '2222v', 'rteyter', '2020-09-30', 'erytertret', '2020-09-03 15:09:16', 1),
(73, '2222v', 'sfdf', '2020-10-01', 'sdfd', '2020-09-04 11:54:27', 1),
(74, '2222v', 'sdf', '2020-10-02', 'sfd', '2020-09-04 11:54:27', 1),
(75, '2222v', '', '2020-10-03', '', '2020-09-04 11:54:27', 1),
(76, '2222v', 'sfds', '2020-10-04', 'sfd', '2020-09-04 11:54:28', 1),
(77, '2222v', 'sfd', '2020-10-05', 'sdf', '2020-09-04 11:54:28', 1),
(78, '2222v', 'gdfhdgj', '2020-10-06', 'sfd', '2020-09-04 11:54:28', 1),
(79, '2222v', 'jhhgfjgfk', '2020-10-07', 'zxfjfhj', '2020-09-04 11:54:28', 1),
(80, '2222v', '', '2020-10-08', '', '2020-09-04 11:54:28', 1),
(81, '2222v', '', '2020-10-09', '', '2020-09-04 11:54:28', 1),
(82, '2222v', '', '2020-10-10', '', '2020-09-04 11:54:28', 1),
(83, '2222v', 'fjdhj', '2020-10-11', 'hjfnh', '2020-09-04 11:54:28', 1),
(84, '2222v', '', '2020-10-12', '', '2020-09-04 11:54:28', 1),
(85, '2222v', '', '2020-10-13', '', '2020-09-04 11:54:28', 1),
(86, '2222v', '', '2020-10-14', '', '2020-09-04 11:54:28', 1),
(87, '2222v', 'hfjhj', '2020-10-15', 'fdhj', '2020-09-04 11:54:28', 1),
(88, '2222v', '', '2020-10-16', '', '2020-09-04 11:54:28', 1),
(89, '2222v', '', '2020-10-17', '', '2020-09-04 11:54:28', 1),
(90, '2222v', '', '2020-10-18', '', '2020-09-04 11:54:28', 1),
(91, '2222v', '', '2020-10-19', '', '2020-09-04 11:54:28', 1),
(92, '2222v', '', '2020-10-20', '', '2020-09-04 11:54:28', 1),
(93, '2222v', '', '2020-10-21', '', '2020-09-04 11:54:28', 1),
(94, '2222v', 'jhjjjjjjjj', '2020-10-22', 'jhhhhhhbn', '2020-09-04 11:54:28', 1),
(95, '2222v', '', '2020-10-23', '', '2020-09-04 11:54:28', 1),
(96, '2222v', '', '2020-10-24', '', '2020-09-04 11:54:28', 1),
(97, '2222v', 'hhhhhhhhhhhhh', '2020-10-25', 'hjggggggggggggggggg', '2020-09-04 11:54:28', 1),
(98, '2222v', '', '2020-10-26', '', '2020-09-04 11:54:28', 1),
(99, '2222v', '', '2020-10-27', '', '2020-09-04 11:54:28', 1),
(100, '2222v', '', '2020-10-28', '', '2020-09-04 11:54:28', 1),
(101, '2222v', 'hhhhhhhhh', '2020-10-29', 'hjjjjjjjjjjjjj', '2020-09-04 11:54:28', 1),
(102, '2222v', '', '2020-10-30', '', '2020-09-04 11:54:28', 1),
(103, '2222v', 'jjjjjjjjjjjjjh', '2020-10-31', 'gfffffffffffff', '2020-09-04 11:54:28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `do_ad_program_approval`
--

CREATE TABLE IF NOT EXISTS `do_ad_program_approval` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `appoval` varchar(15) COLLATE utf8_bin NOT NULL,
  `nic` varchar(15) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=3 ;

-- --------------------------------------------------------

--
-- Table structure for table `do_events`
--

CREATE TABLE IF NOT EXISTS `do_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nic` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `event_place` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `approval` varchar(15) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `goal` varchar(1000) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `leadership` varchar(500) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `manipulation` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `target_group` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` varchar(5000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=12 ;

--
-- Dumping data for table `do_events`
--

INSERT INTO `do_events` (`id`, `nic`, `title`, `event_date`, `event_time`, `event_place`, `approval`, `goal`, `leadership`, `manipulation`, `target_group`, `description`, `modified`, `status`) VALUES
(2, '1111v', 'test', '2020-08-28', '05:30:14', '', 'Approved', NULL, NULL, NULL, NULL, NULL, '0000-00-00 00:00:00', 1),
(3, '2222v', 'test', '2020-08-01', '14:33:00', '', 'Approved', 'tet', 'sdf', 'xcv', 'asd', '', '0000-00-00 00:00:00', 2),
(4, '2222v', 'කොවිඩ් ආසාදිත බංගදෙණියේ කාන්තාවගේ තොරතුරු', '2020-08-27', '14:34:00', '', 'Approved', 'මහ බැංකුවේ විදේශ සංචිත කළමනාකරණයට දත්ත කළමනාකරණ පද්ධතියක් සිංගප්පූරුවෙන්', 'ගංජා ප්‍රවාහනය කරමින් සිටි නාවික හමුදා සාමාජිකයින් දෙදෙනෙකු මට්ටක්කුලිය ප්‍රදේශයේ දී අත්අඩංගුවට ගෙන තිබේ.', 'නියෝජ්‍ය පොලිස්පතිවරුන් තිදෙනෙක්, වැඩබලන නියෝජ්‍ය පොලිස්පතිවරයෙක්, ', 'අද (28) පෙරවරු 9.30ට පාර්ලිමේන්තුව රැස්වීමට නියමිත අතර එහිදී සැප්තැම්බර් මස 01 වන දා සිට දෙසැම්බර් මාසය දක්වා\n', 'හලාවත, බංගදෙණිය ප්‍රදේශයෙන් හඳුනාගත් කොවිඩ්-19 ආසාදිත කාන්තාව ඇසුරු කළ පුද්ගලයින් හඳුනාගනිමින් ඔවුන් නිවෙස් තුළ නිරෝධායනයට යොමු කිරීමට පියවර ගනිමින් සිටින බව පුත්තලම සෞඛ්‍ය සේවා අධ්‍යක්ෂ වෛද්‍ය දිනූෂා ප්‍රනාන්දු මහත්මිය පවසයි.\n\nපුත්තලම සෞඛ්‍ය සේවා අධ්‍යක්ෂවරිය සඳහන් කළේ ගැබිණි කාන්තාවක් වන 29 හැවිරිදි ඇය මේ වන විට වැඩිදුර ප්‍රතිකාර සඳහා මුල්ලේරියාව මූලික රෝහල වෙත යොමු කර ඇති බවය.\n\nඩුබායි හි සිට පසුගිය මාසයේ මෙරටට පැමිණි මෙම කාන්තාව නිරෝධායන කාලසීමාව අවසන් කර නිවෙස තුළ නිරෝධායනයට යොමු කර තිබේ.\n\nඒ අතර සිදුකළ පී.සී.ආර් පරීක්ෂණයකට අනුව ඇයට වෛරසය ආසාදනය වී ඇති බව හඳුනාගෙන තිබුණි.\n\nමේ අතර එක්සත් අරාබි එමීර් රාජ්‍යයේ සිට සහ කුවේට් සිට මෙරටට පැමිණ නිරෝධායනයට යොමු කළ පුද්ගලයින් දෙදෙනෙකුට කොවිඩ්-19 ආසාදනය වී ඇති බවට අද හඳුනාගැණුනි.\n\nඒ අනුව මෙරට සමස්ථ කොවිඩ් ආසාදිතයින් සංඛ්‍යාව 2986 දෙනෙකු දක්වා ඉහළ ගොස් ඇති බව රජයේ ප්‍රවෘත්ති දෙපාර්තමේන්තුව පැවසීය.\n\nකෙසේවෙතත් රෝහල් ගතව සිටි ආසාදිතයින් 11 දෙනෙකු අද (27) දිනයේ ද සුවය ලැබිම හේතුවෙන් සුවය ලැබූ සංඛ්‍යාව 2830 දෙනෙකු දක්වා ඉහළ ගොස් තිබේ.\n\nරෝහල්ගතව තවදුරටත් ප්‍රතිකාර ලබන ආසාදිතයින් සංඛ්‍යාව 144 දෙනෙකු වේ.පොලිස් අධිකාරිවරයෙක්, සහකාර පොලිස් අධිකාරුවරුන් 10 දෙනෙක් සහ ප්‍රධාන පොලිස් පරීක්ෂකවරු 6 දෙනෙක් සඳහා ස්ථාන මාරු ලබා දී තිබේ.ශ්‍රී ලංකාවේ වැඩියෙන්ම වාහන තදබදය පවතින ස්ථානය ලෙස කොම්පඤ්ඤවීදිය දුම්රිය ස්ථානය අසල ප්‍රදේශය හඳුනාගෙන ඇති බවත් ඊට විසඳුම් වශයෙන් කොම්පඤ්ඤවීදියේ දුම්රිය ස්ථානය අසල උත්තරානන්ද මාවතේ සහ විනිසුරු අක්බාර් මාවතේ ගුවන් පාලම් ඉදිකිරීමට තීරණය කර ඇති බවත් සම කැබිනට් ප්‍රකාශක අමාත්‍ය උදය ගම්මන්පිල මහතා පවසයි.\n\nඅද (27) පෙරවරුවේ පැවති කැබිනට් තීරණ දැනුම් දීමේ ප්‍රවෘත්ති සාකච්ඡාවේ දී ඔහු මේ බව පැවසයී. මෙම ව්‍යාපෘති සඳහා රුපියල් බිලියන 6ක මුදලක් ඇස්තමේන්තු කර ඇති බව සම කැබිනට් ප්‍රකාශකවරයා මෙහිදී වැඩිදුරටත් කියා සිටියේය.\n\n“ශ්‍රී ලංකාවේ වැඩියෙන්ම වාහන තදබදය පවතින ස්ථානය විදියට කොම්පඤ්ඤවීදිය දුම්රිය ස්ථානය අසල හඳුනාගෙන තියෙනවා. විශේෂයෙන්ම රටේ හදවත බඳු කොළඹ නගරය මැද පැය 3ක 4ක වාහන තදබදයක් ඇති කරන ස්ථානයක් බවට ඒ ස්ථානය හඳුනාගෙන තියෙනවා.“\n\n“ඒ නිසා මහාමාර්ග අමාත්‍යතුමා විසින් ඊට විසඳුමක් විදියට කොම්පඤ්ඤවීදියේ දුම්රිය ස්ථානය අසල තියෙන උත්තරානන්ද මාවතේ මීටර 420 ක දිගින් යුතු, විනිසුරු අක්බාර් මාවතේ මීටර 350 ක දිගින් යුතු ගුවන් පාලම් දෙකක් ඉදිකිරීම සඳහා අමාත්‍ය මණ්ඩලයේ අනුමැතිය ලබා දුන්නා. ඒ සඳහා ඇස්තමේන්තුගත වියදම වෙනවා රුපියල් බිලියන 6ක්.“\n\n“මේ හරහා කොළඹ නගරයේ තියෙන වැඩිම වාහන තදබදය තියෙන ස්ථානයේ ඒ ප්‍රශ්නය නිරාකරණය වෙනු ඇතැයි කියලා අපි කල්පනා කරනවා.“', '0000-00-00 00:00:00', 2),
(5, '2222v', 'fgfdgf', '2020-08-28', '13:49:00', '', 'Approved', 'tet', 'sdf', 'test', 'dewr', '', '2020-08-27 13:50:03', 2),
(6, '2222v', 'fgfdgf', '2020-08-28', '13:49:00', '', 'Approved', 'tet', 'test', 'xcv', '', '', '2020-08-27 14:02:48', 2),
(7, '2222v', 'fgfdgf', '2020-08-28', '13:49:00', '', 'Approved', 'zxdv', 'test', 'test', 'xdf', 'fbhdbc', '2020-08-27 14:05:21', 1),
(8, '2222v', 'fgfdgf', '2020-08-28', '15:13:00', '', 'Approved', 'sdfd', 'sdf', 'sdf', 'xzcv', '', '2020-08-27 14:11:44', 2),
(9, '2222v', ' change the default width of Bootstrap modal box', '2020-08-31', '10:32:00', '', NULL, NULL, NULL, NULL, NULL, NULL, '2020-08-28 10:33:01', 1),
(10, '2222v', 'මෙවලම් උත්සාහ කරන්න', '2020-09-09', '14:19:00', 'ඔබේ භාෂාව සහ ආදාන මෙවලම් තෝරා ටයිප් කිරීම අරඹන්න.', 'Approved', NULL, NULL, NULL, NULL, NULL, '2020-08-28 14:20:09', 1),
(11, '2222v', 'ccccc', '2020-08-31', '15:12:00', 'cccc', NULL, NULL, NULL, NULL, NULL, NULL, '2020-08-28 15:12:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `do_images`
--

CREATE TABLE IF NOT EXISTS `do_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `file_name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `uploaded_on` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('1','0') CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=3 ;

--
-- Dumping data for table `do_images`
--

INSERT INTO `do_images` (`id`, `event_id`, `file_name`, `uploaded_on`, `status`) VALUES
(1, 4, '3.jpg', '2020-08-27 14:15:13', '1'),
(2, 4, '4.jpg', '2020-08-27 14:15:13', '1');

-- --------------------------------------------------------

--
-- Table structure for table `do_program_done_approval`
--

CREATE TABLE IF NOT EXISTS `do_program_done_approval` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `appoval` varchar(15) COLLATE utf8_bin NOT NULL,
  `nic` varchar(15) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`month`,`year`,`nic`),
  UNIQUE KEY `id` (`id`),
  UNIQUE KEY `id_2` (`id`),
  UNIQUE KEY `id_3` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=3 ;

--
-- Dumping data for table `do_program_done_approval`
--

INSERT INTO `do_program_done_approval` (`id`, `month`, `year`, `appoval`, `nic`) VALUES
(1, 8, 2020, 'Approved', '2222v');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `EmpId` varchar(100) NOT NULL,
  `userName` varchar(15) NOT NULL,
  `Password` varchar(180) NOT NULL,
  `roleId` int(1) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`userName`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=27 ;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `EmpId`, `userName`, `Password`, `roleId`, `RegDate`) VALUES
(24, '1', '0000v', '202cb962ac59075b964b07152d234b70', 1, '2020-07-09 09:13:56'),
(21, '20', '1111V', '202cb962ac59075b964b07152d234b70', 10, '2020-07-03 03:49:58'),
(12, '500', '123123', '202cb962ac59075b964b07152d234b70', 6, '2020-06-17 05:58:38'),
(2, 'EmpTest', '1234', '202cb962ac59075b964b07152d234b70', 7, '2020-05-29 09:51:25'),
(6, 'Emp45', '12345', '202cb962ac59075b964b07152d234b70', 10, '2020-06-09 05:52:19'),
(7, 'Emp63', '123456', '202cb962ac59075b964b07152d234b70', 12, '2020-06-09 06:26:20'),
(14, '100', '123456789', '202cb962ac59075b964b07152d234b70', 2, '2020-06-19 08:47:06'),
(4, 'Emp222', '12345678910', '202cb962ac59075b964b07152d234b70', 2, '2020-06-03 07:57:47'),
(22, '25', '2222v', '202cb962ac59075b964b07152d234b70', 8, '2020-07-03 09:39:59'),
(23, '134', '3333v', '202cb962ac59075b964b07152d234b70', 12, '2020-07-07 08:25:08'),
(25, '102', '4444v', '202cb962ac59075b964b07152d234b70', 11, '2020-07-09 09:16:19'),
(26, '103', '5555v', '202cb962ac59075b964b07152d234b70', 12, '2020-07-09 09:18:25'),
(10, '10', '701404246V', '202cb962ac59075b964b07152d234b70', 5, '2020-06-09 08:40:48'),
(5, 'Emp234', '789456', '68053af2923e00204c3ca7c6a3150cf7', 5, '2020-06-08 07:08:06'),
(20, '371', '789456123v', '202cb962ac59075b964b07152d234b70', 6, '2020-06-26 05:55:26'),
(19, '50', '845951888v', '202cb962ac59075b964b07152d234b70', 6, '2020-06-26 05:52:25'),
(11, '405', '870041292v', '202cb962ac59075b964b07152d234b70', 6, '2020-06-17 05:34:15'),
(9, 'Emp55', '885291287V', '202cb962ac59075b964b07152d234b70', 6, '2020-06-09 08:10:57'),
(8, 'EMP456', '895850063v', 'caf1a3dfb505ffed0d024130f58c5cfa', 5, '2020-06-09 07:29:58'),
(18, '400', '977772354v', '202cb962ac59075b964b07152d234b70', 6, '2020-06-19 08:56:10'),
(1, '', 'admin@wmsds', 'fb45f2c374d11cb6fb357ed20d773381', 1000, '2020-05-29 08:40:20'),
(13, 'ccc', 'ccc', '202cb962ac59075b964b07152d234b70', 6, '2020-06-18 07:28:13');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE IF NOT EXISTS `tbldepartments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `DepartmentName` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `DepartmentShortName` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `DepartmentCode` varchar(50) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `DepartmentName`, `DepartmentShortName`, `DepartmentCode`, `CreationDate`) VALUES
(1, 'Admin', 'ADMIN', 'AD001', '2020-05-29 09:47:46'),
(2, 'Account Division', 'ACC', 'AC002', '2020-05-29 09:48:06'),
(3, 'Planning Division', 'PLAN', 'PL003', '2020-05-29 09:48:24'),
(4, 'Training  Division', 'TRAINNING', 'TR004', '2020-05-29 09:49:26'),
(7, 'Land Divison', 'Land', 'LA006', '2020-06-12 09:51:31'),
(8, 'Samurdhi Division', 'Samurdhi', 'SA007', '2020-06-18 06:39:01');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE IF NOT EXISTS `tblemployees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `EmpId` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `FirstName` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `NIC` varchar(15) NOT NULL,
  `EmailId` varchar(200) NOT NULL,
  `Gender` varchar(100) NOT NULL,
  `Dob` varchar(100) NOT NULL,
  `Department` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `designation` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `DateofAppointment` varchar(100) NOT NULL,
  `Address` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `City` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `Phonenumber` char(11) NOT NULL,
  `roleId` int(1) NOT NULL,
  `supervise` varchar(15) NOT NULL,
  `ImgFile` varchar(100) NOT NULL,
  `ImgFilePath` varchar(100) NOT NULL,
  `ImgFileType` varchar(50) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`NIC`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `NIC`, `EmailId`, `Gender`, `Dob`, `Department`, `designation`, `DateofAppointment`, `Address`, `City`, `Phonenumber`, `roleId`, `supervise`, `ImgFile`, `ImgFilePath`, `ImgFileType`, `RegDate`) VALUES
(23, '1', 'S.M.G.K.Perera', '0000v', 'test@gmail.com', 'Male', '2020-07-22', '', 'District Secretary', '2020-07-15', 'Matale', 'Matale', '123', 1, '0', '', '', '', '2020-07-09 09:13:56'),
(20, '20', 'A.G.Karunarathna', '1111V', 'post@gmail.com', 'Male', '1990-07-26', 'AD001', 'Management Service Officer', '2019-03-07', 'Matale', 'Matale', '123', 4, '100', '', '', '', '2020-07-03 03:49:58'),
(13, '100', 'Nishantha Karunathilaka', '123456789', 'nishanthabk@yahoo.com', 'Male', '1976-06-15', 'AD001', 'Additional District Secretary', '2020-06-08', 'Matale', 'Matale', '123456', 2, '0', '', '', '', '2020-06-19 08:47:06'),
(21, '25', 'P.G.Gunarathna', '2222v', 'gunarathna@gmail.com', 'Male', '2020-07-14', 'AC002', 'Development Officer', '2020-07-13', 'Matale', 'Matale', '1234', 5, '100', '', '', '', '2020-07-03 09:39:59'),
(22, '134', 'Kumara', '3333v', 'test@gmail.com', 'Male', '2020-06-30', 'AD001', 'MA', '2020-08-06', 'ssss', 'sss', '123', 12, '100', '', '', '', '2020-07-07 08:25:08'),
(24, '102', 'S.K.Thilakarathna', '4444v', 'test@gmail.com', 'Male', '1970-09-28', 'AC002', 'Accountant', '2019-08-06', 'Matale', 'Matale', '123', 11, '1', '', '', '', '2020-07-09 09:16:19'),
(25, '103', 'Sujeewa', '5555v', 'test@gmail.com', 'Female', '1997-06-10', 'TR004', 'Chief Clark', '2017-10-09', 'Matale', 'Matale', '123', 2, '100', '', '', '', '2020-07-09 09:18:25'),
(14, '10', 'Wimal Dissanayake', '701404246v', 'wimald519@gmail.com', 'Male', '1970-06-23', 'TR004', 'ICT Officer', '2016-05-18', 'Matale', 'Matale', '123456', 5, '100', '', '', '', '2020-06-19 08:49:07'),
(19, '371', 'Sudarshani', '789456123v', 'msudarshani03@gmail.com', 'Female', '1992-06-21', 'TR004', 'DO', '2019-08-01', 'Matale', 'Matale', '123456', 6, '10', '', '', '', '2020-06-26 05:55:26'),
(18, '50', 'H.M.A.E.Rathnabandara', '845951888v', 'rathnabandara@gmail.com', 'Female', '1970-01-01', 'TR004', 'සංවර්ධන නිලධාරි', '2013-04-16', 'Matale', 'Matale', '123456', 6, '10', 'cat.jpg', 'assets/profile_images/cat.jpg', 'image/jpeg', '2020-06-26 05:52:25'),
(16, '300', 'Chathuri Perera', '885291287v', 'chathuricsp@gmail.com', 'Female', '2007-06-12', 'TR004', 'ICTA', '2020-06-03', 'Matale', 'Matale', '12345', 6, '10', '', '', '', '2020-06-19 08:52:09'),
(15, '200', 'MayaNelum', '895850063v', 'koralemnk@gmail.com', 'Female', '1970-01-01', 'TR004', 'ICTA', '2019-10-31', 'Rattota', 'Rattota', '0774896810', 5, '10', 'Hydrangeas.jpg', 'assets/profile_images/Hydrangeas.jpg', 'image/jpeg', '2020-06-19 08:50:51'),
(17, '400', 'Ruvini', '977772354v', 'uchamodya@gmail.com', 'Female', '1970-01-01', 'TR004', 'Trainee', '2021-06-23', 'Matale', 'Matale', '123456', 6, '10', 'Penguins.jpg', 'assets/profile_images/Penguins.jpg', 'image/jpeg', '2020-06-19 08:56:10'),
(1, 'Admin', 'WMSDS ADMIN', 'admin@wmsds', 'adminwmsds@gmail.com', '', '1970-01-01', '', '', '', 'Matale District Secretariat', '', '066222222', 1000, '', 'imgbackground.png', 'assets/profile_images/imgbackground.png', 'image/png', '2020-05-29 09:27:15');

-- --------------------------------------------------------

--
-- Table structure for table `tblpermission`
--

CREATE TABLE IF NOT EXISTS `tblpermission` (
  `NIC` bigint(11) NOT NULL,
  `perRoleId` int(11) NOT NULL,
  `perModule` int(11) NOT NULL,
  `perId` int(11) NOT NULL,
  PRIMARY KEY (`NIC`,`perRoleId`,`perModule`,`perId`)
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
(895850063, 7, 7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tblpermissionmodule`
--

CREATE TABLE IF NOT EXISTS `tblpermissionmodule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `perModule` int(11) NOT NULL,
  `perId` int(11) NOT NULL,
  `perName` varchar(100) NOT NULL,
  PRIMARY KEY (`perId`,`perModule`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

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

CREATE TABLE IF NOT EXISTS `tblrole` (
  `roleId` int(11) NOT NULL AUTO_INCREMENT,
  `roleName` varchar(100) NOT NULL,
  `roleDesc` varchar(200) NOT NULL,
  PRIMARY KEY (`roleId`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`roleId`, `roleName`, `roleDesc`) VALUES
(1, 'Senior Level', 'District Secretary'),
(2, 'Senior Level', 'Additional DS/Additional DS(Land)/Chef Internal Auditor/Distrct Eng/Director(Planning)'),
(3, 'Senior Level', 'Assistant DS/Assistant Director(planning)/Assistant Director(Super grade)'),
(4, 'Secondary', 'Development Officer'),
(5, 'Secondary', 'DO Management System Operator');

-- --------------------------------------------------------

--
-- Table structure for table `tblsubject`
--

CREATE TABLE IF NOT EXISTS `tblsubject` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dep_id` int(11) NOT NULL,
  `sub_id` varchar(5) NOT NULL,
  `sub_name` varchar(200) NOT NULL,
  `emp_no` varchar(15) NOT NULL,
  PRIMARY KEY (`dep_id`,`sub_id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `tblsubject`
--

INSERT INTO `tblsubject` (`id`, `dep_id`, `sub_id`, `sub_name`, `emp_no`) VALUES
(1, 1, '1', 'Income Certificate', '20'),
(9, 1, '9', 'zzz', '20'),
(2, 2, '2', 'Pension', '400'),
(7, 2, '7', 'Procument', '200'),
(8, 3, '8', 'Projects', '300'),
(10, 4, '10', 'Masters Degree', '50'),
(12, 4, '11', 'DO Training (13/05/06)', '50'),
(13, 4, '13', 'New Training ', '50');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
