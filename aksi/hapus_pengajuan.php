<?php
require_once __DIR__ . '/../konfigurasi/basis_data.php';
require_once __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

$id_pengguna  = (int)$_SESSION['id_pengguna'];
$id_pengajuan = (int)($_POST['id_pengajuan'] ?? 0);

if ($id_pengajuan <= 0) {
    $_SESSION['flash_error'] = "ID pengajuan tidak valid.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

// Pemeriksaan status & riwayat dalam transaksi (Aturan Bisnis #4, #8, #9)
mysqli_begin_transaction($koneksi);

try {
    $stmt_cek = mysqli_prepare($koneksi, "SELECT status FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt_cek, "ii", $id_pengajuan, $id_pengguna);
    mysqli_stmt_execute($stmt_cek);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));
    mysqli_stmt_close($stmt_cek);

    if (!$row) {
        throw new Exception("Data pengajuan tidak ditemukan atau bukan milikmu.");
    }

    $jml_riwayat = rams_jumlah_riwayat($koneksi, $id_pengajuan);

    // Hanya status 'terkirim' yang belum memiliki riwayat keputusan yang dapat dihapus
    if ($row['status'] !== 'terkirim' || $jml_riwayat > 0) {
        throw new Exception("Pengajuan yang sudah memiliki riwayat pemeriksaan atau sudah terbit tidak dapat dihapus.");
    }

    $stmt_del = mysqli_prepare($koneksi, "DELETE FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?");
    mysqli_stmt_bind_param($stmt_del, "ii", $id_pengajuan, $id_pengguna);

    if (!mysqli_stmt_execute($stmt_del)) {
        mysqli_stmt_close($stmt_del);
        throw new Exception("Gagal menghapus data pengajuan.");
    }
    mysqli_stmt_close($stmt_del);

    mysqli_commit($koneksi);
    $_SESSION['flash_sukses'] = "Pengajuan prestasi berhasil dihapus.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    $_SESSION['flash_error'] = $e->getMessage();
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}
?>
