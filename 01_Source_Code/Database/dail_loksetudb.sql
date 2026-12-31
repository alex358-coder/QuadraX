-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2026 at 01:40 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dail_loksetudb`
--

-- --------------------------------------------------------

--
-- Table structure for table `citizens`
--

CREATE TABLE `citizens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `email` varchar(160) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `password_plain` varchar(255) DEFAULT NULL,
  `google_uid` varchar(160) DEFAULT NULL,
  `auth_provider` enum('mobile','email','google') NOT NULL DEFAULT 'mobile',
  `profile_image` varchar(500) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `village` varchar(120) DEFAULT NULL,
  `taluka` varchar(120) DEFAULT NULL,
  `district` varchar(120) DEFAULT NULL,
  `state` varchar(120) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `preferred_language` enum('en','hi','mr') NOT NULL DEFAULT 'en',
  `account_status` enum('active','suspended','deleted') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `citizens`
--

INSERT INTO `citizens` (`id`, `full_name`, `mobile_number`, `email`, `password_hash`, `password_plain`, `google_uid`, `auth_provider`, `profile_image`, `address`, `village`, `taluka`, `district`, `state`, `pincode`, `date_of_birth`, `preferred_language`, `account_status`, `created_at`, `updated_at`) VALUES
(1, 'Prashik', '9022095897', 'prashikbhusawale86@gmail.com', NULL, '123456', NULL, 'mobile', 'https://dailydesknews.online/loksetuappbackendbyprashik/uploads/profile_images/citizen_1_c324f3f557d55c77.png', 'test', NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-23 07:27:49', '2026-12-26 12:05:05'),
(2, 'Vaishnavi', '9404459700', 'vaishmahurkar@gmail.com', NULL, '4444', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-26 12:50:16', '2026-12-26 12:50:16'),
(3, 'test', '9022095888', 'prashikbhisawale866863@gmail.com', NULL, '123456', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-26 17:56:56', '2026-12-26 17:56:56'),
(4, 'Rekha Tryambak Swami', '7620354416', 'swamirekha383@gmail.com', NULL, '9975', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-28 02:45:25', '2026-12-28 02:45:25'),
(5, 'Shravani Sakharkar', '8262089018', 'shravanisakharkar2007@gmail.com', NULL, 'priti', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-28 06:06:47', '2026-12-28 06:06:47'),
(6, 'Vaishnavi', '7448075536', 'abc@gmail.com', NULL, '1234', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-28 17:45:26', '2026-12-28 17:45:26'),
(7, 'Simrann', '9999999999', 'simranaqsa32@gmail.com', NULL, 'Simrann', NULL, 'mobile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', 'active', '2026-12-30 05:58:55', '2026-12-30 05:58:55');

-- --------------------------------------------------------

--
-- Table structure for table `citizen_fcm_tokens`
--

CREATE TABLE `citizen_fcm_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `citizen_id` bigint(20) UNSIGNED NOT NULL,
  `fcm_token` varchar(512) NOT NULL,
  `device_id` varchar(160) DEFAULT NULL,
  `platform` enum('android','ios','web') NOT NULL DEFAULT 'android',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_used_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `citizen_fcm_tokens`
--

INSERT INTO `citizen_fcm_tokens` (`id`, `citizen_id`, `fcm_token`, `device_id`, `platform`, `is_active`, `last_used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'duiw4D8rSaeLnLPg4NfWep:APA91bHXHN8XzI2kjluclN_O0QR1qDzE00i2nnfX4JvGH6AGCn4-gsvfTA3RHPo4hRVSHr-BdHIiP8r0Yzd0cARqiQn3NL-jEWfhrGiLo29rjqXdrszzW2A', 'OPPO CPH2705', 'android', 1, '2026-12-23 13:54:55', '2026-12-23 13:54:55', '2026-12-23 13:54:55'),
(2, 1, 'e3TauN0KShSlqOY47yxLDm:APA91bFWlLw6oe656-xIMExzhNeLdM79qeqxt-pP4y2w7WjwBRV-L7DITl9qCvJ2aqka53zGRVWk-wqB-CI7tGCyTSbdQb9uy9ZaLm_7eMSPY88tYYcYhzw', 'OPPO CPH2705', 'android', 1, '2026-12-26 10:37:00', '2026-12-26 10:36:59', '2026-12-26 10:37:00'),
(4, 1, 'cdmQzlYuQvSAJkkV0LXQ7U:APA91bGSe6rtBd9tS40aVCjuNfBND4ngZSMSyAKOCFeqtSqELPSQe6rj3wDGGoSGjnpwiJBoFBwUBDNd4AZZ-TkgVjKEIuy3apdqPK4LLQJ2wlLxfV6SYsM', 'vivo V2534', 'android', 1, '2026-12-26 12:19:39', '2026-12-26 12:19:39', '2026-12-26 12:19:39'),
(6, 2, 'cuIWCmNARrCV2FCmKDcoC_:APA91bHrZhdf9C9PzITTDfRuXBbOgTDJDUfv1Zeb-SEW3jRTv0qbAYDgkti5IdDpyJWcbMqzwxRP8z9HP2eHg_y14FGmkkS6nlWX5t2UOjnz-m8s9XXBSU8', 'samsung SM-A166P', 'android', 1, '2026-12-26 12:50:17', '2026-12-26 12:50:16', '2026-12-26 12:50:17'),
(8, 1, 'eXaslZnlQUuDujf6RVhC-i:APA91bHKYrnIX18vA2Ei25sQJNVN0-ORlwWgyU3YrzWh5TPI78tyHfomRaVbVY1qogI9f5p9OORQQRfi6BsbTd1pT6SoK__4mzCO0ygTxthHO5wCKtCj3y4', 'Xiaomi 2311DRN14I', 'android', 1, '2026-12-26 13:18:49', '2026-12-26 13:18:47', '2026-12-26 13:18:49'),
(10, 1, 'dzIxD36fQ1CD4v-EpQ5ALM:APA91bHg4w7GLz_cyP0S6s08bJqg7Eo58KYuJk0FvxDciY3v0E3CUWTy5dqebW3IP_JNPFyZ1VBm2fYYqVF_xZefx_xPX7QmVe1pKwgPna5ct_zvM6dL0Cc', 'OPPO CPH2705', 'android', 1, '2026-12-26 14:44:31', '2026-12-26 14:44:30', '2026-12-26 14:44:31'),
(12, 1, 'ex5bf0YpR7acYLOMTCIqsS:APA91bG9MIWED-0qVDUrDHTkzWND5Uzs2Q7sO15MNk9QI2zOZStQM6qWVr7_JF0-_tVMaxSGWFk8cMMhMVpAwESUWYP1hOPj5-YFUGb171t3wcPs5lsSM0A', 'OPPO CPH2705', 'android', 1, '2026-12-26 17:35:45', '2026-12-26 17:35:45', '2026-12-26 17:35:45'),
(14, 1, 'c3iBDYOUSzGi1PkCAoI92s:APA91bEo2kFUG6LUH24wMLNOUjNq5l6IYFnZmVsv9IA1cV7vSsXF2jJaTUk2RANknufNbXmJUJg2YX9wLd3D3SMU5zUb5PJi7s2f6Gtx6XXPgggGZg6ipoA', 'OPPO CPH2705', 'android', 1, '2026-12-27 14:17:01', '2026-12-27 14:17:01', '2026-12-27 14:17:01'),
(16, 4, 'dxkssNuJSD-TmEN7UH-xC8:APA91bF1h4J3Wa7JIP9PKtZOJCeV7VyaLGMCFsGV_M1sIUMpPyLemef3jOe3CxuY3kOgkLL52wrbsqPS-5wxURzHafJTTlt9v6HH4gIaNeaTrTw9MRMrqEY', 'samsung SM-A176B', 'android', 1, '2026-12-28 02:45:26', '2026-12-28 02:45:25', '2026-12-28 02:45:26'),
(18, 5, 'dBp_wjy3RkmK_2iSfdau8r:APA91bFKynyOYrL-tH1qi4jVQFm8pB6ZpZHhJ8Q9raNAjR-GS8j_Q7muKDB9vG2FhvehT17mp9iIPLpYInxEXzftkjXhD2bBII2NRS74BYorKahlACU9G7I', 'samsung SM-A042F', 'android', 1, '2026-12-28 06:06:47', '2026-12-28 06:06:47', '2026-12-28 06:06:47'),
(19, 2, 'cMJQtQLjR-6g4N3eSgZtLu:APA91bFJRk4UruIiUnPpoOgr2H55OCrlsuLj7hrO8GBIcCzGR6qQX66goOfxpXHSpiDkXgpeG47XelAqPLyPzpaB87-JENizm5G1LMENHvSLdpZzxMO4vr4', 'samsung SM-A166P', 'android', 1, '2026-12-28 17:42:29', '2026-12-28 17:42:29', '2026-12-28 17:42:29'),
(20, 1, 'ds0GE074SUWQYTQD8ZeSty:APA91bFMHHvWFL25F2doP0RWBO7LUDrX_b4q_StjzmmAzsBc2uL9Zgue1oTJ_SE_WYskWIbScLwmuqyW7kb6D1SUCaHVIcN5zWQY83uQdjoBAC8w_UQpq_k', 'OPPO CPH2705', 'android', 1, '2026-12-30 05:00:16', '2026-12-30 05:00:15', '2026-12-30 05:00:16'),
(22, 1, 'elVxvhutTouofgmzOLGR_Q:APA91bEK2kyOJd7EjgdQgKNcHu0AzZQDwuGy1RLZGipcSh2xhj1Zj2sKQel2p3ZQJ9frg7zgRVJmO5k7gc2vZMBu_e8QWWNj7sqMFeMtn4-rm5XWJhq9pLo', 'OPPO CPH2705', 'android', 1, '2026-12-30 05:57:46', '2026-12-30 05:57:45', '2026-12-30 05:57:46'),
(24, 7, 'dyZ27UXOS5ObYffNCIQfiG:APA91bGLc1GVqNifx1lSBNV-yyJI2rJJQqmWQTnbmIxlZMw9vyKJpX0yYE5cB_LwmJXiU5BhhQ-4o_58ycH03enNezIA7gC3hPJYq_G0LjJ2cE4MlXFa9nU', 'vivo V2246', 'android', 1, '2026-12-30 05:58:56', '2026-12-30 05:58:56', '2026-12-30 05:58:56'),
(26, 5, 'ds556vIcQXOGlh6X60CJZM:APA91bGLkfaJ6Y9_AH5mPSjoPXuyqQ7aIwvTal-PZjxyg1UN1-AXFylI2WaKTt3RkdefvCWqZXkLy-GqsGiuWGRAZMxPUHggHfgHaRgFv8cnw_Fsy3yH24k', 'samsung SM-A042F', 'android', 1, '2026-12-30 06:05:42', '2026-12-30 06:05:42', '2026-12-30 06:05:42'),
(27, 2, 'dq3Nm8qgRvifoa08W1wS1l:APA91bGrPeIJZUqFxJvrdjsT1Qz6vJuchPnztQVfWchXMKGOil0Tr96N4s3-6QgjGSQkkThhukMHoyKzePrNCa_6yaegR8pHQwNbg7XYbt6dVHDhwejySqE', 'samsung SM-A166P', 'android', 1, '2026-12-30 06:09:02', '2026-12-30 06:09:02', '2026-12-30 06:09:02'),
(28, 1, 'cD5IXSzVQziI3reFz-1-AI:APA91bHcK80WzriqVK9V3papkf8Wn9l55vr_N7ftZB0aoR57b0jsxtw-yt3TS7n2EvzYQhHqBP6klEprLTUlU5sG9QFqaihoWJQjZPFpTG7Eo3U1KwWAhWc', 'OPPO CPH2705', 'android', 1, '2026-12-30 15:31:41', '2026-12-30 15:31:40', '2026-12-30 15:31:41'),
(30, 1, 'c79_Wgm0Rei10RspfvcfLC:APA91bF8nhqS5Wa9aKh4V7eCZm-6k3bExliBHtVmctkxYBow-P357QBM5q_qA5g-2p6M7hm-yzWL3633RGGp1EDhQGgp8kIgMhkeN33MDJmlYjVfMI6YJuE', 'OPPO CPH2705', 'android', 1, '2026-12-30 18:53:10', '2026-12-30 18:53:10', '2026-12-30 18:53:10');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_number` varchar(32) NOT NULL,
  `citizen_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description_original` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `ai_used` tinyint(1) NOT NULL DEFAULT 0,
  `ai_original_language` varchar(8) DEFAULT NULL,
  `ai_formatted_description` text DEFAULT NULL,
  `ai_summary` varchar(500) DEFAULT NULL,
  `ai_priority` enum('low','medium','high','urgent') DEFAULT NULL,
  `ai_suggested_category_id` int(10) UNSIGNED DEFAULT NULL,
  `ai_suggested_department_id` int(10) UNSIGNED DEFAULT NULL,
  `ai_confidence` decimal(5,4) DEFAULT NULL,
  `ai_raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ai_raw_response`)),
  `needs_officer_review` tinyint(1) NOT NULL DEFAULT 0,
  `reviewed_by_officer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `fingerprint` varchar(128) DEFAULT NULL,
  `assigned_officer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_text` varchar(500) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('registered','under_review','assigned','resolved','resolved_pending_confirmation','escalated','strict_action_issued','closed') NOT NULL DEFAULT 'registered',
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolved_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_number`, `citizen_id`, `title`, `description_original`, `description_en`, `ai_used`, `ai_original_language`, `ai_formatted_description`, `ai_summary`, `ai_priority`, `ai_suggested_category_id`, `ai_suggested_department_id`, `ai_confidence`, `ai_raw_response`, `needs_officer_review`, `reviewed_by_officer_id`, `reviewed_at`, `category_id`, `department_id`, `fingerprint`, `assigned_officer_id`, `location_text`, `latitude`, `longitude`, `status`, `priority`, `created_at`, `updated_at`, `resolved_at`) VALUES
(1, 'LKS2026122300001', 1, 'From last two days in my area there is no watter supply nanded waghala near bala', 'From last two days in my area there is no watter supply nanded waghala near balaji mandir', 'From last two days in my area there is no watter supply nanded waghala near balaji mandir', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 07:36:04', '2026-12-23 07:36:04', NULL),
(2, 'LKS2026122300002', 1, 'No water supply for two days in Nanded Waghala', 'In my area from last two days there is no watter supply nanded waghala near Hanuman mandir', 'There has been no water supply in my area in Nanded Waghala, near Hanuman Mandir, for the last two days. Residents are facing severe difficulties due to this disruption. Kindly restore the water supply at the earliest.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-23 07:40:33', '2026-12-26 07:22:49', '2026-12-25 14:56:00'),
(3, 'LKS2026122300003', 1, 'Unclear complaint submission', 'Fjfkkfnfnfnfnfnfmfmf\ns', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with details of the problem, location, and any relevant information.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 07:50:58', '2026-12-23 07:50:58', NULL),
(4, 'LKS2026122300004', 1, 'Unintelligible complaint received', 'Tdfhpcpxogxizkjfzirzi', 'The complaint submitted contains no readable or meaningful information, making it impossible to identify the issue or the service affected.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 08:09:29', '2026-12-23 08:09:29', NULL),
(5, 'LKS2026122300005', 1, 'Unintelligible complaint received', 'Xhmhdkgdkdsgstktsj', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with clear details of the problem, location, and any relevant information.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 08:10:58', '2026-12-23 08:10:58', NULL),
(6, 'LKS2026122300006', 1, 'Unintelligible complaint text', 'FC vtvtvyvrxevmyvtvtvh', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please provide a clear description of the problem, including location and details.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 08:12:54', '2026-12-23 08:12:54', NULL),
(7, 'LKS2026122300007', 1, 'Broken road in Vajirabad, Nanded near SP office', 'The road is broken in nanded vajirabad near sp office fix this issue', 'The road in Vajirabad, Nanded, near the SP office is broken and requires immediate repair. This damaged road condition is causing inconvenience and poses a safety risk to commuters. Kindly inspect the site and take necessary action to fix the road at the earliest.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 13:55:50', '2026-12-23 13:55:50', NULL),
(8, 'LKS2026122300008', 1, 'Unclear Complaint', 'Iggiigigivivivivivibi', 'The complaint text is unclear and cannot be interpreted.', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'registered', 'medium', '2026-12-23 14:37:30', '2026-12-23 14:37:30', NULL),
(9, 'LKS2026122400001', 1, 'पानी आपूर्ति नहीं नांदेड वाघाळा', 'Mazya area mdhe 2 divs zal pani nhiye nanded waghala near Hanuman mandir', 'माझ्या भागात दोन दिवसांपासून पाणी पुरवठा बंद आहे. नांदेड वाघाळा येथे हनुमान मंदिराजवळ पाणी येत नाही.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'नांदेड वाघाळा, हनुमान मंदिराजवळ', NULL, NULL, 'closed', 'medium', '2026-12-24 16:18:43', '2026-12-26 08:21:52', '2026-12-26 08:21:52'),
(10, 'LKS2026122500001', 1, 'नांदेड वाघाळा भागात पाणी पुरवठा बंद', '2 divsa pasun mazya area mdhe pani yet nhiye nanded waghala fix this issue', 'गेल्या दोन दिवसांपासून माझ्या भागात पाणी येत नाही. कृपया ही समस्या त्वरित सोडवा.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'नांदेड वाघाळा', NULL, NULL, 'escalated', 'medium', '2026-12-25 15:01:28', '2026-12-26 07:22:47', '2026-12-25 15:02:27'),
(11, 'LKS2026122500002', 1, 'पानी आपूर्ति बंद होने की शिकायत', '2 divsa pasun mazya area mdhe pani yet nhiye nanded waghala fix this issue', 'माझ्या भागात दोन दिवसांपासून पाणी येत नाही. कृपया ही समस्या लवकर सोडवा.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'नांदेड वाघाळा', NULL, NULL, 'closed', 'medium', '2026-12-25 15:06:01', '2026-12-26 07:12:38', '2026-12-25 15:06:53'),
(12, 'LKS2026122500003', 1, 'नांदेड वजीराबाद में पानी की कमी', 'From last two days there is no watter i n my area nanded vajirabad near sp office', 'पिछले दो दिनों से नांदेड वजीराबाद, एसपी ऑफिस के पास पानी की आपूर्ति नहीं हो रही है।', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'नांदेड वजीराबाद, एसपी ऑफिस के पास', NULL, NULL, 'assigned', 'medium', '2026-12-25 15:46:27', '2026-12-25 15:46:27', NULL),
(13, 'LKS2026122600001', 1, 'Unclear Complaint', 'Rhrgeggrhrhrncndfjjddhhhd', 'The complaint text is unclear and cannot be interpreted.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-26 08:41:31', '2026-12-26 08:42:32', '2026-12-26 08:42:32'),
(14, 'LKS2026122600002', 1, 'No water supply in Vajirabad area', 'Magchya 2 divsa pasun mazya area mdhe pani yet nhi aahe.  Nanded vajirabad near Hanuman mandir', 'No water supply in my area for the past 2 days. Vajirabad near Hanuman Mandir, Nanded.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'Vajirabad near Hanuman Mandir, Nanded', NULL, NULL, 'escalated', 'medium', '2026-12-26 08:43:27', '2026-12-26 08:44:01', '2026-12-26 08:43:56'),
(15, 'LKS2026122600003', 1, 'Test complaint', 'ही फक्त एक टेस्ट तक्रार आहे', 'ही फक्त एक टेस्ट तक्रार आहे.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-26 11:27:30', '2026-12-26 11:29:20', '2026-12-26 11:29:20'),
(16, 'LKS2026122600004', 2, 'Water issue in my area', 'I have some water issue in my area', 'There is a water issue in my area. Please look into it.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, NULL, NULL, NULL, 'escalated', 'medium', '2026-12-26 12:52:14', '2026-12-26 13:07:02', '2026-12-26 13:06:12'),
(17, 'LKS2026122600005', 1, 'Water Supply Problem', 'Water problem', 'Citizen reports a water problem in the area.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, NULL, NULL, NULL, 'escalated', 'medium', '2026-12-26 13:19:37', '2026-12-29 19:26:53', '2026-12-29 17:41:11'),
(18, 'LKS2026122600006', 1, 'Unclear Complaint Text', 'Gvyvyvh jbuhbhbh hbyby', 'The complaint text is unclear and contains no identifiable issue or request.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-26 16:09:13', '2026-12-26 16:09:13', NULL),
(19, 'LKS2026122600007', 1, 'Unclear Complaint', 'Yhyhhybybybubhbhbhbhbhbhbhb', 'The complaint text is unclear and contains no identifiable issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-26 16:44:12', '2026-12-26 16:44:12', NULL),
(20, 'LKS2026122600008', 1, 'Unclear Complaint', 'Vtvttvtvvtvtvtvtvtvtvtvtvtv', 'The complaint text is unclear and contains no identifiable issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-26 17:01:47', '2026-12-26 17:01:47', NULL),
(21, 'LKS2026122600009', 1, 'Test Complaint for System Testing', 'This is the test complaint for only testing', 'This is a test complaint submitted only for testing purposes.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-26 17:36:20', '2026-12-26 17:37:38', '2026-12-26 17:37:38'),
(22, 'LKS2026122600010', 3, 'Unclear Complaint Received', 'ZgmgsnFFjfJFjfFjfjf', 'The complaint text is unclear and contains no identifiable grievance details.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-26 17:57:34', '2026-12-26 17:58:07', '2026-12-26 17:58:07'),
(23, 'LKS2026122700001', 1, 'Unclear Complaint', 'Jtjfjfjfjfjfjfjdj', 'The complaint text is unclear and contains no identifiable issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-27 14:20:36', '2026-12-27 14:20:36', NULL),
(24, 'LKS2026122700002', 1, 'Unclear Complaint', 'Dbdbdbdbdjdjdjdj', 'The complaint text is unclear and contains no identifiable issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-27 14:39:54', '2026-12-27 14:39:54', NULL),
(25, 'LKS2026122700003', 1, 'Unclear Complaint', 'Dbdbdbdbdjdjdjdj', 'The complaint text is unclear and contains no identifiable issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-27 14:41:14', '2026-12-27 14:41:14', NULL),
(26, 'LKS2026122700004', 1, 'No water supply in Vajirabad area', '2 divsa psun mazya area mdhe pani nhi  nanded vajirabad', 'No water supply for the past 2 days in my area, Vajirabad, Nanded.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'Vajirabad, Nanded', NULL, NULL, 'closed', 'medium', '2026-12-27 14:47:23', '2026-12-27 14:49:10', '2026-12-27 14:49:10'),
(27, 'LKS2026122800001', 1, 'Unclear Complaint', 'Jfjfjfjfjfjfjfff', 'The complaint text is unclear and cannot be interpreted.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-28 09:01:57', '2026-12-28 09:01:57', NULL),
(28, 'LKS2026122800002', 1, 'No water supply in Nanded Waghala', 'From last 2 day\'s there is no water supply in my area nanded waghala', 'There has been no water supply in my area for the last two days.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'Nanded Waghala', NULL, NULL, 'closed', 'medium', '2026-12-28 09:03:41', '2026-12-28 09:04:12', '2026-12-28 09:04:12'),
(29, 'LKS2026122800003', 1, 'गावात पाण्याची तीव्र टंचाई', 'आमच्या गावामध्ये पाण्याचा खूप टंचाई आहे सध्या कोरडा दुष्काळ पडला त्यामुळे पाणी पिण्या सुद्धा नाही उपलब्ध', 'आमच्या गावात पाण्याची खूप टंचाई आहे. कोरडा दुष्काळ पडल्यामुळे पिण्याचे पाणीही उपलब्ध नाही.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, NULL, NULL, NULL, 'closed', 'medium', '2026-12-28 13:34:42', '2026-12-28 13:35:49', '2026-12-28 13:35:49'),
(30, 'LKS2026122800004', 6, 'Unclear Complaint Received', 'Ghhdhdjr8cj', 'The complaint text is unclear and contains no identifiable grievance details.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-28 17:56:07', '2026-12-28 17:56:07', NULL),
(31, 'LKS2026122900001', 5, 'Water supply issue in Bhaskar chauk', 'Water supply issue in Bhaskar chauk', 'Water supply issue in Bhaskar chauk', 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 0, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-29 08:22:59', '2026-12-29 08:22:59', NULL),
(32, 'LKS2026122900002', 1, 'Unclear Complaint Received', 'Cjckvkvkvkbbkvvk', 'The complaint text is unclear and cannot be interpreted.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-29 17:44:34', '2026-12-29 17:44:34', NULL),
(33, 'LKS2026123000001', 1, 'No water supply in Vajirabad area', 'From last two days there is no watter supply in my area near vajirabad', 'There has been no water supply in my area near Vajirabad for the last two days.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'Vajirabad', NULL, NULL, 'closed', 'medium', '2026-12-29 19:25:49', '2026-12-29 19:26:41', '2026-12-29 19:26:41'),
(34, 'LKS2026123000002', 5, 'Electricity supply not provided in Ravi Nagar', 'Electricity supply not provided at Ravi nagar,nanded', 'Electricity supply has not been provided at Ravi Nagar, Nanded. Residents are facing inconvenience due to the outage.', 0, NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, 0, NULL, NULL, 3, 3, NULL, NULL, 'Ravi Nagar, Nanded', NULL, NULL, 'resolved', 'medium', '2026-12-30 02:26:07', '2026-12-30 04:55:28', '2026-12-30 04:55:28'),
(35, 'LKS2026123000003', 1, 'Unclear Complaint Received', 'Hhf ch ggg', 'The complaint text is unclear and does not describe a specific issue.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-30 04:54:23', '2026-12-30 04:54:23', NULL),
(36, 'LKS2026123000004', 1, 'Unclear Complaint', 'Sfjfznzgmstldy', 'The complaint text is unclear and cannot be interpreted.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-30 05:00:31', '2026-12-30 05:00:31', NULL),
(37, 'LKS2026123000005', 5, 'Unclear Complaint Received', 'Fusubsbs', 'The complaint text is unclear and contains no identifiable grievance details.', 0, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 0, NULL, NULL, 9, 9, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-30 05:06:29', '2026-12-30 05:06:29', NULL),
(38, 'LKS2026123000006', 5, 'Road damage in Vajirabad, Nanded', 'Road damage in our area vajirabad,nanded', 'Road damage reported in Vajirabad, Nanded. The road surface is damaged and needs repair.', 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 0, NULL, NULL, 1, 1, NULL, NULL, 'Vajirabad, Nanded', NULL, NULL, 'assigned', 'medium', '2026-12-30 08:08:05', '2026-12-30 08:08:05', NULL),
(39, 'LKS2026123000007', 2, 'Water Supply Complaint', 'Water', 'Citizen has reported an issue related to water supply.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, NULL, NULL, NULL, 'escalated', 'medium', '2026-12-30 08:58:58', '2026-12-30 09:02:17', '2026-12-30 09:01:57'),
(40, 'LKS2026123000008', 2, 'Water Pothole Complaint', 'Water pothole', 'A water-filled pothole is present on the road, causing inconvenience.', 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 0, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, 'assigned', 'medium', '2026-12-30 18:20:00', '2026-12-30 18:20:00', NULL),
(41, 'LKS2026123100001', 2, 'No water supply in Vishnupuri Nanded', 'No water supply in Vishnupuri Nanded.', 'No water supply in Vishnupuri, Nanded. Residents are facing a complete water shortage.', 0, NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, 0, NULL, NULL, 2, 2, NULL, NULL, 'Vishnupuri, Nanded', NULL, NULL, 'assigned', 'medium', '2026-12-31 01:30:24', '2026-12-31 01:30:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_ai_previews`
--

CREATE TABLE `complaint_ai_previews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `citizen_id` bigint(20) UNSIGNED NOT NULL,
  `preview_token` char(36) NOT NULL,
  `raw_input` text NOT NULL,
  `input_language` varchar(8) NOT NULL,
  `ai_title` varchar(200) DEFAULT NULL,
  `ai_description_formatted` text DEFAULT NULL,
  `ai_description_en` text DEFAULT NULL,
  `ai_summary` varchar(500) DEFAULT NULL,
  `ai_priority` enum('low','medium','high','urgent') DEFAULT NULL,
  `ai_category_id` int(10) UNSIGNED DEFAULT NULL,
  `ai_department_id` int(10) UNSIGNED DEFAULT NULL,
  `ai_category_code` varchar(60) DEFAULT NULL,
  `ai_confidence` decimal(5,4) DEFAULT NULL,
  `needs_officer_review` tinyint(1) NOT NULL DEFAULT 0,
  `ai_raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ai_raw_response`)),
  `ai_status` enum('success','fallback','error') NOT NULL DEFAULT 'success',
  `is_consumed` tinyint(1) NOT NULL DEFAULT 0,
  `consumed_complaint_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_ai_previews`
--

INSERT INTO `complaint_ai_previews` (`id`, `citizen_id`, `preview_token`, `raw_input`, `input_language`, `ai_title`, `ai_description_formatted`, `ai_description_en`, `ai_summary`, `ai_priority`, `ai_category_id`, `ai_department_id`, `ai_category_code`, `ai_confidence`, `needs_officer_review`, `ai_raw_response`, `ai_status`, `is_consumed`, `consumed_complaint_id`, `created_at`, `expires_at`) VALUES
(1, 1, '38be719b-9203-45e0-a88a-71638c299942', 'Test complaint', 'en', 'Test complaint', 'Test complaint', 'Test complaint', 'Test complaint', 'low', 9, 9, 'OTHER', 0.3000, 1, '{\"title\":\"Test complaint\",\"description_formatted\":\"Test complaint\",\"description_en\":\"Test complaint\",\"language\":\"en\",\"summary\":\"Test complaint\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.3}', 'success', 0, NULL, '2026-12-23 07:39:07', '2026-12-23 13:39:07'),
(2, 1, '464109a0-92e5-466d-a6ce-87d134be9fb8', 'In my area from last two days there is no watter supply nanded waghala near Hanuman mandir', 'en', 'No water supply for two days in Nanded Waghala', 'There has been no water supply in my area in Nanded Waghala, near Hanuman Mandir, for the last two days. Residents are facing severe difficulties due to this disruption. Kindly restore the water supply at the earliest.', 'There has been no water supply in my area in Nanded Waghala, near Hanuman Mandir, for the last two days. Residents are facing severe difficulties due to this disruption. Kindly restore the water supply at the earliest.', 'No water supply in Nanded Waghala near Hanuman Mandir for the past two days, causing hardship to residents.', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply for two days in Nanded Waghala\",\"description_formatted\":\"There has been no water supply in my area in Nanded Waghala, near Hanuman Mandir, for the last two days. Residents are facing severe difficulties due to this disruption. Kindly restore the water supply at the earliest.\",\"description_en\":\"There has been no water supply in my area in Nanded Waghala, near Hanuman Mandir, for the last two days. Residents are facing severe difficulties due to this disruption. Kindly restore the water supply at the earliest.\",\"language\":\"en\",\"summary\":\"No water supply in Nanded Waghala near Hanuman Mandir for the past two days, causing hardship to residents.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-23 07:39:59', '2026-12-23 13:39:59'),
(3, 1, 'c8428fe2-b27a-44a0-8589-9def844b0b9a', 'Fjfkkfnfnfnfnfnfmfmf\ns', 'en', 'Unclear complaint submission', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with details of the problem, location, and any relevant information.', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with details of the problem, location, and any relevant information.', 'The complaint text is unclear and cannot be identified; please resubmit with proper details.', 'low', 9, 9, 'OTHER', 0.3000, 1, '{\"title\":\"Unclear complaint submission\",\"description_formatted\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with details of the problem, location, and any relevant information.\",\"description_en\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with details of the problem, location, and any relevant information.\",\"language\":\"en\",\"summary\":\"The complaint text is unclear and cannot be identified; please resubmit with proper details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.3}', 'success', 0, NULL, '2026-12-23 07:50:55', '2026-12-23 13:50:55'),
(4, 1, '10a56bb2-e920-4e13-9a52-9730d298cf90', 'Tdfhpcpxogxizkjfzirzi', 'en', 'Unintelligible complaint received', 'The complaint submitted contains no readable or meaningful information, making it impossible to identify the issue or the service affected.', 'The complaint submitted contains no readable or meaningful information, making it impossible to identify the issue or the service affected.', 'The complaint text is unreadable and cannot be classified; please resubmit with clear details.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unintelligible complaint received\",\"description_formatted\":\"The complaint submitted contains no readable or meaningful information, making it impossible to identify the issue or the service affected.\",\"description_en\":\"The complaint submitted contains no readable or meaningful information, making it impossible to identify the issue or the service affected.\",\"language\":\"en\",\"summary\":\"The complaint text is unreadable and cannot be classified; please resubmit with clear details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-23 08:09:21', '2026-12-23 14:09:21'),
(5, 1, '0ad021c9-62b0-4fde-bd9b-fdc75198ab45', 'Xhmhdkgdkdsgstktsj', 'en', 'Unintelligible complaint received', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with clear details of the problem, location, and any relevant information.', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with clear details of the problem, location, and any relevant information.', 'The submitted complaint text is illegible and cannot be classified; please resubmit with clear details.', 'low', 9, 9, 'OTHER', 0.3000, 1, '{\"title\":\"Unintelligible complaint received\",\"description_formatted\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with clear details of the problem, location, and any relevant information.\",\"description_en\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please resubmit with clear details of the problem, location, and any relevant information.\",\"language\":\"en\",\"summary\":\"The submitted complaint text is illegible and cannot be classified; please resubmit with clear details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.3}', 'success', 0, NULL, '2026-12-23 08:10:54', '2026-12-23 14:10:54'),
(6, 1, '267a3c37-5b65-4f11-a69e-fe8567589df8', 'FC vtvtvyvrxevmyvtvtvh', 'en', 'Unintelligible complaint text', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please provide a clear description of the problem, including location and details.', 'The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please provide a clear description of the problem, including location and details.', 'The complaint text is illegible and cannot be classified; please resubmit with clear details.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unintelligible complaint text\",\"description_formatted\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please provide a clear description of the problem, including location and details.\",\"description_en\":\"The complaint text submitted is not legible or meaningful, so the issue cannot be identified. Please provide a clear description of the problem, including location and details.\",\"language\":\"en\",\"summary\":\"The complaint text is illegible and cannot be classified; please resubmit with clear details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-23 08:12:50', '2026-12-23 14:12:50'),
(7, 1, '81c06732-cfd4-4287-b911-c3db6bb1a074', 'The road is broken in nanded vajirabad near sp office fix this issue', 'en', 'Broken road in Vajirabad, Nanded near SP office', 'The road in Vajirabad, Nanded, near the SP office is broken and requires immediate repair. This damaged road condition is causing inconvenience and poses a safety risk to commuters. Kindly inspect the site and take necessary action to fix the road at the earliest.', 'The road in Vajirabad, Nanded, near the SP office is broken and requires immediate repair. This damaged road condition is causing inconvenience and poses a safety risk to commuters. Kindly inspect the site and take necessary action to fix the road at the earliest.', 'The road in Vajirabad, Nanded near the SP office is broken and needs urgent repair.', 'high', 1, 1, 'ROAD_POTHOLES', 0.9500, 0, '{\"title\":\"Broken road in Vajirabad, Nanded near SP office\",\"description_formatted\":\"The road in Vajirabad, Nanded, near the SP office is broken and requires immediate repair. This damaged road condition is causing inconvenience and poses a safety risk to commuters. Kindly inspect the site and take necessary action to fix the road at the earliest.\",\"description_en\":\"The road in Vajirabad, Nanded, near the SP office is broken and requires immediate repair. This damaged road condition is causing inconvenience and poses a safety risk to commuters. Kindly inspect the site and take necessary action to fix the road at the earliest.\",\"language\":\"en\",\"summary\":\"The road in Vajirabad, Nanded near the SP office is broken and needs urgent repair.\",\"category_code\":\"ROAD_POTHOLES\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-23 13:55:37', '2026-12-23 19:55:37'),
(8, 1, 'ab6a152e-9a45-4a36-a249-81f0bebf8a55', 'Iggiigigivivivivivibi', 'en', 'Unclear Complaint', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Unclear complaint text', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint text\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-23 14:32:36', '2026-12-23 20:32:36'),
(9, 1, '9298ca36-5def-4f08-91ea-f856691ff88c', 'Huhhkbbkbko', 'en', 'Unclear Complaint', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Unclear complaint text', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint text\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-24 07:40:11', '2026-12-24 13:40:11'),
(10, 1, '42181c5c-c394-4d7d-91b5-1de0584a87df', 'Mazya area mdhe 2 divs zal pani nhiye nanded waghala near Hanuman mandir', 'hi', 'पानी आपूर्ति नहीं नांदेड वाघाळा', 'माझ्या भागात दोन दिवसांपासून पाणी पुरवठा बंद आहे. नांदेड वाघाळा येथे हनुमान मंदिराजवळ पाणी येत नाही.', 'Water supply has been stopped in my area for two days. No water is coming near Hanuman Mandir at Nanded Waghala.', 'दोन दिवसांपासून पाणी पुरवठा बंद, हनुमान मंदिराजवळ नांदेड वाघाळा', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"पानी आपूर्ति नहीं नांदेड वाघाळा\",\"description_formatted\":\"माझ्या भागात दोन दिवसांपासून पाणी पुरवठा बंद आहे. नांदेड वाघाळा येथे हनुमान मंदिराजवळ पाणी येत नाही.\",\"description_en\":\"Water supply has been stopped in my area for two days. No water is coming near Hanuman Mandir at Nanded Waghala.\",\"location\":\"नांदेड वाघाळा, हनुमान मंदिराजवळ\",\"language\":\"mr\",\"summary\":\"दोन दिवसांपासून पाणी पुरवठा बंद, हनुमान मंदिराजवळ नांदेड वाघाळा\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-24 16:18:29', '2026-12-24 22:18:29'),
(11, 1, '0562f55f-ae56-4cb2-acb3-fed57fd1aa88', '2 divsa pasun mazya area mdhe pani yet nhiye nanded waghala fix this issue', 'hi', 'नांदेड वाघाळा भागात पाणी पुरवठा बंद', 'गेल्या दोन दिवसांपासून माझ्या भागात पाणी येत नाही. कृपया ही समस्या त्वरित सोडवा.', 'No water supply in my area for the past two days. Please resolve this issue urgently.', 'दोन दिवसांपासून भागात पाणी पुरवठा बंद आहे.', 'high', 2, 2, 'WATER_SUPPLY', 0.9000, 0, '{\"title\":\"नांदेड वाघाळा भागात पाणी पुरवठा बंद\",\"description_formatted\":\"गेल्या दोन दिवसांपासून माझ्या भागात पाणी येत नाही. कृपया ही समस्या त्वरित सोडवा.\",\"description_en\":\"No water supply in my area for the past two days. Please resolve this issue urgently.\",\"location\":\"नांदेड वाघाळा\",\"language\":\"mr\",\"summary\":\"दोन दिवसांपासून भागात पाणी पुरवठा बंद आहे.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.9}', 'success', 0, NULL, '2026-12-25 15:01:25', '2026-12-25 21:01:25'),
(12, 1, 'f6d23999-2f76-4744-89d9-a0afdb86b37e', '2 divsa pasun mazya area mdhe pani yet nhiye nanded waghala fix this issue', 'hi', 'पानी आपूर्ति बंद होने की शिकायत', 'माझ्या भागात दोन दिवसांपासून पाणी येत नाही. कृपया ही समस्या लवकर सोडवा.', 'No water supply in my area for the past two days. Please resolve this issue soon.', 'दोन दिवसांपासून भागात पाणी येत नाही.', 'high', 2, 2, 'WATER_SUPPLY', 0.9000, 0, '{\"title\":\"पानी आपूर्ति बंद होने की शिकायत\",\"description_formatted\":\"माझ्या भागात दोन दिवसांपासून पाणी येत नाही. कृपया ही समस्या लवकर सोडवा.\",\"description_en\":\"No water supply in my area for the past two days. Please resolve this issue soon.\",\"location\":\"नांदेड वाघाळा\",\"language\":\"mr\",\"summary\":\"दोन दिवसांपासून भागात पाणी येत नाही.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.9}', 'success', 0, NULL, '2026-12-25 15:05:59', '2026-12-25 21:05:59'),
(13, 1, '94a8c5ab-1fc1-4890-9c85-71d7e008bd21', 'From last two days there is no watter i n my area nanded vajirabad near sp office', 'hi', 'नांदेड वजीराबाद में पानी की कमी', 'पिछले दो दिनों से नांदेड वजीराबाद, एसपी ऑफिस के पास पानी की आपूर्ति नहीं हो रही है।', 'For the last two days there has been no water supply in Nanded Vajirabad near the SP office.', 'दो दिनों से नांदेड वजीराबाद में पानी नहीं आ रहा है।', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"नांदेड वजीराबाद में पानी की कमी\",\"description_formatted\":\"पिछले दो दिनों से नांदेड वजीराबाद, एसपी ऑफिस के पास पानी की आपूर्ति नहीं हो रही है।\",\"description_en\":\"For the last two days there has been no water supply in Nanded Vajirabad near the SP office.\",\"location\":\"नांदेड वजीराबाद, एसपी ऑफिस के पास\",\"language\":\"hi\",\"summary\":\"दो दिनों से नांदेड वजीराबाद में पानी नहीं आ रहा है।\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-25 15:46:15', '2026-12-25 21:46:15'),
(14, 1, '7e95d2d2-f4a5-451e-89d5-d86d7f269c63', 'Rhrgeggrhrhrncndfjjddhhhd', 'en', 'Unclear Complaint', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Unclear complaint text', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint text\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-26 08:41:29', '2026-12-26 14:41:29'),
(15, 1, '3ef689c7-10ce-41e2-89f2-e6409ce2536c', 'Magchya 2 divsa pasun mazya area mdhe pani yet nhi aahe.  Nanded vajirabad near Hanuman mandir', 'en', 'No water supply in Vajirabad area', 'No water supply in my area for the past 2 days. Vajirabad near Hanuman Mandir, Nanded.', 'No water supply in my area for the past 2 days. Vajirabad near Hanuman Mandir, Nanded.', 'No water supply for 2 days in Vajirabad, Nanded', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply in Vajirabad area\",\"description_formatted\":\"No water supply in my area for the past 2 days. Vajirabad near Hanuman Mandir, Nanded.\",\"description_en\":\"No water supply in my area for the past 2 days. Vajirabad near Hanuman Mandir, Nanded.\",\"location\":\"Vajirabad near Hanuman Mandir, Nanded\",\"language\":\"mr\",\"summary\":\"No water supply for 2 days in Vajirabad, Nanded\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-26 08:43:24', '2026-12-26 14:43:24'),
(16, 1, '4c3441e7-9f8f-4833-851b-dff747c468d5', 'ही फक्त एक टेस्ट तक्रार आहे', 'en', 'Test complaint', 'ही फक्त एक टेस्ट तक्रार आहे.', 'This is just a test complaint.', 'ही फक्त एक टेस्ट तक्रार आहे', 'low', 9, 9, 'OTHER', 0.5000, 1, '{\"title\":\"Test complaint\",\"description_formatted\":\"ही फक्त एक टेस्ट तक्रार आहे.\",\"description_en\":\"This is just a test complaint.\",\"location\":\"\",\"language\":\"mr\",\"summary\":\"ही फक्त एक टेस्ट तक्रार आहे\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.5}', 'success', 0, NULL, '2026-12-26 11:27:24', '2026-12-26 17:27:24'),
(17, 2, '671d2c0b-4f50-46e1-92bd-718bfa7b6315', 'I have some water issue in my area', 'en', 'Water issue in my area', 'There is a water issue in my area. Please look into it.', 'There is a water issue in my area. Please look into it.', 'Water issue reported in my area', 'medium', 2, 2, 'WATER_SUPPLY', 0.6000, 1, '{\"title\":\"Water issue in my area\",\"description_formatted\":\"There is a water issue in my area. Please look into it.\",\"description_en\":\"There is a water issue in my area. Please look into it.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Water issue reported in my area\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"medium\",\"confidence\":0.6}', 'success', 0, NULL, '2026-12-26 12:51:46', '2026-12-26 18:51:46'),
(18, 1, '19802f7f-fc5e-4224-944f-2aa7a81cc2de', 'Water problem', 'en', 'Water Supply Problem', 'Citizen reports a water problem in the area.', 'Citizen reports a water problem in the area.', 'Citizen reports a water problem.', 'medium', 2, 2, 'WATER_SUPPLY', 0.6000, 1, '{\"title\":\"Water Supply Problem\",\"description_formatted\":\"Citizen reports a water problem in the area.\",\"description_en\":\"Citizen reports a water problem in the area.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Citizen reports a water problem.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"medium\",\"confidence\":0.6}', 'success', 0, NULL, '2026-12-26 13:19:20', '2026-12-26 19:19:20'),
(19, 1, '2c01057f-8a1d-4841-8cc1-c802bd59c4bb', 'Gvyvyvh jbuhbhbh hbyby', 'en', 'Unclear Complaint Text', 'The complaint text is unclear and contains no identifiable issue or request.', 'The complaint text is unclear and contains no identifiable issue or request.', 'Complaint text is unclear and cannot be interpreted.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Text\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue or request.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue or request.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and cannot be interpreted.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-26 16:08:49', '2026-12-26 22:08:49'),
(20, 1, '96cc37ac-aac0-4ed8-ad8e-b2530db00c53', 'Yhyhhybybybubhbhbhbhbhbhbhb', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Unclear complaint with no identifiable issue.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no identifiable issue.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-26 16:44:10', '2026-12-26 22:44:10'),
(21, 1, 'ca263e2b-7f5e-49f5-87c4-c5031f8460b6', 'Vtvttvtvvtvtvtvtvtvtvtvtvtv', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Unclear complaint with no identifiable issue.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no identifiable issue.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-26 17:01:45', '2026-12-26 23:01:45'),
(22, 1, '6e891267-db74-4583-99f6-61e5f059d2c3', 'This is the test complaint for only testing', 'en', 'Test Complaint for System Testing', 'This is a test complaint submitted only for testing purposes.', 'This is a test complaint submitted only for testing purposes.', 'Test complaint for testing only.', 'low', 9, 9, 'OTHER', 0.3000, 1, '{\"title\":\"Test Complaint for System Testing\",\"description_formatted\":\"This is a test complaint submitted only for testing purposes.\",\"description_en\":\"This is a test complaint submitted only for testing purposes.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Test complaint for testing only.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.3}', 'success', 0, NULL, '2026-12-26 17:36:16', '2026-12-26 23:36:16'),
(23, 3, '9e1a15cd-6f03-4fc5-9817-bb143a2daa1f', 'ZgmgsnFFjfJFjfFjfjf', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and contains no identifiable grievance details.', 'The complaint text is unclear and contains no identifiable grievance details.', 'Complaint text unclear; no grievance details provided.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"description_en\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text unclear; no grievance details provided.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-26 17:57:33', '2026-12-26 23:57:33'),
(24, 1, 'aa11cf39-70ac-4e5a-8b25-fd3c51bc5ae9', 'Jtjfjfjfjfjfjfjdj', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Unclear complaint with no identifiable issue.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no identifiable issue.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-27 14:20:34', '2026-12-27 20:20:34'),
(25, 1, 'ad90f732-0098-4b6f-8e60-b9386aa24ef6', 'Dbdbdbdbdjdjdjdj', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Unclear complaint with no identifiable issue.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no identifiable issue.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-27 14:39:52', '2026-12-27 20:39:52'),
(26, 1, 'e5029bc6-398e-435b-adb5-4e18424c4c98', 'Dbdbdbdbdjdjdjdj', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Unclear complaint with no identifiable issue.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no identifiable issue.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-27 14:41:12', '2026-12-27 20:41:12'),
(27, 1, '29d7e2c9-0ca6-49ed-bc42-fa4a580f2b11', '2 divsa psun mazya area mdhe pani nhi  nanded vajirabad', 'en', 'No water supply in Vajirabad area', 'No water supply for the past 2 days in my area, Vajirabad, Nanded.', 'No water supply for the past 2 days in my area, Vajirabad, Nanded.', 'No water supply for 2 days in Vajirabad, Nanded.', 'high', 2, 2, 'WATER_SUPPLY', 0.9000, 0, '{\"title\":\"No water supply in Vajirabad area\",\"description_formatted\":\"No water supply for the past 2 days in my area, Vajirabad, Nanded.\",\"description_en\":\"No water supply for the past 2 days in my area, Vajirabad, Nanded.\",\"location\":\"Vajirabad, Nanded\",\"language\":\"en\",\"summary\":\"No water supply for 2 days in Vajirabad, Nanded.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.9}', 'success', 0, NULL, '2026-12-27 14:47:21', '2026-12-27 20:47:21'),
(28, 1, '860d9a00-4582-4232-8b73-dd26cbe17c1f', '2 divsa psun mazya area mdhe pani nhi  nanded vajirabad', 'en', 'No water supply in Vajirabad area', 'No water supply in my area for the past two days in Nanded Vajirabad.', 'No water supply in my area for the past two days in Nanded Vajirabad.', 'No water supply for two days in Nanded Vajirabad area.', 'high', 2, 2, 'WATER_SUPPLY', 0.9000, 0, '{\"title\":\"No water supply in Vajirabad area\",\"description_formatted\":\"No water supply in my area for the past two days in Nanded Vajirabad.\",\"description_en\":\"No water supply in my area for the past two days in Nanded Vajirabad.\",\"location\":\"Nanded Vajirabad\",\"language\":\"en\",\"summary\":\"No water supply for two days in Nanded Vajirabad area.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.9}', 'success', 0, NULL, '2026-12-27 14:47:33', '2026-12-27 20:47:33'),
(29, 1, '407b53ea-af14-444e-aa1f-ad76313718f7', 'Jfjfjfjfjfjfjfff', 'en', 'Unclear Complaint', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Unclear complaint text', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint text\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-28 09:01:36', '2026-12-28 15:01:36'),
(30, 1, '858be8b4-92cc-48df-8e8e-8b0dad570f2d', 'From last 2 day\'s there is no water supply in my area nanded waghala', 'en', 'No water supply in Nanded Waghala', 'There has been no water supply in my area for the last two days.', 'There has been no water supply in my area for the last two days.', 'No water supply in Nanded Waghala for two days.', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply in Nanded Waghala\",\"description_formatted\":\"There has been no water supply in my area for the last two days.\",\"description_en\":\"There has been no water supply in my area for the last two days.\",\"location\":\"Nanded Waghala\",\"language\":\"en\",\"summary\":\"No water supply in Nanded Waghala for two days.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-28 09:03:36', '2026-12-28 15:03:36'),
(31, 1, 'e6051ecb-680c-402a-9361-b83ef9ab2f2c', 'आमच्या गावामध्ये पाण्याचा खूप टंचाई आहे सध्या कोरडा दुष्काळ पडला त्यामुळे पाणी पिण्या सुद्धा नाही उपलब्ध', 'en', 'गावात पाण्याची तीव्र टंचाई', 'आमच्या गावात पाण्याची खूप टंचाई आहे. कोरडा दुष्काळ पडल्यामुळे पिण्याचे पाणीही उपलब्ध नाही.', 'Our village faces severe water scarcity. Due to drought, even drinking water is not available.', 'गावात दुष्काळामुळे पिण्याच्या पाण्याचीही टंचाई', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"गावात पाण्याची तीव्र टंचाई\",\"description_formatted\":\"आमच्या गावात पाण्याची खूप टंचाई आहे. कोरडा दुष्काळ पडल्यामुळे पिण्याचे पाणीही उपलब्ध नाही.\",\"description_en\":\"Our village faces severe water scarcity. Due to drought, even drinking water is not available.\",\"location\":\"\",\"language\":\"mr\",\"summary\":\"गावात दुष्काळामुळे पिण्याच्या पाण्याचीही टंचाई\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-28 13:34:33', '2026-12-28 19:34:33'),
(32, 6, '180ec2c8-3fc1-4fb2-b0dc-c83afada94c4', 'Ghhdhdjr8cj', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and contains no identifiable grievance details.', 'The complaint text is unclear and contains no identifiable grievance details.', 'Complaint text unclear; no grievance details provided.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"description_en\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text unclear; no grievance details provided.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-28 17:52:52', '2026-12-28 23:52:52'),
(33, 5, 'dd09bf72-08af-49d1-98d0-ec369d2a7e85', 'Water supply issue in Bhaskar chauk', 'en', 'Water supply issue in Bhaskar chauk', 'Water supply issue in Bhaskar chauk', 'Water supply issue in Bhaskar chauk', 'Water supply issue in Bhaskar chauk', 'medium', 1, 1, 'ROAD_POTHOLES', NULL, 1, NULL, 'fallback', 0, NULL, '2026-12-29 08:22:19', '2026-12-29 14:22:19'),
(34, 6, '3a04fc51-6cb8-40c3-a29b-b5da8bc477a7', 'Ffghhjn', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Complaint text is unclear and uninterpretable.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and uninterpretable.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-29 10:25:03', '2026-12-29 16:25:03'),
(35, 1, '9e402c85-7b76-4efa-9369-9dd333f82692', 'Cjckvkvkvkbbkvvk', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Complaint text is unclear and unreadable.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and unreadable.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-29 17:44:29', '2026-12-29 23:44:29'),
(36, 6, 'ffdb4b00-248f-484f-a429-5e2f711a62c3', 'Mere Ghar Mein paaaanii Nahin a raha hai', 'en', 'No water supply at home', 'Water is not coming to my house. Please resolve the water supply issue.', 'Water is not coming to my house. Please resolve the water supply issue.', 'No water supply at home', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply at home\",\"description_formatted\":\"Water is not coming to my house. Please resolve the water supply issue.\",\"description_en\":\"Water is not coming to my house. Please resolve the water supply issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"No water supply at home\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-29 18:05:52', '2026-12-30 00:05:52'),
(37, 6, '447cf390-5a31-4c21-a8bf-b56eac0e01fe', 'Mere Ghar Mein paaaanii Nahin a raha hai', 'en', 'No water supply at home', 'Water is not coming to my house. Please resolve the water supply issue.', 'Water is not coming to my house. Please resolve the water supply issue.', 'No water supply at home', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply at home\",\"description_formatted\":\"Water is not coming to my house. Please resolve the water supply issue.\",\"description_en\":\"Water is not coming to my house. Please resolve the water supply issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"No water supply at home\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-29 18:13:22', '2026-12-30 00:13:22'),
(38, 1, '0031c7c2-e979-4a36-bf0d-54b24622e6f3', 'From last two days there is no watter supply in my area near vajirabad', 'en', 'No water supply in Vajirabad area', 'There has been no water supply in my area near Vajirabad for the last two days.', 'There has been no water supply in my area near Vajirabad for the last two days.', 'No water supply in Vajirabad area for two days.', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply in Vajirabad area\",\"description_formatted\":\"There has been no water supply in my area near Vajirabad for the last two days.\",\"description_en\":\"There has been no water supply in my area near Vajirabad for the last two days.\",\"location\":\"Vajirabad\",\"language\":\"en\",\"summary\":\"No water supply in Vajirabad area for two days.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-29 19:25:36', '2026-12-30 01:25:36'),
(39, 5, '5dd313ce-c8cb-408b-a05f-1acfbe9dcac3', 'Water supply is not provided at the anand nagar, nanded', 'en', 'No water supply in Anand Nagar', 'Water supply is not being provided in Anand Nagar, Nanded. Residents are facing difficulties due to the lack of water.', 'Water supply is not being provided in Anand Nagar, Nanded. Residents are facing difficulties due to the lack of water.', 'No water supply in Anand Nagar, Nanded', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply in Anand Nagar\",\"description_formatted\":\"Water supply is not being provided in Anand Nagar, Nanded. Residents are facing difficulties due to the lack of water.\",\"description_en\":\"Water supply is not being provided in Anand Nagar, Nanded. Residents are facing difficulties due to the lack of water.\",\"location\":\"Anand Nagar, Nanded\",\"language\":\"en\",\"summary\":\"No water supply in Anand Nagar, Nanded\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-30 01:06:12', '2026-12-30 07:06:12'),
(40, 5, 'c49adb44-0cbb-4d29-a593-a73b4e16be32', 'Electricity supply not provided at Ravi nagar,nanded', 'en', 'Electricity supply not provided in Ravi Nagar', 'Electricity supply has not been provided at Ravi Nagar, Nanded. Residents are facing inconvenience due to the outage.', 'Electricity supply has not been provided at Ravi Nagar, Nanded. Residents are facing inconvenience due to the outage.', 'No electricity supply at Ravi Nagar, Nanded.', 'medium', 3, 3, 'ELECTRICITY', 0.9500, 0, '{\"title\":\"Electricity supply not provided in Ravi Nagar\",\"description_formatted\":\"Electricity supply has not been provided at Ravi Nagar, Nanded. Residents are facing inconvenience due to the outage.\",\"description_en\":\"Electricity supply has not been provided at Ravi Nagar, Nanded. Residents are facing inconvenience due to the outage.\",\"location\":\"Ravi Nagar, Nanded\",\"language\":\"en\",\"summary\":\"No electricity supply at Ravi Nagar, Nanded.\",\"category_code\":\"ELECTRICITY\",\"priority\":\"medium\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-30 02:25:10', '2026-12-30 08:25:10'),
(41, 1, 'e9381e37-7f10-472e-8d8a-749a557b4fd0', 'Hhf ch ggg', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and does not describe a specific issue.', 'The complaint text is unclear and does not describe a specific issue.', 'Unclear complaint with no specific issue described.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and does not describe a specific issue.\",\"description_en\":\"The complaint text is unclear and does not describe a specific issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Unclear complaint with no specific issue described.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-30 04:54:06', '2026-12-30 10:54:06'),
(42, 1, 'ad28d4f5-b47c-4721-a824-9ee159686820', 'Sfjfznzgmstldy', 'en', 'Unclear Complaint', 'The complaint text is unclear and cannot be interpreted.', 'The complaint text is unclear and cannot be interpreted.', 'Complaint text is unclear and unreadable.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and cannot be interpreted.\",\"description_en\":\"The complaint text is unclear and cannot be interpreted.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and unreadable.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-30 05:00:29', '2026-12-30 11:00:29'),
(43, 5, '00bbcade-932e-45c1-b59d-5267bf9a5779', 'Fusubsbs', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and contains no identifiable grievance details.', 'The complaint text is unclear and contains no identifiable grievance details.', 'Complaint text is unclear and lacks details.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"description_en\":\"The complaint text is unclear and contains no identifiable grievance details.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and lacks details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-30 05:05:49', '2026-12-30 11:05:49'),
(44, 5, '6b651e51-8320-41bd-a240-09790eafd0c7', 'Road damage in our area vajirabad,nanded', 'en', 'Road damage in Vajirabad, Nanded', 'Road damage reported in Vajirabad, Nanded. The road surface is damaged and needs repair.', 'Road damage reported in Vajirabad, Nanded. The road surface is damaged and needs repair.', 'Road damage reported in Vajirabad, Nanded', 'medium', 1, 1, 'ROAD_POTHOLES', 0.9000, 0, '{\"title\":\"Road damage in Vajirabad, Nanded\",\"description_formatted\":\"Road damage reported in Vajirabad, Nanded. The road surface is damaged and needs repair.\",\"description_en\":\"Road damage reported in Vajirabad, Nanded. The road surface is damaged and needs repair.\",\"location\":\"Vajirabad, Nanded\",\"language\":\"en\",\"summary\":\"Road damage reported in Vajirabad, Nanded\",\"category_code\":\"ROAD_POTHOLES\",\"priority\":\"medium\",\"confidence\":0.9}', 'success', 0, NULL, '2026-12-30 08:07:16', '2026-12-30 14:07:16'),
(45, 2, 'd0012f75-8fe7-406d-86e0-c8d09557c9a9', 'Hsjsks', 'en', 'Unclear Complaint Received', 'The complaint text is unclear and does not describe a specific issue.', 'The complaint text is unclear and does not describe a specific issue.', 'Complaint text is unclear and lacks details.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint Received\",\"description_formatted\":\"The complaint text is unclear and does not describe a specific issue.\",\"description_en\":\"The complaint text is unclear and does not describe a specific issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and lacks details.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-30 08:57:36', '2026-12-30 14:57:36'),
(46, 2, '4b83812d-7614-487c-938f-1df0809b370e', 'Hsjsks', 'en', 'Unclear Complaint', 'The complaint text is unclear and contains no identifiable issue.', 'The complaint text is unclear and contains no identifiable issue.', 'Complaint text is unclear and cannot be identified.', 'low', 9, 9, 'OTHER', 0.2000, 1, '{\"title\":\"Unclear Complaint\",\"description_formatted\":\"The complaint text is unclear and contains no identifiable issue.\",\"description_en\":\"The complaint text is unclear and contains no identifiable issue.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Complaint text is unclear and cannot be identified.\",\"category_code\":\"OTHER\",\"priority\":\"low\",\"confidence\":0.2}', 'success', 0, NULL, '2026-12-30 08:58:11', '2026-12-30 14:58:11'),
(47, 2, 'a39be56e-8ff6-4bba-8da5-d2322fb6986b', 'Water', 'en', 'Water Supply Complaint', 'Citizen has reported an issue related to water supply.', 'Citizen has reported an issue related to water supply.', 'Water supply issue reported', 'medium', 2, 2, 'WATER_SUPPLY', 0.6000, 1, '{\"title\":\"Water Supply Complaint\",\"description_formatted\":\"Citizen has reported an issue related to water supply.\",\"description_en\":\"Citizen has reported an issue related to water supply.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Water supply issue reported\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"medium\",\"confidence\":0.6}', 'success', 0, NULL, '2026-12-30 08:58:33', '2026-12-30 14:58:33'),
(48, 2, 'd3e25d10-3749-4d48-8a46-62fbb3f3b033', 'Water pothole', 'en', 'Water Pothole Complaint', 'A water-filled pothole is present on the road, causing inconvenience.', 'A water-filled pothole is present on the road, causing inconvenience.', 'Water-filled pothole on the road causing inconvenience.', 'medium', 1, 1, 'ROAD_POTHOLES', 0.7200, 0, '{\"title\":\"Water Pothole Complaint\",\"description_formatted\":\"A water-filled pothole is present on the road, causing inconvenience.\",\"description_en\":\"A water-filled pothole is present on the road, causing inconvenience.\",\"location\":\"\",\"language\":\"en\",\"summary\":\"Water-filled pothole on the road causing inconvenience.\",\"category_code\":\"ROAD_POTHOLES\",\"priority\":\"medium\",\"confidence\":0.72}', 'success', 0, NULL, '2026-12-30 18:08:41', '2026-12-31 00:08:41'),
(49, 2, 'd6773ded-8d34-40ed-a5f6-6090e4579ddc', 'No water supply in Vishnupuri Nanded.', 'en', 'No water supply in Vishnupuri Nanded', 'No water supply in Vishnupuri, Nanded. Residents are facing a complete water shortage.', 'No water supply in Vishnupuri, Nanded. Residents are facing a complete water shortage.', 'No water supply in Vishnupuri, Nanded.', 'high', 2, 2, 'WATER_SUPPLY', 0.9500, 0, '{\"title\":\"No water supply in Vishnupuri Nanded\",\"description_formatted\":\"No water supply in Vishnupuri, Nanded. Residents are facing a complete water shortage.\",\"description_en\":\"No water supply in Vishnupuri, Nanded. Residents are facing a complete water shortage.\",\"location\":\"Vishnupuri, Nanded\",\"language\":\"en\",\"summary\":\"No water supply in Vishnupuri, Nanded.\",\"category_code\":\"WATER_SUPPLY\",\"priority\":\"high\",\"confidence\":0.95}', 'success', 0, NULL, '2026-12-31 01:30:05', '2026-12-31 07:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_attachments`
--

CREATE TABLE `complaint_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `file_type` enum('image','video') NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_categories`
--

CREATE TABLE `complaint_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(60) NOT NULL,
  `name_en` varchar(160) NOT NULL,
  `name_hi` varchar(160) DEFAULT NULL,
  `name_mr` varchar(160) DEFAULT NULL,
  `icon_name` varchar(80) DEFAULT NULL,
  `default_department_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_categories`
--

INSERT INTO `complaint_categories` (`id`, `code`, `name_en`, `name_hi`, `name_mr`, `icon_name`, `default_department_id`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'ROAD_POTHOLES', 'Road and Potholes', 'सड़क और गड्ढे', 'रस्ते आणि खड्डे', 'ic_category_road', 1, 1, 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(2, 'WATER_SUPPLY', 'Water Supply', 'जल आपूर्ति', 'पाणी पुरवठा', 'ic_category_water', 2, 1, 2, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(3, 'ELECTRICITY', 'Electricity', 'बिजली', 'वीज', 'ic_category_electricity', 3, 1, 3, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(4, 'GARBAGE_SANITATION', 'Garbage and Sanitation', 'कचरा और स्वच्छता', 'कचरा आणि स्वच्छता', 'ic_category_garbage', 4, 1, 4, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(5, 'DRAINAGE', 'Drainage', 'जल निकासी', 'गटार', 'ic_category_drainage', 5, 1, 5, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(6, 'STREET_LIGHTS', 'Street Lights', 'स्ट्रीट लाइट', 'पथदिवे', 'ic_category_streetlight', 6, 1, 6, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(7, 'PUBLIC_HEALTH', 'Public Health', 'सार्वजनिक स्वास्थ्य', 'सार्वजनिक आरोग्य', 'ic_category_health', 7, 1, 7, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(8, 'GOVERNMENT_SERVICES', 'Government Services', 'सरकारी सेवाएं', 'सरकारी सेवा', 'ic_category_government', 8, 1, 8, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(9, 'OTHER', 'Other', 'अन्य', 'इतर', 'ic_category_other', 9, 1, 9, '2026-12-23 06:34:48', '2026-12-23 06:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_duplicates`
--

CREATE TABLE `complaint_duplicates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `original_complaint_id` bigint(20) UNSIGNED NOT NULL,
  `duplicate_citizen_id` bigint(20) UNSIGNED NOT NULL,
  `duplicate_title` varchar(255) DEFAULT NULL,
  `duplicate_description` text DEFAULT NULL,
  `duplicate_location_text` varchar(255) DEFAULT NULL,
  `similarity_score` decimal(5,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_status_history`
--

CREATE TABLE `complaint_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('registered','under_review','assigned','resolved','resolved_pending_confirmation','escalated','strict_action_issued','closed') NOT NULL DEFAULT 'registered',
  `remark` text DEFAULT NULL,
  `updated_by_type` enum('citizen','officer','system') NOT NULL DEFAULT 'system',
  `updated_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_status_history`
--

INSERT INTO `complaint_status_history` (`id`, `complaint_id`, `status`, `remark`, `updated_by_type`, `updated_by_id`, `created_at`) VALUES
(1, 1, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 07:36:04'),
(2, 2, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 07:40:33'),
(3, 3, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 07:50:58'),
(4, 4, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 08:09:29'),
(5, 5, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 08:10:58'),
(6, 6, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 08:12:54'),
(7, 7, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 13:55:50'),
(8, 8, 'registered', 'Complaint registered by citizen', 'citizen', 1, '2026-12-23 14:37:30'),
(9, 9, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-24 16:18:43'),
(10, 9, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-25 14:55:50'),
(11, 2, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-25 14:56:00'),
(12, 10, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-25 15:01:28'),
(13, 10, 'resolved', 'complaint is resolved', 'officer', 3, '2026-12-25 15:02:27'),
(14, 11, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-25 15:06:01'),
(15, 11, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-25 15:06:53'),
(16, 12, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-25 15:46:27'),
(17, 10, 'escalated', 'Citizen reported not resolved', 'citizen', 1, '2026-12-26 07:22:47'),
(18, 2, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-26 07:22:49'),
(19, 9, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-26 08:21:52'),
(20, 13, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 08:41:31'),
(21, 13, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-26 08:42:20'),
(22, 13, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-26 08:42:32'),
(23, 14, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 08:43:27'),
(24, 14, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-26 08:43:56'),
(25, 14, 'escalated', 'Citizen reported not resolved', 'citizen', 1, '2026-12-26 08:44:01'),
(26, 15, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 11:27:30'),
(27, 15, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-26 11:29:04'),
(28, 15, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-26 11:29:20'),
(29, 16, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 2, '2026-12-26 12:52:14'),
(30, 16, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-26 13:06:12'),
(31, 16, 'escalated', 'Citizen reported not resolved', 'citizen', 2, '2026-12-26 13:07:02'),
(32, 17, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 13:19:37'),
(33, 18, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 16:09:13'),
(34, 19, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 16:44:12'),
(35, 20, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 17:01:47'),
(36, 21, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-26 17:36:20'),
(37, 21, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-26 17:37:12'),
(38, 21, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-26 17:37:38'),
(39, 22, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 3, '2026-12-26 17:57:34'),
(40, 22, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-26 17:57:55'),
(41, 22, 'closed', 'Citizen confirmed resolution', 'citizen', 3, '2026-12-26 17:58:07'),
(42, 23, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-27 14:20:36'),
(43, 24, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-27 14:39:54'),
(44, 25, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-27 14:41:14'),
(45, 26, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-27 14:47:23'),
(46, 26, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-27 14:48:31'),
(47, 26, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-27 14:49:10'),
(48, 27, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-28 09:01:57'),
(49, 28, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-28 09:03:41'),
(50, 28, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-28 09:03:59'),
(51, 28, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-28 09:04:12'),
(52, 29, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-28 13:34:42'),
(53, 29, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-28 13:35:32'),
(54, 29, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-28 13:35:49'),
(55, 30, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 6, '2026-12-28 17:56:07'),
(56, 31, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 5, '2026-12-29 08:22:59'),
(57, 17, 'resolved', 'Action: resolved', 'officer', 3, '2026-12-29 17:41:11'),
(58, 32, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-29 17:44:34'),
(59, 33, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-29 19:25:49'),
(60, 33, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-29 19:26:19'),
(61, 33, 'closed', 'Citizen confirmed resolution', 'citizen', 1, '2026-12-29 19:26:41'),
(62, 17, 'escalated', 'Citizen reported not resolved', 'citizen', 1, '2026-12-29 19:26:53'),
(63, 34, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 5, '2026-12-30 02:26:07'),
(64, 35, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-30 04:54:23'),
(65, 34, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-30 04:55:28'),
(66, 36, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 1, '2026-12-30 05:00:31'),
(67, 37, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 5, '2026-12-30 05:06:29'),
(68, 38, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 5, '2026-12-30 08:08:05'),
(69, 39, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 2, '2026-12-30 08:58:58'),
(70, 39, 'resolved', 'Action: resolved', 'officer', 1, '2026-12-30 09:01:57'),
(71, 39, 'escalated', 'Citizen reported not resolved', 'citizen', 2, '2026-12-30 09:02:17'),
(72, 40, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 2, '2026-12-30 18:20:00'),
(73, 41, 'assigned', 'Complaint registered and auto-assigned to department', 'citizen', 2, '2026-12-31 01:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(40) NOT NULL,
  `name_en` varchar(160) NOT NULL,
  `name_hi` varchar(160) DEFAULT NULL,
  `name_mr` varchar(160) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `name_en`, `name_hi`, `name_mr`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PWD', 'Public Works Department', 'लोक निर्माण विभाग', 'सार्वजनिक बांधकाम विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(2, 'WATER', 'Water Supply Department', 'जल आपूर्ति विभाग', 'पाणी पुरवठा विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(3, 'ELEC', 'Electricity Department', 'विद्युत विभाग', 'वीज विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(4, 'SANIT', 'Sanitation Department', 'स्वच्छता विभाग', 'स्वच्छता विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(5, 'DRAIN', 'Drainage Department', 'जल निकासी विभाग', 'गटार विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(6, 'LIGHT', 'Street Light Department', 'स्ट्रीट लाइट विभाग', 'पथदिवे विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(7, 'HEALTH', 'Public Health Department', 'सार्वजनिक स्वास्थ्य विभाग', 'सार्वजनिक आरोग्य विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(8, 'GOVSERV', 'Government Services Department', 'सरकारी सेवा विभाग', 'सरकारी सेवा विभाग', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48'),
(9, 'OTHER', 'General Administration', 'सामान्य प्रशासन', 'सामान्य प्रशासन', 1, '2026-12-23 06:34:48', '2026-12-23 06:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_agent_logs`
--

CREATE TABLE `hackfusion_agent_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED DEFAULT NULL,
  `agent_name` varchar(64) NOT NULL,
  `status` enum('ok','error','skipped') NOT NULL,
  `duration_ms` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `error_message` varchar(1024) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_cases`
--

CREATE TABLE `hackfusion_cases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_ref` varchar(64) NOT NULL,
  `citizen_token` varchar(64) NOT NULL,
  `category_id` varchar(32) DEFAULT NULL,
  `taluka` varchar(128) DEFAULT NULL,
  `department_id` varchar(16) DEFAULT NULL,
  `version_id` varchar(16) NOT NULL,
  `submitted_at` datetime NOT NULL,
  `due_at` datetime DEFAULT NULL,
  `status` enum('new','needs_info','in_review','in_progress','resolved','closed','escalated','rejected') NOT NULL DEFAULT 'new',
  `priority` enum('low','normal','high','critical') NOT NULL DEFAULT 'normal',
  `answers_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers_json`)),
  `masked_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`masked_payload`)),
  `raw_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_payload`)),
  `current_escalation_level` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `next_escalation_at` datetime DEFAULT NULL,
  `last_escalation_trigger` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_case_history`
--

CREATE TABLE `hackfusion_case_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(64) NOT NULL,
  `from_status` varchar(32) DEFAULT NULL,
  `to_status` varchar(32) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `actor` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_categories`
--

CREATE TABLE `hackfusion_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` varchar(32) NOT NULL,
  `name` varchar(191) NOT NULL,
  `department_id` varchar(16) NOT NULL,
  `sla_days` int(10) UNSIGNED NOT NULL,
  `sensitive` tinyint(1) NOT NULL DEFAULT 0,
  `identity_hiding` tinyint(1) NOT NULL DEFAULT 0,
  `auto_resolution_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `require_review` tinyint(1) NOT NULL DEFAULT 0,
  `escalation_hours` varchar(32) DEFAULT NULL,
  `evidence_mode` varchar(32) DEFAULT NULL,
  `version_id` varchar(16) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_departments`
--

CREATE TABLE `hackfusion_departments` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` varchar(16) NOT NULL,
  `name` varchar(191) NOT NULL,
  `duty_officer_name` varchar(191) DEFAULT NULL,
  `duty_officer_contact` varchar(191) DEFAULT NULL,
  `webhook_url` varchar(512) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_escalations`
--

CREATE TABLE `hackfusion_escalations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `level` tinyint(3) UNSIGNED NOT NULL,
  `trigger_type` enum('dispute','deadline_missed') NOT NULL,
  `trigger_key` char(64) NOT NULL,
  `due_at` datetime DEFAULT NULL,
  `acted_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_fields`
--

CREATE TABLE `hackfusion_fields` (
  `id` int(10) UNSIGNED NOT NULL,
  `version_id` varchar(16) NOT NULL,
  `field_key` varchar(64) NOT NULL,
  `field_type` enum('text','integer','boolean','enum') NOT NULL,
  `min_value` int(11) DEFAULT NULL,
  `max_value` int(11) DEFAULT NULL,
  `enum_values` varchar(512) DEFAULT NULL,
  `applies_to_category` varchar(32) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_local_rules`
--

CREATE TABLE `hackfusion_local_rules` (
  `id` int(10) UNSIGNED NOT NULL,
  `version_id` varchar(16) NOT NULL,
  `category_id` varchar(32) NOT NULL,
  `taluka` varchar(128) NOT NULL,
  `department_id` varchar(16) NOT NULL,
  `sla_days` int(10) UNSIGNED NOT NULL,
  `require_review` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_policy_imports`
--

CREATE TABLE `hackfusion_policy_imports` (
  `id` int(10) UNSIGNED NOT NULL,
  `version_id` varchar(16) NOT NULL,
  `file_name` varchar(191) NOT NULL,
  `checksum_sha256` char(64) NOT NULL,
  `row_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('ok','failed') NOT NULL,
  `error_message` varchar(1024) DEFAULT NULL,
  `imported_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_policy_versions`
--

CREATE TABLE `hackfusion_policy_versions` (
  `id` int(10) UNSIGNED NOT NULL,
  `version_id` varchar(16) NOT NULL,
  `status` enum('staged','active','retired','failed') NOT NULL DEFAULT 'staged',
  `activated_at` datetime DEFAULT NULL,
  `retired_at` datetime DEFAULT NULL,
  `source_dir` varchar(255) NOT NULL,
  `checksum_sha256` char(64) DEFAULT NULL,
  `notes` varchar(512) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_workflow_logs`
--

CREATE TABLE `hackfusion_workflow_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED DEFAULT NULL,
  `workflow_name` varchar(64) NOT NULL,
  `step_name` varchar(64) NOT NULL,
  `status` enum('ok','error') NOT NULL,
  `detail` varchar(1024) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hackfusion_work_orders`
--

CREATE TABLE `hackfusion_work_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_ref` varchar(64) NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` varchar(16) NOT NULL,
  `duty_officer_name` varchar(191) DEFAULT NULL,
  `status` enum('open','in_progress','done','cancelled') NOT NULL DEFAULT 'open',
  `dedupe_key` char(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loksetu_policy_categories`
--

CREATE TABLE `loksetu_policy_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version_id` int(10) UNSIGNED NOT NULL,
  `category_id` varchar(30) NOT NULL,
  `category_name` varchar(200) NOT NULL,
  `department_id` varchar(30) NOT NULL,
  `sla_days` int(10) UNSIGNED NOT NULL,
  `sensitive` tinyint(1) NOT NULL DEFAULT 0,
  `identity_hiding` tinyint(1) NOT NULL DEFAULT 0,
  `auto_resolution_allowed` tinyint(1) NOT NULL DEFAULT 0,
  `required_fields` text DEFAULT NULL,
  `evidence_mode` varchar(50) DEFAULT NULL,
  `escalation_hours` varchar(30) NOT NULL DEFAULT '24|12',
  `raw_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_data`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loksetu_policy_departments`
--

CREATE TABLE `loksetu_policy_departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version_id` int(10) UNSIGNED NOT NULL,
  `department_id` varchar(30) NOT NULL,
  `department_name` varchar(200) NOT NULL,
  `duty_officer` varchar(150) DEFAULT NULL,
  `mock_webhook` varchar(500) DEFAULT NULL,
  `raw_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_data`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loksetu_policy_versions`
--

CREATE TABLE `loksetu_policy_versions` (
  `id` int(10) UNSIGNED NOT NULL,
  `version_code` varchar(20) NOT NULL,
  `version_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('draft','validated','active','archived') NOT NULL DEFAULT 'draft',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `snapshot_hash` char(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `activated_at` datetime DEFAULT NULL,
  `activated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `citizen_id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(60) NOT NULL DEFAULT 'general',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `language` enum('en','hi','mr') NOT NULL DEFAULT 'en',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `citizen_id`, `complaint_id`, `type`, `title`, `message`, `language`, `is_read`, `read_at`, `created_at`) VALUES
(1, 1, 1, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300001 has been registered successfully.', 'en', 0, NULL, '2026-12-23 07:36:04'),
(2, 1, 2, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300002 has been registered successfully.', 'en', 0, NULL, '2026-12-23 07:40:33'),
(3, 1, 3, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300003 has been registered successfully.', 'en', 0, NULL, '2026-12-23 07:50:58'),
(4, 1, 4, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300004 has been registered successfully.', 'en', 0, NULL, '2026-12-23 08:09:29'),
(5, 1, 5, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300005 has been registered successfully.', 'en', 0, NULL, '2026-12-23 08:10:58'),
(6, 1, 6, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300006 has been registered successfully.', 'en', 0, NULL, '2026-12-23 08:12:54'),
(7, 1, 7, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300007 has been registered successfully.', 'en', 0, NULL, '2026-12-23 13:55:50'),
(8, 1, 8, 'registered', 'Complaint Registered', 'Your complaint LKS2026122300008 has been registered successfully.', 'en', 0, NULL, '2026-12-23 14:37:30'),
(9, 1, 9, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122400001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-24 16:18:43'),
(10, 1, 9, 'feedback_request', 'Complaint LKS2026122400001', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-25 14:55:50'),
(11, 1, 2, 'feedback_request', 'Complaint LKS2026122300002', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-25 14:56:00'),
(12, 1, 10, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122500001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-25 15:01:28'),
(13, 1, 10, 'feedback_request', 'Complaint LKS2026122500001', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-25 15:02:27'),
(14, 1, 11, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122500002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-25 15:06:01'),
(15, 1, 11, 'feedback_request', 'Complaint LKS2026122500002', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-25 15:06:53'),
(16, 1, 12, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122500003 has been assigned to an officer.', 'en', 0, NULL, '2026-12-25 15:46:27'),
(17, 1, 13, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 08:41:31'),
(18, 1, 13, 'feedback_request', 'Complaint LKS2026122600001', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-26 08:42:20'),
(19, 1, 14, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 08:43:27'),
(20, 1, 14, 'feedback_request', 'Complaint LKS2026122600002', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-26 08:43:56'),
(21, 1, 15, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600003 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 11:27:30'),
(22, 1, 15, 'feedback_request', 'Complaint LKS2026122600003', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-26 11:29:04'),
(23, 2, 16, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600004 has been assigned to an officer.', 'en', 1, '2026-12-26 13:06:34', '2026-12-26 12:52:14'),
(24, 2, 16, 'feedback_request', 'Complaint LKS2026122600004', 'Your complaint was marked resolved. Please confirm.', 'en', 1, '2026-12-26 13:06:32', '2026-12-26 13:06:12'),
(25, 1, 17, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600005 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 13:19:37'),
(26, 1, 18, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600006 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 16:09:13'),
(27, 1, 19, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600007 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 16:44:12'),
(28, 1, 20, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600008 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 17:01:47'),
(29, 1, 21, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600009 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 17:36:20'),
(30, 1, 21, 'feedback_request', 'Complaint LKS2026122600009', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-26 17:37:12'),
(31, 3, 22, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122600010 has been assigned to an officer.', 'en', 0, NULL, '2026-12-26 17:57:34'),
(32, 3, 22, 'feedback_request', 'Complaint LKS2026122600010', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-26 17:57:55'),
(33, 1, 23, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122700001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-27 14:20:36'),
(34, 1, 24, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122700002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-27 14:39:54'),
(35, 1, 25, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122700003 has been assigned to an officer.', 'en', 0, NULL, '2026-12-27 14:41:14'),
(36, 1, 26, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122700004 has been assigned to an officer.', 'en', 0, NULL, '2026-12-27 14:47:23'),
(37, 1, 26, 'feedback_request', 'Complaint LKS2026122700004', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-27 14:48:31'),
(38, 1, 27, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122800001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-28 09:01:57'),
(39, 1, 28, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122800002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-28 09:03:41'),
(40, 1, 28, 'feedback_request', 'Complaint LKS2026122800002', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-28 09:03:59'),
(41, 1, 29, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122800003 has been assigned to an officer.', 'en', 0, NULL, '2026-12-28 13:34:42'),
(42, 1, 29, 'feedback_request', 'Complaint LKS2026122800003', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-28 13:35:32'),
(43, 6, 30, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122800004 has been assigned to an officer.', 'en', 1, '2026-12-29 10:43:55', '2026-12-28 17:56:07'),
(44, 5, 31, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122900001 has been assigned to an officer.', 'en', 1, '2026-12-29 08:23:49', '2026-12-29 08:22:59'),
(45, 1, 17, 'feedback_request', 'Complaint LKS2026122600005', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-29 17:41:11'),
(46, 1, 32, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026122900002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-29 17:44:34'),
(47, 1, 33, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-29 19:25:49'),
(48, 1, 33, 'feedback_request', 'Complaint LKS2026123000001', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-29 19:26:19'),
(49, 5, 34, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000002 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 02:26:07'),
(50, 1, 35, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000003 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 04:54:23'),
(51, 5, 34, 'feedback_request', 'Complaint LKS2026123000002', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-30 04:55:28'),
(52, 1, 36, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000004 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 05:00:31'),
(53, 5, 37, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000005 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 05:06:29'),
(54, 5, 38, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000006 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 08:08:05'),
(55, 2, 39, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000007 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 08:58:58'),
(56, 2, 39, 'feedback_request', 'Complaint LKS2026123000007', 'Your complaint was marked resolved. Please confirm.', 'en', 0, NULL, '2026-12-30 09:01:57'),
(57, 2, 40, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123000008 has been assigned to an officer.', 'en', 0, NULL, '2026-12-30 18:20:00'),
(58, 2, 41, 'assigned', 'Complaint Assigned', 'Your complaint LKS2026123100001 has been assigned to an officer.', 'en', 0, NULL, '2026-12-31 01:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(160) NOT NULL,
  `designation` varchar(160) DEFAULT NULL,
  `role` enum('department','head','admin') NOT NULL DEFAULT 'department',
  `can_override_department` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_officers` tinyint(1) NOT NULL DEFAULT 0,
  `mobile_number` varchar(15) NOT NULL,
  `email` varchar(160) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_plain` varchar(255) DEFAULT NULL,
  `district` varchar(120) DEFAULT NULL,
  `taluka` varchar(120) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`id`, `department_id`, `full_name`, `designation`, `role`, `can_override_department`, `can_manage_officers`, `mobile_number`, `email`, `password_hash`, `password_plain`, `district`, `taluka`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 9, 'Head Officer', 'Head of Grievance Redressal', 'head', 1, 1, '9022095897', 'headofficer@loksetu.com', 'x', 'officer@123', 'Nanded', 'Nanded', 1, '2026-12-31 01:02:07', '2026-12-24 05:51:02', '2026-12-31 01:02:07'),
(2, 1, 'Anil Sharma', 'Junior Engineer', 'department', 0, 0, '9022095898', 'anil.sharma@loksetu.com', 'x', 'dept@123', 'Nanded', 'Nanded', 1, '2026-12-25 07:37:50', '2026-12-24 05:51:40', '2026-12-25 07:37:50'),
(3, 2, 'Water Supply Department', 'Department Officer', 'department', 0, 0, '9000000002', 'water@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, '2026-12-30 02:39:53', '2026-12-24 16:15:41', '2026-12-30 02:39:53'),
(4, 3, 'Electricity Department', 'Department Officer', 'department', 0, 0, '9000000003', 'elec@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(5, 4, 'Sanitation Department', 'Department Officer', 'department', 0, 0, '9000000004', 'sanit@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(6, 5, 'Drainage Department', 'Department Officer', 'department', 0, 0, '9000000005', 'drain@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(7, 6, 'Street Light Department', 'Department Officer', 'department', 0, 0, '9000000006', 'light@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(8, 7, 'Public Health Department', 'Department Officer', 'department', 0, 0, '9000000007', 'health@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(9, 8, 'Government Services Department', 'Department Officer', 'department', 0, 0, '9000000008', 'govserv@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41'),
(10, 9, 'General Administration', 'Department Officer', 'department', 0, 0, '9000000009', 'other@loksetu.local', '', 'dept@123', 'YourDistrict', 'YourTaluka', 1, NULL, '2026-12-24 16:15:41', '2026-12-24 16:15:41');

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `id` int(11) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) NOT NULL,
  `title_mr` varchar(255) NOT NULL,
  `category_en` varchar(120) NOT NULL,
  `category_hi` varchar(120) NOT NULL,
  `category_mr` varchar(120) NOT NULL,
  `who_can_apply_en` text NOT NULL,
  `who_can_apply_hi` text NOT NULL,
  `who_can_apply_mr` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `description_mr` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`id`, `title_en`, `title_hi`, `title_mr`, `category_en`, `category_hi`, `category_mr`, `who_can_apply_en`, `who_can_apply_hi`, `who_can_apply_mr`, `description_en`, `description_hi`, `description_mr`, `start_date`, `end_date`, `image_url`, `created_by`, `created_at`, `is_active`) VALUES
(1, 'pm kisan yojna', 'pm kisan yojna', 'pm kisan yojna', 'agriculture', 'agriculture', 'agriculture', 'farmers can apply .', 'farmers can apply .', 'farmers can apply .', 'this is the test data', 'this is the test data', 'this is the test data', '2026-12-29', '2026-12-30', '/uploads/schemes/scheme_20261229_191224_d08b1d4f.png', 1, '2026-12-29 19:12:25', 1),
(2, 'test', 'test', 'test', 'health', 'health', 'health', 'test data', 'test data', 'test data', 'test data', 'test data', 'test data', '2026-12-30', '2026-12-30', NULL, 1, '2026-12-29 19:19:15', 1),
(3, 'hello', 'hello', 'hello', 'health', 'health', 'health', 'hello', 'hello', 'hello', 'hello', 'hello', 'hello', '2026-12-31', '2027-06-30', '/uploads/schemes/scheme_20261229_192224_9f70706b.png', 1, '2026-12-29 19:22:25', 1),
(4, 'test data', 'test data', 'test data', 'health', 'health', 'health', 'test', 'test', 'test', 'hello test data', 'hello test data', 'hello test data', '2026-12-30', '2026-12-30', '/uploads/schemes/scheme_20261229_205328_c406da6d.png', 1, '2026-12-29 20:53:29', 1),
(5, 'sndladsn', 'sndladsn', 'sndladsn', 'adlfds', 'adlfds', 'adlfds', 'asdklfdsl', 'asdklfdsl', 'asdklfdsl', 'ansdklfnldsn', 'ansdklfnldsn', 'ansdklfnldsn', '2026-12-30', '2026-12-30', '/uploads/schemes/scheme_20261229_205744_3b198d33.png', 1, '2026-12-29 20:57:44', 1),
(6, 'bima yojna', 'bima yojna', 'bima yojna', 'agriculture', 'agriculture', 'agriculture', '2', '2', '2', 'fytgu', 'fytgu', 'fytgu', '2026-12-30', '2027-01-09', NULL, 1, '2026-12-30 06:58:37', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `citizens`
--
ALTER TABLE `citizens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_citizens_mobile` (`mobile_number`),
  ADD UNIQUE KEY `uq_citizens_email` (`email`),
  ADD UNIQUE KEY `uq_citizens_google_uid` (`google_uid`),
  ADD KEY `idx_citizens_district` (`district`),
  ADD KEY `idx_citizens_status` (`account_status`);

--
-- Indexes for table `citizen_fcm_tokens`
--
ALTER TABLE `citizen_fcm_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fcm_token` (`fcm_token`(255)),
  ADD KEY `idx_fcm_citizen` (`citizen_id`),
  ADD KEY `idx_fcm_active` (`is_active`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_complaints_number` (`complaint_number`),
  ADD KEY `idx_complaints_citizen` (`citizen_id`),
  ADD KEY `idx_complaints_category` (`category_id`),
  ADD KEY `idx_complaints_department` (`department_id`),
  ADD KEY `idx_complaints_officer` (`assigned_officer_id`),
  ADD KEY `idx_complaints_status` (`status`),
  ADD KEY `idx_complaints_created` (`created_at`),
  ADD KEY `idx_complaints_priority` (`priority`),
  ADD KEY `idx_complaints_review` (`needs_officer_review`),
  ADD KEY `fk_complaints_ai_category` (`ai_suggested_category_id`),
  ADD KEY `fk_complaints_ai_department` (`ai_suggested_department_id`),
  ADD KEY `idx_fingerprint` (`fingerprint`,`created_at`,`status`);

--
-- Indexes for table `complaint_ai_previews`
--
ALTER TABLE `complaint_ai_previews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_preview_token` (`preview_token`),
  ADD KEY `idx_preview_citizen` (`citizen_id`),
  ADD KEY `idx_preview_consumed` (`is_consumed`),
  ADD KEY `idx_preview_expires` (`expires_at`);

--
-- Indexes for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attachments_complaint` (`complaint_id`),
  ADD KEY `idx_attachments_type` (`file_type`);

--
-- Indexes for table `complaint_categories`
--
ALTER TABLE `complaint_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_code` (`code`),
  ADD KEY `idx_categories_department` (`default_department_id`);

--
-- Indexes for table `complaint_duplicates`
--
ALTER TABLE `complaint_duplicates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_orig_citizen` (`original_complaint_id`,`duplicate_citizen_id`),
  ADD KEY `idx_orig` (`original_complaint_id`),
  ADD KEY `idx_citizen` (`duplicate_citizen_id`);

--
-- Indexes for table `complaint_status_history`
--
ALTER TABLE `complaint_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_history_complaint` (`complaint_id`),
  ADD KEY `idx_history_status` (`status`),
  ADD KEY `idx_history_created` (`created_at`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_departments_code` (`code`);

--
-- Indexes for table `hackfusion_agent_logs`
--
ALTER TABLE `hackfusion_agent_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hf_agent_case` (`case_id`),
  ADD KEY `idx_hf_agent_name` (`agent_name`),
  ADD KEY `idx_hf_agent_created` (`created_at`);

--
-- Indexes for table `hackfusion_cases`
--
ALTER TABLE `hackfusion_cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_case_ref` (`complaint_ref`),
  ADD KEY `idx_hf_case_status` (`status`),
  ADD KEY `idx_hf_case_version` (`version_id`),
  ADD KEY `idx_hf_case_dept` (`department_id`),
  ADD KEY `idx_hf_case_submitted` (`submitted_at`);

--
-- Indexes for table `hackfusion_case_history`
--
ALTER TABLE `hackfusion_case_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hf_hist_case` (`case_id`),
  ADD KEY `idx_hf_hist_type` (`event_type`);

--
-- Indexes for table `hackfusion_categories`
--
ALTER TABLE `hackfusion_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_cat_version` (`version_id`,`category_id`),
  ADD KEY `idx_hf_cat_dept` (`department_id`),
  ADD KEY `idx_hf_cat_version` (`version_id`);

--
-- Indexes for table `hackfusion_departments`
--
ALTER TABLE `hackfusion_departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_dept_id` (`department_id`),
  ADD KEY `idx_hf_dept_active` (`is_active`);

--
-- Indexes for table `hackfusion_escalations`
--
ALTER TABLE `hackfusion_escalations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_esc_trigger` (`case_id`,`trigger_key`),
  ADD KEY `idx_hf_esc_case` (`case_id`);

--
-- Indexes for table `hackfusion_fields`
--
ALTER TABLE `hackfusion_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_field` (`version_id`,`field_key`,`applies_to_category`),
  ADD KEY `idx_hf_field_version` (`version_id`);

--
-- Indexes for table `hackfusion_local_rules`
--
ALTER TABLE `hackfusion_local_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_rule` (`version_id`,`category_id`,`taluka`),
  ADD KEY `idx_hf_rule_dept` (`department_id`);

--
-- Indexes for table `hackfusion_policy_imports`
--
ALTER TABLE `hackfusion_policy_imports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_import` (`version_id`,`file_name`,`checksum_sha256`),
  ADD KEY `idx_hf_import_version` (`version_id`);

--
-- Indexes for table `hackfusion_policy_versions`
--
ALTER TABLE `hackfusion_policy_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_version` (`version_id`),
  ADD KEY `idx_hf_version_status` (`status`);

--
-- Indexes for table `hackfusion_workflow_logs`
--
ALTER TABLE `hackfusion_workflow_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hf_wf_case` (`case_id`),
  ADD KEY `idx_hf_wf_name` (`workflow_name`);

--
-- Indexes for table `hackfusion_work_orders`
--
ALTER TABLE `hackfusion_work_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hf_wo_ref` (`work_order_ref`),
  ADD UNIQUE KEY `uq_hf_wo_dedupe` (`dedupe_key`),
  ADD KEY `idx_hf_wo_case` (`case_id`);

--
-- Indexes for table `loksetu_policy_categories`
--
ALTER TABLE `loksetu_policy_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_category_version` (`version_id`,`category_id`),
  ADD KEY `version_id` (`version_id`,`department_id`);

--
-- Indexes for table `loksetu_policy_departments`
--
ALTER TABLE `loksetu_policy_departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_department_version` (`version_id`,`department_id`);

--
-- Indexes for table `loksetu_policy_versions`
--
ALTER TABLE `loksetu_policy_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `version_code` (`version_code`),
  ADD KEY `idx_version_active` (`is_active`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_citizen` (`citizen_id`),
  ADD KEY `idx_notifications_complaint` (`complaint_id`),
  ADD KEY `idx_notifications_read` (`is_read`),
  ADD KEY `idx_notifications_created` (`created_at`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_officers_mobile` (`mobile_number`),
  ADD UNIQUE KEY `uq_officers_email` (`email`),
  ADD KEY `idx_officers_department` (`department_id`),
  ADD KEY `idx_officers_district` (`district`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `citizens`
--
ALTER TABLE `citizens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `citizen_fcm_tokens`
--
ALTER TABLE `citizen_fcm_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `complaint_ai_previews`
--
ALTER TABLE `complaint_ai_previews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complaint_categories`
--
ALTER TABLE `complaint_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `complaint_duplicates`
--
ALTER TABLE `complaint_duplicates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaint_status_history`
--
ALTER TABLE `complaint_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hackfusion_agent_logs`
--
ALTER TABLE `hackfusion_agent_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_cases`
--
ALTER TABLE `hackfusion_cases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_case_history`
--
ALTER TABLE `hackfusion_case_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_categories`
--
ALTER TABLE `hackfusion_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_departments`
--
ALTER TABLE `hackfusion_departments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_escalations`
--
ALTER TABLE `hackfusion_escalations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_fields`
--
ALTER TABLE `hackfusion_fields`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_local_rules`
--
ALTER TABLE `hackfusion_local_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_policy_imports`
--
ALTER TABLE `hackfusion_policy_imports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_policy_versions`
--
ALTER TABLE `hackfusion_policy_versions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_workflow_logs`
--
ALTER TABLE `hackfusion_workflow_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hackfusion_work_orders`
--
ALTER TABLE `hackfusion_work_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loksetu_policy_categories`
--
ALTER TABLE `loksetu_policy_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loksetu_policy_departments`
--
ALTER TABLE `loksetu_policy_departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loksetu_policy_versions`
--
ALTER TABLE `loksetu_policy_versions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `schemes`
--
ALTER TABLE `schemes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `citizen_fcm_tokens`
--
ALTER TABLE `citizen_fcm_tokens`
  ADD CONSTRAINT `fk_fcm_citizen` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaints_ai_category` FOREIGN KEY (`ai_suggested_category_id`) REFERENCES `complaint_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_ai_department` FOREIGN KEY (`ai_suggested_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `complaint_categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_citizen` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_officer` FOREIGN KEY (`assigned_officer_id`) REFERENCES `officers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `complaint_ai_previews`
--
ALTER TABLE `complaint_ai_previews`
  ADD CONSTRAINT `fk_preview_citizen` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  ADD CONSTRAINT `fk_attachments_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `complaint_categories`
--
ALTER TABLE `complaint_categories`
  ADD CONSTRAINT `fk_categories_department` FOREIGN KEY (`default_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `complaint_status_history`
--
ALTER TABLE `complaint_status_history`
  ADD CONSTRAINT `fk_history_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hackfusion_case_history`
--
ALTER TABLE `hackfusion_case_history`
  ADD CONSTRAINT `fk_hf_hist_case` FOREIGN KEY (`case_id`) REFERENCES `hackfusion_cases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hackfusion_categories`
--
ALTER TABLE `hackfusion_categories`
  ADD CONSTRAINT `fk_hf_cat_dept` FOREIGN KEY (`department_id`) REFERENCES `hackfusion_departments` (`department_id`) ON UPDATE CASCADE;

--
-- Constraints for table `hackfusion_escalations`
--
ALTER TABLE `hackfusion_escalations`
  ADD CONSTRAINT `fk_hf_esc_case` FOREIGN KEY (`case_id`) REFERENCES `hackfusion_cases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hackfusion_local_rules`
--
ALTER TABLE `hackfusion_local_rules`
  ADD CONSTRAINT `fk_hf_rule_dept` FOREIGN KEY (`department_id`) REFERENCES `hackfusion_departments` (`department_id`) ON UPDATE CASCADE;

--
-- Constraints for table `hackfusion_work_orders`
--
ALTER TABLE `hackfusion_work_orders`
  ADD CONSTRAINT `fk_hf_wo_case` FOREIGN KEY (`case_id`) REFERENCES `hackfusion_cases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `loksetu_policy_categories`
--
ALTER TABLE `loksetu_policy_categories`
  ADD CONSTRAINT `loksetu_policy_categories_ibfk_1` FOREIGN KEY (`version_id`) REFERENCES `loksetu_policy_versions` (`id`),
  ADD CONSTRAINT `loksetu_policy_categories_ibfk_2` FOREIGN KEY (`version_id`,`department_id`) REFERENCES `loksetu_policy_departments` (`version_id`, `department_id`);

--
-- Constraints for table `loksetu_policy_departments`
--
ALTER TABLE `loksetu_policy_departments`
  ADD CONSTRAINT `loksetu_policy_departments_ibfk_1` FOREIGN KEY (`version_id`) REFERENCES `loksetu_policy_versions` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_citizen` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notifications_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `officers`
--
ALTER TABLE `officers`
  ADD CONSTRAINT `fk_officers_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
