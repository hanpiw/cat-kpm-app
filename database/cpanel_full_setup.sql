-- Full Database Setup for cPanel phpMyAdmin (Tables + Migrations + Seeds)
-- CAT KPM — Palang Merah Remaja (PMR) Wira
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `participant_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','participant') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'participant',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_participant_code_unique` (`participant_code`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_is_active_index` (`role`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `question_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `explanation` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `questions_category_id_status_index` (`category_id`,`status`),
  KEY `questions_created_by_foreign` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `question_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question_id` bigint unsigned NOT NULL,
  `option_label` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `question_options_question_id_option_label_unique` (`question_id`,`option_label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `question_answer_keys` (
  `question_id` bigint unsigned NOT NULL,
  `correct_option_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`question_id`),
  KEY `question_answer_keys_correct_option_id_foreign` (`correct_option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `total_questions` smallint unsigned NOT NULL DEFAULT '50',
  `seconds_per_question` smallint unsigned NOT NULL DEFAULT '30',
  `duration_minutes` smallint unsigned NOT NULL DEFAULT '25',
  `status` enum('draft','published','active','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `opens_at` datetime DEFAULT NULL,
  `closes_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exams_code_unique` (`code`),
  KEY `exams_status_opens_at_index` (`status`,`opens_at`),
  KEY `exams_created_by_foreign` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exam_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `question_count` smallint unsigned NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `exam_categories_exam_id_category_id_unique` (`exam_id`,`category_id`),
  KEY `exam_categories_category_id_foreign` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exam_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` bigint unsigned NOT NULL,
  `participant_id` bigint unsigned NOT NULL,
  `attempt_number` smallint unsigned NOT NULL DEFAULT '1',
  `status` enum('in_progress','completed','expired','reset') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_progress',
  `started_at` datetime DEFAULT NULL,
  `overall_deadline_at` datetime DEFAULT NULL,
  `finished_at` datetime DEFAULT NULL,
  `total_correct` smallint unsigned NOT NULL DEFAULT '0',
  `total_wrong` smallint unsigned NOT NULL DEFAULT '0',
  `total_unanswered` smallint unsigned NOT NULL DEFAULT '0',
  `score` decimal(5,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exam_attempts_exam_id_participant_id_attempt_number_unique` (`exam_id`,`participant_id`,`attempt_number`),
  KEY `exam_attempts_exam_id_status_index` (`exam_id`,`status`),
  KEY `exam_attempts_participant_id_status_index` (`participant_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attempt_questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attempt_id` bigint unsigned NOT NULL,
  `question_id` bigint unsigned NOT NULL,
  `sequence_no` smallint unsigned NOT NULL,
  `question_text_snapshot` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','answered','timed_out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `question_started_at` datetime DEFAULT NULL,
  `deadline_at` datetime DEFAULT NULL,
  `answered_at` datetime DEFAULT NULL,
  `selected_attempt_option_id` bigint unsigned DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attempt_questions_attempt_id_sequence_no_unique` (`attempt_id`,`sequence_no`),
  UNIQUE KEY `attempt_questions_attempt_id_question_id_unique` (`attempt_id`,`question_id`),
  KEY `attempt_questions_attempt_id_status_sequence_no_index` (`attempt_id`,`status`,`sequence_no`),
  KEY `attempt_questions_question_id_foreign` (`question_id`),
  KEY `attempt_questions_selected_attempt_option_id_foreign` (`selected_attempt_option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attempt_question_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attempt_question_id` bigint unsigned NOT NULL,
  `source_option_id` bigint unsigned NOT NULL,
  `option_label_snapshot` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_text_snapshot` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `att_q_opt_source_unique` (`attempt_question_id`,`source_option_id`),
  UNIQUE KEY `att_q_opt_sort_unique` (`attempt_question_id`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_03_000001_create_categories_table', 1),
(5, '2026_11_03_000002_create_questions_table', 1),
(6, '2026_11_03_000003_create_question_options_table', 1),
(7, '2026_11_03_000004_create_question_answer_keys_table', 1),
(8, '2026_11_03_000005_create_exams_table', 1),
(9, '2026_11_03_000006_create_exam_categories_table', 1),
(10, '2026_11_03_000007_create_exam_attempts_table', 1),
(11, '2026_11_03_000008_create_attempt_questions_table', 1),
(12, '2026_11_03_000009_create_attempt_question_options_table', 1),
(13, '2026_11_04_000001_rename_server_access_to_safer_access', 1),
(14, '2026_11_04_000002_fix_question_ids_sequence', 1),
(15, '2026_11_04_000003_repair_exams_and_attempts_schema', 1)
ON DUPLICATE KEY UPDATE `batch` = VALUES(`batch`);

-- Data untuk tabel users
INSERT INTO `users` (`id`, `name`, `username`, `participant_code`, `email`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'Administrator KPM', 'admin', NULL, 'admin@catkpm.local', '$2y$12$SrFtVKQbpvhuEp3XAodT4uhFXGq0v6csO9Yyu8WSIRHpF0vBe7W0C', 'admin', 1, NULL, NULL, '2026-11-04 09:53:21', '2026-11-04 09:53:21');
INSERT INTO `users` (`id`, `name`, `username`, `participant_code`, `email`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES (2, 'Peserta 01', 'peserta01', 'PMR-001', NULL, '$2y$12$Z4i/LWsjDhPDyrOgWwwnTeEUdbbjzelgOhZtuxqFim6RK1LNX4.0a', 'participant', 1, NULL, NULL, '2026-11-04 09:53:22', '2026-11-04 09:53:22');
INSERT INTO `users` (`id`, `name`, `username`, `participant_code`, `email`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES (3, 'Peserta 02', 'peserta02', 'PMR-002', NULL, '$2y$12$q7k8FI0MtOl6wHfTbomo..UModZ2jwmTXZ3Vpn7trmvgp3zr6JbsO', 'participant', 1, NULL, NULL, '2026-11-04 09:53:22', '2026-11-04 09:53:22');
INSERT INTO `users` (`id`, `name`, `username`, `participant_code`, `email`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES (4, 'Peserta 03', 'peserta03', 'PMR-003', NULL, '$2y$12$M9FQtE8JJWIao1UT9ImRYeT35kBmvfgZ5gr7o0wKwTIV5egHTE5bi', 'participant', 1, NULL, NULL, '2026-11-04 09:53:22', '2026-11-04 09:53:22');

-- Data untuk tabel categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'Kepalangmerahan', 'kepalangmerahan', 'Materi seputar sejarah, prinsip dasar, dan gerakan kepalangmerahan.', 1, '2026-11-04 09:53:21', '2026-11-04 09:53:21');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'HPI', 'hpi', 'Materi seputar Hukum Perikemanusiaan Internasional dan Konvensi Jenewa.', 2, '2026-11-04 09:53:21', '2026-11-04 09:53:21');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'Safer Access', 'safer-access', 'Materi kerangka kerja Safer Access (Akses Lebih Aman) dan operasional.', 3, '2026-11-04 09:53:21', '2026-11-04 09:53:21');

-- Data untuk tabel questions (100 Soal: 40 Kepalangmerahan, 30 HPI, 30 Safer Access)
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (1, 1, '1', 'Perang Krimea terjadi pada tahun 1853–1856 yang melibatkan pertempuran antara...', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (2, 1, '1', 'Siapakah tokoh pelopor keperawatan modern yang dikenal dengan julukan \'The Lady with The Lamp\' atas jasanya merawat prajurit pada Perang Krimea?', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (3, 1, '1', 'Tanggal berapakah hari lahir Florence Nightingale yang kemudian ditetapkan dan diperingati sebagai Hari Perawat Sedunia?', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (4, 1, '1', 'Di manakah sekolah perawat pertama yang didirikan oleh Florence Nightingale menggunakan dana bantuan Dana Nightingale?', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (5, 1, '1', 'Buku pedoman keperawatan karya Florence Nightingale yang terbit pada tahun 1860 dan dijadikan kurikulum sekolah perawat berjudul...', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (6, 1, '1', 'Pertempuran Solferino yang menjadi peristiwa penting lahirnya gerakan kepalangmerahan berlangsung pada tanggal...', NULL, 'published', '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (7, 1, '1', 'Pertempuran Solferino terjadi di kota Solferino, provinsi Lombardia (Italia Utara), yang mempertemukan pasukan perang antara...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (8, 1, '1', 'Siapakah pengusaha berkebangsaan Swiss yang menyaksikan langsung penderitaan puluhan ribu prajurit di medan pertempuran Solferino?', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (9, 1, '1', 'Kalimat atau slogan terkenal yang diserukan Jean Henry Dunant bersama penduduk setempat saat menolong seluruh korban tanpa membedakan kawan maupun lawan adalah...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (10, 1, '1', 'Buku karya Jean Henry Dunant yang terbit pada tahun 1862 dan memuat pengalamannya serta gagasan kemanusiaan berjudul...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (11, 1, '1', 'Dua gagasan utama yang diajukan oleh Jean Henry Dunant dalam bukunya Un Souvenir de Solferino adalah...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (12, 1, '1', 'Berapakah jumlah anggota komite awal bentukan GPWS (Geneva Society for Public Welfare) yang memperjuangkan gagasan Henry Dunant hingga dikenal sebagai \'Komite Lima\'?', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (13, 1, '1', 'Siapakah jenderal yang ditunjuk sebagai ketua dalam Komite Tetap Internasional untuk Pertolongan Prajurit yang Terluka pada 17 Februari 1863?', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (14, 1, '1', 'Pada konferensi internasional di Paris tahun 1867, sebutan resmi apakah yang mulai diperkenalkan dan disepakati untuk lembaga kemanusiaan internasional tersebut?', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (15, 1, '1', 'Tokoh yang memprakarsai berdirinya Federasi Palang Merah (Liga Perhimpunan Nasional Palang Merah / IFRC) pada 5 Mei 1919 di Paris adalah...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (16, 1, '1', 'Berdasarkan Statuta yang disahkan pada Konferensi Internasional tahun 1928 di Den Haag, tiga komponen Gerakan Internasional Palang Merah dan Bulan Sabit Merah adalah...', NULL, 'published', '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (17, 1, '1', 'Sebelum lambang universal diadopsi, kesatuan medis militer memiliki tanda pengenal berbeda di Eropa; Austria menggunakan warna kuning, Italia putih, dan Prancis berwarna...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (18, 1, '1', 'Lambang Palang Merah di atas dasar putih yang diadopsi pada Konferensi Jenewa 1863 dan 1864 dibuat sebagai penghormatan terhadap negara Swiss dengan bentuk...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (19, 1, '1', 'Lambang Bulan Sabit Merah pertama kali digunakan dan diajukan oleh Kesultanan Ottoman dalam peristiwa...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (20, 1, '1', 'Tujuh Prinsip Dasar Gerakan Palang Merah dan Bulan Sabit Merah (Wina 1965) dikelompokkan ke dalam tiga kategori, yaitu...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (21, 2, '1', 'Hukum Perikemanusiaan Internasional (HPI) adalah cabang hukum internasional yang bertujuan untuk...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (22, 2, '1', 'Di lingkungan Palang Merah Indonesia dan internasional, istilah lain yang sepadan dengan Hukum Perikemanusiaan Internasional adalah...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (23, 2, '1', 'Konvensi Jenewa I tanggal 12 Agustus 1949 memberikan perlindungan hukum khusus kepada...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (24, 2, '1', 'Perlindungan bagi korban, orang sakit, personel kesehatan, serta korban kapal karam dari angkatan bersenjata di laut diatur dalam...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (25, 2, '1', 'Ketentuan komprehensif mengenai perlakuan manusiawi, fasilitas tempat tinggal, makanan, serta perlindungan bagi tawanan perang diatur dalam...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (26, 2, '1', 'Konvensi Jenewa IV tahun 1949 berfokus pada perlindungan terhadap...', NULL, 'published', '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (27, 2, '1', 'Protokol Tambahan I tahun 1977 pada Konvensi Jenewa 1949 mengatur tentang perlindungan korban dalam...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (28, 2, '1', 'Protokol Tambahan II tahun 1977 secara spesifik dirancang untuk diterapkan pada situasi...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (29, 2, '1', 'Protokol Tambahan III tahun 2005 mengesahkan lambang pelindung tambahan dalam Gerakan Palang Merah dan Bulan Sabit Merah, yaitu...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (30, 2, '1', 'Prinsip fundamental HPI yang mewajibkan pihak berkonflik membedakan kombatan dari penduduk sipil serta sasaran militer dari objek sipil disebut...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (31, 2, '1', 'Prinsip Pembatasan (Limitation) dalam HPI menegaskan bahwa...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (32, 2, '1', 'Penggunaan lambang perlindungan Palang Merah atau pengibaran bendera putih tanda menyerah sebagai tipu muslihat untuk menyerang musuh dilarang oleh HPI berdasarkan prinsip...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (33, 2, '1', 'Kapan Hukum Perikemanusiaan Internasional (HPI) mulai berlaku?', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (34, 2, '1', 'Salah satu perbedaan pokok antara HPI dan Hak Asasi Manusia (HAM) menurut materi adalah...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (35, 2, '1', 'Keikutsertaan Pemerintah Republik Indonesia dalam Konvensi-Konvensi Jenewa 12 Agustus 1949 disahkan melalui dasar hukum nasional berupa...', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (36, 3, '1', 'Apakah yang dimaksud dengan Safer Access (Akses Lebih Aman) menurut pedoman PMI?', NULL, 'published', '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (37, 3, '1', 'Kode Perilaku (Code of Conduct) dalam kegiatan bantuan kemanusiaan merupakan rumusan kesepakatan antara berapa badan kemanusiaan internasional?', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (38, 3, '1', 'Code of Conduct untuk operasi bantuan bencana dan kemanusiaan terdiri atas berapa prinsip dasar dan annex?', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (39, 3, '1', 'Prinsip dasar nomor 1 dalam Code of Conduct menyatakan bahwa...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (40, 3, '1', 'Berdasarkan Code of Conduct, bantuan kemanusiaan diberikan tanpa membedakan ras, agama, atau kebangsaan, dan semata-mata diperhitungkan berdasarkan...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (41, 3, '1', 'Berapakah jumlah pilar utama yang menyusun kerangka kerja Safer Access bagi PMI?', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (42, 3, '1', 'Pada pilar pertama Safer Access, yaitu \'Penerimaan terhadap Organisasi\', hal mendasar yang harus dipastikan adalah...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (43, 3, '1', 'Mengapa pilar \'Penerimaan terhadap Individu dan Tingkah Laku Pribadi\' sangat ditekankan dalam Safer Access?', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (44, 3, '1', 'Pada pilar \'Identifikasi\' Safer Access, langkah penting dalam melindungi sukarelawan dan aset PMI di lapangan adalah...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (45, 3, '1', 'Dalam pilar \'Komunikasi Internal\', aliran informasi di lingkungan Gerakan Palang Merah hendaknya memiliki empat sifat, yaitu...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (46, 3, '1', 'Dalam pilar \'Komunikasi Eksternal\', peraturan emas (golden rule) yang wajib dipatuhi oleh seluruh anggota Palang Merah adalah...', NULL, 'published', '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (47, 3, '1', 'Terkait pilar \'Peraturan Keamanan\' (Security Rules) dalam Safer Access, ketentuan yang harus dipenuhi adalah...', NULL, 'published', '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (48, 3, '1', 'Komponen penting yang termasuk dalam pilar \'Tindakan Perlindungan\' pada kerangka kerja Safer Access adalah...', NULL, 'published', '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (49, 3, '1', 'Pengesahan dan pengakuan Perhimpunan Nasional Palang Merah Indonesia oleh Pemerintah Republik Indonesia tertuang dalam...', NULL, 'published', '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (50, 3, '1', 'Tugas pokok dan pemberian mandat kemanusiaan kepada PMI pada waktu terjadi bencana dan peperangan diatur dalam...', NULL, 'published', '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (51, 1, '1', 'Florence Nightingale meninggal dunia pada tanggal 13 Agustus 1910 pada usia 90 tahun dan dimakamkan di...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (52, 1, '1', 'Pada tahun 1869, Florence Nightingale bersama tokoh medis wanita ternama mendirikan Universitas Medis Wanita. Tokoh tersebut adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (53, 1, '1', 'Jean Henry Dunant, tokoh perintis Gerakan Palang Merah Internasional, lahir di kota Jenewa, Swiss pada tanggal...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (54, 1, '1', 'Siapakah nama kedua orang tua dari Jean Henry Dunant?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (55, 1, '1', 'Jean Henry Dunant wafat pada tanggal 30 Oktober 1910 dan dimakamkan di kota...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (56, 1, '1', 'Dalam perjalanan bisnisnya pada Juni 1859, Jean Henry Dunant melintasi Solferino dengan tujuan utama untuk menemui seorang pemimpin negara, yaitu...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (57, 1, '1', 'Slogan kemanusiaan \'Tutti Fratelli\' (Kita semua bersaudara) dicetuskan oleh kaum perempuan di kota dekat Solferino saat merawat seluruh korban luka tanpa membedakan pihak, yaitu di...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (58, 1, '1', 'Berapa banyak eksemplar buku \'Un Souvenir de Solferino\' karya Henry Dunant yang dicetak pertama kali pada tahun 1862 atas biayanya sendiri?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (59, 1, '1', 'Presiden Geneva Society for Public Welfare (GPWS) yang berprofesi sebagai ahli hukum dan mengangkat ide Dunant dalam pertemuan 9 Februari 1863 adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (60, 1, '1', 'Meskipun Henry Dunant bukan anggota resmi GPWS, dalam susunan \'Komite Lima\' ia dipercaya mengemban jabatan sebagai...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (61, 1, '1', 'Berikut ini adalah tokoh-tokoh yang termasuk dalam \'Komite Lima\' bentukan Februari 1863 di Jenewa, KECUALI...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (62, 1, '1', 'Di manakah kantor pusat Federasi Internasional Perhimpunan Palang Merah dan Bulan Sabit Merah (IFRC) berkedudukan?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (63, 1, '1', 'Berapakah jumlah anggota Dewan Eksekutif Komite Internasional Palang Merah (ICRC) yang seluruhnya berstatus warga negara Swiss?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (64, 1, '1', 'Lambang Singa dan Matahari Merah pernah diakui dalam Konvensi Jenewa 1949 sebagai lambang pembeda resmi yang dipilih dan digunakan oleh negara...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (65, 1, '1', 'Berdasarkan Konvensi Jenewa dan pedoman kepalangmerahan, lambang Palang Merah memiliki dua fungsi pokok, yaitu...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (66, 1, '1', 'Ciri khas penggunaan lambang Palang Merah sebagai tanda pengenal pada masa damai adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (67, 1, '1', 'Penyalahgunaan lambang kepalangmerahan yang berupa penggunaan warna dan bentuk yang mirip serta disertai penambahan tulisan atau gambar lain disebut...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (68, 1, '1', 'Tindakan menggunakan lambang Palang Merah di masa perang untuk melindungi personel kombatan militer atau menyamarkan perlengkapan perang dikategorikan sebagai...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (69, 1, '1', 'Payung hukum nasional Republik Indonesia yang mengatur tentang penyelenggaraan Kepalangmerahan serta penggunaan dan perlindungan lambang adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (70, 1, '1', 'Prinsip Dasar yang menegaskan bahwa di dalam suatu negara hanya boleh ada satu Perhimpunan Palang Merah atau Bulan Sabit Merah yang terbuka untuk semua orang adalah prinsip...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (71, 2, '1', 'Cabang Hukum Perikemanusiaan Internasional yang secara khusus dibentuk untuk melindungi personel militer yang tidak lagi bertempur serta penduduk sipil yang tidak terlibat aktif dalam sengketa disebut...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (72, 2, '1', 'Cabang Hukum Perikemanusiaan Internasional yang menentukan hak dan kewajiban pihak bertikai dalam melaksanakan operasi militer serta membatasi cara dan sarana penyerangan adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (73, 2, '1', 'Pemisahan antara Hukum Jenewa dan Hukum Den Haag kini tinggal bernilai sejarah dan edukasi setelah kedua cabang tersebut dipadukan secara komprehensif melalui adopsi...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (74, 2, '1', 'Dalam sejarah kodifikasi aturan perang, instruksi tertulis pertama yang dikeluarkan pemerintah untuk pasukannya di medan perang selama Perang Saudara Amerika (1863) dikenal dengan nama...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (75, 2, '1', 'Prinsip HPI yang menyatakan bahwa hak pihak bertikai untuk memilih cara dan alat perang tidaklah tanpa batas, serta melarang senjata yang mengakibatkan kehancuran melampaui batas adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (76, 2, '1', 'Prinsip dalam HPI yang menuntut terpeliharanya keseimbangan antara kepentingan kebutuhan militer di satu pihak dengan tuntutan kemanusiaan di pihak lain disebut...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (77, 2, '1', 'Istilah dalam hukum internasional bagi prajurit atau kombatan yang sudah tidak berdaya karena terluka, sakit, tertawan, atau menyerah sehingga mutlak dilarang diserang adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (78, 2, '1', 'Berdasarkan aturan dasar HPI, manakah di antara tindakan berikut yang mutlak dilarang dilakukan terhadap orang-orang yang dilindungi?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (79, 2, '1', 'Dalam kaidah HPI, penggunaan senjata pembakar kimia, racun biologi, dan senjata pemusnah massal dilarang karena bertentangan dengan prinsip pembatasan dan prinsip...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (80, 2, '1', 'Pada Perang Dunia II (1939–1945), angka kematian penduduk sipil dan personel militer mencapai perbandingan seimbang (1:1), berbeda dari Perang Dunia I yang rasio korban sipilnya hanya...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (81, 2, '1', 'Sebagai tanggapan atas penderitaan akibat perang berskala besar pada Perang Dunia I, diadopsi Protokol Jenewa tahun 1925 yang secara spesifik melarang penggunaan...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (82, 2, '1', 'Dalam rangka memastikan ditaatinya HPI oleh pihak-pihak yang berkonflik, mandat ICRC di lapangan menitikberatkan pada pendekatan...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (83, 2, '1', 'Ketentuan hukum di Indonesia yang mengatur tentang pemakaian/penggunaan tanda dan kata-kata \'Palang Merah\' tertuang dalam...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (84, 2, '1', 'Panitia Tetap (Pantap) Hukum Humaniter yang dibentuk oleh Menteri Kehakiman RI pada tahun 1980 mengemban tugas pokok untuk...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (85, 2, '1', 'Dewan Keamanan PBB pernah membentuk dua pengadilan pidana internasional ad hoc untuk menuntut kejahatan perang dan pelanggaran berat HPI dalam kasus pertikaian di...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (86, 3, '1', 'Berdasarkan Prinsip ke-2 Code of Conduct, peranan penting kelompok manakah yang wajib diakui, didukung, dan didayagunakan dalam penyelenggaraan bantuan kemanusiaan?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (87, 3, '1', 'Prinsip ke-3 dalam Code of Conduct secara tegas melarang pemberian bantuan kemanusiaan digunakan untuk...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (88, 3, '1', 'Agar organisasi kemanusiaan tidak menjadi instrumen kebijakan luar negeri negara donor (Prinsip ke-4 Code of Conduct), langkah yang wajib dilakukan adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (89, 3, '1', 'Prinsip ke-5 Code of Conduct mewajibkan setiap badan kemanusiaan dalam melaksanakan operasi tanggap darurat untuk selalu...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (90, 3, '1', 'Berdasarkan Prinsip ke-6 Code of Conduct, strategi yang tepat dalam membangun respons bencana sesuai kapasitas setempat adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (91, 3, '1', 'Tujuan utama dari Prinsip ke-8 Code of Conduct, yaitu memberi bantuan yang mengurangi kerentanan di kemudian hari, adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (92, 3, '1', 'Berdasarkan prinsip akuntabilitas (Prinsip ke-9 Code of Conduct), organisasi pemberi bantuan wajib mempertanggungjawabkan kegiatannya kepada dua pihak, yaitu...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (93, 3, '1', 'Dalam aktivitas promosi, peliputan media, dan informasi publik (Prinsip ke-10 Code of Conduct), organisasi kemanusiaan berkewajiban untuk...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (94, 3, '1', 'Secara umum, langkah-langkah keamanan (security measures) dalam panduan operasional Safer Access disusun untuk mencapai 3 sasaran utama, yaitu...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (95, 3, '1', 'Dalam prinsip \'Keterlibatan Secara Sukarela\' pada kerangka kerja Safer Access, setiap petugas atau relawan Palang Merah memiliki hak mendasar untuk...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (96, 3, '1', 'Konsekuensi berbahaya yang dapat dialami apabila PMI tidak melakukan langkah persiapan Safer Access pada masa damai adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (97, 3, '1', 'Pada pilar \'Penerimaan terhadap Organisasi\' (Acceptance of Organization), syarat mutlak agar relawan PMI dapat diterima dengan aman oleh seluruh pihak bertikai adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (98, 3, '1', 'Mengapa pilar \'Penerimaan terhadap Individu dan Tingkah Laku Pribadi\' sangat krusial dalam kerangka kerja keselamatan sukarelawan PMI?', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (99, 3, '1', 'Pada pilar \'Identifikasi\' kerangka Safer Access, sarana perlindungan yang wajib dipahami dan dimiliki oleh personel PMI di lapangan mencakup...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (100, 3, '1', 'Keuntungan paling mendasar bagi jajaran Palang Merah Indonesia dalam menerapkan kerangka kerja Safer Access secara berkelanjutan adalah...', NULL, 'published', '2026-11-06 10:00:00', '2026-11-06 10:00:00');

-- Data untuk tabel question_options (400 Pilihan Jawaban A, B, C, D)
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 1, 'A', 'Kekaisaran Rusia melawan sekutu (Prancis, Britania Raya, Kerajaan Sardinia, dan Kesultanan Utsmaniyah)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 1, 'B', 'Prancis melawan Kekaisaran Austria', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 1, 'C', 'Prusia melawan Kekaisaran Rusia dan Britania Raya', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 1, 'D', 'Kekaisaran Romawi Suci melawan Kesultanan Utsmaniyah', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 2, 'A', 'Clara Barton', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 2, 'B', 'Elizabeth Blackwell', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 2, 'C', 'Florence Nightingale', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 2, 'D', 'Mother Teresa', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 3, 'A', '8 Mei', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 3, 'B', '12 Mei', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 3, 'C', '24 Juni', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 3, 'D', '17 September', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (13, 4, 'A', 'Geneva General Hospital di Swiss', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (14, 4, 'B', 'St. Thomas Hospital di London', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (15, 4, 'C', 'Hotel-Dieu Hospital di Paris', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (16, 4, 'D', 'Charite Hospital di Berlin', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (17, 5, 'A', 'A Memory of Solferino', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (18, 5, 'B', 'Principles of Nursing', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (19, 5, 'C', 'Notes on Nursing (Catatan Tentang Perawatan)', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (20, 5, 'D', 'The Art of Healing', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (21, 6, 'A', '8 Mei 1828', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (22, 6, 'B', '24 Juni 1859', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (23, 6, 'C', '17 Februari 1863', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (24, 6, 'D', '22 Agustus 1864', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (25, 7, 'A', 'Prancis melawan Austria', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (26, 7, 'B', 'Rusia melawan Britania Raya', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (27, 7, 'C', 'Italia melawan Kesultanan Utsmaniyah', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (28, 7, 'D', 'Jerman melawan Prancis', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (29, 8, 'A', 'Gustave Moynier', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (30, 8, 'B', 'Jean Henry Dunant', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (31, 8, 'C', 'Guillaume-Henri Dufour', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (32, 8, 'D', 'Henry Davison', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (33, 9, 'A', 'Inter Arma Caritas', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (34, 9, 'B', 'Per Humanitatem ad Pacem', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (35, 9, 'C', 'Siamo Tutti Fratelli', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (36, 9, 'D', 'Veni Vidi Vici', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (37, 10, 'A', 'Notes on Nursing', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (38, 10, 'B', 'Un Souvenir de Solferino (Kenangan dari Solferino)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (39, 10, 'C', 'The Red Cross Movement', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (40, 10, 'D', 'Humanity in Warfare', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (41, 11, 'A', 'Membentuk perhimpunan bantuan sukarela di setiap negara pada masa damai dan membentuk perjanjian internasional perlindungan korban perang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (42, 11, 'B', 'Menghapus dinas militer wajib dan melarang seluruh persenjataan modern', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (43, 11, 'C', 'Mendirikan rumah sakit militer tetap di Jenewa dan mengganti seluruh sistem medis negara', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (44, 11, 'D', 'Membentuk pasukan penjaga perdamaian dunia dan memungut pajak perang internasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (45, 12, 'A', '3 orang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (46, 12, 'B', '4 orang', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (47, 12, 'C', '5 orang', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (48, 12, 'D', '7 orang', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (49, 13, 'A', 'Jenderal Guillaume-Henri Dufour', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (50, 13, 'B', 'Gustave Moynier', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (51, 13, 'C', 'Dr. Louis Appia', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (52, 13, 'D', 'Dr. Theodore Maunoir', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (53, 14, 'A', 'International Relief League', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (54, 14, 'B', 'Palang Merah Internasional', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (55, 14, 'C', 'Liga Bangsa-Bangsa', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (56, 14, 'D', 'United Nations Humanitarian Board', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (57, 15, 'A', 'Jean Henry Dunant', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (58, 15, 'B', 'Gustave Moynier', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (59, 15, 'C', 'Henry Davison', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (60, 15, 'D', 'Dr. Buntaran Martoatmodjo', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (61, 16, 'A', 'ICRC, IFRC, dan Perhimpunan-Perhimpunan Nasional (PM/BSM)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (62, 16, 'B', 'PBB, WHO, dan UNICEF', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (63, 16, 'C', 'Mahkamah Internasional, ICRC, dan UNESCO', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (64, 16, 'D', 'Kementerian Sosial, PMI, dan BASARNAS', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (65, 17, 'A', 'Biru', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (66, 17, 'B', 'Hijau', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (67, 17, 'C', 'Hitam', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (68, 17, 'D', 'Merah', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (69, 18, 'A', 'Mengikuti lambang kerajaan Inggris', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (70, 18, 'B', 'Kebalikan warna dari bendera nasional Swiss', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (71, 18, 'C', 'Gabungan bendera Prancis dan Austria', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (72, 18, 'D', 'Simbol keagamaan abad pertengahan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (73, 19, 'A', 'Pertempuran Solferino 1859', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (74, 19, 'B', 'Perang Balkan 1876', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (75, 19, 'C', 'Perang Krimea 1853', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (76, 19, 'D', 'Konferensi Jenewa 1949', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (77, 20, 'A', 'Prinsip Substantif (Utama), Derivatif (Turunan), dan Organis', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (78, 20, 'B', 'Prinsip Dasar, Prinsip Tambahan, dan Prinsip Khusus', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (79, 20, 'C', 'Prinsip Militer, Sipil, dan Medis', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (80, 20, 'D', 'Prinsip Internasional, Regional, dan Nasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (81, 21, 'A', 'Menentukan pihak yang memenangkan pertempuran', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (82, 21, 'B', 'Membatasi akibat pertikaian bersenjata, melindungi korban perang, serta membatasi sarana dan metode berperang', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (83, 21, 'C', 'Menghapus keberadaan angkatan militer di setiap negara berdaulat', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (84, 21, 'D', 'Mengatur urusan perdagangan antarnegara di masa damai', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (85, 22, 'A', 'Hukum Pidana Internasional dan Hukum Dagang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (86, 22, 'B', 'Hukum Perang (Law of War) dan Hukum Konflik Bersenjata (Law of Armed Conflict)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (87, 22, 'C', 'Hukum Tata Negara Darurat dan Hukum Agraria', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (88, 22, 'D', 'Hukum Laut Internasional dan Hukum Angkasa', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (89, 23, 'A', 'Anggota angkatan bersenjata di darat yang terluka dan sakit, serta petugas medis dan rohani', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (90, 23, 'B', 'Tawanan perang di kamp tahanan militer', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (91, 23, 'C', 'Penduduk sipil yang berada di wilayah pendudukan musuh', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (92, 23, 'D', 'Pasukan angkatan laut yang mengalami kapal karam di lautan bebas', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (93, 24, 'A', 'Konvensi Jenewa I tahun 1949', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (94, 24, 'B', 'Konvensi Jenewa II tahun 1949', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (95, 24, 'C', 'Konvensi Jenewa III tahun 1949', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (96, 24, 'D', 'Konvensi Jenewa IV tahun 1949', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (97, 25, 'A', 'Konvensi Den Haag 1907', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (98, 25, 'B', 'Konvensi Jenewa III tahun 1949', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (99, 25, 'C', 'Protokol Tambahan II tahun 1977', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (100, 25, 'D', 'Statuta Roma 1998', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (101, 26, 'A', 'Senjata dan amunisi militer', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (102, 26, 'B', 'Pasukan infantri dan kavaleri tempur', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (103, 26, 'C', 'Penduduk sipil di waktu perang dan di wilayah pendudukan', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (104, 26, 'D', 'Awak pesawat tempur udara', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (105, 27, 'A', 'Pertikaian bersenjata internasional (international armed conflict)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (106, 27, 'B', 'Kerusuhan demonstrasi sipil dalam negeri', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (107, 27, 'C', 'Aksi kriminalitas terisolasi', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (108, 27, 'D', 'Konflik perbatasan antarprovinsi', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (109, 28, 'A', 'Pertikaian bersenjata internasional antarnegara', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (110, 28, 'B', 'Pertikaian bersenjata non-internasional (internal di dalam satu wilayah negara)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (111, 28, 'C', 'Operasi militer gabungan pasukan PBB', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (112, 28, 'D', 'Ekspedisi eksplorasi laut lepas', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (113, 29, 'A', 'Lambang Singa dan Matahari Merah', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (114, 29, 'B', 'Lambang Kristal Merah di atas dasar putih', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (115, 29, 'C', 'Lambang Merpati Putih', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (116, 29, 'D', 'Lambang Perisai Biru', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (117, 30, 'A', 'Prinsip Kemanusiaan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (118, 30, 'B', 'Prinsip Proporsionalitas', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (119, 30, 'C', 'Prinsip Pembedaan (Distinction)', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (120, 30, 'D', 'Prinsip Kesatriaan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (121, 31, 'A', 'Jumlah prajurit yang ikut perang harus dibatasi paling banyak seribu orang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (122, 31, 'B', 'Hak para pihak bertikai untuk memilih sarana dan cara berperang tidaklah tak terbatas', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (123, 31, 'C', 'Hanya negara anggota tetap Dewan Keamanan PBB yang boleh berperang', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (124, 31, 'D', 'Bantuan medis hanya boleh diberikan pada siang hari', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (125, 32, 'A', 'Prinsip Kesatriaan (Chivalry)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (126, 32, 'B', 'Prinsip Kepentingan Militer', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (127, 32, 'C', 'Prinsip Kesemestaan', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (128, 32, 'D', 'Prinsip Kemandirian', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (129, 33, 'A', 'Berlaku setiap saat baik masa damai maupun masa perang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (130, 33, 'B', 'Hanya berlaku pada saat suatu konflik bersenjata dimulai', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (131, 33, 'C', 'Berlaku saat pemilihan umum presiden berlangsung', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (132, 33, 'D', 'Hanya berlaku setelah ada putusan pengadilan internasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (133, 34, 'A', 'HPI berlaku dalam situasi sengketa bersenjata, sedangkan HAM melindungi individu setiap saat (masa damai maupun perang)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (134, 34, 'B', 'HPI dibuat oleh PBB sedangkan HAM dibuat oleh Palang Merah', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (135, 34, 'C', 'HAM hanya berlaku untuk kombatan tentara sedangkan HPI berlaku untuk pejabat negara', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (136, 34, 'D', 'HPI melarang seluruh jenis peradilan militer sedangkan HAM mewajibkannya', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (137, 35, 'A', 'Undang-Undang No. 59 Tahun 1958', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (138, 35, 'B', 'UUD 1945 Pasal 33', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (139, 35, 'C', 'Peraturan Pemerintah No. 10 Tahun 1970', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (140, 35, 'D', 'Instruksi Presiden No. 5 Tahun 1985', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (141, 36, 'A', 'Kerangka kerja yang disusun agar PMI dapat memiliki akses yang lebih baik terhadap populasi terdampak dan dapat bekerja lebih aman dalam situasi bencana dan konflik', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (142, 36, 'B', 'Sistem keamanan kata sandi dan hak akses jaringan server komputer', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (143, 36, 'C', 'Standar operasional prosedur pengamanan gedung markas pusat dari kebakaran', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (144, 36, 'D', 'Kebijakan pembatasan relawan perempuan dalam kegiatan operasional lapangan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (145, 37, 'A', '3 badan kemanusiaan internasional', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (146, 37, 'B', '5 badan kemanusiaan internasional', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (147, 37, 'C', '7 badan kemanusiaan internasional', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (148, 37, 'D', '12 badan kemanusiaan internasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (149, 38, 'A', '5 prinsip dasar dan 1 annex', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (150, 38, 'B', '7 prinsip dasar dan 2 annex', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (151, 38, 'C', '10 prinsip dasar dan 3 annex', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (152, 38, 'D', '15 prinsip dasar dan 5 annex', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (153, 39, 'A', 'Kewajiban kemanusiaan adalah prioritas utama (The humanitarian imperative comes first)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (154, 39, 'B', 'Bantuan kemanusiaan harus menguntungkan pihak donor', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (155, 39, 'C', 'Organisasi kemanusiaan wajib mengikuti arahan partai politik penguasa', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (156, 39, 'D', 'Seluruh bantuan harus dibagikan dalam bentuk uang tunai', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (157, 40, 'A', 'Kedekatan hubungan kekerabatan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (158, 40, 'B', 'Tingkat popularitas daerah bencana di media massa', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (159, 40, 'C', 'Kebutuhan korban semata secara proporsional', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (160, 40, 'D', 'Jumlah donasi yang disetor ke kas negara', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (161, 41, 'A', '4 Pilar', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (162, 41, 'B', '5 Pilar', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (163, 41, 'C', '7 Pilar', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (164, 41, 'D', '10 Pilar', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (165, 42, 'A', 'PMI harus dipandang netral, independen, mandiri, dan lambangnya dihormati oleh semua pihak', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (166, 42, 'B', 'PMI harus berafiliasi dengan salah satu kelompok militer terkuat', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (167, 42, 'C', 'Seluruh relawan harus mengenakan seragam militer bersenjata', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (168, 42, 'D', 'Markas PMI tidak boleh menerima bantuan donor luar negeri', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (169, 43, 'A', 'Karena anggota relawan berhak bertindak bebas tanpa memikirkan organisasi', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (170, 43, 'B', 'Karena tingkah laku seseorang dapat berpengaruh langsung terhadap citra umum PMI dan Gerakan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (171, 43, 'C', 'Untuk memastikan seluruh relawan memiliki keyakinan politik yang seragam', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (172, 43, 'D', 'Agar sukarelawan dapat terlibat aktif dalam perdebatan partisan di lapangan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (173, 44, 'A', 'Menyembunyikan seluruh tanda pengenal agar tidak diketahui umum', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (174, 44, 'B', 'Penggunaan lambang Palang Merah secara tepat sebagai tanda pengenal dan tanda perlindungan serta membawa kartu pengenal pribadi', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (175, 44, 'C', 'Mengganti lambang Palang Merah dengan bendera partai lokal', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (176, 44, 'D', 'Memasang senjata api di setiap kendaraan ambulans', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (177, 45, 'A', 'Cepat, akurat, terpercaya, dan mengalir', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (178, 45, 'B', 'Rahasia, tertutup, lambat, dan terbatas', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (179, 45, 'C', 'Bersifat komersial, berbayar, bebas, dan spekulatif', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (180, 45, 'D', 'Provokatif, persuasif, politis, dan sensasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (181, 46, 'A', 'Menyampaikan opini pribadi kepada media massa tentang pihak yang bersalah', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (182, 46, 'B', 'Menjaga ketidak-memihakan agar tidak menimbulkan citra bahwa Gerakan berpihak atau diperalat propaganda', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (183, 46, 'C', 'Menjual dokumentasi korban konflik kepada kantor berita asing', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (184, 46, 'D', 'Membela salah satu pihak yang bertikai demi mendapatkan dana operasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (185, 47, 'A', 'Peraturan bersifat lisan dan tidak perlu ada dokumen tertulis', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (186, 47, 'B', 'Peraturan keamanan harus ditandatangani setiap anggota, diawasi pelaksanaannya, dan selalu diperbarui sesuai perkembangan situasi', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (187, 47, 'C', 'Peraturan dibuat sekali untuk selamanya dan tidak boleh diubah', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (188, 47, 'D', 'Peraturan keamanan hanya berlaku bagi staf senior dan tidak berlaku bagi relawan lapangan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (189, 48, 'A', 'Pengadaan senjata api ringan untuk regu penolong', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (190, 48, 'B', 'Tindakan perlindungan aktif/pasif, manajemen stres, dan penyediaan asuransi bagi personel', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (191, 48, 'C', 'Membangun bunker perlindungan permanen anti-nuklir di setiap desa', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (192, 48, 'D', 'Menolak masuk ke lokasi konflik apa pun keadaannya', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (193, 49, 'A', 'Keppres RI No. 25 Tahun 1950', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (194, 49, 'B', 'Keppres RI No. 100 Tahun 1999', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (195, 49, 'C', 'UU No. 1 Tahun 1945', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (196, 49, 'D', 'Perpu No. 5 Tahun 2004', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (197, 50, 'A', 'Keppres RI No. 246 Tahun 1963', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (198, 50, 'B', 'UU Ketetapan MPR No. 2 Tahun 1980', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (199, 50, 'C', 'Peraturan Menteri Kesehatan No. 12 Tahun 1990', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (200, 50, 'D', 'SK Panglima ABRI No. 4 Tahun 1975', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (201, 51, 'A', 'Katedral Westminster Abbey di London', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (202, 51, 'B', 'Gereja St. Margaret di East Wellow, Hampshire, Inggris', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (203, 51, 'C', 'Pemakaman Père Lachaise di Paris', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (204, 51, 'D', 'Katedral St. Paul di London', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (205, 52, 'A', 'Elizabeth Blackwell', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (206, 52, 'B', 'Clara Barton', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (207, 52, 'C', 'Marie Curie', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (208, 52, 'D', 'Dorothea Dix', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (209, 53, 'A', '24 Juni 1859', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (210, 53, 'B', '8 Mei 1828', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (211, 53, 'C', '17 Februari 1863', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (212, 53, 'D', '29 Oktober 1863', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (213, 54, 'A', 'Jean-Jacques Dunant dan Antoinette Dunant-Colladon', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (214, 54, 'B', 'William Dunant dan Frances Nightingale', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (215, 54, 'C', 'Gustave Dunant dan Elizabeth Colladon', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (216, 54, 'D', 'Henry Dufour dan Marguerite Moynier', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (217, 55, 'A', 'Jenewa, Swiss', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (218, 55, 'B', 'Zurich, Swiss', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (219, 55, 'C', 'Heiden, Swiss', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (220, 55, 'D', 'Paris, Prancis', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (221, 56, 'A', 'Kaisar Franz Joseph I dari Austria', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (222, 56, 'B', 'Kaisar Napoleon III dari Prancis', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (223, 56, 'C', 'Ratu Victoria dari Britania Raya', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (224, 56, 'D', 'Raja Victor Emmanuel II dari Kerajaan Sardinia', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (225, 57, 'A', 'Castiglione delle Stiviere', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (226, 57, 'B', 'San Martino', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (227, 57, 'C', 'Lombardia', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (228, 57, 'D', 'Verona', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (229, 58, 'A', '500 eksemplar', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (230, 58, 'B', '1.000 eksemplar', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (231, 58, 'C', '1.600 eksemplar', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (232, 58, 'D', '5.000 eksemplar', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (233, 59, 'A', 'Dr. Louis Appia', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (234, 59, 'B', 'Dr. Theodore Maunoir', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (235, 59, 'C', 'Gustave Moynier', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (236, 59, 'D', 'Jenderal Guillaume-Henri Dufour', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (237, 60, 'A', 'Ketua Komite', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (238, 60, 'B', 'Sekretaris Komite', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (239, 60, 'C', 'Bendahara Komite', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (240, 60, 'D', 'Penasihat Operasional Medis', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (241, 61, 'A', 'Gustave Moynier dan Dr. Louis Appia', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (242, 61, 'B', 'Dr. Theodore Maunoir dan Henry Dunant', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (243, 61, 'C', 'Jenderal Guillaume-Henri Dufour', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (244, 61, 'D', 'Henry Davison dan Clara Barton', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (245, 62, 'A', 'Paris, Prancis', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (246, 62, 'B', 'New York, Amerika Serikat', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (247, 62, 'C', 'Jenewa, Swiss', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (248, 62, 'D', 'Den Haag, Belanda', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (249, 63, 'A', '5 orang', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (250, 63, 'B', '12 orang', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (251, 63, 'C', '25 orang', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (252, 63, 'D', '50 orang', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (253, 64, 'A', 'Kesultanan Utsmaniyah (Turki)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (254, 64, 'B', 'Kekaisaran Persia (Iran)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (255, 64, 'C', 'Kerajaan Mesir', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (256, 64, 'D', 'Kekaisaran Ethiopia', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (257, 65, 'A', 'Sebagai tanda ornamen dan tanda perniagaan medis', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (258, 65, 'B', 'Sebagai tanda pengenal (identitas) dan sebagai tanda pelindung', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (259, 65, 'C', 'Sebagai tanda wilayah kedaulatan dan tanda paspor darurat', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (260, 65, 'D', 'Sebagai tanda atribut seragam dinas militer semata', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (261, 66, 'A', 'Dipasang dengan ukuran raksasa di atap markas tentara', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (262, 66, 'B', 'Berukuran relatif kecil, menunjukkan identitas personel atau kepemilikan aset/fasilitas Gerakan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (263, 66, 'C', 'Dipasang pada senjata laras panjang petugas ambulans', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (264, 66, 'D', 'Harus disandingkan dengan lambang partai politik setempat', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (265, 67, 'A', 'Peniruan (imitation)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (266, 67, 'B', 'Penggunaan tidak tepat (usurpation)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (267, 67, 'C', 'Pelanggaran berat atau perbuatan curang (perfidy)', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (268, 67, 'D', 'Pelanggaran hak cipta komersial', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (269, 68, 'A', 'Peniruan lambang (imitation)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (270, 68, 'B', 'Pelanggaran berat atau perbuatan curang (perfidy)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (271, 68, 'C', 'Hak imunitas tempur kesatuan medis', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (272, 68, 'D', 'Tindakan penyelamatan administratif', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (273, 69, 'A', 'Undang-Undang Nomor 1 Tahun 2018', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (274, 69, 'B', 'Undang-Undang Nomor 24 Tahun 2007', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (275, 69, 'C', 'Undang-Undang Nomor 36 Tahun 2009', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (276, 69, 'D', 'Undang-Undang Nomor 23 Tahun 2014', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (277, 70, 'A', 'Kemanusiaan (Humanity)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (278, 70, 'B', 'Kemandirian (Independence)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (279, 70, 'C', 'Kesatuan (Unity)', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (280, 70, 'D', 'Kesemestaan (Universality)', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (281, 71, 'A', 'Hukum Den Haag', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (282, 71, 'B', 'Hukum Jenewa (Hukum Humaniter)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (283, 71, 'C', 'Hukum Laut Internasional', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (284, 71, 'D', 'Hukum Nuremberg', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (285, 72, 'A', 'Hukum Jenewa', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (286, 72, 'B', 'Hukum Den Haag (Hukum Perang)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (287, 72, 'C', 'Hukum Pengungsi Jenewa', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (288, 72, 'D', 'Piagam Mahkamah Internasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (289, 73, 'A', 'Konvensi Den Haag 1907', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (290, 73, 'B', 'Konvensi Jenewa 1949', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (291, 73, 'C', 'Protokol Tambahan I dan II tahun 1977', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (292, 73, 'D', 'Statuta Roma 1998', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (293, 74, 'A', 'Kode Jenewa', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (294, 74, 'B', 'Deklarasi Paris', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (295, 74, 'C', 'Kode Lieber (Lieber Code)', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (296, 74, 'D', 'Kartel Solferino', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (297, 75, 'A', 'Prinsip Pencegahan Penderitaan yang Tidak Perlu (Unnecessary Suffering)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (298, 75, 'B', 'Prinsip Kenetralan Mutlak', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (299, 75, 'C', 'Prinsip Ekstrateritorialitas', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (300, 75, 'D', 'Prinsip Kedaulatan Militer', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (301, 76, 'A', 'Prinsip Proporsionalitas (Proportionality)', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (302, 76, 'B', 'Prinsip Timbal Balik (Reciprocity)', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (303, 76, 'C', 'Prinsip Kekebalan Hukum Perang', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (304, 76, 'D', 'Prinsip Pertahanan Diri Preemptif', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (305, 77, 'A', 'Persona non grata', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (306, 77, 'B', 'Hors de combat', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (307, 77, 'C', 'Belligerent', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (308, 77, 'D', 'Casus belli', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (309, 78, 'A', 'Penyanderaan, penganiayaan fisik, dan penghukuman tanpa peradilan yang sah', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (310, 78, 'B', 'Penyediaan tempat penampungan dan makanan bagi tawanan perang', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (311, 78, 'C', 'Pemberian pertolongan medis tanpa membedakan asal usul pihak musuh', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (312, 78, 'D', 'Pencatatan data identitas personel yang ditawan oleh lembaga netral', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (313, 79, 'A', 'Pembedaan (Distinction) akibat efek senjata yang menyerang membabi buta tanpa diskriminasi', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (314, 79, 'B', 'Kedaulatan ekonomi kawasan sengketa', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (315, 79, 'C', 'Keseimbangan neraca perdagangan luar negeri', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (316, 79, 'D', 'Protokol pertukaran tawanan perang', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (317, 80, 'A', '1 : 10', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (318, 80, 'B', '1 : 50', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (319, 80, 'C', '1 : 100', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (320, 80, 'D', '1 : 2', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (321, 81, 'A', 'Gas beracun dan senjata bakteriologis/kimia dalam peperangan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (322, 81, 'B', 'Meriam artileri jarak jauh', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (323, 81, 'C', 'Pesawat intai pengawas udara', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (324, 81, 'D', 'Bahan peledak dinamit konvensional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (325, 82, 'A', 'Pemberian sanksi boikot ekonomi dan politik', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (326, 82, 'B', 'Dialog konfidensial yang netral dan metode persuasi yang konstruktif', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (327, 82, 'C', 'Penuntutan pidana secara terbuka di media massa komersial', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (328, 82, 'D', 'Pengerahan operasi militer bersenjata', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (329, 83, 'A', 'Peraturan Penguasa Perang Tertinggi Nomor 1 Tahun 1962', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (330, 83, 'B', 'Maklumat Pemerintah Hindia Belanda Tahun 1930', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (331, 83, 'C', 'Dekrit Presiden Republik Indonesia 5 Juli 1959', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (332, 83, 'D', 'Ketetapan MPRS Nomor XX/MPRS/1966', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (333, 84, 'A', 'Mempersiapkan undang-undang dan peraturan implementasi Konvensi-Konvensi Jenewa di Indonesia', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (334, 84, 'B', 'Mengadili pelanggaran tata tertib prajurit militer secara perdata', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (335, 84, 'C', 'Membuka perwakilan diplomatik palang merah di luar negeri', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (336, 84, 'D', 'Menyelenggarakan latihan perang gabungan antarbangsa', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (337, 85, 'A', 'Bekas Yugoslavia dan Rwanda', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (338, 85, 'B', 'Vietnam dan Kamboja', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (339, 85, 'C', 'Kongo dan Mozambik', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (340, 85, 'D', 'Somalia dan Yaman', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (341, 86, 'A', 'Kaum perempuan / wanita', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (342, 86, 'B', 'Asosiasi pengusaha logistik swasta', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (343, 86, 'C', 'Aparat penegak hukum luar negeri', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (344, 86, 'D', 'Delegasi kamar dagang dan industri', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (345, 87, 'A', 'Memenuhi kebutuhan pokok darurat para pengungsi', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (346, 87, 'B', 'Kepentingan politik tertentu dan penyebaran/penyiaran ajaran agama', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (347, 87, 'C', 'Pengobatan massal korban cedera bencana', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (348, 87, 'D', 'Penyediaan sanitasi dan air bersih darurat', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (349, 88, 'A', 'Menjamin independensinya dan mengupayakan lebih dari satu sumber bantuan donor', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (350, 88, 'B', 'Mengikuti seluruh agenda politik dan militer negara donor', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (351, 88, 'C', 'Menghentikan seluruh kerja sama dengan lembaga bantuan internasional', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (352, 88, 'D', 'Menyalurkan logistik khusus kepada kelompok pendukung donor', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (353, 89, 'A', 'Menerapkan kebudayaan negara donor di wilayah penugasan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (354, 89, 'B', 'Menghormati kebiasaan dan adat istiadat masyarakat setempat', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (355, 89, 'C', 'Mengganti tradisi lokal masyarakat dengan sistem modern donor', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (356, 89, 'D', 'Melarang partisipasi tokoh masyarakat tradisional setempat', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (357, 90, 'A', 'Mendatangkan seluruh tenaga kerja dan material secara eksklusif dari luar negeri', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (358, 90, 'B', 'Memanfaatkan LSM lokal, tenaga sukarela setempat, serta pengadaan barang dan jasa lokal', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (359, 90, 'C', 'Menyingkirkan sumber daya masyarakat setempat karena dianggap tidak memenuhi standar', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (360, 90, 'D', 'Mengabaikan koordinasi antarlembaga demi kecepatan publikasi pribadi', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (361, 91, 'A', 'Menghindari ketergantungan berkepanjangan pada bantuan eksternal dan memperhatikan dampak kelestarian lingkungan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (362, 91, 'B', 'Memaksa korban bencana segera meninggalkan tempat penampungan sementara', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (363, 91, 'C', 'Mengurangi alokasi anggaran penanganan bencana di tahun mendatang', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (364, 91, 'D', 'Membatasi pemberian bantuan hanya bagi keluarga yang memiliki aset tanah', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (365, 92, 'A', 'Lembaga riset akademik dan pers asing', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (366, 92, 'B', 'Pihak penerima manfaat (korban yang dibantu) dan pihak donor pemberi bantuan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (367, 92, 'C', 'Partai politik setempat dan dinas perpajakan luar negeri', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (368, 92, 'D', 'Lembaga asuransi swasta dan asosiasi perbankan nasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (369, 93, 'A', 'Memandang korban sebagai manusia bermartabat serta menonjolkan upaya dan kapasitas mereka mengatasi bencana', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (370, 93, 'B', 'Mengekspos penderitaan dan luka korban secara dramatis demi menarik simpati donasi', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (371, 93, 'C', 'Menonjolkan persaingan sengit antarinstitusi kemanusiaan di media massa', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (372, 93, 'D', 'Memasang iklan komersial produk perusahaan sponsor di tenda pengungsian', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (373, 94, 'A', 'Menyerang pos perlawanan, mengamankan sandera, dan membalas serangan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (374, 94, 'B', 'Mencegah insiden, mengurangi risiko, dan membatasi kerusakan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (375, 94, 'C', 'Melatih personel tempur, menguji senjata baru, dan memperluas pos militer', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (376, 94, 'D', 'Membatasi akses media berita dan membatalkan misi kemanusiaan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (377, 95, 'A', 'Membawa senjata perlindungan diri saat bertugas di posko medis', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (378, 95, 'B', 'Menolak penugasan jika merasa situasi lapangan membahayakan keselamatannya', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (379, 95, 'C', 'Menentukan besaran honorarium sebelum berangkat ke lokasi bencana', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (380, 95, 'D', 'Menyita kendaraan warga sipil demi kelancaran operasional', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (381, 96, 'A', 'Peringkat indeks saham sektor medis akan menurun di bursa efek', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (382, 96, 'B', 'Operasi bantuan dapat terhenti serta fasilitas dan personel PMI berisiko tinggi diserang akibat rendahnya penerimaan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (383, 96, 'C', 'Peralatan medis di gudang logistik otomatis disita oleh aparat perpajakan', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (384, 96, 'D', 'Perhimpunan Palang Merah secara otomatis kehilangan badan hukum yayasan', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (385, 97, 'A', 'PMI dipandang netral, mandiri, dan tidak berpihak oleh seluruh pihak yang berkonflik', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (386, 97, 'B', 'PMI mendukung kelompok bersenjata yang menguasai wilayah tersebut', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (387, 97, 'C', 'PMI memiliki senjata pertahanan aktif di setiap posko pertolongan', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (388, 97, 'D', 'PMI menyalurkan bantuan secara eksklusif kepada kelompok mayoritas', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (389, 98, 'A', 'Karena tingkah laku seorang relawan di lapangan dapat berdampak langsung terhadap citra umum dan keselamatan seluruh anggota Gerakan', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (390, 98, 'B', 'Karena perilaku individu menentukan besaran uang saku yang diterima relawan', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (391, 98, 'C', 'Karena individu relawan bertanggung jawab melatih kesatuan militer setempat', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (392, 98, 'D', 'Karena etika pribadi menjadi satu-satunya tolak ukur kelulusan sekolah kedokteran', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (393, 99, 'A', 'Perlindungan lambang oleh hukum nasional serta kepemilikan kartu identitas resmi bagi personel', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (394, 99, 'B', 'Rompi loreng militer antipeluru tanpa tanda lambang Palang Merah', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (395, 99, 'C', 'Paspor dinas militer dari kementerian pertahanan asing', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (396, 99, 'D', 'Izin tertulis kepemilikan senjata api dari kepolisian daerah', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (397, 100, 'A', 'Menjamin perolehan hibah komersial tanpa batas dari pihak korporasi', 1, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (398, 100, 'B', 'Menurunkan angka kematian dan cedera sukarelawan/staf serta memastikan keterjangkauan bantuan bagi korban bencana dan konflik', 2, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (399, 100, 'C', 'Membebaskan seluruh personel PMI dari kewajiban mematuhi rambu-rambu hukum nasional', 3, '2026-11-04 09:40:00', '2026-11-04 09:40:00');
INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (400, 100, 'D', 'Memungkinkan PMI mengambil alih tugas-tugas kemiliteran di medan pertempuran', 4, '2026-11-04 09:40:00', '2026-11-04 09:40:00');

-- Data untuk tabel question_answer_keys (Kunci Jawaban Soal 1-100)
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (1, 1, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (2, 7, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (3, 10, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (4, 14, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (5, 19, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (6, 22, '2026-11-04 10:24:52', '2026-11-04 10:24:52');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (7, 25, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (8, 30, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (9, 35, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (10, 38, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (11, 41, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (12, 47, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (13, 49, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (14, 54, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (15, 59, '2026-11-04 10:24:53', '2026-11-04 10:24:53');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (16, 61, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (17, 68, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (18, 70, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (19, 74, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (20, 77, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (21, 82, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (22, 86, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (23, 89, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (24, 94, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (25, 98, '2026-11-04 10:24:54', '2026-11-04 10:24:54');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (26, 103, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (27, 105, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (28, 110, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (29, 114, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (30, 119, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (31, 122, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (32, 125, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (33, 130, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (34, 133, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (35, 137, '2026-11-04 10:24:55', '2026-11-04 10:24:55');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (36, 141, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (37, 147, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (38, 151, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (39, 153, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (40, 159, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (41, 163, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (42, 165, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (43, 170, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (44, 174, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (45, 177, '2026-11-04 10:24:56', '2026-11-04 10:24:56');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (46, 182, '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (47, 186, '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (48, 190, '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (49, 193, '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (50, 197, '2026-11-04 10:24:57', '2026-11-04 10:24:57');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (51, 202, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (52, 205, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (53, 210, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (54, 213, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (55, 219, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (56, 222, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (57, 225, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (58, 231, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (59, 235, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (60, 238, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (61, 244, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (62, 247, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (63, 251, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (64, 254, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (65, 258, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (66, 262, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (67, 265, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (68, 270, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (69, 273, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (70, 279, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (71, 282, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (72, 286, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (73, 291, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (74, 295, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (75, 297, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (76, 301, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (77, 306, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (78, 309, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (79, 313, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (80, 317, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (81, 321, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (82, 326, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (83, 329, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (84, 333, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (85, 337, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (86, 341, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (87, 346, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (88, 349, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (89, 354, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (90, 358, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (91, 361, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (92, 366, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (93, 369, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (94, 374, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (95, 378, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (96, 382, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (97, 385, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (98, 389, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (99, 393, '2026-11-06 10:00:00', '2026-11-06 10:00:00');
INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (100, 398, '2026-11-06 10:00:00', '2026-11-06 10:00:00');

-- Data untuk tabel exams
INSERT INTO `exams` (`id`, `created_by`, `title`, `code`, `instructions`, `total_questions`, `seconds_per_question`, `duration_minutes`, `status`, `opens_at`, `closes_at`, `created_at`, `updated_at`) VALUES (1, '1', 'CAT KPM', 'CAT-KPM-2026', 'Ujian CAT KPM terdiri dari 100 soal pilihan ganda. Waktu pengerjaan maksimal 30 detik untuk setiap soal dengan total durasi 50 menit. Navigasi satu arah; jawaban yang sudah dipilih akan terkunci dan tidak dapat diubah.', 100, 30, 50, 'active', '2026-11-03 09:53:27', '2026-11-11 09:53:27', '2026-11-04 09:53:27', '2026-11-06 10:00:00');

-- Data untuk tabel exam_categories
INSERT INTO `exam_categories` (`id`, `exam_id`, `category_id`, `question_count`, `sort_order`) VALUES (1, 1, 1, 40, 1);
INSERT INTO `exam_categories` (`id`, `exam_id`, `category_id`, `question_count`, `sort_order`) VALUES (2, 1, 2, 30, 2);
INSERT INTO `exam_categories` (`id`, `exam_id`, `category_id`, `question_count`, `sort_order`) VALUES (3, 1, 3, 30, 3);

SET FOREIGN_KEY_CHECKS=1;
