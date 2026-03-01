-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2026 at 02:23 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`activity_log_id`, `user_id`, `date_log`, `action`, `session_id`, `user_level`, `system_id`) VALUES
(1, 1, '2025-09-08 11:57:24', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-ENROLL\",\"SYSTEM_ROLE\":\"1\",\"DATE_TIME\":\"2025-09-08 11:57:24\"}', '683e8e4d5333847719158c719e26b244adced1d8ded608e9168d68d45d4ccefe', '1', 0),
(2, 1, '2026-02-26 13:45:27', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-INVENTORY\",\"SYSTEM_ROLE\":\"1\",\"DATE_TIME\":\"2026-02-26 13:45:27\"}', '8629594e511707aa29849613f522718321ac7763079202956d427c45bee994d1', '0', 0),
(3, 1, '2026-02-28 11:58:28', 'SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - 1] - Details:{\"USER_ID\":\"1\",\"SYSTEM_TYPE\":\"E-INVENTORY\",\"SYSTEM_ROLE\":\"2\",\"DATE_TIME\":\"2026-02-28 11:58:27\"}', '23132b3078c93ce8fa0edfbb07466ecf339e8c6541d20bd77f74fe32f7750f7e', '1', 0);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
(14, '1', 0, 'mlreolo@ccc.edu.ph', '779a8d6c3c12a58398e76f3146ae3874454e97c5', 0, 0, 'E-INVENTORY', 2);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `general_id`, `card_id`, `first_name`, `middle_name`, `last_name`, `suffix`, `birth_date`, `sex`, `email`, `recovery_email`, `img`, `position`, `online`) VALUES
(1, 'CGC-08626', '', 'Marlon', 'Llanes', 'Reolo', '', '2000-11-04', 'male', 'mlreolo@ccc.edu.ph', 'mlreolo@ccc.edu.ph', 'profile-img.png', 'Non-Teaching Personnel', 0);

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_log`
--

INSERT INTO `user_log` (`user_log_id`, `login_date`, `logout_date`, `action`, `user_id`, `session_id`, `ip_address`, `device`, `system_id`, `token_id`, `login_flag`) VALUES
(1, '2026-02-26 13:41:13', '2026-02-26 14:01:01', 'LOGIN::LOGOUT', '1', '8629594e511707aa29849613f522718321ac7763079202956d427c45bee994d1', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(2, '2026-02-27 11:10:22', '0000-00-00 00:00:00', 'LOGIN', '1', 'c26635de756aaa46de52f7bcab54658f91d4cfd45a772039edf4e7a968aad0b0', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(3, '2026-02-28 09:38:12', '0000-00-00 00:00:00', 'LOGIN', '1', '23132b3078c93ce8fa0edfbb07466ecf339e8c6541d20bd77f74fe32f7750f7e', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(4, '2026-03-01 00:35:00', '0000-00-00 00:00:00', 'LOGIN', '1', '047c7a1de2fe5eb792cdcb6705d08b4014a66104ae00575f72d29866560fd16d', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(5, '2026-03-01 11:26:28', '0000-00-00 00:00:00', 'LOGIN', '1', '79bc0ccc9680d52f9ea0202bc2114a23883ae8b18a794f40d71fe8c08bba3527', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0),
(6, '2026-03-01 20:59:05', '0000-00-00 00:00:00', 'LOGIN', '1', 'd50cbf734b5ea4873be6618e3916778e1af4a274af970c1af682da4404ed5dd8', '::1', '{\"device\":\"Chrome\",\"version\":\"145.0.0.0\",\"layout\":\"Blink\",\"os\":{\"architecture\":64,\"family\":\"Windows\",\"version\":\"10\"},\"description\":\"Chrome 145.0.0.0 on Windows 10 64-bit\"}', 0, '[]', 0);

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
  MODIFY `activity_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `log`
--
ALTER TABLE `log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=302;

--
-- AUTO_INCREMENT for table `user_log`
--
ALTER TABLE `user_log`
  MODIFY `user_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
