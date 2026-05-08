<!DOCTYPE html>
<!--
  contact.php — Halaman kontak: form, info alamat, peta (iframe)
  Kelas utama: .page-hero, .contact-card, .contact-form-card, .contact-map (lihat portal.css)
-->
<html lang="en" data-bs-theme="light">
    <head>
        <!-- Head: meta, judul, favicon, urutan CSS (Bootstrap → Icons → portal) -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content />
        <meta name="author" content />
        <title>Web Portal</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap 5.3.8 CSS (harus diload pertama)-->
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <!-- Bootstrap Icons (setelah Bootstrap CSS)-->
        <link href="assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <!-- portal.css: gaya kontak + tema global -->
        <link href="assets/css/portal.css" rel="stylesheet" />
    </head>
    <!-- End Head -->
    <body class="d-flex flex-column">
        <main class="flex-shrink-0">
            <!-- Navbar — menu aktif: Contact -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top portal-site-navbar">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                        <span class="portal-navbar-brand-icon rounded-2 d-inline-flex align-items-center justify-content-center" aria-hidden="true"><i class="bi bi-globe2"></i></span>
                        Web Portal
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                            <li class="nav-item"><a class="nav-link active" aria-current="page" href="contact.php">Contact</a></li>
                            <li class="nav-item"><a class="nav-link" href="pricing.php">Pricing</a></li>
                            <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Blog</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="blog-home.php">Blog Home</a></li>
                                    <li><a class="dropdown-item" href="blog-post.php">Blog Post</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Portfolio</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="portfolio-overview.php">Portfolio Overview</a></li>
                                    <li><a class="dropdown-item" href="portfolio-item.php">Portfolio Item</a></li>
                                </ul>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center gap-2">
                            <div class="dropdown">
                                <button class="btn btn-link nav-link py-2 px-2 text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Color theme"><i class="bi bi-palette-fill fs-5"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item color-option" href="#" data-color="blue"><span class="color-dot blue"></span>Blue</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="purple"><span class="color-dot purple"></span>Purple</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="green"><span class="color-dot green"></span>Green</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="teal"><span class="color-dot teal"></span>Teal</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="red"><span class="color-dot red"></span>Red</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="orange"><span class="color-dot orange"></span>Orange</a></li>
                                </ul>
                            </div>
                            <button class="btn btn-link nav-link py-2 px-2 text-white" id="theme-toggle" type="button" title="Toggle dark mode"><i class="bi bi-moon-stars-fill fs-5" id="theme-icon"></i></button>
                            <a class="btn btn-outline-light btn-sm" href="login.php" title="Login"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                            <div class="dropdown position-relative" style="min-width: 200px;">
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2" id="search-input" type="search" placeholder="Cari..." autocomplete="off" />
                                    <button class="btn btn-outline-light" type="submit">Search</button>
                                </form>
                                <div class="dropdown-menu dropdown-menu-end shadow mt-1" id="search-results" style="min-width: 100%; max-height: 280px; overflow-y: auto; display: none;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- End Navbar -->

            <!-- Breadcrumb: jejak navigasi (Bootstrap); item .active = halaman ini -->
            <nav aria-label="breadcrumb" class="bg-light py-2">
                <div class="container px-5">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact</li>
                    </ol>
                </div>
            </nav>
            <!-- End Breadcrumb -->

            <!-- Contact Hero -->
            <header class="page-hero py-5 position-relative">
                <div class="page-hero-dots"><span></span><span></span><span></span><span></span></div>
                <div class="container px-5 position-relative">
                    <div class="text-center">
                        <p class="section-badge mb-2 opacity-90" style="color:#fff;"><i class="bi bi-envelope-heart-fill"></i> Hubungi Kami</p>
                        <h1 class="fw-bolder display-6 mb-3">Ada Pertanyaan? Silakan Hubungi Kami</h1>
                        <p class="lead mb-4 opacity-90">Tim kami siap membantu Anda. Kirim pesan dan kami akan merespons dalam 24 jam.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a class="btn btn-light btn-sm rounded-pill px-4 shadow-sm" href="mailto:info@domain.com"><i class="bi bi-envelope me-2"></i>info@domain.com</a>
                            <a class="btn btn-light btn-sm rounded-pill px-4 shadow-sm" href="tel:+622112345678"><i class="bi bi-telephone me-2"></i>(021) 1234-5678</a>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Contact Form & Info Section -->
            <section class="py-5">
                <div class="container px-5">
                    <div class="row g-4 g-lg-5 align-items-stretch contact-form-section" style="margin-top: -2rem; position: relative; z-index: 1;">
                        <!-- Form Card -->
                        <div class="col-lg-7 d-flex">
                            <div class="bg-body rounded-4 shadow-lg border contact-form-card py-4 px-4 px-md-5 flex-grow-1 d-flex flex-column">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="feature contact-form-icon bg-primary bg-gradient text-white rounded-3 me-3 flex-shrink-0" style="box-shadow: 0 6px 16px rgba(var(--bs-primary-rgb), 0.35);"><i class="bi bi-chat-square-text"></i></div>
                                    <div class="min-w-0">
                                        <h2 class="fw-bolder mb-0 fs-5">Kirim Pesan</h2>
                                        <p class="text-muted small mb-0 mt-1">Isi formulir dan kami akan merespons dalam 24 jam</p>
                                    </div>
                                </div>
                                <form id="contactForm" data-sb-form-api-token="API_TOKEN" class="flex-grow-1">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control form-control-sm rounded-3" id="name" type="text" placeholder="Nama lengkap" data-sb-validations="required" />
                                                <label for="name">Nama lengkap</label>
                                                <div class="invalid-feedback" data-sb-feedback="name:required">Nama harus diisi.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control form-control-sm rounded-3" id="email" type="email" placeholder="Email" data-sb-validations="required,email" />
                                                <label for="email">Email</label>
                                                <div class="invalid-feedback" data-sb-feedback="email:required">Email harus diisi.</div>
                                                <div class="invalid-feedback" data-sb-feedback="email:email">Format email tidak valid.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <input class="form-control form-control-sm rounded-3" id="phone" type="tel" placeholder="Telepon" data-sb-validations="required" />
                                                <label for="phone">Nomor telepon</label>
                                                <div class="invalid-feedback" data-sb-feedback="phone:required">Nomor telepon harus diisi.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <textarea class="form-control form-control-sm rounded-3" id="message" type="text" placeholder="Pesan" style="height: 6rem" data-sb-validations="required"></textarea>
                                                <label for="message">Tulis pesan Anda</label>
                                                <div class="invalid-feedback" data-sb-feedback="message:required">Pesan harus diisi.</div>
                                            </div>
                                        </div>
                                        <div class="d-none" id="submitSuccessMessage"><div class="alert alert-success">Pesan berhasil dikirim!</div></div>
                                        <div class="d-none" id="submitErrorMessage"><div class="alert alert-danger">Gagal mengirim pesan.</div></div>
                                        <div class="col-12">
                                            <button class="btn btn-primary rounded-pill px-4 disabled" id="submitButton" type="submit"><i class="bi bi-send me-2"></i>Kirim Pesan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Sidebar Widgets -->
                        <div class="col-lg-5 d-flex flex-column gap-3">
                            <div class="contact-widget bg-body rounded-4 border shadow-sm p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="contact-widget-icon bg-primary bg-opacity-10 text-primary me-2"><i class="bi bi-clock"></i></div>
                                    <h6 class="fw-bold mb-0">Jam Operasional</h6>
                                </div>
                                <ul class="list-unstyled small mb-0">
                                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Senin - Jumat</span><span class="text-muted">08:00 - 17:00</span></li>
                                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Sabtu</span><span class="text-muted">09:00 - 14:00</span></li>
                                    <li class="d-flex justify-content-between py-2"><span>Minggu</span><span class="text-muted">Libur</span></li>
                                </ul>
                            </div>
                            <div class="contact-widget bg-body rounded-4 border shadow-sm p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="contact-widget-icon bg-primary bg-opacity-10 text-primary me-2"><i class="bi bi-geo-alt"></i></div>
                                    <h6 class="fw-bold mb-0">Alamat Kantor</h6>
                                </div>
                                <p class="small text-muted mb-3">Jl. Prof. Mahmud Yunus, Lubuk Lintah, Kec. Koto Tangah, Kota Padang, Sumatera Barat</p>
                                <a href="#map" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-map me-1"></i>Lihat Peta</a>
                            </div>
                            <div class="contact-widget bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-25 p-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="contact-widget-icon bg-primary text-white me-2"><i class="bi bi-lightning-charge-fill"></i></div>
                                    <h6 class="fw-bold mb-0">Respons Cepat</h6>
                                </div>
                                <p class="small text-muted mb-0">Rata-rata waktu respons: kurang dari 24 jam di hari kerja.</p>
                            </div>
                            <div class="contact-widget bg-body rounded-4 border shadow-sm p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="contact-widget-icon bg-primary bg-opacity-10 text-primary me-2"><i class="bi bi-question-diamond"></i></div>
                                    <h6 class="fw-bold mb-0">Pertanyaan Umum</h6>
                                </div>
                                <a href="faq.php" class="d-block small text-decoration-none py-2 border-bottom link-body-emphasis"><i class="bi bi-chevron-right me-2 text-primary"></i>Bagaimana cara mendaftar?</a>
                                <a href="faq.php" class="d-block small text-decoration-none py-2 border-bottom link-body-emphasis"><i class="bi bi-chevron-right me-2 text-primary"></i>Biaya layanan berapa?</a>
                                <a href="faq.php" class="d-block small text-decoration-none py-2 link-body-emphasis"><i class="bi bi-chevron-right me-2 text-primary"></i>Lihat semua FAQ</a>
                            </div>
                        </div>
                    </div>
                    <div class="row gx-4 row-cols-2 row-cols-lg-4 py-5">
                        <div class="col mb-4">
                            <div class="contact-card bg-body border shadow-sm rounded-4 h-100 text-center">
                                <div class="feature bg-success bg-opacity-10 text-success rounded-3 mb-3 mx-auto"><i class="bi bi-whatsapp"></i></div>
                                <h5 class="mb-2">WhatsApp</h5>
                                <p class="text-muted small mb-3">Chat langsung via WhatsApp, respons cepat.</p>
                                <a class="btn btn-outline-success btn-sm rounded-pill" href="https://wa.me/622112345678" target="_blank" rel="noopener">Chat Sekarang</a>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="contact-card bg-body border shadow-sm rounded-4 h-100 text-center">
                                <div class="feature bg-info bg-opacity-10 text-info rounded-3 mb-3 mx-auto"><i class="bi bi-envelope-at"></i></div>
                                <h5 class="mb-2">Email</h5>
                                <p class="text-muted small mb-3">Kirim email untuk pertanyaan resmi.</p>
                                <a class="btn btn-outline-info btn-sm rounded-pill" href="mailto:support@domain.com">support@domain.com</a>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="contact-card bg-body border shadow-sm rounded-4 h-100 text-center">
                                <div class="feature bg-primary bg-opacity-10 text-primary rounded-3 mb-3 mx-auto"><i class="bi bi-question-circle"></i></div>
                                <h5 class="mb-2">Pusat Bantuan</h5>
                                <p class="text-muted small mb-3">FAQ dan artikel solusi instan.</p>
                                <a class="btn btn-outline-primary btn-sm rounded-pill" href="faq.php">Buka FAQ</a>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="contact-card bg-body border shadow-sm rounded-4 h-100 text-center">
                                <div class="feature bg-warning bg-opacity-10 text-warning rounded-3 mb-3 mx-auto"><i class="bi bi-telephone"></i></div>
                                <h5 class="mb-2">Telepon</h5>
                                <p class="text-muted small mb-3">Senin–Jumat, 08:00–17:00 WIB.</p>
                                <a class="btn btn-outline-warning btn-sm rounded-pill" href="tel:+622112345678">(021) 1234-5678</a>
                            </div>
                        </div>
                    </div>
                    <!-- Map Section -->
                    <div class="row py-5" id="map">
                        <div class="col-12">
                            <div class="text-center mb-4">
                                <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3 mx-auto d-inline-flex" style="box-shadow: 0 8px 20px rgba(var(--bs-primary-rgb), 0.35);"><i class="bi bi-geo-alt-fill"></i></div>
                                <h2 class="fw-bolder mb-2">Lokasi Kami</h2>
                                <p class="text-muted mb-0">Kunjungi kantor kami atau lihat rute di peta</p>
                            </div>
                            <div class="contact-map">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6134.771385763!2d100.37096867655373!3d-0.8101319352943638!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4c7000a7c4e21%3A0x31170215415a368e!2sUIN%20Imam%20Bonjol%20padang!5e1!3m2!1sen!2sid!4v1773029537257!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi Kantor"></iframe>
                            </div>
                            <p class="text-center mt-4 mb-0">
                                <a class="btn btn-primary rounded-pill shadow-sm" href="https://www.google.com/maps/dir//UIN+Imam+Bonjol+Padang" target="_blank" rel="noopener"><i class="bi bi-signpost-2 me-2"></i>Dapatkan Petunjuk Arah</a>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Contact Form & Info Section -->
        </main>
        <!-- End Main -->

        <!-- Footer -->
        <footer class="bg-primary py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; Syaflan | Web Portal 2026</div></div>
                    <div class="col-auto">
                        <a class="link-light small" href="#!">Privacy</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="#!">Terms</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="#!">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

        <button class="btn btn-primary btn-lg rounded-circle shadow" id="back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

        <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- portal.js: interaksi tema, pencarian navbar, tombol kembali ke atas -->
        <script src="assets/js/portal.js"></script>
    </body>
    <!-- End Body -->
</html>
