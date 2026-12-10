-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 09:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vaccination_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `child_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `vaccine_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` time NOT NULL,
  `status` enum('Pending','Approved','Rejected','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `child_id`, `doctor_id`, `vaccine_id`, `hospital_id`, `appt_date`, `appt_time`, `status`, `created_at`) VALUES
(1, 5, 1, 1, 32, 1, '2026-12-22', '09:00:00', 'Approved', '2026-12-03 19:22:50'),
(2, 8, 2, 1, 1, 1, '2026-12-04', '09:00:00', 'Completed', '2026-12-03 19:44:22');

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date NOT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `birth_cert_no` varchar(40) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `birth_weight` decimal(4,2) DEFAULT NULL,
  `delivery_type` varchar(20) DEFAULT NULL,
  `allergies` varchar(255) DEFAULT NULL,
  `medical_conditions` varchar(255) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `user_id`, `full_name`, `gender`, `dob`, `birth_place`, `birth_cert_no`, `blood_group`, `birth_weight`, `delivery_type`, `allergies`, `medical_conditions`, `notes`, `created_at`) VALUES
(1, 5, 'Ashar', 'Male', '2026-07-08', 'Karachi', '3333333333333333', 'O-', 10.00, 'C-section', 'flu', 'stable', 'none', '2026-12-03 19:19:01'),
(2, 8, 'Noor', 'Male', '2026-12-04', 'Karachi', '333333555', 'AB-', 24.00, NULL, 'flu', 'stable', 'none', '2026-12-03 19:41:34');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('New','Read') DEFAULT 'New',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Ashar', 'ashar@gmail.com', 'Contact Us Feedback', 'good services', 'New', '2026-12-03 20:41:04'),
(2, 'Noor', 'noor@gmail.com', 'Contact Us Feedback', 'good', 'New', '2026-12-03 20:45:34'),
(3, 'saifi', 'saifi@gamil.com', 'Contact Us Feedback', 'hye', 'New', '2026-12-03 20:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `job_title` varchar(150) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `university` varchar(150) DEFAULT NULL,
  `training` varchar(255) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `license_no` varchar(40) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `available_days` varchar(40) DEFAULT 'Mon-Sat',
  `start_time` time DEFAULT '09:00:00',
  `end_time` time DEFAULT '14:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `hospital_id`, `name`, `designation`, `job_title`, `specialization`, `qualification`, `university`, `training`, `experience_years`, `license_no`, `phone`, `email`, `available_days`, `start_time`, `end_time`) VALUES
(1, 1, 'Dr. Ayesha Khan', 'Senior Consultant', 'Head of Child Vaccination Unit', 'Paediatrics', 'MBBS, FCPS (Paediatrics)', 'Dow University of Health Sciences', 'FCPS training in Paediatrics, Karachi', 12, 'PMDC-SAMPLE-001', '0300-1111111', 'ayesha@example.com', 'Mon-Sat', '09:00:00', '14:00:00'),
(2, 1, 'Dr. Imran Siddiqui', 'Medical Officer', 'Immunization Medical Officer', 'General Medicine', 'MBBS', 'Liaquat University of Medical and Health Sciences', 'EPI vaccinator training', 6, 'PMDC-SAMPLE-002', '0300-2222222', 'imran@example.com', 'Mon-Sun', '14:00:00', '19:00:00'),
(3, 2, 'Dr. Fatima Noor', 'Consultant', 'Child Health Consultant', 'Paediatrics', 'MBBS, DCH', 'Aga Khan University', 'Diploma in Child Health', 9, 'PMDC-SAMPLE-003', '0300-3333333', 'fatima@example.com', 'Mon-Sat', '09:00:00', '13:00:00'),
(4, 2, 'Dr. Bilal Ahmed', 'Medical Officer', 'Vaccination Medical Officer', 'General Medicine', 'MBBS', 'Jinnah Sindh Medical University', 'Immunization course', 5, 'PMDC-SAMPLE-004', '0300-4444444', 'bilal@example.com', 'Mon-Sat', '13:00:00', '17:00:00'),
(5, 3, 'Dr. Sana Malik', 'Family Physician', 'Family and Travel Vaccination Physician', 'Family Medicine', 'MBBS, MCPS (Family Medicine)', 'King Edward Medical University', 'MCPS training in Family Medicine', 8, 'PMDC-SAMPLE-005', '0300-5555555', 'sana@example.com', 'Mon-Sat', '10:00:00', '14:00:00'),
(6, 3, 'Dr. Hamza Yousuf', 'Paediatrician', 'Child Specialist', 'Paediatrics', 'MBBS, FCPS (Paediatrics)', 'Dow University of Health Sciences', 'FCPS training at a teaching hospital', 7, 'PMDC-SAMPLE-006', '0300-6666666', 'hamza@example.com', 'Mon-Sat', '14:00:00', '18:00:00'),
(7, 4, 'Dr. Rubina Hashmi', 'Professor of Paediatrics', 'Head of Immunization Department', 'Paediatrics (Vaccinology)', 'MBBS, FCPS (Paediatrics)', 'Ziauddin University', 'Fellowship in Paediatric Infectious Diseases', 18, 'PMDC-SAMPLE-007', '0300-7777771', 'rubina@example.com', 'Mon-Sat', '09:00:00', '15:00:00'),
(8, 4, 'Dr. Kamran Ali Shah', 'Assistant Professor', 'Child Vaccination Consultant', 'Paediatrics', 'MBBS, MRCPCH', 'Jinnah Sindh Medical University', 'MRCPCH examinations and paediatric residency', 10, 'PMDC-SAMPLE-008', '0300-7777772', 'kamran@example.com', 'Mon-Sun', '15:00:00', '21:00:00'),
(9, 5, 'Dr. Nasreen Baig', 'Senior Consultant', 'Mother and Newborn Vaccination In-charge', 'Gynaecology and Obstetrics', 'MBBS, FCPS (Gynaecology)', 'Liaquat University of Medical and Health Sciences', 'FCPS training in Gynaecology', 15, 'PMDC-SAMPLE-009', '0300-7777773', 'nasreen@example.com', 'Mon-Sat', '09:00:00', '14:00:00'),
(10, 5, 'Dr. Owais Rahman', 'Consultant Neonatologist', 'Newborn Vaccination Doctor', 'Neonatology', 'MBBS, FCPS (Paediatrics)', 'Baqai Medical University', 'Neonatology fellowship', 9, 'PMDC-SAMPLE-010', '0300-7777774', 'owais@example.com', 'Mon-Sat', '14:00:00', '19:00:00'),
(11, 6, 'Dr. Hina Farooq', 'Family Physician', 'Child and Adolescent Vaccination Physician', 'Family Medicine', 'MBBS, MCPS (Family Medicine)', 'Allama Iqbal Medical College', 'MCPS training and immunization certificate', 8, 'PMDC-SAMPLE-011', '0300-7777775', 'hina@example.com', 'Mon-Sat', '10:00:00', '15:00:00'),
(12, 6, 'Dr. Zeeshan Anwar', 'General Practitioner', 'Vaccination and Travel Medicine Doctor', 'General Practice', 'MBBS', 'Rawalpindi Medical University', 'Travel medicine certificate', 6, 'PMDC-SAMPLE-012', '0300-7777776', 'zeeshan@example.com', 'Mon-Sat', '15:00:00', '20:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `family`
--

CREATE TABLE `family` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `father_cnic` varchar(20) DEFAULT NULL,
  `father_occupation` varchar(80) DEFAULT NULL,
  `father_phone` varchar(20) DEFAULT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `mother_cnic` varchar(20) DEFAULT NULL,
  `mother_occupation` varchar(80) DEFAULT NULL,
  `mother_phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(60) DEFAULT NULL,
  `emergency_name` varchar(100) DEFAULT NULL,
  `emergency_relation` varchar(40) DEFAULT NULL,
  `emergency_phone` varchar(20) DEFAULT NULL,
  `family_members` int(11) DEFAULT NULL,
  `siblings` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `family`
