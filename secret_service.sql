-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Oct 23, 2025 at 10:20 AM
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
-- Database: `secret_service`
--

-- --------------------------------------------------------

--
-- Table structure for table `player`
--

CREATE TABLE `player` (
  `id` int(11) NOT NULL,
  `player_id` varchar(50) NOT NULL,
  `team_name` varchar(100) NOT NULL,
  `total_score` int(11) DEFAULT 0,
  `current_stage` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `player`
--

INSERT INTO `player` (`id`, `player_id`, `team_name`, `total_score`, `current_stage`) VALUES
(123, 'VL', 'VL', 1300, 1),
(357, 'KO', 'KO', 1300, 13);

-- --------------------------------------------------------

--
-- Table structure for table `stage_scores`
--

CREATE TABLE `stage_scores` (
  `id` int(11) NOT NULL,
  `player_id` varchar(50) NOT NULL,
  `stage_number` int(11) NOT NULL,
  `answer_score` int(11) DEFAULT 0,
  `image_score` int(11) DEFAULT 0,
  `uploaded_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stage_scores`
--

INSERT INTO `stage_scores` (`id`, `player_id`, `stage_number`, `answer_score`, `image_score`, `uploaded_image`) VALUES
(123, 'VL', 1, 100, 0, 'stage1_VL.jpg'),
(123, 'VL', 2, 100, 0, 'stage2_VL.jpg'),
(123, 'VL', 3, 100, 0, 'stage3_VL.jpg'),
(123, 'VL', 4, 100, 0, 'stage4_VL.png'),
(123, 'VL', 5, 100, 0, 'stage5_VL.jpg'),
(123, 'VL', 6, 100, 0, 'stage6_VL.png'),
(123, 'VL', 7, 100, 0, 'stage7_VL.jpg'),
(123, 'VL', 8, 100, 0, 'stage8_VL.jpg'),
(123, 'VL', 9, 100, 0, 'stage9_VL.jpg'),
(123, 'VL', 10, 100, 0, 'stage10_VL.png'),
(123, 'VL', 11, 100, 0, 'stage11_VL.jpg'),
(123, 'VL', 12, 100, 0, 'stage12_VL.jpg'),
(123, 'VL', 13, 100, 0, 'stage13_VL.jpg'),
(357, 'KO', 1, 100, 0, 'stage1_KO.jpg'),
(357, 'KO', 2, 100, 0, 'stage2_KO.jpg'),
(357, 'KO', 3, 100, 0, 'stage3_KO.jpg'),
(357, 'KO', 4, 100, 0, 'stage4_KO.jpg'),
(357, 'KO', 5, 100, 0, 'stage5_KO.png'),
(357, 'KO', 6, 100, 0, 'stage6_KO.jpg'),
(357, 'KO', 7, 100, 0, 'stage7_KO.jpg'),
(357, 'KO', 8, 100, 0, 'stage8_KO.png'),
(357, 'KO', 9, 100, 0, 'stage9_KO.jpg'),
(357, 'KO', 10, 100, 0, 'stage10_KO.jpg'),
(357, 'KO', 11, 100, 0, 'stage11_KO.jpg'),
(357, 'KO', 12, 100, 0, 'stage12_KO.png'),
(357, 'KO', 13, 100, 0, 'stage13_KO.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `player`
--
ALTER TABLE `player`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stage_scores`
--
ALTER TABLE `stage_scores`
  ADD KEY `fk_player_id` (`player_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `player`
--
ALTER TABLE `player`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=358;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
