/**
 * admin.js — Skrip khusus panel admin (admin-panel.php & admin/index.php)
 *
 * Hak cipta (Copyright) © 2026 — Template Web Portal (folder template_web).
 * Skrip ini bagian dari template; silakan sesuaikan tahun dan nama pemilik proyek Anda.
 * Seluruh hak cipta dilindungi undang-undang yang berlaku.
 *
 * Isi utama:
 * 1. Tema terang/gelap + warna accent (sama seperti portal: localStorage theme & colorTheme)
 * 2. Sidebar: buka/tutup di layar kecil (mobile) lewat tombol hamburger dan overlay
 *
 * Bootstrap memakai data-bs-theme pada <html> untuk dark mode.
 * Variabel warna accent memakai data-color-theme (lihat admin.css).
 */
(function () {
    'use strict'; // Aktifkan mode ketat: membantu menemukan kesalahan penulisan nama variabel

    // --- Muat preferensi yang disimpan browser (shared dengan halaman publik portal.js) ---
    var theme = localStorage.getItem('theme') || 'light';
    var colorTheme = localStorage.getItem('colorTheme') || 'blue';

    // Terapkan ke elemen root dokumen (<html>) agar seluruh halaman mengikuti
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.documentElement.setAttribute('data-color-theme', colorTheme);

    var themeIcon = document.getElementById('theme-icon');
    var themeToggle = document.getElementById('theme-toggle');

    // Set ikon awal: mode terang → ikon bulan (klik untuk ke gelap); mode gelap → ikon matahari
    if (themeIcon) {
        themeIcon.className = theme === 'light' ? 'bi bi-moon-stars-fill fs-5' : 'bi bi-sun-fill fs-5';
    }

    if (themeToggle && themeIcon) {
        themeToggle.addEventListener('click', function () {
            theme = theme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
            themeIcon.className = theme === 'light' ? 'bi bi-moon-stars-fill fs-5' : 'bi bi-sun-fill fs-5';
        });
    }

    // --- Dropdown pilihan warna primary (blue, purple, green, ...) ---
    // setiap item punya class .color-option dan atribut data-color="namaWarna"
    document.querySelectorAll('.color-option').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault(); // Jangan ikuti link # — hanya ubah tema warna
            colorTheme = this.getAttribute('data-color');
            document.documentElement.setAttribute('data-color-theme', colorTheme);
            localStorage.setItem('colorTheme', colorTheme);
        });
    });

    // --- Layout responsif: sidebar tersembunyi di mobile, muncul dengan class .show ---
    var sidebarToggle = document.getElementById('sidebarToggle');
    var adminSidebar = document.getElementById('adminSidebar');
    var sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && adminSidebar && sidebarOverlay) {
        // Klik ikon menu (hamburger): toggle tampilan sidebar + overlay gelap di belakang
        sidebarToggle.addEventListener('click', function () {
            adminSidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
        // Klik area overlay: tutup sidebar (UX: tap di luar menu menutup menu)
        sidebarOverlay.addEventListener('click', function () {
            adminSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
})();
