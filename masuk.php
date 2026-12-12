<?php
session_start();

$pesan = $_SESSION['pesan_login'] ?? '';
unset($_SESSION['pesan_login']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | RAMS</title>

    <!-- Menghubungkan CSS Global -->
    <link rel="stylesheet" href="aset/css/gaya.css">
</head>

<body class="rams-auth-body">

    <div class="rams-auth-shell">

        <!-- BAGIAN KIRI -->
        <section class="rams-auth-banner">

            <div class="rams-auth-brand">
                <div class="rams-auth-logo">R</div>
                <span>RAMS</span>
            </div>

            <div class="rams-auth-banner-content">
                <span class="rams-auth-eyebrow">
                    RECOGNITION & ACHIEVEMENT
                </span>

                <h1>Setiap Prestasi Punya Cerita.</h1>

                <p>
                    Platform pengelolaan dan publikasi prestasi
                    akademik maupun nonakademik mahasiswa
                    Program Studi Sistem Informasi.
                </p>
            </div>

            <small class="rams-auth-footer">
                Recognition and Achievement Management System
            </small>

        </section>


        <!-- BAGIAN KANAN -->
        <section class="rams-auth-main">

            <div class="rams-auth-form-wrap">

                <div class="rams-auth-heading">
                    <span class="rams-auth-label-top">
                        SELAMAT DATANG KEMBALI
                    </span>

                    <h2>Masuk ke Akun</h2>

                    <p>
                        Masukkan email dan password untuk melanjutkan.
                    </p>
                </div>


                <?php if ($pesan != ''): ?>

                    <div class="rams-auth-alert">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>

                <?php endif; ?>


                <form action="autentikasi.php" method="POST">

                    <div class="rams-auth-form-group">
                        <label for="surel">Email</label>

                        <input
                            type="email"
                            id="surel"
                            name="surel"
                            placeholder="Masukkan email kamu"
                            required
                        >
                    </div>


                    <div class="rams-auth-form-group">
                        <label for="kata_sandi">Password</label>

                        <input
                            type="password"
                            id="kata_sandi"
                            name="kata_sandi"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>


                    <button type="submit" class="rams-auth-button">
                        Masuk ke Akun
                    </button>

                </form>


                <div class="rams-auth-switch">
                    Belum memiliki akun?
                    <a href="daftar.php">Daftar sekarang</a>
                </div>

                <div class="rams-auth-back">
                    <a href="index.php">← Kembali ke Beranda</a>
                </div>

            </div>

        </section>

    </div>

</body>
</html>
