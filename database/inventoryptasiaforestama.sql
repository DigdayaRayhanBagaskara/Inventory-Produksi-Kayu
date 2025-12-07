-- Adminer 4.7.8 MySQL dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1,	'2014_10_12_000000_create_users_table',	1),
(2,	'2014_10_12_100000_create_password_resets_table',	1),
(3,	'2019_08_19_000000_create_failed_jobs_table',	1),
(4,	'2022_06_13_171949_create_stok_table',	1),
(5,	'2022_06_14_114345_create_stok_bulanan_table',	1);

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `stok`;
CREATE TABLE `stok` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uniqid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `bahan_baku` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil3p` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil5p` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` enum('kerja','libur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `stok` (`id`, `uniqid`, `tanggal`, `bahan_baku`, `hasil3p`, `hasil5p`, `total`, `keterangan`, `created_at`, `updated_at`) VALUES
(22,	'62b136ccbf6b4',	'2022-01-31',	'1640.287488',	'279.2983',	'1203.3688',	'1482.6671',	'kerja',	'2022-06-20 21:47:10',	'2022-06-20 21:47:10'),
(23,	'62b138bd07565',	'2022-02-28',	'1568.762777',	'225.588',	'1196.0545',	'1421.6425',	'kerja',	'2022-06-20 21:49:25',	'2022-06-20 21:50:29'),
(24,	'62b13957dd3cf',	'2022-03-31',	'1828.778211',	'418.0671',	'1230.7286',	'1648.7957',	'kerja',	'2022-06-20 21:51:59',	'2022-06-20 21:51:59'),
(25,	'62b13998293f0',	'2022-04-30',	'2015.604055',	'523.3531',	'1292.7293',	'1816.0824',	'kerja',	'2022-06-20 21:53:04',	'2022-06-20 21:53:04'),
(26,	'62b29e2643022',	'2021-10-31',	'2023.618214',	'308.734867',	'1523.030803',	'1831.76567',	'kerja',	'2022-06-21 23:14:22',	'2022-06-21 23:14:22');

DROP TABLE IF EXISTS `stok_bulanan`;
CREATE TABLE `stok_bulanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bulan_tahun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uniqid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `stok_bulanan` (`id`, `bulan_tahun`, `uniqid`, `created_at`, `updated_at`) VALUES
(12,	'2022-01',	'62b136ccbf6b4',	'2022-06-20 21:41:08',	'2022-06-20 21:41:08'),
(13,	'2022-02',	'62b138bd07565',	'2022-06-20 21:49:25',	'2022-06-20 21:49:25'),
(14,	'2022-03',	'62b13957dd3cf',	'2022-06-20 21:51:59',	'2022-06-20 21:51:59'),
(15,	'2022-04',	'62b13998293f0',	'2022-06-20 21:53:04',	'2022-06-20 21:53:04'),
(16,	'2021-10',	'62b29e2643022',	'2022-06-21 23:14:22',	'2022-06-21 23:14:22');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `username`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1,	'Admin',	'admin',	NULL,	'$2y$10$VlXSEGkoPMl7xZpHy4ZGRusiEBT/fUTSI6rs6VjdqLfCtrhDQ6Xl6',	NULL,	'2022-06-14 06:18:14',	'2022-06-14 06:18:14');

-- 2022-06-24 08:41:50
