<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionAnswerKey;
use App\Models\Exam;
use App\Models\ExamCategory;
use Illuminate\Support\Facades\DB;

function sqlEscape($val): string {
    if ($val === null) {
        return 'NULL';
    }
    return "'" . str_replace(["\\", "'", "\r", "\n"], ["\\\\", "\\'", "\\r", "\\n"], (string)$val) . "'";
}

// 1. Table Definitions (DDL) for MySQL
$ddl = <<<'SQL'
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

SQL;

// 2. Build Inserts
$inserts = "";

// Migrations rows
$migrations = [
    '0001_01_01_000000_create_users_table',
    '0001_01_01_000001_create_cache_table',
    '0001_01_01_000002_create_jobs_table',
    '2026_11_03_000001_create_categories_table',
    '2026_11_03_000002_create_questions_table',
    '2026_11_03_000003_create_question_options_table',
    '2026_11_03_000004_create_question_answer_keys_table',
    '2026_11_03_000005_create_exams_table',
    '2026_11_03_000006_create_exam_categories_table',
    '2026_11_03_000007_create_exam_attempts_table',
    '2026_11_03_000008_create_attempt_questions_table',
    '2026_11_03_000009_create_attempt_question_options_table',
    '2026_11_04_000001_rename_server_access_to_safer_access',
    '2026_11_04_000002_fix_question_ids_sequence',
    '2026_11_04_000003_repair_exams_and_attempts_schema',
];

$migrationSql = "INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES\n";
$migParts = [];
foreach ($migrations as $idx => $m) {
    $id = $idx + 1;
    $migParts[] = "({$id}, " . sqlEscape($m) . ", 1)";
}
$migrationSql .= implode(",\n", $migParts) . "\nON DUPLICATE KEY UPDATE `batch` = VALUES(`batch`);\n\n";

