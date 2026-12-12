<?php
require_once __DIR__ . '/../konfigurasi/basis_data.php';
require_once __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}

$id_pengguna      = (int)$_SESSION['id_pengguna'];
$judul            = trim($_POST['judul'] ?? '');
$kategori         = trim($_POST['kategori'] ?? '');
$subkategori      = trim($_POST['subkategori'] ?? '');
$nama_kegiatan    = trim($_POST['nama_kegiatan'] ?? '');
$penyelenggara    = trim($_POST['penyelenggara'] ?? '');
$tanggal_kegiatan = trim($_POST['tanggal_kegiatan'] ?? '');
$lokasi           = trim($_POST['lokasi'] ?? '');
$tingkat_kegiatan = trim($_POST['tingkat_kegiatan'] ?? '');
$capaian          = trim($_POST['capaian'] ?? '');
$deskripsi        = trim($_POST['deskripsi'] ?? '');
$tautan_bukti     = trim($_POST['tautan_bukti'] ?? '');
$konfirmasi_akses = $_POST['konfirmasi_akses_publik'] ?? '';

$_SESSION['old_input'] = $_POST;

// Validasi kelengkapan wajib
if (
    $judul === '' || $kategori === '' || $subkategori === '' ||
    $nama_kegiatan === '' || $penyelenggara === '' || $tanggal_kegiatan === '' ||
    $tingkat_kegiatan === '' || $capaian === '' || $deskripsi === ''
) {
    $_SESSION['flash_error'] = "Semua kolom bertanda bintang (*) wajib diisi.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}

// Validasi pasangan kategori dan subkategori di sisi peladen (Aturan Bisnis #10)
$daftar_kategori = rams_daftar_kategori();
if (!isset($daftar_kategori[$kategori]) || !in_array($subkategori, $daftar_kategori[$kategori], true)) {
    $_SESSION['flash_error'] = "Pasangan kategori dan subkategori tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}

// Validasi tingkat kegiatan
$daftar_tingkat = rams_daftar_tingkat();
if (!isset($daftar_tingkat[$tingkat_kegiatan])) {
    $_SESSION['flash_error'] = "Tingkat kegiatan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}

// Validasi format tanggal YYYY-MM-DD
$dt = DateTime::createFromFormat('Y-m-d', $tanggal_kegiatan);
if (!$dt || $dt->format('Y-m-d') !== $tanggal_kegiatan) {
    $_SESSION['flash_error'] = "Format tanggal kegiatan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}

// Validasi URL tautan_bukti jika diisi
if ($tautan_bukti !== '') {
    if (!filter_var($tautan_bukti, FILTER_VALIDATE_URL)) {
        $_SESSION['flash_error'] = "Format URL tautan bukti tidak valid. Pastikan diawali dengan https://";
        header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
        exit;
    }
    if ($konfirmasi_akses !== '1') {
        $_SESSION['flash_error'] = "Harap centang konfirmasi bahwa akses tautan Google Drive sudah terbuka untuk publik (Anyone with the link).";
        header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
        exit;
    }
}

$lokasi_db = ($lokasi === '') ? null : $lokasi;
$bukti_db  = ($tautan_bukti === '') ? null : $tautan_bukti;

// Pengajuan baru otomatis berstatus 'terkirim' (Aturan Bisnis #2)
$stmt = mysqli_prepare($koneksi, "
    INSERT INTO pengajuan (
        id_pengguna, kategori, subkategori, judul, nama_kegiatan,
        penyelenggara, tanggal_kegiatan, lokasi, tingkat_kegiatan,
        capaian, deskripsi, tautan_bukti, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'terkirim')
");

mysqli_stmt_bind_param(
    $stmt,
    "isssssssssss",
    $id_pengguna,
    $kategori,
    $subkategori,
    $judul,
    $nama_kegiatan,
    $penyelenggara,
    $tanggal_kegiatan,
    $lokasi_db,
    $tingkat_kegiatan,
    $capaian,
    $deskripsi,
    $bukti_db
);

if (mysqli_stmt_execute($stmt)) {
    $id_baru = mysqli_insert_id($koneksi);
    mysqli_stmt_close($stmt);
    unset($_SESSION['old_input']);
    $_SESSION['flash_sukses'] = "Pengajuan prestasi berhasil dikirim dengan status Terkirim dan menunggu pemeriksaan Tim Media.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/detail_pengajuan.php?id=" . $id_baru);
    exit;
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['flash_error'] = "Terjadi kesalahan saat menyimpan pengajuan prestasi.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/tambah_pengajuan.php");
    exit;
}
?>