--

INSERT INTO `family` (`id`, `user_id`, `father_name`, `father_cnic`, `father_occupation`, `father_phone`, `mother_name`, `mother_cnic`, `mother_occupation`, `mother_phone`, `address`, `city`, `emergency_name`, `emergency_relation`, `emergency_phone`, `family_members`, `siblings`) VALUES
(1, 8, 'Zahid', '44444444444444444444', 'Teacher', '75433333333555', 'Samra', '333333333333333', 'house wife', '33333333367777', 'North Nazimabad', 'Karachi', 'Zahid', 'daughter', '22222222222233', 3, 'no');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `city` varchar(60) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `open_time` time DEFAULT '09:00:00',
  `close_time` time DEFAULT '17:00:00',
  `working_days` varchar(40) DEFAULT 'Mon-Sat',
  `registration_no` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `city`, `address`, `phone`, `open_time`, `close_time`, `working_days`, `registration_no`, `image_path`) VALUES
(1, 'City Hospital', 'Karachi', 'Main Shahrah-e-Faisal', '021-1111111', '08:00:00', '20:00:00', 'Mon-Sun', NULL, NULL),
(2, 'Health Center', 'Karachi', 'Gulshan-e-Iqbal', '021-2222222', '09:00:00', '17:00:00', 'Mon-Sat', NULL, NULL),
(3, 'Care Clinic', 'Karachi', 'Clifton', '021-3333333', '10:00:00', '18:00:00', 'Mon-Sat', NULL, NULL),
(4, 'Al-Shifa Children Hospital', 'Karachi', 'Nazimabad No. 3', '021-4444444', '08:00:00', '21:00:00', 'Mon-Sun', NULL, NULL),
(5, 'Mother and Child Care Hospital', 'Karachi', 'Saddar', '021-5555000', '09:00:00', '19:00:00', 'Mon-Sat', NULL, NULL),
(6, 'Noor Family Clinic', 'Karachi', 'Malir Cantt Road', '021-6666000', '10:00:00', '20:00:00', 'Mon-Sat', NULL, NULL),
(8, 'AL-REHMAN', 'karachi', 'GULSHAN ,KARACHI', '02133456789', '09:00:00', '17:00:00', 'Mon-Sat', 'HOSP-2026-00003', NULL),
(9, 'Dr. Ziauddin Hospital', 'Karachi', 'North Nazimabad', '03311116666', '09:00:00', '17:00:00', 'Mon-Sat', 'HOSP-2026-00005', 'assets/uploads/hospitals/d817a6ea454e45f0389b9af693c3f7dd.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hospital_requests`
--

CREATE TABLE `hospital_requests` (
  `id` int(11) NOT NULL,
  `hospital_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `registration_no` varchar(100) DEFAULT NULL,
  `hospital_type` varchar(100) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_requests`
--

INSERT INTO `hospital_requests` (`id`, `hospital_name`, `email`, `phone`, `address`, `city`, `registration_no`, `hospital_type`, `admin_name`, `password`, `status`, `created_at`, `image_path`) VALUES
(1, 'PATEL', 'patel@gmail.com', '0345678900', 'SADAR Karachi', 'karachi', 'HOSP-2026-00001', 'Government', 'SAJJAD ALI', '$2y$10$EDVbg9ZhEcjeNxgf7QqHwulxU/sb9y/xJIFAuWWxESdKIxRP5SBgK', 'approved', '2026-11-23 08:09:45', NULL),
(2, 'AGHA KHAN', 'aghakhan@gmail.com', '03134568298', 'SADAR Karachi', 'karachi', 'HOSP-2026-00002', 'Government', 'ARHAM KHAN', '$2y$10$zc450kaJ4c7g4g/wRMD.TurCHplvXMJHcrdGaCfLBemu3hAV8qiKW', 'approved', '2026-11-23 09:51:20', NULL),
(3, 'AL-REHMAN', 'alrehman@gmail.com', '02133456789', 'GULSHAN ,KARACHI', 'karachi', 'HOSP-2026-00003', 'Clinic', 'SARA KHAN', '$2y$10$LZVcnU2cO9xTGGVL3vyC.OFgV8LXt3CUHenHPV6pdvPpD0n9lP4NG', 'approved', '2026-11-23 11:16:00', NULL),
(4, 'civil', 'civil@gmail.com', '98765432222', 'sadar', 'karachi', 'HOSP-2026-00004', 'Government', 'Meer Shah', '$2y$10$MgfQ3YrEmWFVFe6dJhU8BOXxfeFk1BZ6idX9zx7GP4Y47FI7KfNYW', 'approved', '2026-12-03 17:46:12', 'assets/uploads/hospitals/abc811eca38819993d7bcad50f18b5a5.jpg'),
(5, 'Dr. Ziauddin Hospital', 'zia@gmail.com', '03311116666', 'North Nazimabad', 'Karachi', 'HOSP-2026-00005', 'Private', 'Zia', '$2y$10$wYpEpNI5E2Uf7tDBzJflZeD2fjnUo7jkqSnvfaaYw6UA.Dki1UEH.', 'approved', '2026-12-03 19:13:22', 'assets/uploads/hospitals/d817a6ea454e45f0389b9af693c3f7dd.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hospital_request_vaccines`
--

CREATE TABLE `hospital_request_vaccines` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospital_vaccines`
--

CREATE TABLE `hospital_vaccines` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_vaccines`
--

INSERT INTO `hospital_vaccines` (`id`, `hospital_id`, `vaccine_id`, `stock`) VALUES
(1, 1, 1, 49),
(2, 1, 2, 50),
(3, 1, 3, 50),
(4, 1, 4, 50),
(5, 1, 5, 50),
(6, 1, 6, 50),
(7, 1, 7, 50),
(8, 1, 8, 50),
(9, 1, 9, 50),
(10, 1, 10, 50),
(11, 1, 11, 50),
(12, 1, 12, 50),
(13, 1, 13, 50),
(14, 1, 14, 50),
(15, 1, 15, 50),
(16, 1, 16, 50),
(17, 1, 17, 50),
(18, 1, 18, 50),
(19, 1, 19, 50),
(20, 1, 20, 50),
(21, 1, 21, 50),
(22, 1, 22, 50),
(23, 1, 23, 50),
(24, 1, 24, 50),
(25, 1, 25, 50),
(26, 1, 26, 50),
(27, 1, 27, 50),
(28, 1, 28, 50),
(29, 1, 29, 50),
(30, 1, 30, 50),
(31, 1, 31, 50),
(32, 1, 32, 50),
(33, 1, 33, 50),
(34, 1, 34, 50),
(35, 1, 35, 50),
(36, 1, 36, 50),
(37, 1, 37, 50),
(38, 1, 38, 50),
(39, 1, 39, 50),
(40, 1, 40, 50),
(41, 1, 41, 50),
(42, 1, 42, 50),
(43, 1, 43, 50),
(44, 1, 44, 50),
(45, 1, 45, 50),
(46, 1, 46, 50),
(64, 2, 1, 40),
(65, 2, 2, 40),
(66, 2, 3, 40),
(67, 2, 4, 40),
(68, 2, 5, 40),
(69, 2, 6, 40),
(70, 2, 7, 40),
(71, 2, 8, 40),
(72, 2, 9, 40),
(73, 2, 10, 40),
(74, 2, 11, 40),
(75, 2, 12, 40),
(76, 2, 13, 40),
(77, 2, 14, 40),
(78, 2, 15, 40),
(79, 2, 16, 40),
(80, 2, 17, 40),
(81, 2, 18, 40),
(82, 2, 19, 40),
(83, 2, 20, 40),
(84, 2, 21, 40),
(85, 2, 46, 40),
(95, 3, 17, 30),
(96, 3, 19, 30),
(97, 3, 22, 30),
(98, 3, 23, 30),
(99, 3, 24, 30),
(100, 3, 25, 30),
(101, 3, 26, 30),
(102, 3, 27, 30),
(103, 3, 28, 30),
(104, 3, 29, 30),
(105, 3, 30, 30),
(106, 3, 31, 30),
(107, 3, 32, 30),
(108, 3, 33, 30),
(109, 3, 34, 30),
(110, 3, 35, 30),
(111, 3, 36, 30),
(112, 3, 37, 30),
(113, 3, 38, 30),
(114, 3, 39, 30),
(115, 3, 40, 30),
(116, 3, 41, 30),
(117, 3, 42, 30),
(118, 3, 43, 30),
(119, 3, 44, 30),
(120, 3, 45, 30),
(126, 4, 1, 60),
(127, 4, 2, 60),
(128, 4, 3, 60),
(129, 4, 4, 60),
(130, 4, 5, 60),
(131, 4, 6, 60),
(132, 4, 7, 60),
(133, 4, 8, 60),
(134, 4, 9, 60),
(135, 4, 10, 60),
(136, 4, 11, 60),
(137, 4, 12, 60),
(138, 4, 13, 60),
(139, 4, 14, 60),
(140, 4, 15, 60),
(141, 4, 16, 60),
(142, 4, 17, 60),
(143, 4, 18, 60),
(144, 4, 19, 60),
(145, 4, 21, 60),
(146, 4, 22, 60),
(147, 4, 23, 60),
(148, 4, 24, 60),
(149, 4, 25, 60),
(150, 4, 26, 60),
(151, 4, 27, 60),
(152, 4, 28, 60),
(153, 4, 33, 60),
(154, 4, 34, 60),
(155, 4, 35, 60),
(156, 4, 36, 60),
(157, 4, 37, 60),
(158, 4, 38, 60),
(159, 4, 39, 60),
(160, 4, 40, 60),
(161, 4, 41, 60),
(162, 4, 42, 60),
(163, 4, 43, 60),
(164, 4, 44, 60),
(165, 4, 46, 60),
(189, 5, 1, 45),
(190, 5, 2, 45),
(191, 5, 3, 45),
(192, 5, 4, 45),
(193, 5, 5, 45),
(194, 5, 6, 45),
(195, 5, 7, 45),
(196, 5, 8, 45),
(197, 5, 9, 45),
(198, 5, 10, 45),
(199, 5, 11, 45),
(200, 5, 12, 45),
(201, 5, 13, 45),
(202, 5, 14, 45),
(203, 5, 15, 45),
(204, 5, 16, 45),
(205, 5, 17, 45),
(206, 5, 18, 45),
(207, 5, 19, 45),
(208, 5, 20, 45),
(209, 5, 21, 45),
(210, 5, 23, 45),
(211, 5, 26, 45),
(212, 5, 33, 45),
(213, 5, 34, 45),
(214, 5, 36, 45),
(215, 5, 46, 45),
(220, 6, 1, 35),
(221, 6, 17, 35),
(222, 6, 18, 35),
(223, 6, 19, 35),
(224, 6, 21, 35),
(225, 6, 22, 35),
(226, 6, 23, 35),
(227, 6, 24, 35),
(228, 6, 25, 35),
(229, 6, 26, 35),
(230, 6, 27, 35),
(231, 6, 28, 35),
(232, 6, 29, 35),
(233, 6, 30, 35),
(234, 6, 31, 35),
(235, 6, 32, 35),
(236, 6, 33, 35),
(237, 6, 34, 35),
(238, 6, 35, 35),
(239, 6, 36, 35),
(240, 6, 37, 35),
(241, 6, 38, 35),
(242, 6, 39, 35),
(243, 6, 40, 35),
(244, 6, 41, 35),
(245, 6, 42, 35),
(246, 6, 43, 35),
(247, 6, 44, 35),
(248, 6, 45, 35),
(314, 8, 1, 50),
(315, 8, 2, 50),
(316, 8, 3, 50),
(317, 8, 4, 50),
(318, 8, 5, 50),
(319, 8, 6, 50),
(320, 8, 7, 50),
(321, 8, 8, 50),
(322, 8, 9, 50),
(323, 8, 10, 50),
(324, 8, 11, 50),
(325, 8, 12, 50),
(326, 8, 13, 50),
(327, 8, 14, 50),
(328, 8, 15, 50),
(329, 8, 16, 50),
(330, 8, 17, 50),
(331, 8, 18, 50),
(332, 8, 19, 50),
(333, 8, 20, 50),
(334, 8, 21, 50),
(335, 8, 22, 50),
(336, 8, 23, 50),
(337, 8, 24, 50),
(338, 8, 25, 50),
(339, 8, 26, 50),
(340, 8, 27, 50),
(341, 8, 28, 50),
(342, 8, 29, 50),
(343, 8, 30, 50),
(344, 8, 31, 50),
(345, 8, 32, 50),
(346, 8, 33, 50),
(347, 8, 34, 50),
(348, 8, 35, 50),
(349, 8, 36, 50),
(350, 8, 37, 50),
(351, 8, 38, 50),
(352, 8, 39, 50),
(353, 8, 40, 50),
(354, 8, 41, 50),
(355, 8, 42, 50),
(356, 8, 43, 50),
(357, 8, 44, 50),
(358, 8, 45, 50),
(359, 8, 46, 50),
(423, 9, 1, 50),
(424, 9, 2, 50),
(425, 9, 3, 50),
(426, 9, 4, 50),
(427, 9, 5, 50),
(428, 9, 6, 50),
(429, 9, 7, 50),
(430, 9, 8, 50),
(431, 9, 9, 50),
(432, 9, 10, 50),
(433, 9, 11, 50),
(434, 9, 12, 50),
(435, 9, 13, 50),
(436, 9, 14, 50),
(437, 9, 15, 50),
(438, 9, 16, 50),
(439, 9, 17, 50),
(440, 9, 18, 50),
(441, 9, 19, 50),
(442, 9, 20, 50),
(443, 9, 21, 50),
(444, 9, 22, 50),
(445, 9, 23, 50),
(446, 9, 24, 50),
(447, 9, 25, 50),
(448, 9, 26, 50),
(449, 9, 27, 50),
(450, 9, 28, 50),
(451, 9, 29, 50),
(452, 9, 30, 50),
(453, 9, 31, 50),
(454, 9, 32, 50),
(455, 9, 33, 50),
(456, 9, 34, 50),
(457, 9, 35, 50),
(458, 9, 36, 50),
(459, 9, 37, 50),
(460, 9, 38, 50),
(461, 9, 39, 50),
(462, 9, 40, 50),
(463, 9, 41, 50),
(464, 9, 42, 50),
(465, 9, 43, 50),
(466, 9, 44, 50),
(467, 9, 45, 50),
(468, 9, 46, 50);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','patient','hospital') DEFAULT 'patient',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `profile_image`) VALUES
(1, 'Admin', 'admin@vms.com', '', '$2b$10$52SaWxGzeKXNpdtZtS3NfOS6D9vcxBmWROzYV4CkZCMyqZUajND.G', 'admin', '2026-12-02 14:29:25', NULL),
(2, 'Meer Shah', 'civil@gmail.com', '98765432222', '$2y$10$MgfQ3YrEmWFVFe6dJhU8BOXxfeFk1BZ6idX9zx7GP4Y47FI7KfNYW', 'hospital', '2026-12-03 17:47:07', NULL),
(3, 'SARA KHAN', 'alrehman@gmail.com', '02133456789', '$2y$10$LZVcnU2cO9xTGGVL3vyC.OFgV8LXt3CUHenHPV6pdvPpD0n9lP4NG', 'hospital', '2026-12-03 17:47:11', NULL),
(4, 'Zuha', 'zuha@gmail.com', '097543222222344', '$2y$10$6E//JBxQY6VOLuowOJfApuHF0JgJLiLremGC2p66HIHR5tVOl054W', 'patient', '2026-12-03 17:55:27', NULL),
(5, 'Ashar', 'ashar@gmail.com', '034445577888999', '$2y$10$HWVNZO3orxzweZOonYGOo.3V9Wakstua7AEMOA5QxojngQV4hdCwG', 'patient', '2026-12-03 19:14:15', 'uploads/patients/5355e8dd6fb204ee5fb3870c14b21a98.jpg'),
(6, 'Zia', 'zia@gmail.com', '03311116666', '$2y$10$wYpEpNI5E2Uf7tDBzJflZeD2fjnUo7jkqSnvfaaYw6UA.Dki1UEH.', 'hospital', '2026-12-03 19:16:14', NULL),
(7, 'Naimal', 'naimal@vms.com', '03123455678899', '$2y$10$0ccO9gSot1NUPDyCVjD2xuOvSOU0nAmyZJLateupiQl4z5Vj.VziW', 'patient', '2026-12-03 19:37:37', NULL),
(8, 'Noor', 'noor@gmail.com', '888888888888888', '$2y$10$kcymh9cmVjUWaC9wHUBJeeKagNCsCEEBC2O4EjVRomMpXSB9MYhje', 'patient', '2026-12-03 19:40:04', 'uploads/patients/47d33b57918d60e225a14939c463a272.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(40) DEFAULT 'Optional / Private',
  `age_group` varchar(60) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `name`, `category`, `age_group`, `description`) VALUES
(1, 'BCG', 'Routine (EPI)', 'At birth', 'Tuberculosis'),
(2, 'Hepatitis B (birth dose)', 'Routine (EPI)', 'At birth', 'Hepatitis B'),
(3, 'OPV-0', 'Routine (EPI)', 'At birth', 'Oral polio'),
(4, 'OPV-1', 'Routine (EPI)', '6 weeks', 'Oral polio'),
(5, 'OPV-2', 'Routine (EPI)', '10 weeks', 'Oral polio'),
(6, 'OPV-3', 'Routine (EPI)', '14 weeks', 'Oral polio'),
(7, 'Pentavalent-1', 'Routine (EPI)', '6 weeks', 'DPT + Hep B + Hib'),
(8, 'Pentavalent-2', 'Routine (EPI)', '10 weeks', 'DPT + Hep B + Hib'),
(9, 'Pentavalent-3', 'Routine (EPI)', '14 weeks', 'DPT + Hep B + Hib'),
(10, 'PCV10-1', 'Routine (EPI)', '6 weeks', 'Pneumococcal'),
(11, 'PCV10-2', 'Routine (EPI)', '10 weeks', 'Pneumococcal'),
(12, 'PCV10-3', 'Routine (EPI)', '14 weeks', 'Pneumococcal'),
(13, 'Rotavirus-1', 'Routine (EPI)', '6 weeks', 'Rotavirus diarrhoea'),
(14, 'Rotavirus-2', 'Routine (EPI)', '10 weeks', 'Rotavirus diarrhoea'),
(15, 'IPV-1', 'Routine (EPI)', '14 weeks', 'Injectable polio'),
(16, 'IPV-2', 'Routine (EPI)', '9 months', 'Injectable polio'),
(17, 'Measles-Rubella 1', 'Routine (EPI)', '9 months', 'Measles and rubella'),
(18, 'Measles-Rubella 2', 'Routine (EPI)', '15 months', 'Measles and rubella'),
(19, 'Typhoid Conjugate', 'Routine (EPI)', '9 months+', 'Typhoid fever'),
(20, 'Tetanus Toxoid (TT)', 'Routine (EPI)', 'Pregnant women', 'Tetanus protection for mother and newborn'),
(21, 'HPV', 'Routine (EPI)', '9-14 years (girls)', 'Cervical cancer prevention'),
(22, 'Chickenpox (Varicella)', 'Optional / Private', '12-15 months', 'Chickenpox'),
(23, 'Hepatitis A', 'Optional / Private', '12 months+', 'Hepatitis A'),
(24, 'MMR', 'Optional / Private', '12-15 months', 'Measles, mumps, rubella'),
(25, 'DPT Booster', 'Optional / Private', '18 months / 4-6 years', 'Diphtheria, pertussis, tetanus'),
(26, 'Influenza (Flu)', 'Optional / Private', '6 months+ yearly', 'Seasonal flu'),
(27, 'Meningococcal ACWY', 'Optional / Private', '2 years+', 'Meningitis'),
(28, 'COVID-19', 'Optional / Private', '12 years+', 'COVID-19'),
(29, 'Td / Tdap Booster', 'Optional / Private', 'Adolescent / adult', 'Tetanus, diphtheria, pertussis'),
(30, 'Hepatitis B (adult)', 'Optional / Private', 'Adults', 'Hepatitis B'),
(31, 'Rabies', 'Optional / Private', 'Any age (after bite)', 'Rabies'),
(32, 'Cholera (oral)', 'Optional / Private', '1 year+', 'Cholera'),
(33, 'Hexavalent (DTaP-IPV-Hib-HepB)', 'Optional / Private', '6, 10, 14 weeks', 'Diphtheria, tetanus, pertussis, polio, Hib, hepatitis B'),
(34, 'PCV13 (Pneumococcal)', 'Optional / Private', '6 weeks+', 'Pneumococcal disease'),
(35, 'Rotavirus (3-dose, private)', 'Optional / Private', '6 weeks+', 'Rotavirus diarrhoea'),
(36, 'Hepatitis B (dose 2 and 3)', 'Optional / Private', '1 and 6 months', 'Hepatitis B'),
(37, 'Hib Booster', 'Optional / Private', '12-18 months', 'Haemophilus influenzae type b'),
(38, 'OPV Booster', 'Optional / Private', '18 months', 'Oral polio booster'),
(39, 'DTaP-IPV Booster', 'Optional / Private', '4-6 years', 'Diphtheria, tetanus, pertussis, polio booster'),
(40, 'Typhoid Booster', 'Optional / Private', '3 years', 'Typhoid fever booster'),
(41, 'Hepatitis A (dose 2)', 'Optional / Private', '18 months+', 'Hepatitis A'),
(42, 'Chickenpox (dose 2)', 'Optional / Private', '4-6 years', 'Chickenpox'),
(43, 'MMRV', 'Optional / Private', '12 months+', 'Measles, mumps, rubella, varicella'),
(44, 'Meningococcal B', 'Optional / Private', '2 months+', 'Meningitis B'),
(45, 'Japanese Encephalitis', 'Optional / Private', '9 months+ (travel)', 'Japanese encephalitis'),
(46, 'Measles (zero dose)', 'Routine (EPI)', '6-9 months (outbreak)', 'Early measles dose during outbreaks');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appointments_user` (`user_id`),
  ADD KEY `fk_appointments_child` (`child_id`),
  ADD KEY `fk_appointments_doctor` (`doctor_id`),
  ADD KEY `fk_appointments_vaccine` (`vaccine_id`),
  ADD KEY `fk_appointments_hospital` (`hospital_id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_children_user` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_doctors_hospital` (`hospital_id`);

--
-- Indexes for table `family`
--
ALTER TABLE `family`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_no` (`registration_no`);

--
-- Indexes for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `registration_no` (`registration_no`);

--
-- Indexes for table `hospital_request_vaccines`
--
ALTER TABLE `hospital_request_vaccines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_request_vaccine` (`request_id`,`vaccine_id`),
  ADD KEY `idx_hrv_vaccine` (`vaccine_id`);

--
-- Indexes for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_hospital_vaccine` (`hospital_id`,`vaccine_id`),
  ADD KEY `fk_hv_vaccine` (`vaccine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `family`
--
ALTER TABLE `family`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hospital_request_vaccines`
--
ALTER TABLE `hospital_request_vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=486;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointments_child` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointments_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_appointments_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointments_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `fk_children_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `fk_doctors_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `family`
--
ALTER TABLE `family`
  ADD CONSTRAINT `fk_family_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hospital_request_vaccines`
--
ALTER TABLE `hospital_request_vaccines`
  ADD CONSTRAINT `fk_hrv_request` FOREIGN KEY (`request_id`) REFERENCES `hospital_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hrv_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD CONSTRAINT `fk_hv_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hv_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
