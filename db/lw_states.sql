-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 06, 2018 at 10:35 AM
-- Server version: 5.7.19
-- PHP Version: 5.6.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lw_salewise`
--

-- --------------------------------------------------------

--
-- Table structure for table `lw_states`
--

DROP TABLE IF EXISTS `lw_states`;
CREATE TABLE IF NOT EXISTS `lw_states` (
  `id` int(11) NOT NULL,
  `statename` varchar(150) NOT NULL,
  `tinnumber` int(11) NOT NULL,
  `statecode` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `lw_states`
--

INSERT INTO `lw_states` (`id`, `statename`, `tinnumber`, `statecode`) VALUES
(1, 'Andaman and Nicobar Islands', 35, 'AN'),
(2, 'Andhra Pradesh', 28, 'AP'),
(3, 'Andhra Pradesh (New)', 37, 'AD'),
(4, 'Arunachal Pradesh', 12, 'AR'),
(5, 'Assam', 18, 'AS'),
(6, 'Bihar', 10, 'BH'),
(7, 'Chandigarh', 4, 'CH'),
(8, 'Chattisgarh', 22, 'CT'),
(9, 'Dadra and Nagar Haveli', 26, 'DN'),
(10, 'Daman and Diu', 25, 'DD'),
(11, 'Delhi', 7, 'DL'),
(12, 'Goa', 30, 'GA'),
(13, 'Gujarat', 24, 'GJ'),
(14, 'Haryana', 6, 'HR'),
(15, 'Himachal Pradesh', 2, 'HP'),
(16, 'Jammu and Kashmir', 1, 'JK'),
(17, 'Jharkhand', 20, 'JH'),
(18, 'Karnataka', 29, 'KA'),
(19, 'Kerala', 32, 'KL'),
(20, 'Lakshadweep Islands', 31, 'LD'),
(21, 'Madhya Pradesh', 23, 'MP'),
(22, 'Maharashtra', 27, 'MH'),
(23, 'Manipur', 14, 'MN'),
(24, 'Meghalaya', 17, 'ME'),
(25, 'Mizoram', 15, 'MI'),
(26, 'Nagaland', 13, 'NL'),
(27, 'Odisha', 21, 'OR'),
(28, 'Pondicherry', 34, 'PY'),
(29, 'Punjab', 3, 'PB'),
(30, 'Rajasthan', 8, 'RJ'),
(31, 'Sikkim', 11, 'SK'),
(32, 'Tamil Nadu', 33, 'TN'),
(33, 'Telangana', 36, 'TS'),
(34, 'Tripura', 16, 'TR'),
(35, 'Uttar Pradesh', 9, 'UP'),
(36, 'Uttarakhand', 5, 'UT'),
(37, 'West Bengal', 19, 'WB');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
