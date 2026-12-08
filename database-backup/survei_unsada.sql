-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2026 at 09:06 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `survei_unsada`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint UNSIGNED NOT NULL,
  `response_id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED DEFAULT NULL,
  `answer_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer_text` longtext COLLATE utf8mb4_unicode_ci,
  `rating_value` tinyint UNSIGNED DEFAULT NULL,
  `attachment_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `response_id`, `question_id`, `answer_type`, `answer_text`, `rating_value`, `attachment_path`, `created_at`, `updated_at`) VALUES
(5, 2, NULL, 'rating', NULL, 5, NULL, '2026-12-05 08:15:38', '2026-12-05 08:15:38'),
(6, 2, NULL, 'rating', NULL, 5, NULL, '2026-12-05 08:15:38', '2026-12-05 08:15:38'),
(7, 2, NULL, 'rating', NULL, 5, NULL, '2026-12-05 08:15:38', '2026-12-05 08:15:38'),
(8, 3, NULL, 'rating', NULL, 5, NULL, '2026-12-05 10:20:50', '2026-12-05 10:20:50'),
(9, 3, NULL, 'rating', NULL, 4, NULL, '2026-12-05 10:20:50', '2026-12-05 10:20:50'),
(10, 3, NULL, 'rating', NULL, 3, NULL, '2026-12-05 10:20:50', '2026-12-05 10:20:50'),
(11, 3, NULL, 'feedback', 'bagus', NULL, NULL, '2026-12-05 10:20:50', '2026-12-05 10:20:50'),
(12, 4, NULL, 'rating', NULL, 1, NULL, '2026-12-05 11:28:40', '2026-12-05 11:28:40'),
(13, 4, NULL, 'rating', NULL, 2, NULL, '2026-12-05 11:28:40', '2026-12-05 11:28:40'),
(14, 4, NULL, 'rating', NULL, 3, NULL, '2026-12-05 11:28:40', '2026-12-05 11:28:40'),
(15, 4, NULL, 'feedback', '1234', NULL, NULL, '2026-12-05 11:28:40', '2026-12-05 11:28:40'),
(16, 5, 53, 'rating', NULL, 5, NULL, '2026-12-08 04:19:20', '2026-12-08 04:19:20'),
(17, 5, 54, 'rating', NULL, 5, NULL, '2026-12-08 04:19:20', '2026-12-08 04:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_01_173305_add_role_to_users_table', 2),
(5, '2026_11_03_085238_add_status_to_users_table', 3),
(6, '2026_11_04_024737_create_surveys_table', 4),
(7, '2026_11_04_035155_create_survey_targets_table', 5),
(8, '2026_11_04_041840_create_survey_questions_table', 6),
(9, '2026_11_04_042717_create_survey_templates_table', 7),
(10, '2026_11_04_043133_create_survey_template_questions_table', 8),
(11, '2026_11_04_073834_create_survey_elements_table', 9),
(12, '2026_11_04_074226_add_allow_image_feedback_to_surveys_table', 9),
(13, '2026_11_22_132816_create_responses_table', 10),
(14, '2026_11_22_132910_create_answers_table', 10),
(15, '2026_11_29_110054_add_source_survey_id_to_survey_templates_table', 11),
(16, '2026_11_29_183156_add_survey_settings_to_survey_templates_table', 12),
(17, '2026_11_29_183204_create_survey_template_targets_table', 12),
(18, '2026_11_29_183214_create_survey_template_elements_table', 12),
(19, '2026_12_01_180832_add_category_to_survey_templates_table', 13),
(20, '2026_12_02_155237_remove_category_from_survey_templates_table', 14),
(21, '2026_12_05_140900_add_google_id_to_users_table', 15),
(22, '2026_12_08_222129_create_units_table', 16),
(23, '2026_12_08_222143_add_unit_id_to_users_and_surveys_tables', 16),
(24, '2026_12_09_020116_add_deleted_at_to_surveys_table', 17);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `id` bigint UNSIGNED NOT NULL,
  `survey_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `respondent_category` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT '0',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `responses`
--

INSERT INTO `responses` (`id`, `survey_id`, `user_id`, `respondent_category`, `is_anonymous`, `submitted_at`, `created_at`, `updated_at`) VALUES
(2, 4, NULL, 'mahasiswa', 0, '2026-12-05 08:15:38', '2026-12-05 08:15:38', '2026-12-05 08:22:08'),
(3, 4, 7, 'mahasiswa', 0, '2026-12-05 10:20:50', '2026-12-05 10:20:50', '2026-12-05 10:20:50'),
(4, 4, NULL, NULL, 1, '2026-12-05 11:28:40', '2026-12-05 11:28:40', '2026-12-05 11:28:40'),
(5, 1, NULL, NULL, 1, '2026-12-08 04:19:20', '2026-12-08 04:19:20', '2026-12-08 04:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('X4cpt7ZayE3RXmWH9eZLRMhSepvO9EfaWdOaNg4f', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicGNpSm00STNBMjJtUFgxb3d0QjdkajFodUl1SFZCbFJmNWx2Z2VFVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZW5nYXR1cmFuLXNpc3RlbSI7czo1OiJyb3V0ZSI7czoyMzoiYWRtaW4ucGVuZ2F0dXJhbi1zaXN0ZW0iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIyMmFhMzVkODU0YjQ2ZTVlZWE0MjViMDI3Nzc2MTFiMDg3MDJmM2Q3YmFkM2ZjYTMzMzRjOTBiNGYzYTQwMzcwIjt9', 1796761236);

-- --------------------------------------------------------

--
-- Table structure for table `surveys`
--

CREATE TABLE `surveys` (
  `id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','active','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `no_deadline` tinyint(1) NOT NULL DEFAULT '0',
  `allow_image_feedback` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unit_id` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surveys`
