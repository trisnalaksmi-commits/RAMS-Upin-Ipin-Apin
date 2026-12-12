<?php

session_start();

require_once __DIR__ . '/konfigurasi/basis_data.php';

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: masuk.php");
    exit;
}

// Mengambil email dan password
$email = trim($_POST['surel'] ?? '');
$password = $_POST['kata_sandi'] ?? '';

// Memeriksa kelengkapan input
if ($email == "" || $password == "") {
    $_SESSION['pesan_login'] = "Email dan password wajib diisi.";
    header("Location: masuk.php");
    exit;
}

// Mencari akun berdasarkan email
$query = mysqli_prepare(
    $koneksi,
    "SELECT id_pengguna, nama_lengkap,
            nomor_identitas, kata_sandi, peran
     FROM pengguna
     WHERE surel = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($query, "s", $email);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($query);

// Memeriksa akun dan password
if (!$user || !password_verify($password, $user['kata_sandi'])) {

    $_SESSION['pesan_login'] = "Email atau password salah.";
    header("Location: masuk.php");
    exit;
}

// Membuat session pengguna
session_regenerate_id(true);

$_SESSION['id_pengguna'] = $user['id_pengguna'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
$_SESSION['nomor_identitas'] = $user['nomor_identitas'];
$_SESSION['peran'] = $user['peran'];

// Mengarahkan pengguna berdasarkan peran
if ($user['peran'] == 'mahasiswa') {

    header("Location: mahasiswa/dasbor.php");

} elseif ($user['peran'] == 'media') {

    header("Location: media/dasbor.php");

} else {

    session_destroy();
    header("Location: masuk.php");
}

exit;

?>
