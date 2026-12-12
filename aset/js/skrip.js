// =====================================
// RAMS - GLOBAL JAVASCRIPT
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    // Mengambil tombol menu dan sidebar
    const menuToggle = document.getElementById("ramsSidebarToggle");
    const sidebar = document.querySelector(".rams-sidebar");

    // Membuka dan menutup sidebar
    if (menuToggle && sidebar) {

        menuToggle.addEventListener("click", function () {

            sidebar.classList.toggle("is-open");

        });

    }

    // Menutup sidebar setelah menu dipilih
    const menuLinks = document.querySelectorAll(".rams-nav-link");

    menuLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            if (window.innerWidth <= 992 && sidebar) {
                sidebar.classList.remove("is-open");
            }

        });

    });

    // Menutup sidebar menggunakan tombol Escape
    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape" && sidebar) {
            sidebar.classList.remove("is-open");
        }

    });

});
