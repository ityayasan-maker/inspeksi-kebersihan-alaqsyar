-- ============================================================
-- Seeder 3 Contoh Surat Resmi HR/GA Yayasan Am Badar
-- 1. RFP Reimburse Perjalanan Kajian Wali Murid (SMP Al-AqSyar)
-- 2. Surat Tugas Lembur (1557/102.5/YAM/XI/2026)
-- 3. RFP Langganan ChatGPT Plus & Google Cloud Yayasan
-- ============================================================

-- 1. RFP Reimburse Perjalanan Kajian Wali Murid
INSERT INTO `surat` (`jenis_surat`, `nomor_surat`, `kode_klasifikasi`, `kode_instansi`, `tanggal_surat`, `unit`, `perihal`, `total_nominal`, `data_json`, `status`, `created_by`)
VALUES (
  'rfp_perjalanan',
  NULL,
  '102.5',
  'YAM',
  '2026-10-13',
  'SMP Al-AqSyar',
  'Reimburse Perjalanan Kajian Wali Murid',
  400800.00,
  '{"kota_surat":"Bogor","judul_lampiran_perjalanan":"LAPORAN BEBAN PERJALANAN DINAS KEGIATAN KAJIAN WALI MURID SMP AL-AQSYAR","subjudul_lampiran":"Guru yang hadir Kegiatan Kajian wali murid tanggal 26 September 2026","tarif_per_km":2000,"cap_transport":50000}',
  'approved',
  1
);
SET @id_rfp1 = LAST_INSERT_ID();

INSERT INTO `surat_items` (`surat_id`, `urutan`, `deskripsi`, `nominal`, `rekening_tujuan`, `dasar_url`, `rute_pergi`, `rute_pulang`, `jarak_km`) VALUES
(@id_rfp1, 1,  'Reimburse Perjalanan Dinas Kajian Wali Murid SMP an. Yosep Fauzi, S.Pd', 35600, 'Sesuai no rekening guru', 'https://drive.google.com/file/d/1-7i5xvwx3-IuXxqKlfVeBXu4VzuE8EZk/view', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 8.9),
(@id_rfp1, 2,  'Eki Yuliyanti, M.Pd',   50000, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 16.0),
(@id_rfp1, 3,  'Ersi Syaulla, M.Pd',    50000, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 13.0),
(@id_rfp1, 4,  'Ikbar Fauzi, M.Pd',     50000, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 15.0),
(@id_rfp1, 5,  'Ayu Widia, S.Pd',       40000, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 10.0),
(@id_rfp1, 6,  'Isep Nurzaman, S.Pd',   48000, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 12.0),
(@id_rfp1, 7,  'Endeh Nurfadilah, S.Pd',30800, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 7.7),
(@id_rfp1, 8,  'Sunandar, SH',          30800, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 0.7),
(@id_rfp1, 9,  'Eni Kustini, S.Pd',     34800, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 8.7),
(@id_rfp1, 10, 'Hendrayana',            30800, 'Sesuai no rekening guru', '', 'Rumah - SMP Al-AqSyar', 'SMP Al-AqSyar - Rumah', 2.3);

INSERT INTO `surat_approvals` (`surat_id`, `urutan`, `peran_label`, `posisi_section`, `nama_pejabat`, `jabatan_pejabat`, `status_ttd`, `signed_at`) VALUES
(@id_rfp1, 1, 'Diverifikasi oleh', 'utama',    'Mas Agung Prawira Utama', 'Koordinator HR-GA',     'signed', NOW()),
(@id_rfp1, 2, 'Dibuat oleh',       'utama',    'Mohamad Pandu Agung',     'Admin HR-GA',           'signed', NOW()),
(@id_rfp1, 3, 'Mengetahui',        'lampiran', 'Yosep Fauzi, S.Pd',       'Kepala SMP Al-AqSyar',  'signed', NOW()),
(@id_rfp1, 4, 'Ketua Pelaksana',   'lampiran', 'Eki Yuliyanti, M.Pd',     'Ketua Pelaksana',       'signed', NOW());

