-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 10:08 AM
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
-- Database: `wellcare`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled','upcoming') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `type`, `status`) VALUES
(1, 1, 1, '2026-04-28', '14:00:00', 'Follow-up', 'confirmed'),
(2, 1, 2, '2026-05-05', '11:00:00', 'COVID-19 Consultation', 'confirmed'),
(3, 2, 1, '2026-04-29', '09:00:00', 'COVID-19 Consultation', 'confirmed'),
(4, 1, 1, '2026-05-14', '09:00:00', 'COVID-19 Consultation', 'confirmed'),
(5, 6, 2, '2026-05-06', '11:00:00', 'Test Result Review', 'confirmed'),
(6, 10, 2, '2026-05-07', '11:00:00', 'COVID-19 Consultation', 'confirmed'),
(7, 11, 2, '2026-05-07', '11:00:00', 'Test Result Review', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `fee` decimal(10,2) DEFAULT 2500.00,
  `available_slots` int(11) DEFAULT 8,
  `status` enum('available','limited','unavailable') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization`, `email`, `phone`, `fee`, `available_slots`, `status`) VALUES
(1, 'Dr. Sara Ahmed', 'General Physician', 'sara.ahmed@hospital.com', '+92 300 1111111', 2500.00, 8, 'available'),
(2, 'Dr. Bilal Raza', 'Pulmonologist', 'bilal.raza@hospital.com', '+92 300 2222222', 3500.00, 2, 'limited'),
(3, 'Dr. Nadia Malik', 'Cardiologist', 'nadia.malik@hospital.com', '+92 300 3333333', 4000.00, 0, 'unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `lab_reports`
--

CREATE TABLE `lab_reports` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `report_type` varchar(100) DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `result` text DEFAULT NULL,
  `status` enum('pending','ready') DEFAULT 'ready'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_reports`
--

INSERT INTO `lab_reports` (`id`, `patient_id`, `report_type`, `report_date`, `result`, `status`) VALUES
(1, 1, 'COVID-19 PCR Test', '2026-04-15', 'Negative', 'ready'),
(2, 1, 'Complete Blood Count', '2026-04-15', 'Normal Range', 'ready'),
(3, 1, 'Chest X-Ray', '2026-03-02', 'Clear', 'ready');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `patient_id` varchar(20) DEFAULT NULL,
  `covid_status` varchar(20) DEFAULT 'negative',
  `recovery_percentage` int(11) DEFAULT 0,
  `oxygen_level` int(11) DEFAULT 98,
  `temperature` decimal(4,1) DEFAULT 98.4,
  `last_tested_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `patient_id`, `covid_status`, `recovery_percentage`, `oxygen_level`, `temperature`, `last_tested_date`) VALUES
(1, 2, 'PAT-00842', 'negative', 85, 98, 98.4, '2026-04-15'),
(2, 3, 'PAT-00843', 'negative', 90, 98, 98.4, '2026-04-10'),
(3, 4, NULL, 'negative', 0, 98, 98.4, NULL),
(4, 6, NULL, 'negative', 0, 98, 98.4, NULL),
(5, 8, 'PAT-00008', 'negative', 0, 98, 98.4, NULL),
(6, 9, 'PAT-00009', 'negative', 0, 98, 98.4, NULL),
(7, 10, NULL, 'negative', 0, 98, 98.4, NULL),
(8, 11, NULL, 'negative', 0, 98, 98.4, NULL),
(9, 12, NULL, 'negative', 0, 98, 98.4, NULL),
(10, 15, 'PAT-00015', 'negative', 0, 98, 98.4, NULL),
(11, 16, NULL, 'negative', 0, 98, 98.4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','paid') DEFAULT 'pending',
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medication_name` varchar(100) DEFAULT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `status` enum('active','completed') DEFAULT 'active',
  `prescribed_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_id`, `doctor_id`, `medication_name`, `dosage`, `frequency`, `duration_days`, `status`, `prescribed_date`) VALUES
(1, 1, 1, 'Paracetamol', '500mg', 'Twice daily', 7, 'active', '2026-05-05'),
(2, 1, 1, 'Vitamin C', '1000mg', 'Once daily', 14, 'active', '2026-05-05'),
(3, 1, 1, 'Zinc Supplement', 'Once daily', 'Once daily', 14, 'active', '2026-05-05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('patient','hospital','admin') DEFAULT 'patient',
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `status`, `created_at`) VALUES
(1, 'Admin User', 'admin@covidsystem.com', '0192023a7bbd73250516f069df18b500', 'admin', '+92 300 0000000', 'active', '2026-05-04 21:28:51'),
(2, 'Ali Khan', 'ali.khan@gmail.com', 'c63f24079f1d5e4cae3fdc1a29116a7b', 'patient', '+92 300 1234567', 'active', '2026-05-04 21:28:51'),
(3, 'Sara Hussain', 'sara.h@hotmail.com', 'c63f24079f1d5e4cae3fdc1a29116a7b', 'patient', '+92 321 9876543', 'active', '2026-05-04 21:28:51'),
(4, 'Sajid Ali', 'codebysajid@gmail.com', '202cb962ac59075b964b07152d234b70', 'patient', '03032861947', 'active', '2026-05-04 21:41:15'),
(5, 'Sajid Ali', 'sajidalisamo114@gmail.com', '202cb962ac59075b964b07152d234b70', 'hospital', '03032861947', 'active', '2026-05-04 21:46:10'),
(6, 'Sajid Ali', 'a@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'patient', '03032861947', 'active', '2026-05-04 21:50:00'),
(7, 'Sajid Ali', 'sajid@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'hospital', '03032861947', 'active', '2026-05-04 21:51:13'),
(8, 'dfgdf', 'dfdf@kgnga.com', 'a213605fce969643908ae482c1b20579', 'patient', 'dfdf', 'active', '2026-05-05 19:56:41'),
(9, 'Sajid Ali', 'fdgfd@bng.fdrg', '0192023a7bbd73250516f069df18b500', 'patient', '03032861947', 'active', '2026-05-05 20:18:33'),
(10, 'Sajid', 'd@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'patient', '03656650', 'active', '2026-05-05 20:50:56'),
(11, 'Sajid Ali', 'sajjad@gmail.com', 'dcddb75469b4b4875094e14561e573d8', 'patient', '0365665021', 'active', '2026-05-05 20:59:08'),
(12, 'Sajid Ali', 'sajjid@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'patient', '03656650', 'active', '2026-05-05 21:06:55'),
(13, 'sajjid', 'sk@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'hospital', '+92415251', 'active', '2026-05-05 21:24:02'),
(14, 'sami', 'sami@gmail.com', '4a7d1ed414474e4033ac29ccb8653d9b', 'hospital', '412322515', 'active', '2026-05-06 08:01:53'),
(15, 'sami', 'sami@g.com', 'e10adc3949ba59abbe56e057f20f883e', 'patient', '12132231', 'active', '2026-05-06 08:02:57'),
(16, 'sajjad', 'ak47@gamil.com', '670b14728ad9902aecba32e22fa4f6bd', 'patient', '551518457845', 'active', '2026-05-06 08:05:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_id` (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);

--
-- Constraints for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD CONSTRAINT `lab_reports_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
