/**
 * portal.js — Skrip situs publik (semua halaman kecuali panel admin)
 *
 * Hak cipta (Copyright) © 2026 — Template Web Portal (folder template_web).
 * Skrip ini bagian dari template; silakan sesuaikan tahun dan nama pemilik proyek Anda.
 * Seluruh hak cipta dilindungi undang-undang yang berlaku.
 *
 * Isi utama:
 * 1. Tema terang/gelap + warna accent (disimpan di localStorage)
 * 2. Tombol "kembali ke atas"
 * 3. Tombol share (Facebook, Twitter/X, WhatsApp, salin link)
 * 4. Jam/tanggal live di navbar (jika ada elemen #live-datetime)
 * 5. Pencarian cepat menu (jika ada #search-input dan #search-results)
 * 6. Estimasi waktu baca pada kartu blog dan halaman artikel
 *
 * Catatan: Banyak fitur mengecek dulu apakah elemen HTML ada (if (!el) return).
 *          Jadi skrip aman dipanggil di semua halaman — bagian yang tidak relevan tidak jalan.
 */
(function () {
    'use strict'; // Membantu menangkap typo variabel; praktik baik di JS modern

    // --- LocalStorage: ingat pilihan pengguna setelah refresh / buka tab baru ---
    // localStorage.getItem('kunci') membaca string yang tersimpan; || 'default' jika belum pernah disimpan
    var theme = localStorage.getItem('theme') || 'light';
    var colorTheme = localStorage.getItem('colorTheme') || 'blue';

    /** Mengganti ikon bulan/matahari di navbar sesuai mode (light = bulan, dark = matahari). */
    function updateIcon(current) {
        var icon = document.getElementById('theme-icon');
        if (!icon) return; // Halaman tanpa ikon tema — keluar tanpa error
        icon.className = current === 'light' ? 'bi bi-moon-stars-fill fs-5' : 'bi bi-sun-fill fs-5';
    }

    // Terapkan ke tag <html>: Bootstrap 5.3 memakai data-bs-theme untuk dark mode
    // data-color-theme dipakai CSS kita (portal.css) untuk mengganti warna primary
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.documentElement.setAttribute('data-color-theme', colorTheme);
    updateIcon(theme);

    // --- Toggle light / dark: klik tombol #theme-toggle ---
    var themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            theme = theme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme); // Simpan agar konsisten di semua halaman
            updateIcon(theme);
        });
    }

    // --- Dropdown palet warna: setiap <a class="color-option" data-color="blue|purple|..."> ---
    document.querySelectorAll('.color-option').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault(); // Cegah navigasi ke href="#" — kita hanya ubah warna tema
            colorTheme = this.getAttribute('data-color');
            document.documentElement.setAttribute('data-color-theme', colorTheme);
            localStorage.setItem('colorTheme', colorTheme);
        });
    });

    // --- Tombol floating "kembali ke atas" (#back-to-top): tampil jika scroll > 300px ---
    var backBtn = document.getElementById('back-to-top');
    if (backBtn) {
        window.addEventListener('scroll', function () {
            // classList.toggle('show', kondisi) menambah 'show' jika true, menghapus jika false
            backBtn.classList.toggle('show', window.scrollY > 300);
        });
        backBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' }); // scroll halus ke puncak halaman
        });
    }

    // --- Share: wadah .share-buttons dengan tombol .share-fb, .share-twitter, .share-wa, .share-copy ---
    // Bisa set data-url dan data-title di HTML; kalau tidak, pakai URL halaman ini dan document.title
    document.querySelectorAll('.share-buttons').forEach(function (el) {
        var url = el.getAttribute('data-url') || window.location.href;
        var title = el.getAttribute('data-title') || document.title;
        var enc = encodeURIComponent; // URL harus di-encode agar aman di query string
        var fb = el.querySelector('.share-fb');
        var tw = el.querySelector('.share-twitter');
        var wa = el.querySelector('.share-wa');
        var cp = el.querySelector('.share-copy');
        if (fb) fb.addEventListener('click', function (e) { e.preventDefault(); window.open('https://www.facebook.com/sharer/sharer.php?u=' + enc(url), 'share', 'width=600,height=400'); });
        if (tw) tw.addEventListener('click', function (e) { e.preventDefault(); window.open('https://twitter.com/intent/tweet?url=' + enc(url) + '&text=' + enc(title), 'share', 'width=600,height=400'); });
        if (wa) wa.addEventListener('click', function (e) { e.preventDefault(); window.open('https://wa.me/?text=' + enc(title + ' ' + url), '_blank'); });
        if (cp) cp.addEventListener('click', function () {
            // Clipboard API: menyalin teks ke clipboard (perlu HTTPS atau localhost di browser modern)
            navigator.clipboard.writeText(url).then(function () {
                var btn = el.querySelector('.share-copy');
                var icon = btn && btn.querySelector('i');
                if (icon) {
                    icon.className = 'bi bi-check'; // feedback visual: centang sebentar
                    setTimeout(function () { icon.className = 'bi bi-link-45deg'; }, 1500);
                }
            });
        });
    });

    // --- Tanggal & jam live di ticker (elemen #live-datetime) — format Indonesia ---
    var liveEl = document.getElementById('live-datetime');
    if (liveEl) {
        function updateLive() {
            var d = new Date();
            var opt = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' };
            liveEl.textContent = d.toLocaleDateString('id-ID', opt);
        }
        updateLive();
        setInterval(updateLive, 1000); // perbarui setiap 1 detik
    }

    // --- Pencarian cepat: filter daftar halaman statis (bukan pencarian server) ---
    var searchInput = document.getElementById('search-input');
    var searchResults = document.getElementById('search-results');
    if (searchInput && searchResults) {
        // Daftar halaman yang bisa dicari — bisa diperluas sesuai kebutuhan proyek
        var items = [
            { title: 'Home', url: 'index.php' },
            { title: 'About', url: 'about.php' },
            { title: 'Contact', url: 'contact.php' },
            { title: 'Pricing', url: 'pricing.php' },
            { title: 'FAQ', url: 'faq.php' },
            { title: 'Blog Home', url: 'blog-home.php' },
            { title: 'Blog Post', url: 'blog-post.php' },
            { title: 'Portfolio Overview', url: 'portfolio-overview.php' },
            { title: 'Portfolio Item', url: 'portfolio-item.php' }
        ];
        searchInput.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            searchResults.innerHTML = '';
            if (q.length < 2) { searchResults.style.display = 'none'; return; } // minimal 2 huruf mengurangi noise
            var matches = items.filter(function (i) { return i.title.toLowerCase().indexOf(q) >= 0; });
            if (matches.length === 0) {
                searchResults.innerHTML = '<div class="dropdown-item text-muted">Tidak ada hasil</div>';
            } else {
                matches.slice(0, 6).forEach(function (m) { // tampilkan maksimal 6 hasil
                    var a = document.createElement('a');
                    a.className = 'dropdown-item';
                    a.href = m.url;
                    a.textContent = m.title;
                    searchResults.appendChild(a);
                });
            }
            searchResults.style.display = 'block';
        });
        searchInput.addEventListener('focus', function () { if (searchResults.innerHTML) searchResults.style.display = 'block'; });
        // blur + setTimeout: beri waktu klik isi dropdown sebelum disembunyikan
        searchInput.addEventListener('blur', function () { setTimeout(function () { searchResults.style.display = 'none'; }, 200); });
    }

    // --- Estimasi baca pada kartu: elemen .read-mins di dalam .card yang sama ---
    // Asumsi kecepatan baca ~200 kata per menit (angka umum untuk web)
    document.querySelectorAll('.card-body').forEach(function (body) {
        var card = body.closest('.card'); // cari induk kartu terdekat
        var span = card ? card.querySelector('.read-mins') : null;
        if (!span) return;
        var titleEl = body.querySelector('.card-title');
        var textEl = body.querySelector('.card-text');
        var text = ((titleEl && titleEl.textContent) || '') + ' ' + ((textEl && textEl.textContent) || '');
        var words = text.trim().split(/\s+/).filter(Boolean).length;
        span.textContent = Math.max(1, Math.ceil(words / 200));
    });

    // --- Halaman artikel blog: tambah badge "X min read" di header jika struktur HTML cocok ---
    var articleSection = document.querySelector('article section.mb-5');
    if (articleSection) {
        var wordCount = articleSection.textContent.trim().split(/\s+/).filter(Boolean).length;
        var articleMins = Math.max(1, Math.ceil(wordCount / 200));
        var metaHost = document.querySelector('header.mb-4 .text-muted');
        if (metaHost && !document.querySelector('.reading-time-badge')) {
            var badge = document.createElement('span');
            badge.className = 'reading-time-badge ms-2';
            badge.textContent = articleMins + ' min read';
            metaHost.appendChild(badge);
        }
    }
})(); // IIFE: Immediately Invoked Function Expression — menghindari polusi variabel global
