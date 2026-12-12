// =====================================
// RAMS - JAVASCRIPT MODUL MAHASISWA
// =====================================

document.addEventListener("DOMContentLoaded", function () {
    const subkategoriMap = {
        akademik: [
            "Kompetisi Pemrograman",
            "Karya Tulis Ilmiah",
            "Olimpiade",
            "Desain UI/UX",
            "Penghargaan Makalah Terbaik",
            "Inovasi"
        ],
        nonakademik: [
            "Olahraga",
            "Seni dan Budaya",
            "Kewirausahaan",
            "Kepemimpinan",
            "Minat dan Bakat"
        ]
    };

    const selectKategori = document.getElementById("kategori");
    const selectSubkategori = document.getElementById("subkategori");

    function renderSubkategori(kategoriDipilih, nilaiAwal) {
        if (!selectSubkategori) return;
        selectSubkategori.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

        if (kategoriDipilih && subkategoriMap[kategoriDipilih]) {
            subkategoriMap[kategoriDipilih].forEach(function (item) {
                const opt = document.createElement("option");
                opt.value = item;
                opt.textContent = item;
                if (nilaiAwal && nilaiAwal === item) {
                    opt.selected = true;
                }
                selectSubkategori.appendChild(opt);
            });
            selectSubkategori.disabled = false;
        } else {
            selectSubkategori.innerHTML = '<option value="">-- Pilih Kategori Terlebih Dahulu --</option>';
            selectSubkategori.disabled = true;
        }
    }

    if (selectKategori && selectSubkategori) {
        const nilaiSubAwal = selectSubkategori.getAttribute("data-selected") || "";
        if (selectKategori.value) {
            renderSubkategori(selectKategori.value, nilaiSubAwal);
        } else {
            renderSubkategori("", "");
        }

        selectKategori.addEventListener("change", function () {
            renderSubkategori(this.value, "");
        });
    }

    // Google Drive Helper & Uji Tautan
    const inputBukti = document.getElementById("tautan_bukti");
    const btnUjiLink = document.getElementById("btnUjiLink");
    const statusDrive = document.getElementById("statusDriveHelper");
    const cekAksesPublik = document.getElementById("konfirmasi_akses_publik");
    const formPengajuan = document.getElementById("formPengajuanMahasiswa");

    function periksaTautanDrive() {
        if (!inputBukti || !statusDrive) return;
        const url = inputBukti.value.trim();

        if (url === "") {
            statusDrive.innerHTML = '<span class="rams-text-caption">Masukkan tautan folder Google Drive yang berisi <strong>Sertifikat</strong> dan <strong>Foto Dokumentasi Prestasi</strong> (boleh dalam subfolder terpisah).</span>';
            if (btnUjiLink) btnUjiLink.style.display = "none";
            return;
        }

        let validUrl = false;
        try {
            const parsed = new URL(url);
            validUrl = parsed.protocol === "http:" || parsed.protocol === "https:";
        } catch (e) {
            validUrl = false;
        }

        if (!validUrl) {
            statusDrive.innerHTML = '<span style="color:#DC2626;font-size:12px;font-weight:600;">Format URL belum valid. Pastikan diawali https://</span>';
            if (btnUjiLink) btnUjiLink.style.display = "none";
            return;
        }

        if (btnUjiLink) {
            btnUjiLink.style.display = "inline-flex";
            btnUjiLink.href = url;
        }

        if (url.includes("drive.google.com")) {
            statusDrive.innerHTML = '<span style="color:#16834A;font-size:12px;font-weight:700;">✓ Tautan Google Drive terdeteksi. Klik tombol "Uji Buka Link" di samping (disarankan lewat mode Incognito) untuk memastikan file tidak terkunci/privat.</span>';
        } else {
            statusDrive.innerHTML = '<span style="color:#2563EB;font-size:12px;font-weight:600;">ℹ Tautan eksternal valid terdeteksi. Pastikan akses publik terbuka tanpa login.</span>';
        }
    }

    if (inputBukti) {
        periksaTautanDrive();
        inputBukti.addEventListener("input", periksaTautanDrive);
    }

    if (formPengajuan && inputBukti && cekAksesPublik) {
        formPengajuan.addEventListener("submit", function (e) {
            const url = inputBukti.value.trim();
            if (url !== "" && !cekAksesPublik.checked) {
                e.preventDefault();
                alert("Harap centang kotak konfirmasi bahwa akses tautan Google Drive sudah diatur ke 'Siapa saja yang memiliki link (Anyone with the link)' sebelum mengirim.");
                cekAksesPublik.focus();
            }
        });
    }
});
