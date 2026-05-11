-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 01:39 AM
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
-- Database: `e_eguro`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `activity_log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `date_log` datetime NOT NULL DEFAULT current_timestamp(),
  `action` longtext NOT NULL DEFAULT '',
  `session_id` varchar(255) NOT NULL DEFAULT '',
  `user_level` varchar(100) NOT NULL DEFAULT '0',
  `system_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`activity_log_id`, `user_id`, `date_log`, `action`, `session_id`, `user_level`, `system_id`) VALUES
(1, 1, '2025-09-08 11:57:24', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-ENROLL\",\"SYSTEM_ROLE\":\"1\",\"DATE_TIME\":\"2025-09-08 11:57:24\"}', '683e8e4d5333847719158c719e26b244adced1d8ded608e9168d68d45d4ccefe', '1', 0),
(2, 1, '2026-02-26 13:45:27', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-INVENTORY\",\"SYSTEM_ROLE\":\"1\",\"DATE_TIME\":\"2026-02-26 13:45:27\"}', '8629594e511707aa29849613f522718321ac7763079202956d427c45bee994d1', '0', 0),
(3, 1, '2026-02-28 11:58:28', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-INVENTORY\",\"SYSTEM_ROLE\":\"2\",\"DATE_TIME\":\"2026-02-28 11:58:27\"}', '23132b3078c93ce8fa0edfbb07466ecf339e8c6541d20bd77f74fe32f7750f7e', '1', 0),
(4, 1, '2026-03-23 08:34:19', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-INVENTORY\",\"SYSTEM_ROLE\":\"4\",\"DATE_TIME\":\"2026-03-23 08:34:19\"}', 'da209f346e8f0ad305f24a1b0388f05f2221a5b47de6f6b45af03dca9e2f603b', '1', 0),
(5, 1, '2026-03-30 15:11:38', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-ENROLL\",\"SYSTEM_ROLE\":\"3\",\"DATE_TIME\":\"2026-03-30 15:11:38\"}', 'ef1be880a2ce9ba35b558c375d868f3f7bffa7b24763eaad637bb93d854fb2f1', '1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `log`
--

CREATE TABLE `log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `system_access` varchar(255) NOT NULL DEFAULT '',
  `data_log` longtext NOT NULL DEFAULT '\'\'',
  `process_flag` int(11) NOT NULL DEFAULT 0,
  `action_flag` int(11) NOT NULL DEFAULT 0,
  `date_log` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `ref_id` int(11) NOT NULL DEFAULT 0,
  `username` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_cs DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0-active 1-deactivate 2-delete',
  `locked` int(11) NOT NULL DEFAULT 0 COMMENT '0-unlock 1-locked',
  `system_type` varchar(255) DEFAULT NULL COMMENT '[E-GURO++, LMS, EAMS, E-SKED, E-CLEARANCE]',
  `system_role` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `user_id`, `ref_id`, `username`, `password`, `status`, `locked`, `system_type`, `system_role`) VALUES
(1, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-GURO++', 1),
(2, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'LMS', 1),
(3, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'EAMS', 1),
(4, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'EAMS', 2),
(5, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-SKED', 1),
(6, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-SKED', 2),
(7, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-CLEARANCE', 1),
(8, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-CLEARANCE', 6),
(9, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-ENROLL', 1),
(10, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-ENROLL', 2),
(11, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'CCC-WEBSITE', 1),
(12, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'CCC-WEBSITE', 2),
(13, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-INVENTORY', 1),
(14, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-INVENTORY', 2),
(15, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-INVENTORY', 3),
(16, '1', 1, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-INVENTORY', 4),
(17, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-ENROLL', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_history`
--

CREATE TABLE `password_history` (
  `pass_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `user_type` varchar(50) NOT NULL DEFAULT '',
  `password` varchar(100) NOT NULL DEFAULT '',
  `inc` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reset_code`
--

CREATE TABLE `reset_code` (
  `reset_id` int(11) NOT NULL,
  `reset_code` varchar(50) NOT NULL DEFAULT '',
  `user_id` int(11) NOT NULL DEFAULT 0,
  `email_address` varchar(50) NOT NULL DEFAULT '',
  `created` datetime NOT NULL DEFAULT current_timestamp(),
  `expire_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 0,
  `user_type` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_key`
--

CREATE TABLE `system_key` (
  `system_id` int(11) NOT NULL,
  `system_type` varchar(255) NOT NULL,
  `system_key` varchar(255) NOT NULL,
  `public_key` varchar(255) NOT NULL,
  `secret_key` varchar(255) NOT NULL,
  `img` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_key`
--

INSERT INTO `system_key` (`system_id`, `system_type`, `system_key`, `public_key`, `secret_key`, `img`) VALUES
(1, 'LMS', '46fbc27f21b60a808aeca291f18b372579138e83a222cc0e73bf90fe5a22516e', '699a5d062c923db76ea387740d1745e910a735915185f0859b9e7b135d57c00c', 'SnNRUXFaWXh2dXVsVCtmanc5NjFIcnZwRkQ3NFpxRU1DaER3ZWpNdmFLRDl5ZVlIWDIxTndTTlV3OXpRWUFSaDJ3U2Nhb3U4Nkg3bXF2TlFyN1pyUkc3R3hYaUxOZENWeTQ2UTNvQXVmZ3M9OjqY4sGhQjQOVPE83ZwBbEC2', NULL),
(2, 'EAMS', 'ea391dd56fbb8e2cb75aba213c6aa6cb0958c490ab8b2650670756b52998c9b2', '0dbbc0ec2e1fe466f1084281861e5c5e02b3221d0c65860bf528ff2be09ed03f', 'SGdnYVdMR3VDTHRCTGk5MGZoTHd3NmQ4WE4ydmNocTlsK0VxWlUvR1FRU2tCTWxPMlFuRGoyZmthbU1kOTYvYTlCZ0tvTkFhZ3J0RFE4SXdKeTFKMDVTb2RHQzArcms5UGk3WitaQUVoY1E9OjqHDc7Fsj66SAg7q3VX6SVl', NULL),
(3, 'E-SKED', '225b602a8534eb1102291d480bb3c8c5a67323915809b342ded8d0b4ab3fff1c', 'fae24c4989bee4d5543300ba41542915cb469111ff9df815ee52ccc5b1ccf30a', 'ZGNIVm5FNkVNeStmdnozaWdYSDRwNGwvckIwSjVMNDJ2OXN0dnl6ckVOc0MrZmh5UzEwRG83bkx6VXJkWTMzZUlSWXEybVk1NUNZbmQyZ3lhMmw1MEtoeUZMRjFGUlZnTFhidGRXU251S3M9OjqrcZLErLUyMmxE9ETC_SLASH_cYF', NULL),
(4, 'E-GURO++', 'b7ac857c971b40ba2bac4f7490e9c0d4ef7c1251d21f841e7183ed87808c4f60', '3a0fbb4b3d88fb85343160e07974ae4498adff81c650edd6c55eec4f99d93a20', 'Tm4rdm1abUp5OHovbS9XYTJocmhRZEt6eW9TN3poL3VIS1FNb3V5cDE0QUZPNjNNV1JOZ2tvdS9TYnlJTlBabUFtL0RyQ0RDLzlsWnlQdHd0ZzZhTWFpVjFmWlhyT2o0eHZSalFndE8rejg9Ojq_PLUS_gfryw_PLUS_pypd6w0dJ81d2b', NULL),
(5, 'E-CLEARANCE', '1eb3fe9d2a05263bc98594d0efc3e8916308c5f677ca8f00e0529044af512317', '14d0fe26d717ca7bd2faebdd057c6371711d5d267246dc3e36a6a71f8211fd01', 'WFZETEcwaDBKSERWc0g0M3Q4N2ZQRm9DTGlWWTRSb1ZXOThKTm9rWDN6Z0Q3S2dabk82TkhKb3hiYkdVakV6b3c0Z0xVSHV2Vk9ZTWdxdGdvQXJKY2ZqTkJ4eDFpcjNMdlRnVk9tbFdKcTQ9Ojo_SLASH_T8BLv0aXkIiR14T00dKK', NULL),
(6, 'MONITORING', 'f9945979bb4d1cec18ad4e68c3abd1c7110d6000a2a6b99213a3320999c631ee', '4edb16aa872069ff9886d02207491b5f0933ef842c90156e2228b16cbf2d545d', 'Zzg4VVdzSndMalRWSmx2ODhoOHhlM2E0eHRuNkpYZlBWSG50Yldwa2RGSUprWjhXRFozUll6amR2RHQwQm1CRDMxcEhOUnQ3UkxkdGg5MzRGWGxrQWF3czgzM2VhdDBEZFFzTnd0TFFuVkU9Ojo0h_SLASH_ChrPE_PLUS_CN8lWl34RoQQ', NULL),
(7, 'EVAL-SUPERVISOR', '413290be860aa91665764993dd3f3d1c2ccb4e8dc91b818bc8a16ab0e7c9067b', '855934630ad722e13ae01c94d97bdf66882fc82a88f3c5f496ae53a169e08449', 'YkZzRjVsWHdtaXlSY2FOVGhhc0lkcEJTMWtIdnc3eGIzUlM3ZHcrSnhYUnBsRU40ME1RdDZpY0lkRGJ6b0lNdTVzRGpRdGRvOXBOeTg2MXdtTUxEKzB3TkpNSkRKYU1JRUFOSnM2K2pTTHc9OjpqQNcMKTWjuSIg1N2lTsM7', NULL),
(8, 'E-ENROLL', '8da1ae058cbd5191060c2f5b0aaa6aeaf0a86929618e6df9aadbdb3171b7bdca', 'e33ca47d44db3c2eccb71503eb777cfaf4408486e7603d41921a439a74978abf', 'L1RMU3o2Vm5UcVRpZEVBRXBKY05MczFmUVRoWDNwUXBYZ29MWTRhaW9wbUErbVB4MWFNaFQ2UlpqbzhOZjBHM3VUZDRLVi8vRW9pdXNQclBINHYrSlhOcEVOaHUwMEwwTmtORTNzL09jNnc9OjqNtDI_PLUS_EWX2_SLASH_l6CF0G65qWs', NULL),
(9, 'CCC-WEBSITE', 'b58105bc81308e0c26858ac1cb75f5323e69e7148f98e5f5c77e560ebe8b4045', 'b91bf066bccca78466e3b7b31bec76164d312f5dd01a9c02058313c38ad27954', 'TmpJUFY1enBHY0k2TUordngzSStNSi9qNnpiTFlFQWp5UkFpVzdLWlRHSmEwQjB6ckZGaXdpc0h6L3FiaHd5dUlsellRemV6Y21jVFBjb0lzU2hZRTN3SS8wa21FV0FEcEkzSWlDUytGenc9Ojq0w2227R9i9VcNRjNDGhll', NULL),
(10, 'E-INVENTORY', 'baf9118f819f0359034233768d6cb9c4f34ef32b6538b68f7d8137685be8bf9d', '43e5db0dff817bb6540246f2ecfc5b02b3accd6b9ac90a3b04216a7f98c036ed', 'bkM4MXIvbmMyM1pzMTIvQmY1V3lCUkFRcnFQOUNKK1Q5cTV5SVVCUTJ1cExnTWNtbDlwSHhoWk9GQVdzNlJET1VGMERRYTF5OEZHeVRSSTVJZFB2R1BMMTFTcVZlY01uTEF3aytiREg0NFE9OjpC6qtnYWk3YyOUpGQ_SLASH_ubEH', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `general_id` varchar(255) DEFAULT NULL,
  `card_id` varchar(255) NOT NULL DEFAULT '',
  `first_name` varchar(255) NOT NULL DEFAULT '',
  `middle_name` varchar(255) NOT NULL DEFAULT '',
  `last_name` varchar(255) NOT NULL DEFAULT '',
  `suffix` varchar(255) NOT NULL DEFAULT '',
  `birth_date` date DEFAULT NULL,
  `sex` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL DEFAULT '',
  `recovery_email` varchar(255) NOT NULL DEFAULT '',
  `img` varchar(255) NOT NULL DEFAULT 'profile-img.png',
  `position` varchar(255) NOT NULL DEFAULT '',
  `online` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `general_id`, `card_id`, `first_name`, `middle_name`, `last_name`, `suffix`, `birth_date`, `sex`, `email`, `recovery_email`, `img`, `position`, `online`) VALUES
(1, 'CGC-08626', '', 'Marlon', 'Llanes', 'Reolo', '', '2000-11-04', 'male', 'mlreolo@ccc.edu.ph', 'mlreolo@ccc.edu.ph', 'profile-img.png', 'Non-Teaching Personnel', 0),
(302, 'po_as', '', 'PO', 'PO', 'PO', '', '2011-03-04', 'male', 'asdfasdfasdf@gmail.com', '', 'profile-img.png', 'Non-Teaching Personnel', 0),
(303, 'user', '', 'USER', 'USER', 'USER', '', '2011-03-05', 'male', 'user@gmail.com', '', 'profile-img.png', 'Teaching Personnel', 0),
(304, '2026-0001', '', 'ANNA', 'MARIA', 'REYES', '', '1980-01-15', 'female', 'anna.reyes@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(305, '2026-0002', '', 'JUAN', 'CRUZ', 'SANTOS', '', '1978-03-22', 'male', 'juan.santos@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(306, '2026-0003', '', 'EMILY', 'GRACE', 'LOPEZ', '', '1985-07-09', 'female', 'emily.lopez@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(307, '2026-0004', '', 'MICHAEL', 'JAMES', 'GARCIA', '', '1975-11-30', 'male', 'michael.garcia@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(308, '2026-0005', '', 'SOPHIA', 'ANNE', 'RAMOS', '', '1990-05-18', 'female', 'sophia.ramos@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(309, '2026-0006', '', 'DAVID', 'LEE', 'MENDOZA', '', '1982-09-25', 'male', 'david.mendoza@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(310, '2026-0007', '', 'ISABELLA', 'MARIE', 'CASTRO', '', '1988-12-12', 'female', 'isabella.castro@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(311, '2026-0008', '', 'MARK', 'ANTHONY', 'DELOS SANTOS', '', '1979-04-03', 'male', 'mark.delossantos@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(312, '2026-0009', '', 'PATRICIA', 'JOY', 'NAVARRO', '', '1983-08-27', 'female', 'patricia.navarro@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0),
(313, '2026-0010', '', 'ROBERT', 'JOHN', 'LIM', '', '1977-02-14', 'male', 'robert.lim@ccc.edu.ph', '', 'profile-img.png', 'Teaching Personnel', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_log`
--

CREATE TABLE `user_log` (
  `user_log_id` int(11) NOT NULL,
  `login_date` datetime NOT NULL,
  `logout_date` datetime NOT NULL,
  `action` varchar(20) NOT NULL,
  `user_id` text NOT NULL,
  `session_id` text NOT NULL,
  `ip_address` varchar(20) NOT NULL,
  `device` varchar(255) NOT NULL,
  `system_id` int(11) NOT NULL DEFAULT 0,
  `token_id` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT '[]' CHECK (json_valid(`token_id`)),
  `login_flag` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_log`
--

INSERT INTO `user_log` (`user_log_id`, `login_date`, `logout_date`, `action`, `user_id`, `session_id`, `ip_address`, `device`, `system_id`, `token_id`, `login_flag`) VALUES
(1, '2026-02-26 13:41:13', '2026-02-26 14:01:01', 'LOGIN::LOGOUT', '1', '8629594e511707aa29849613f522718321ac7763079202956d427c45bee994d1', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(2, '2026-02-27 11:10:22', '0000-00-00 00:00:00', 'LOGIN', '1', 'c26635de756aaa46de52f7bcab54658f91d4cfd45a772039edf4e7a968aad0b0', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(3, '2026-02-28 09:38:12', '0000-00-00 00:00:00', 'LOGIN', '1', '23132b3078c93ce8fa0edfbb07466ecf339e8c6541d20bd77f74fe32f7750f7e', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(4, '2026-03-01 00:35:00', '0000-00-00 00:00:00', 'LOGIN', '1', '047c7a1de2fe5eb792cdcb6705d08b4014a66104ae00575f72d29866560fd16d', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(5, '2026-03-01 11:26:28', '0000-00-00 00:00:00', 'LOGIN', '1', '79bc0ccc9680d52f9ea0202bc2114a23883ae8b18a794f40d71fe8c08bba3527', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(6, '2026-03-01 20:59:05', '0000-00-00 00:00:00', 'LOGIN', '1', 'd50cbf734b5ea4873be6618e3916778e1af4a274af970c1af682da4404ed5dd8', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(7, '2026-03-02 13:58:46', '2026-03-02 14:29:42', 'LOGIN::LOGOUT', '1', 'a8e0e8b1bcc001591fc74b8456b4f3245abfc92c5582fce11ea18efceed5f173', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(8, '2026-03-02 14:29:45', '0000-00-00 00:00:00', 'LOGIN', '1', 'ab33a145b826cb0178619f68e199eb56cd8a16ae683e05114bb7bdd53a84d620', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(9, '2026-03-03 09:42:06', '0000-00-00 00:00:00', 'LOGIN', '1', 'd8720d9067b708a3551c41879a7e3b97cd1509346b1215a4483a3c2d22e10ae9', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(10, '2026-03-04 08:41:02', '0000-00-00 00:00:00', 'LOGIN', '1', '59a8743a9406851fa391efa560b1323fa89ab947a0cf75f953a2f2cdafb9b9dc', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(11, '2026-03-04 12:20:54', '0000-00-00 00:00:00', 'LOGIN', '1', 'ab6f8764dad8c67b4a7ed7c76ea168d74ba5f842e016b57ea571875404ac156a', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(12, '2026-03-04 14:28:18', '0000-00-00 00:00:00', 'LOGIN', '1', '08ba4193d1c1259e56892e051790717687c17b78bd2d004983f2570a1768746b', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(13, '2026-03-05 09:23:11', '0000-00-00 00:00:00', 'LOGIN', '1', '2fde25d57c0b5e60e081e509791235d02bc6ae92e63f9c1c01ad9d9fe11a6e93', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(14, '2026-03-06 10:06:10', '0000-00-00 00:00:00', 'LOGIN', '1', '0ddb1485e34ed6e2788987b4a4a036fe6252912f4882b393dc30ddace28524a9', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(15, '2026-03-09 07:37:03', '0000-00-00 00:00:00', 'LOGIN', '1', '58c945761e6d63346349a581346f90bd27cf591fec747f33ebe0108e1cc595cf', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(16, '2026-03-09 13:27:02', '0000-00-00 00:00:00', 'LOGIN', '1', 'e44c0d4f6deed16dd9af9b78b749dc0f6974df3f481e618b29a5784512772caf', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(17, '2026-03-10 07:40:58', '0000-00-00 00:00:00', 'LOGIN', '1', '8fee52e88ac04856b5835fc5cf92aacc8e50bfc7b3b3f78ba9bcf72165ea8230', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(18, '2026-03-11 07:53:33', '0000-00-00 00:00:00', 'LOGIN', '1', 'f76886ef3cfae7feebe797110fade9482e3123c1f09894639129fdc42147db2d', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(19, '2026-03-11 14:03:16', '0000-00-00 00:00:00', 'LOGIN', '1', 'ce7b6956626a27627f69630accfcbd7a0204b1264cb7a4f61258608ee8eb69bb', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(20, '2026-03-11 14:47:03', '0000-00-00 00:00:00', 'LOGIN', '1', 'd6b50380403390ff7a7650707fe424a512ba3bdcf28af5186213b22cfaff397a', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(21, '2026-03-12 07:47:06', '0000-00-00 00:00:00', 'LOGIN', '1', '1f9378c086ec0ae0e3f8bf1fbf6fff12ff43c1de1392182ec0d03f6d49c85240', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(22, '2026-03-16 09:30:32', '0000-00-00 00:00:00', 'LOGIN', '1', '700b1e21e0099ea23571243bcc45cffc6e407d9744eb3b08f43b14c07706cde7', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(23, '2026-03-16 13:58:16', '0000-00-00 00:00:00', 'LOGIN', '1', '86956e4e09265c4f851607fc4416e4e353c007f6ef5f91371e02967731e8d447', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(24, '2026-03-17 09:32:45', '0000-00-00 00:00:00', 'LOGIN', '1', 'f9d02b930316a794baa76653627f1466b7b98c0bb59d6ecfa0218c9e213b073c', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(25, '2026-03-17 13:23:16', '0000-00-00 00:00:00', 'LOGIN', '1', 'ad17e7216cbf6bdc4ca46f7937ced25af107f3e7a533b8049297296fe7f7c18b', '::1', '{\"device\":\"Opera\",\"version\":\"127.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 127.0.0.0 (like Chrome 143.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(26, '2026-03-18 09:19:26', '0000-00-00 00:00:00', 'LOGIN', '1', '9ace8da3c39824af28814056587e2747260750f0026a97713980464ad01c7a24', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(27, '2026-03-18 13:52:38', '2026-03-18 14:47:59', 'LOGIN::LOGOUT', '1', '41d128e5b6e9fb4c36cb6173c842d761e54ab614c6b5953f6876075302beef9b', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(28, '2026-03-18 14:48:04', '0000-00-00 00:00:00', 'LOGIN', '1', 'f69c4ab746b8c2ccbd5be03663203ca211b4f62af391cbb6df0bdaad3ae92dfe', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(29, '2026-03-19 09:07:12', '0000-00-00 00:00:00', 'LOGIN', '1', 'b472e0c6ca94cd55cf1fe525656ee8f9cc9d72f69045a40aa466e71e2c8a59a9', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(30, '2026-03-22 21:40:21', '0000-00-00 00:00:00', 'LOGIN', '1', 'aa6f717a6b502eaf0f53d162df71a5a3a99598085c3306abc082ae72539649a5', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(31, '2026-03-23 07:43:28', '0000-00-00 00:00:00', 'LOGIN', '1', 'da209f346e8f0ad305f24a1b0388f05f2221a5b47de6f6b45af03dca9e2f603b', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(32, '2026-03-23 14:46:08', '0000-00-00 00:00:00', 'LOGIN', '1', '40a94c438d289ca07ad0e1247c0dcb090eff974bf281ce29d4558a9960251901', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(33, '2026-03-23 17:12:28', '0000-00-00 00:00:00', 'LOGIN', '1', '73c47db12104e763adf12746a61b9979a0b2eaada82bbdf4956e91df4b533866', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(34, '2026-03-24 08:57:56', '0000-00-00 00:00:00', 'LOGIN', '1', '089cf2201014eeff239f210a0274f3d8350a769d9a09341f20ce3bab510336ad', '127.0.0.1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(35, '2026-03-24 13:31:40', '0000-00-00 00:00:00', 'LOGIN', '1', 'b35634dffadf9a69bfd8361adb5e096b1c6c3cce2f9a59ab802f0d7b5b2d9821', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(36, '2026-03-25 09:33:16', '0000-00-00 00:00:00', 'LOGIN', '1', 'f220065bd9855fe04f6fa9d050d3071797d240dfd3a95297a54696fabc579459', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(37, '2026-03-25 13:31:05', '0000-00-00 00:00:00', 'LOGIN', '1', '88b296125648423e4085060667cb30e25ed0e9a0a43df199bd4b132812323058', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(38, '2026-03-26 07:21:55', '0000-00-00 00:00:00', 'LOGIN', '1', 'fd62cf54c445a34e39262d423a7e83c4d218ccae9862aedd7b3785a4a44f8a28', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(39, '2026-03-26 09:38:57', '0000-00-00 00:00:00', 'LOGIN', '1', 'cb47e304b97b13407d0b6f46c4e9c4602d94b3ba39fa54699113c99ef1dca362', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(40, '2026-03-26 09:39:25', '0000-00-00 00:00:00', 'LOGIN', '1', '4e2a75ea57dbc6222abcda8efeaa09d64aa0a7f62936673bddb6d0277dbe3f67', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(41, '2026-03-26 12:45:48', '2026-03-26 13:51:36', 'LOGIN::LOGOUT', '1', '5c7d54e5dc25bb8a2857b6d4de3fd4c718953661091058a57d8a1edd87ac25b9', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(42, '2026-03-26 13:51:43', '2026-03-26 15:05:19', 'LOGIN::LOGOUT', '1', '33a37a1ea3fe9bae3c9a7bfc221b2ea4aab25291018da408d7004983578bdb09', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(43, '2026-03-26 14:08:09', '0000-00-00 00:00:00', 'LOGIN', '1', 'eac980a136c8827783603a87827affe0dc5401fb04f9f946b1d84bc5ac6fea02', '10.10.90.13', '{\"device\":\"Chrome Mobile\",\"version\":\"146.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":32,\"family\":\"Android\",\"version\":\"10\"},\"description\":\"Chrome Mobile 146.0.0.0 on K (Android 10)\"}', 0, '[]', 0),
(44, '2026-03-26 15:05:22', '0000-00-00 00:00:00', 'LOGIN', '1', '2da646eb03b236f63e35af9fbad6b0888ecb59c580d55dc1cd89b6aba896ba03', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(45, '2026-03-30 08:45:04', '0000-00-00 00:00:00', 'LOGIN', '1', '460afeeff349c026c49f601bc7781270ed65543bcfdb1a519c613f7d5a6ae13a', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(46, '2026-03-30 13:44:39', '0000-00-00 00:00:00', 'LOGIN', '1', 'ef1be880a2ce9ba35b558c375d868f3f7bffa7b24763eaad637bb93d854fb2f1', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(47, '2026-03-31 08:48:42', '0000-00-00 00:00:00', 'LOGIN', '1', '6cf1f503e69b63e336e8daa7fa9e5d76ac7908aad0bbff45541b39bead1d171d', '::1', '{\"device\":\"Opera\",\"version\":\"128.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 128.0.0.0 (like Chrome 144.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(48, '2026-04-06 11:17:35', '0000-00-00 00:00:00', 'LOGIN', '1', '270d2bf1861694edceb2af4c5765093ac921c9007d3e98065c92b950061c2a2b', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(49, '2026-04-07 09:32:31', '0000-00-00 00:00:00', 'LOGIN', '1', 'dd72c510b5e0c30519840c7036ed1ce6d5c5fd85a0de513b17f3564570102966', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(50, '2026-04-07 14:55:55', '0000-00-00 00:00:00', 'LOGIN', '1', '3e9561d2838301cdba4e9abe12f531b036f728f83e1dc76ef7a63505c20d9cc5', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(51, '2026-04-08 11:53:02', '0000-00-00 00:00:00', 'LOGIN', '1', '27bbb509bbf80ac8727fdae76069845bb75c090eb36295cf0f2bee64fdc7a826', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(52, '2026-04-10 09:11:52', '0000-00-00 00:00:00', 'LOGIN', '1', '57af0ffeea7949ea045bb2ef2e8d8d310adc6c0d1f5966287cca3467232daee6', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(53, '2026-04-13 13:49:12', '0000-00-00 00:00:00', 'LOGIN', '1', '77dfb4c6e7060bef7f38c306c1993abffb53d7c37f8d534134e5c9710af87ed9', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(54, '2026-04-14 10:03:05', '0000-00-00 00:00:00', 'LOGIN', '1', '26f3f5bb392ec3866789e728ab68bb5031784c2c36ffad96e181927eb9520485', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(55, '2026-04-14 15:14:29', '0000-00-00 00:00:00', 'LOGIN', '1', 'ffb5d8011bb9f4868d6e5b7047a9f0ce70eaacf6ba22ea7fb59ab5e7f66e2a1b', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(56, '2026-04-16 08:18:40', '0000-00-00 00:00:00', 'LOGIN', '1', '21fa0229d087fdb7c7e284620a9acc5ec07b24d9b8a01ba8e0f7d75e0efe2485', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(57, '2026-04-22 13:50:18', '0000-00-00 00:00:00', 'LOGIN', '1', '40825b4b45195809150cb8cb9fde05d9b40dc607ecd2492dfe5740a9bd1113ce', '::1', '{\"device\":\"Opera\",\"version\":\"129.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 129.0.0.0 (like Chrome 145.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(58, '2026-04-24 10:27:10', '0000-00-00 00:00:00', 'LOGIN', '1', '2fb580fd742a1837bb7679d7bbc7cb107f436520ff451498687e25dff784b408', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(59, '2026-04-24 14:20:19', '0000-00-00 00:00:00', 'LOGIN', '1', '2b1d1e27784e1cf7124a7628fe25ee7f2dca1ae3198384be5a3e17a20567903e', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(60, '2026-04-27 09:29:42', '0000-00-00 00:00:00', 'LOGIN', '1', '6da692f429decf2729f0faf6e7973bc509ad7bb03b7bff3d9ee73e66dd2beef8', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(61, '2026-04-27 15:09:41', '0000-00-00 00:00:00', 'LOGIN', '1', 'b1123affd1bcd1ea13cdbc9a5a621e47b0250c039fcbd5df30fc859fffb1eb8c', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(62, '2026-04-28 08:47:16', '0000-00-00 00:00:00', 'LOGIN', '1', '5ab9b011ae0269fb61263f680ae39ead7c6fc524523113f6f3888eb5d53aebce', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(63, '2026-04-28 14:31:00', '0000-00-00 00:00:00', 'LOGIN', '1', '37e8574cb6cfd2b3cf4b273eba97b5a6a8b25b8f66470eeccab99462583330cb', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(64, '2026-05-04 07:58:40', '0000-00-00 00:00:00', 'LOGIN', '1', '470453c31d453ef435550b1931f99c75424aa13e6ce139e0e855098b7a671558', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(65, '2026-05-04 13:39:06', '2026-05-04 15:06:52', 'LOGIN::LOGOUT', '1', 'ffb9acd12efe8ab6e47068fad18cbdf501ea1fd1ba233939fd3dce792823aaf3', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(66, '2026-05-04 15:06:58', '0000-00-00 00:00:00', 'LOGIN', '1', '86a92936b7dc98c17d4accf938c9fafa78297ed7a718d461d89f5a3458985e7c', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(67, '2026-05-05 13:38:34', '0000-00-00 00:00:00', 'LOGIN', '1', 'c60acc373b8b25bd4a1dccaa39241e5522e00f1de679b9e18cdc095b5996f31d', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(68, '2026-05-06 12:28:20', '0000-00-00 00:00:00', 'LOGIN', '1', '77229f48d296016a265d30024be07e44a259525f22f5084d940bd0e5693a90c5', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(69, '2026-05-06 14:29:37', '0000-00-00 00:00:00', 'LOGIN', '1', '892171c2f9f7a6c1d3a5478c8f69e1d62deb2cde47bc0c91e25ccff6d9e921f0', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(70, '2026-05-07 07:29:47', '2026-05-07 07:48:50', 'LOGIN::LOGOUT', '1', 'caaaaf703994524cedf29b0776ba8b969b60fae6eb2f727eb5b6b9798910553e', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(71, '2026-05-07 07:48:55', '0000-00-00 00:00:00', 'LOGIN', '1', 'fdf6cbd3638aa34399b19c5b355dbb65e3b2b463dc5d81c323f758ee1b2c33ad', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(72, '2026-05-07 13:39:35', '0000-00-00 00:00:00', 'LOGIN', '1', '76426f440fa21ae6dc053d8af586d4e2da1ec41492c539c4966775057a3cc544', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(73, '2026-05-10 13:59:45', '0000-00-00 00:00:00', 'LOGIN', '1', '4190c58729d441ea260459d15186815840480f91d9eb29de743420de4df7cb64', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0),
(74, '2026-05-10 22:00:13', '0000-00-00 00:00:00', 'LOGIN', '1', '9374650f6ada5da78b43b32766cfc74d7d5adfc70bd850d924e33800d50d7c06', '::1', '{\"device\":\"Opera\",\"version\":\"130.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Opera 130.0.0.0 (like Chrome 146.0.0.0) on Windows 10 64-bit\"}', 0, '[]', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`activity_log_id`);

--
-- Indexes for table `log`
--
ALTER TABLE `log`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`,`system_type`,`system_role`);

--
-- Indexes for table `password_history`
--
ALTER TABLE `password_history`
  ADD PRIMARY KEY (`pass_id`);

--
-- Indexes for table `reset_code`
--
ALTER TABLE `reset_code`
  ADD PRIMARY KEY (`reset_id`);

--
-- Indexes for table `system_key`
--
ALTER TABLE `system_key`
  ADD PRIMARY KEY (`system_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `general_id` (`general_id`);

--
-- Indexes for table `user_log`
--
ALTER TABLE `user_log`
  ADD PRIMARY KEY (`user_log_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `activity_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `log`
--
ALTER TABLE `log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `password_history`
--
ALTER TABLE `password_history`
  MODIFY `pass_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reset_code`
--
ALTER TABLE `reset_code`
  MODIFY `reset_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_key`
--
ALTER TABLE `system_key`
  MODIFY `system_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=314;

--
-- AUTO_INCREMENT for table `user_log`
--
ALTER TABLE `user_log`
  MODIFY `user_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
