<?php

// Memeriksa apakah pengguna sudah login
require_once __DIR__ . '/cek_autentikasi.php';

// Memeriksa apakah pengguna adalah Tim Media
if ($_SESSION['peran'] !== 'media') {

    http_response_code(403);
    exit("Akses ditolak! Halaman ini khusus Tim Media.");

}

?>
