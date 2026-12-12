<?php
/**
 * =====================================
 * RAMS - AKSI: SIMPAN PUBLIKASI (TIM MEDIA)
 * =====================================
 * Status "terkirim" -> publikasi pertama:
 *   1. status masih terkirim (dicek ulang dengan SELECT ... FOR UPDATE),
 *   2. bukti sudah diperiksa (tautan dibuka + hasil "dapat dibuka" + konfirmasi),
 *   3. URL publikasi valid,
 *   4. INSERT publikasi, 5. INSERT riwayat_verifikasi 'terbit', 6. UPDATE status 'terbit',
 *   7. semuanya dalam satu transaksi; gagal di satu langkah -> rollback seluruhnya.
 * Status "terbit" -> hanya menambah tautan publikasi berikutnya (aturan bisnis 7).
 * Status "tolak"  -> ditolak.
 */

require_once __DIR__ . '/../pemeriksaan/cek_media.php';
require_once __DIR__ . '/../konfigurasi/basis_data.php';
require_once __DIR__ . '/../media/fungsi_media.php';

media_wajib_post_csrf('media/publikasi.php');

$id_pengajuan = (int)($_POST['id_pengajuan'] ?? 0);
$id_penerbit  = (int)$_SESSION['id_pengguna'];
$media        = (string)($_POST['media_publikasi'] ?? '');
$tautan       = trim((string)($_POST['tautan_publikasi'] ?? ''));
$tanggal      = (string)($_POST['tanggal_publikasi'] ?? '');
$dari_halaman = ($_POST['kembali'] ?? '') === 'publikasi' ? 'media/publikasi.php' : '';
$tujuan_galat = $dari_halaman;   // kosong = kembali ke detail pengajuan


// 1. Pastikan pengajuan ada
$pengajuan = media_ambil_satu($koneksi,
    'SELECT id_pengajuan, status, tautan_bukti, tanggal_kegiatan FROM pengajuan WHERE id_pengajuan = ?',
    'i', [$id_pengajuan]);
if (!$pengajuan) {
    media_pesan('gagal', 'Pilih pengajuan yang akan dipublikasikan.');
    media_alihkan($dari_halaman ?: 'media/pengajuan.php');
}


// 2. Validasi input publikasi
$galat = [];

if (!array_key_exists($media, MEDIA_PUBLIKASI)) {
    $galat[] = 'Pilih media publikasi.';
}

if (!media_tautan_valid($tautan)) {
    $galat[] = 'URL publikasi tidak valid (harus diawali http:// atau https://, maksimal 500 karakter).';
} else {
    // Domain harus sesuai dengan media yang dipilih
    $host = strtolower((string)parse_url($tautan, PHP_URL_HOST));
    $domain_wajib = [
        'instagram' => ['instagram.com'],
        'facebook'  => ['facebook.com', 'fb.com', 'fb.watch'],
    ];
    if (isset($domain_wajib[$media])) {
        $cocok = false;
        foreach ($domain_wajib[$media] as $d) {
            if ($host === $d || str_ends_with($host, '.' . $d)) {
                $cocok = true;
            }
        }
        if (!$cocok) {
            $galat[] = 'URL tidak sesuai dengan media ' . MEDIA_PUBLIKASI[$media] . ' (harus dari ' . implode(' / ', $domain_wajib[$media]) . ').';
        }
    }
    $sudah_ada = media_ambil_satu($koneksi,
        'SELECT 1 AS ada FROM publikasi WHERE id_pengajuan = ? AND tautan_publikasi = ?',
        'is', [$id_pengajuan, $tautan]);
    if ($sudah_ada) {
        $galat[] = 'URL publikasi ini sudah tercatat untuk pengajuan yang sama.';
    }
}

$tgl = DateTime::createFromFormat('!Y-m-d', $tanggal);
if (!$tgl || $tgl->format('Y-m-d') !== $tanggal) {
    $galat[] = 'Tanggal publikasi tidak valid.';
} elseif ($tanggal > date('Y-m-d')) {
    $galat[] = 'Tanggal publikasi tidak boleh melebihi hari ini.';
} elseif ($tanggal < $pengajuan['tanggal_kegiatan']) {
    $galat[] = 'Tanggal publikasi tidak boleh sebelum tanggal kegiatan (' . media_tgl($pengajuan['tanggal_kegiatan']) . ').';
}


