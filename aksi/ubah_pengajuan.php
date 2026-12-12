<?php
require_once __DIR__ . '/../konfigurasi/basis_data.php';
require_once __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

$id_pengguna      = (int)$_SESSION['id_pengguna'];
$id_pengajuan     = (int)($_POST['id_pengajuan'] ?? 0);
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

if ($id_pengajuan <= 0) {
    $_SESSION['flash_error'] = "ID pengajuan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

$_SESSION['old_input'] = $_POST;

// Validasi input dasar
if (
    $judul === '' || $kategori === '' || $subkategori === '' ||
    $nama_kegiatan === '' || $penyelenggara === '' || $tanggal_kegiatan === '' ||
    $tingkat_kegiatan === '' || $capaian === '' || $deskripsi === ''
) {
    $_SESSION['flash_error'] = "Semua kolom bertanda bintang (*) wajib diisi.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
    exit;
}

$daftar_kategori = rams_daftar_kategori();
if (!isset($daftar_kategori[$kategori]) || !in_array($subkategori, $daftar_kategori[$kategori], true)) {
    $_SESSION['flash_error'] = "Pasangan kategori dan subkategori tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
    exit;
}

$daftar_tingkat = rams_daftar_tingkat();
if (!isset($daftar_tingkat[$tingkat_kegiatan])) {
    $_SESSION['flash_error'] = "Tingkat kegiatan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
    exit;
}

$dt = DateTime::createFromFormat('Y-m-d', $tanggal_kegiatan);
if (!$dt || $dt->format('Y-m-d') !== $tanggal_kegiatan) {
    $_SESSION['flash_error'] = "Format tanggal kegiatan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
    exit;
}

if ($tautan_bukti !== '') {
    if (!filter_var($tautan_bukti, FILTER_VALIDATE_URL)) {
        $_SESSION['flash_error'] = "Format URL tautan bukti tidak valid. Pastikan diawali dengan https://";
        header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
        exit;
    }
    if ($konfirmasi_akses !== '1') {
        $_SESSION['flash_error'] = "Harap centang konfirmasi bahwa akses tautan Google Drive sudah terbuka untuk publik (Anyone with the link).";
        header("Location: " . RAMS_BASE_URL . "/mahasiswa/ubah_pengajuan.php?id=" . $id_pengajuan);
        exit;
    }
}

$lokasi_db = ($lokasi === '') ? null : $lokasi;
$bukti_db  = ($tautan_bukti === '') ? null : $tautan_bukti;

// Gunakan transaksi & pemeriksaan ulang status aktual saat penyimpanan (Aturan Bisnis #4, #8, #9, #10)
mysqli_begin_transaction($koneksi);

try {
    $stmt_cek = mysqli_prepare($koneksi, "SELECT status FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt_cek, "ii", $id_pengajuan, $id_pengguna);
    mysqli_stmt_execute($stmt_cek);
    $row_cek = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));
    mysqli_stmt_close($stmt_cek);

    if (!$row_cek) {
        throw new Exception("Data pengajuan tidak ditemukan atau bukan milikmu.");
    }

    $status_aktual = $row_cek['status'];
    $jml_riwayat   = rams_jumlah_riwayat($koneksi, $id_pengajuan);

    $boleh_ubah = ($status_aktual === 'tolak') || ($status_aktual === 'terkirim' && $jml_riwayat === 0);
    if (!$boleh_ubah) {
        throw new Exception("Pengajuan ini sudah diproses oleh Tim Media sehingga tidak dapat diubah.");
    }

    // Jika sebelumnya 'tolak', saat dikirim ulang status kembali menjadi 'terkirim' (riwayat verifikasi lama tetap dipertahankan)
    $stmt_upd = mysqli_prepare($koneksi, "
        UPDATE pengajuan
        SET kategori = ?,
            subkategori = ?,
            judul = ?,
            nama_kegiatan = ?,
            penyelenggara = ?,
            tanggal_kegiatan = ?,
            lokasi = ?,
            tingkat_kegiatan = ?,
            capaian = ?,
            deskripsi = ?,
            tautan_bukti = ?,
            status = 'terkirim'
        WHERE id_pengajuan = ? AND id_pengguna = ?
    ");

    mysqli_stmt_bind_param(
        $stmt_upd,
        "sssssssssssii",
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
        $bukti_db,
        $id_pengajuan,
        $id_pengguna
    );

    if (!mysqli_stmt_execute($stmt_upd)) {
        mysqli_stmt_close($stmt_upd);
        throw new Exception("Gagal memperbarui data pengajuan.");
    }
    mysqli_stmt_close($stmt_upd);

    mysqli_commit($koneksi);
    unset($_SESSION['old_input']);

    $_SESSION['flash_sukses'] = ($status_aktual === 'tolak')
        ? "Perbaikan pengajuan berhasil dikirim ulang (Status: Terkirim). Riwayat pemeriksaan sebelumnya tetap tersimpan."
        : "Perubahan data pengajuan berhasil disimpan.";

    header("Location: " . RAMS_BASE_URL . "/mahasiswa/detail_pengajuan.php?id=" . $id_pengajuan);
    exit;

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    $_SESSION['flash_error'] = $e->getMessage();
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}
?>
