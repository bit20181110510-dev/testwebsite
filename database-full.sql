-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2026 at 11:40 AM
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
-- Database: `stu_patents_v2`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(100) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_notifications`
--

CREATE TABLE `email_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `recipient_email` varchar(254) NOT NULL,
  `notification_type` enum('submission','approval','rejection') NOT NULL,
  `subject` varchar(255) NOT NULL,
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_verifications`
--

CREATE TABLE `email_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(254) NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `formations`
--

CREATE TABLE `formations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_ar` varchar(200) NOT NULL,
  `name_en` varchar(200) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `formations`
--

INSERT INTO `formations` (`id`, `name_ar`, `name_en`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'الكلية التقنية الهندسية – البصرة', 'Engineering Technical College – Basra', 1, 1, '2026-10-17 08:54:12'),
(2, 'كلية التقنيات الصحية والطبية – البصرة', 'Health and Medical Technical College – Basra', 2, 1, '2026-10-17 08:54:12'),
(3, 'الكلية التقنية الإدارية – البصرة', 'Administrative Technical College – Basra', 3, 1, '2026-10-17 08:54:12'),
(4, 'الكلية التقنية – ذي قار', 'Technical College – Thi Qar', 4, 1, '2026-10-17 08:54:12'),
(5, 'الكلية التقنية الهندسية – ميسان', 'Engineering Technical College – Maysan', 5, 1, '2026-10-17 08:54:12'),
(6, 'الكلية التقنية – الشطرة', 'Technical College – Al-Shatrah', 6, 1, '2026-10-17 08:54:12'),
(7, 'كلية البوليتكنك – القرنة', 'Polytechnic College – Al-Qurna', 7, 1, '2026-10-17 08:54:12'),
(8, 'كلية البوليتكنيك الهندسية – البصرة', 'Engineering Polytechnic College – Basra', 8, 1, '2026-10-17 08:54:12'),
(9, 'كلية البوليتكنيك الإدارية – البصرة', 'Administrative Polytechnic College – Basra', 9, 1, '2026-10-17 08:54:12'),
(10, 'كلية البوليتكنيك – الناصرية', 'Polytechnic College – Nasiriyah', 10, 1, '2026-10-17 08:54:12'),
(11, 'كلية البوليتكنيك – الشطرة', 'Polytechnic College – Al-Shatrah', 11, 1, '2026-10-17 08:54:12'),
(12, 'كلية البوليتكنيك – العمارة', 'Polytechnic College – Al-Amarah', 12, 1, '2026-10-17 08:54:12'),
(13, 'المعهد التقني الطبي – البصرة', 'Medical Technical Institute – Basra', 13, 1, '2026-10-17 08:54:12');

-- --------------------------------------------------------

--
-- Table structure for table `patents`
--

