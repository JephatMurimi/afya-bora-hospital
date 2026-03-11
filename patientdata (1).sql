-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 07:29 AM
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
-- Database: `patientdata`
--

-- --------------------------------------------------------

--
-- Table structure for table `malaria_research`
--

CREATE TABLE `malaria_research` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `second_name` varchar(50) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `age` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `malaria_research`
--

INSERT INTO `malaria_research` (`id`, `first_name`, `second_name`, `phone_number`, `gender`, `age`, `password`, `registration_date`) VALUES
(1, 'Keith', 'Njeru', '0114222228', 'Male', 30, '$2y$10$n9bkf9x9QrEuxTE/ez2vNOw/13zfwZjmvUCmwEKv0SXZt8Kur1Sj.', '2026-02-27 03:43:46'),
(2, 'Lemmy', 'Thuranira', '0700944494', 'Male', 40, '$2y$10$TWyysLy7b33lk3R5PKcGGuGECzepCqFuGuthiJhVHVJmr4WNVXd.C', '2026-02-27 04:37:54'),
(3, 'Aslipon', 'Wanja', '0726678182', 'Female', 71, '$2y$10$xhbsmnts/v3/c6y5I2raaOgRkzaV3OuUatMecZfCLX3JfFxktEfuK', '2026-02-27 04:40:17'),
(4, 'Faith', 'Mwende', '07890987569', 'Female', 21, '$2y$10$9oB0aZ2KpTDYubNS4HN1R.xNw8J3vrIYuH/cCrv3dItjqHeE78lEO', '2026-02-27 04:42:00');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `drug` varchar(100) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `first_name`, `last_name`, `id_number`, `gender`, `diagnosis`, `drug`, `registration_date`) VALUES
(1, 'Mark', 'Kithome', '12345678', 'Male', 'Malaria', 'Artemisinin', '2026-02-25 20:16:48'),
(2, 'Gloria', 'Nyakio', '87654321', 'Female', 'Hypertension', 'Lisinopril', '2026-02-25 20:16:48'),
(3, 'Peter', 'Druly', '45678912', 'Male', 'Diabetes', 'Metformin', '2026-02-25 20:16:48'),
(4, 'Betty', 'Makene', '78912345', 'Female', 'Asthma', 'Ventolin', '2026-02-25 20:16:48'),
(5, 'Jason', 'Amuko', '32435465', 'Male', 'malaria', 'brufen', '2026-02-25 21:37:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `malaria_research`
--
ALTER TABLE `malaria_research`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `malaria_research`
--
ALTER TABLE `malaria_research`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
