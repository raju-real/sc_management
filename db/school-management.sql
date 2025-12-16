-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 28, 2022 at 03:26 PM
-- Server version: 5.7.33
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school-management`
--

-- --------------------------------------------------------

--
-- Table structure for table `ac_classes`
--

CREATE TABLE `ac_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ac_classes`
--

INSERT INTO `ac_classes` (`id`, `name`, `description`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Six', 'Class six', 1, 1, NULL, NULL, '2022-01-25 16:38:21', '2022-01-25 16:57:46'),
(2, 'Seven', 'Class seven', 1, 1, NULL, NULL, '2022-01-25 16:38:37', '2022-01-25 16:38:37'),
(3, 'Eight', 'Class Eight', 1, 1, NULL, NULL, '2022-01-25 16:38:52', '2022-01-25 16:38:52'),
(4, 'Nine', 'Class Nine', 1, 1, NULL, NULL, '2022-01-25 16:39:03', '2022-01-25 16:39:03'),
(5, 'Ten', 'Class Ten', 1, 1, NULL, NULL, '2022-01-25 16:57:26', '2022-01-25 16:57:26');

-- --------------------------------------------------------

--
-- Table structure for table `ac_departments`
--

CREATE TABLE `ac_departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ac_departments`
--

INSERT INTO `ac_departments` (`id`, `name`, `description`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Science', 'Science Group', 1, 1, NULL, NULL, '2022-01-25 17:00:12', '2022-01-25 17:00:12'),
(2, 'Humanities', 'Humanities Group', 1, 1, NULL, NULL, '2022-01-25 17:00:28', '2022-01-28 05:38:11'),
(3, 'Business studies', 'Business Studies Group', 1, 1, NULL, NULL, '2022-01-25 17:00:47', '2022-01-28 05:38:36');

-- --------------------------------------------------------

--
-- Table structure for table `ac_sections`
--

CREATE TABLE `ac_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ac_sections`
--

INSERT INTO `ac_sections` (`id`, `name`, `description`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Section A', 1, 1, NULL, NULL, '2022-01-25 16:58:13', '2022-01-25 16:58:13'),
(2, 'B', 'Section B', 1, 1, NULL, NULL, '2022-01-25 16:58:25', '2022-01-25 16:58:47'),
(3, 'C', 'Section C', 1, 1, NULL, NULL, '2022-01-25 16:58:37', '2022-01-25 16:58:37');

-- --------------------------------------------------------

--
-- Table structure for table `ac_subjects`
--

CREATE TABLE `ac_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `religion_id` int(11) NOT NULL DEFAULT '0' COMMENT '0=>All,1=>Islam,2=>Hinduism,3=>Buddhism,4=>Christianity',
  `code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Theory,2=>Practical,3=>Ict,4=>Viva,5=>Term Paper',
  `info_type` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Compulsory,2=>Optional,3=>Elective',
  `full_mark` int(11) NOT NULL DEFAULT '0',
  `theory_full_mark` int(11) NOT NULL DEFAULT '0',
  `theory_pass_mark` int(11) NOT NULL DEFAULT '0',
  `mcq_full_mark` int(11) NOT NULL DEFAULT '0',
  `mcq_pass_mark` int(11) NOT NULL DEFAULT '0',
  `practical_full_mark` int(11) NOT NULL DEFAULT '0',
  `practical_pass_mark` int(11) NOT NULL DEFAULT '0',
  `in_course_mark` int(11) NOT NULL DEFAULT '0',
  `min_in_course_mark` int(11) NOT NULL DEFAULT '0',
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ac_subjects`
--

