<?php
require_once __DIR__ . '/../konfigurasi/basis_data.php';
require_once __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';

$id_pengguna  = (int)$_SESSION['id_pengguna'];
$id_pengajuan = (int)($_GET['id'] ?? 0);

// Jika dibuka langsung dari menu tanpa parameter ?id=, arahkan ke daftar pengajuan saya
if ($id_pengajuan <= 0) {
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT p.*, u.nama_lengkap, u.nomor_identitas
    FROM pengajuan p
    INNER JOIN pengguna u ON p.id_pengguna = u.id_pengguna
    WHERE p.id_pengajuan = ? AND p.id_pengguna = ?
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, "ii", $id_pengajuan, $id_pengguna);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) {
    $_SESSION['flash_error'] = "Detail pengajuan tidak ditemukan atau bukan milikmu.";
    header("Location: " . RAMS_BASE_URL . "/mahasiswa/pengajuan.php");
    exit;
}

// Ambil seluruh riwayat verifikasi Tim Media
$stmt_rv = mysqli_prepare($koneksi, "
    SELECT rv.*, u.nama_lengkap AS nama_pemeriksa
    FROM riwayat_verifikasi rv
    INNER JOIN pengguna u ON rv.id_pemeriksa = u.id_pengguna
    WHERE rv.id_pengajuan = ?
    ORDER BY rv.diperiksa_pada DESC, rv.id_verifikasi DESC
");
mysqli_stmt_bind_param($stmt_rv, "i", $id_pengajuan);
mysqli_stmt_execute($stmt_rv);
$res_rv = mysqli_stmt_get_result($stmt_rv);
$riwayat_list = [];
while ($row = mysqli_fetch_assoc($res_rv)) {
    $riwayat_list[] = $row;
}
mysqli_stmt_close($stmt_rv);

// Ambil daftar tautan publikasi (bisa lebih dari satu)
$stmt_pub = mysqli_prepare($koneksi, "
    SELECT pub.*, u.nama_lengkap AS nama_penerbit
    FROM publikasi pub
    INNER JOIN pengguna u ON pub.id_penerbit = u.id_pengguna
    WHERE pub.id_pengajuan = ?
    ORDER BY pub.diterbitkan_pada DESC, pub.id_publikasi DESC
");
mysqli_stmt_bind_param($stmt_pub, "i", $id_pengajuan);
mysqli_stmt_execute($stmt_pub);
$res_pub = mysqli_stmt_get_result($stmt_pub);
$publikasi_list = [];
while ($row = mysqli_fetch_assoc($res_pub)) {
    $publikasi_list[] = $row;
}
mysqli_stmt_close($stmt_pub);

$jml_riwayat = count($riwayat_list);
$st          = $data['status'];
$bisa_ubah   = ($st === 'tolak') || ($st === 'terkirim' && $jml_riwayat === 0);
$bisa_hapus  = ($st === 'terkirim' && $jml_riwayat === 0);

$flash_sukses = $_SESSION['flash_sukses'] ?? '';
$flash_error  = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_sukses'], $_SESSION['flash_error']);

$judul_halaman  = 'Detail Pengajuan Prestasi';
$menu_aktif     = ($st === 'terbit') ? 'riwayat' : 'pengajuan';
$daftar_tingkat = rams_daftar_tingkat();

$label_media = [
    'instagram' => 'Instagram Prodi',
    'situs_web' => 'Situs Web Prodi',
    'facebook'  => 'Facebook Prodi',
    'lainnya'   => 'Media Lainnya'
];

include __DIR__ . '/../komponen/kepala.php';
include __DIR__ . '/../komponen/navigasi.php';
?>

<div class="rams-header-flex">
    <div class="rams-page-heading" style="margin-bottom:0;">
        <h1>Detail Pengajuan Prestasi</h1>
        <p>Informasi lengkap capaian, tautan bukti Google Drive, riwayat verifikasi Tim Media, dan tautan publikasi.</p>
    </div>
    <div class="rams-btn-group">
        <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/pengajuan.php" class="rams-btn rams-btn-outline">
            ← Kembali
        </a>
        <?php if ($bisa_ubah): ?>
            <a href="<?php echo RAMS_BASE_URL; ?>/mahasiswa/ubah_pengajuan.php?id=<?php echo $id_pengajuan; ?>"
               class="rams-btn <?php echo $st === 'tolak' ? 'rams-btn-accent' : 'rams-btn-primary'; ?>">
                <?php echo $st === 'tolak' ? '✎ Perbaiki & Kirim Ulang' : '✎ Ubah Pengajuan'; ?>
            </a>
        <?php endif; ?>
        <?php if ($bisa_hapus): ?>
            <form method="POST" action="<?php echo RAMS_BASE_URL; ?>/aksi/hapus_pengajuan.php"
                  onsubmit="return confirm('Yakin ingin menghapus pengajuan prestasi ini?');"
                  style="display:inline;">
                <input type="hidden" name="id_pengajuan" value="<?php echo $id_pengajuan; ?>">
                <button type="submit" class="rams-btn rams-btn-danger">Hapus</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($flash_sukses !== ''): ?>
    <div class="rams-alert rams-alert-success">
        <div><strong>Berhasil!</strong> <?php echo rams_esc($flash_sukses); ?></div>
    </div>
<?php endif; ?>

<?php if ($flash_error !== ''): ?>
    <div class="rams-alert rams-alert-danger">
        <div><strong>Perhatian:</strong> <?php echo rams_esc($flash_error); ?></div>
    </div>
<?php endif; ?>

<?php if ($st === 'tolak' && !empty($riwayat_list)): ?>
    <div class="rams-alert rams-alert-danger">
        <div>
            <strong>Pengajuan Ditolak oleh Tim Media</strong>
            <p style="margin-top:4px;font-size:15px;">
                <?php echo nl2br(rams_esc($riwayat_list[0]['catatan'] ?? 'Tidak ada catatan tambahan.')); ?>
            </p>
            <div class="rams-text-caption" style="color:inherit;margin-top:8px;">
                Klik tombol <strong>Perbaiki &amp; Kirim Ulang</strong> di kanan atas setelah memperbaiki data atau membuka akses folder Google Drive.
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="rams-card">
    <div class="rams-header-flex" style="margin-bottom:16px;">
        <div>
            <span class="rams-chip <?php echo $data['kategori'] === 'akademik' ? '' : 'rams-chip-accent'; ?>">
                <?php echo rams_esc(ucfirst($data['kategori'])); ?> — <?php echo rams_esc($data['subkategori']); ?>
            </span>
            <h2 style="font-size:20px;font-weight:800;margin-top:8px;"><?php echo rams_esc($data['judul']); ?></h2>
        </div>
        <span class="rams-status status-<?php echo rams_esc($st); ?>" style="font-size:12px;padding:8px 16px;">
            Status: <?php echo rams_esc(rams_label_status($st)); ?>
        </span>
    </div>

    <div class="rams-detail-grid">
        <div class="rams-detail-item">
            <small>Nama Kegiatan</small>
            <strong><?php echo rams_esc($data['nama_kegiatan']); ?></strong>
        </div>
        <div class="rams-detail-item">
            <small>Penyelenggara</small>
            <strong><?php echo rams_esc($data['penyelenggara']); ?></strong>
        </div>
        <div class="rams-detail-item">
            <small>Tingkat Kegiatan</small>
            <strong><?php echo rams_esc($daftar_tingkat[$data['tingkat_kegiatan']] ?? $data['tingkat_kegiatan']); ?></strong>
        </div>
        <div class="rams-detail-item">
            <small>Capaian / Peringkat</small>
            <strong><?php echo rams_esc($data['capaian']); ?></strong>
        </div>
        <div class="rams-detail-item">
            <small>Tanggal Kegiatan</small>
            <strong><?php echo date('d F Y', strtotime($data['tanggal_kegiatan'])); ?></strong>
        </div>
        <div class="rams-detail-item">
            <small>Lokasi Kegiatan</small>
            <strong><?php echo !empty($data['lokasi']) ? rams_esc($data['lokasi']) : '-'; ?></strong>
        </div>
        <div class="rams-detail-item rams-form-full">
            <small>Deskripsi / Keterangan Prestasi</small>
            <p><?php echo nl2br(rams_esc($data['deskripsi'])); ?></p>
        </div>
        <div class="rams-detail-item rams-form-full">
            <small>Tautan Bukti Pendukung (Sertifikat &amp; Foto Dokumentasi Prestasi)</small>
            <?php if (!empty($data['tautan_bukti'])): ?>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:4px;">
                    <span style="font-size:13px;color:#2563EB;word-break:break-all;"><?php echo rams_esc($data['tautan_bukti']); ?></span>
                    <a href="<?php echo rams_esc($data['tautan_bukti']); ?>" target="_blank" rel="noopener noreferrer"
                       class="rams-btn rams-btn-primary rams-btn-sm">
                        ↗ Buka Folder / Tautan Bukti
                    </a>
                </div>
            <?php else: ?>
                <span class="rams-text-caption">Tidak ada tautan bukti yang dilampirkan.</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="rams-text-caption" style="margin-top:16px;">
        Diajukan pada: <?php echo date('d M Y, H:i', strtotime($data['dibuat_pada'])); ?>
        • Terakhir diperbarui: <?php echo date('d M Y, H:i', strtotime($data['diubah_pada'])); ?>
    </div>
</div>

<?php if (!empty($publikasi_list)): ?>
<div class="rams-card">
    <h2 class="rams-card-title">Tautan Publikasi Resmi Program Studi</h2>
    <div class="rams-table-wrapper">
        <table class="rams-table">
            <thead>
                <tr>
                    <th>Media Publikasi</th>
                    <th>Tautan Publikasi</th>
                    <th>Tanggal Terbit</th>
                    <th>Petugas Tim Media</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($publikasi_list as $pub): ?>
                    <tr>
                        <td>
                            <span class="rams-chip rams-chip-accent">
                                <?php echo rams_esc($label_media[$pub['media_publikasi']] ?? ucfirst($pub['media_publikasi'])); ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo rams_esc($pub['tautan_publikasi']); ?>" target="_blank" rel="noopener noreferrer" class="rams-public-link">
                                ↗ <?php echo rams_esc($pub['tautan_publikasi']); ?>
                            </a>
                        </td>
                        <td><?php echo date('d M Y, H:i', strtotime($pub['diterbitkan_pada'])); ?></td>
                        <td><?php echo rams_esc($pub['nama_penerbit']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="rams-card">
    <h2 class="rams-card-title">Riwayat Keputusan &amp; Pemeriksaan Tim Media</h2>
    <?php if (empty($riwayat_list)): ?>
        <p class="rams-text-caption">Belum ada riwayat pemeriksaan. Pengajuan saat ini sedang menunggu verifikasi Tim Media.</p>
    <?php else: ?>
        <div class="rams-timeline">
            <?php foreach ($riwayat_list as $rv): ?>
                <div class="rams-timeline-item is-<?php echo rams_esc($rv['keputusan']); ?>">
                    <div class="rams-header-flex" style="margin-bottom:8px;">
                        <div>
                            <span class="rams-status status-<?php echo rams_esc($rv['keputusan']); ?>">
                                Keputusan: <?php echo rams_esc(rams_label_status($rv['keputusan'])); ?>
                            </span>
                            <span class="rams-text-caption" style="margin-left:8px;">
                                oleh <strong><?php echo rams_esc($rv['nama_pemeriksa']); ?></strong>
                            </span>
                        </div>
                        <span class="rams-text-caption">
                            <?php echo date('d M Y, H:i', strtotime($rv['diperiksa_pada'])); ?>
                        </span>
                    </div>
                    <p style="font-size:15px;">
                        <?php echo !empty($rv['catatan']) ? nl2br(rams_esc($rv['catatan'])) : '<em>Tidak ada catatan tambahan.</em>'; ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../komponen/kaki.php'; ?>
