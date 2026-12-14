-- ============================================================
-- SIPAS-BANGDA - CADANGAN DATABASE SISTEM PERSURATAN TERPUSAT
-- Ditjen Bina Pembangunan Daerah - Kementerian Dalam Negeri
-- Tanggal Pembuatan : 2026-11-26 14:03:24 WIB
-- Dibuat Oleh       : haidir.tupim
-- Catatan Backup    : Pencadangan manual oleh Super Admin
-- Server MySQL      : 10.4.32-MariaDB
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ------------------------------------------------------------
-- Struktur Tabel: `app_settings`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `app_settings`;
CREATE TABLE `app_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_app_settings_key` (`setting_key`),
  KEY `fk_app_settings_user` (`updated_by`),
  CONSTRAINT `fk_app_settings_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Struktur Tabel: `audit_logs`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `entity_type` varchar(80) NOT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_user_date` (`user_id`,`created_at`),
  KEY `idx_audit_entity` (`entity_type`,`entity_id`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=167 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `audit_logs` (Total 166 baris)
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
('1', '1', 'CREATE', 'units', '3', NULL, '{\"unit_code\":\"BANGDA_PEIPD\",\"unit_name\":\"Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:52:35'),
('2', '1', 'CREATE', 'units', '4', NULL, '{\"unit_code\":\"BANGDA_SUPD 1\",\"unit_name\":\"Direktur Sinkronisasi Urusan Pemerintahan Daerah I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:53:05'),
('3', '1', 'CREATE', 'units', '5', NULL, '{\"unit_code\":\"BANGDA_SUPD 2\",\"unit_name\":\"Direktur Sinkronisasi Urusan Pemerintahan Daerah II\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:53:32'),
('4', '1', 'CREATE', 'units', '6', NULL, '{\"unit_code\":\"BANGDA_SUPD 3\",\"unit_name\":\"Direktur Sinkronisasi Urusan Pemerintahan Daerah III\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:53:55'),
('5', '1', 'CREATE', 'units', '7', NULL, '{\"unit_code\":\"BANGDA_SUPD 4\",\"unit_name\":\"Direktur Sinkronisasi Urusan Pemerintahan Daerah IV\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:16'),
('6', '1', 'CREATE', 'units', '8', NULL, '{\"unit_code\":\"BANGDA_SESDITJEN\",\"unit_name\":\"Sekretaris Direktorat Jendral Bina Pembangunan Daerah\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:36'),
('7', '1', 'CREATE', 'surat_masuk', '1', NULL, '{\"nomor_agenda\":\"SM\\/ULA\\/0001\\/XI\\/2026\",\"perihal\":\"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:58:13'),
('8', '1', 'CREATE', 'disposisi', '1', NULL, '{\"surat_masuk_id\":1,\"unit_ids\":[8]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:02:31'),
('9', '1', 'UPLOAD', 'document_SURAT_MASUK', '1', NULL, '{\"entity_id\":1,\"category\":\"DISPOSISI\",\"sha256\":\"1cc89a208398e9f73f7c16fd1c51774dc232951829184dc6f416cb10f6157bb1\",\"size_bytes\":469659}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:42:50'),
('10', '1', 'TOGGLE_STATUS', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 13:43:01'),
('11', '1', 'UPDATE_USER', 'users', '1', NULL, '{\"name\":\"Ahmad Haidir\",\"username\":\"haidir.tupim\",\"roles_count\":5}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 13:58:32'),
('12', '1', 'BACKUP_DATABASE', 'system_backup', NULL, NULL, '{\"filename\":\"backup_sipasbangda_20261113_140346.sql\",\"size\":\"40.54 KB\",\"sha256\":\"830c9c7173a32cbd098d8f96680ec0203a4c326a74a1a90dbb2d6c75f97a7b0d\",\"tables_count\":22}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 14:03:46'),
('13', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 16:21:11'),
('14', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 16:30:43'),
('15', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 09:04:29'),
('16', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 10:08:22'),
('17', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 10:08:29'),
('18', '1', 'CREATE', 'surat_masuk', '2', NULL, '{\"nomor_agenda\":\"0002\\/L\\/2026\",\"nomor_surat\":\"000.7.6.1\\/55\\/NAPPERINDA-PPPM\",\"asal\":\"Pj.Sekda prov. Kalimantan Barat\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 10:19:19'),
('19', '1', 'CREATE', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"unit\":\"DIT_PEIPD\",\"nomor_nota_dinas\":\"600.3.3\\/1487\\/SD.II\\/PEIPD\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 10:54:27'),
('20', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"tahap\":\"Pembaruan keterangan\",\"keterangan\":\"koreksi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 10:55:36'),
('21', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:15:51'),
('22', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:16:01'),
('23', '1', 'CREATE', 'surat_masuk', '3', NULL, '{\"nomor_agenda\":\"0003\\/L\\/2026\",\"nomor_surat\":\"B-184\\/D.PHP.5\\/PP\\/11\\/2026\",\"asal\":\"Deputi bidang perlindungan hak perempuan kementerian PPPA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:16:47'),
('24', '1', 'CREATE_DISPOSISI', 'disposisi', '7', NULL, '{\"surat_masuk_id\":3,\"nomor_agenda\":\"0003\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:21:03'),
('25', '1', 'CREATE_DISPOSISI', 'disposisi', '8', NULL, '{\"surat_masuk_id\":2,\"nomor_agenda\":\"0002\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"units_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:41:15'),
('26', '1', 'CREATE', 'units', '1857', NULL, '{\"unit_code\":\"BAGIAN UMUM\",\"unit_name\":\"Bagian Umum\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 13:49:53'),
('27', '1', 'CREATE_DISPOSISI', 'disposisi', '10', NULL, '{\"surat_masuk_id\":2,\"nomor_agenda\":\"0002\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:21:11'),
('28', '1', 'CREATE_DISPOSISI', 'disposisi', '11', NULL, '{\"surat_masuk_id\":3,\"nomor_agenda\":\"0003\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:24:09'),
('29', '1', 'DOWNLOAD_FILE', 'file_SURAT_MASUK', '7', NULL, '{\"filename\":\"Surat Konsultasi Ranwal P_RPJMD.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:24:34'),
('30', '1', 'DOWNLOAD_FILE', 'file_SURAT_MASUK', '7', NULL, '{\"filename\":\"Surat Konsultasi Ranwal P_RPJMD.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:35:53'),
('31', '1', 'UPDATE', 'surat_masuk', '1', NULL, '{\"nomor_agenda\":\"SM\\/ULA\\/0001\\/XI\\/2026\",\"nomor_surat\":\"28\\/2235\\/Jkt\\/Srt\\/B\",\"asal\":\"Bank Indonesia\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:37:33'),
('32', '1', 'CREATE', 'surat_masuk', '4', NULL, '{\"nomor_agenda\":\"0004\\/L\\/2026\",\"nomor_surat\":\"B-0785\\/D.07\\/HM.02.01\\/01\\/2026\",\"asal\":\"Kementerian PPN\\/Bappenas\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:40:20'),
('33', '1', 'CREATE_DISPOSISI', 'disposisi', '12', NULL, '{\"surat_masuk_id\":4,\"nomor_agenda\":\"0004\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:40:54'),
('34', '1', 'MONITORING_UPDATE_SK', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"catatan\":\"koreksi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:59:05'),
('35', '1', 'EXPORT_REPORT', 'reports', NULL, NULL, '{\"tab\":\"surat_masuk\",\"period\":\"2026-11-01 to 2026-11-16\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 15:08:55'),
('36', '1', 'CREATE_DISPOSISI', 'disposisi', '13', NULL, '{\"surat_masuk_id\":4,\"nomor_agenda\":\"0004\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0001\\/Set\\/L\\/2026\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 15:32:56'),
('37', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 16:05:47'),
('38', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 16:05:51'),
('39', '1', 'CREATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"unit\":\"DIT_SUPD1\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 16:32:26'),
('40', '1', 'UPDATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 16:33:59'),
('41', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 10:35:38'),
('42', '1', 'CREATE', 'surat_masuk', '5', NULL, '{\"nomor_agenda\":\"0005\\/L\\/2026\",\"nomor_surat\":\"600.1.15\\/110\",\"asal\":\"Setda Pemkab Deli Serdang\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 11:53:53'),
('43', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:09:23'),
('44', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:09:33'),
('45', '1', 'UPDATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:24:38'),
('46', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"tahap\":\"Tindak lanjut\",\"keterangan\":\"Koreksi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:32:49'),
('47', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"tahap\":\"Pembaruan keterangan\",\"keterangan\":\"sesditjen\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:35:45'),
('48', '1', 'CREATE_DISPOSISI', 'disposisi', '14', NULL, '{\"surat_masuk_id\":5,\"nomor_agenda\":\"0005\\/L\\/2026\",\"tingkat\":\"KASUBBAG_TUPIM\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:42:30'),
('49', '1', 'MONITORING_UPDATE', 'disposisi_tujuan', '1', NULL, '{\"status_baru\":\"DIDISTRIBUSIKAN\",\"catatan\":\"dibuatkan nota dinas\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:55:56'),
('50', '1', 'MONITORING_UPDATE', 'disposisi_tujuan', '18', NULL, '{\"status_baru\":\"SELESAI\",\"catatan\":\"Disposisi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 13:58:20'),
('51', '1', 'UPDATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:05:01'),
('52', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"tahap\":\"Pembaruan keterangan\",\"keterangan\":\"Ttd Sesditjen\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:07:43'),
('53', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"tahap\":\"Dikembalikan\",\"keterangan\":\"Koreksi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:15:20'),
('54', '1', 'DOWNLOAD_FILE', 'file_SURAT_MASUK', '12', NULL, '{\"filename\":\"Disposisi Kasubbag TU Pimpinan.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:18:01'),
('55', '1', 'DOWNLOAD_FILE', 'file_SURAT_MASUK', '12', NULL, '{\"filename\":\"Disposisi Kasubbag TU Pimpinan.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:21:03'),
('56', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:29:46'),
('57', '1', 'CREATE', 'surat_masuk', '6', NULL, '{\"nomor_agenda\":\"0006\\/L\\/2026\",\"nomor_surat\":\"S.253\\/MENHUT\\/PLA\\/RPH\\/PLA.03\\/10\\/2026\",\"asal\":\"Menteri Kehutanan RI\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:32:51'),
('58', '1', 'UPDATE', 'surat_masuk', '6', NULL, '{\"nomor_agenda\":\"0006\\/L\\/2026\",\"nomor_surat\":\"S.253\\/MENHUT\\/PLA\\/RPH\\/PLA.03\\/10\\/2026\",\"asal\":\"Menteri Kehutanan RI\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 14:48:15'),
('59', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 15:08:40'),
('60', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 15:08:42'),
('61', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 16:02:08'),
('62', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 16:02:13'),
('63', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:31:17'),
('64', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:31:21'),
('65', NULL, 'LOGIN_FAILED', 'auth', NULL, NULL, '{\"attempted_identity\":\"admin\",\"reason\":\"Kredensial salah atau akun tidak aktif\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:31:30'),
('66', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:31:33'),
('67', '1', 'UPDATE_USER', 'users', '1', NULL, '{\"name\":\"Ahmad Haidir\",\"username\":\"haidir.tupim\",\"roles_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:32:16'),
('68', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:32:27'),
('69', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 08:32:28'),
('70', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 09:52:15'),
('71', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 09:52:18'),
('72', '1', 'DOWNLOAD_FILE', 'file_SURAT_MASUK', '12', NULL, '{\"filename\":\"Disposisi Kasubbag TU Pimpinan.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 09:55:19'),
('73', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 11:09:46'),
('74', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 11:09:49'),
('75', '1', 'UPLOAD', 'document_SURAT_KELUAR', '1', NULL, '{\"entity_id\":7,\"category\":\"FINAL\",\"sha256\":\"7487b7d1dcef92b196a201efb365d0716b03a3143d33b0635fe0ea75db55d766\",\"size_bytes\":1326997}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 11:11:02'),
('76', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:10:14'),
('77', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:10:16'),
('78', '1', 'UPDATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:13:59'),
('79', '1', 'UPDATE', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"nomor_nota_dinas\":\"600.3.3\\/1487\\/SD.II\\/PEIPD\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:17:04'),
('80', '1', 'UPDATE', 'surat_masuk', '6', NULL, '{\"nomor_agenda\":\"0006\\/L\\/2026\",\"nomor_surat\":\"S.253\\/MENHUT\\/PLA\\/RPH\\/PLA.03\\/10\\/2026\",\"asal\":\"Menteri Kehutanan RI\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:22:17'),
('81', '1', 'CREATE_DISPOSISI', 'disposisi', '15', NULL, '{\"surat_masuk_id\":1,\"nomor_agenda\":\"SM\\/ULA\\/0001\\/XI\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0001\\/Set\\/L\\/2026\",\"units_count\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:32:51'),
('82', '1', 'CREATE', 'surat_masuk', '7', NULL, '{\"nomor_agenda\":\"0007\\/L\\/2026\",\"nomor_surat\":\"100.3.2\\/13404\\/SET\",\"asal\":\"Gubernur papua\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:48:11'),
('83', '1', 'CREATE_DISPOSISI', 'disposisi', '16', NULL, '{\"surat_masuk_id\":7,\"nomor_agenda\":\"0007\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"nomor_agenda_sesditjen\":null,\"units_count\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:49:42'),
('84', '1', 'CREATE_DISPOSISI', 'disposisi', '17', NULL, '{\"surat_masuk_id\":7,\"nomor_agenda\":\"0007\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0759\\/Set\\/L\\/2026\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 14:51:23'),
('85', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '1', NULL, '{\"nomor_agenda\":\"0001\\/DIT_PEIPD\\/2026\",\"tahap\":\"Selesai\",\"keterangan\":\"Ttd sesditjen\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 15:00:41'),
('86', '1', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"tahap\":\"Selesai\",\"keterangan\":\"Ttd sesditjen\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 15:04:36'),
('87', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 16:19:23'),
('88', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 16:19:26'),
('89', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 16:27:42'),
('90', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 16:27:43'),
('91', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 11:15:01'),
('92', '1', 'CREATE', 'surat_masuk', '8', NULL, '{\"nomor_agenda\":\"0008\\/L\\/2026\",\"nomor_surat\":\"PB.01\\/1617-200\\/XI\\/2026\",\"asal\":\"Kementerian ATR\\/BPN\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 11:46:44'),
('93', '1', 'CREATE_DISPOSISI', 'disposisi', '18', NULL, '{\"surat_masuk_id\":8,\"nomor_agenda\":\"0008\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0001\\/SET\\/L\\/2026\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 11:49:34'),
('94', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 15:11:13'),
('95', '1', 'CREATE', 'surat_masuk', '9', NULL, '{\"nomor_agenda\":\"0009\\/L\\/2026\",\"nomor_surat\":\"500.13\\/152\\/DISPAREKRAF\",\"asal\":\"Bupati Bantaeng Provinsi Sulawesi Selatan\",\"pimpinan_pemberi_arahan\":\"DIRJEN\",\"nomor_agenda_pimpinan\":\"0009\\/L\\/2026\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 15:21:45'),
('96', '1', 'CREATE_DISPOSISI', 'disposisi', '19', NULL, '{\"surat_masuk_id\":9,\"nomor_agenda\":\"0009\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"nomor_agenda_sesditjen\":null,\"nomor_agenda_dirjen\":\"0009\\/L\\/2026\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 15:22:54'),
('97', '1', 'CREATE_DISPOSISI', 'disposisi', '20', NULL, '{\"surat_masuk_id\":9,\"nomor_agenda\":\"0009\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0001\\/SET\\/L\\/2026\",\"nomor_agenda_dirjen\":null,\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-19 15:23:24'),
('98', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 08:54:14'),
('99', '1', 'UPDATE', 'surat_masuk', '8', NULL, '{\"nomor_agenda\":\"0008\\/L\\/2026\",\"nomor_surat\":\"PB.01\\/1617-200\\/XI\\/2026\",\"asal\":\"Kementerian ATR\\/BPN\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:42:12'),
('100', '1', 'UPDATE', 'surat_masuk', '8', NULL, '{\"nomor_agenda\":\"0008\\/L\\/2026\",\"nomor_surat\":\"PB.01\\/1617-200\\/XI\\/2026\",\"asal\":\"Kementerian ATR\\/BPN\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:43:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
('101', '1', 'UPDATE', 'surat_masuk', '8', NULL, '{\"nomor_agenda\":\"0008\\/L\\/2026\",\"nomor_surat\":\"PB.01\\/1617-200\\/XI\\/2026\",\"asal\":\"Kementerian ATR\\/BPN\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:44:04'),
('102', '1', 'CREATE', 'surat_masuk', '10', NULL, '{\"nomor_agenda\":\"0010\\/L\\/2026\",\"nomor_surat\":\"4751\\/D.I\\/AP\\/11\\/2026\",\"asal\":\"Kemenko Bidang PMK\",\"pimpinan_pemberi_arahan\":\"DIRJEN\",\"nomor_agenda_pimpinan\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:45:07'),
('103', '1', 'CREATE_DISPOSISI', 'disposisi', '21', NULL, '{\"surat_masuk_id\":10,\"nomor_agenda\":\"0010\\/L\\/2026\",\"tingkat\":\"DIRJEN\",\"nomor_agenda_sesditjen\":null,\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:46:25'),
('104', '1', 'UPDATE', 'surat_masuk', '10', NULL, '{\"nomor_agenda\":\"0010\\/L\\/2026\",\"nomor_surat\":\"4751\\/D.I\\/AP\\/11\\/2026\",\"asal\":\"Kemenko Bidang PMK\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:46:58'),
('105', '1', 'CREATE_DISPOSISI', 'disposisi', '22', NULL, '{\"surat_masuk_id\":10,\"nomor_agenda\":\"0010\\/L\\/2026\",\"tingkat\":\"SESDITJEN\",\"nomor_agenda_sesditjen\":\"0002\\/SET\\/L\\/2026\",\"units_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 09:48:20'),
('106', '1', 'UPDATE', 'surat_keluar', '7', NULL, '{\"nomor_agenda\":\"0001\\/DIT_SUPD1\\/2026\",\"nomor_nota_dinas\":\"600.11\\/4440\\/SD V\\/SUPD I\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 10:16:12'),
('107', '1', 'SYNC_REMINDERS', 'notification_engine', NULL, NULL, '{\"new_notifications_created\":0,\"overdue_items\":1,\"due_soon_items\":10,\"pending_disposisi_items\":1,\"pending_review_items\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 11:42:59'),
('108', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 11:55:10'),
('109', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 11:55:24'),
('110', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 13:31:32'),
('111', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 13:31:44'),
('112', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 14:15:17'),
('113', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 14:15:21'),
('114', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 14:36:15'),
('115', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 14:40:48'),
('116', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 16:06:20'),
('117', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 16:06:38'),
('118', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 16:12:29'),
('119', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 16:12:31'),
('120', '1', 'DOWNLOAD_FILE', 'file_SURAT_KELUAR', '1', NULL, '{\"filename\":\"S_159_PK7_2026_Permintaan Masukan Mekanisme Kerja dan Pedoman SINBAS.pdf\",\"sifat\":\"BIASA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-20 16:36:48'),
('121', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:48:25'),
('122', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:54:42'),
('123', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:55:47'),
('124', '1', 'RESET_PASSWORD', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:56:48'),
('125', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:56:56'),
('126', NULL, 'LOGIN_FAILED', 'auth', NULL, NULL, '{\"attempted_identity\":\"ula,bangda\",\"reason\":\"Kredensial salah atau akun tidak aktif\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:05'),
('127', NULL, 'LOGIN_FAILED', 'auth', NULL, NULL, '{\"attempted_identity\":\"ula,bangda\",\"reason\":\"Kredensial salah atau akun tidak aktif\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:21'),
('128', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:23'),
('129', '1', 'TOGGLE_STATUS', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:34'),
('130', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:36'),
('131', '2', 'LOGIN_SUCCESS', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:57:43'),
('132', '2', 'SESSION_TIMEOUT', 'auth', '2', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 10:32:54'),
('133', '2', 'LOGIN_SUCCESS', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 10:32:56'),
('134', '2', 'SESSION_TIMEOUT', 'auth', '2', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 13:45:08'),
('135', '2', 'LOGIN_SUCCESS', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 13:45:11'),
('136', '2', 'CREATE', 'surat_keluar', '8', NULL, '{\"nomor_agenda\":\"0001\\/SETDIT\\/2026\",\"unit\":\"SETDIT\",\"nomor_nota_dinas\":\"000.2.7\\/01\\/BU\\/Set\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 13:59:07'),
('137', '2', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '8', NULL, '{\"nomor_agenda\":\"0001\\/SETDIT\\/2026\",\"tahap\":\"Dikembalikan\",\"keterangan\":\"Koreksi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 13:59:34'),
('138', '2', 'ADD_KETERANGAN_HISTORY', 'surat_keluar', '8', NULL, '{\"nomor_agenda\":\"0001\\/SETDIT\\/2026\",\"tahap\":\"Diperiksa\",\"keterangan\":\"Adc Sesditjen\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:01:11'),
('139', '2', 'UPDATE', 'surat_keluar', '8', NULL, '{\"nomor_agenda\":\"0001\\/SETDIT\\/2026\",\"nomor_nota_dinas\":\"000.2.7\\/01\\/BU\\/Set\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:01:56'),
('140', '2', 'UPLOAD', 'document_SURAT_KELUAR', '3', NULL, '{\"entity_id\":8,\"category\":\"FINAL\",\"sha256\":\"f55c8033f66d8db7455c22cd5c620289b45100e1236c63b5d0191e606b99c677\",\"size_bytes\":488324}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:06:04'),
('141', '2', 'EXPORT_REPORT', 'reports', NULL, NULL, '{\"tab\":\"ringkasan\",\"period\":\"2026-11-01 to 2026-11-23\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 14:26:02'),
('142', '2', 'LOGIN_SUCCESS', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:26:12'),
('143', '2', 'LOGIN_SUCCESS', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:27:45'),
('144', '2', 'LOGOUT', 'auth', '2', NULL, '{\"username\":\"ula.bangda\",\"name\":\"Ulabangda\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:35:00'),
('145', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:35:30'),
('146', '1', 'RESET_PASSWORD', 'users', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:36:20'),
('147', NULL, 'LOGIN_FAILED', 'auth', NULL, NULL, '{\"attempted_identity\":\"haidir_tupim\",\"reason\":\"Kredensial salah atau akun tidak aktif\"}', '172.25.35.183', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 08:39:13'),
('148', NULL, 'LOGIN_FAILED', 'auth', NULL, NULL, '{\"attempted_identity\":\"haidir_tupim\",\"reason\":\"Kredensial salah atau akun tidak aktif\"}', '172.25.35.183', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 08:39:39'),
('149', '1', 'LOGOUT', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:40:27'),
('150', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 08:42:57'),
('151', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 10:42:59'),
('152', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 10:43:01'),
('153', '1', 'SESSION_TIMEOUT', 'auth', '1', NULL, '{\"reason\":\"Sesi kedaluwarsa setelah inaktivitas 30 menit\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:06:45'),
('154', '1', 'LOGIN_SUCCESS', 'auth', '1', NULL, '{\"username\":\"haidir.tupim\",\"name\":\"Ahmad Haidir\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:06:47'),
('155', '1', 'EDIT_RIWAYAT_SM', 'monitoring_updates', '1', '{\"tanggal_informasi\":\"2026-11-17 13:54:00\",\"status_baru\":\"DIDISTRIBUSIKAN\",\"catatan\":\"dibuatkan nota dinas\"}', '{\"tanggal_informasi\":\"2026-11-17 13:54:00\",\"status_baru\":\"SELESAI\",\"catatan\":\"Selesai\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:16:43'),
('156', '1', 'EDIT_RIWAYAT_SM', 'monitoring_updates', '1', '{\"tanggal_informasi\":\"2026-11-17 13:54:00\",\"status_baru\":\"SELESAI\",\"catatan\":\"Selesai\"}', '{\"tanggal_informasi\":\"2026-11-17 13:54:00\",\"status_baru\":\"SELESAI\",\"catatan\":\"Selesai\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:18:25'),
('157', '1', 'EDIT_RIWAYAT_SM', 'monitoring_updates', '2', '{\"tanggal_informasi\":\"2026-11-17 13:57:00\",\"status_baru\":\"SELESAI\",\"catatan\":\"Disposisi\"}', '{\"tanggal_informasi\":\"2026-11-17 13:57:00\",\"status_baru\":\"SELESAI\",\"catatan\":\"Disposisi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:39:20'),
('158', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '17', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nKoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:39:30'),
('159', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '7', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Siapkan tanggapan \\/ draf jawaban\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:40:13'),
('160', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '16', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Segera\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordiasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:40:18'),
('161', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '15', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:42:38'),
('162', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '8', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:42:42'),
('163', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '9', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-23\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:42:48'),
('164', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '10', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-26\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:42:58'),
('165', '1', 'EDIT_RIWAYAT_DT', 'disposisi_tujuan', '11', '{\"status\":\"DIDISTRIBUSIKAN\",\"batas_waktu\":\"2026-11-23\",\"catatan\":null}', '{\"status\":\"SELESAI\",\"batas_waktu\":\"2026-11-26\",\"catatan\":\"Petunjuk Checklist:\\r\\n- Ikuti Perkembangannya\\r\\n\\r\\nArahan Pimpinan:\\r\\nkoordinasikan\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 13:43:06'),
('166', '1', 'BACKUP_DATABASE', 'system_backup', NULL, NULL, '{\"filename\":\"backup_sipasbangda_20261126_140303.sql\",\"size\":\"140.27 KB\",\"sha256\":\"f328f8e8525739e2b69474e7b0fe53f9afe99c9dc17aa8837d5517ad9da1981a\",\"tables_count\":26}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-26 14:03:03');

-- ------------------------------------------------------------
-- Struktur Tabel: `disposisi`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `disposisi`;
CREATE TABLE `disposisi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_masuk_id` bigint(20) unsigned NOT NULL,
  `parent_disposisi_id` bigint(20) unsigned DEFAULT NULL,
  `tingkat_pemberi_arahan` varchar(30) NOT NULL DEFAULT 'DIRJEN',
  `nomor_agenda_tupim` varchar(100) DEFAULT NULL,
  `nomor_agenda_sesditjen` varchar(100) DEFAULT NULL,
  `nomor_agenda_dirjen` varchar(100) DEFAULT NULL,
  `nomor_disposisi` varchar(100) DEFAULT NULL,
  `tanggal_disposisi` datetime NOT NULL,
  `nama_pemberi_arahan` varchar(150) NOT NULL,
  `pemberi_kode` varchar(30) DEFAULT NULL COMMENT 'DIRJEN, SESDITJEN, KASUBBAG_TUPIM; NULL untuk data lama yang belum dipetakan',
  `pola_disposisi` varchar(20) NOT NULL DEFAULT 'TERPISAH' COMMENT 'BERJENJANG atau TERPISAH',
  `jabatan_pemberi_arahan` varchar(180) DEFAULT NULL,
  `instruksi` text NOT NULL,
  `batas_waktu_default` date DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'AKTIF',
  `dicatat_oleh` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_disposisi_surat` (`surat_masuk_id`),
  KEY `idx_disposisi_tanggal` (`tanggal_disposisi`),
  KEY `fk_disposisi_user` (`dicatat_oleh`),
  KEY `idx_disposisi_parent` (`parent_disposisi_id`),
  KEY `idx_disposisi_pemberi_tanggal` (`pemberi_kode`,`tanggal_disposisi`),
  CONSTRAINT `fk_disposisi_parent` FOREIGN KEY (`parent_disposisi_id`) REFERENCES `disposisi` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_disposisi_surat` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_disposisi_user` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_disposisi_status` CHECK (`status` in ('AKTIF','SELESAI','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `disposisi` (Total 16 baris)
INSERT INTO `disposisi` (`id`, `surat_masuk_id`, `parent_disposisi_id`, `tingkat_pemberi_arahan`, `nomor_agenda_tupim`, `nomor_agenda_sesditjen`, `nomor_agenda_dirjen`, `nomor_disposisi`, `tanggal_disposisi`, `nama_pemberi_arahan`, `pemberi_kode`, `pola_disposisi`, `jabatan_pemberi_arahan`, `instruksi`, `batas_waktu_default`, `status`, `dicatat_oleh`, `created_at`, `updated_at`) VALUES
('1', '1', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-12 14:01:00', 'Restuardy Daud', 'DIRJEN', 'TERPISAH', 'Dirjen Bangda', 'koordinasikan', '2026-11-12', 'AKTIF', '1', '2026-11-12 14:02:31', '2026-11-17 11:22:09'),
('7', '3', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-16 13:21:03', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', 'DIRJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Siapkan tanggapan / draf jawaban\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 13:21:03', '2026-11-17 11:22:09'),
('8', '2', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-16 13:41:15', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', 'DIRJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Ikuti Perkembangannya\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 13:41:15', '2026-11-17 11:22:09'),
('10', '2', NULL, 'SESDITJEN', NULL, NULL, NULL, NULL, '2026-11-16 14:21:11', 'Drs. Maddaremmeng, M.Si', 'SESDITJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Ikuti Perkembangannya\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 14:21:11', '2026-11-17 11:22:09'),
('11', '3', NULL, 'SESDITJEN', NULL, NULL, NULL, NULL, '2026-11-16 14:24:09', 'Drs. Maddaremmeng, M.Si', 'SESDITJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Segera\n- Ikuti Perkembangannya\n\nArahan Pimpinan:\nkoordiasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 14:24:09', '2026-11-17 11:22:09'),
('12', '4', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-16 14:40:54', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', 'DIRJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Ikuti Perkembangannya\n\nArahan Pimpinan:\nKoordinasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 14:40:54', '2026-11-17 11:22:09'),
('13', '4', NULL, 'SESDITJEN', NULL, '0001/Set/L/2026', NULL, NULL, '2026-11-16 15:32:56', 'Drs. Maddaremmeng, M.Si', 'SESDITJEN', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Segera\n- Koordinasikan / Konfirmasikan\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-23', 'AKTIF', '1', '2026-11-16 15:32:56', '2026-11-17 11:22:09'),
('14', '5', NULL, 'KASUBBAG_TUPIM', NULL, NULL, NULL, NULL, '2026-11-17 13:42:30', 'Hasan Basri, S.STP., M.Tr.I.P', 'KASUBBAG_TUPIM', 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Mohon Proses Lebih Lanjut\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-24', 'AKTIF', '1', '2026-11-17 13:42:30', '2026-11-17 13:42:30'),
('15', '1', NULL, 'SESDITJEN', NULL, '0001/Set/L/2026', NULL, NULL, '2026-11-18 14:32:51', 'Drs. Maddaremmeng, M.Si', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Ikuti Perkembangannya\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-25', 'AKTIF', '1', '2026-11-18 14:32:51', '2026-11-18 14:32:51'),
('16', '7', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-18 14:49:42', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Sangat Segera\n- Proses lebih lanjut sesuai ketentuan\n- Teliti / Cermati\n- Ikuti Perkembangannya\n- Koordinasikan / Konfirmasikan\n- Bicarakan dengan saya\n\nArahan Pimpinan:\ntolong cek surat otda terkait', '2026-11-25', 'AKTIF', '1', '2026-11-18 14:49:42', '2026-11-18 14:49:42'),
('17', '7', NULL, 'SESDITJEN', NULL, '0759/Set/L/2026', NULL, NULL, '2026-11-18 14:51:23', 'Drs. Maddaremmeng, M.Si', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Proses lebih lanjut sesuai ketentuan\n\nArahan Pimpinan:\nbuat telaahan terkait hal ini', '2026-11-25', 'AKTIF', '1', '2026-11-18 14:51:23', '2026-11-18 14:51:23'),
('18', '8', NULL, 'SESDITJEN', NULL, '0001/SET/L/2026', NULL, NULL, '2026-11-19 11:49:34', 'Drs. Maddaremmeng, M.Si', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Buat Tanggapan dan Saran\n\nArahan Pimpinan:\nKOORDINASIKAN', '2026-11-26', 'AKTIF', '1', '2026-11-19 11:49:34', '2026-11-19 11:49:34'),
('19', '9', NULL, 'DIRJEN', NULL, NULL, '0009/L/2026', NULL, '2026-11-19 15:22:54', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Buat Tanggapan dan Saran\n\nArahan Pimpinan:\nKoordinasi', '2026-11-26', 'AKTIF', '1', '2026-11-19 15:22:54', '2026-11-19 15:22:54'),
('20', '9', NULL, 'SESDITJEN', NULL, '0001/SET/L/2026', NULL, NULL, '2026-11-19 15:23:24', 'Drs. Maddaremmeng, M.Si', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Proses lebih lanjut/Ikuti Perkembangan\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-26', 'AKTIF', '1', '2026-11-19 15:23:24', '2026-11-19 15:23:24'),
('21', '10', NULL, 'DIRJEN', NULL, NULL, NULL, NULL, '2026-11-20 09:46:25', 'Dr. Ir. Restuardy Daud, M.Sc., CGRE', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Buat Tanggapan dan Saran\n\nArahan Pimpinan:\nbuat taggapan', '2026-11-27', 'AKTIF', '1', '2026-11-20 09:46:25', '2026-11-20 09:46:25'),
('22', '10', NULL, 'SESDITJEN', NULL, '0002/SET/L/2026', NULL, NULL, '2026-11-20 09:48:20', 'Drs. Maddaremmeng, M.Si', NULL, 'TERPISAH', NULL, 'Petunjuk Checklist:\n- Proses lebih lanjut/Ikuti Perkembangan\n\nArahan Pimpinan:\nkoordinasikan', '2026-11-27', 'AKTIF', '1', '2026-11-20 09:48:20', '2026-11-20 09:48:20');

-- ------------------------------------------------------------
-- Struktur Tabel: `disposisi_tujuan`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `disposisi_tujuan`;
CREATE TABLE `disposisi_tujuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `disposisi_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `nama_pic` varchar(150) DEFAULT NULL,
  `jabatan_pic` varchar(180) DEFAULT NULL,
  `instruksi_khusus` text DEFAULT NULL,
  `tanggal_distribusi` datetime DEFAULT NULL,
  `metode_distribusi` varchar(30) DEFAULT NULL,
  `nomor_bukti_distribusi` varchar(150) DEFAULT NULL,
  `tanggal_konfirmasi_terima` datetime DEFAULT NULL,
  `batas_waktu` date DEFAULT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'BELUM_DIDISTRIBUSIKAN',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_disposisi_unit` (`disposisi_id`,`unit_id`),
  KEY `idx_dt_unit_status` (`unit_id`,`status`),
  KEY `idx_dt_deadline_status` (`batas_waktu`,`status`),
  CONSTRAINT `fk_dt_disposisi` FOREIGN KEY (`disposisi_id`) REFERENCES `disposisi` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_dt_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_dt_method` CHECK (`metode_distribusi` is null or `metode_distribusi` in ('SURAT_FISIK','APLIKASI_RESMI','EMAIL_DINAS','LAINNYA')),
  CONSTRAINT `chk_dt_status` CHECK (`status` in ('BELUM_DIDISTRIBUSIKAN','DIDISTRIBUSIKAN','DITERIMA','DALAM_PROSES','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `disposisi_tujuan` (Total 23 baris)
INSERT INTO `disposisi_tujuan` (`id`, `disposisi_id`, `unit_id`, `nama_pic`, `jabatan_pic`, `instruksi_khusus`, `tanggal_distribusi`, `metode_distribusi`, `nomor_bukti_distribusi`, `tanggal_konfirmasi_terima`, `batas_waktu`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
('1', '1', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12', 'SELESAI', 'dibuatkan nota dinas', '2026-11-12 14:02:31', '2026-11-26 13:16:43'),
('7', '7', '7', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Siapkan tanggapan / draf jawaban\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 13:21:03', '2026-11-26 13:40:13'),
('8', '8', '3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 13:41:15', '2026-11-26 13:42:42'),
('9', '8', '4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 13:41:15', '2026-11-26 13:42:48'),
('10', '8', '5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-26', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 13:41:15', '2026-11-26 13:42:58'),
('11', '8', '6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-26', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 13:41:15', '2026-11-26 13:43:06'),
('12', '8', '7', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'DIDISTRIBUSIKAN', NULL, '2026-11-16 13:41:15', '2026-11-16 13:41:15'),
('13', '8', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'DIDISTRIBUSIKAN', NULL, '2026-11-16 13:41:15', '2026-11-16 13:41:15'),
('15', '10', '1991', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordinasikan', '2026-11-16 14:21:11', '2026-11-26 13:42:38'),
('16', '11', '1992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Segera\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nkoordiasikan', '2026-11-16 14:24:09', '2026-11-26 13:40:18'),
('17', '12', '4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Petunjuk Checklist:\r\n- Ikuti Perkembangannya\r\n\r\nArahan Pimpinan:\r\nKoordinasikan', '2026-11-16 14:40:54', '2026-11-26 13:39:30'),
('18', '13', '1994', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23', 'SELESAI', 'Disposisi', '2026-11-16 15:32:56', '2026-11-17 13:58:20'),
('19', '14', '1996', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-24', 'DIDISTRIBUSIKAN', NULL, '2026-11-17 13:42:30', '2026-11-17 13:42:30'),
('20', '15', '1992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25', 'DIDISTRIBUSIKAN', NULL, '2026-11-18 14:32:51', '2026-11-18 14:32:51'),
('21', '15', '1993', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25', 'DIDISTRIBUSIKAN', NULL, '2026-11-18 14:32:51', '2026-11-18 14:32:51'),
('22', '16', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25', 'DIDISTRIBUSIKAN', NULL, '2026-11-18 14:49:42', '2026-11-18 14:49:42'),
('23', '16', '6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25', 'DIDISTRIBUSIKAN', NULL, '2026-11-18 14:49:42', '2026-11-18 14:49:42'),
('24', '17', '1993', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25', 'DIDISTRIBUSIKAN', NULL, '2026-11-18 14:51:23', '2026-11-18 14:51:23'),
('25', '18', '1992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-26', 'DIDISTRIBUSIKAN', NULL, '2026-11-19 11:49:34', '2026-11-19 11:49:34'),
('26', '19', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-26', 'DIDISTRIBUSIKAN', NULL, '2026-11-19 15:22:54', '2026-11-19 15:22:54'),
('27', '20', '1992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-26', 'DIDISTRIBUSIKAN', NULL, '2026-11-19 15:23:24', '2026-11-19 15:23:24'),
('28', '21', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27', 'DIDISTRIBUSIKAN', NULL, '2026-11-20 09:46:25', '2026-11-20 09:46:25'),
('29', '22', '1992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27', 'DIDISTRIBUSIKAN', NULL, '2026-11-20 09:48:20', '2026-11-20 09:48:20');

-- ------------------------------------------------------------
-- Struktur Tabel: `klasifikasi_surat`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `klasifikasi_surat`;
CREATE TABLE `klasifikasi_surat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) NOT NULL,
  `uraian` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_klasifikasi_kode` (`kode`),
  KEY `idx_klasifikasi_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Struktur Tabel: `monitoring_update_files`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `monitoring_update_files`;
CREATE TABLE `monitoring_update_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `monitoring_update_id` bigint(20) unsigned NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `storage_path` varchar(500) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL,
  `sha256` char(64) DEFAULT NULL,
  `uploaded_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_muf_hash` (`sha256`),
  KEY `fk_muf_update` (`monitoring_update_id`),
  KEY `fk_muf_user` (`uploaded_by`),
  CONSTRAINT `fk_muf_update` FOREIGN KEY (`monitoring_update_id`) REFERENCES `monitoring_updates` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_muf_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Struktur Tabel: `monitoring_updates`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `monitoring_updates`;
CREATE TABLE `monitoring_updates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `disposisi_tujuan_id` bigint(20) unsigned NOT NULL,
  `tanggal_informasi` datetime NOT NULL,
  `kanal_informasi` varchar(30) NOT NULL,
  `status_sebelum` varchar(40) DEFAULT NULL,
  `status_baru` varchar(40) NOT NULL,
  `catatan` text NOT NULL,
  `nama_pemberi_informasi` varchar(150) DEFAULT NULL,
  `jabatan_pemberi_informasi` varchar(180) DEFAULT NULL,
  `nomor_referensi_bukti` varchar(150) DEFAULT NULL,
  `dicatat_oleh` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_mu_target_tanggal` (`disposisi_tujuan_id`,`tanggal_informasi`),
  KEY `idx_mu_status_tanggal` (`status_baru`,`tanggal_informasi`),
  KEY `fk_mu_user` (`dicatat_oleh`),
  CONSTRAINT `fk_mu_target` FOREIGN KEY (`disposisi_tujuan_id`) REFERENCES `disposisi_tujuan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_mu_user` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_mu_channel` CHECK (`kanal_informasi` in ('SURAT_RESMI','APLIKASI_RESMI','EMAIL_DINAS','TELEPON','RAPAT','LAINNYA')),
  CONSTRAINT `chk_mu_status` CHECK (`status_baru` in ('BELUM_DIDISTRIBUSIKAN','DIDISTRIBUSIKAN','DITERIMA','DALAM_PROSES','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `monitoring_updates` (Total 2 baris)
INSERT INTO `monitoring_updates` (`id`, `disposisi_tujuan_id`, `tanggal_informasi`, `kanal_informasi`, `status_sebelum`, `status_baru`, `catatan`, `nama_pemberi_informasi`, `jabatan_pemberi_informasi`, `nomor_referensi_bukti`, `dicatat_oleh`, `created_at`) VALUES
('1', '1', '2026-11-17 13:54:00', 'SURAT_RESMI', 'DIDISTRIBUSIKAN', 'SELESAI', 'Selesai', NULL, NULL, NULL, '1', '2026-11-17 13:55:56'),
('2', '18', '2026-11-17 13:57:00', 'SURAT_RESMI', 'DIDISTRIBUSIKAN', 'SELESAI', 'Disposisi', NULL, NULL, NULL, '1', '2026-11-17 13:58:20');

-- ------------------------------------------------------------
-- Struktur Tabel: `nomor_agenda_sequences`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `nomor_agenda_sequences`;
CREATE TABLE `nomor_agenda_sequences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `jenis_agenda` varchar(2) NOT NULL,
  `tahun` smallint(5) unsigned NOT NULL,
  `last_number` bigint(20) unsigned NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sequence_jenis_tahun` (`jenis_agenda`,`tahun`),
  CONSTRAINT `chk_sequence_jenis` CHECK (`jenis_agenda` in ('SM','SK')),
  CONSTRAINT `chk_sequence_tahun` CHECK (`tahun` between 2000 and 9999)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `nomor_agenda_sequences` (Total 1 baris)
INSERT INTO `nomor_agenda_sequences` (`id`, `jenis_agenda`, `tahun`, `last_number`, `updated_at`) VALUES
('1', 'SM', '2026', '10', '2026-11-20 09:45:07');

-- ------------------------------------------------------------
-- Struktur Tabel: `notifications`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`,`read_at`,`created_at`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `notifications` (Total 44 baris)
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `entity_type`, `entity_id`, `read_at`, `created_at`) VALUES
('24', '1', '[TERLAMBAT] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda SM/ULA/0001/XI/2026', 'Tenggat waktu tindak lanjut pada surat agenda SM/ULA/0001/XI/2026 telah TERLEWATI 11 hari (Batas: 12-11-2026). Unit tujuan: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '1', '2026-11-23 08:48:46', '2026-11-23 08:48:25'),
('25', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0003/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Kepala Bagian Keuangan. Agenda: 0003/L/2026. Perihal: \"pemberitahuan hal yang perlu diperhatikan pada rancangan SOP AP terpadu PPA\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '16', '2026-11-23 08:48:47', '2026-11-23 08:48:25'),
('26', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah IV - Agenda 0003/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah IV. Agenda: 0003/L/2026. Perihal: \"pemberitahuan hal yang perlu diperhatikan pada rancangan SOP AP terpadu PPA\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '7', '2026-11-23 08:48:48', '2026-11-23 08:48:25'),
('27', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah II - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah II. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '10', '2026-11-23 08:48:49', '2026-11-23 08:48:25'),
('28', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '8', '2026-11-23 08:48:50', '2026-11-23 08:48:25'),
('29', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah IV - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah IV. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '12', '2026-11-23 08:48:50', '2026-11-23 08:48:25'),
('30', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah III - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah III. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '11', '2026-11-23 08:48:51', '2026-11-23 08:48:25'),
('31', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah I - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah I. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '9', '2026-11-23 08:48:52', '2026-11-23 08:48:25'),
('32', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Perencanaan - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Kepala Bagian Perencanaan. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '15', '2026-11-23 08:48:54', '2026-11-23 08:48:25'),
('33', '1', '[MENDEKATI BATAS WAKTU] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0002/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Agenda: 0002/L/2026. Perihal: \"permohonan saran dan masukan\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '13', '2026-11-23 08:48:55', '2026-11-23 08:48:25'),
('34', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah I - Agenda 0004/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 23-11-2026 (HARI INI). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah I. Agenda: 0004/L/2026. Perihal: \"permohonan penyampaian anggota delegasi republik indonesia pada APFSD ke-13 di bangkok\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '17', '2026-11-23 08:48:56', '2026-11-23 08:48:25'),
('35', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kasubbag TU Dit. PEIPD - Agenda 0005/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 24-11-2026 (1 hari lagi). Unit: Kasubbag TU Dit. PEIPD. Agenda: 0005/L/2026. Perihal: \"Penyampaian Data Pembebasan Persetujuan Bangunan Gedung (PBG), Pembebasan Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB), dan jumlah Unit Perumahan terbangun dalam mendukung Program Tiga Juta Rumah bagi Masyarakat Berpenghasilan Rendah(MBR) di Kab Deli Serdang\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '19', '2026-11-23 08:48:57', '2026-11-23 08:48:25'),
('36', '1', '[MENDEKATI BATAS WAKTU] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0007/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 25-11-2026 (2 hari lagi). Unit: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Agenda: 0007/L/2026. Perihal: \"Fasilitasi raperda provinsi papua\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '22', '2026-11-23 08:49:01', '2026-11-23 08:48:25'),
('37', '1', '[MENDEKATI BATAS WAKTU] Disposisi Koordinator pada Bidang PUU - Agenda SM/ULA/0001/XI/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 25-11-2026 (2 hari lagi). Unit: Koordinator pada Bidang PUU. Agenda: SM/ULA/0001/XI/2026. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '21', '2026-11-23 08:49:02', '2026-11-23 08:48:25'),
('38', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda SM/ULA/0001/XI/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 25-11-2026 (2 hari lagi). Unit: Kepala Bagian Keuangan. Agenda: SM/ULA/0001/XI/2026. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '20', '2026-11-23 08:49:03', '2026-11-23 08:48:25'),
('39', '1', '[MENDEKATI BATAS WAKTU] Disposisi Koordinator pada Bidang PUU - Agenda 0007/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 25-11-2026 (2 hari lagi). Unit: Koordinator pada Bidang PUU. Agenda: 0007/L/2026. Perihal: \"Fasilitasi raperda provinsi papua\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '24', '2026-11-23 08:49:04', '2026-11-23 08:48:25'),
('40', '1', '[MENDEKATI BATAS WAKTU] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah III - Agenda 0007/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 25-11-2026 (2 hari lagi). Unit: Direktur Sinkronisasi Urusan Pemerintahan Daerah III. Agenda: 0007/L/2026. Perihal: \"Fasilitasi raperda provinsi papua\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '23', '2026-11-23 08:49:06', '2026-11-23 08:48:25'),
('41', '1', '[MENDEKATI BATAS WAKTU] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0009/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (3 hari lagi). Unit: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Agenda: 0009/L/2026. Perihal: \"Pengantar usulan program pengembangan pemasaran pariwisata kabupaten Bantaeng tahun 2027\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '26', '2026-11-23 08:49:07', '2026-11-23 08:48:25'),
('42', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0008/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (3 hari lagi). Unit: Kepala Bagian Keuangan. Agenda: 0008/L/2026. Perihal: \"tanggapan atas penerapan rencana tata ruang wilayah (RTRW) kab. muna\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '25', '2026-11-23 08:49:09', '2026-11-23 08:48:25'),
('43', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0009/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (3 hari lagi). Unit: Kepala Bagian Keuangan. Agenda: 0009/L/2026. Perihal: \"Pengantar usulan program pengembangan pemasaran pariwisata kabupaten Bantaeng tahun 2027\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '27', '2026-11-23 08:49:10', '2026-11-23 08:48:25'),
('44', '1', '[PERLU DISPOSISI] Surat Eksternal 0006/L/2026', 'Surat eksternal dari Menteri Kehutanan RI perihal \"Penetapan perubahan peruntukan kawasan hutan dan perubahan fungsi kawasan hutan yang berdampak penting dan cakupan luas serta bernilai strategis (DPCLS)\" telah diterima sejak 17-11-2026 14:22 (6 hari lalu) dan belum dibuatkan disposisi pimpinan.', 'SURAT_MASUK', '6', '2026-11-23 08:49:11', '2026-11-23 08:48:25'),
('45', '1', '[TERLAMBAT] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda SM/ULA/0001/XI/2026', 'Tenggat waktu tindak lanjut pada surat agenda SM/ULA/0001/XI/2026 telah TERLEWATI 14 hari (Batas: 12-11-2026). Unit tujuan: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '1', NULL, '2026-11-26 08:35:30'),
('46', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah II - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah II. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '10', NULL, '2026-11-26 08:35:30'),
('47', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah IV - Agenda 0003/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0003/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah IV. Perihal: \"pemberitahuan hal yang perlu diperhatikan pada rancangan SOP AP terpadu PPA\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '7', NULL, '2026-11-26 08:35:30'),
('48', '1', '[TERLAMBAT] Disposisi Kepala Bagian Perencanaan - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Kepala Bagian Perencanaan. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '15', NULL, '2026-11-26 08:35:30'),
('49', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah III - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah III. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '11', NULL, '2026-11-26 08:35:30'),
('50', '1', '[TERLAMBAT] Disposisi Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '8', NULL, '2026-11-26 08:35:30'),
('51', '1', '[TERLAMBAT] Disposisi Kepala Bagian Keuangan - Agenda 0003/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0003/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Kepala Bagian Keuangan. Perihal: \"pemberitahuan hal yang perlu diperhatikan pada rancangan SOP AP terpadu PPA\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '16', NULL, '2026-11-26 08:35:30'),
('52', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah IV - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah IV. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '12', NULL, '2026-11-26 08:35:30'),
('53', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah I - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah I. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '9', NULL, '2026-11-26 08:35:30'),
('54', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah I - Agenda 0004/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0004/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah I. Perihal: \"permohonan penyampaian anggota delegasi republik indonesia pada APFSD ke-13 di bangkok\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '17', NULL, '2026-11-26 08:35:30'),
('55', '1', '[TERLAMBAT] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0002/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0002/L/2026 telah TERLEWATI 3 hari (Batas: 23-11-2026). Unit tujuan: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Perihal: \"permohonan saran dan masukan\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '13', NULL, '2026-11-26 08:35:30'),
('56', '1', '[TERLAMBAT] Disposisi Kasubbag TU Dit. PEIPD - Agenda 0005/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0005/L/2026 telah TERLEWATI 2 hari (Batas: 24-11-2026). Unit tujuan: Kasubbag TU Dit. PEIPD. Perihal: \"Penyampaian Data Pembebasan Persetujuan Bangunan Gedung (PBG), Pembebasan Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB), dan jumlah Unit Perumahan terbangun dalam mendukung Program Tiga Juta Rumah bagi Masyarakat Berpenghasilan Rendah(MBR) di Kab Deli Serdang\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '19', NULL, '2026-11-26 08:35:30'),
('57', '1', '[TERLAMBAT] Disposisi Direktur Sinkronisasi Urusan Pemerintahan Daerah III - Agenda 0007/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0007/L/2026 telah TERLEWATI 1 hari (Batas: 25-11-2026). Unit tujuan: Direktur Sinkronisasi Urusan Pemerintahan Daerah III. Perihal: \"Fasilitasi raperda provinsi papua\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '23', NULL, '2026-11-26 08:35:30'),
('58', '1', '[TERLAMBAT] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0007/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0007/L/2026 telah TERLEWATI 1 hari (Batas: 25-11-2026). Unit tujuan: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Perihal: \"Fasilitasi raperda provinsi papua\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '22', NULL, '2026-11-26 08:35:30'),
('59', '1', '[TERLAMBAT] Disposisi Kepala Bagian Keuangan - Agenda SM/ULA/0001/XI/2026', 'Tenggat waktu tindak lanjut pada surat agenda SM/ULA/0001/XI/2026 telah TERLEWATI 1 hari (Batas: 25-11-2026). Unit tujuan: Kepala Bagian Keuangan. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '20', NULL, '2026-11-26 08:35:30'),
('60', '1', '[TERLAMBAT] Disposisi Koordinator pada Bidang PUU - Agenda 0007/L/2026', 'Tenggat waktu tindak lanjut pada surat agenda 0007/L/2026 telah TERLEWATI 1 hari (Batas: 25-11-2026). Unit tujuan: Koordinator pada Bidang PUU. Perihal: \"Fasilitasi raperda provinsi papua\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '24', NULL, '2026-11-26 08:35:30'),
('61', '1', '[TERLAMBAT] Disposisi Koordinator pada Bidang PUU - Agenda SM/ULA/0001/XI/2026', 'Tenggat waktu tindak lanjut pada surat agenda SM/ULA/0001/XI/2026 telah TERLEWATI 1 hari (Batas: 25-11-2026). Unit tujuan: Koordinator pada Bidang PUU. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '21', NULL, '2026-11-26 08:35:30'),
('62', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0008/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (HARI INI). Unit: Kepala Bagian Keuangan. Agenda: 0008/L/2026. Perihal: \"tanggapan atas penerapan rencana tata ruang wilayah (RTRW) kab. muna\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '25', NULL, '2026-11-26 08:35:30'),
('63', '1', '[MENDEKATI BATAS WAKTU] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0009/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (HARI INI). Unit: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Agenda: 0009/L/2026. Perihal: \"Pengantar usulan program pengembangan pemasaran pariwisata kabupaten Bantaeng tahun 2027\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '26', NULL, '2026-11-26 08:35:30'),
('64', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0009/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 26-11-2026 (HARI INI). Unit: Kepala Bagian Keuangan. Agenda: 0009/L/2026. Perihal: \"Pengantar usulan program pengembangan pemasaran pariwisata kabupaten Bantaeng tahun 2027\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '27', NULL, '2026-11-26 08:35:30'),
('65', '1', '[MENDEKATI BATAS WAKTU] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda 0010/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 27-11-2026 (1 hari lagi). Unit: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Agenda: 0010/L/2026. Perihal: \"permohonan konfirmasi dan masukan atas rancangan permenko dan rancangan kepmenko PMK serta penyelarasan pengaturan gugus tugas daerah\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '28', NULL, '2026-11-26 08:35:30'),
('66', '1', '[MENDEKATI BATAS WAKTU] Disposisi Kepala Bagian Keuangan - Agenda 0010/L/2026', 'Batas waktu tindak lanjut disposisi jatuh pada 27-11-2026 (1 hari lagi). Unit: Kepala Bagian Keuangan. Agenda: 0010/L/2026. Perihal: \"permohonan konfirmasi dan masukan atas rancangan permenko dan rancangan kepmenko PMK serta penyelarasan pengaturan gugus tugas daerah\". Pastikan perkembangan tindak lanjut dipantau.', 'DISPOSISI_TUJUAN', '29', NULL, '2026-11-26 08:35:30'),
('67', '1', '[PERLU DISPOSISI] Surat Eksternal 0006/L/2026', 'Surat eksternal dari Menteri Kehutanan RI perihal \"Penetapan perubahan peruntukan kawasan hutan dan perubahan fungsi kawasan hutan yang berdampak penting dan cakupan luas serta bernilai strategis (DPCLS)\" telah diterima sejak 17-11-2026 14:22 (9 hari lalu) dan belum dibuatkan disposisi pimpinan.', 'SURAT_MASUK', '6', NULL, '2026-11-26 08:35:30');

-- ------------------------------------------------------------
-- Struktur Tabel: `permissions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `permission_code` varchar(100) NOT NULL,
  `permission_name` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_code` (`permission_code`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `permissions` (Total 16 baris)
INSERT INTO `permissions` (`id`, `permission_code`, `permission_name`, `description`) VALUES
('1', 'dashboard.view', 'Melihat dashboard', NULL),
('2', 'surat_masuk.view', 'Melihat surat masuk', NULL),
('3', 'surat_masuk.create', 'Mencatat surat masuk', NULL),
('4', 'surat_masuk.update', 'Mengubah data surat masuk', NULL),
('5', 'surat_masuk.verify', 'Memverifikasi surat masuk', NULL),
('6', 'surat_keluar.view', 'Melihat surat keluar', NULL),
('7', 'surat_keluar.create', 'Mencatat surat keluar', NULL),
('8', 'surat_keluar.update', 'Mengubah data surat keluar', NULL),
('9', 'surat_keluar.approve_record', 'Mencatat persetujuan surat keluar', NULL),
('10', 'disposisi.manage', 'Mengelola disposisi', NULL),
('11', 'monitoring.manage', 'Mengelola monitoring tindak lanjut', NULL),
('12', 'reports.view', 'Melihat laporan', NULL),
('13', 'reports.export', 'Mengekspor laporan', NULL),
('14', 'master.manage', 'Mengelola data master', NULL),
('15', 'users.manage', 'Mengelola pengguna dan peran', NULL),
('16', 'audit.view', 'Melihat audit log', NULL);

-- ------------------------------------------------------------
-- Struktur Tabel: `pimpinan_agenda_sequences`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `pimpinan_agenda_sequences`;
CREATE TABLE `pimpinan_agenda_sequences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit_code` varchar(20) NOT NULL,
  `tahun` smallint(5) unsigned NOT NULL,
  `last_number` bigint(20) unsigned NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pimpinan_seq_unit_tahun` (`unit_code`,`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `pimpinan_agenda_sequences` (Total 3 baris)
INSERT INTO `pimpinan_agenda_sequences` (`id`, `unit_code`, `tahun`, `last_number`, `updated_at`) VALUES
('1', 'SES', '2026', '2', '2026-11-20 09:46:58'),
('3', 'DISP_SK', '2026', '1', '2026-11-20 10:16:12'),
('4', 'DSK_SUPD1', '2026', '1', '2026-11-20 10:39:28');

-- ------------------------------------------------------------
-- Struktur Tabel: `role_permissions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `fk_role_permissions_permission` (`permission_id`),
  CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `role_permissions` (Total 48 baris)
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES
('1', '1', '2026-11-12 13:16:07'),
('1', '2', '2026-11-12 13:16:07'),
('1', '3', '2026-11-12 13:16:07'),
('1', '4', '2026-11-12 13:16:07'),
('1', '5', '2026-11-12 13:16:07'),
('1', '6', '2026-11-12 13:16:07'),
('1', '7', '2026-11-12 13:16:07'),
('1', '8', '2026-11-12 13:16:07'),
('1', '9', '2026-11-12 13:16:07'),
('1', '10', '2026-11-12 13:16:07'),
('1', '11', '2026-11-12 13:16:07'),
('1', '12', '2026-11-12 13:16:07'),
('1', '13', '2026-11-12 13:16:07'),
('1', '14', '2026-11-12 13:16:07'),
('1', '15', '2026-11-12 13:16:07'),
('1', '16', '2026-11-12 13:16:07'),
('2', '1', '2026-11-12 13:16:07'),
('2', '2', '2026-11-12 13:16:07'),
('2', '3', '2026-11-12 13:16:07'),
('2', '4', '2026-11-12 13:16:07'),
('2', '5', '2026-11-12 13:16:07'),
('2', '6', '2026-11-12 13:16:07'),
('2', '7', '2026-11-12 13:16:07'),
('2', '8', '2026-11-12 13:16:07'),
('2', '9', '2026-11-12 13:16:07'),
('2', '10', '2026-11-17 11:22:09'),
('2', '11', '2026-11-17 11:22:09'),
('2', '12', '2026-11-12 13:16:07'),
('2', '13', '2026-11-12 13:16:07'),
('3', '1', '2026-11-12 13:16:07'),
('3', '2', '2026-11-12 13:16:07'),
('3', '10', '2026-11-12 13:16:07'),
('3', '12', '2026-11-12 13:16:07'),
('4', '1', '2026-11-12 13:16:07'),
('4', '2', '2026-11-12 13:16:07'),
('4', '11', '2026-11-12 13:16:07'),
('4', '12', '2026-11-12 13:16:07'),
('5', '1', '2026-11-12 13:16:07'),
('5', '2', '2026-11-12 13:16:07'),
('5', '5', '2026-11-12 13:16:07'),
('5', '6', '2026-11-12 13:16:07'),
('5', '12', '2026-11-12 13:16:07'),
('5', '13', '2026-11-12 13:16:07'),
('5', '16', '2026-11-12 13:16:07'),
('6', '1', '2026-11-12 13:16:07'),
('6', '2', '2026-11-12 13:16:07'),
('6', '6', '2026-11-12 13:16:07'),
('6', '12', '2026-11-12 13:16:07');

-- ------------------------------------------------------------
-- Struktur Tabel: `roles`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_code` varchar(50) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_code` (`role_code`)
) ENGINE=InnoDB AUTO_INCREMENT=4980 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `roles` (Total 6 baris)
INSERT INTO `roles` (`id`, `role_code`, `role_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'SUPER_ADMIN', 'Super Admin', 'Pengelola konfigurasi dan akses sistem', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('2', 'ADMIN_PERSURATAN', 'Admin Persuratan', 'Pencatatan surat masuk dan surat keluar', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('3', 'ADMIN_DISPOSISI', 'Admin Disposisi', 'Pencatatan dan distribusi disposisi', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('4', 'ADMIN_MONITORING', 'Admin Monitoring', 'Pencatatan perkembangan tindak lanjut', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('5', 'VERIFIKATOR', 'Verifikator/Koordinator', 'Pemeriksaan data dan hasil tindak lanjut', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('6', 'KOORDINATOR_VIEWER', 'Koordinator/Viewer ULA', 'Melihat dashboard dan laporan internal Unit Layanan Administrasi', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07');

-- ------------------------------------------------------------
-- Struktur Tabel: `schema_migrations`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `schema_migrations`;
CREATE TABLE `schema_migrations` (
  `id` tinyint(3) unsigned NOT NULL,
  `version` int(10) unsigned NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `schema_migrations` (Total 1 baris)
INSERT INTO `schema_migrations` (`id`, `version`, `updated_at`) VALUES
('1', '11', '2026-11-26 11:30:16');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_keluar`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_keluar`;
CREATE TABLE `surat_keluar` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_agenda` varchar(60) NOT NULL,
  `tahun_agenda` smallint(5) unsigned NOT NULL,
  `urutan_agenda` bigint(20) unsigned NOT NULL,
  `nomor_surat` varchar(180) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `unit_pengolah_id` bigint(20) unsigned NOT NULL,
  `tujuan_nama` varchar(200) NOT NULL,
  `tujuan_unit_id` bigint(20) unsigned DEFAULT NULL,
  `tujuan_alamat` text DEFAULT NULL,
  `perihal` varchar(500) NOT NULL,
  `nomor_nota_dinas` varchar(180) DEFAULT NULL,
  `nomor_disposisi` varchar(100) DEFAULT NULL,
  `tanggal_nota_dinas` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `klasifikasi_id` bigint(20) unsigned DEFAULT NULL,
  `sifat_surat` varchar(30) NOT NULL DEFAULT 'BIASA',
  `status` varchar(40) NOT NULL DEFAULT 'KONSEP',
  `nama_pejabat_penyetuju` varchar(150) DEFAULT NULL,
  `jabatan_pejabat_penyetuju` varchar(180) DEFAULT NULL,
  `tanggal_persetujuan` datetime DEFAULT NULL,
  `nama_penandatangan` varchar(150) DEFAULT NULL,
  `jabatan_penandatangan` varchar(180) DEFAULT NULL,
  `tanggal_kirim` datetime DEFAULT NULL,
  `metode_pengiriman` varchar(30) DEFAULT NULL,
  `nomor_bukti_pengiriman` varchar(150) DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `sent_recorded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_surat_keluar_agenda` (`nomor_agenda`),
  UNIQUE KEY `uq_surat_keluar_sequence` (`unit_pengolah_id`,`tahun_agenda`,`urutan_agenda`),
  UNIQUE KEY `uq_sk_nomor_disposisi` (`nomor_disposisi`),
  KEY `idx_sk_tanggal_status` (`tanggal_surat`,`status`),
  KEY `idx_sk_unit_pengolah` (`unit_pengolah_id`),
  KEY `idx_sk_tujuan_unit` (`tujuan_unit_id`),
  KEY `idx_sk_nomor_surat` (`nomor_surat`),
  KEY `fk_sk_klasifikasi` (`klasifikasi_id`),
  KEY `fk_sk_created_by` (`created_by`),
  KEY `fk_sk_sent_by` (`sent_recorded_by`),
  CONSTRAINT `fk_sk_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_klasifikasi` FOREIGN KEY (`klasifikasi_id`) REFERENCES `klasifikasi_surat` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_sent_by` FOREIGN KEY (`sent_recorded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_tujuan_unit` FOREIGN KEY (`tujuan_unit_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_unit_pengolah` FOREIGN KEY (`unit_pengolah_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_sk_sifat` CHECK (`sifat_surat` in ('BIASA','PENTING','RAHASIA','SANGAT_RAHASIA')),
  CONSTRAINT `chk_sk_metode` CHECK (`metode_pengiriman` is null or `metode_pengiriman` in ('SURAT_FISIK','APLIKASI_RESMI','EMAIL_DINAS','LAINNYA')),
  CONSTRAINT `chk_sk_status` CHECK (`status` in ('KONSEP','DIPERIKSA','MENUNGGU_PERSETUJUAN','DISETUJUI','SUDAH_DINOMORI','DIKIRIM','DIARSIPKAN','DIBATALKAN','DITANDATANGANI','DISPOSISI','SELESAI'))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_keluar` (Total 3 baris)
INSERT INTO `surat_keluar` (`id`, `nomor_agenda`, `tahun_agenda`, `urutan_agenda`, `nomor_surat`, `tanggal_surat`, `unit_pengolah_id`, `tujuan_nama`, `tujuan_unit_id`, `tujuan_alamat`, `perihal`, `nomor_nota_dinas`, `nomor_disposisi`, `tanggal_nota_dinas`, `keterangan`, `klasifikasi_id`, `sifat_surat`, `status`, `nama_pejabat_penyetuju`, `jabatan_pejabat_penyetuju`, `tanggal_persetujuan`, `nama_penandatangan`, `jabatan_penandatangan`, `tanggal_kirim`, `metode_pengiriman`, `nomor_bukti_pengiriman`, `catatan_admin`, `created_by`, `sent_recorded_by`, `created_at`, `updated_at`) VALUES
('1', '0001/DIT_PEIPD/2026', '2026', '1', NULL, NULL, '10', 'Sesuai Nota Dinas', NULL, NULL, 'Penyampaian net/konsep surat keputusan kuasa pengguna anggaran tentang penunjukan narasumber dan moderator rapat konsolidasi annual work plan (AWP) pusat', '600.3.3/1487/SD.II/PEIPD', NULL, '2026-11-16', 'Ttd sesditjen', NULL, 'BIASA', 'SELESAI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2026-11-16 10:54:27', '2026-11-18 15:00:41'),
('7', '0001/DIT_SUPD1/2026', '2026', '1', NULL, '2026-11-16', '11', 'Sesuai Nota Dinas', NULL, NULL, 'Penyerahan hasil pekerjaan langsung vidio edukasi pengarusutamaan pemilihan sampah local service delivery improvement project (LSDP) Tahun 2026 subdit lingkungan hidup', '600.11/4440/SD V/SUPD I', '0001/SET/SUPD1/2026', '2026-11-16', 'Ttd sesditjen', NULL, 'BIASA', 'DISPOSISI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2026-11-16 16:32:26', '2026-11-20 10:39:28'),
('8', '0001/SETDIT/2026', '2026', '1', NULL, '2026-11-23', '9', 'Sesuai Nota Dinas', NULL, NULL, 'Penetapan Pemberian Bahan Bakar Minyak Kendaraan Dinas Jabatan dan Operasional Kantor Direktorat Jenderal Bina Pembangunan Daerah Kementerian Dalam Negeri Tahun Anggaran 2026', '000.2.7/01/BU/Set', NULL, '2026-11-23', 'Adc Sesditjen', NULL, 'BIASA', 'DITANDATANGANI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2', NULL, '2026-11-23 13:59:07', '2026-11-23 14:01:56');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_keluar_files`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_keluar_files`;
CREATE TABLE `surat_keluar_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_keluar_id` bigint(20) unsigned NOT NULL,
  `kategori_file` varchar(30) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `storage_path` varchar(500) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL,
  `sha256` char(64) DEFAULT NULL,
  `version_no` smallint(5) unsigned NOT NULL DEFAULT 1,
  `uploaded_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sk_file_version` (`surat_keluar_id`,`kategori_file`,`version_no`),
  KEY `idx_sk_files_hash` (`sha256`),
  KEY `fk_sk_files_user` (`uploaded_by`),
  CONSTRAINT `fk_sk_files_surat` FOREIGN KEY (`surat_keluar_id`) REFERENCES `surat_keluar` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_files_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_sk_file_category` CHECK (`kategori_file` in ('KONSEP','FINAL','NOTA_DINAS','LAMPIRAN','BUKTI_PENGIRIMAN','LAINNYA'))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_keluar_files` (Total 3 baris)
INSERT INTO `surat_keluar_files` (`id`, `surat_keluar_id`, `kategori_file`, `original_name`, `storage_path`, `mime_type`, `size_bytes`, `sha256`, `version_no`, `uploaded_by`, `created_at`) VALUES
('1', '7', 'FINAL', 'S_159_PK7_2026_Permintaan Masukan Mekanisme Kerja dan Pedoman SINBAS.pdf', 'storage/uploads/2026/11/d7deb1e5c3741a8d01b2c491b99e3e70970f83ac4f1b9bbb.pdf', 'application/pdf', '1326997', '7487b7d1dcef92b196a201efb365d0716b03a3143d33b0635fe0ea75db55d766', '1', '1', '2026-11-18 11:11:02'),
('2', '1', 'NOTA_DINAS', 'S_159_PK7_2026_Permintaan Masukan Mekanisme Kerja dan Pedoman SINBAS.pdf', 'storage/uploads/surat_keluar/sk_1_20261118_141704_666cefa1.pdf', 'application/pdf', '1326997', '7487b7d1dcef92b196a201efb365d0716b03a3143d33b0635fe0ea75db55d766', '1', '1', '2026-11-18 14:17:04'),
('3', '8', 'FINAL', '1797_L - ULA Bangda.pdf', 'storage/uploads/2026/11/574fdccd130457909655d3abb0bd1896fcc7853fdec20560.pdf', 'application/pdf', '488324', 'f55c8033f66d8db7455c22cd5c620289b45100e1236c63b5d0191e606b99c677', '1', '2', '2026-11-23 14:06:04');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_keluar_keterangan_histories`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_keluar_keterangan_histories`;
CREATE TABLE `surat_keluar_keterangan_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_keluar_id` bigint(20) unsigned NOT NULL,
  `keterangan` text NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_skkh_surat` (`surat_keluar_id`),
  KEY `fk_skkh_user` (`created_by`),
  CONSTRAINT `fk_skkh_surat` FOREIGN KEY (`surat_keluar_id`) REFERENCES `surat_keluar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_skkh_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_keluar_keterangan_histories` (Total 20 baris)
INSERT INTO `surat_keluar_keterangan_histories` (`id`, `surat_keluar_id`, `keterangan`, `created_by`, `created_at`) VALUES
('1', '1', 'Registrasi surat keluar dari Direktorat Perencanaan, Evaluasi dan Informasi Pembangunan Daerah (Nomor ND: 600.3.3/1487/SD.II/PEIPD) telah diterima dan diregistrasi oleh petugas.\nCatatan Awal: Sesditjen', '1', '2026-11-16 10:54:27'),
('2', '1', '[Pembaruan keterangan] koreksi', '1', '2026-11-16 10:55:36'),
('3', '1', '[Status: Diperiksa] koreksi', '1', '2026-11-16 14:59:05'),
('4', '7', 'Registrasi surat keluar dari Direktorat Sinkronisasi Urusan Pemerintahan Daerah I (Nomor ND: 600.11/4440/SD V/SUPD I) telah diterima dan diregistrasi oleh petugas.', '1', '2026-11-16 16:32:26'),
('5', '7', 'Perubahan data surat keluar dilakukan oleh petugas.\nCatatan Perubahan: Sesditjen', '1', '2026-11-16 16:33:59'),
('6', '7', 'Perubahan data surat keluar dilakukan oleh petugas.\nCatatan Perubahan: koreksi', '1', '2026-11-17 13:24:38'),
('7', '7', '[Tindak lanjut] Koreksi', '1', '2026-11-17 13:32:49'),
('8', '1', '[Pembaruan keterangan] sesditjen', '1', '2026-11-17 13:35:45'),
('9', '7', 'Perubahan data surat keluar dilakukan oleh petugas.', '1', '2026-11-17 14:05:01'),
('10', '7', '[Pembaruan keterangan] Ttd Sesditjen', '1', '2026-11-17 14:07:43'),
('11', '1', '[Dikembalikan] Koreksi', '1', '2026-11-17 14:15:20'),
('15', '7', 'Perubahan data surat internal dilakukan oleh petugas.', '1', '2026-11-18 14:13:59'),
('16', '1', 'Perubahan data surat internal dilakukan oleh petugas.', '1', '2026-11-18 14:17:04'),
('17', '1', '[Selesai] Ttd sesditjen', '1', '2026-11-18 15:00:41'),
('18', '7', '[Selesai] Ttd sesditjen', '1', '2026-11-18 15:04:36'),
('19', '7', 'Perubahan data surat internal dilakukan oleh petugas.', '1', '2026-11-20 10:16:12'),
('20', '8', 'Registrasi surat internal dari Sekretariat Direktorat Jenderal (Nomor ND: 000.2.7/01/BU/Set) telah diterima dan diregistrasi oleh petugas.\nCatatan Awal: Sesditjen', '2', '2026-11-23 13:59:07'),
('21', '8', '[Dikembalikan] Koreksi', '2', '2026-11-23 13:59:34'),
('22', '8', '[Diperiksa] Adc Sesditjen', '2', '2026-11-23 14:01:11'),
('23', '8', 'Perubahan data surat internal dilakukan oleh petugas.\nCatatan Perubahan: Ttd Sesditjen', '2', '2026-11-23 14:01:56');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_keluar_sequences`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_keluar_sequences`;
CREATE TABLE `surat_keluar_sequences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit_code` varchar(50) NOT NULL,
  `tahun` smallint(5) unsigned NOT NULL,
  `last_number` bigint(20) unsigned NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sk_seq_unit_tahun` (`unit_code`,`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_keluar_sequences` (Total 3 baris)
INSERT INTO `surat_keluar_sequences` (`id`, `unit_code`, `tahun`, `last_number`, `updated_at`) VALUES
('1', 'DIT_PEIPD', '2026', '1', '2026-11-16 10:54:27'),
('7', 'DIT_SUPD1', '2026', '1', '2026-11-16 16:32:26'),
('8', 'SETDIT', '2026', '1', '2026-11-23 13:59:07');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_keluar_status_histories`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_keluar_status_histories`;
CREATE TABLE `surat_keluar_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_keluar_id` bigint(20) unsigned NOT NULL,
  `status_lama` varchar(40) DEFAULT NULL,
  `status_baru` varchar(40) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `changed_by` bigint(20) unsigned NOT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sksh_surat_tanggal` (`surat_keluar_id`,`changed_at`),
  KEY `fk_sksh_user` (`changed_by`),
  CONSTRAINT `fk_sksh_surat` FOREIGN KEY (`surat_keluar_id`) REFERENCES `surat_keluar` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sksh_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_sksh_status` CHECK (`status_baru` in ('KONSEP','DIPERIKSA','MENUNGGU_PERSETUJUAN','DISETUJUI','SUDAH_DINOMORI','DIKIRIM','DIARSIPKAN','DIBATALKAN','DITANDATANGANI','DISPOSISI','SELESAI'))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_keluar_status_histories` (Total 10 baris)
INSERT INTO `surat_keluar_status_histories` (`id`, `surat_keluar_id`, `status_lama`, `status_baru`, `keterangan`, `changed_by`, `changed_at`) VALUES
('1', '1', NULL, 'KONSEP', 'Registrasi awal Nota Dinas dari DIT_PEIPD', '1', '2026-11-16 10:54:27'),
('2', '1', 'KONSEP', 'DIPERIKSA', 'koreksi', '1', '2026-11-16 14:59:05'),
('3', '7', NULL, 'DIPERIKSA', 'Registrasi awal Nota Dinas dari DIT_SUPD1', '1', '2026-11-16 16:32:26'),
('4', '7', 'DIPERIKSA', 'DITANDATANGANI', 'Status diubah melalui Edit Surat Keluar', '1', '2026-11-17 14:05:01'),
('7', '1', 'DIPERIKSA', 'DITANDATANGANI', 'Status diubah melalui Edit Surat Internal', '1', '2026-11-18 14:17:04'),
('8', '1', 'DITANDATANGANI', 'SELESAI', '[Selesai] Ttd sesditjen', '1', '2026-11-18 15:00:41'),
('9', '7', 'DITANDATANGANI', 'SELESAI', '[Selesai] Ttd sesditjen', '1', '2026-11-18 15:04:36'),
('10', '7', 'SELESAI', 'DISPOSISI', 'Status diubah melalui Edit Surat Internal', '1', '2026-11-20 10:16:12'),
('11', '8', NULL, 'DIPERIKSA', 'Registrasi awal Nota Dinas dari SETDIT', '2', '2026-11-23 13:59:07'),
('12', '8', 'DIPERIKSA', 'DITANDATANGANI', 'Status diubah melalui Edit Surat Internal', '2', '2026-11-23 14:01:56');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_masuk`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_masuk`;
CREATE TABLE `surat_masuk` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_agenda` varchar(60) NOT NULL,
  `tahun_agenda` smallint(5) unsigned NOT NULL,
  `urutan_agenda` bigint(20) unsigned NOT NULL,
  `nomor_surat` varchar(180) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_terima` datetime NOT NULL,
  `asal_nama` varchar(200) NOT NULL,
  `asal_unit_id` bigint(20) unsigned DEFAULT NULL,
  `perihal` varchar(500) NOT NULL,
  `arahan_menteri` text DEFAULT NULL,
  `arahan_sekjen_wamen` text DEFAULT NULL,
  `ringkasan` text DEFAULT NULL,
  `klasifikasi_id` bigint(20) unsigned DEFAULT NULL,
  `sifat_surat` varchar(30) NOT NULL DEFAULT 'BIASA',
  `pimpinan_pemberi_arahan` varchar(30) DEFAULT NULL,
  `nomor_agenda_sesditjen` varchar(60) DEFAULT NULL,
  `nomor_agenda_dirjen` varchar(100) DEFAULT NULL,
  `media_penerimaan` varchar(20) NOT NULL DEFAULT 'FISIK',
  `perlu_tindak_lanjut` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(40) NOT NULL DEFAULT 'DITERIMA',
  `duplicate_of_id` bigint(20) unsigned DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_surat_masuk_agenda` (`nomor_agenda`),
  UNIQUE KEY `uq_surat_masuk_sequence` (`tahun_agenda`,`urutan_agenda`),
  KEY `idx_surat_masuk_tanggal_terima` (`tanggal_terima`),
  KEY `idx_surat_masuk_status` (`status`),
  KEY `idx_surat_masuk_asal_unit` (`asal_unit_id`),
  KEY `idx_surat_masuk_nomor_tanggal` (`nomor_surat`,`tanggal_surat`),
  KEY `idx_surat_masuk_perihal` (`perihal`(191)),
  KEY `fk_sm_klasifikasi` (`klasifikasi_id`),
  KEY `fk_sm_duplicate_of` (`duplicate_of_id`),
  KEY `fk_sm_created_by` (`created_by`),
  KEY `fk_sm_verified_by` (`verified_by`),
  CONSTRAINT `fk_sm_asal_unit` FOREIGN KEY (`asal_unit_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_duplicate_of` FOREIGN KEY (`duplicate_of_id`) REFERENCES `surat_masuk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_klasifikasi` FOREIGN KEY (`klasifikasi_id`) REFERENCES `klasifikasi_surat` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_sm_sifat` CHECK (`sifat_surat` in ('BIASA','PENTING','RAHASIA','SANGAT_RAHASIA')),
  CONSTRAINT `chk_sm_media` CHECK (`media_penerimaan` in ('FISIK','ELEKTRONIK','LAINNYA')),
  CONSTRAINT `chk_sm_status` CHECK (`status` in ('DITERIMA','DIVERIFIKASI','MENUNGGU_DISPOSISI','DIDISPOSISIKAN','DALAM_TINDAK_LANJUT','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk` (Total 10 baris)
INSERT INTO `surat_masuk` (`id`, `nomor_agenda`, `tahun_agenda`, `urutan_agenda`, `nomor_surat`, `tanggal_surat`, `tanggal_terima`, `asal_nama`, `asal_unit_id`, `perihal`, `arahan_menteri`, `arahan_sekjen_wamen`, `ringkasan`, `klasifikasi_id`, `sifat_surat`, `pimpinan_pemberi_arahan`, `nomor_agenda_sesditjen`, `nomor_agenda_dirjen`, `media_penerimaan`, `perlu_tindak_lanjut`, `status`, `duplicate_of_id`, `catatan_admin`, `created_by`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
('1', 'SM/ULA/0001/XI/2026', '2026', '1', '28/2235/Jkt/Srt/B', '2026-11-10', '2026-11-12 14:37:33', 'Bank Indonesia', NULL, 'Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026', NULL, NULL, NULL, NULL, 'BIASA', NULL, NULL, NULL, 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-12 13:58:13', '2026-11-18 14:32:51'),
('2', '0002/L/2026', '2026', '2', '000.7.6.1/55/NAPPERINDA-PPPM', '2026-11-13', '2026-11-16 10:19:19', 'Pj.Sekda prov. Kalimantan Barat', NULL, 'permohonan saran dan masukan', NULL, NULL, NULL, NULL, 'BIASA', NULL, NULL, NULL, 'LAINNYA', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-16 10:19:19', '2026-11-16 13:41:15'),
('3', '0003/L/2026', '2026', '3', 'B-184/D.PHP.5/PP/11/2026', '2026-11-15', '2026-11-16 13:16:47', 'Deputi bidang perlindungan hak perempuan kementerian PPPA', NULL, 'pemberitahuan hal yang perlu diperhatikan pada rancangan SOP AP terpadu PPA', NULL, NULL, NULL, NULL, 'BIASA', NULL, NULL, NULL, 'ELEKTRONIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-16 13:16:47', '2026-11-16 13:21:03'),
('4', '0004/L/2026', '2026', '4', 'B-0785/D.07/HM.02.01/01/2026', '2026-11-11', '2026-11-16 14:40:20', 'Kementerian PPN/Bappenas', NULL, 'permohonan penyampaian anggota delegasi republik indonesia pada APFSD ke-13 di bangkok', NULL, NULL, NULL, NULL, 'BIASA', NULL, NULL, NULL, 'FISIK', '1', 'DALAM_TINDAK_LANJUT', NULL, NULL, '1', NULL, NULL, '2026-11-16 14:40:20', '2026-11-17 13:58:20'),
('5', '0005/L/2026', '2026', '5', '600.1.15/110', '2026-11-17', '2026-11-17 11:53:53', 'Setda Pemkab Deli Serdang', NULL, 'Penyampaian Data Pembebasan Persetujuan Bangunan Gedung (PBG), Pembebasan Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB), dan jumlah Unit Perumahan terbangun dalam mendukung Program Tiga Juta Rumah bagi Masyarakat Berpenghasilan Rendah(MBR) di Kab Deli Serdang', NULL, NULL, NULL, NULL, 'BIASA', 'KASUBBAG_TUPIM', NULL, NULL, 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-17 11:53:53', '2026-11-17 13:42:30'),
('6', '0006/L/2026', '2026', '6', 'S.253/MENHUT/PLA/RPH/PLA.03/10/2026', '2026-11-17', '2026-11-17 14:22:17', 'Menteri Kehutanan RI', NULL, 'Penetapan perubahan peruntukan kawasan hutan dan perubahan fungsi kawasan hutan yang berdampak penting dan cakupan luas serta bernilai strategis (DPCLS)', NULL, NULL, NULL, NULL, 'BIASA', 'KASUBBAG_TUPIM', NULL, NULL, 'FISIK', '1', 'DITERIMA', NULL, NULL, '1', NULL, NULL, '2026-11-17 14:32:51', '2026-11-18 14:22:17'),
('7', '0007/L/2026', '2026', '7', '100.3.2/13404/SET', '2026-11-18', '2026-11-18 14:48:11', 'Gubernur papua', NULL, 'Fasilitasi raperda provinsi papua', NULL, NULL, NULL, NULL, 'BIASA', 'DIRJEN', NULL, NULL, 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-18 14:48:11', '2026-11-18 14:49:42'),
('8', '0008/L/2026', '2026', '8', 'PB.01/1617-200/XI/2026', '2026-11-18', '2026-11-19 09:44:04', 'Kementerian ATR/BPN', NULL, 'tanggapan atas penerapan rencana tata ruang wilayah (RTRW) kab. muna', NULL, NULL, NULL, NULL, 'BIASA', 'DIRJEN', '0001/SET/L/2026', NULL, 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-19 11:46:44', '2026-11-20 09:44:04'),
('9', '0009/L/2026', '2026', '9', '500.13/152/DISPAREKRAF', '2026-11-18', '2026-11-19 15:21:45', 'Bupati Bantaeng Provinsi Sulawesi Selatan', NULL, 'Pengantar usulan program pengembangan pemasaran pariwisata kabupaten Bantaeng tahun 2027', NULL, NULL, NULL, NULL, 'BIASA', 'DIRJEN', '0001/SET/L/2026', '0009/L/2026', 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-19 15:21:45', '2026-11-19 15:23:24'),
('10', '0010/L/2026', '2026', '10', '4751/D.I/AP/11/2026', '2026-11-17', '2026-11-20 09:46:58', 'Kemenko Bidang PMK', NULL, 'permohonan konfirmasi dan masukan atas rancangan permenko dan rancangan kepmenko PMK serta penyelarasan pengaturan gugus tugas daerah', NULL, NULL, NULL, NULL, 'BIASA', 'SESDITJEN', '0002/SET/L/2026', NULL, 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-20 09:45:07', '2026-11-20 09:46:58');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_masuk_files`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_masuk_files`;
CREATE TABLE `surat_masuk_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_masuk_id` bigint(20) unsigned NOT NULL,
  `kategori_file` varchar(30) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `storage_path` varchar(500) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL,
  `sha256` char(64) DEFAULT NULL,
  `version_no` smallint(5) unsigned NOT NULL DEFAULT 1,
  `uploaded_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sm_file_version` (`surat_masuk_id`,`kategori_file`,`version_no`),
  KEY `idx_sm_files_hash` (`sha256`),
  KEY `fk_sm_files_user` (`uploaded_by`),
  CONSTRAINT `fk_sm_files_surat` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_files_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_sm_file_category` CHECK (`kategori_file` in ('SURAT_ASLI','LAMPIRAN','DISPOSISI','DISPOSISI_DIRJEN','DISPOSISI_SESDITJEN','DISPOSISI_TUPIM','DISPOSISI_LAINNYA','BUKTI_TINDAK_LANJUT','LAINNYA'))
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk_files` (Total 20 baris)
INSERT INTO `surat_masuk_files` (`id`, `surat_masuk_id`, `kategori_file`, `original_name`, `storage_path`, `mime_type`, `size_bytes`, `sha256`, `version_no`, `uploaded_by`, `created_at`) VALUES
('1', '1', 'DISPOSISI', '1754_L - ULA Bangda.pdf', 'storage/uploads/2026/11/d92ee94bc279f8e792b42712b439d984501141dce0f35d59.pdf', 'application/pdf', '469659', '1cc89a208398e9f73f7c16fd1c51774dc232951829184dc6f416cb10f6157bb1', '1', '1', '2026-11-12 14:42:49'),
('2', '2', 'SURAT_ASLI', '20261113132523DESA SAKTI_2026 SARAN MASUKAN RANPERGUB - BANGDA.pdf', 'storage/uploads/surat_masuk/sm_2_20261116_101919_2488b53f.pdf', 'application/pdf', '231789', 'e6dcff5adf52602abf9b74c980965c413de59205df11af4b858dfbe38e298b70', '1', '1', '2026-11-16 10:19:19'),
('3', '3', 'DISPOSISI', '20261115200122Surat Pemberitahuan Kemendagri.pdf', 'storage/uploads/surat_masuk/disp_7_20261116_132103_54b8c236.pdf', 'application/pdf', '214397', '3c782cb9db6b37e90f493fb6e325e6613a396b46fe6272c9eaf8cc6ee8e79ad5', '1', '1', '2026-11-16 13:21:03'),
('4', '2', 'DISPOSISI', 'e-1265TB.06.01 Permohonan Data SPM Sub Urusan Kebakaran.pdf', 'storage/uploads/surat_masuk/disp_8_20261116_134115_f25dda7a.pdf', 'application/pdf', '718979', '05033b46b9a20542a8e5833236df8e93aaf1b6874f471f0434d750a4679fb300', '1', '1', '2026-11-16 13:41:15'),
('6', '2', 'DISPOSISI', 'Surat Konsultasi Ranwal P_RPJMD.pdf', 'storage/uploads/surat_masuk/disp_10_20261116_142111_82dd8a34.pdf', 'application/pdf', '297895', '7c4241dc5b5f68cd85d43bba1b0b8c65a102ad45c59e88a89d0d863be215f6cc', '2', '1', '2026-11-16 14:21:11'),
('7', '3', 'DISPOSISI_SESDITJEN', 'Surat Konsultasi Ranwal P_RPJMD.pdf', 'storage/uploads/surat_masuk/disp_11_20261116_142409_b9106332.pdf', 'application/pdf', '297895', '7c4241dc5b5f68cd85d43bba1b0b8c65a102ad45c59e88a89d0d863be215f6cc', '1', '1', '2026-11-16 14:24:09'),
('8', '1', 'SURAT_ASLI', 'PERMOHONAN SARAN DAN MASUKAN RANPERGUB RENCANA PENGEMBANGAN KSP KAWASAN PERBATASAN ANTAR PROVINSI DAN KABUPATEN KOTA TAHUN 2026-2036.pdf', 'storage/uploads/surat_masuk/sm_1_20261116_143733_731a0014.pdf', 'application/pdf', '110520', '20345fc6a1bd249850f55c83747b62bb6f18d1fbbf5bc5fd017086ea9e6376d4', '1', '1', '2026-11-16 14:37:33'),
('9', '4', 'SURAT_ASLI', '369 Pengumpulan Data dan Infromasi_signed.pdf', 'storage/uploads/surat_masuk/sm_4_20261116_144020_3ee14a50.pdf', 'application/pdf', '270988', 'b9761ac3eb349bf681e90a428c4c932314268b607bc8f2b41ca40b8a2fc76103', '1', '1', '2026-11-16 14:40:20'),
('10', '4', 'DISPOSISI_DIRJEN', '20261028123045ok Pemutakhiran, Klasifikasi, Kodefikasi dan Nomenklatur Perencanaan Pembangunan Daerah Tahun 2027.pdf', 'storage/uploads/surat_masuk/disp_12_20261116_144054_faa8b5d5.pdf', 'application/pdf', '238785', 'ea8e66f12bf670284f4381ead820760b436191a47b6da162179e9f76cf6b592b', '1', '1', '2026-11-16 14:40:54'),
('11', '4', 'DISPOSISI_SESDITJEN', 'PERMOHONAN FASILITASI PT.SAS.pdf', 'storage/uploads/surat_masuk/disp_13_20261116_153256_1eff166b.pdf', 'application/pdf', '229829', '8ee9387db0714d464b9b3849ca82ca77885e826626ba1a64a7957ae975fbd7b1', '1', '1', '2026-11-16 15:32:56'),
('12', '5', 'DISPOSISI_TUPIM', 'Disposisi Kasubbag TU Pimpinan.pdf', 'storage/uploads/surat_masuk/disp_14_20261117_134230_1be36bee.pdf', 'application/pdf', '55258', '897b22c49e40abb79a7bea253d02151ae7ba5ee2bb0929935872cf8afbe1f228', '1', '1', '2026-11-17 13:42:30'),
('13', '6', 'SURAT_ASLI', 'Disposisi_Kasubbag_TU_Pimpinan.pdf', 'storage/uploads/surat_masuk/sm_6_20261118_142217_8657baad.pdf', 'application/pdf', '55258', '897b22c49e40abb79a7bea253d02151ae7ba5ee2bb0929935872cf8afbe1f228', '1', '1', '2026-11-18 14:22:17'),
('14', '1', 'DISPOSISI_SESDITJEN', '1787_L - ULA Bangda (2).pdf', 'storage/uploads/surat_masuk/disp_15_20261118_143251_af2a9a5b.pdf', 'application/pdf', '894645', 'a607a654957ce8610d7d2407ad16aed1c6d5de7fd546084b75e12f1c56da8efc', '1', '1', '2026-11-18 14:32:51'),
('15', '7', 'DISPOSISI_DIRJEN', '1761_L - ULA Bangda.pdf', 'storage/uploads/surat_masuk/disp_16_20261118_144942_44bc185f.pdf', 'application/pdf', '2196743', 'e3e7c46940c2c23e788491ffc6adcfc0dcbd73683a36723d427b659342298c86', '1', '1', '2026-11-18 14:49:42'),
('16', '7', 'DISPOSISI_SESDITJEN', '0759_SET_L_2026 - ULA Bangda.pdf', 'storage/uploads/surat_masuk/disp_17_20261118_145123_5fdaf18d.pdf', 'application/pdf', '2487657', '968a433d68045e09f7b4d0cf097bb7e2a8cbf7ee310829f51cafbfb2e5e2c441', '1', '1', '2026-11-18 14:51:23'),
('17', '8', 'DISPOSISI_SESDITJEN', 'Tanggapan  atas Penetapan  Rencana  Tata Ruang Wilayah (RTRW) Kabupaten Muna.pdf', 'storage/uploads/surat_masuk/disp_18_20261119_114934_d1c9be3e.pdf', 'application/pdf', '2611110', '2874aa8fa8ec162093b9595bb2c6f40d38b00d90c4a6e51013ffbe372cdd0c0d', '1', '1', '2026-11-19 11:49:34'),
('18', '9', 'DISPOSISI_DIRJEN', 'ND ST manado.pdf', 'storage/uploads/surat_masuk/disp_19_20261119_152254_a8efe34e.pdf', 'application/pdf', '444776', 'd7079b682259aba0e6730bf4b7faccbb04656bdd230033672a5dd62b51f6c234', '1', '1', '2026-11-19 15:22:54'),
('19', '9', 'DISPOSISI_SESDITJEN', 'ND ST kab serang.pdf', 'storage/uploads/surat_masuk/disp_20_20261119_152324_43274b7c.pdf', 'application/pdf', '578621', '2c249efd866b821a961d6a8224cc4fc4298837b0f69464fa902b7cd2b10b0a2e', '1', '1', '2026-11-19 15:23:24'),
('20', '10', 'DISPOSISI_DIRJEN', '-2026.11.18 Bappenas Kemendagri Surat Permintaan Masukan RPermenko PAUDHI.pdf', 'storage/uploads/surat_masuk/disp_21_20261120_094625_5df523ca.pdf', 'application/pdf', '1087023', '6bf5712c69157edfaffbc568937c1f6855f76abde44d026c07dfb9a284571a75', '1', '1', '2026-11-20 09:46:25'),
('21', '10', 'DISPOSISI_SESDITJEN', 'Permohonan Arahan untuk Prioritas Tahun 2027.pdf', 'storage/uploads/surat_masuk/disp_22_20261120_094820_ce87782a.pdf', 'application/pdf', '373207', '2e39ac6ce5a62e82916baecfed11b3c30612116d71caadafb5f212b9bfad924d', '1', '1', '2026-11-20 09:48:20');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_masuk_status_histories`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_masuk_status_histories`;
CREATE TABLE `surat_masuk_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_masuk_id` bigint(20) unsigned NOT NULL,
  `status_lama` varchar(40) DEFAULT NULL,
  `status_baru` varchar(40) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `changed_by` bigint(20) unsigned NOT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_smsh_surat_tanggal` (`surat_masuk_id`,`changed_at`),
  KEY `fk_smsh_user` (`changed_by`),
  CONSTRAINT `fk_smsh_surat` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_smsh_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_smsh_status` CHECK (`status_baru` in ('DITERIMA','DIVERIFIKASI','MENUNGGU_DISPOSISI','DIDISPOSISIKAN','DALAM_TINDAK_LANJUT','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk_status_histories` (Total 28 baris)
INSERT INTO `surat_masuk_status_histories` (`id`, `surat_masuk_id`, `status_lama`, `status_baru`, `keterangan`, `changed_by`, `changed_at`) VALUES
('1', '1', NULL, 'DITERIMA', 'Registrasi surat masuk', '1', '2026-11-12 13:58:13'),
('2', '1', 'DITERIMA', 'DIDISPOSISIKAN', 'Disposisi dicatat dan didistribusikan', '1', '2026-11-12 14:02:31'),
('3', '2', NULL, 'DITERIMA', 'Registrasi surat masuk di ULA', '1', '2026-11-16 10:19:19'),
('4', '3', NULL, 'DITERIMA', 'Registrasi surat masuk di ULA', '1', '2026-11-16 13:16:47'),
('5', '3', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-16 13:21:03'),
('6', '2', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 6 unit', '1', '2026-11-16 13:41:15'),
('7', '2', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-16 14:21:11'),
('8', '3', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-16 14:24:09'),
('9', '4', NULL, 'DITERIMA', 'Registrasi surat masuk di ULA', '1', '2026-11-16 14:40:20'),
('10', '4', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-16 14:40:54'),
('11', '4', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-16 15:32:56'),
('12', '5', NULL, 'DITERIMA', 'Registrasi surat masuk di ULA', '1', '2026-11-17 11:53:53'),
('13', '5', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (KASUBBAG_TUPIM) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-17 13:42:30'),
('14', '1', 'DIDISPOSISIKAN', 'DALAM_TINDAK_LANJUT', 'Status otomatis terbarui dari monitoring ULA (DIDISTRIBUSIKAN)', '1', '2026-11-17 13:55:56'),
('15', '4', 'DIDISPOSISIKAN', 'DALAM_TINDAK_LANJUT', 'Status otomatis terbarui dari monitoring ULA (SELESAI)', '1', '2026-11-17 13:58:20'),
('16', '6', NULL, 'DITERIMA', 'Registrasi surat masuk di ULA', '1', '2026-11-17 14:32:51'),
('17', '1', 'DALAM_TINDAK_LANJUT', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 2 unit', '1', '2026-11-18 14:32:51'),
('18', '7', NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', '1', '2026-11-18 14:48:11'),
('19', '7', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 2 unit', '1', '2026-11-18 14:49:42'),
('20', '7', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-18 14:51:23'),
('21', '8', NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', '1', '2026-11-19 11:46:44'),
('22', '8', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-19 11:49:34'),
('23', '9', NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', '1', '2026-11-19 15:21:45'),
('24', '9', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-19 15:22:54'),
('25', '9', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-19 15:23:24'),
('26', '10', NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', '1', '2026-11-20 09:45:07'),
('27', '10', 'DITERIMA', 'DIDISPOSISIKAN', 'Lembar Disposisi (DIRJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-20 09:46:25'),
('28', '10', 'DIDISPOSISIKAN', 'DIDISPOSISIKAN', 'Lembar Disposisi (SESDITJEN) dicatat dan didistribusikan ke 1 unit', '1', '2026-11-20 09:48:20');

-- ------------------------------------------------------------
-- Struktur Tabel: `surat_review_decisions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `surat_review_decisions`;
CREATE TABLE `surat_review_decisions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(20) NOT NULL,
  `entity_id` bigint(20) unsigned NOT NULL,
  `action` varchar(30) NOT NULL,
  `notes` text NOT NULL,
  `decided_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_review_entity` (`entity_type`,`entity_id`,`created_at`),
  KEY `idx_review_decider` (`decided_by`,`created_at`),
  CONSTRAINT `fk_review_decider` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Struktur Tabel: `units`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `units`;
CREATE TABLE `units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `unit_code` varchar(30) NOT NULL,
  `unit_name` varchar(180) NOT NULL,
  `level_unit` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_units_code` (`unit_code`),
  KEY `idx_units_parent` (`parent_id`),
  KEY `idx_units_level_active` (`level_unit`,`is_active`),
  CONSTRAINT `fk_units_parent` FOREIGN KEY (`parent_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_units_level` CHECK (`level_unit` in ('ESELON_I','ESELON_II','INTERNAL','EKSTERNAL','LAINNYA'))
) ENGINE=InnoDB AUTO_INCREMENT=19020 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `units` (Total 26 baris)
INSERT INTO `units` (`id`, `parent_id`, `unit_code`, `unit_name`, `level_unit`, `alamat`, `is_active`, `created_at`, `updated_at`) VALUES
('1', NULL, 'DITJEN_BANGDA', 'Direktorat Jenderal Bina Pembangunan Daerah', 'ESELON_I', NULL, '1', '2026-11-12 13:32:23', '2026-11-12 13:32:23'),
('2', '1', 'ULA_ADMIN', 'Unit Layanan Administrasi', 'INTERNAL', NULL, '1', '2026-11-12 13:32:23', '2026-11-12 13:32:23'),
('3', '1', 'BANGDA_PEIPD', 'Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah', 'ESELON_II', NULL, '1', '2026-11-12 13:52:35', '2026-11-12 13:52:35'),
('4', '1', 'BANGDA_SUPD 1', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah I', 'ESELON_II', NULL, '1', '2026-11-12 13:53:05', '2026-11-12 13:53:05'),
('5', '1', 'BANGDA_SUPD 2', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah II', 'ESELON_II', NULL, '1', '2026-11-12 13:53:32', '2026-11-12 13:53:32'),
('6', '1', 'BANGDA_SUPD 3', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah III', 'ESELON_II', NULL, '1', '2026-11-12 13:53:55', '2026-11-12 13:53:55'),
('7', '1', 'BANGDA_SUPD 4', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah IV', 'ESELON_II', NULL, '1', '2026-11-12 13:54:16', '2026-11-12 13:54:16'),
('8', '1', 'BANGDA_SESDITJEN', 'Sekretaris Direktorat Jendral Bina Pembangunan Daerah', 'ESELON_II', NULL, '1', '2026-11-12 13:54:36', '2026-11-12 13:54:36'),
('9', '1', 'SETDIT', 'Sekretariat Direktorat Jenderal', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('10', '1', 'DIT_PEIPD', 'Direktorat Perencanaan, Evaluasi dan Informasi Pembangunan Daerah', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('11', '1', 'DIT_SUPD1', 'Direktorat Sinkronisasi Urusan Pemerintahan Daerah I', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('12', '1', 'DIT_SUPD2', 'Direktorat Sinkronisasi Urusan Pemerintahan Daerah II', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('13', '1', 'DIT_SUPD3', 'Direktorat Sinkronisasi Urusan Pemerintahan Daerah III', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('14', '1', 'DIT_SUPD4', 'Direktorat Sinkronisasi Urusan Pemerintahan Daerah IV', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('15', '1', 'DIT_FKKPD', 'Direktorat Fasilitasi Kelembagaan dan Kepegawaian Perangkat Daerah', 'ESELON_II', NULL, '1', '2026-11-16 09:04:25', '2026-11-16 09:04:25'),
('1857', '9', 'BAGIAN UMUM', 'Bagian Umum', 'INTERNAL', NULL, '1', '2026-11-16 13:49:53', '2026-11-16 13:49:53'),
('1991', '8', 'KABAG_PERENCANAAN', 'Kepala Bagian Perencanaan', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1992', '8', 'KABAG_KEUANGAN', 'Kepala Bagian Keuangan', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1993', '8', 'KOOR_PUU', 'Koordinator pada Bidang PUU', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1994', '8', 'KABAG_UMUM', 'Kepala Bagian Umum', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1995', '8', 'KABAG_LAINNYA', 'Kepala Bagian (sesuai arahan pimpinan)', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1996', '3', 'KASUBBAG_TU_PEIPD', 'Kasubbag TU Dit. PEIPD', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1997', '4', 'KASUBBAG_TU_SUPD1', 'Kasubbag TU Dit. SUPD I', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1998', '5', 'KASUBBAG_TU_SUPD2', 'Kasubbag TU Dit. SUPD II', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('1999', '6', 'KASUBBAG_TU_SUPD3', 'Kasubbag TU Dit. SUPD III', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39'),
('2000', '7', 'KASUBBAG_TU_SUPD4', 'Kasubbag TU Dit. SUPD IV', 'INTERNAL', NULL, '1', '2026-11-16 14:07:39', '2026-11-16 14:07:39');

-- ------------------------------------------------------------
-- Struktur Tabel: `user_roles`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `fk_user_roles_role` (`role_id`),
  CONSTRAINT `fk_user_roles_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `user_roles` (Total 3 baris)
INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES
('1', '1', '2026-11-18 08:32:16'),
('2', '2', '2026-11-16 09:04:25'),
('2', '5', '2026-11-13 11:07:30');

-- ------------------------------------------------------------
-- Struktur Tabel: `users`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit_id` bigint(20) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_unit_active` (`unit_id`,`is_active`),
  CONSTRAINT `fk_users_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `users` (Total 2 baris)
INSERT INTO `users` (`id`, `unit_id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `is_active`, `last_login_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
('1', '2', 'Ahmad Haidir', 'haidir.tupim', 'ahmadhaidir787@gmail.com', NULL, '$2y$10$YqHgQqPsF.TZq5bB1G.iDOtjvfsJ8kcCyQrPtYFcvzo/SZrbjNgZG', NULL, '1', '2026-11-26 13:06:47', '2026-11-12 13:32:23', '2026-11-26 13:06:47', NULL),
('2', '2', 'Ulabangda', 'ula.bangda', NULL, NULL, '$2y$10$xhHt/utyMzFLAzpntCnXxO1tNsJ44sBfiuBpyKdalwFaHCLOZensu', NULL, '1', '2026-11-26 08:27:45', '2026-11-13 11:07:30', '2026-11-26 08:27:45', NULL);

SET FOREIGN_KEY_CHECKS = 1;
-- ============================================================
-- SELESAI PENCADANGAN: 26 Tabel, 454 Baris
-- ============================================================
