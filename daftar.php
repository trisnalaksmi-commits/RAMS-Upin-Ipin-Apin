<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi | RAMS</title>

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
                    JOIN RAMS
                </span>

                <h1>Mulai Catat Setiap Pencapaianmu.</h1>

                <p>
                    Buat akun dan dokumentasikan prestasi
                    akademik maupun nonakademikmu melalui
                    satu platform terintegrasi.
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
                        BUAT AKUN BARU
                    </span>

                    <h2>Registrasi Mahasiswa</h2>

                    <p>
                        Lengkapi data berikut untuk membuat akun RAMS.
                    </p>
                </div>


                <form action="proses_daftar.php" method="POST">

                    <div class="rams-auth-form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>

                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            placeholder="Masukkan nama lengkap"
                            maxlength="150"
                            required
                        >
                    </div>


                    <div class="rams-auth-form-group">
                        <label for="nomor_identitas">NIM</label>

                        <input
                            type="text"
                            id="nomor_identitas"
                            name="nomor_identitas"
                            placeholder="Masukkan NIM"
                            maxlength="30"
                            required
                        >
                    </div>


                    <div class="rams-auth-form-group">
                        <label for="surel">Email</label>

                        <input
                            type="email"
                            id="surel"
                            name="surel"
                            placeholder="Masukkan email aktif"
                            maxlength="150"
                            required
                        >
                    </div>


                    <div class="rams-auth-form-group">
                        <label for="kata_sandi">Password</label>

                        <input
                            type="password"
                            id="kata_sandi"
                            name="kata_sandi"
                            placeholder="Buat password"
                            required
                        >
                    </div>


                    <button type="submit" class="rams-auth-button">
                        Daftar Sekarang
                    </button>

                </form>


                <div class="rams-auth-switch">
                    Sudah memiliki akun?
                    <a href="masuk.php">Masuk di sini</a>
                </div>

                <div class="rams-auth-back">
                    <a href="index.php">← Kembali ke Beranda</a>
                </div>

            </div>

        </section>

    </div>

</body>
</html>