INSERT INTO `ac_subjects` (`id`, `class_id`, `department_id`, `religion_id`, `code`, `name`, `type`, `info_type`, `full_mark`, `theory_full_mark`, `theory_pass_mark`, `mcq_full_mark`, `mcq_pass_mark`, `practical_full_mark`, `practical_pass_mark`, `in_course_mark`, `min_in_course_mark`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 0, '601', 'Bangla 1st paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 10:55:08', '2022-01-28 11:02:30'),
(2, 1, NULL, 0, '602', 'Bangla 2nd paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 10:55:56', '2022-01-28 11:02:38'),
(3, 1, NULL, 0, '603', 'English-1 st paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 10:57:36', '2022-01-28 11:02:45'),
(4, 1, NULL, 0, '604', 'English 2nd paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 10:58:11', '2022-01-28 11:02:53'),
(5, 1, NULL, 0, '605', 'Mathematics', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 10:58:52', '2022-01-28 11:03:00'),
(6, 1, NULL, 0, '606', 'Bangladesh and Global Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 10:59:39', '2022-01-28 11:03:08'),
(7, 1, NULL, 0, '607', 'Science', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:00:25', '2022-01-28 11:03:16'),
(8, 1, NULL, 0, '608', 'Information and Communication Technology', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:01:15', '2022-01-28 11:03:24'),
(9, 1, NULL, 1, '609', 'Islam and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:02:01', '2022-01-28 11:03:31'),
(10, 1, NULL, 2, '610', 'Hindu Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:04:16', '2022-01-28 11:04:16'),
(11, 1, NULL, 3, '611', 'Buddhist Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:05:28', '2022-01-28 11:05:28'),
(12, 1, NULL, 0, '612', 'Christian Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:06:11', '2022-01-28 11:06:11'),
(13, 1, NULL, 0, '613', 'Agriculture Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:06:48', '2022-01-28 11:06:48'),
(14, 1, NULL, 0, '614', 'Home Science', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:07:36', '2022-01-28 11:07:36'),
(15, 1, NULL, 0, '615', 'Physical Education and Health', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:08:20', '2022-01-28 11:08:20'),
(16, 1, NULL, 0, '616', 'Work and Life Oriented Education', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:08:56', '2022-01-28 11:08:56'),
(17, 1, NULL, 0, '617', 'Arts and Crafts', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:09:33', '2022-01-28 11:09:33'),
(18, 2, NULL, 0, '701', 'Bangla 1st paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:19:26'),
(19, 2, NULL, 0, '702', 'Bangla 2nd paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:19:37'),
(20, 2, NULL, 0, '703', 'English-1 st paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:19:49'),
(21, 2, NULL, 0, '704', 'English 2nd paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:20:11'),
(22, 2, NULL, 0, '705', 'Mathematics', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(23, 2, NULL, 0, '706', 'Bangladesh and Global Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(24, 2, NULL, 0, '707', 'Science', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(25, 2, NULL, 0, '708', 'Information and Communication Technology', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(26, 2, NULL, 1, '709', 'Islam and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(27, 2, NULL, 2, '710', 'Hindu Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(28, 2, NULL, 3, '711', 'Buddhist Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(29, 2, NULL, 0, '712', 'Christian Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(30, 2, NULL, 0, '713', 'Agriculture Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(31, 2, NULL, 0, '714', 'Home Science', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(32, 2, NULL, 0, '715', 'Physical Education and Health', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(33, 2, NULL, 0, '716', 'Work and Life Oriented Education', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(34, 2, NULL, 0, '716', 'Arts and Crafts', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:11', '2022-01-28 11:18:11'),
(35, 3, NULL, 0, '801', 'Bangla 1st paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(36, 3, NULL, 0, '802', 'Bangla 2nd paper', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(37, 3, NULL, 0, '803', 'English-1 st paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(38, 3, NULL, 0, '804', 'English 2nd paper', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(39, 3, NULL, 0, '805', 'Mathematics', 1, 1, 100, 100, 33, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(40, 3, NULL, 0, '806', 'Bangladesh and Global Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(41, 3, NULL, 0, '807', 'Science', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(42, 3, NULL, 0, '808', 'Information and Communication Technology', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(43, 3, NULL, 1, '809', 'Islam and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(44, 3, NULL, 2, '810', 'Hindu Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(45, 3, NULL, 3, '811', 'Buddhist Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(46, 3, NULL, 0, '812', 'Christian Religion and Moral Education', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(47, 3, NULL, 0, '813', 'Agriculture Studies', 1, 1, 100, 70, 25, 20, 16, 0, 0, 10, 5, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(48, 3, NULL, 0, '814', 'Home Science', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(49, 3, NULL, 0, '815', 'Physical Education and Health', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(50, 3, NULL, 0, '816', 'Work and Life Oriented Education', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42'),
(51, 3, NULL, 0, '816', 'Arts and Crafts', 2, 1, 50, 50, 18, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, '2022-01-28 11:18:42', '2022-01-28 11:18:42');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` int(11) NOT NULL DEFAULT '2' COMMENT '1=>Super Admin,2=>Admin',
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `role`, `name`, `email`, `mobile`, `password`, `image`, `remember_token`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Super Admin', 'admin@admin.com', '123456789', '$2y$10$uh9JfFo/bun1iY.JcO4qpe8VIJcMzEjDMDUd5dYwfsT0MW/YTD1G.', NULL, 'F4CX2gqDaAUe0TNVi9dKHVx2NZTn6YK840f3nU9l1laW0GrHDF2JPky3Hyb3', 1, 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `committees`
--

CREATE TABLE `committees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committees`
--

INSERT INTO `committees` (`id`, `name`, `start_date`, `end_date`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'School managing committee 2022', '2022-01-01', NULL, 1, 1, NULL, NULL, '2022-01-25 17:12:29', '2022-01-25 17:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `committee_designations`
--

CREATE TABLE `committee_designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committee_designations`
--

INSERT INTO `committee_designations` (`id`, `name`, `description`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'President', 'Sovapoti', 1, 1, NULL, NULL, '2022-01-25 17:15:29', '2022-01-25 17:15:29'),
(2, 'Secretary', 'Secretary', 1, 1, NULL, NULL, '2022-01-25 17:15:47', '2022-01-25 17:15:47'),
(3, 'Member', 'General Member', 1, 1, NULL, NULL, '2022-01-25 17:16:07', '2022-01-25 17:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `committee_members`
--

CREATE TABLE `committee_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `committee_id` int(11) NOT NULL,
  `designation_id` int(11) NOT NULL,
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` int(11) NOT NULL COMMENT '1=>Male,2=>Female',
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `occupation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio_data` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committee_members`
--

INSERT INTO `committee_members` (`id`, `committee_id`, `designation_id`, `full_name`, `gender`, `mobile`, `occupation`, `bio_data`, `address`, `image`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Mahmudul Sattar', 1, '+৮৮০৫৬৬৭৩৩২', 'Business', 'BD62501431800720200165599160', '৯৩ হাজী তলী, দক্ষিনতলা চিটাগং', 'images/committee/164313194619.jpg', 1, 1, NULL, NULL, '2022-01-25 17:32:26', '2022-01-25 17:32:26'),
(2, 1, 3, 'Kubra Nurjahan', 2, '+৮৮০৩২২৭৫১০', 'Job', 'BD97418837686070090755862990', '১৬ করিমউদ্দিন সড়ক, পোর্টখানা বরিশাল', 'images/committee/164321102818.jpg', 1, 1, NULL, NULL, '2022-01-25 17:33:20', '2022-01-26 15:30:46'),
(3, 1, 3, 'Rayhan Amin', 1, '+৮৮০৫৯৯৫৩৮১', 'Job', 'BD52098860843150293114104517', '৪২ বরকত গলি, উত্তরটাউন বরিশাল', 'images/committee/164313207407.jpg', 1, 1, NULL, NULL, '2022-01-25 17:34:34', '2022-01-25 17:34:34'),
(4, 1, 3, 'Johura Aysha', 2, '+৮৮০৪২৮৮৫৫২', 'House Wife', 'BD63693118059096775606549609', '৭২ বরকত তলী, নতুনখানা সিলেট', 'images/committee/164313214022.jpg', 1, 1, NULL, NULL, '2022-01-25 17:35:40', '2022-01-25 17:35:40'),
(5, 1, 3, 'Ahmmed Shikder', 1, '+৮৮০৫৩০৩৪০১', 'Business', 'Bio Data', 'Rangpur', 'images/committee/164321120415.jpg', 1, 1, NULL, NULL, '2022-01-26 15:33:24', '2022-01-26 15:33:24');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2022_01_19_161705_create_admins_table', 1),
(5, '2022_01_20_144342_create_staff_designations_table', 1),
(6, '2022_01_20_144416_create_staff_members_table', 1),
(8, '2022_01_20_144552_create_committee_designations_table', 1),
(9, '2022_01_23_221423_create_committees_table', 1),
(10, '2022_01_24_223947_create_ac_classses_table', 1),
(11, '2022_01_24_224002_create_ac_sections_table', 1),
(12, '2022_01_24_224017_create_ac_departments_table', 1),
(13, '2022_01_20_144527_create_committee_members_table', 2),
(15, '2022_01_26_222505_create_ac_subjects_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_designations`
--

CREATE TABLE `staff_designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_designations`
--

INSERT INTO `staff_designations` (`id`, `name`, `description`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Head Teacher', 'Head Teacher Of School', 1, 1, NULL, NULL, '2022-01-25 17:01:43', '2022-01-25 17:02:08'),
(2, 'Teacher', 'Teacher', 1, 1, NULL, NULL, '2022-01-25 17:01:51', '2022-01-25 17:02:20');

-- --------------------------------------------------------

--
-- Table structure for table `staff_members`
--

CREATE TABLE `staff_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation_id` int(11) NOT NULL,
  `staff_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `english_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bangla_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` int(11) NOT NULL COMMENT '1=>Male,2=>Female',
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `edu_qualification` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio_data` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leaving_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '165x207',
  `cv_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_members`
--

INSERT INTO `staff_members` (`id`, `designation_id`, `staff_id`, `english_name`, `bangla_name`, `gender`, `mobile`, `email`, `edu_qualification`, `bio_data`, `address`, `subject`, `join_date`, `leaving_date`, `image`, `cv_path`, `password`, `status`, `record_status`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, '100', 'Umme Ayrin', 'উম্মে আইরিন', 2, '+৮৮০৪১৩৩৮৫৯', 'imarula.ali@hotmail.com', 'BSC', 'BD62452163124378262809595044', '২১ বরকত চিপা, উত্তরখানা বরিশাল', NULL, '24-11-2004', NULL, 'images/staff/164313029023.jpg', NULL, '$2y$10$bEKrDDDZnS7U6rd4oA9wuOUQPsr/qQucZKYVRVVerKx.ntaQOTWsW', 1, 1, NULL, NULL, '2022-01-25 17:04:50', '2022-01-25 17:04:50'),
(2, 2, '101', 'Tareq Parvej', 'তারেক পারভেজ', 1, '+৮৮০১০২৬৩১', 'wsekha@khana.org', 'BSC', 'BD64670866555821488003641199', '১৭ হাজী তলী, উত্তরহাট সিলেট', NULL, '30-12-2005', NULL, 'images/staff/164313038604.jpg', NULL, '$2y$10$pm9jbJMdXeju5o54Uob18ulIpjhPQzKaZ4XaYNtXujdavLHqCgySC', 1, 1, NULL, NULL, '2022-01-25 17:05:50', '2022-01-25 17:06:26'),
(3, 2, '103', 'Shanta Nurjahan', 'শান্তা নূরজাহান', 2, '+৮৮০৯৮৫৫৫৭', 'sabarina.sikadara@khana.com', 'BSC', 'BD26904610657882731948273368', '৯ করিমউদ্দিন ক্যাম্প, নতুনখানা রাজশাহী', NULL, '27-11-2008', NULL, 'images/staff/164313047301.jpg', NULL, '$2y$10$bbH5d/24PpAiUkNk4B.VL.Auhmq3cd9y9qbkElRuAVf4mNts4VDhS', 1, 1, NULL, NULL, '2022-01-25 17:07:43', '2022-01-25 17:07:53'),
(4, 2, '104', 'Anvir Masud', 'আনভীর মাসুদ', 1, '+৮৮০৩৩৬১৬৪৭', 'hasanata27@ali.net', 'B.COM', 'BD43917488060987035157637983', '৪০ বরকত ব্রীজ, উত্তরখানা চিটাগং', NULL, '24-12-2010', NULL, 'images/staff/164313054715.jpg', NULL, '$2y$10$3.vD2uc6NOWdAQHaHCTXh.4b5jS80hzrcmYwC.nZnLBZzS7X6cara', 1, 1, NULL, NULL, '2022-01-25 17:09:07', '2022-01-25 17:09:07'),
(5, 2, '105', 'Najma Happy', 'নাজমা হ্যাপি', 2, '+৮৮০৬৯৪১৫০০', 'ali.pharahana@tasanima.com', 'BSC', 'BD40081988197513419097020405', '৭১ হাজী গলি, দক্ষিনহাট ঢাকা', NULL, '01-01-2010', NULL, 'images/staff/164313068920.jpg', NULL, '$2y$10$mqP3ay3.UjMkD4zoanGyxOgUyqZvTOR3GHjxLxo.jRCazVwOWFpRy', 1, 1, NULL, NULL, '2022-01-25 17:11:29', '2022-01-25 17:11:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>In Active',
  `record_status` int(11) NOT NULL DEFAULT '1' COMMENT '1=>Active,2=>Deleted',
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ac_classes`
--
ALTER TABLE `ac_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ac_departments`
--
ALTER TABLE `ac_departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ac_sections`
--
ALTER TABLE `ac_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ac_subjects`
--
ALTER TABLE `ac_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committees`
--
ALTER TABLE `committees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committee_designations`
--
ALTER TABLE `committee_designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committee_members`
--
ALTER TABLE `committee_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `staff_designations`
--
ALTER TABLE `staff_designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_members`
--
ALTER TABLE `staff_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_members_mobile_unique` (`mobile`),
  ADD UNIQUE KEY `staff_members_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ac_classes`
--
ALTER TABLE `ac_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ac_departments`
--
ALTER TABLE `ac_departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ac_sections`
--
ALTER TABLE `ac_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ac_subjects`
--
ALTER TABLE `ac_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `committees`
--
ALTER TABLE `committees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `committee_designations`
--
ALTER TABLE `committee_designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `committee_members`
--
ALTER TABLE `committee_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `staff_designations`
--
ALTER TABLE `staff_designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staff_members`
--
ALTER TABLE `staff_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
