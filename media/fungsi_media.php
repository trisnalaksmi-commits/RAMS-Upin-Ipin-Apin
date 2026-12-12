<?php
/**
 * =====================================
 * RAMS - FUNGSI BANTU MODUL TIM MEDIA
 * =====================================
 * Dipakai HANYA oleh halaman media/ dan aksi Tim Media.
 * Semua fungsi berawalan media_ agar tidak bentrok dengan fungsi anggota lain.
 */

// Alamat dasar (sama dengan komponen/kepala.php; dipakai juga oleh file aksi
// yang tidak memuat kepala.php)
if (!defined('RAMS_BASE_URL')) {
    define('RAMS_BASE_URL', '/rams');
}

// Zona waktu Bali (WITA)
date_default_timezone_set('Asia/Makassar');


/* ---------- Data referensi (sesuai ENUM di database) ---------- */

const MEDIA_STATUS = [
    'terkirim' => 'Terkirim',
    'tolak'    => 'Tolak',
    'terbit'   => 'Terbit',
];

const MEDIA_KATEGORI = [
    'akademik'    => 'Akademik',
    'nonakademik' => 'Nonakademik',
];

const MEDIA_TINGKAT = [
    'institusi'      => 'Institusi',
    'kabupaten_kota' => 'Kabupaten/Kota',
    'provinsi'       => 'Provinsi',
    'nasional'       => 'Nasional',
    'internasional'  => 'Internasional',
];

const MEDIA_PUBLIKASI = [
    'instagram' => 'Instagram',
    'situs_web' => 'Situs Web',
    'facebook'  => 'Facebook',
    'lainnya'   => 'Lainnya',
];

// Alasan penolakan baku (dipilih Tim Media, boleh lebih dari satu)
const MEDIA_ALASAN_TOLAK = [
    'drive_privat'      => 'Link Google Drive masih privat',
    'bukti_tak_akses'   => 'Link bukti tidak dapat diakses',
    'foto_tidak_ada'    => 'Foto dokumentasi belum tersedia',
    'sertifikat_tidak'  => 'Sertifikat tidak tersedia',
    'bukti_tidak_sesuai'=> 'Bukti tidak sesuai',
    'info_tidak_lengkap'=> 'Informasi prestasi tidak lengkap',
    'tidak_terverifikasi'=> 'Data tidak dapat diverifikasi',
    'lainnya'           => 'Alasan lainnya',
];

// Hasil pemeriksaan akses tautan yang diisi petugas (bukan deteksi otomatis)
const MEDIA_HASIL_AKSES = [
    'dapat_dibuka' => 'Dapat dibuka tanpa login',
    'minta_akses'  => 'Meminta izin akses (privat)',
    'tidak_dapat'  => 'Tidak dapat dibuka / berkas tidak ada',
];

// Batas waktu sejak tautan dibuka (detik) agar konfirmasi masih dianggap sah
const MEDIA_BATAS_BUKA = 7200; // 2 jam


/* ---------- Tampilan ---------- */

function media_esc($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function media_url(string $path): string
{
    return RAMS_BASE_URL . '/' . ltrim($path, '/');
}

function media_tgl(?string $tanggal, bool $dengan_jam = false): string
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    $hasil = date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
    return $dengan_jam ? $hasil . ', ' . date('H.i', $t) : $hasil;
}

/** Lencana status memakai class global rams-status (dari gaya.css Anggota 1) */
function media_lencana(string $status): string
{
    $ikon = ['terkirim' => '➤', 'tolak' => '✕', 'terbit' => '✓'][$status] ?? '';
    return '<span class="rams-status status-' . media_esc($status) . '">' . $ikon . ' '
        . media_esc(MEDIA_STATUS[$status] ?? $status) . '</span>';
}

/** Ikon SVG sederhana (garis), warna mengikuti teks */
function media_ikon(string $nama, int $ukuran = 20): string
{
    $jalur = [
        'tumpuk'   => '<path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>',
        'kirim'    => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
        'silang'   => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'centang'  => '<path d="M20 6 9 17l-5-5"/>',
        'dokumen'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h8"/>',
        'mata'     => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'daftar'   => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'jam'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'tautan'   => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'kembali'  => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
        'cari'     => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'pengguna' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'cetak'    => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/>',
        'toa'      => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'peringatan' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
    ];
    return '<svg width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($jalur[$nama] ?? '') . '</svg>';
}


/* ---------- Pesan flash ---------- */

function media_pesan(string $jenis, string $isi): void
{
    $_SESSION['pesan_media'][] = ['jenis' => $jenis, 'isi' => $isi];
}

/** Menampilkan lalu menghapus pesan flash. $jenis: sukses | gagal | info */
function media_tampilkan_pesan(): void
{
    foreach ($_SESSION['pesan_media'] ?? [] as $p) {
        echo '<div class="media-pesan media-pesan-' . media_esc($p['jenis']) . '" role="alert">'
            . media_esc($p['isi']) . '</div>';
    }
    unset($_SESSION['pesan_media']);
}

