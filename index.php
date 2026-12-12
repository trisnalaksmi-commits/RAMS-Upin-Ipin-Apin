<?php

// =====================================
// RAMS - HALAMAN PUBLIK
// =====================================

// Menghubungkan database
require_once __DIR__ . '/konfigurasi/basis_data.php';

// Pengaturan halaman
$judul_halaman = 'Beranda';
$menu_aktif = 'beranda';

// Mengambil filter dari URL
$kata_kunci = trim($_GET['q'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$tingkat = $_GET['tingkat'] ?? '';
$tahun = $_GET['tahun'] ?? '';

// Validasi pilihan kategori
$kategori_valid = ['akademik', 'nonakademik'];

if (!in_array($kategori, $kategori_valid, true)) {
    $kategori = '';
}

// Validasi pilihan tingkat
$tingkat_valid = [
    'institusi',
    'kabupaten_kota',
    'provinsi',
    'nasional',
    'internasional'
];

if (!in_array($tingkat, $tingkat_valid, true)) {
    $tingkat = '';
}

// Validasi tahun
if ($tahun !== '' && !preg_match('/^\d{4}$/', $tahun)) {
    $tahun = '';
}

// Fungsi untuk mengamankan tampilan teks
function rams_esc($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}


// =====================================
// MENGHITUNG TOTAL PRESTASI TERBIT
// =====================================

$sql_jumlah = "
    SELECT COUNT(*) AS total
    FROM pengajuan
    WHERE status = 'terbit'
";

$hasil_jumlah = mysqli_query($koneksi, $sql_jumlah);

$total_prestasi = 0;

if ($hasil_jumlah) {
    $data_jumlah = mysqli_fetch_assoc($hasil_jumlah);
    $total_prestasi = (int)$data_jumlah['total'];
}


// =====================================
// MENGAMBIL DAFTAR TAHUN
// =====================================

$sql_tahun = "
    SELECT DISTINCT YEAR(tanggal_kegiatan) AS tahun
    FROM pengajuan
    WHERE status = 'terbit'
    ORDER BY tahun DESC
";

$hasil_tahun = mysqli_query($koneksi, $sql_tahun);

$daftar_tahun = [];

if ($hasil_tahun) {
    while ($data_tahun = mysqli_fetch_assoc($hasil_tahun)) {
        if ($data_tahun['tahun'] !== null) {
            $daftar_tahun[] = $data_tahun['tahun'];
        }
    }
}


// =====================================
// QUERY DATA PRESTASI
// =====================================

$sql = "
    SELECT
        p.id_pengajuan,
        p.judul,
        p.kategori,
        p.tingkat_kegiatan,
        p.capaian,
        p.tanggal_kegiatan,
        u.nama_lengkap,
        u.nomor_identitas,

        GROUP_CONCAT(
            DISTINCT pub.tautan_publikasi
            ORDER BY pub.diterbitkan_pada DESC
            SEPARATOR '|||'
        ) AS daftar_link

    FROM pengajuan p

    INNER JOIN pengguna u
        ON p.id_pengguna = u.id_pengguna

    INNER JOIN publikasi pub
        ON p.id_pengajuan = pub.id_pengajuan

    WHERE p.status = 'terbit'
";

// Menyiapkan parameter pencarian
$parameter = [];
$tipe = '';

// Filter pencarian judul dan nama mahasiswa
if ($kata_kunci !== '') {

    $sql .= "
        AND (
            p.judul LIKE ?
            OR u.nama_lengkap LIKE ?
        )
    ";

    $cari = '%' . $kata_kunci . '%';

    $parameter[] = $cari;
    $parameter[] = $cari;

    $tipe .= 'ss';
}

// Filter kategori
if ($kategori !== '') {

    $sql .= " AND p.kategori = ?";

    $parameter[] = $kategori;
    $tipe .= 's';
}

// Filter tingkat kegiatan
if ($tingkat !== '') {

    $sql .= " AND p.tingkat_kegiatan = ?";

    $parameter[] = $tingkat;
    $tipe .= 's';
}

// Filter tahun kegiatan
if ($tahun !== '') {

    $sql .= " AND YEAR(p.tanggal_kegiatan) = ?";

    $parameter[] = (int)$tahun;
    $tipe .= 'i';
}

// Mengelompokkan data agar satu prestasi
// tetap tampil satu kali meskipun memiliki beberapa link
$sql .= "
    GROUP BY
        p.id_pengajuan,
        p.judul,
        p.kategori,
        p.tingkat_kegiatan,
        p.capaian,
        p.tanggal_kegiatan,
        u.nama_lengkap,
        u.nomor_identitas

    ORDER BY
        p.tanggal_kegiatan DESC,
        p.id_pengajuan DESC
";

// Menjalankan prepared statement
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

// Mengikat parameter jika ada filter
if (!empty($parameter)) {

    $bind = [];
    $bind[] = $stmt;
    $bind[] = $tipe;

    foreach ($parameter as $i => $nilai) {
        $bind[] = &$parameter[$i];
    }

    call_user_func_array('mysqli_stmt_bind_param', $bind);
}

// Menjalankan query
mysqli_stmt_execute($stmt);

$hasil_prestasi = mysqli_stmt_get_result($stmt);

if (!$hasil_prestasi) {
    die("Gagal mengambil data prestasi.");
}


// =====================================
// MEMANGGIL KOMPONEN TAMPILAN
// =====================================

require_once __DIR__ . '/komponen/kepala.php';
require_once __DIR__ . '/komponen/navigasi.php';

?>

<!-- =================================
     BANNER HALAMAN DEPAN
================================== -->

<section class="rams-public-hero">

    <div>
        <h1>Recognition and Achievement Management System</h1>

        <p>
            Wadah pendataan dan publikasi prestasi
            akademik maupun nonakademik mahasiswa
            Program Studi Sistem Informasi.
        </p>
    </div>

    <div class="rams-public-count">

        <span>Total Prestasi Terbit</span>

        <strong>
            <?php echo number_format($total_prestasi, 0, ',', '.'); ?>
        </strong>

        <small>Prestasi Mahasiswa</small>

    </div>

</section>


<!-- =================================
     JUDUL HALAMAN
================================== -->

<section class="rams-page-heading">

    <h1>Daftar Prestasi Mahasiswa</h1>

    <p>
        Jelajahi berbagai pencapaian mahasiswa
        yang telah dipublikasikan.
    </p>

</section>


<!-- =================================
     FORM PENCARIAN DAN FILTER
================================== -->

<section class="rams-card">

    <h2 class="rams-card-title">
        Cari Prestasi
    </h2>

    <form action="index.php" method="GET"
          class="rams-filter-form">

        <div class="rams-form-group">

            <label for="q">Pencarian</label>

            <input
                type="text"
                id="q"
                name="q"
                placeholder="Cari judul atau nama mahasiswa..."
                value="<?php echo rams_esc($kata_kunci); ?>"
            >

        </div>


        <div class="rams-form-group">

            <label for="kategori">Kategori</label>

            <select id="kategori" name="kategori">

                <option value="">Semua Kategori</option>

                <option value="akademik"
                    <?php echo $kategori === 'akademik' ? 'selected' : ''; ?>>
                    Akademik
                </option>

                <option value="nonakademik"
                    <?php echo $kategori === 'nonakademik' ? 'selected' : ''; ?>>
                    Nonakademik
                </option>

            </select>

        </div>


        <div class="rams-form-group">

            <label for="tingkat">Tingkat</label>

            <select id="tingkat" name="tingkat">

                <option value="">Semua Tingkat</option>

                <?php
                $pilihan_tingkat = [
                    'institusi' => 'Institusi',
                    'kabupaten_kota' => 'Kabupaten/Kota',
                    'provinsi' => 'Provinsi',
                    'nasional' => 'Nasional',
                    'internasional' => 'Internasional'
                ];

                foreach ($pilihan_tingkat as $nilai => $label):
                ?>

                    <option value="<?php echo $nilai; ?>"
                        <?php echo $tingkat === $nilai ? 'selected' : ''; ?>>

                        <?php echo $label; ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="rams-form-group">

            <label for="tahun">Tahun</label>

            <select id="tahun" name="tahun">

                <option value="">Semua Tahun</option>

                <?php foreach ($daftar_tahun as $th): ?>

                    <option value="<?php echo rams_esc($th); ?>"
                        <?php echo $tahun == $th ? 'selected' : ''; ?>>

                        <?php echo rams_esc($th); ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="rams-filter-actions">

            <button type="submit" class="rams-btn rams-btn-primary">
                Cari
            </button>

            <a href="index.php" class="rams-btn rams-btn-outline">
                Reset
            </a>

        </div>

    </form>

</section>


<!-- =================================
     TABEL DAFTAR PRESTASI
================================== -->

<section class="rams-card">

    <div class="rams-public-table-heading">

        <h2 class="rams-card-title">
            Data Prestasi
        </h2>

        <span>
            <?php echo mysqli_num_rows($hasil_prestasi); ?> data ditemukan
        </span>

    </div>


    <div class="rams-table-wrapper">

        <table class="rams-table">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa & NIM</th>
                    <th>Judul Prestasi</th>
                    <th>Kategori</th>
                    <th>Tingkat</th>
                    <th>Capaian</th>
                    <th>Tanggal</th>
                    <th>Publikasi</th>
                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                if (mysqli_num_rows($hasil_prestasi) > 0):

                    while ($row = mysqli_fetch_assoc($hasil_prestasi)):

                        $label_tingkat = $pilihan_tingkat[$row['tingkat_kegiatan']]
                            ?? $row['tingkat_kegiatan'];

                        $tanggal = date(
                            'd-m-Y',
                            strtotime($row['tanggal_kegiatan'])
                        );
                ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td>
                            <strong>
                                <?php echo rams_esc($row['nama_lengkap']); ?>
                            </strong>

                            <br>

                            <small>
                                NIM:
                                <?php echo rams_esc($row['nomor_identitas']); ?>
                            </small>
                        </td>

                        <td>
                            <strong>
                                <?php echo rams_esc($row['judul']); ?>
                            </strong>
                        </td>

                        <td>
                            <?php echo ucfirst(rams_esc($row['kategori'])); ?>
                        </td>

                        <td>
                            <?php echo rams_esc($label_tingkat); ?>
                        </td>

                        <td>
                            <?php echo rams_esc($row['capaian']); ?>
                        </td>

                        <td>
                            <?php echo $tanggal; ?>
                        </td>

                        <td>

                            <?php

                            $daftar_link = $row['daftar_link'] ?? '';

                            $links = $daftar_link !== ''
                                ? explode('|||', $daftar_link)
                                : [];

                            $jumlah_link_valid = 0;

                            foreach ($links as $link):

                                $link = trim($link);

                                $skema = strtolower(
                                    (string)parse_url($link, PHP_URL_SCHEME)
                                );

                                if (
                                    filter_var($link, FILTER_VALIDATE_URL)
                                    && in_array($skema, ['http', 'https'], true)
                                ):

                                    $jumlah_link_valid++;
                            ?>

                                <a
                                    href="<?php echo rams_esc($link); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rams-public-link"
                                >
                                    Lihat Publikasi
                                </a>

                                <br>

                            <?php
                                endif;

                            endforeach;

                            if ($jumlah_link_valid === 0):
                            ?>

                                <span>-</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php
                    endwhile;

                else:
                ?>

                    <tr>

                        <td colspan="8" class="rams-empty">

                            Belum ada data prestasi yang sesuai
                            dengan pencarian kamu.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<?php

// Memanggil footer
require_once __DIR__ . '/komponen/kaki.php';

// Menutup statement dan koneksi
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

?>
