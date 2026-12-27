-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 06:08 AM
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
-- Database: `medicore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` varchar(30) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `department_id`, `appointment_date`, `appointment_time`, `reason`, `status`) VALUES
(1, 2, 5, 1, '2026-12-29', '10:00 AM', 'gen', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`) VALUES
(1, 'Cardiology'),
(8, 'Dental Care'),
(5, 'Dermatology'),
(6, 'General Medicine'),
(7, 'Gynecology'),
(2, 'Neurology'),
(3, 'Orthopedics'),
(4, 'Pediatrics');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('patient','doctor','receptionist','admin') NOT NULL DEFAULT 'patient',
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `dob`, `gender`, `address`, `password`, `role`, `department_id`) VALUES
(1, 'parag sarker', 'ppaap566@gmail.com', '01777000068', '2005-07-12', 'Male', 'Basundhara', '$2y$10$hirS8LGq5PN3j.uhur2v5OgmWccqFjd5XKjDGY7VpvPX0bJZZ.Cau', 'patient', NULL),
(2, 'Sheikh Fardin', 'sheikhfardin57002@gmail.com', '01777000068', '2003-02-05', 'Male', 'Khilgaon, Dhaka', '$2y$10$MFtdXpcI2nZS5VzcjO0/deGvQiCAczgOufznhYrplF6hYKA.jOC1C', 'patient', NULL),
(3, 'Sheikh Fardin', 'abc@gmail.com', '01777000068', '2007-01-30', 'Male', 'DHAKA, Chittagong', '$2y$10$KIrMLx2rrqx6bLKOWLmVa.qlubjGU.Qy3wGW5OcMdNm0NVnEGSb7e', 'patient', NULL),
(4, 'AMIN', 'abcd@gmail.com', '01822963676', '2003-03-05', 'Male', 'Dinajpur', '$2y$10$cXoSUfd5ik36ATyANBPOdOnA6GyLBA/BTUGpBaPWMOM/EpdG./f.O', 'patient', NULL),
(5, 'Test Doctor', 'doctor.test@example.com', '01700000000', NULL, NULL, NULL, '$2y$10$NdYEUb01ctry2/aGokKUdOKyUuUOwNCu5qEqjFjQLbgZZPuwJq7.i', 'doctor', 1),
(6, 'Test Receptionist', '	receptionist.test@example.com', NULL, NULL, NULL, NULL, '$2y$10$OKoD3NEhQ1UoZ8ActKPCrOSGf.7q8wGC3XvCFF4MwopvJtzW5s9Dy', 'receptionist', NULL),
(7, 'Test Receptionist', 'receptionist.test@example.com', NULL, NULL, NULL, NULL, '$2y$10$0HbCdI/HYbvXIA3V6bFkw.7qDTCGftdqPs1yhpEPcuHUIn3oMh3lK', 'receptionist', NULL),
(8, 'Test Admin', 'admin.test@example.com', NULL, NULL, NULL, NULL, '$2y$10$NHVXPiype9Zq4gUJWCs1b.mEOG66Lc4qFO95Hij2p6QYqb3VBI.cG', 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `department_id` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
