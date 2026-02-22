-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2026 at 09:50 AM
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
-- Database: `influencer_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `read_time_minutes` int(11) DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brand_logos`
--

CREATE TABLE `brand_logos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_image` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('influencer-cache-site_settings', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:142:{s:20:\"social_instagram_url\";s:1:\"#\";s:18:\"social_youtube_url\";s:1:\"#\";s:18:\"social_twitter_url\";s:1:\"#\";s:17:\"social_tiktok_url\";s:1:\"#\";s:19:\"social_linkedin_url\";s:1:\"#\";s:19:\"social_snapchat_url\";s:1:\"#\";s:17:\"home_brands_label\";s:18:\"We\'ve worked with:\";s:19:\"home_services_label\";s:10:\"What We Do\";s:21:\"home_services_heading\";s:70:\"From concept to content, we put creators<br>at the heart of everything\";s:24:\"home_services_subheading\";s:74:\"Creativity, media, and commerce — driving performance across the funnel.\";s:20:\"home_solutions_label\";s:13:\"Our Solutions\";s:22:\"home_solutions_heading\";s:29:\"Bespoke creator-led solutions\";s:25:\"home_solutions_subheading\";s:194:\"Elevating the impact of creator marketing through our suite of creator-first solutions — all powered by partnerships, technology, and instinct. Our AI-driven OS, Waves, streamlines every step.\";s:22:\"home_casestudies_label\";s:12:\"Case Studies\";s:24:\"home_casestudies_heading\";s:27:\"Where scale meets substance\";s:22:\"home_performance_label\";s:11:\"Performance\";s:24:\"home_performance_heading\";s:28:\"Number 1 for recall & memory\";s:27:\"home_performance_subheading\";s:167:\"Our creator-led campaigns outperform industry benchmarks — delivering higher recall on Instagram and TikTok, plus significant lifts in long-term memory associations.\";s:21:\"home_perf_stat1_value\";s:4:\"+16%\";s:21:\"home_perf_stat1_label\";s:26:\"Higher recall on Instagram\";s:21:\"home_perf_stat2_value\";s:4:\"+20%\";s:21:\"home_perf_stat2_label\";s:23:\"Higher recall on TikTok\";s:21:\"home_perf_stat3_value\";s:3:\"50%\";s:21:\"home_perf_stat3_label\";s:27:\"Lift in memory associations\";s:19:\"about_mission_label\";s:11:\"Our Mission\";s:21:\"about_mission_heading\";s:48:\"We humanize brands through the power of creators\";s:18:\"about_mission_text\";s:215:\"Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.\";s:19:\"about_mission_text2\";s:163:\"With offices worldwide and a network of 90,000+ creators, we operate at the intersection of culture and commerce — scaling impact without losing the human touch.\";s:18:\"about_values_label\";s:10:\"Our Values\";s:20:\"about_values_heading\";s:14:\"What drives us\";s:18:\"about_value1_title\";s:13:\"Creator-First\";s:17:\"about_value1_text\";s:76:\"Creators are at our core. Every decision starts with the creator experience.\";s:18:\"about_value2_title\";s:10:\"Innovation\";s:17:\"about_value2_text\";s:71:\"We push boundaries with technology and creative thinking to stay ahead.\";s:18:\"about_value3_title\";s:12:\"Global Reach\";s:17:\"about_value3_text\";s:73:\"Operating across 15+ markets, we bring local insight to global campaigns.\";s:18:\"about_value4_title\";s:14:\"Results-Driven\";s:17:\"about_value4_text\";s:67:\"Every campaign is designed to drive measurable performance and ROI.\";s:16:\"about_team_label\";s:10:\"Leadership\";s:18:\"about_team_heading\";s:13:\"Meet the team\";s:21:\"about_team_subheading\";s:77:\"Industry veterans and creative minds driving the future of creator marketing.\";s:19:\"about_offices_label\";s:15:\"Global Presence\";s:21:\"about_offices_heading\";s:19:\"Operating worldwide\";s:22:\"services_process_label\";s:10:\"End-to-End\";s:24:\"services_process_heading\";s:11:\"How we work\";s:20:\"services_step1_title\";s:9:\"Discovery\";s:19:\"services_step1_text\";s:83:\"Deep brand immersion to understand objectives, audience, and competitive landscape.\";s:20:\"services_step2_title\";s:16:\"Creator Matching\";s:19:\"services_step2_text\";s:95:\"AI-powered creator shortlisting based on audience fit, engagement quality, and brand alignment.\";s:20:\"services_step3_title\";s:9:\"Execution\";s:19:\"services_step3_text\";s:82:\"Campaign management from briefing and content production to review and publishing.\";s:20:\"services_step4_title\";s:9:\"Reporting\";s:19:\"services_step4_text\";s:73:\"Real-time analytics and post-campaign reporting with actionable insights.\";s:16:\"tech_waves_label\";s:8:\"Waves OS\";s:18:\"tech_waves_heading\";s:42:\"The operating system for creator marketing\";s:15:\"tech_waves_text\";s:148:\"Waves powers every campaign with intelligent automation, data-driven insights, and seamless workflows that connect brands and creators effortlessly.\";s:21:\"tech_highlight1_title\";s:19:\"AI-Powered Matching\";s:20:\"tech_highlight1_text\";s:104:\"Smart algorithms match brands with the perfect creators based on audience, engagement, and brand safety.\";s:21:\"tech_highlight2_title\";s:19:\"Real-Time Analytics\";s:20:\"tech_highlight2_text\";s:84:\"Live dashboards tracking every metric that matters, from impressions to conversions.\";s:21:\"tech_highlight3_title\";s:12:\"Brand Safety\";s:20:\"tech_highlight3_text\";s:86:\"Built-in content review, compliance checks, and safety scoring ensure brand integrity.\";s:15:\"tech_grid_label\";s:17:\"Platform Features\";s:17:\"tech_grid_heading\";s:33:\"Everything you need, in one place\";s:16:\"tech_grid1_title\";s:20:\"Creator Shortlisting\";s:15:\"tech_grid1_text\";s:92:\"Search and filter from millions of creators. AI-powered recommendations based on your brief.\";s:16:\"tech_grid2_title\";s:19:\"Creator Contracting\";s:15:\"tech_grid2_text\";s:90:\"Automated contract generation, negotiation tools, and digital signing — all in one flow.\";s:16:\"tech_grid3_title\";s:16:\"Content Feedback\";s:15:\"tech_grid3_text\";s:90:\"Streamlined content review with inline comments, version tracking, and approval workflows.\";s:16:\"tech_grid4_title\";s:14:\"Live Reporting\";s:15:\"tech_grid4_text\";s:85:\"Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.\";s:16:\"tech_grid5_title\";s:16:\"Creator Payments\";s:15:\"tech_grid5_text\";s:92:\"Automated global payments with multi-currency support and transparent tracking for creators.\";s:16:\"tech_grid6_title\";s:17:\"Creator Affiliate\";s:15:\"tech_grid6_text\";s:98:\"Full affiliate program management with tracking links, commission structures, and conversion data.\";s:15:\"tech_data_label\";s:19:\"Data & Intelligence\";s:17:\"tech_data_heading\";s:34:\"Smarter decisions, powered by data\";s:14:\"tech_data_text\";s:161:\"Our proprietary data engine processes billions of data points across social platforms, enabling predictive analytics that optimize every aspect of your campaign.\";s:22:\"careers_culture1_emoji\";s:9:\"&#128640;\";s:22:\"careers_culture1_title\";s:6:\"Growth\";s:21:\"careers_culture1_text\";s:67:\"Fast-paced environment where your impact is visible and celebrated.\";s:22:\"careers_culture2_emoji\";s:9:\"&#127757;\";s:22:\"careers_culture2_title\";s:6:\"Global\";s:21:\"careers_culture2_text\";s:67:\"Work with teams across London, New York, Berlin, Dubai, and beyond.\";s:22:\"careers_culture3_emoji\";s:9:\"&#127912;\";s:22:\"careers_culture3_title\";s:8:\"Creative\";s:21:\"careers_culture3_text\";s:67:\"We live at the intersection of creativity, culture, and technology.\";s:22:\"careers_culture4_emoji\";s:9:\"&#128154;\";s:22:\"careers_culture4_title\";s:9:\"Wellbeing\";s:21:\"careers_culture4_text\";s:63:\"Mental health support, flexible working, and generous benefits.\";s:19:\"careers_roles_label\";s:14:\"Open Positions\";s:21:\"careers_roles_heading\";s:21:\"Current opportunities\";s:19:\"careers_cta_heading\";s:25:\"Don\'t see the right role?\";s:16:\"careers_cta_text\";s:107:\"We\'re always looking for exceptional talent. Send us your CV and tell us what excites you about Influencer.\";s:24:\"resources_articles_label\";s:15:\"Latest Articles\";s:26:\"resources_articles_heading\";s:22:\"From the knowledge hub\";s:26:\"resources_newsletter_label\";s:10:\"Newsletter\";s:28:\"resources_newsletter_heading\";s:16:\"Stay in the loop\";s:25:\"resources_newsletter_text\";s:75:\"Get the latest creator marketing insights delivered straight to your inbox.\";s:20:\"contact_form_heading\";s:12:\"Get in touch\";s:21:\"contact_offices_label\";s:11:\"Our Offices\";s:23:\"contact_offices_heading\";s:16:\"Find us globally\";s:16:\"cta_marquee_text\";s:19:\"Let\'s work together\";s:19:\"about_mission_text1\";s:215:\"Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.\";s:19:\"tech_feature1_title\";s:20:\"Creator Shortlisting\";s:18:\"tech_feature1_text\";s:92:\"Search and filter from millions of creators. AI-powered recommendations based on your brief.\";s:19:\"tech_feature2_title\";s:19:\"Creator Contracting\";s:18:\"tech_feature2_text\";s:90:\"Automated contract generation, negotiation tools, and digital signing — all in one flow.\";s:19:\"tech_feature3_title\";s:16:\"Content Feedback\";s:18:\"tech_feature3_text\";s:90:\"Streamlined content review with inline comments, version tracking, and approval workflows.\";s:19:\"tech_feature4_title\";s:14:\"Live Reporting\";s:18:\"tech_feature4_text\";s:85:\"Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.\";s:19:\"tech_feature5_title\";s:16:\"Creator Payments\";s:18:\"tech_feature5_text\";s:92:\"Automated global payments with multi-currency support and transparent tracking for creators.\";s:19:\"tech_feature6_title\";s:17:\"Creator Affiliate\";s:18:\"tech_feature6_text\";s:98:\"Full affiliate program management with tracking links, commission structures, and conversion data.\";s:9:\"site_name\";s:10:\"INFLUENCER\";s:18:\"footer_description\";s:61:\"The world\'s largest independent creator marketing specialist.\";s:14:\"copyright_text\";s:32:\"Influencer. All rights reserved.\";s:16:\"alert_bar_active\";s:1:\"0\";s:14:\"alert_bar_text\";s:43:\"We\'re hiring! Check out our open positions.\";s:10:\"hero_label\";s:31:\"Global Creator Marketing Agency\";s:10:\"hero_title\";s:49:\"We <span class=\"highlight\">humanize</span> brands\";s:13:\"hero_subtitle\";s:121:\"Founded by creators, we are a global marketing agency with creators at its core — built for creative, media & commerce.\";s:13:\"careers_email\";s:22:\"careers@influencer.com\";s:13:\"contact_email\";s:20:\"hello@influencer.com\";s:15:\"contact_address\";s:22:\"Shoreditch, London, UK\";s:14:\"contact_social\";s:11:\"@influencer\";s:12:\"hero_image_1\";s:0:\"\";s:12:\"hero_image_2\";s:0:\"\";s:12:\"hero_image_3\";s:0:\"\";s:12:\"hero_image_4\";s:0:\"\";s:16:\"hero_cta_primary\";s:12:\"Get in touch\";s:18:\"hero_cta_secondary\";s:13:\"View our work\";s:18:\"home_solutions_cta\";s:16:\"Explore services\";s:20:\"home_casestudies_cta\";s:13:\"View all work\";s:19:\"about_mission_image\";s:0:\"\";s:17:\"about_value1_icon\";s:11:\"bi bi-heart\";s:17:\"about_value2_icon\";s:15:\"bi bi-lightbulb\";s:17:\"about_value3_icon\";s:12:\"bi bi-globe2\";s:17:\"about_value4_icon\";s:20:\"bi bi-bar-chart-line\";}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1771753677);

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
-- Table structure for table `case_studies`
--

CREATE TABLE `case_studies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `brand_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `challenge` longtext DEFAULT NULL,
  `solution` longtext DEFAULT NULL,
  `results` longtext DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `gradient_from` varchar(7) NOT NULL DEFAULT '#1DB954',
  `gradient_to` varchar(7) NOT NULL DEFAULT '#0d4a22',
  `featured_image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `case_study_metrics`
--

CREATE TABLE `case_study_metrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_study_id` bigint(20) UNSIGNED NOT NULL,
  `metric_value` varchar(50) NOT NULL,
  `metric_label` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `case_study_tags`
--

CREATE TABLE `case_study_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_study_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `interest` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `job_listings`
--

CREATE TABLE `job_listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'Full-time',
  `work_mode` varchar(50) NOT NULL DEFAULT 'Hybrid',
  `description` longtext DEFAULT NULL,
  `requirements` longtext DEFAULT NULL,
  `salary_range` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2025_01_01_000001_create_services_table', 1),
(5, '2025_01_01_000002_create_solution_pills_table', 1),
(6, '2025_01_01_000003_create_tags_table', 1),
(7, '2025_01_01_000004_create_case_studies_table', 1),
(8, '2025_01_01_000005_create_case_study_tags_table', 1),
(9, '2025_01_01_000006_create_case_study_metrics_table', 1),
(10, '2025_01_01_000007_create_team_members_table', 1),
(11, '2025_01_01_000008_create_blog_posts_table', 1),
(12, '2025_01_01_000009_create_job_listings_table', 1),
(13, '2025_01_01_000010_create_contact_submissions_table', 1),
(14, '2025_01_01_000011_create_stats_table', 1),
(15, '2025_01_01_000012_create_office_locations_table', 1),
(16, '2025_01_01_000013_create_site_settings_table', 1),
(17, '2025_01_01_000014_create_brand_logos_table', 1),
(18, '2025_01_01_000015_create_newsletter_subscribers_table', 1),
(19, '2025_01_01_000016_create_pages_table', 1),
(20, '2025_01_01_000017_create_youtube_videos_table', 2),
(21, '2026_02_22_063943_add_content_fields_to_case_studies_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `subscribed_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `office_locations`
--

CREATE TABLE `office_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `flag_emoji` varchar(10) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `header_label` varchar(255) DEFAULT NULL,
  `header_title` varchar(255) DEFAULT NULL,
  `header_subtitle` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `stat_value` varchar(50) DEFAULT NULL,
  `stat_label` varchar(255) DEFAULT NULL,
  `stat_value_2` varchar(50) DEFAULT NULL,
  `stat_label_2` varchar(255) DEFAULT NULL,
  `icon_color_class` varchar(50) NOT NULL DEFAULT 'green',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `slug`, `icon_class`, `short_description`, `full_description`, `stat_value`, `stat_label`, `stat_value_2`, `stat_label_2`, `icon_color_class`, `sort_order`, `is_active`, `image`, `created_at`, `updated_at`) VALUES
(1, 'vdfsdfg', 'sdfgsd', NULL, 'dgd', 'dsgsd', 'dgsd', 'gdsg', 'dsg', 'dg', 'green', 0, 1, NULL, '2026-02-22 01:06:18', '2026-02-22 01:06:18');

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
('T5zvXMxXcWNkkLAn6rRKyptMAeotxyENtaErJcvp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMHEzc25SOEEySUkzRjQyNXNhRjZJbjdsYTlKWnprNkI2QUtlaThzbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1771750078);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'text',
  `group_name` varchar(100) NOT NULL DEFAULT 'general',
  `label` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `type`, `group_name`, `label`, `created_at`, `updated_at`) VALUES
(1, 'social_instagram_url', '#', 'text', 'social', 'Instagram URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(2, 'social_youtube_url', '#', 'text', 'social', 'YouTube URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(3, 'social_twitter_url', '#', 'text', 'social', 'Twitter / X URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(4, 'social_tiktok_url', '#', 'text', 'social', 'TikTok URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(5, 'social_linkedin_url', '#', 'text', 'social', 'LinkedIn URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(6, 'social_snapchat_url', '#', 'text', 'social', 'Snapchat URL', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(7, 'home_brands_label', 'We\'ve worked with:', 'text', 'home_page', 'Brands Scroll Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(8, 'home_services_label', 'What We Do', 'text', 'home_page', 'Services Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(9, 'home_services_heading', 'From concept to content, we put creators<br>at the heart of everything', 'text', 'home_page', 'Services Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(10, 'home_services_subheading', 'Creativity, media, and commerce — driving performance across the funnel.', 'text', 'home_page', 'Services Section Subheading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(11, 'home_solutions_label', 'Our Solutions', 'text', 'home_page', 'Solutions Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(12, 'home_solutions_heading', 'Bespoke creator-led solutions', 'text', 'home_page', 'Solutions Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(13, 'home_solutions_subheading', 'Elevating the impact of creator marketing through our suite of creator-first solutions — all powered by partnerships, technology, and instinct. Our AI-driven OS, Waves, streamlines every step.', 'textarea', 'home_page', 'Solutions Section Subheading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(14, 'home_casestudies_label', 'Case Studies', 'text', 'home_page', 'Case Studies Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(15, 'home_casestudies_heading', 'Where scale meets substance', 'text', 'home_page', 'Case Studies Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(16, 'home_performance_label', 'Performance', 'text', 'home_page', 'Performance Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(17, 'home_performance_heading', 'Number 1 for recall & memory', 'text', 'home_page', 'Performance Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(18, 'home_performance_subheading', 'Our creator-led campaigns outperform industry benchmarks — delivering higher recall on Instagram and TikTok, plus significant lifts in long-term memory associations.', 'textarea', 'home_page', 'Performance Section Subheading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(19, 'home_perf_stat1_value', '+16%', 'text', 'home_page', 'Performance Stat 1 Value', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(20, 'home_perf_stat1_label', 'Higher recall on Instagram', 'text', 'home_page', 'Performance Stat 1 Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(21, 'home_perf_stat2_value', '+20%', 'text', 'home_page', 'Performance Stat 2 Value', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(22, 'home_perf_stat2_label', 'Higher recall on TikTok', 'text', 'home_page', 'Performance Stat 2 Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(23, 'home_perf_stat3_value', '50%', 'text', 'home_page', 'Performance Stat 3 Value', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(24, 'home_perf_stat3_label', 'Lift in memory associations', 'text', 'home_page', 'Performance Stat 3 Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(25, 'about_mission_label', 'Our Mission', 'text', 'about_page', 'Mission Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(26, 'about_mission_heading', 'We humanize brands through the power of creators', 'text', 'about_page', 'Mission Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(27, 'about_mission_text', 'Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.', 'textarea', 'about_page', 'Mission Text (Paragraph 1)', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(28, 'about_mission_text2', 'With offices worldwide and a network of 90,000+ creators, we operate at the intersection of culture and commerce — scaling impact without losing the human touch.', 'textarea', 'about_page', 'Mission Text (Paragraph 2)', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(29, 'about_values_label', 'Our Values', 'text', 'about_page', 'Values Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(30, 'about_values_heading', 'What drives us', 'text', 'about_page', 'Values Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(31, 'about_value1_title', 'Creator-First', 'text', 'about_page', 'Value 1 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(32, 'about_value1_text', 'Creators are at our core. Every decision starts with the creator experience.', 'text', 'about_page', 'Value 1 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(33, 'about_value2_title', 'Innovation', 'text', 'about_page', 'Value 2 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(34, 'about_value2_text', 'We push boundaries with technology and creative thinking to stay ahead.', 'text', 'about_page', 'Value 2 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(35, 'about_value3_title', 'Global Reach', 'text', 'about_page', 'Value 3 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(36, 'about_value3_text', 'Operating across 15+ markets, we bring local insight to global campaigns.', 'text', 'about_page', 'Value 3 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(37, 'about_value4_title', 'Results-Driven', 'text', 'about_page', 'Value 4 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(38, 'about_value4_text', 'Every campaign is designed to drive measurable performance and ROI.', 'text', 'about_page', 'Value 4 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(39, 'about_team_label', 'Leadership', 'text', 'about_page', 'Team Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(40, 'about_team_heading', 'Meet the team', 'text', 'about_page', 'Team Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(41, 'about_team_subheading', 'Industry veterans and creative minds driving the future of creator marketing.', 'text', 'about_page', 'Team Section Subheading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(42, 'about_offices_label', 'Global Presence', 'text', 'about_page', 'Offices Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(43, 'about_offices_heading', 'Operating worldwide', 'text', 'about_page', 'Offices Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(44, 'services_process_label', 'End-to-End', 'text', 'services_page', 'Process Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(45, 'services_process_heading', 'How we work', 'text', 'services_page', 'Process Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(46, 'services_step1_title', 'Discovery', 'text', 'services_page', 'Step 1 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(47, 'services_step1_text', 'Deep brand immersion to understand objectives, audience, and competitive landscape.', 'text', 'services_page', 'Step 1 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(48, 'services_step2_title', 'Creator Matching', 'text', 'services_page', 'Step 2 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(49, 'services_step2_text', 'AI-powered creator shortlisting based on audience fit, engagement quality, and brand alignment.', 'text', 'services_page', 'Step 2 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(50, 'services_step3_title', 'Execution', 'text', 'services_page', 'Step 3 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(51, 'services_step3_text', 'Campaign management from briefing and content production to review and publishing.', 'text', 'services_page', 'Step 3 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(52, 'services_step4_title', 'Reporting', 'text', 'services_page', 'Step 4 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(53, 'services_step4_text', 'Real-time analytics and post-campaign reporting with actionable insights.', 'text', 'services_page', 'Step 4 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(54, 'tech_waves_label', 'Waves OS', 'text', 'technology_page', 'Waves Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(55, 'tech_waves_heading', 'The operating system for creator marketing', 'text', 'technology_page', 'Waves Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(56, 'tech_waves_text', 'Waves powers every campaign with intelligent automation, data-driven insights, and seamless workflows that connect brands and creators effortlessly.', 'textarea', 'technology_page', 'Waves Description', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(57, 'tech_highlight1_title', 'AI-Powered Matching', 'text', 'technology_page', 'Highlight 1 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(58, 'tech_highlight1_text', 'Smart algorithms match brands with the perfect creators based on audience, engagement, and brand safety.', 'text', 'technology_page', 'Highlight 1 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(59, 'tech_highlight2_title', 'Real-Time Analytics', 'text', 'technology_page', 'Highlight 2 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(60, 'tech_highlight2_text', 'Live dashboards tracking every metric that matters, from impressions to conversions.', 'text', 'technology_page', 'Highlight 2 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(61, 'tech_highlight3_title', 'Brand Safety', 'text', 'technology_page', 'Highlight 3 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(62, 'tech_highlight3_text', 'Built-in content review, compliance checks, and safety scoring ensure brand integrity.', 'text', 'technology_page', 'Highlight 3 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(63, 'tech_grid_label', 'Platform Features', 'text', 'technology_page', 'Features Grid Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(64, 'tech_grid_heading', 'Everything you need, in one place', 'text', 'technology_page', 'Features Grid Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(65, 'tech_grid1_title', 'Creator Shortlisting', 'text', 'technology_page', 'Feature 1 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(66, 'tech_grid1_text', 'Search and filter from millions of creators. AI-powered recommendations based on your brief.', 'text', 'technology_page', 'Feature 1 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(67, 'tech_grid2_title', 'Creator Contracting', 'text', 'technology_page', 'Feature 2 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(68, 'tech_grid2_text', 'Automated contract generation, negotiation tools, and digital signing — all in one flow.', 'text', 'technology_page', 'Feature 2 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(69, 'tech_grid3_title', 'Content Feedback', 'text', 'technology_page', 'Feature 3 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(70, 'tech_grid3_text', 'Streamlined content review with inline comments, version tracking, and approval workflows.', 'text', 'technology_page', 'Feature 3 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(71, 'tech_grid4_title', 'Live Reporting', 'text', 'technology_page', 'Feature 4 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(72, 'tech_grid4_text', 'Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.', 'text', 'technology_page', 'Feature 4 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(73, 'tech_grid5_title', 'Creator Payments', 'text', 'technology_page', 'Feature 5 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(74, 'tech_grid5_text', 'Automated global payments with multi-currency support and transparent tracking for creators.', 'text', 'technology_page', 'Feature 5 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(75, 'tech_grid6_title', 'Creator Affiliate', 'text', 'technology_page', 'Feature 6 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(76, 'tech_grid6_text', 'Full affiliate program management with tracking links, commission structures, and conversion data.', 'text', 'technology_page', 'Feature 6 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(77, 'tech_data_label', 'Data & Intelligence', 'text', 'technology_page', 'Data Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(78, 'tech_data_heading', 'Smarter decisions, powered by data', 'text', 'technology_page', 'Data Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(79, 'tech_data_text', 'Our proprietary data engine processes billions of data points across social platforms, enabling predictive analytics that optimize every aspect of your campaign.', 'textarea', 'technology_page', 'Data Section Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(80, 'careers_culture1_emoji', '&#128640;', 'text', 'careers_page', 'Culture Card 1 Emoji', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(81, 'careers_culture1_title', 'Growth', 'text', 'careers_page', 'Culture Card 1 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(82, 'careers_culture1_text', 'Fast-paced environment where your impact is visible and celebrated.', 'text', 'careers_page', 'Culture Card 1 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(83, 'careers_culture2_emoji', '&#127757;', 'text', 'careers_page', 'Culture Card 2 Emoji', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(84, 'careers_culture2_title', 'Global', 'text', 'careers_page', 'Culture Card 2 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(85, 'careers_culture2_text', 'Work with teams across London, New York, Berlin, Dubai, and beyond.', 'text', 'careers_page', 'Culture Card 2 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(86, 'careers_culture3_emoji', '&#127912;', 'text', 'careers_page', 'Culture Card 3 Emoji', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(87, 'careers_culture3_title', 'Creative', 'text', 'careers_page', 'Culture Card 3 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(88, 'careers_culture3_text', 'We live at the intersection of creativity, culture, and technology.', 'text', 'careers_page', 'Culture Card 3 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(89, 'careers_culture4_emoji', '&#128154;', 'text', 'careers_page', 'Culture Card 4 Emoji', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(90, 'careers_culture4_title', 'Wellbeing', 'text', 'careers_page', 'Culture Card 4 Title', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(91, 'careers_culture4_text', 'Mental health support, flexible working, and generous benefits.', 'text', 'careers_page', 'Culture Card 4 Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(92, 'careers_roles_label', 'Open Positions', 'text', 'careers_page', 'Roles Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(93, 'careers_roles_heading', 'Current opportunities', 'text', 'careers_page', 'Roles Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(94, 'careers_cta_heading', 'Don\'t see the right role?', 'text', 'careers_page', 'CTA Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(95, 'careers_cta_text', 'We\'re always looking for exceptional talent. Send us your CV and tell us what excites you about Influencer.', 'textarea', 'careers_page', 'CTA Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(96, 'resources_articles_label', 'Latest Articles', 'text', 'resources_page', 'Articles Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(97, 'resources_articles_heading', 'From the knowledge hub', 'text', 'resources_page', 'Articles Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(98, 'resources_newsletter_label', 'Newsletter', 'text', 'resources_page', 'Newsletter Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(99, 'resources_newsletter_heading', 'Stay in the loop', 'text', 'resources_page', 'Newsletter Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(100, 'resources_newsletter_text', 'Get the latest creator marketing insights delivered straight to your inbox.', 'text', 'resources_page', 'Newsletter Section Subheading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(101, 'contact_form_heading', 'Get in touch', 'text', 'contact_page', 'Form Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(102, 'contact_offices_label', 'Our Offices', 'text', 'contact_page', 'Offices Section Label', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(103, 'contact_offices_heading', 'Find us globally', 'text', 'contact_page', 'Offices Section Heading', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(104, 'cta_marquee_text', 'Let\'s work together', 'text', 'general', 'CTA Marquee Text', '2026-02-21 23:19:36', '2026-02-21 23:19:36'),
(105, 'about_mission_text1', 'Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.', 'textarea', 'about_page', 'Mission Text (Paragraph 1)', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(106, 'tech_feature1_title', 'Creator Shortlisting', 'text', 'technology_page', 'Feature 1 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(107, 'tech_feature1_text', 'Search and filter from millions of creators. AI-powered recommendations based on your brief.', 'text', 'technology_page', 'Feature 1 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(108, 'tech_feature2_title', 'Creator Contracting', 'text', 'technology_page', 'Feature 2 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(109, 'tech_feature2_text', 'Automated contract generation, negotiation tools, and digital signing — all in one flow.', 'text', 'technology_page', 'Feature 2 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(110, 'tech_feature3_title', 'Content Feedback', 'text', 'technology_page', 'Feature 3 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(111, 'tech_feature3_text', 'Streamlined content review with inline comments, version tracking, and approval workflows.', 'text', 'technology_page', 'Feature 3 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(112, 'tech_feature4_title', 'Live Reporting', 'text', 'technology_page', 'Feature 4 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(113, 'tech_feature4_text', 'Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.', 'text', 'technology_page', 'Feature 4 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(114, 'tech_feature5_title', 'Creator Payments', 'text', 'technology_page', 'Feature 5 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(115, 'tech_feature5_text', 'Automated global payments with multi-currency support and transparent tracking for creators.', 'text', 'technology_page', 'Feature 5 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(116, 'tech_feature6_title', 'Creator Affiliate', 'text', 'technology_page', 'Feature 6 Title', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(117, 'tech_feature6_text', 'Full affiliate program management with tracking links, commission structures, and conversion data.', 'text', 'technology_page', 'Feature 6 Text', '2026-02-21 23:32:29', '2026-02-21 23:32:29'),
(118, 'site_name', 'INFLUENCER', 'text', 'general', 'Site Name', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(119, 'footer_description', 'The world\'s largest independent creator marketing specialist.', 'textarea', 'general', 'Footer Description', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(120, 'copyright_text', 'Influencer. All rights reserved.', 'text', 'general', 'Copyright Text', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(121, 'alert_bar_active', '0', 'boolean', 'general', 'Alert Bar Active', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(122, 'alert_bar_text', 'We\'re hiring! Check out our open positions.', 'text', 'general', 'Alert Bar Text', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(123, 'hero_label', 'Global Creator Marketing Agency', 'text', 'home_page', 'Hero Label', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(124, 'hero_title', 'We <span class=\"highlight\">humanize</span> brands', 'text', 'home_page', 'Hero Title (HTML allowed)', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(125, 'hero_subtitle', 'Founded by creators, we are a global marketing agency with creators at its core — built for creative, media & commerce.', 'textarea', 'home_page', 'Hero Subtitle', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(126, 'careers_email', 'careers@influencer.com', 'text', 'careers_page', 'Careers Email', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(127, 'contact_email', 'hello@influencer.com', 'text', 'contact_page', 'Contact Email', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(128, 'contact_address', 'Shoreditch, London, UK', 'text', 'contact_page', 'Contact Address', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(129, 'contact_social', '@influencer', 'text', 'contact_page', 'Contact Social Handle', '2026-02-22 00:45:37', '2026-02-22 00:45:37'),
(130, 'hero_image_1', '', 'image', 'home_page', 'Hero Image 1', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(131, 'hero_image_2', '', 'image', 'home_page', 'Hero Image 2', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(132, 'hero_image_3', '', 'image', 'home_page', 'Hero Image 3', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(133, 'hero_image_4', '', 'image', 'home_page', 'Hero Image 4', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(134, 'hero_cta_primary', 'Get in touch', 'text', 'home_page', 'Hero Primary CTA Text', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(135, 'hero_cta_secondary', 'View our work', 'text', 'home_page', 'Hero Secondary CTA Text', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(136, 'home_solutions_cta', 'Explore services', 'text', 'home_page', 'Solutions Section CTA Text', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(137, 'home_casestudies_cta', 'View all work', 'text', 'home_page', 'Case Studies Section CTA Text', '2026-02-22 02:31:32', '2026-02-22 02:31:32'),
(138, 'about_mission_image', '', 'image', 'about_page', 'Mission Section Image', '2026-02-22 02:44:20', '2026-02-22 02:44:20'),
(139, 'about_value1_icon', 'bi bi-heart', 'text', 'about_page', 'Value 1 Icon Class', '2026-02-22 02:44:20', '2026-02-22 02:44:20'),
(140, 'about_value2_icon', 'bi bi-lightbulb', 'text', 'about_page', 'Value 2 Icon Class', '2026-02-22 02:44:20', '2026-02-22 02:44:20'),
(141, 'about_value3_icon', 'bi bi-globe2', 'text', 'about_page', 'Value 3 Icon Class', '2026-02-22 02:44:20', '2026-02-22 02:44:20'),
(142, 'about_value4_icon', 'bi bi-bar-chart-line', 'text', 'about_page', 'Value 4 Icon Class', '2026-02-22 02:44:20', '2026-02-22 02:44:20');

-- --------------------------------------------------------

--
-- Table structure for table `solution_pills`
--

CREATE TABLE `solution_pills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `color_class` varchar(50) NOT NULL DEFAULT 'green',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `value` int(11) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `prefix` varchar(10) DEFAULT NULL,
  `display_page` varchar(50) NOT NULL DEFAULT 'home',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('case_study','blog') NOT NULL DEFAULT 'case_study',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Taibur', 'admin@mail.com', NULL, '$2y$12$3Ip8U9/yicHKQTtJ0gbrBOFwuu8vaAdZcqtf/e5.qin.oUHrl1olq', 'admin', NULL, NULL, '2026-02-21 21:34:47', '2026-02-21 21:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `youtube_videos`
--

CREATE TABLE `youtube_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `youtube_url` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  ADD KEY `blog_posts_author_id_foreign` (`author_id`);

--
-- Indexes for table `brand_logos`
--
ALTER TABLE `brand_logos`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `case_studies`
--
ALTER TABLE `case_studies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_studies_slug_unique` (`slug`);

--
-- Indexes for table `case_study_metrics`
--
ALTER TABLE `case_study_metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_study_metrics_case_study_id_foreign` (`case_study_id`);

--
-- Indexes for table `case_study_tags`
--
ALTER TABLE `case_study_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_study_tags_case_study_id_foreign` (`case_study_id`),
  ADD KEY `case_study_tags_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `job_listings`
--
ALTER TABLE `job_listings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_listings_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`);

--
-- Indexes for table `office_locations`
--
ALTER TABLE `office_locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `solution_pills`
--
ALTER TABLE `solution_pills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solution_pills_service_id_foreign` (`service_id`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `youtube_videos_slug_unique` (`slug`),
  ADD KEY `youtube_videos_author_id_foreign` (`author_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brand_logos`
--
ALTER TABLE `brand_logos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_studies`
--
ALTER TABLE `case_studies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_study_metrics`
--
ALTER TABLE `case_study_metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_study_tags`
--
ALTER TABLE `case_study_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `job_listings`
--
ALTER TABLE `job_listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `office_locations`
--
ALTER TABLE `office_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `solution_pills`
--
ALTER TABLE `solution_pills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `case_study_metrics`
--
ALTER TABLE `case_study_metrics`
  ADD CONSTRAINT `case_study_metrics_case_study_id_foreign` FOREIGN KEY (`case_study_id`) REFERENCES `case_studies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `case_study_tags`
--
ALTER TABLE `case_study_tags`
  ADD CONSTRAINT `case_study_tags_case_study_id_foreign` FOREIGN KEY (`case_study_id`) REFERENCES `case_studies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `case_study_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solution_pills`
--
ALTER TABLE `solution_pills`
  ADD CONSTRAINT `solution_pills_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  ADD CONSTRAINT `youtube_videos_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
