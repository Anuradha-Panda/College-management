-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2026 at 08:47 AM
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
-- Database: `zenith_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `start_date` varchar(250) DEFAULT NULL,
  `end_date` varchar(250) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_years`
--

INSERT INTO `academic_years` (`id`, `name`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2022-2024-1', 'Wednesday 05 November 2025 - 12:44', 'Friday 14 November 2025 - 12:44', 1, '2025-11-05 01:44:56', '2025-12-09 23:51:14', NULL),
(2, '2023-2024', 'Tuesday 09 December 2025 - 10:16', 'Thursday 17 December 2026 - 10:16', 1, '2025-12-07 23:16:40', '2025-12-07 23:17:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `add_books`
--

CREATE TABLE `add_books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `accession_no` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `delay_submission_fine` varchar(234) DEFAULT NULL,
  `lost_fine` varchar(345) DEFAULT NULL,
  `edition` varchar(255) DEFAULT NULL,
  `edition_year` year(4) DEFAULT NULL,
  `pages` int(11) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `publisher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rack_id` bigint(20) UNSIGNED DEFAULT NULL,
  `shelf_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `pdf_link` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `availability` int(11) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `add_books`
--

INSERT INTO `add_books` (`id`, `title`, `sub_title`, `accession_no`, `isbn`, `author_id`, `price`, `delay_submission_fine`, `lost_fine`, `edition`, `edition_year`, `pages`, `source_id`, `category_id`, `publisher_id`, `area_id`, `rack_id`, `shelf_id`, `image`, `pdf`, `pdf_link`, `quantity`, `availability`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'abc', 'Voluptas similique m', 'Quam mollitia sit qu', '1234', 1, 248.00, '4', '45', 'Et nulla modi conseq', '1985', 123, 1, 2, 2, 2, 1, 1, NULL, NULL, 'Quod vel qui unde ci', 824, 71, NULL, '2025-12-11 04:41:26', '2025-12-11 06:27:51'),
(2, 'Nihil est esse enim', 'Maxime et adipisci r', 'Magna laboris exerci', 'Consequatur esse o', 1, 85.00, 'Ullam laborum at ill', 'Facilis et tempora v', 'Elit doloribus beat', '1988', 56, 1, 1, 2, 1, 1, 1, '1765450385_image.jpg', '1765450385_file.jpg', 'Ad aut qui iste ipsa', 940, 88, '2025-12-11 05:23:17', '2025-12-11 05:23:05', '2025-12-11 05:23:17'),
(3, 'Eligendi itaque mole', 'Ut fugiat voluptati', 'Explicabo Amet neq', 'Incidunt cum conseq', 1, 425.00, 'Et veniam corrupti', 'Sit atque placeat', 'Do nostrud commodo a', '1983', 234, 1, 1, 3, 2, 3, 1, '1765454645_image.jpg', '1765454645_file.jpg', 'Non totam ut quia co', 214, 12, NULL, '2025-12-11 06:34:05', '2025-12-11 06:34:05');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'info.zanith@gmail.com', '$2y$12$mPDaZe2OXPOxWgttXCPDueZWCNUCib7PTGc8Kx0B5pfXU5xDU4Jjm', NULL, '2025-12-05 06:26:42', '2025-12-05 06:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `altr_phone` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `adhaar_number` varchar(255) DEFAULT NULL,
  `adhaar_photo` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id`, `course_id`, `name`, `gender`, `email`, `phone`, `altr_phone`, `dob`, `address`, `qualification`, `experience`, `joining_date`, `photo`, `adhaar_number`, `adhaar_photo`, `pan_number`, `pan_photo`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'ANu-1-1', 'female', 'bizita@mailinator.com', '+1 (823) 595-6849', '+1 (169) 713-2775', '1978-03-11', 'Placeat cillum volu', 'Ipsum dolor anim ass', 'Ea officiis numquam', '2014-01-18', 'teachers/photos/5C5OXsOUVzC4dYi9CSLMlSfEX8Hjr156Hlsq8dqP.jpg', '339', 'teachers/adhaar/VaK60HphagBSjz530DrJFp6uuzWsW8cchGBHxsBI.jpg', '972', 'teachers/pan/I0G2LyNGFZNVhYBdiMevEHNhMcojuy9X7qnVej5o.jpg', '0', NULL, '2025-12-09 05:13:10', '2025-12-09 06:45:38'),
(2, NULL, 'Wynne Cabrera', 'female', 'bizita@mailinator.com', '+1 (823) 595-6849', '+1 (169) 713-2775', '1978-03-11', 'Placeat cillum volu', 'Ipsum dolor anim ass', 'Ea officiis numquam', '2014-01-18', 'teachers/photos/yCSoEzNdegWlCiVEkKE9AfP6ujLnPmgCYiqkcDJU.jpg', '339', 'teachers/adhaar/lkKsS64eJ7hFDgOJtKw4CnRW7MTCSjhu2tWfoR32.jpg', '972', 'teachers/pan/eXDKoggp5IKb3qs8nxacbUvVOF3Fco4tKk76BXDb.jpg', '0', NULL, '2025-12-09 05:15:03', '2025-12-09 05:15:03'),
(3, NULL, 'Tasha Massey', 'male', 'mubosona@mailinator.com', '+1 (594) 824-6505', '+1 (787) 267-4953', '1996-11-16', 'Velit tempore nesci', 'Aut labore nulla imp', 'Non sit officiis la', '1992-06-15', 'teachers/photos/dNKfwYplILxeHWehQHArzDMwp3a1K3Ku0Ci8uu1D.jpg', '168', 'teachers/adhaar/SlLvntrldDpf3c1dbAR0ZpaAjijHeZQLtrQq8kuI.jpg', '502', 'teachers/pan/9ju6mJRbZ64M34ITF0CgFBZ0FhI6EyXfoXNUwzIt.jpg', '1', NULL, '2025-12-09 05:17:30', '2025-12-09 05:17:30'),
(4, NULL, 'Astra Ramsey', 'male', 'buhejaqod@mailinator.com', '+1 (549) 908-9403', '+1 (237) 671-6626', '1981-08-09', 'Pariatur Magna repr', 'Asperiores id laboru', 'Consequatur invento', '1981-01-10', 'teachers/photos/zPyCFcR7BEzEBBPWpkThEwfg1xK40jp9DQE1eSMu.jpg', '468', 'teachers/adhaar/dT5SfIf93ugBbcz2uWAAcyCPkrWexWzTHz0Sgnly.jpg', '84', 'teachers/pan/vetBvipC3WRkmKavLfp1OZMgktn15B11i8SrMSjj.jpg', '0', '2025-12-09 06:55:21', '2025-12-09 05:18:02', '2025-12-09 06:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `agent_commissions`
--

CREATE TABLE `agent_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agent_commissions`
--

INSERT INTO `agent_commissions` (`id`, `agent_id`, `course_id`, `price`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 396.00, '2025-12-09 05:15:03', '2025-12-09 05:15:03'),
(3, 3, 1, 438.00, '2025-12-09 05:17:30', '2025-12-09 05:17:30'),
(10, 1, 1, 10000.00, '2025-12-10 01:54:56', '2025-12-10 01:54:56');

-- --------------------------------------------------------

--
-- Table structure for table `area_managements`
--

CREATE TABLE `area_managements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `library_area` varchar(255) NOT NULL,
  `area_des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `area_managements`
--

INSERT INTO `area_managements` (`id`, `library_area`, `area_des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'East', 'Its a good place ok.', NULL, '2025-12-10 07:25:54', '2026-01-20 04:14:58'),
(2, 'West', 'Nice', NULL, '2025-12-10 07:39:25', '2025-12-10 07:39:29');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `author_name`, `des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'A swathappa k.', 'abcccc', NULL, '2025-12-11 01:46:02', '2025-12-11 01:47:27'),
(2, 'Adam/Ebert', 'abc', '2025-12-11 01:52:23', '2025-12-11 01:52:05', '2025-12-11 01:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(11) NOT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `course_id`, `branch`, `deleted_at`, `created_at`, `updated_at`) VALUES
(4, 1, 'Civil', NULL, '2025-12-24 01:56:38', '2025-12-24 01:56:38'),
(5, 1, 'CS', NULL, '2025-12-24 01:58:10', '2025-12-24 01:58:10'),
(6, 1, 'Electrical', NULL, '2025-12-24 01:58:23', '2025-12-24 01:58:23'),
(7, 1, 'Mechanical', NULL, '2025-12-24 01:58:37', '2025-12-24 01:58:37'),
(8, 1, 'Minning', NULL, '2025-12-24 01:58:52', '2025-12-24 01:58:52'),
(9, 3, 'Civil', NULL, '2025-12-24 01:59:12', '2025-12-24 01:59:12'),
(10, 3, 'Mechanical', NULL, '2025-12-24 01:59:50', '2025-12-24 01:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `btech_fee_structure`
--

CREATE TABLE `btech_fee_structure` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` varchar(255) DEFAULT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `anual_fee` decimal(10,2) DEFAULT NULL,
  `exam_fee` decimal(10,2) DEFAULT NULL,
  `back_paper_fee` decimal(10,2) DEFAULT NULL,
  `is_paper_wise` tinyint(1) NOT NULL DEFAULT 0,
  `certificate_fee` decimal(10,2) DEFAULT NULL,
  `re_admission_fee` decimal(10,2) DEFAULT NULL,
  `form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `hostel_fee_sc_st` decimal(10,2) DEFAULT NULL,
  `hostel_fee_other` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `btech_fee_structure`
--

INSERT INTO `btech_fee_structure` (`id`, `course_id`, `branch_id`, `id_card`, `anual_fee`, `exam_fee`, `back_paper_fee`, `is_paper_wise`, `certificate_fee`, `re_admission_fee`, `form_fill_up_fee`, `hostel_fee_sc_st`, `hostel_fee_other`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 5, 10.00, 11.00, 12.00, 15.00, 0, 16.00, 14.00, 13.00, 17.00, 18.00, NULL, '2026-01-17 02:48:05', '2026-01-17 02:49:43'),
(2, '1', 4, 20.00, 21.00, 23.00, 26.00, 0, 27.00, 25.00, 24.00, 28.00, 29.00, NULL, '2026-01-17 02:49:16', '2026-01-17 02:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `btech_lateral_fee`
--

CREATE TABLE `btech_lateral_fee` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `lateral_anual_fee` decimal(10,2) DEFAULT NULL,
  `lateral_exam_fee` decimal(10,2) DEFAULT NULL,
  `lateral_is_paper_wise` tinyint(1) NOT NULL DEFAULT 0,
  `lateral_back_paper_fee` decimal(10,2) DEFAULT NULL,
  `lateral_certificate_fee` decimal(10,2) DEFAULT NULL,
  `lateral_re_admission_fee` decimal(10,2) DEFAULT NULL,
  `lateral_form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `lateral_hostel_fee_sc_st` decimal(10,2) DEFAULT NULL,
  `lateral_hostel_fee_other` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `btech_lateral_fee`
--

INSERT INTO `btech_lateral_fee` (`id`, `course_id`, `branch_id`, `id_card`, `lateral_anual_fee`, `lateral_exam_fee`, `lateral_is_paper_wise`, `lateral_back_paper_fee`, `lateral_certificate_fee`, `lateral_re_admission_fee`, `lateral_form_fill_up_fee`, `lateral_hostel_fee_sc_st`, `lateral_hostel_fee_other`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 10.00, 500.00, 12.00, 0, 15.00, 16.00, 14.00, 13.00, 17.00, 18.00, NULL, '2026-01-17 02:48:05', '2026-01-17 04:17:42'),
(2, 1, 4, 20.00, 30.00, 31.00, 0, 32.00, 33.00, 34.00, 35.00, 36.00, 37.00, NULL, '2026-01-17 02:49:16', '2026-01-17 02:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'MBA-1', NULL, '2025-12-11 02:10:36', '2025-12-11 02:11:36'),
(2, 'MCA', NULL, '2025-12-11 02:11:46', '2025-12-11 02:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `code`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'B_TECH', 'BT-2', NULL, '2025-12-05 01:49:41', '2025-12-09 23:51:39', NULL),
(2, 'MBA', 'MB-2', NULL, '2025-12-07 23:18:06', '2025-12-09 04:19:54', NULL),
(3, 'Diploma', 'DIP-1', NULL, '2025-12-09 23:50:09', '2025-12-09 23:50:09', NULL),
(4, '+2 Science', 'SC', NULL, '2025-12-09 23:50:25', '2025-12-09 23:50:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_fee_items`
--

CREATE TABLE `course_fee_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `fee_type` varchar(50) NOT NULL,
  `level` varchar(50) DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `academic_year` int(11) DEFAULT NULL,
  `item_name` varchar(150) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `extra` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_fee_items`
--

INSERT INTO `course_fee_items` (`id`, `course_id`, `fee_type`, `level`, `branch`, `academic_year`, `item_name`, `amount`, `extra`, `created_at`, `updated_at`) VALUES
(1, 2, 'annual_fee', NULL, NULL, 2, NULL, 60000.00, NULL, '2025-12-12 01:29:36', '2025-12-12 01:29:36'),
(2, 2, 'form_fillup', NULL, NULL, NULL, 'Froom Fil up', 1550.00, NULL, '2025-12-12 01:29:36', '2025-12-12 01:29:36'),
(3, 2, 'back_paper', NULL, NULL, NULL, 'Back Paper', 250.00, '\"per paper\"', '2025-12-12 01:29:36', '2025-12-12 01:29:36'),
(4, 2, 'certificate_fee', NULL, NULL, NULL, NULL, 1500.00, NULL, '2025-12-12 01:29:36', '2025-12-12 01:29:36'),
(5, 2, 're_admission', NULL, NULL, NULL, 'semister 1', 10450.00, NULL, '2025-12-12 01:29:36', '2025-12-12 01:29:36'),
(6, 2, 're_admission', NULL, NULL, NULL, NULL, 10450.00, NULL, '2025-12-12 01:29:36', '2025-12-12 01:29:36');

-- --------------------------------------------------------

--
-- Table structure for table `diploma_fee_structure`
--

CREATE TABLE `diploma_fee_structure` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `anual_fee` decimal(10,2) DEFAULT NULL,
  `exam_fee` decimal(10,2) DEFAULT NULL,
  `back_paper_fee` decimal(10,2) DEFAULT NULL,
  `is_paper_wise` tinyint(1) NOT NULL DEFAULT 0,
  `certificate_fee` decimal(10,2) DEFAULT NULL,
  `re_admission_fee` decimal(10,2) DEFAULT NULL,
  `form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `hostel_fee_sc_st` decimal(10,2) DEFAULT NULL,
  `hostel_fee_other` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diploma_fee_structure`
--

INSERT INTO `diploma_fee_structure` (`id`, `course_id`, `branch_id`, `id_card`, `anual_fee`, `exam_fee`, `back_paper_fee`, `is_paper_wise`, `certificate_fee`, `re_admission_fee`, `form_fill_up_fee`, `hostel_fee_sc_st`, `hostel_fee_other`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 3, 4, 10.00, 45.00, 12.00, 15.00, 0, 16.00, 14.00, 13.00, 17.00, 18.00, NULL, '2026-01-17 04:20:21', '2026-01-17 05:44:44'),
(2, 3, 5, 45.00, 30.00, 31.00, 34.00, 1, 35.00, 33.00, 32.00, 36.00, 37.00, NULL, '2026-01-17 04:21:04', '2026-01-17 04:21:04');

-- --------------------------------------------------------

--
-- Table structure for table `diploma_lateral_fee`
--

CREATE TABLE `diploma_lateral_fee` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `lateral_anual_fee` decimal(10,2) DEFAULT NULL,
  `lateral_exam_fee` decimal(10,2) DEFAULT NULL,
  `lateral_is_paper_wise` tinyint(1) NOT NULL DEFAULT 0,
  `lateral_back_paper_fee` decimal(10,2) DEFAULT NULL,
  `lateral_certificate_fee` decimal(10,2) DEFAULT NULL,
  `lateral_re_admission_fee` decimal(10,2) DEFAULT NULL,
  `lateral_form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `lateral_hostel_fee_sc_st` decimal(10,2) DEFAULT NULL,
  `lateral_hostel_fee_other` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diploma_lateral_fee`
--

INSERT INTO `diploma_lateral_fee` (`id`, `course_id`, `branch_id`, `id_card`, `lateral_anual_fee`, `lateral_exam_fee`, `lateral_is_paper_wise`, `lateral_back_paper_fee`, `lateral_certificate_fee`, `lateral_re_admission_fee`, `lateral_form_fill_up_fee`, `lateral_hostel_fee_sc_st`, `lateral_hostel_fee_other`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 3, 4, 10.00, 20.00, 21.00, 0, 22.00, 23.00, 24.00, 25.00, 26.00, 27.00, NULL, '2026-01-17 04:20:21', '2026-01-17 05:44:44'),
(2, 3, 5, 45.00, 30.00, 31.00, 0, 34.00, 35.00, 33.00, 32.00, 36.00, 37.00, NULL, '2026-01-17 04:21:04', '2026-01-17 04:21:04');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `license_number` varchar(255) DEFAULT NULL,
  `license_expiry` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `assign_veichle_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `phone`, `email`, `license_number`, `license_expiry`, `address`, `photo`, `status`, `assign_veichle_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Harry', '+1 (442) 998-6618', 'geteqa@mailinator.com', '775', '1978-04-26', 'Qui vel ipsum fuga', '1765260482.gallery10.jpg', 'active', NULL, '2025-12-09 00:39:39', '2025-12-09 00:32:06', '2025-12-09 00:39:39'),
(2, 'Brenna Gardner', '+1 (388) 403-9564', 'nupeteja@mailinator.com', '585', '2001-02-16', 'Animi impedit itaq', '1765260497.mp3.jpg', 'active', NULL, NULL, '2025-12-09 00:38:17', '2025-12-09 00:38:17'),
(3, 'Supar', '+1 (999) 599-4936', 'vigefa@mailinator.com', '36', '2017-08-04', 'Neque eu dolore duis', '1765342658.contact.jpg', 'active', NULL, NULL, '2025-12-09 23:27:38', '2025-12-09 23:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) DEFAULT NULL,
  `bput_faculty_id` varchar(250) DEFAULT NULL,
  `user_type` int(11) DEFAULT NULL COMMENT '1 == Teacher,\r\n2 == Staff,\r\n3 == Subadmin',
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `altr_phone` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `adhaar_number` varchar(255) DEFAULT NULL,
  `adhaar_photo` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_id`, `bput_faculty_id`, `user_type`, `name`, `gender`, `email`, `phone`, `altr_phone`, `dob`, `address`, `qualification`, `experience`, `joining_date`, `photo`, `adhaar_number`, `adhaar_photo`, `pan_number`, `pan_photo`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'ZEM-8316', 'BPUT-1042587965541', 1, 'Zia Hurst', 'other', 'zixiq@mailinator.com', '+1 (148) 148-6374', '+1 (167) 597-1885', '2019-02-09', 'Eaque et voluptatem', 'Iste et nesciunt no', 'Mollit quo aliqua Q', '1975-11-16', 'teachers/photos/0Fpc89QoU1fzyUeskMlTnfeGUzkKo5RRr9W5S3jZ.jpg', '523', 'teachers/adhaar/gkfq7dbVvInBrrhw82s4owLCmFdb35UeWDZgYyu1.jpg', '606', 'teachers/pan/gQ0nPLKAi3Ucen0SukqbSDEc8knuxnscWM5EVId8.jpg', '0', NULL, '2025-12-05 06:40:58', '2025-12-11 23:18:47'),
(2, 'ZEM-9478', NULL, 2, 'Ralph', 'female', 'vatynexez@mailinator.com', '+1 (393) 998-2338', '+1 (342) 589-1341', '2023-08-03', 'Nisi cillum quia ut', 'Expedita magnam in i', 'Reprehenderit quaer', '1995-03-30', 'staff/photos/4cxNRd55W2DOHxUgOlVtJlMPHBlval9nFFsamACc.jpg', '76', 'staff/adhaar/4taUTU8A910tgcrDcocXFgXkBdNTVosxQbgDLnlT.jpg', '502', 'staff/pan/enAsorWbVqbclSYAa2UeFmgr2CK96BBWgrs2tzRT.jpg', '1', NULL, '2025-12-05 06:43:46', '2025-12-10 01:49:57'),
(3, 'ZEM-5476', NULL, 3, 'Jeanette Jarvis', 'male', 'bipove@mailinator.com', '+1 (752) 499-4883', '+1 (875) 664-4616', '1987-02-20', 'Consequat Unde rem', 'Eu ab ab cum qui com', 'Eveniet nesciunt a', '1980-11-21', 'sub-admin/photos/4MMO7hPmJP2D3scHkf3kesDhtVk6aJ73rESwXsiY.jpg', '906', 'sub-admin/adhaar/HCp7R9rOBaOEYh0BhAazbqTqnR1kroY1JtaiFyUW.jpg', '65', 'sub-admin/pan/GTPatzorJIvOGgI0bFFNBgRfS74kIeigD8ZOHuGV.jpg', '1', NULL, '2025-12-05 06:44:14', '2025-12-05 06:44:14'),
(4, 'ZEM-6375', 'BPUT-1042587965542', 1, 'Dawn Dixon', 'other', 'quzuxigul@mailinator.com', '+1 (679) 517-9023', '+1 (192) 121-3151', '1994-05-16', 'Dolore sit dolor qua', 'At dicta doloribus i', 'Ex duis laborum Vel', '2009-03-15', 'teachers/photos/nr5DkQjDTS7K6IZ7GuJXLWDW2JiIpNY8pK21c0O8.jpg', '266', 'teachers/adhaar/9JAAMEmuy1rWZLMGK1W6OV7Ly3z46TwpQq0xYZLY.jpg', '929', 'teachers/pan/ZzwbHA0wK3rSWJu6Z5ltOpXSnnpvZAhGRBnOpyul.jpg', '1', NULL, '2025-12-07 23:18:55', '2025-12-11 23:19:01'),
(5, 'ZEM-5424', NULL, 1, 'Hanna Clay', 'female', 'dogura@mailinator.com', '+1 (771) 153-2326', '+1 (932) 122-3253', '1983-04-05', 'Doloremque aut aut i', 'Exercitationem dolor', 'Repudiandae quo pari', '1975-07-26', 'teachers/photos/k4ohgBM6DPQzQFftLPYYR1hXEV3q4mNBfWKE8oy1.jpg', '716', 'teachers/adhaar/mbQnCzilxowODurjF4Wapeb8G6i8q3UaR0hbi9QH.jpg', '744', 'teachers/pan/gImB1eHcwUzEmdKam4Ymbr0E63Tg8kuTdf8MI2bZ.jpg', '0', '2025-12-07 23:20:06', '2025-12-07 23:19:35', '2025-12-07 23:20:06'),
(6, 'ZEM-7617', 'BPUT-1042587965543', 1, 'Jameson Odom', 'female', 'vaxusiw@mailinator.com', '+1 (628) 274-4018', '+1 (171) 827-1569', '2022-06-27', 'Fugiat dolor accusan', 'Labore est occaecat', '5', '1970-01-31', 'teachers/photos/PSdJDxpxurst1qK5bm9WaQs1xl8c9q6yXvWGPXfG.jpg', '913', 'teachers/adhaar/ZPxUGkXwvnz8HR81AWdozRq81IymFJi8cRzw0obq.jpg', '196', 'teachers/pan/FFd2Pc9lOcfbFNKQqrKKcP98W2APG9bZSDJEVZpY.jpg', '0', NULL, '2025-12-09 23:44:02', '2025-12-11 23:19:14'),
(7, 'ZEM-5059', 'BPUT-1042587965544', 1, 'Cecilia Mcclure', 'other', 'cevatyno@mailinator.com', '7410852098', '7410852096', '1999-11-03', 'Et enim ipsam aut au', 'Reiciendis qui aliqu', '1', '1974-03-24', 'teachers/photos/0evofeagNlEpYkcIA0xgKqbqv3UenDD3d0MRKHdl.jpg', '269', 'teachers/adhaar/HQBXDl3PeHqfh0UxmPCmKPDVLsuk2av71mHZtbtF.jpg', '427', 'teachers/pan/g7hme94FMxRqNTfdJ0OLqy7OoWZkVljkbcBhpNFA.jpg', '1', NULL, '2025-12-11 23:12:40', '2025-12-11 23:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `employees_master`
--

CREATE TABLE `employees_master` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees_master`
--

INSERT INTO `employees_master` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Teacher', '2025-12-08 04:56:19', '2025-12-08 04:56:19'),
(2, 'Staff', '2025-12-08 04:56:32', '2025-12-08 04:56:32'),
(3, 'SubAdmin', '2025-12-08 04:56:44', '2025-12-08 04:56:44');

-- --------------------------------------------------------

--
-- Table structure for table `employee_attendances`
--

CREATE TABLE `employee_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `user_type` int(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL COMMENT 'present/absent/leave',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_attendances`
--

INSERT INTO `employee_attendances` (`id`, `employee_id`, `user_type`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'L', '2025-12-08 01:51:26', '2025-12-08 01:51:26', NULL),
(2, 4, 1, 'P', '2025-12-08 01:51:26', '2025-12-08 01:51:26', NULL),
(3, 2, 2, 'A', '2025-12-08 01:58:47', '2025-12-08 01:58:47', NULL),
(4, 1, 1, 'A', '2025-12-09 23:53:28', '2025-12-09 23:53:28', NULL),
(5, 4, 1, 'P', '2025-12-09 23:53:28', '2025-12-09 23:53:28', NULL),
(6, 6, 1, 'P', '2025-12-09 23:53:28', '2025-12-09 23:53:28', NULL),
(7, 2, 2, 'P', '2026-01-03 01:24:36', '2026-01-03 01:24:36', NULL),
(8, 1, 1, 'P', '2026-01-22 12:36:23', '2026-01-22 12:36:23', NULL),
(9, 4, 1, 'P', '2026-01-22 12:36:23', '2026-01-22 12:36:23', NULL),
(10, 6, 1, 'A', '2026-01-22 12:36:23', '2026-01-22 12:36:23', NULL),
(11, 7, 1, 'P', '2026-01-22 12:36:23', '2026-01-22 12:36:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mba_fee_structure`
--

CREATE TABLE `mba_fee_structure` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `anual_fee` decimal(10,2) DEFAULT NULL,
  `exam_fee` decimal(10,2) DEFAULT NULL,
  `back_paper_fee` decimal(10,2) DEFAULT NULL,
  `is_paper_wise` tinyint(1) NOT NULL DEFAULT 0,
  `certificate_fee` decimal(10,2) DEFAULT NULL,
  `re_admission_fee` decimal(10,2) DEFAULT NULL,
  `form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `hostel_fee_sc_st` decimal(10,2) DEFAULT NULL,
  `hostel_fee_other` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mba_fee_structure`
--

INSERT INTO `mba_fee_structure` (`id`, `course_id`, `id_card`, `anual_fee`, `exam_fee`, `back_paper_fee`, `is_paper_wise`, `certificate_fee`, `re_admission_fee`, `form_fill_up_fee`, `hostel_fee_sc_st`, `hostel_fee_other`, `deleted_at`, `created_at`, `updated_at`) VALUES
(3, 2, 1.00, 1.00, 1.00, 1.00, 0, 1.00, 1.00, 1.00, 1.00, 1.00, NULL, '2026-01-05 17:08:23', '2026-01-06 17:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_15_080117_create_admins_table', 1),
(5, '2025_12_05_081418_create_employees_table', 2),
(6, '2025_12_08_064227_create_employee_attendances_table', 3),
(7, '2025_12_08_130327_create_visitor_inquiries_table', 4),
(9, '2025_12_08_131535_create_visitor_inquiry_details_table', 5),
(10, '2025_12_09_051322_create_vechiles_table', 6),
(11, '2025_12_09_055211_create_drivers_table', 7),
(12, '2025_12_09_062827_create_vehicle_expenses_table', 8),
(13, '2025_12_09_073917_create_agents_table', 9),
(15, '2025_12_09_103216_create_agent_commissions_table', 10),
(19, '2025_12_10_074528_create_branches_table', 11),
(20, '2025_12_10_124838_create_area_managements_table', 12),
(21, '2025_12_11_043322_create_rack_managments_table', 13),
(22, '2025_12_11_051512_create_shelf_managments_table', 14),
(23, '2025_12_11_060756_create_purchase_sources_table', 15),
(24, '2025_12_11_063322_create_publishers_table', 16),
(25, '2025_12_11_071214_create_authors_table', 17),
(26, '2025_12_11_073551_create_categories_table', 18),
(27, '2025_12_11_095349_create_add_books_table', 19),
(28, '2025_12_22_054244_create_btech_fee_structure', 20),
(30, '2025_12_23_072409_create_btech_leteral_fee_table', 21),
(31, '2025_12_23_081141_create_diploma_regular_fee_table', 22),
(32, '2025_12_23_081151_create_diploma_lateral_fee_table', 22),
(33, '2025_12_23_094639_create_mba_fee_table', 23),
(34, '2025_12_23_104453_create_plus_two_fee_table', 24),
(35, '2025_12_24_123625_create_students_table', 25);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plus_two_fee_structure`
--

CREATE TABLE `plus_two_fee_structure` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `id_card` decimal(10,2) DEFAULT NULL,
  `anual_fee` decimal(10,2) DEFAULT NULL,
  `exam_fee` decimal(10,2) DEFAULT NULL,
  `certificate_fee` decimal(10,2) DEFAULT NULL,
  `re_admission_fee` decimal(10,2) DEFAULT NULL,
  `form_fill_up_fee` decimal(10,2) DEFAULT NULL,
  `hostel_fee` decimal(10,2) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plus_two_fee_structure`
--

INSERT INTO `plus_two_fee_structure` (`id`, `course_id`, `id_card`, `anual_fee`, `exam_fee`, `certificate_fee`, `re_admission_fee`, `form_fill_up_fee`, `hostel_fee`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 4, 10.00, 13.00, 679879.00, 575686.00, 679780.00, 698790.00, 568980.00, NULL, '2025-12-23 05:21:41', '2026-01-19 05:50:55'),
(2, 4, 23.00, 5868.00, 568679.00, 5869.00, 5878.00, 579867.00, 57967968.00, NULL, '2025-12-23 05:54:37', '2025-12-23 05:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `publisher`
--

CREATE TABLE `publisher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `publisher_name` varchar(255) DEFAULT NULL,
  `des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `publisher`
--

INSERT INTO `publisher` (`id`, `publisher_name`, `des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'wisdom-1', 'read it-1', '2025-12-11 01:32:31', '2025-12-11 01:30:56', '2025-12-11 01:32:31'),
(2, 'Thomson', 'Model', NULL, '2025-12-11 01:32:26', '2025-12-11 01:32:26'),
(3, 'A swathappa', 'good', NULL, '2025-12-11 01:44:29', '2025-12-11 01:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_sources`
--

CREATE TABLE `purchase_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `source_name` varchar(255) DEFAULT NULL,
  `source_des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_sources`
--

INSERT INTO `purchase_sources` (`id`, `source_name`, `source_des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'saraswati book agency', 'good products, ok', NULL, '2025-12-11 01:00:24', '2025-12-11 01:01:29'),
(2, 'Dai Duke', 'Nulla accusantium au', '2025-12-11 01:01:41', '2025-12-11 01:01:36', '2025-12-11 01:01:41');

-- --------------------------------------------------------

--
-- Table structure for table `rack_managments`
--

CREATE TABLE `rack_managments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `area` varchar(255) DEFAULT NULL,
  `rack` varchar(255) DEFAULT NULL,
  `des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rack_managments`
--

INSERT INTO `rack_managments` (`id`, `area`, `rack`, `des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '2', 'Marketing', NULL, '2025-12-10 23:33:46', '2025-12-10 23:42:01'),
(2, '2', '7', 'HRM', '2025-12-10 23:43:13', '2025-12-10 23:42:14', '2025-12-10 23:43:13'),
(3, '1', '1', 'efdfvgcxbc', NULL, '2025-12-11 00:02:33', '2025-12-11 00:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('McwdKlBVqm4QSXoY0izVr2pIyMnDbQxew7FoYx4L', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNE9LdERQTEZwbU9TR0htVE1uNUFLa0pwS1Y4TmdBVUFjOVRPTm5RUSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9mZWUtbGlzdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1769106175),
('vOCtjPPX8EDsfD00LK2BJlWkbAWUsnT6W1HCHJle', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib0JHZFE2VHlLbmJOZlJ4Ukd0MGpEUGNDeVdzRTF0Z3pKRWNkYU1pWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9tYmEtZmVlLXN0cnVjdHVyZS9jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1769101453);

-- --------------------------------------------------------

--
-- Table structure for table `shelf_managments`
--

CREATE TABLE `shelf_managments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `area` bigint(20) UNSIGNED DEFAULT NULL,
  `rack` bigint(20) UNSIGNED DEFAULT NULL,
  `shelf` varchar(255) DEFAULT NULL,
  `des` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shelf_managments`
--

INSERT INTO `shelf_managments` (`id`, `area`, `rack`, `shelf`, `des`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'Aliquam enim quisqua', 'Libero anim debitis', NULL, '2025-12-11 00:03:23', '2025-12-11 00:26:06'),
(2, 1, 3, 'Necessitatibus ipsum', 'werg', '2025-12-11 00:11:27', '2025-12-11 00:08:26', '2025-12-11 00:11:27'),
(3, 1, 1, 'Consequuntur est vel', 'Maiores fuga Evenie', '2025-12-11 00:35:33', '2025-12-11 00:34:52', '2025-12-11 00:35:33');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `roll_no` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `course_type` varchar(250) DEFAULT NULL,
  `academin_year` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `certificate_10th` varchar(255) DEFAULT NULL,
  `certificate_12th` varchar(255) DEFAULT NULL,
  `graduation_certificate` varchar(255) DEFAULT NULL,
  `mark_10th` varchar(255) DEFAULT NULL,
  `mark_12th` varchar(255) DEFAULT NULL,
  `mark_graduation` varchar(255) DEFAULT NULL,
  `total_fee` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `roll_no`, `name`, `mobile`, `email`, `category`, `course_id`, `branch`, `course_type`, `academin_year`, `image`, `certificate_10th`, `certificate_12th`, `graduation_certificate`, `mark_10th`, `mark_12th`, `mark_graduation`, `total_fee`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'MCA123', 'Anu', '9348858235', 'anu@gmail.com', 'General', 1, '5', 'regular', 2, 'student_photo/photos/z8XMK2UiuTs66j2nL99Paj2Rorl4jdmb2YBqoPDg.jpg', 'certificate_10th/photos/WLTD9Ea312bxBdulaYiVnA4czIewFXoh5RltdOkr.jpg', 'certificate_12th/photos/GrEACCsIvHGXjoIdu7z0pWFFkhRnhYUHNRd8xNKk.jpg', 'graduation_certificate/photos/2vuXSyGlJU49wUmfeQMeIov5prZHw0EiJDU0oVbU.jpg', '78', '71', '8.4', NULL, '2026-01-19 23:32:22', '2026-01-19 23:32:22', NULL),
(2, '098', 'abc', '1234567890', 'abc@gmail.com', 'General', 2, NULL, NULL, 1, 'student_photo/photos/jYssksEuQ1TCUdbBmlQ9JCRB9CLzyyWksFUyuRCs.jpg', 'certificate_10th/photos/4UMlGbUBfqWN9xIveuopPJaufZaMooIrNTGLbIXk.jpg', 'certificate_12th/photos/CSefW697S0RaGYHgKqOKXxWo2wAFJyVKule8JYRm.jpg', 'graduation_certificate/photos/UHTT3vU4WhaZDuQA1O43pKmBXhcZ73EWud9cnoeA.jpg', '65', '74', '8.1', NULL, '2026-01-19 23:34:54', '2026-01-21 06:02:51', NULL),
(3, '34646', 'fgcfgc', '1234567890', 'abc@gmail.com', 'General', 4, NULL, NULL, 2, 'student_photo/photos/CUZMx7eiUbuf9I4hMTE06cawWxlpjq4LaFddWTih.png', 'certificate_10th/photos/Bd9tSHIsyitV66lkjrjPUbsNeBwM7NpjeqLMZ3ts.jpg', 'certificate_12th/photos/Pv32gOC4ptAuxPRRuCcICim4GxbIFslg7EtlPx8L.png', 'graduation_certificate/photos/Qc7GFSzYHh82RnUZ9ppPH9ISRlacrKNqgQ9aaXWD.jpg', '23', '45', '4.3', NULL, '2026-01-21 06:02:24', '2026-01-21 06:03:16', NULL),
(4, '34546', 'xcbncg', '1234567890', 'abc@gmail.com', 'General', 3, '10', 'regular', 1, 'student_photo/photos/nMI0pvG5IQDoNndXa202kaLWoarvrMeO5B7xp89A.png', 'student_photo/photos/pDSqIRrsVInYJY73CMrd7kYcmHxtLB6e2XSAqt5Y.png', 'student_photo/photos/F6h6TEhLW8H1ZdYbQhVHGwRjeolCq7P2DGkJEsGX.png', 'student_photo/photos/FmafmdKsmLASGY4IduKxZJQg1v5r0KToZPxlcwfn.png', '45', '12', NULL, NULL, '2026-01-21 06:16:48', '2026-01-21 06:16:48', NULL),
(5, '3564', 'fghgj', '1236547890', 'zixin@gmail.com', 'SC', 2, NULL, NULL, 2, 'student_photo/photos/JDFclcefQomT4pKoS5tYgP6QB4Mc6lr2Zhb3q9S7.png', 'student_photo/photos/OrLbnqjQhtQwUxBgJdMgnGdnSbdtp5iEa4wTExjx.jpg', 'student_photo/photos/QqG1WO2RCLcg60sgvcVqrRJ0UlRjM6IgxNTlHeMC.jpg', 'student_photo/photos/hwr5qjrjlWuM8XvovElh89Z3kMTLOHQA0Li0ji7E.jpg', '45', '74', '45', 8, '2026-01-22 12:40:43', '2026-01-22 12:40:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vechiles`
--

CREATE TABLE `vechiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_no` varchar(255) DEFAULT NULL,
  `vehicle_sl_no` varchar(255) DEFAULT NULL,
  `total_seat` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vechiles`
--

INSERT INTO `vechiles` (`id`, `vehicle_no`, `vehicle_sl_no`, `total_seat`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '123456', '123', 34, '2025-12-09 00:02:07', '2025-12-08 23:47:02', '2025-12-09 00:02:07'),
(2, '12345678', '123cft', 23, NULL, '2025-12-09 00:02:50', '2025-12-09 23:24:08'),
(3, 'gfdxgfchng', 'In itaque laboris qu', 98, '2025-12-09 00:12:34', '2025-12-09 00:12:18', '2025-12-09 00:12:34'),
(4, NULL, NULL, NULL, '2025-12-09 01:41:15', '2025-12-09 01:00:11', '2025-12-09 01:41:15'),
(5, 'fdgdh4354', '54465', 45, '2025-12-09 23:24:14', '2025-12-09 23:23:52', '2025-12-09 23:24:14');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_expenses`
--

CREATE TABLE `vehicle_expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_number` varchar(255) NOT NULL,
  `expense_amount` decimal(10,2) NOT NULL,
  `expense_reason` text DEFAULT NULL,
  `date` date NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicle_expenses`
--

INSERT INTO `vehicle_expenses` (`id`, `vehicle_number`, `expense_amount`, `expense_reason`, `date`, `photo`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '123456cvbn', 345.00, 'petrol', '2014-05-22', 'vehicle_expense/photo/TioFwVMgyKApQw4vzKPKIbBsoNUFqJyJDPvgOO8x.jpg', NULL, '2025-12-09 01:07:20', '2025-12-09 01:27:16'),
(2, '123456cvbn', 789.00, 'Labore ea in reprehe', '1993-04-22', 'vehicle_expense/photo/zFPMgoMxeIJBapm1Lo7d1HsmLRGklEiknUDjrOFV.jpg', NULL, '2025-12-09 01:27:50', '2025-12-09 01:28:05'),
(3, '12345678', 23456.00, 'Consequatur aliquid', '2024-12-23', 'vehicle_expense/photo/mGvrcnkr0q5NF1dnrxfP4EG9DNjzqpp3PKzPiWxn.jpg', '2025-12-09 23:33:36', '2025-12-09 23:30:07', '2025-12-09 23:33:36');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_inquiries`
--

CREATE TABLE `visitor_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_for` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_inquiries`
--

INSERT INTO `visitor_inquiries` (`id`, `inquiry_for`, `created_at`, `updated_at`) VALUES
(1, 'Son', '2025-12-08 10:39:28', '2025-12-08 11:54:57'),
(4, 'Daughter', '2025-12-09 23:34:45', '2025-12-09 23:34:45');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_inquiry_details`
--

CREATE TABLE `visitor_inquiry_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_for` varchar(255) DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `enq_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_inquiry_details`
--

INSERT INTO `visitor_inquiry_details` (`id`, `inquiry_for`, `course`, `name`, `phone`, `email`, `address`, `description`, `enq_date`, `created_at`, `updated_at`) VALUES
(2, 'Bro', NULL, 'ikgul', '76543214689', 'mamuni@gmail.com', 'stry', 'hhu', '2025-12-19', '2025-12-08 12:14:56', '2025-12-09 01:49:38'),
(5, 'Son', NULL, 'Hammett Green', '+1 (361) 747-8943', 'gezaxodaz@mailinator.com', 'Perspiciatis expedi', 'Dolores aliquam sunt', '1972-10-12', '2025-12-11 23:27:20', '2025-12-11 23:27:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_books`
--
ALTER TABLE `add_books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_username_unique` (`username`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `agent_commissions`
--
ALTER TABLE `agent_commissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `area_managements`
--
ALTER TABLE `area_managements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `btech_fee_structure`
--
ALTER TABLE `btech_fee_structure`
  ADD PRIMARY KEY (`id`),
  ADD KEY `btech_fee_structure_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `btech_lateral_fee`
--
ALTER TABLE `btech_lateral_fee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_fee_items`
--
ALTER TABLE `course_fee_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `diploma_fee_structure`
--
ALTER TABLE `diploma_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diploma_lateral_fee`
--
ALTER TABLE `diploma_lateral_fee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_email_unique` (`email`),
  ADD UNIQUE KEY `employees_employee_id_unique` (`employee_id`),
  ADD KEY `user_type` (`user_type`);

--
-- Indexes for table `employees_master`
--
ALTER TABLE `employees_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_attendances`
--
ALTER TABLE `employee_attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `user_type` (`user_type`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mba_fee_structure`
--
ALTER TABLE `mba_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `plus_two_fee_structure`
--
ALTER TABLE `plus_two_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `publisher`
--
ALTER TABLE `publisher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_sources`
--
ALTER TABLE `purchase_sources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rack_managments`
--
ALTER TABLE `rack_managments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shelf_managments`
--
ALTER TABLE `shelf_managments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vechiles`
--
ALTER TABLE `vechiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_expenses`
--
ALTER TABLE `vehicle_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitor_inquiries`
--
ALTER TABLE `visitor_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitor_inquiry_details`
--
ALTER TABLE `visitor_inquiry_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `add_books`
--
ALTER TABLE `add_books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `agent_commissions`
--
ALTER TABLE `agent_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `area_managements`
--
ALTER TABLE `area_managements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `btech_fee_structure`
--
ALTER TABLE `btech_fee_structure`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `btech_lateral_fee`
--
ALTER TABLE `btech_lateral_fee`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course_fee_items`
--
ALTER TABLE `course_fee_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `diploma_fee_structure`
--
ALTER TABLE `diploma_fee_structure`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `diploma_lateral_fee`
--
ALTER TABLE `diploma_lateral_fee`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employees_master`
--
ALTER TABLE `employees_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee_attendances`
--
ALTER TABLE `employee_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mba_fee_structure`
--
ALTER TABLE `mba_fee_structure`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `plus_two_fee_structure`
--
ALTER TABLE `plus_two_fee_structure`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `publisher`
--
ALTER TABLE `publisher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_sources`
--
ALTER TABLE `purchase_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rack_managments`
--
ALTER TABLE `rack_managments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shelf_managments`
--
ALTER TABLE `shelf_managments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vechiles`
--
ALTER TABLE `vechiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicle_expenses`
--
ALTER TABLE `vehicle_expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visitor_inquiries`
--
ALTER TABLE `visitor_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `visitor_inquiry_details`
--
ALTER TABLE `visitor_inquiry_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `btech_fee_structure`
--
ALTER TABLE `btech_fee_structure`
  ADD CONSTRAINT `btech_fee_structure_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_fee_items`
--
ALTER TABLE `course_fee_items`
  ADD CONSTRAINT `course_fee_items_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_type`) REFERENCES `employees_master` (`id`);

--
-- Constraints for table `employee_attendances`
--
ALTER TABLE `employee_attendances`
  ADD CONSTRAINT `employee_attendances_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `employee_attendances_ibfk_2` FOREIGN KEY (`user_type`) REFERENCES `employees_master` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
