-- ============================================================
-- SIPAS-BANGDA - CADANGAN DATABASE SISTEM PERSURATAN TERPUSAT
-- Ditjen Bina Pembangunan Daerah - Kementerian Dalam Negeri
-- Tanggal Pembuatan : 2026-11-13 14:03:46 WIB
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `audit_logs` (Total 11 baris)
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
('11', '1', 'UPDATE_USER', 'users', '1', NULL, '{\"name\":\"Ahmad Haidir\",\"username\":\"haidir.tupim\",\"roles_count\":5}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-13 13:58:32');

-- ------------------------------------------------------------
-- Struktur Tabel: `disposisi`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `disposisi`;
CREATE TABLE `disposisi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_masuk_id` bigint(20) unsigned NOT NULL,
  `nomor_disposisi` varchar(100) DEFAULT NULL,
  `tanggal_disposisi` datetime NOT NULL,
  `nama_pemberi_arahan` varchar(150) NOT NULL,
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
  CONSTRAINT `fk_disposisi_surat` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_disposisi_user` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_disposisi_status` CHECK (`status` in ('AKTIF','SELESAI','DIBATALKAN'))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `disposisi` (Total 1 baris)
INSERT INTO `disposisi` (`id`, `surat_masuk_id`, `nomor_disposisi`, `tanggal_disposisi`, `nama_pemberi_arahan`, `jabatan_pemberi_arahan`, `instruksi`, `batas_waktu_default`, `status`, `dicatat_oleh`, `created_at`, `updated_at`) VALUES
('1', '1', NULL, '2026-11-12 14:01:00', 'Restuardy Daud', 'Dirjen Bangda', 'koordinasikan', '2026-11-12', 'AKTIF', '1', '2026-11-12 14:02:31', '2026-11-12 14:02:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `disposisi_tujuan` (Total 1 baris)
INSERT INTO `disposisi_tujuan` (`id`, `disposisi_id`, `unit_id`, `nama_pic`, `jabatan_pic`, `instruksi_khusus`, `tanggal_distribusi`, `metode_distribusi`, `nomor_bukti_distribusi`, `tanggal_konfirmasi_terima`, `batas_waktu`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
('1', '1', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12', 'DIDISTRIBUSIKAN', NULL, '2026-11-12 14:02:31', '2026-11-12 14:02:31');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `nomor_agenda_sequences` (Total 1 baris)
INSERT INTO `nomor_agenda_sequences` (`id`, `jenis_agenda`, `tahun`, `last_number`, `updated_at`) VALUES
('1', 'SM', '2026', '1', '2026-11-12 13:58:13');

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `notifications` (Total 1 baris)
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `entity_type`, `entity_id`, `read_at`, `created_at`) VALUES
('1', '1', '[TERLAMBAT] Disposisi Sekretaris Direktorat Jendral Bina Pembangunan Daerah - Agenda SM/ULA/0001/XI/2026', 'Tenggat waktu tindak lanjut pada surat agenda SM/ULA/0001/XI/2026 telah TERLEWATI 1 hari (Batas: 12-11-2026). Unit tujuan: Sekretaris Direktorat Jendral Bina Pembangunan Daerah. Perihal: \"Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026\". Segera lakukan konfirmasi atau pembaruan monitoring.', 'DISPOSISI_TUJUAN', '1', '2026-11-13 13:40:55', '2026-11-13 11:07:30');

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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- Data Tabel: `role_permissions` (Total 46 baris)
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `roles` (Total 6 baris)
INSERT INTO `roles` (`id`, `role_code`, `role_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'SUPER_ADMIN', 'Super Admin', 'Pengelola konfigurasi dan akses sistem', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('2', 'ADMIN_PERSURATAN', 'Admin Persuratan', 'Pencatatan surat masuk dan surat keluar', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('3', 'ADMIN_DISPOSISI', 'Admin Disposisi', 'Pencatatan dan distribusi disposisi', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('4', 'ADMIN_MONITORING', 'Admin Monitoring', 'Pencatatan perkembangan tindak lanjut', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('5', 'VERIFIKATOR', 'Verifikator/Koordinator', 'Pemeriksaan data dan hasil tindak lanjut', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07'),
('6', 'KOORDINATOR_VIEWER', 'Koordinator/Viewer ULA', 'Melihat dashboard dan laporan internal Unit Layanan Administrasi', '1', '2026-11-12 13:16:07', '2026-11-12 13:16:07');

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
  UNIQUE KEY `uq_surat_keluar_sequence` (`tahun_agenda`,`urutan_agenda`),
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
  CONSTRAINT `chk_sk_status` CHECK (`status` in ('KONSEP','DIPERIKSA','MENUNGGU_PERSETUJUAN','DISETUJUI','SUDAH_DINOMORI','DIKIRIM','DIARSIPKAN','DIBATALKAN')),
  CONSTRAINT `chk_sk_metode` CHECK (`metode_pengiriman` is null or `metode_pengiriman` in ('SURAT_FISIK','APLIKASI_RESMI','EMAIL_DINAS','LAINNYA'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  CONSTRAINT `chk_sk_file_category` CHECK (`kategori_file` in ('KONSEP','FINAL','LAMPIRAN','BUKTI_PENGIRIMAN','LAINNYA'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  CONSTRAINT `chk_sksh_status` CHECK (`status_baru` in ('KONSEP','DIPERIKSA','MENUNGGU_PERSETUJUAN','DISETUJUI','SUDAH_DINOMORI','DIKIRIM','DIARSIPKAN','DIBATALKAN'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `ringkasan` text DEFAULT NULL,
  `klasifikasi_id` bigint(20) unsigned DEFAULT NULL,
  `sifat_surat` varchar(30) NOT NULL DEFAULT 'BIASA',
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk` (Total 1 baris)
INSERT INTO `surat_masuk` (`id`, `nomor_agenda`, `tahun_agenda`, `urutan_agenda`, `nomor_surat`, `tanggal_surat`, `tanggal_terima`, `asal_nama`, `asal_unit_id`, `perihal`, `ringkasan`, `klasifikasi_id`, `sifat_surat`, `media_penerimaan`, `perlu_tindak_lanjut`, `status`, `duplicate_of_id`, `catatan_admin`, `created_by`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
('1', 'SM/ULA/0001/XI/2026', '2026', '1', '28/2235/Jkt/Srt/B', '2026-11-10', '2026-11-12 13:56:00', 'Bank Indonesia', NULL, 'Penyampaian buku statistik ekonomi dan keuangan daerah (SEKDA) provinsi DKI Jakarta edisi september 2026', NULL, NULL, 'BIASA', 'FISIK', '1', 'DIDISPOSISIKAN', NULL, NULL, '1', NULL, NULL, '2026-11-12 13:58:13', '2026-11-12 14:02:31');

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
  CONSTRAINT `chk_sm_file_category` CHECK (`kategori_file` in ('SURAT_ASLI','LAMPIRAN','DISPOSISI','BUKTI_TINDAK_LANJUT','LAINNYA'))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk_files` (Total 1 baris)
INSERT INTO `surat_masuk_files` (`id`, `surat_masuk_id`, `kategori_file`, `original_name`, `storage_path`, `mime_type`, `size_bytes`, `sha256`, `version_no`, `uploaded_by`, `created_at`) VALUES
('1', '1', 'DISPOSISI', '1754_L - ULA Bangda.pdf', 'storage/uploads/2026/11/d92ee94bc279f8e792b42712b439d984501141dce0f35d59.pdf', 'application/pdf', '469659', '1cc89a208398e9f73f7c16fd1c51774dc232951829184dc6f416cb10f6157bb1', '1', '1', '2026-11-12 14:42:49');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `surat_masuk_status_histories` (Total 2 baris)
INSERT INTO `surat_masuk_status_histories` (`id`, `surat_masuk_id`, `status_lama`, `status_baru`, `keterangan`, `changed_by`, `changed_at`) VALUES
('1', '1', NULL, 'DITERIMA', 'Registrasi surat masuk', '1', '2026-11-12 13:58:13'),
('2', '1', 'DITERIMA', 'DIDISPOSISIKAN', 'Disposisi dicatat dan didistribusikan', '1', '2026-11-12 14:02:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Tabel: `units` (Total 8 baris)
INSERT INTO `units` (`id`, `parent_id`, `unit_code`, `unit_name`, `level_unit`, `alamat`, `is_active`, `created_at`, `updated_at`) VALUES
('1', NULL, 'DITJEN_BANGDA', 'Direktorat Jenderal Bina Pembangunan Daerah', 'ESELON_I', NULL, '1', '2026-11-12 13:32:23', '2026-11-12 13:32:23'),
('2', '1', 'ULA_ADMIN', 'Unit Layanan Administrasi', 'INTERNAL', NULL, '1', '2026-11-12 13:32:23', '2026-11-12 13:32:23'),
('3', '1', 'BANGDA_PEIPD', 'Direktur Perencanaan, Evaluasi Dan Informasi Pembangunan Daerah', 'ESELON_II', NULL, '1', '2026-11-12 13:52:35', '2026-11-12 13:52:35'),
('4', '1', 'BANGDA_SUPD 1', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah I', 'ESELON_II', NULL, '1', '2026-11-12 13:53:05', '2026-11-12 13:53:05'),
('5', '1', 'BANGDA_SUPD 2', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah II', 'ESELON_II', NULL, '1', '2026-11-12 13:53:32', '2026-11-12 13:53:32'),
('6', '1', 'BANGDA_SUPD 3', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah III', 'ESELON_II', NULL, '1', '2026-11-12 13:53:55', '2026-11-12 13:53:55'),
('7', '1', 'BANGDA_SUPD 4', 'Direktur Sinkronisasi Urusan Pemerintahan Daerah IV', 'ESELON_II', NULL, '1', '2026-11-12 13:54:16', '2026-11-12 13:54:16'),
('8', '1', 'BANGDA_SESDITJEN', 'Sekretaris Direktorat Jendral Bina Pembangunan Daerah', 'ESELON_II', NULL, '1', '2026-11-12 13:54:36', '2026-11-12 13:54:36');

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

-- Data Tabel: `user_roles` (Total 6 baris)
INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES
('1', '1', '2026-11-13 13:58:32'),
('1', '2', '2026-11-13 13:58:32'),
('1', '3', '2026-11-13 13:58:32'),
('1', '4', '2026-11-13 13:58:32'),
('1', '6', '2026-11-13 13:58:32'),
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
('1', '2', 'Ahmad Haidir', 'haidir.tupim', 'ahmadhaidir787@gmail.com', NULL, '$2y$10$8nBSotWWWGFydWZQ2Vvj9.dss/piSQTD655DP/4F9.UM74335mD0G', NULL, '1', '2026-11-13 11:52:35', '2026-11-12 13:32:23', '2026-11-13 11:52:35', NULL),
('2', '2', 'Ulabangda', 'ula.bangda', NULL, NULL, '$2y$10$D6g3FHKfeaC/RmGos4x6GOvrLGdKVxtv9hEnn5pIJ6pUs7o.W36zO', NULL, '0', NULL, '2026-11-13 11:07:30', '2026-11-13 13:43:01', NULL);

SET FOREIGN_KEY_CHECKS = 1;
-- ============================================================
-- SELESAI PENCADANGAN: 22 Tabel, 103 Baris
-- ============================================================
