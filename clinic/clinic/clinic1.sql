-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 09:54 PM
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
-- Database: `clinic1`
--

-- --------------------------------------------------------

--
-- Table structure for table `insurancecompany`
--

CREATE TABLE `insurancecompany` (
  `id` int(11) NOT NULL,
  `cname` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `insurancecompany`
--

INSERT INTO `insurancecompany` (`id`, `cname`) VALUES
(1, 'jordan'),
(2, 'oman');

-- --------------------------------------------------------

--
-- Table structure for table `medications`
--

CREATE TABLE `medications` (
  `med_name` varchar(50) NOT NULL,
  `dosage` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medications`
--

INSERT INTO `medications` (`med_name`, `dosage`) VALUES
('panadol', '1 by 3');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `patient_email` varchar(30) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `patient_email`, `amount`, `payment_date`) VALUES
(1, 'hmz0216797@ju.edu.jo', 100.00, '2025-05-31');

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `nid` varchar(10) NOT NULL,
  `name` varchar(10) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `insurance` int(11) DEFAULT NULL,
  `notes` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`nid`, `name`, `phone`, `email`, `dob`, `insurance`, `notes`) VALUES
('30944587', 'hamza', '0785610635', 'hmzobi16@gmail.com', '2025-05-09', 1, ''),
('3094458735', 'khaled', '0785610635', '0785610635@gmail.com', '2025-05-09', 1, 'hi, i am admin'),
('800', 'omar', '0785610635', 'tetoobaidat@gmail.com', '2025-05-08', 1, ''),
('8000', 'jafar', '0785610635', 'hmz0216797@ju.edu.jo', '2025-05-08', 2, '');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `id` int(11) NOT NULL,
  `patient_email` varchar(30) DEFAULT NULL,
  `doctor_email` varchar(30) DEFAULT NULL,
  `appointment_datetime` datetime DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`id`, `patient_email`, `doctor_email`, `appointment_datetime`, `status`) VALUES
(5, 'hmz0216797@ju.edu.jo', 'tetoobaidat@gmail.com', '2025-05-31 16:00:00', 'scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `treatment_diagnosis`
--

CREATE TABLE `treatment_diagnosis` (
  `id` int(11) NOT NULL,
  `patient_email` varchar(30) DEFAULT NULL,
  `doctor_email` varchar(30) DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `med_name` varchar(50) DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `treatment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatment_diagnosis`
--

INSERT INTO `treatment_diagnosis` (`id`, `patient_email`, `doctor_email`, `diagnosis`, `med_name`, `treatment`, `treatment_date`) VALUES
(2, 'tetoobaidat@gmail.com', 'hmzobi16@gmail.com', 'd1', 'panadol', 't1', '2025-05-08'),
(5, 'hmz0216797@ju.edu.jo', 'tetoobaidat@gmail.com', 'd1', 'panadol', 't1', '2025-05-15'),
(6, 'hmz0216797@ju.edu.jo', 'tetoobaidat@gmail.com', 'd1', 'panadol', 't1', '2025-04-30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(30) NOT NULL,
  `md5password` varchar(100) DEFAULT NULL,
  `role` enum('patient','doctor','staff','admin') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `md5password`, `role`) VALUES
('0785610635@gmail.com', '8950259507cd8ce2a99f8b94674f2b77', 'admin'),
('hmz0216797@ju.edu.jo', '8950259507cd8ce2a99f8b94674f2b77', 'patient'),
('hmzobi16@gmail.com', '8950259507cd8ce2a99f8b94674f2b77', 'staff'),
('tetoobaidat@gmail.com', '8950259507cd8ce2a99f8b94674f2b77', 'doctor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `insurancecompany`
--
ALTER TABLE `insurancecompany`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medications`
--
ALTER TABLE `medications`
  ADD PRIMARY KEY (`med_name`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_email` (`patient_email`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`nid`),
  ADD KEY `email` (`email`),
  ADD KEY `fk_insurance` (`insurance`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_schedule_patient` (`patient_email`),
  ADD KEY `fk_schedule_doctor` (`doctor_email`);

--
-- Indexes for table `treatment_diagnosis`
--
ALTER TABLE `treatment_diagnosis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_doctor_email` (`doctor_email`),
  ADD KEY `fk_med_name` (`med_name`),
  ADD KEY `fk_treatment_patient` (`patient_email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `insurancecompany`
--
ALTER TABLE `insurancecompany`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `treatment_diagnosis`
--
ALTER TABLE `treatment_diagnosis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`);

--
-- Constraints for table `profile`
--
ALTER TABLE `profile`
  ADD CONSTRAINT `fk_insurance` FOREIGN KEY (`insurance`) REFERENCES `insurancecompany` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `profile_ibfk_1` FOREIGN KEY (`insurance`) REFERENCES `insurancecompany` (`id`),
  ADD CONSTRAINT `profile_ibfk_2` FOREIGN KEY (`email`) REFERENCES `users` (`email`);

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_schedule_doctor` FOREIGN KEY (`doctor_email`) REFERENCES `users` (`email`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_schedule_patient` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`),
  ADD CONSTRAINT `schedule_ibfk_2` FOREIGN KEY (`doctor_email`) REFERENCES `users` (`email`);

--
-- Constraints for table `treatment_diagnosis`
--
ALTER TABLE `treatment_diagnosis`
  ADD CONSTRAINT `fk_doctor_email` FOREIGN KEY (`doctor_email`) REFERENCES `users` (`email`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_med_name` FOREIGN KEY (`med_name`) REFERENCES `medications` (`med_name`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_patient_email` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_treatment_patient` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`) ON DELETE CASCADE,
  ADD CONSTRAINT `treatment_diagnosis_ibfk_1` FOREIGN KEY (`patient_email`) REFERENCES `users` (`email`),
  ADD CONSTRAINT `treatment_diagnosis_ibfk_2` FOREIGN KEY (`doctor_email`) REFERENCES `users` (`email`),
  ADD CONSTRAINT `treatment_diagnosis_ibfk_3` FOREIGN KEY (`med_name`) REFERENCES `medications` (`med_name`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
