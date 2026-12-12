<?php

$peran = $_SESSION['peran'] ?? 'publik';
$nama = $_SESSION['nama_lengkap'] ?? 'Pengunjung';
$menu_aktif = $menu_aktif ?? '';

?>

<div class="rams-layout">

    <!-- SIDEBAR -->
    <aside class="rams-sidebar">

        <a href="<?php echo RAMS_BASE_URL; ?>/index.php"
           class="rams-brand">

            <div class="rams-brand-logo">R</div>

            <div class="rams-brand-text">
                <strong>RAMS</strong>
                <small>Recognition and Achievement Management System</small>
            </div>

        </a>

        <div class="rams-sidebar-user">
            <div class="rams-avatar">
                <?php echo strtoupper(substr($nama, 0, 1)); ?>
            </div>

            <div>
                <strong>
                    <?php echo htmlspecialchars($nama); ?>
                </strong>

                <small>
                    <?php echo htmlspecialchars(ucfirst($peran)); ?>
                </small>
            </div>
        </div>

        <!-- MENU NAVIGASI -->
        <nav class="rams-nav">

            <?php if ($peran === 'mahasiswa'): ?>

                <p class="rams-nav-title">MENU MAHASISWA</p>

                <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/dasbor.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'dashboard' ? 'aktif' : ''; ?>">
                    <span>⌂</span> Dashboard
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/tambah_pengajuan.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'tambah' ? 'aktif' : ''; ?>">
                    <span>＋</span> Pengajuan Baru
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/pengajuan.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'pengajuan' ? 'aktif' : ''; ?>">
                    <span>▤</span> Pengajuan Saya
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/pengajuan.php?status=terbit"
                   class="rams-nav-link <?php echo $menu_aktif === 'riwayat' ? 'aktif' : ''; ?>">
                    <span>◷</span> Riwayat Prestasi
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/profil.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'profil' ? 'aktif' : ''; ?>">
                    <span>◎</span> Profil Saya
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/keluar.php"
                   class="rams-nav-link">
                    <span>⇥</span> Keluar
                </a>

            <?php elseif ($peran === 'media'): ?>

                <p class="rams-nav-title">MENU TIM MEDIA</p>

                <a href="<?php echo RAMS_BASE_URL; ?>/media/dasbor.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'dashboard' ? 'aktif' : ''; ?>">
                    <span>⌂</span> Dashboard
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/media/pengajuan.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'pengajuan' ? 'aktif' : ''; ?>">
                    <span>▤</span> Daftar Pengajuan
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/media/publikasi.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'publikasi' ? 'aktif' : ''; ?>">
                    <span>◉</span> Publikasi
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/media/pengguna.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'pengguna' ? 'aktif' : ''; ?>">
                    <span>♙</span> Pengguna
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/media/laporan.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'laporan' ? 'aktif' : ''; ?>">
                    <span>▥</span> Rekapitulasi
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/keluar.php"
                   class="rams-nav-link">
                    <span>⇥</span> Keluar
                </a>

            <?php else: ?>

                <p class="rams-nav-title">MENU PUBLIK</p>

                <a href="<?php echo RAMS_BASE_URL; ?>/index.php"
                   class="rams-nav-link <?php echo $menu_aktif === 'beranda' ? 'aktif' : ''; ?>">
                    <span>⌂</span> Beranda
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/masuk.php"
                   class="rams-nav-link">
                    <span>⇥</span> Masuk
                </a>

                <a href="<?php echo RAMS_BASE_URL; ?>/daftar.php"
                   class="rams-nav-link">
                    <span>＋</span> Registrasi
                </a>

            <?php endif; ?>

        </nav>

    </aside>


    <!-- BAGIAN KONTEN -->
    <div class="rams-main-wrapper">

        <!-- TOPBAR -->
        <header class="rams-topbar">

            <button type="button"
                    class="rams-menu-toggle"
                    id="ramsSidebarToggle">
                ☰
            </button>

            <div class="rams-topbar-title">
                Recognition and Achievement Management System
            </div>

            <div class="rams-topbar-user">
                <span>♙</span>
                <strong>
                    <?php echo htmlspecialchars($nama); ?>
                </strong>
            </div>

        </header>

        <!-- KONTEN HALAMAN -->
        <main class="rams-content">