function media_alihkan(string $path): void
{
    header('Location: ' . media_url($path));
    exit;
}


/* ---------- Keamanan: token CSRF ---------- */

function media_csrf_token(): string
{
    if (empty($_SESSION['csrf_media'])) {
        $_SESSION['csrf_media'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_media'];
}

function media_csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . media_csrf_token() . '">';
}

/** Wajib POST dan token cocok; jika tidak, tolak permintaan. */
function media_wajib_post_csrf(string $kembali): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        media_alihkan($kembali);
    }
    $token = (string)($_POST['csrf'] ?? '');
    if (empty($_SESSION['csrf_media']) || !hash_equals($_SESSION['csrf_media'], $token)) {
        media_pesan('gagal', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi.');
        media_alihkan($kembali);
    }
}


/* ---------- Pencatatan "tautan bukti sudah dibuka" (sisi server) ---------- */

function media_catat_bukti_dibuka(int $id_pengajuan): void
{
    $_SESSION['bukti_dibuka'][$id_pengajuan] = [
        'oleh'  => (int)$_SESSION['id_pengguna'],
        'waktu' => time(),
    ];
}

/** True jika petugas yang sedang login sudah membuka tautan bukti pengajuan ini (≤ 2 jam lalu). */
function media_bukti_sudah_dibuka(int $id_pengajuan): bool
{
    $c = $_SESSION['bukti_dibuka'][$id_pengajuan] ?? null;
    return $c
        && $c['oleh'] === (int)$_SESSION['id_pengguna']
        && (time() - $c['waktu']) <= MEDIA_BATAS_BUKA;
}


/* ---------- Database ---------- */

/** Menjalankan prepared statement dan mengembalikan semua baris. */
function media_ambil_semua(mysqli $koneksi, string $sql, string $tipe = '', array $param = []): array
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = $hasil ? mysqli_fetch_all($hasil, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $baris;
}

function media_ambil_satu(mysqli $koneksi, string $sql, string $tipe = '', array $param = []): ?array
{
    $baris = media_ambil_semua($koneksi, $sql, $tipe, $param);
    return $baris[0] ?? null;
}

/** Menjalankan INSERT/UPDATE dengan prepared statement; mengembalikan jumlah baris terpengaruh. */
function media_jalankan(mysqli $koneksi, string $sql, string $tipe, array $param): int
{
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    mysqli_stmt_execute($stmt);
    $jumlah = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $jumlah;
}


/* ---------- Validasi bersama untuk keputusan Tolak & Terbit ---------- */

/** Tautan bukti dianggap ada jika berupa URL http/https yang valid. */
function media_tautan_valid(?string $url): bool
{
    $url = trim((string)$url);
    return $url !== ''
        && strlen($url) <= 500
        && filter_var($url, FILTER_VALIDATE_URL) !== false
        && preg_match('~^https?://~i', $url) === 1;
}

/**
 * Memeriksa langkah pemeriksaan bukti dari input POST (dipanggil file aksi).
 * Mengembalikan daftar pesan galat (kosong = lolos).
 */
function media_validasi_pemeriksaan(int $id_pengajuan, ?string $tautan_bukti, array $post): array
{
    $galat = [];
    $hasil = (string)($post['hasil_akses'] ?? '');

    if (media_tautan_valid($tautan_bukti)) {
        // Server memastikan petugas yang sama benar-benar membuka tautan lewat tombol
        if (!media_bukti_sudah_dibuka($id_pengajuan)) {
            $galat[] = 'Tautan bukti belum dibuka melalui tombol "Buka & Periksa Tautan Bukti" (atau sudah lebih dari 2 jam).';
        }
        if (!array_key_exists($hasil, MEDIA_HASIL_AKSES)) {
            $galat[] = 'Pilih hasil pemeriksaan akses Google Drive.';
        }
    } elseif ($hasil !== 'tidak_dapat') {
        $galat[] = 'Tautan bukti tidak tersedia, sehingga hasil pemeriksaan harus "' . MEDIA_HASIL_AKSES['tidak_dapat'] . '".';
    }

    if (($post['konfirmasi'] ?? '') !== '1') {
        $galat[] = 'Centang konfirmasi bahwa bukti pendukung telah diperiksa.';
    }
    return $galat;
}

/** Menyimpan isian & galat agar formulir terisi kembali, lalu kembali ke halaman detail. */
function media_kembali_dengan_galat(int $id_pengajuan, array $galat, array $isian, string $tujuan = ''): void
{
    unset($isian['csrf']);
    $_SESSION['galat_media'] = $galat;
    $_SESSION['isian_media'] = $isian;
    media_pesan('gagal', 'Keputusan belum disimpan. Periksa kembali isian pada panel keputusan.');
    media_alihkan($tujuan !== '' ? $tujuan : 'media/detail_pengajuan.php?id=' . $id_pengajuan . '#keputusan');
}
