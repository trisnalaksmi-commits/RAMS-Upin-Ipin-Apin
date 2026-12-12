// =====================================
// RAMS - JAVASCRIPT MODUL TIM MEDIA
// Hanya membantu tampilan. Semua aturan tetap divalidasi di server.
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    // 1. Setelah tombol "Buka & Periksa Tautan Bukti" ditekan (tautan terbuka di tab baru),
    //    muat ulang halaman ini agar panel keputusan aktif sesuai catatan di server.
    document.querySelectorAll("[data-buka-bukti]").forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            setTimeout(function () {
                window.location.reload();
            }, 1200);
        });
    });

    // 2. Konfirmasi sebelum keputusan penting (tolak / publikasi)
    document.querySelectorAll("[data-konfirmasi]").forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            if (!window.confirm(tombol.getAttribute("data-konfirmasi"))) {
                event.preventDefault();
            }
        });
    });

    // 3. Halaman publikasi: isian pemeriksaan hanya tampil untuk pengajuan Terkirim
    const pilihan = document.querySelector("[data-pilih-pengajuan]");
    const khusus = document.querySelector("[data-khusus-terkirim]");

    function aturBagianTerkirim() {
        if (!pilihan || !khusus) {
            return;
        }
        const opsi = pilihan.options[pilihan.selectedIndex];
        const status = opsi ? opsi.getAttribute("data-status") : null;
        khusus.hidden = status === "terbit";
    }

    if (pilihan) {
        pilihan.addEventListener("change", aturBagianTerkirim);
        aturBagianTerkirim();
    }

    // 4. Laporan: tombol cetak
    document.querySelectorAll("[data-cetak]").forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            window.print();
        });
    });

});
