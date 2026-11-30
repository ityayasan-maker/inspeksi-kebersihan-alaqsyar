-- ============================================================
-- Migrasi Database: Portal HR/GA Yayasan Am Badar
-- Menambahkan Jabatan & TTD Digital pada Users,
-- serta Modul Pencatatan Surat, 3 Template Surat Terformat,
-- Lampiran, Approval TTD, dan Log Pengiriman Email.
-- ============================================================

-- 1. Tambah kolom jabatan & ttd_image pada tabel users
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `jabatan` VARCHAR(100) NULL AFTER `role`;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `ttd_image` VARCHAR(255) NULL AFTER `photo`;

-- 2. Tabel induk surat & pencatatan agenda
CREATE TABLE IF NOT EXISTS `surat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `jenis_surat` VARCHAR(50) NOT NULL COMMENT 'rfp_perjalanan, tugas_lembur, rfp_operasional, surat_keluar, surat_masuk',
  `nomor_surat` VARCHAR(100) NULL,
  `kode_klasifikasi` VARCHAR(30) DEFAULT '102.5',
  `kode_instansi` VARCHAR(30) DEFAULT 'YAM',
  `tanggal_surat` DATE NOT NULL,
  `unit` VARCHAR(100) NOT NULL DEFAULT 'Yayasan Am Badar',
  `perihal` VARCHAR(255) NOT NULL,
  `total_nominal` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `data_json` LONGTEXT NULL,
  `status` ENUM('draft','pending','approved','sent') NOT NULL DEFAULT 'draft',
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_surat_jenis` (`jenis_surat`),
  INDEX `idx_surat_tanggal` (`tanggal_surat`),
  INDEX `idx_surat_nomor` (`nomor_surat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel rincian item RFP & Laporan Beban Perjalanan Dinas
CREATE TABLE IF NOT EXISTS `surat_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `surat_id` INT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  `deskripsi` VARCHAR(255) NOT NULL,
  `nominal` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `rekening_tujuan` VARCHAR(255) NULL,
  `dasar_url` TEXT NULL,
  `rute_pergi` VARCHAR(255) NULL,
  `rute_pulang` VARCHAR(255) NULL,
  `jarak_km` DECIMAL(8,2) NOT NULL DEFAULT 0,
  `foto_bukti` VARCHAR(255) NULL,
  CONSTRAINT `fk_surat_items_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel lampiran foto / bukti tagihan surat
CREATE TABLE IF NOT EXISTS `surat_lampiran` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `surat_id` INT NOT NULL,
  `judul` VARCHAR(255) NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_surat_lampiran_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel approval & tanda tangan pejabat pada surat
CREATE TABLE IF NOT EXISTS `surat_approvals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `surat_id` INT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  `peran_label` VARCHAR(100) NOT NULL,
  `posisi_section` ENUM('utama','lampiran') NOT NULL DEFAULT 'utama',
  `user_id` INT NULL,
  `nama_pejabat` VARCHAR(150) NOT NULL,
  `jabatan_pejabat` VARCHAR(150) NOT NULL,
  `ttd_image` VARCHAR(255) NULL,
  `status_ttd` ENUM('pending','signed') NOT NULL DEFAULT 'signed',
  `signed_at` DATETIME NULL,
  CONSTRAINT `fk_surat_approvals_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel log pengiriman email surat
CREATE TABLE IF NOT EXISTS `surat_email_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `surat_id` INT NOT NULL,
  `penerima_email` VARCHAR(255) NOT NULL,
  `cc_email` VARCHAR(255) NULL,
  `subjek` VARCHAR(255) NOT NULL,
  `status` ENUM('sent','failed') NOT NULL,
  `error_message` TEXT NULL,
  `sent_by` INT NOT NULL,
  `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_surat_email_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Pengaturan default HR/GA & Surat
INSERT IGNORE INTO `settings` (`key_name`, `value`, `group_name`, `label`) VALUES
('surat_kode_instansi', 'YAM', 'surat', 'Kode Instansi Nomor Surat'),
('surat_kode_klasifikasi', '102.5', 'surat', 'Kode Klasifikasi Default'),
('surat_tarif_km', '2000', 'surat', 'Tarif Perjalanan Dinas per KM (Rp)'),
('surat_cap_transport', '50000', 'surat', 'Batas Maksimal Biaya Transport (Rp)');
