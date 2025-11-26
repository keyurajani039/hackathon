-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 13, 2025 at 03:33 PM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `complaint_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `student_email` varchar(255) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `department` varchar(100) NOT NULL,
  `status` enum('pending','in_progress','resolved','closed') DEFAULT 'pending',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `admin_reply` text,
  `admin_id` int(11) DEFAULT NULL,
  `admin_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `student_id`, `student_name`, `student_email`, `title`, `description`, `department`, `status`, `priority`, `admin_reply`, `admin_id`, `admin_name`, `created_at`, `updated_at`) VALUES
(1, 3, 'Alice Johnson', 'alice.student@hexagonsquad.com', 'Library WiFi Issues', 'The WiFi in the library is very slow and frequently disconnects during study hours.', 'IT Support', 'resolved', 'high', 'hello', 1, 'Dr. Principal Smith', '2025-09-13 15:07:22', '2025-09-13 15:19:52'),
(2, 3, 'Alice Johnson', 'alice.student@hexagonsquad.com', 'Cafeteria Food Quality', 'The food quality in the main cafeteria has decreased significantly over the past month.', 'Food Services', 'resolved', 'medium', '', 1, 'Dr. Principal Smith', '2025-09-13 15:07:22', '2025-09-13 15:18:25'),
(3, 3, 'Alice Johnson', 'alice.student@hexagonsquad.com', 'Classroom Air Conditioning', 'Room 101 air conditioning is not working properly, making it uncomfortable for classes.', 'Maintenance', 'resolved', 'low', NULL, NULL, NULL, '2025-09-13 15:07:22', '2025-09-13 15:07:22'),
(4, 3, 'Alice Johnson', 'alice.student@hexagonsquad.com', 'Test Complaint', 'This is a test complaint to check if submission works properly.', 'IT Support', 'resolved', 'medium', '', 1, 'Dr. Principal Smith', '2025-09-13 15:08:04', '2025-09-13 15:19:41'),
(5, 14, 'neel', 'neel@gmail.com', 'hdkhsdkjf', 'dgjkdsfjdg', 'Library', 'resolved', 'medium', '', 1, 'Dr. Principal Smith', '2025-09-13 15:14:42', '2025-09-13 15:18:35'),
(6, 14, 'neel', 'neel@gmail.com', 'gddgddhdgndgfd', 'kfjfvmjhfm', 'Maintenance', 'resolved', 'high', '', 1, 'Dr. Principal Smith', '2025-09-13 15:25:48', '2025-09-13 15:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_updates`
--

DROP TABLE IF EXISTS `complaint_updates`;
CREATE TABLE IF NOT EXISTS `complaint_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) NOT NULL,
  `status` enum('Pending','Assigned','In Progress','Under Review','Resolved','Closed','Rejected') NOT NULL,
  `comment` text,
  `updated_by` int(11) NOT NULL,
  `update_type` enum('status_change','assignment','comment','resolution') DEFAULT 'status_change',
  `is_visible_to_student` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`),
  KEY `updated_by` (`updated_by`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `complaint_updates`
--

INSERT INTO `complaint_updates` (`id`, `complaint_id`, `status`, `comment`, `updated_by`, `update_type`, `is_visible_to_student`, `created_at`) VALUES
(1, 1, 'Pending', 'Complaint submitted by student', 7, 'status_change', 1, '2025-09-13 13:59:40'),
(2, 1, 'Assigned', 'Assigned to CS department teacher', 1, 'assignment', 1, '2025-09-13 13:59:40'),
(3, 1, 'In Progress', 'Teacher is investigating the issue', 2, 'status_change', 1, '2025-09-13 13:59:40'),
(4, 2, 'Pending', 'Complaint submitted', 8, 'status_change', 1, '2025-09-13 13:59:40'),
(5, 2, 'Assigned', 'Assigned to Math department', 1, 'assignment', 1, '2025-09-13 13:59:40'),
(6, 2, 'In Progress', 'Replacement projector ordered', 3, 'status_change', 1, '2025-09-13 13:59:40'),
(7, 4, 'Resolved', 'Spoke with kitchen staff, improved food quality protocols', 1, 'status_change', 1, '2025-09-13 13:59:40'),
(8, 6, 'Pending', 'Complaint submitted by student', 14, 'status_change', 1, '2025-09-13 14:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `head_teacher_id` int(11) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `head_teacher_id` (`head_teacher_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `head_teacher_id`, `contact_email`, `is_active`, `created_at`) VALUES
(1, 'Computer Science', 'Information Technology, Programming, and Computer Systems', 2, 'cs@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(2, 'Mathematics', 'Mathematics and Statistical Sciences', 3, 'math@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(3, 'Physics', 'Physics and Applied Sciences', 4, 'physics@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(4, 'Chemistry', 'Chemistry and Laboratory Sciences', 5, 'chemistry@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(5, 'English Literature', 'English Language and Literature', 6, 'english@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(6, 'History', 'History and Social Sciences', NULL, 'history@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(7, 'Biology', 'Biological Sciences and Life Sciences', NULL, 'biology@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(8, 'Mechanical Engineering', 'Mechanical and Industrial Engineering', NULL, 'mech@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(9, 'Electrical Engineering', 'Electrical and Electronics Engineering', NULL, 'electrical@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(10, 'Business Administration', 'Business Studies and Management', NULL, 'business@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(11, 'General Facilities', 'Campus Maintenance and General Services', NULL, 'facilities@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(12, 'Library Services', 'Library and Information Resources', NULL, 'library@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(13, 'Student Affairs', 'Student Support and Campus Life', NULL, 'studentaffairs@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(14, 'Food Services', 'Cafeteria and Dining Services', NULL, 'dining@hexagonsquad.com', 1, '2025-09-13 13:59:39'),
(15, 'Security', 'Campus Safety and Security', NULL, 'security@hexagonsquad.com', 1, '2025-09-13 13:59:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','teacher','admin') NOT NULL DEFAULT 'student',
  `department` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `department`, `phone`, `employee_id`, `student_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Principal Smith', 'principal@hexagonsquad.com', '$2y$10$GOLtc5/xuiFe4TU5iD4bie8EQx2fIL4GvbW2x57aCpSoDLuP5y3uK', 'admin', 'Administration', NULL, 'EMP001', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 14:54:30'),
(2, 'Dr. John CS Teacher', 'cs.teacher@hexagonsquad.com', '$2y$10$feggpf0fRPP417udMxOf2u0GEMoj0xz1ykNwV3Iu38iuW9/qfGPI6', 'teacher', 'Computer Science', NULL, 'EMP101', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 14:29:50'),
(3, 'Prof. Math Teacher', 'math.teacher@hexagonsquad.com', '$2y$10$feggpf0fRPP417udMxOf2u0GEMoj0xz1ykNwV3Iu38iuW9/qfGPI6', 'teacher', 'Mathematics', NULL, 'EMP102', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(4, 'Dr. Physics Prof', 'physics.teacher@hexagonsquad.com', '$2y$10$feggpf0fRPP417udMxOf2u0GEMoj0xz1ykNwV3Iu38iuW9/qfGPI6', 'teacher', 'Physics', NULL, 'EMP103', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(5, 'Ms. Chemistry Head', 'chemistry.teacher@hexagonsquad.com', '$2y$10$feggpf0fRPP417udMxOf2u0GEMoj0xz1ykNwV3Iu38iuW9/qfGPI6', 'teacher', 'Chemistry', NULL, 'EMP104', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(6, 'Mr. English Dept', 'english.teacher@hexagonsquad.com', '$2y$10$feggpf0fRPP417udMxOf2u0GEMoj0xz1ykNwV3Iu38iuW9/qfGPI6', 'teacher', 'English Literature', NULL, 'EMP105', NULL, 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(7, 'Alice Johnson', 'alice.student@hexagonsquad.com', '$2y$10$3edx4jf50jspkEFgUfMi6eXgEkNKCDxYhvwIEfV2bf4Fl.NY4TRAu', 'student', 'Computer Science', NULL, NULL, 'STU2024001', 1, '2025-09-13 13:59:40', '2025-09-13 14:20:27'),
(8, 'Bob Wilson', 'bob.student@hexagonsquad.com', '$2y$10$3edx4jf50jspkEFgUfMi6eXgEkNKCDxYhvwIEfV2bf4Fl.NY4TRAu', 'student', 'Mathematics', NULL, NULL, 'STU2024002', 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(9, 'Carol Davis', 'carol.student@hexagonsquad.com', '$2y$10$3edx4jf50jspkEFgUfMi6eXgEkNKCDxYhvwIEfV2bf4Fl.NY4TRAu', 'student', 'Physics', NULL, NULL, 'STU2024003', 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(10, 'David Brown', 'david.student@hexagonsquad.com', '$2y$10$3edx4jf50jspkEFgUfMi6eXgEkNKCDxYhvwIEfV2bf4Fl.NY4TRAu', 'student', 'Chemistry', NULL, NULL, 'STU2024004', 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(11, 'Emma Taylor', 'emma.student@hexagonsquad.com', '$2y$10$3edx4jf50jspkEFgUfMi6eXgEkNKCDxYhvwIEfV2bf4Fl.NY4TRAu', 'student', 'English Literature', NULL, NULL, 'STU2024005', 1, '2025-09-13 13:59:40', '2025-09-13 13:59:40'),
(12, 'Test User', 'test1757773193@example.com', '$2y$10$tqHoIf1E.FvEgO12BkJOUuXCVkp4l.juDqbzDLkCaCjtLE/RtJeaq', 'student', 'Computer Science', NULL, NULL, 'STU2025001', 1, '2025-09-13 14:19:53', '2025-09-13 14:19:53'),
(13, 'API Test User', 'apitest1757773227@hexagonsquad.com', '$2y$10$esypjUmZ0QFo7Us94NscS.BIL564PWIMvdVrwuqsP0jjWMdSgQ1za', 'student', 'Computer Science', NULL, NULL, 'STU2025002', 1, '2025-09-13 14:20:27', '2025-09-13 14:20:27'),
(14, 'neel', 'neel@gmail.com', '$2y$10$gRmvLkaW8Sxy4qRLbTsWQOKMjiwgnqkb3BaZScyTxTZklH10v3kbK', 'student', 'mca', NULL, NULL, 'STU2025003', 1, '2025-09-13 14:22:22', '2025-09-13 15:10:24');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
