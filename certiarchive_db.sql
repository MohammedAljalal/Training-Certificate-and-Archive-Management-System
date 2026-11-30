-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: 30 نوفمبر 2026 الساعة 20:33
-- إصدار الخادم: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `certiarchive_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(100) DEFAULT NULL,
  `entity_id` int(10) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'login', 'user', 1, 'Administrator logged in', NULL, '2026-11-30 06:47:07'),
(2, 1, 'create', 'course', 1, 'Created course: Advanced Web Technology', NULL, '2026-11-30 06:47:07'),
(3, 1, 'create', 'course', 2, 'Created course: Database Design and Administration', NULL, '2026-11-30 06:47:07'),
(4, 1, 'create', 'participant', 1, 'Registered participant: Ahmed Al-Rashidi', NULL, '2026-11-30 06:47:07'),
(5, 1, 'create', 'enrollment', 1, 'Enrolled Ahmed Al-Rashidi in Advanced Web Technology', NULL, '2026-11-30 06:47:07'),
(6, 1, 'update', 'enrollment', 1, 'Marked enrollment #1 as completed', NULL, '2026-11-30 06:47:07'),
(7, 1, 'generate_certificate', 'certificate', 1, 'Generated certificate CERT-2026-A1B2C3', NULL, '2026-11-30 06:47:07'),
(8, 1, 'generate_certificate', 'certificate', 2, 'Generated certificate CERT-2026-D4E5F6', NULL, '2026-11-30 06:47:07'),
(9, 1, 'revoke', 'certificate', 5, 'Revoked certificate CERT-2026-M3N4O5', NULL, '2026-11-30 06:47:07'),
(10, 1, 'archive', 'certificate', 5, 'Archived certificate CERT-2026-M3N4O5', NULL, '2026-11-30 06:47:07'),
(11, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 13:41:36'),
(12, 1, 'logout', 'user', 1, 'User logged out', '127.0.0.1', '2026-11-30 13:43:56'),
(13, 2, 'login', 'user', 2, 'User logged in', '127.0.0.1', '2026-11-30 13:44:06'),
(14, 2, 'logout', 'user', 2, 'User logged out', '127.0.0.1', '2026-11-30 14:15:57'),
(15, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 16:41:10'),
(16, 1, 'login', 'user', 1, 'User logged in', NULL, '2026-11-30 16:50:56'),
(17, NULL, 'failed_login', 'user', NULL, 'Failed login for admin@certiarchive.test', NULL, '2026-11-30 16:50:56'),
(18, 2, 'login', 'user', 2, 'User logged in', NULL, '2026-11-30 16:50:56'),
(19, 1, 'generate_certificate', 'certificate', 6, 'Generated certificate CERT-2026-1B224C for enrollment #11', NULL, '2026-11-30 16:50:59'),
(20, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 16:57:18'),
(21, 1, 'logout', 'user', 1, 'User logged out', '127.0.0.1', '2026-11-30 16:58:03'),
(22, 1, 'login', 'user', 1, 'User logged in', NULL, '2026-11-30 16:58:09'),
(23, NULL, 'failed_login', 'user', NULL, 'Failed login for admin@certiarchive.test', NULL, '2026-11-30 16:58:09'),
(24, 2, 'login', 'user', 2, 'User logged in', NULL, '2026-11-30 16:58:09'),
(25, 1, 'generate_certificate', 'certificate', 7, 'Generated certificate CERT-2026-A42488 for enrollment #12', NULL, '2026-11-30 16:58:12'),
(26, 2, 'login', 'user', 2, 'User logged in', '127.0.0.1', '2026-11-30 16:59:44'),
(27, 1, 'login', 'user', 1, 'User logged in', NULL, '2026-11-30 16:59:58'),
(28, NULL, 'failed_login', 'user', NULL, 'Failed login for admin@certiarchive.test', NULL, '2026-11-30 16:59:59'),
(29, 2, 'login', 'user', 2, 'User logged in', NULL, '2026-11-30 16:59:59'),
(30, 1, 'generate_certificate', 'certificate', 8, 'Generated certificate CERT-2026-24EBBB for enrollment #14', NULL, '2026-11-30 16:59:59'),
(31, 2, 'login', 'user', 2, 'User logged in', '127.0.0.1', '2026-11-30 17:01:11'),
(32, 2, 'logout', 'user', 2, 'User logged out', '127.0.0.1', '2026-11-30 17:09:59'),
(33, 1, 'logout', 'user', 1, 'User logged out', '127.0.0.1', '2026-11-30 17:13:08'),
(34, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 17:14:16'),
(35, 1, 'create', 'participant', 9, 'Registered participant: محمد الجلال', '127.0.0.1', '2026-11-30 17:17:21'),
(36, 1, 'reinstate', 'certificate', 8, 'Reinstated certificate #8', '127.0.0.1', '2026-11-30 17:27:19'),
(37, 1, 'unarchive', 'certificate', 8, 'Restored certificate #8', '127.0.0.1', '2026-11-30 17:27:23'),
(38, 1, 'logout', 'user', 1, 'User logged out', '127.0.0.1', '2026-11-30 17:29:45'),
(39, 2, 'login', 'user', 2, 'User logged in', '127.0.0.1', '2026-11-30 17:30:32'),
(40, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 17:49:30'),
(41, 1, 'logout', 'user', 1, 'User logged out', '127.0.0.1', '2026-11-30 17:49:43'),
(42, 2, 'login', 'user', 2, 'User logged in', '127.0.0.1', '2026-11-30 17:49:45'),
(43, 2, 'logout', 'user', 2, 'User logged out', '127.0.0.1', '2026-11-30 17:49:55'),
(44, 1, 'login', 'user', 1, 'User logged in', '127.0.0.1', '2026-11-30 17:49:58'),
(45, 1, 'login', 'user', 1, 'User logged in', NULL, '2026-11-30 18:00:44'),
(46, NULL, 'failed_login', 'user', NULL, 'Failed login for admin@certiarchive.test', NULL, '2026-11-30 18:00:45'),
(47, 2, 'login', 'user', 2, 'User logged in', NULL, '2026-11-30 18:00:45'),
(48, 1, 'generate_certificate', 'certificate', 9, 'Generated certificate CERT-2026-043FFF for enrollment #16', NULL, '2026-11-30 18:00:46');

-- --------------------------------------------------------

--
-- بنية الجدول `certificates`
--

CREATE TABLE `certificates` (
  `id` int(10) UNSIGNED NOT NULL,
  `enrollment_id` int(10) UNSIGNED NOT NULL,
  `certificate_number` varchar(50) NOT NULL,
  `completion_date` date NOT NULL,
  `issued_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('valid','revoked') NOT NULL DEFAULT 'valid',
  `archived_at` datetime DEFAULT NULL,
  `pdf_path` varchar(500) DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `certificates`