--

INSERT INTO `surveys` (`id`, `admin_id`, `title`, `description`, `status`, `start_date`, `end_date`, `no_deadline`, `allow_image_feedback`, `created_at`, `updated_at`, `unit_id`, `deleted_at`) VALUES
(1, 3, 'tester', NULL, 'active', NULL, NULL, 1, 0, '2026-11-22 06:19:12', '2026-12-08 19:46:50', NULL, '2026-12-08 19:46:50'),
(4, 3, 'tester 2', NULL, 'active', NULL, NULL, 1, 1, '2026-11-29 01:59:23', '2026-12-08 04:22:30', NULL, NULL),
(17, 3, 'zzzzz', NULL, 'active', '2026-12-08 20:00:00', '2026-12-08 21:00:00', 0, 1, '2026-12-08 04:00:03', '2026-12-08 13:02:41', NULL, NULL),
(19, 8, 'hi there', NULL, 'active', NULL, NULL, 1, 1, '2026-12-08 18:38:04', '2026-12-08 18:38:04', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survey_elements`
--

CREATE TABLE `survey_elements` (
  `id` bigint UNSIGNED NOT NULL,
  `survey_id` bigint UNSIGNED NOT NULL,
  `element_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_number` int UNSIGNED NOT NULL DEFAULT '1',
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_elements`
--

INSERT INTO `survey_elements` (`id`, `survey_id`, `element_type`, `content`, `image_path`, `image_caption`, `order_number`, `is_required`, `created_at`, `updated_at`) VALUES
(61, 1, 'feedback', 'Silakan sampaikan kritik dan saran Anda.', NULL, NULL, 3, 0, '2026-12-06 12:34:49', '2026-12-06 12:34:49'),
(67, 4, 'feedback', 'Silakan sampaikan kritik dan saran Anda.', NULL, NULL, 5, 0, '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(70, 17, 'feedback', 'Silakan sampaikan kritik dan saran Anda.', NULL, NULL, 4, 0, '2026-12-08 13:02:41', '2026-12-08 13:02:41'),
(71, 19, 'feedback', 'Silakan sampaikan kritik dan saran Anda.', NULL, NULL, 4, 0, '2026-12-08 18:38:04', '2026-12-08 18:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `survey_questions`
--

CREATE TABLE `survey_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `survey_id` bigint UNSIGNED NOT NULL,
  `question_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_type` enum('rating','text') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rating',
  `order_number` int UNSIGNED NOT NULL DEFAULT '1',
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_questions`
--

INSERT INTO `survey_questions` (`id`, `survey_id`, `question_text`, `question_type`, `order_number`, `is_required`, `created_at`, `updated_at`) VALUES
(53, 1, 'abc', 'rating', 1, 1, '2026-12-06 12:34:49', '2026-12-06 12:34:49'),
(54, 1, 'bla', 'rating', 2, 1, '2026-12-06 12:34:49', '2026-12-06 12:34:49'),
(70, 4, 'blallala', 'rating', 1, 1, '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(71, 4, 'wkwkwkwk', 'rating', 2, 1, '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(72, 4, 'abcdefg', 'rating', 3, 1, '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(73, 4, '12345', 'rating', 4, 1, '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(77, 17, '1', 'rating', 1, 1, '2026-12-08 13:02:41', '2026-12-08 13:02:41'),
(78, 17, '2', 'rating', 2, 1, '2026-12-08 13:02:41', '2026-12-08 13:02:41'),
(79, 17, '3', 'rating', 3, 1, '2026-12-08 13:02:41', '2026-12-08 13:02:41'),
(80, 19, '1', 'rating', 1, 1, '2026-12-08 18:38:04', '2026-12-08 18:38:04'),
(81, 19, '2', 'rating', 2, 1, '2026-12-08 18:38:04', '2026-12-08 18:38:04'),
(82, 19, '3', 'rating', 3, 1, '2026-12-08 18:38:04', '2026-12-08 18:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `survey_targets`
--

CREATE TABLE `survey_targets` (
  `id` bigint UNSIGNED NOT NULL,
  `survey_id` bigint UNSIGNED NOT NULL,
  `category` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_targets`
--

INSERT INTO `survey_targets` (`id`, `survey_id`, `category`, `created_at`, `updated_at`) VALUES
(54, 1, 'mahasiswa', '2026-12-06 12:34:49', '2026-12-06 12:34:49'),
(63, 4, 'mahasiswa', '2026-12-08 04:22:30', '2026-12-08 04:22:30'),
(65, 17, 'mahasiswa', '2026-12-08 13:02:41', '2026-12-08 13:02:41'),
(66, 19, 'mahasiswa', '2026-12-08 18:38:04', '2026-12-08 18:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `survey_templates`
--

CREATE TABLE `survey_templates` (
  `id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `no_deadline` tinyint(1) NOT NULL DEFAULT '0',
  `allow_image_feedback` tinyint(1) NOT NULL DEFAULT '1',
  `feedback_prompt` text COLLATE utf8mb4_unicode_ci,
  `template_type` enum('system','custom') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `is_public` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `source_survey_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_templates`
--

INSERT INTO `survey_templates` (`id`, `admin_id`, `name`, `description`, `start_date`, `end_date`, `no_deadline`, `allow_image_feedback`, `feedback_prompt`, `template_type`, `is_public`, `created_at`, `updated_at`, `source_survey_id`) VALUES
(1, 3, 'tester 2', NULL, NULL, NULL, 1, 1, 'Silakan sampaikan kritik dan saran Anda.', 'custom', 0, '2026-11-29 04:07:56', '2026-12-01 08:23:43', 4),
(10, 3, 'Smart Conveyor Monitoring', NULL, NULL, NULL, 0, 1, NULL, 'custom', 1, '2026-12-02 09:57:17', '2026-12-02 09:57:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survey_template_elements`
--

CREATE TABLE `survey_template_elements` (
  `id` bigint UNSIGNED NOT NULL,
  `template_id` bigint UNSIGNED NOT NULL,
  `element_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_number` int UNSIGNED NOT NULL DEFAULT '1',
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `survey_template_questions`
--

CREATE TABLE `survey_template_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `template_id` bigint UNSIGNED NOT NULL,
  `question_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_type` enum('rating','text') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rating',
  `order_number` int UNSIGNED NOT NULL DEFAULT '1',
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_template_questions`
--

INSERT INTO `survey_template_questions` (`id`, `template_id`, `question_text`, `question_type`, `order_number`, `is_required`, `created_at`, `updated_at`) VALUES
(3, 1, 'blallala', 'rating', 1, 1, '2026-12-01 08:23:43', '2026-12-01 08:23:43'),
(4, 1, 'wkwkwkwk', 'rating', 2, 1, '2026-12-01 08:23:43', '2026-12-01 08:23:43'),
(5, 1, 'abcdefg', 'rating', 3, 1, '2026-12-01 08:23:43', '2026-12-01 08:23:43'),
(6, 10, '', 'rating', 1, 1, '2026-12-02 09:57:17', '2026-12-02 09:57:17'),
(7, 10, '', 'rating', 2, 1, '2026-12-02 09:57:17', '2026-12-02 09:57:17'),
(8, 10, '', 'rating', 3, 1, '2026-12-02 09:57:17', '2026-12-02 09:57:17');

-- --------------------------------------------------------

--
-- Table structure for table `survey_template_targets`
--

CREATE TABLE `survey_template_targets` (
  `id` bigint UNSIGNED NOT NULL,
  `template_id` bigint UNSIGNED NOT NULL,
  `category` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survey_template_targets`
--

INSERT INTO `survey_template_targets` (`id`, `template_id`, `category`, `created_at`, `updated_at`) VALUES
(1, 1, 'mahasiswa', '2026-12-01 08:23:43', '2026-12-01 08:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'UPT TIK', '2026-12-08 16:03:09', '2026-12-08 16:03:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'responden',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `google_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `status`, `unit_id`) VALUES
(3, 'Admin UNSADA', 'admin@unsada.ac.id', NULL, NULL, '$2y$12$BvTnJVoBomgnSgVlZsS9Ve9x3C5dIjO/GaErCALfB88haV89aVynO', 'o1M7Tc9AfGhrfWaAPR8fy4wpJRk8uayb556L4tuHrB3AAlSOhOacZmnURJen', '2026-11-01 10:54:14', '2026-12-08 20:20:35', 'admin', NULL, NULL),
(7, 'Muhamad Rama Prasetyo', 'mramaprasetyo2@gmail.com', '117538873446832053474', NULL, '$2y$12$kywm4kFSUCPRk1ABfvxwFO/18v6VNtDRw58Kaz1kvS1w.gip3tODq', NULL, '2026-12-05 10:03:35', '2026-12-05 10:03:35', 'responden', 'mahasiswa', NULL),
(8, 'Enrico', 'Enrico@gmail.com', NULL, NULL, '$2y$12$JD4ErVlceJmmnfavwcWqQOska8eNYaq8.jt98w4sA34DUi4LXrADK', 'aahzoAb0Lso1TsTdlkJJ0t1xqHZNCvjAfvdEx5psvapMJ15P4ouLZuSDkCKR', '2026-12-08 16:22:06', '2026-12-08 16:22:06', 'admin_unit', NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `answers_response_id_foreign` (`response_id`),
  ADD KEY `answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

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
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `responses_survey_id_foreign` (`survey_id`),
  ADD KEY `responses_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `surveys`
--
ALTER TABLE `surveys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surveys_admin_id_foreign` (`admin_id`),
  ADD KEY `surveys_unit_id_foreign` (`unit_id`);

--
-- Indexes for table `survey_elements`
--
ALTER TABLE `survey_elements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `survey_elements_survey_id_foreign` (`survey_id`);

--
-- Indexes for table `survey_questions`
--
ALTER TABLE `survey_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `survey_questions_survey_id_foreign` (`survey_id`);

--
-- Indexes for table `survey_targets`
--
ALTER TABLE `survey_targets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `survey_targets_survey_id_category_unique` (`survey_id`,`category`);

--
-- Indexes for table `survey_templates`
--
ALTER TABLE `survey_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `survey_templates_source_survey_id_unique` (`source_survey_id`),
  ADD KEY `survey_templates_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `survey_template_elements`
--
ALTER TABLE `survey_template_elements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `survey_template_elements_template_id_foreign` (`template_id`);

--
-- Indexes for table `survey_template_questions`
--
ALTER TABLE `survey_template_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `survey_template_questions_template_id_foreign` (`template_id`);

--
-- Indexes for table `survey_template_targets`
--
ALTER TABLE `survey_template_targets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `survey_template_targets_template_id_category_unique` (`template_id`,`category`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `units_name_unique` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`),
  ADD UNIQUE KEY `users_unit_id_unique` (`unit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `surveys`
--
ALTER TABLE `surveys`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `survey_elements`
--
ALTER TABLE `survey_elements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `survey_questions`
--
ALTER TABLE `survey_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `survey_targets`
--
ALTER TABLE `survey_targets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `survey_templates`
--
ALTER TABLE `survey_templates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `survey_template_elements`
--
ALTER TABLE `survey_template_elements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `survey_template_questions`
--
ALTER TABLE `survey_template_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `survey_template_targets`
--
ALTER TABLE `survey_template_targets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `survey_questions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `answers_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `responses`
--
ALTER TABLE `responses`
  ADD CONSTRAINT `responses_survey_id_foreign` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `responses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `surveys`
--
ALTER TABLE `surveys`
  ADD CONSTRAINT `surveys_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `surveys_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `survey_elements`
--
ALTER TABLE `survey_elements`
  ADD CONSTRAINT `survey_elements_survey_id_foreign` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `survey_questions`
--
ALTER TABLE `survey_questions`
  ADD CONSTRAINT `survey_questions_survey_id_foreign` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `survey_targets`
--
ALTER TABLE `survey_targets`
  ADD CONSTRAINT `survey_targets_survey_id_foreign` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `survey_templates`
--
ALTER TABLE `survey_templates`
  ADD CONSTRAINT `survey_templates_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `survey_templates_source_survey_id_foreign` FOREIGN KEY (`source_survey_id`) REFERENCES `surveys` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `survey_template_elements`
--
ALTER TABLE `survey_template_elements`
  ADD CONSTRAINT `survey_template_elements_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `survey_templates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `survey_template_questions`
--
ALTER TABLE `survey_template_questions`
  ADD CONSTRAINT `survey_template_questions_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `survey_templates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `survey_template_targets`
--
ALTER TABLE `survey_template_targets`
  ADD CONSTRAINT `survey_template_targets_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `survey_templates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