-- 2. Surat Tugas Lembur (1557/102.5/YAM/XI/2026)
INSERT INTO `surat` (`jenis_surat`, `nomor_surat`, `kode_klasifikasi`, `kode_instansi`, `tanggal_surat`, `unit`, `perihal`, `total_nominal`, `data_json`, `status`, `created_by`)
VALUES (
  'tugas_lembur',
  '1557/102.5/YAM/XI/2026',
  '102.5',
  'YAM',
  '2026-11-21',
  'Yayasan Am Badar',
  'Penugasan Lembur di Lingkungan Yayasan',
  0.00,
  '{"kota_surat":"Bogor","pemberi_nama":"Muhammad Imam Hanif Hikmat","pemberi_jabatan":"IT","penerima_nama":"Joko Purnomo","penerima_jabatan":"IT Support","hari_tanggal_lembur":"Sabtu, 21 November 2026","durasi_lembur":"sesuai presensi","lokasi_lembur":"Unit SMK dan SMP Al-AqSyar, Ruang Server Yayasan","alasan_lembur":"monitoring upgrade jaringan","hasil_diharapkan":"pekerjaan upgrade jaringan terpantau dan tercatat","nb_lembur":"NB: karena sampai malam, fee lembur menjadi Rp150.000."}',
  'approved',
  1
);
SET @id_lembur = LAST_INSERT_ID();

INSERT INTO `surat_approvals` (`surat_id`, `urutan`, `peran_label`, `posisi_section`, `nama_pejabat`, `jabatan_pejabat`, `status_ttd`, `signed_at`) VALUES
(@id_lembur, 1, 'Pemberi Tugas', 'utama', 'Hanif Hikmat', 'Koordinator IT', 'signed', NOW());

-- 3. RFP Langganan ChatGPT Plus & Google Cloud Yayasan
INSERT INTO `surat` (`jenis_surat`, `nomor_surat`, `kode_klasifikasi`, `kode_instansi`, `tanggal_surat`, `unit`, `perihal`, `total_nominal`, `data_json`, `status`, `created_by`)
VALUES (
  'rfp_operasional',
  NULL,
  '102.5',
  'YAM',
  '2026-11-06',
  'Yayasan Am Badar',
  'Langganan ChatGPT Plus IT dan HRGA ; Langganan Google Cloud Yayasan',
  751280.00,
  '{"kota_surat":"Bogor"}',
  'approved',
  1
);
SET @id_rfp2 = LAST_INSERT_ID();

INSERT INTO `surat_items` (`surat_id`, `urutan`, `deskripsi`, `nominal`, `rekening_tujuan`, `dasar_url`) VALUES
(@id_rfp2, 1, 'Perpanjangan Langganan ChatGPT Plus 26 Oktober - 25 November (Email: ityayasan@alaqsyar.sch.id)', 349000, 'Gopay Pak Hanif', 'https://docs.google.com/document/d/1HvMup6XtLWtk2tC96x2weUKufa0YRuR0/edit'),
(@id_rfp2, 2, 'Perpanjangan Langganan ChatGPT Plus 29 Oktober - 28 November (Email: mas.agung@alaqsyar.sch.id)', 349000, 'Gopay 0822-9924-3907', 'https://drive.google.com/file/d/1COvGZVrQvY0Vdz55hA-FpNtVTzKdexGv/view'),
(@id_rfp2, 3, 'Perpanjangan Langganan Google Cloud 27 Oktober - 26 November (Email: yayasan.ambadar27@gmail.com)', 53280, 'Gopay 0822-9924-3907', 'https://docs.google.com/document/d/1lEq5CPYcXkmvN7--L9vj4zJO_AX0B_6-/edit');

INSERT INTO `surat_approvals` (`surat_id`, `urutan`, `peran_label`, `posisi_section`, `nama_pejabat`, `jabatan_pejabat`, `status_ttd`, `signed_at`) VALUES
(@id_rfp2, 1, 'Diverifikasi oleh', 'utama', 'Hanif Hikmat',              'Koordinator IT',            'signed', NOW()),
(@id_rfp2, 2, 'Diverifikasi oleh', 'utama', 'Mas Agung Prawira Utama',   'Koordinator HR-GA',         'signed', NOW()),
(@id_rfp2, 3, 'Dibuat oleh',       'utama', 'Mohamad Pandu Agung',       'Admin HR-GA',               'signed', NOW()),
(@id_rfp2, 4, 'Disetujui oleh',    'utama', 'Nadia Ambadar, S.H., M.H.', 'Plt. Ketua Harian Yayasan', 'signed', NOW());