// 3. Untuk publikasi pertama: bukti wajib sudah diperiksa dan dapat dibuka
if ($pengajuan['status'] === 'tolak') {
    $galat[] = 'Pengajuan berstatus Tolak tidak dapat dipublikasikan.';
} elseif ($pengajuan['status'] === 'terkirim') {
    if (!media_tautan_valid($pengajuan['tautan_bukti'])) {
        $galat[] = 'Pengajuan tanpa tautan bukti tidak dapat dipublikasikan.';
    } else {
        $galat = array_merge($galat, media_validasi_pemeriksaan($id_pengajuan, $pengajuan['tautan_bukti'], $_POST));
        if (($_POST['hasil_akses'] ?? '') !== '' && ($_POST['hasil_akses'] ?? '') !== 'dapat_dibuka') {
            $galat[] = 'Prestasi hanya boleh dipublikasikan jika tautan bukti dapat dibuka tanpa login. Gunakan Tolak bila tautan masih privat.';
        }
    }
}

if ($galat) {
    media_kembali_dengan_galat($id_pengajuan, array_values(array_unique($galat)), $_POST, $tujuan_galat);
}


// 4. Simpan dalam satu transaksi
$waktu_terbit = $tanggal === date('Y-m-d') ? date('Y-m-d H:i:s') : $tanggal . ' 09:00:00';

mysqli_begin_transaction($koneksi);
try {
    $kini = media_ambil_satu($koneksi, 'SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE', 'i', [$id_pengajuan]);
    if (!$kini || !in_array($kini['status'], ['terkirim', 'terbit'], true)) {
        throw new RuntimeException('Status pengajuan sudah berubah. Muat ulang halaman lalu periksa kembali.');
    }
    if ($kini['status'] !== $pengajuan['status']) {
        throw new RuntimeException('Pengajuan baru saja diputuskan petugas lain. Muat ulang halaman.');
    }
    $publikasi_pertama = $kini['status'] === 'terkirim';

    // a. Simpan tautan publikasi
    media_jalankan($koneksi,
        'INSERT INTO publikasi (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada)
         VALUES (?, ?, ?, ?, ?)',
        'iisss', [$id_pengajuan, $id_penerbit, $media, $tautan, $waktu_terbit]);

    if ($publikasi_pertama) {
        // b. Catat keputusan terbit
        media_jalankan($koneksi,
            "INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan, diperiksa_pada)
             VALUES (?, ?, 'terbit', ?, NOW())",
            'iis', [$id_pengajuan, $id_penerbit,
                'Dipublikasikan melalui ' . MEDIA_PUBLIKASI[$media] . '. Hasil pemeriksaan tautan: ' . MEDIA_HASIL_AKSES['dapat_dibuka'] . '.']);

        // c. Ubah status menjadi terbit
        $diubah = media_jalankan($koneksi,
            "UPDATE pengajuan SET status = 'terbit' WHERE id_pengajuan = ? AND status = 'terkirim'",
            'i', [$id_pengajuan]);
        if ($diubah !== 1) {
            throw new RuntimeException('Status pengajuan gagal diperbarui. Seluruh perubahan dibatalkan.');
        }
    }

    mysqli_commit($koneksi);
    unset($_SESSION['bukti_dibuka'][$id_pengajuan]);

    media_pesan('sukses', $publikasi_pertama
        ? 'Publikasi tersimpan. Pengajuan #' . $id_pengajuan . ' sekarang berstatus Terbit dan tampil di halaman publik.'
        : 'Tautan publikasi tambahan tersimpan.');

} catch (RuntimeException $e) {
    mysqli_rollback($koneksi);
    media_pesan('gagal', $e->getMessage());
} catch (Throwable $e) {
    mysqli_rollback($koneksi);
    media_pesan('gagal', 'Terjadi kesalahan pada basis data. Publikasi dibatalkan seluruhnya.');
}

media_alihkan($dari_halaman ?: 'media/detail_pengajuan.php?id=' . $id_pengajuan);
