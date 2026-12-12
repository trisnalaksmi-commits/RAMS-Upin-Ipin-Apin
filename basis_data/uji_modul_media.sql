-- =====================================================================
-- RAMS - DATA UJI MODUL TIM MEDIA (OPSIONAL, HANYA UNTUK PENGUJIAN LOKAL)
-- Jalankan SETELAH rams.sql. Tidak mengubah struktur tabel.
-- Jangan dipakai di database final presentasi bila tidak diperlukan.
-- =====================================================================
USE rams;

-- 1. Kata sandi akun media.demo@rams.test menjadi: media12345
UPDATE pengguna
SET kata_sandi = '$2y$10$I1i6ZvDR2dqFSGJ9KLHu3usL0UKlvYgeNFGU1St4PPiiWtAhQ1MZC'
WHERE surel = 'media.demo@rams.test';

-- 2. Tautan bukti (Google Drive contoh) untuk dua pengajuan Terkirim bawaan
UPDATE pengajuan SET tautan_bukti = 'https://drive.google.com/drive/folders/1RAMSujiBuktiPemrograman2026'
WHERE id_pengajuan = 3;
UPDATE pengajuan SET tautan_bukti = 'https://drive.google.com/drive/folders/1RAMSujiBuktiInovasi2026'
WHERE id_pengajuan = 4;

-- 3. Dua pengajuan Terkirim tambahan untuk menguji tolak dan publikasi
INSERT INTO pengajuan (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara,
    tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti, status)
VALUES
(1, 'akademik', 'Desain UI/UX', 'Juara I Lomba Desain UI/UX Nasional', 'UI/UX Competition 2026',
 'Himpunan Mahasiswa Informatika', '2026-09-14', 'Malang', 'nasional', 'Juara I',
 'Data uji modul Tim Media: pengajuan dengan tautan bukti Google Drive.',
 'https://drive.google.com/drive/folders/1RAMSujiBuktiUIUX2026', 'terkirim'),
(3, 'nonakademik', 'Seni dan Budaya', 'Juara II Lomba Tari Kreasi', 'Festival Seni Mahasiswa 2026',
 'BEM Universitas', '2026-10-05', 'Singaraja, Bali', 'institusi', 'Juara II',
 'Data uji modul Tim Media: pengajuan untuk diuji penolakan.',
 'https://drive.google.com/file/d/1RAMSujiFotoTari2026/view', 'terkirim');
