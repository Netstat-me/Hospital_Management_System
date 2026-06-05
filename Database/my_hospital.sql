-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2026 at 01:36 AM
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
-- Database: `my_hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `user_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`user_id`, `user_name`, `password`, `user_type`) VALUES
(1, 'admin', '$2y$10$YJ8RgyYq2JMCQqnyXGQzbOOvOPGmwNoxMSpiAfTVNGuHNtxJjG3Wy', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `admission_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `patient_name` varchar(200) NOT NULL,
  `room_number` int(11) NOT NULL,
  `admit_date` date NOT NULL,
  `discharge_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`admission_id`, `patient_id`, `patient_name`, `room_number`, `admit_date`, `discharge_date`) VALUES
(4, 2, 'Jake Andrew', 1, '2026-03-19', '0000-00-00'),
(5, 1, 'Kevin Fere', 2, '2026-03-19', '2026-03-20'),
(9, 5, 'Kusum Fernando', 4, '2026-03-23', '2026-03-24');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appoinment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `patient_name` varchar(200) NOT NULL,
  `doc_id` int(11) NOT NULL,
  `doctor_name` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appoinment_id`, `patient_id`, `patient_name`, `doc_id`, `doctor_name`, `date`, `time`) VALUES
(4, 1, 'Kevin Fere', 3, 'DR. Ajith Abesinghe', '2026-03-26', '10:00:00'),
(5, 2, 'Jake Andrew', 4, 'DR. Nilangi Abewardana', '2026-03-28', '10:00:00'),
(6, 1, 'Kevin Fere', 4, 'DR. Nilangi Abewardana', '2026-03-31', '04:00:00'),
(8, 5, 'Kusum Fernando', 5, 'Dr. Prabath Kulasinghe', '2026-03-31', '09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `bill_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `patient_name` varchar(200) NOT NULL,
  `total_amount_Rs` bigint(20) DEFAULT NULL,
  `bill_status` varchar(50) NOT NULL,
  `payment_method` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing`
--

INSERT INTO `billing` (`bill_id`, `patient_id`, `patient_name`, `total_amount_Rs`, `bill_status`, `payment_method`) VALUES
(2, 1, 'Kevin Fere', 1000000, 'payed', 'card'),
(4, 2, 'Jake Andrew', 50000, 'payed', 'cash'),
(11, 1, 'Kevin Fere', 60000, 'payed', 'cash'),
(12, 5, 'Kusum Fernando', 200000, 'payed', 'card');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doc_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `specialization` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doc_id`, `name`, `gender`, `phone`, `specialization`) VALUES
(3, 'DR. Ajith Abesinghe', 'Male', '07773459672', 'Cardiology Specialist'),
(4, 'DR. Nilangi Abewardana', 'Female', '0771797516', 'Cardiology Specialist'),
(5, 'Dr. Prabath Kulasinghe', 'Male', '0772442409', 'skin specialist');

-- --------------------------------------------------------

--
-- Table structure for table `lab_reports`
--

CREATE TABLE `lab_reports` (
  `report_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `patient_name` varchar(200) NOT NULL,
  `test_type` varchar(100) NOT NULL,
  `result` varchar(100) NOT NULL,
  `report_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_reports`
--

INSERT INTO `lab_reports` (`report_id`, `patient_id`, `patient_name`, `test_type`, `result`, `report_date`) VALUES
(2, 1, 'Kevin Fere', 'x-ray', 'positive', '2026-03-19');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `name`, `age`, `phone`, `gender`, `address`) VALUES
(1, 'Kevin Fere', 17, '0767843582', 'Male', '123 George Street, Victoria'),
(2, 'Jake Andrew', 18, '0777456132', 'Male', '123 George Street, Victoria'),
(5, 'Kusum Fernando', 30, '0777345957', 'Female', '36/3A Baseline Road Seeduwa'),
(6, 'Kelab Diago', 17, '0776754754', 'Male', '123 George Street, Victoria'),
(7, 'Hirun Fernando', 21, '0772442409', 'Male', '36/3A Baseline Road Seeduwa');

-- --------------------------------------------------------

--
-- Table structure for table `p_users`
--

CREATE TABLE `p_users` (
  `user_id` int(11) NOT NULL,
  `profile_image` varchar(300) DEFAULT NULL,
  `patient_id` int(11) NOT NULL,
  `patient_name` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `p_users`
--

INSERT INTO `p_users` (`user_id`, `profile_image`, `patient_id`, `patient_name`, `password`, `user_type`) VALUES
(3, NULL, 2, 'Jake Andrew', '$2y$10$nNBB3U/gG/5HdnJONsVbne0XlBGVVCZIIFhvt1TDjpzY0/3vA3aLu', 'patient'),
(5, 'kevin.webp', 1, 'Kevin Fere', '$2y$10$ju2M4F1nuuR1Bi0ObyqtEejLYATeRow2GPuq3ZySUwyA.KcBEHZFi', 'patient'),
(6, 'kusum.webp', 5, 'Kusum Fernando', '$2y$10$laPCHyTgIJUAWS28TNftV.WUQbGJDBs1cm5FDTRRmWr7sCN2/oh2.', 'patient'),
(8, 'kelab.webp', 6, 'Kelab Diago', '$2y$10$dz.SpXFJ45mZTzMu0BZccekIO8eJ550kjUT8zx33JiMoxyIRd4Mcu', 'patient'),
(9, 'hirun.png', 7, 'Hirun Fernando', '$2y$10$4bQwwWLmIwdlZDUzI.UWsOkgq1IEHockteB1N2D20A6BnvQnFkWzy', 'patient');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_number` int(11) NOT NULL,
  `type` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_number`, `type`, `status`) VALUES
(1, 'single bed', 'not available'),
(2, 'single bed', 'available'),
(3, 'double bed', 'available'),
(4, 'double bed', 'available'),
(5, 'single bed', 'available'),
(6, 'double bed', 'available'),
(7, 'single bed', 'available'),
(8, 'double bed', 'available'),
(9, 'single bed', 'available'),
(10, 'single bed', 'available'),
(11, 'double', 'available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`admission_id`),
  ADD KEY `fk_room` (`room_number`),
  ADD KEY `fk_pat_admit` (`patient_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appoinment_id`),
  ADD KEY `fk_patient` (`patient_id`),
  ADD KEY `fk_doctors` (`doc_id`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`bill_id`),
  ADD KEY `fk_pat` (`patient_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doc_id`);

--
-- Indexes for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `fk_pat_labs` (`patient_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`);

--
-- Indexes for table `p_users`
--
ALTER TABLE `p_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `admission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appoinment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `p_users`
--
ALTER TABLE `p_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `fk_pat_admit` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `fk_room` FOREIGN KEY (`room_number`) REFERENCES `rooms` (`room_number`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_doctors` FOREIGN KEY (`doc_id`) REFERENCES `doctors` (`doc_id`),
  ADD CONSTRAINT `fk_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Constraints for table `billing`
--
ALTER TABLE `billing`
  ADD CONSTRAINT `fk_pat` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Constraints for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD CONSTRAINT `fk_pat_labs` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
