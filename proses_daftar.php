<?php

// Menghubungkan ke database
require_once __DIR__ . '/konfigurasi/basis_data.php';

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: daftar.php");
    exit;
}

// Mengambil data dari formulir
$nama = trim($_POST['nama_lengkap'] ?? '');
$nim = trim($_POST['nomor_identitas'] ?? '');
$email = trim($_POST['surel'] ?? '');
$password = $_POST['kata_sandi'] ?? '';

// Memeriksa kelengkapan data
if ($nama == "" || $nim == "" || $email == "" || $password == "") {
    die("Semua data wajib diisi.");
}

// Memeriksa format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

// Memeriksa NIM dan email apakah sudah terdaftar
$cek = mysqli_prepare(
    $koneksi,
    "SELECT id_pengguna FROM pengguna
     WHERE nomor_identitas = ? OR surel = ?"
);

mysqli_stmt_bind_param($cek, "ss", $nim, $email);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    die("NIM atau email sudah terdaftar.");
}

mysqli_stmt_close($cek);

// Mengamankan password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Menyimpan akun mahasiswa
$query = mysqli_prepare(
    $koneksi,
    "INSERT INTO pengguna
    (nama_lengkap, nomor_identitas, surel, kata_sandi, peran)
    VALUES (?, ?, ?, ?, 'mahasiswa')"
);

mysqli_stmt_bind_param(
    $query,
    "ssss",
    $nama,
    $nim,
    $email,
    $password_hash
);

if (mysqli_stmt_execute($query)) {
    echo "Registrasi berhasil!<br>";
    echo "Akun mahasiswa berhasil dibuat.<br>";
    echo "<a href='masuk.php'>Silakan Login</a>";
} else {
    echo "Registrasi gagal. Silakan coba lagi.";
}

mysqli_stmt_close($query);
mysqli_close($koneksi);

?>