--

INSERT INTO `certificates` (`id`, `enrollment_id`, `certificate_number`, `completion_date`, `issued_at`, `status`, `archived_at`, `pdf_path`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'CERT-2026-A1B2C3', '2026-11-30', '2026-11-30 18:00:00', 'valid', NULL, 'storage/certificates/CERT-2026-A1B2C3.pdf', 1, '2026-11-30 06:47:07', '2026-11-30 06:47:08'),
(2, 2, 'CERT-2026-D4E5F6', '2026-11-30', '2026-11-30 18:05:00', 'valid', NULL, 'storage/certificates/CERT-2026-D4E5F6.pdf', 1, '2026-11-30 06:47:07', '2026-11-30 06:47:08'),
(3, 3, 'CERT-2026-G7H8I9', '2026-11-30', '2026-11-30 18:10:00', 'valid', NULL, 'storage/certificates/CERT-2026-G7H8I9.pdf', 1, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(4, 9, 'CERT-2026-J0K1L2', '2026-10-31', '2026-10-31 18:00:00', 'valid', NULL, 'storage/certificates/CERT-2026-J0K1L2.pdf', 1, '2026-11-30 06:47:07', '2026-11-30 06:47:09'),
(5, 10, 'CERT-2026-M3N4O5', '2026-10-31', '2026-10-31 18:05:00', 'revoked', '2026-11-15 10:00:00', 'storage/certificates/CERT-2026-M3N4O5.pdf', 1, '2026-11-30 06:47:07', '2026-11-30 06:47:09'),
(6, 11, 'CERT-2026-1B224C', '2026-11-30', '2026-11-30 16:50:56', 'revoked', '2026-11-30 16:50:59', 'storage/certificates/CERT-2026-1B224C.pdf', 1, '2026-11-30 16:50:56', '2026-11-30 16:50:59'),
(7, 12, 'CERT-2026-A42488', '2026-11-30', '2026-11-30 16:58:09', 'revoked', '2026-11-30 16:58:12', 'storage/certificates/CERT-2026-A42488.pdf', 1, '2026-11-30 16:58:09', '2026-11-30 16:58:12'),
(8, 14, 'CERT-2026-24EBBB', '2026-11-30', '2026-11-30 16:59:59', 'valid', NULL, 'storage/certificates/CERT-2026-24EBBB.pdf', 1, '2026-11-30 16:59:59', '2026-11-30 17:27:23'),
(9, 16, 'CERT-2026-043FFF', '2026-11-30', '2026-11-30 18:00:46', 'revoked', '2026-11-30 18:00:46', 'storage/certificates/CERT-2026-043FFF.pdf', 1, '2026-11-30 18:00:46', '2026-11-30 18:00:46');

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('upcoming','active','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `title`, `description`, `start_date`, `end_date`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'CRS-2026-001', 'Advanced Web Technology', 'Comprehensive course covering modern PHP, MySQL, JavaScript, and security best practices for building enterprise-grade web applications.', '2026-09-01', '2026-11-30', 'completed', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(2, 'CRS-2026-002', 'Database Design and Administration', 'In-depth study of relational database design, normalization, indexing, query optimization, and database administration with MySQL.', '2026-10-01', '2026-12-15', 'active', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(3, 'CRS-2026-003', 'Cybersecurity Fundamentals', 'Introduction to information security principles, threat modeling, vulnerability assessment, and secure coding practices.', '2026-11-01', '2027-01-31', 'active', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(4, 'CRS-2026-004', 'Project Management Professional', 'Covering PMI methodologies, agile frameworks, risk management, and effective project leadership for technology projects.', '2027-01-15', '2027-03-15', 'upcoming', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(5, 'CRS-2026-005', 'Data Analysis with Python', 'Practical data analysis using Python, pandas, matplotlib, and statistical methods for business intelligence.', '2026-08-01', '2026-10-31', 'completed', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(6, 'CRS-TEST-1796046656', 'Updated Test Course Title', 'Updated description', '2026-06-01', '2026-08-01', 'active', NULL, '2026-11-30 16:50:56', '2026-11-30 16:50:56'),
(7, 'CRS-TEST-1796047089', 'Updated Test Course Title', 'Updated description', '2026-06-01', '2026-08-01', 'active', NULL, '2026-11-30 16:58:09', '2026-11-30 16:58:09'),
(8, 'TEST-1796047140', 'Temporary Test Course for Self-Enrollment', 'Test course description', '2026-12-07', '2026-12-14', 'upcoming', '2026-11-30 16:59:00', '2026-11-30 16:59:00', '2026-11-30 16:59:00'),
(9, 'CRS-TEST-1796047199', 'Updated Test Course Title', 'Updated description', '2026-06-01', '2026-08-01', 'active', NULL, '2026-11-30 16:59:59', '2026-11-30 16:59:59'),
(10, 'CRS-TEST-1796050845', 'Updated Test Course Title', 'Updated description', '2026-06-01', '2026-08-01', 'active', NULL, '2026-11-30 18:00:45', '2026-11-30 18:00:45'),
(11, 'TEST-1796050847', 'Temporary Test Course for Self-Enrollment', 'Test course description', '2026-12-07', '2026-12-14', 'upcoming', '2026-11-30 18:00:47', '2026-11-30 18:00:47', '2026-11-30 18:00:47');

-- --------------------------------------------------------

--
-- بنية الجدول `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `participant_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `status` enum('registered','in_progress','completed','cancelled') NOT NULL DEFAULT 'registered',
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `enrollments`
--

INSERT INTO `enrollments` (`id`, `participant_id`, `course_id`, `status`, `enrolled_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'completed', '2026-09-01 08:00:00', '2026-11-30 17:00:00', '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(2, 2, 1, 'completed', '2026-09-01 08:00:00', '2026-11-30 17:00:00', '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(3, 3, 1, 'completed', '2026-09-02 09:00:00', '2026-11-30 17:00:00', '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(4, 4, 1, 'in_progress', '2026-09-05 10:00:00', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(5, 5, 1, 'registered', '2026-09-10 11:00:00', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(6, 1, 2, 'in_progress', '2026-10-01 08:00:00', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(7, 2, 2, 'registered', '2026-10-05 09:00:00', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(8, 3, 3, 'registered', '2026-11-01 08:00:00', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(9, 1, 5, 'completed', '2026-08-01 08:00:00', '2026-10-31 17:00:00', '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(10, 4, 5, 'completed', '2026-08-02 09:00:00', '2026-10-31 17:00:00', '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(11, 6, 6, 'completed', '2026-11-30 16:50:56', '2026-11-30 14:50:56', '2026-11-30 16:50:56', '2026-11-30 16:50:56'),
(12, 7, 7, 'completed', '2026-11-30 16:58:09', '2026-11-30 14:58:09', '2026-11-30 16:58:09', '2026-11-30 16:58:09'),
(14, 8, 9, 'completed', '2026-11-30 16:59:59', '2026-11-30 14:59:59', '2026-11-30 16:59:59', '2026-11-30 16:59:59'),
(15, 1, 4, 'registered', '2026-11-30 17:01:49', NULL, '2026-11-30 17:01:49', '2026-11-30 17:01:49'),
(16, 10, 10, 'completed', '2026-11-30 18:00:46', '2026-11-30 16:00:46', '2026-11-30 18:00:46', '2026-11-30 18:00:46');

-- --------------------------------------------------------

--
-- بنية الجدول `participants`
--

CREATE TABLE `participants` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `participant_code` varchar(50) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `organization` varchar(200) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `participants`
--

INSERT INTO `participants` (`id`, `user_id`, `participant_code`, `phone`, `organization`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'PART-2026-0001', '+966-55-100-0001', 'Tabuk College of Computing', NULL, '2026-11-30 06:47:07', '2026-11-30 18:00:47'),
(2, 3, 'PART-2026-0002', '+966-55-100-0002', 'University of Tabuk', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(3, 4, 'PART-2026-0003', '+966-55-100-0003', 'Saudi Aramco', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(4, 5, 'PART-2026-0004', '+966-55-100-0004', 'Ministry of Health', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(5, 6, 'PART-2026-0005', '+966-55-100-0005', 'KACST', NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(6, 7, 'PART-2026-0006', '+966-55-999-8888', 'University of Tabuk QA Lab', NULL, '2026-11-30 16:50:56', '2026-11-30 16:50:56'),
(7, 8, 'PART-2026-0007', '+966-55-999-8888', 'University of Tabuk QA Lab', NULL, '2026-11-30 16:58:09', '2026-11-30 16:58:09'),
(8, 9, 'PART-2026-0008', '+966-55-999-8888', 'University of Tabuk QA Lab', NULL, '2026-11-30 16:59:59', '2026-11-30 16:59:59'),
(9, 10, 'PART-2026-0009', '+967735508561', 'yemen', NULL, '2026-11-30 17:17:21', '2026-11-30 17:17:21'),
(10, 11, 'PART-2026-0010', '+966-55-999-8888', 'University of Tabuk QA Lab', NULL, '2026-11-30 18:00:46', '2026-11-30 18:00:46');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','participant') NOT NULL DEFAULT 'participant',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@certiarchive.test', '$2y$12$rJWkXOuQOaFuGQt1thK9beiR.bU7fjjTZcat1fm2VvfTGlRBdQnge', 'admin', 1, '2026-11-30 18:00:44', '2026-11-30 06:47:07', '2026-11-30 18:00:44'),
(2, 'Ahmed Al-Rashidi', 'ahmed.rashidi@example.com', '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant', 1, '2026-11-30 18:00:45', '2026-11-30 06:47:07', '2026-11-30 18:00:47'),
(3, 'Sara Al-Zahrani', 'sara.zahrani@example.com', '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant', 1, NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(4, 'Mohammed Al-Otaibi', 'mohammed.otaibi@example.com', '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant', 1, NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(5, 'Fatima Al-Ghamdi', 'fatima.ghamdi@example.com', '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant', 1, NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(6, 'Khalid Al-Harbi', 'khalid.harbi@example.com', '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant', 1, NULL, '2026-11-30 06:47:07', '2026-11-30 06:47:07'),
(7, 'Automated Test Participant', 'test.participant.1796046656@example.com', '$2y$12$OwuJVMgR2T6HNP/hGZmaAe5tw6Kk1s.p.id7J5wl4FtONcRMADexG', 'participant', 1, NULL, '2026-11-30 16:50:56', '2026-11-30 16:50:56'),
(8, 'Automated Test Participant', 'test.participant.1796047089@example.com', '$2y$12$mD4cMIIN.GBynO.d04FG3uxcDxDOf49CTeGc6b8f7mstlx6e3YADG', 'participant', 1, NULL, '2026-11-30 16:58:09', '2026-11-30 16:58:09'),
(9, 'Automated Test Participant', 'test.participant.1796047199@example.com', '$2y$12$TWUYcHkR7UNnnm1OE1mgfeKs0nIkG5XR1/kBRce37XcmYPCOIiOFC', 'participant', 1, NULL, '2026-11-30 16:59:59', '2026-11-30 16:59:59'),
(10, 'محمد الجلال', 'mohammedalgalalalgalal8@gmail.com', '$2y$12$T9CbCpfLqTEBPKqY0QnvtOt4G6hhkPpd2lfYBWiqwH/Z94j95kvda', 'participant', 1, NULL, '2026-11-30 17:17:21', '2026-11-30 17:17:21'),
(11, 'Automated Test Participant', 'test.participant.1796050845@example.com', '$2y$12$otZjCKlzN/XXVZ1xp7hmZe637qKga7QFB7T/EjlMXqqbHIN8Oh0TO', 'participant', 1, NULL, '2026-11-30 18:00:46', '2026-11-30 18:00:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_user_id` (`user_id`),
  ADD KEY `idx_activity_logs_entity_type` (`entity_type`),
  ADD KEY `idx_activity_logs_created_at` (`created_at`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_certificates_enrollment_id` (`enrollment_id`),
  ADD UNIQUE KEY `uq_certificates_certificate_number` (`certificate_number`),
  ADD KEY `idx_certificates_status` (`status`),
  ADD KEY `idx_certificates_archived_at` (`archived_at`),
  ADD KEY `idx_certificates_issued_at` (`issued_at`),
  ADD KEY `fk_certificates_created_by` (`created_by`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_courses_course_code` (`course_code`),
  ADD KEY `idx_courses_status` (`status`),
  ADD KEY `idx_courses_deleted_at` (`deleted_at`),
  ADD KEY `idx_courses_start_date` (`start_date`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_enrollments_participant_course` (`participant_id`,`course_id`),
  ADD KEY `idx_enrollments_status` (`status`),
  ADD KEY `idx_enrollments_course_id` (`course_id`),
  ADD KEY `idx_enrollments_participant_id` (`participant_id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_participants_user_id` (`user_id`),
  ADD UNIQUE KEY `uq_participants_participant_code` (`participant_code`),
  ADD KEY `idx_participants_deleted_at` (`deleted_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- قيود الجداول `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_certificates_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_certificates_enrollment_id` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enrollments_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enrollments_participant_id` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `fk_participants_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