// Users
$userSql = "-- Data untuk tabel users\n";
foreach (User::orderBy('id')->get() as $u) {
    $userSql .= sprintf(
        "INSERT INTO `users` (`id`, `name`, `username`, `participant_code`, `email`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES (%s, %s, %s, %s, %s, %s, %s, %d, %s, %s, %s, %s);\n",
        $u->id,
        sqlEscape($u->name),
        sqlEscape($u->username),
        sqlEscape($u->participant_code),
        sqlEscape($u->email),
        sqlEscape($u->password),
        sqlEscape($u->role),
        $u->is_active ? 1 : 0,
        sqlEscape($u->last_login_at?->format('Y-m-d H:i:s')),
        sqlEscape($u->remember_token),
        sqlEscape($u->created_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:51'),
        sqlEscape($u->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:51')
    );
}
$userSql .= "\n";

// Categories
$catSql = "-- Data untuk tabel categories\n";
foreach (Category::orderBy('sort_order')->get() as $c) {
    $catSql .= sprintf(
        "INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (%s, %s, %s, %s, %s, %s, %s);\n",
        $c->id,
        sqlEscape($c->name),
        sqlEscape($c->slug),
        sqlEscape($c->description),
        $c->sort_order,
        sqlEscape($c->created_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:51'),
        sqlEscape($c->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:51')
    );
}
$catSql .= "\n";

// Questions
$qSql = "-- Data untuk tabel questions (100 Soal: 40 Kepalangmerahan, 30 HPI, 30 Safer Access)\n";
foreach (Question::orderBy('id')->get() as $q) {
    $qSql .= sprintf(
        "INSERT INTO `questions` (`id`, `category_id`, `created_by`, `question_text`, `explanation`, `status`, `created_at`, `updated_at`) VALUES (%d, %d, %s, %s, %s, %s, %s, %s);\n",
        $q->id,
        $q->category_id,
        sqlEscape($q->created_by ?? 1),
        sqlEscape($q->question_text),
        sqlEscape($q->explanation),
        sqlEscape($q->status ?? 'published'),
        sqlEscape($q->created_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00'),
        sqlEscape($q->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00')
    );
}
$qSql .= "\n";

// Question Options
$optSql = "-- Data untuk tabel question_options (400 Pilihan Jawaban A, B, C, D)\n";
foreach (QuestionOption::orderBy('id')->get() as $opt) {
    $optSql .= sprintf(
        "INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `sort_order`, `created_at`, `updated_at`) VALUES (%d, %d, %s, %s, %d, %s, %s);\n",
        $opt->id,
        $opt->question_id,
        sqlEscape($opt->option_label),
        sqlEscape($opt->option_text),
        $opt->sort_order,
        sqlEscape($opt->created_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00'),
        sqlEscape($opt->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00')
    );
}
$optSql .= "\n";

// Question Answer Keys
$keySql = "-- Data untuk tabel question_answer_keys (Kunci Jawaban Soal 1-100)\n";
foreach (QuestionAnswerKey::orderBy('question_id')->get() as $ak) {
    $keySql .= sprintf(
        "INSERT INTO `question_answer_keys` (`question_id`, `correct_option_id`, `created_at`, `updated_at`) VALUES (%d, %d, %s, %s);\n",
        $ak->question_id,
        $ak->correct_option_id,
        sqlEscape($ak->created_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00'),
        sqlEscape($ak->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-04 09:40:00')
    );
}
$keySql .= "\n";

// Exams
$examSql = "-- Data untuk tabel exams\n";
$exam = Exam::where('code', 'CAT-KPM-2026')->first() ?? Exam::first();
if ($exam) {
    $examSql .= sprintf(
        "INSERT INTO `exams` (`id`, `created_by`, `title`, `code`, `instructions`, `total_questions`, `seconds_per_question`, `duration_minutes`, `status`, `opens_at`, `closes_at`, `created_at`, `updated_at`) VALUES (%d, %s, %s, %s, %s, %d, %d, %d, %s, %s, %s, %s, %s);\n",
        $exam->id,
        sqlEscape($exam->created_by ?? 1),
        sqlEscape($exam->title),
        sqlEscape($exam->code),
        sqlEscape($exam->instructions),
        $exam->total_questions ?? 50,
        $exam->seconds_per_question ?? 30,
        $exam->duration_minutes ?? 25,
        sqlEscape($exam->status ?? 'active'),
        sqlEscape($exam->opens_at?->format('Y-m-d H:i:s') ?? '2026-11-02 00:00:00'),
        sqlEscape($exam->closes_at?->format('Y-m-d H:i:s') ?? '2026-11-10 23:59:59'),
        sqlEscape($exam->created_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:57'),
        sqlEscape($exam->updated_at?->format('Y-m-d H:i:s') ?? '2026-11-03 23:33:57')
    );
}
$examSql .= "\n";

// Exam Categories
$ecSql = "-- Data untuk tabel exam_categories\n";
foreach (ExamCategory::orderBy('sort_order')->get() as $ec) {
    $ecSql .= sprintf(
        "INSERT INTO `exam_categories` (`id`, `exam_id`, `category_id`, `question_count`, `sort_order`) VALUES (%d, %d, %d, %d, %d);\n",
        $ec->id,
        $ec->exam_id,
        $ec->category_id,
        $ec->question_count,
        $ec->sort_order
    );
}
$ecSql .= "\n";

// Generate cpanel_full_setup.sql
$fullSetup = $ddl . "\n" . $migrationSql . $userSql . $catSql . $qSql . $optSql . $keySql . $examSql . $ecSql . "SET FOREIGN_KEY_CHECKS=1;\n";
file_put_contents(__DIR__ . '/cpanel_full_setup.sql', $fullSetup);
echo "Generated database/cpanel_full_setup.sql (" . strlen($fullSetup) . " bytes)\n";

// Generate cpanel_import_seeds.sql
$seedsSql = "-- Dump Data Awal CAT KPM untuk cPanel phpMyAdmin\n";
$seedsSql .= "-- Termasuk 100 Soal (ID 1-100): 40 Kepalangmerahan, 30 HPI, 30 Safer Access\n";
$seedsSql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
$seedsSql .= "TRUNCATE TABLE `exam_categories`;\n";
$seedsSql .= "TRUNCATE TABLE `question_answer_keys`;\n";
$seedsSql .= "TRUNCATE TABLE `question_options`;\n";
$seedsSql .= "TRUNCATE TABLE `questions`;\n";
$seedsSql .= "TRUNCATE TABLE `categories`;\n";
$seedsSql .= "TRUNCATE TABLE `exams`;\n\n";
$seedsSql .= $userSql . $catSql . $qSql . $optSql . $keySql . $examSql . $ecSql . "SET FOREIGN_KEY_CHECKS=1;\n";
file_put_contents(__DIR__ . '/cpanel_import_seeds.sql', $seedsSql);
echo "Generated database/cpanel_import_seeds.sql (" . strlen($seedsSql) . " bytes)\n";