CREATE TABLE `patents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `applicant_name` varchar(255) DEFAULT NULL,
  `applicant_email` varchar(254) DEFAULT NULL,
  `applicant_phone` varchar(30) DEFAULT NULL,
  `formation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(300) NOT NULL,
  `patent_number` varchar(100) DEFAULT NULL,
  `deposit_number` varchar(100) DEFAULT NULL,
  `inventor_name` varchar(200) NOT NULL,
  `granting_authority` varchar(200) DEFAULT NULL,
  `beneficiary` varchar(200) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `department` varchar(200) DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `status` enum('pending','formation_review','scientific_review','approved','rejected','published') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patents`
--

INSERT INTO `patents` (`id`, `user_id`, `applicant_name`, `applicant_email`, `applicant_phone`, `formation_id`, `title`, `patent_number`, `deposit_number`, `inventor_name`, `granting_authority`, `beneficiary`, `issue_date`, `department`, `category`, `specialization`, `description`, `file_path`, `status`, `admin_notes`, `reviewed_by`, `reviewed_at`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(6, NULL, 'احمد رجب  كاظم', 'ali.abdulzahra.cc@stu.edu.iq', '07707350685', 1, 'عنوان برائة الاختراع', '3464564', '464484', 'احمد رجب  كاظم', 'الجامعة التقنية الجنوبية', 'وزارة الزراعة', '2026-10-21', 'مركز الحاسبة الالكترونية', 'طبية', 'إقليمية', 'وصف براءة الاختراع', 'uploads/patents/patent_6_211da34202f763eb968c4995be8b2865.pdf', 'published', NULL, 2, '2026-10-25 10:21:58', '2026-10-26 08:53:06', '2026-10-20 08:14:52', '2026-10-28 07:17:00', NULL),
(7, NULL, 'علي عبدالزهرة حسن', 'ali.abdulzahra.cc@stu.edu.iq', '07707350685', 11, 'سلام عليكم', '6867979', '464484', 'علي عبدالزهرة حسن', 'الجامعة التقنية الجنوبية', 'طنكنكك', '2023-10-16', 'مركز الحاسبة الإلكترونية', 'هندسية', 'عالمية', 'نجنجن', 'uploads/patents/01854a60e7b45425428c5efe847b2df6c0c524a8583cb6fd.pdf', 'published', NULL, 2, '2026-10-28 10:19:29', '2026-10-28 10:19:39', '2026-10-27 10:25:32', '2026-10-28 07:19:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('applicant','admin','formation','scientific') NOT NULL DEFAULT 'applicant',
  `formation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `workflow_notifications`
--
CREATE TABLE `workflow_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `patent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` varchar(500) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_workflow_notifications_user_read` (`user_id`,`is_read`),
  KEY `idx_workflow_notifications_patent` (`patent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `email_verified_at`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'alaaali', 'ali.abdulzahra.cc@stu.edu.iq', '$2y$10$N7L0I1ckTUC1QBNiAs7BNudM9fsJOC9Pyn5WPiEso5q3GWPKzgqfK', 'admin', '2026-10-18 10:33:36', 1, '2026-10-18 07:08:43', '2026-10-18 07:44:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_user` (`user_id`),
  ADD KEY `idx_audit_created` (`created_at`);

--
-- Indexes for table `email_notifications`
--
ALTER TABLE `email_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_status` (`status`),
  ADD KEY `idx_notifications_patent` (`patent_id`),
  ADD KEY `fk_notifications_user` (`user_id`);

--
-- Indexes for table `email_verifications`
--
ALTER TABLE `email_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_verification_email` (`email`),
  ADD KEY `idx_verification_expiry` (`expires_at`);

--
-- Indexes for table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patents`
--
ALTER TABLE `patents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_patents_patent_number` (`patent_number`),
  ADD KEY `idx_patents_status` (`status`),
  ADD KEY `idx_patents_formation` (`formation_id`),
  ADD KEY `idx_patents_user` (`user_id`),
  ADD KEY `fk_patents_reviewer` (`reviewed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_formation` (`formation_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_notifications`
--
ALTER TABLE `email_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_verifications`
--
ALTER TABLE `email_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `patents`
--
ALTER TABLE `patents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_notifications`
--
ALTER TABLE `email_notifications`
  ADD CONSTRAINT `fk_notifications_patent` FOREIGN KEY (`patent_id`) REFERENCES `patents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_formation` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `workflow_notifications`
--
ALTER TABLE `workflow_notifications`
  ADD CONSTRAINT `fk_workflow_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_workflow_notifications_patent` FOREIGN KEY (`patent_id`) REFERENCES `patents` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patents`
--
ALTER TABLE `patents`
  ADD CONSTRAINT `fk_patents_formation` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_patents_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_patents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
-- Table structure for table `patent_participants`
--
CREATE TABLE `patent_participants` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `patent_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `participant_order` int(10) UNSIGNED NOT NULL,
  `affiliation` varchar(200) NOT NULL,
  `is_account_owner` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_patent_participant_order` (`patent_id`,`participant_order`),
  KEY `idx_patent_participants_patent` (`patent_id`),
  CONSTRAINT `fk_patent_participants_patent` FOREIGN KEY (`patent_id`) REFERENCES `patents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
