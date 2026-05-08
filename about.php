<!DOCTYPE html>
<!--
  about.php — Halaman profil / tentang kami
  Konten: breadcrumb, hero .about-hero, section cerita + gambar, kartu tim.
  Menu aktif: About. CSS khusus kelas .about-hero, .team-card, … ada di portal.css
-->
<html lang="en" data-bs-theme="light">
    <head>
        <!-- Head: charset UTF-8, viewport (responsif), deskripsi SEO, judul tab -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Web Portal</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap 5.3.8 CSS (harus diload pertama)-->
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <!-- Bootstrap Icons (setelah Bootstrap CSS)-->
        <link href="assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <!-- portal.css: gaya bersama + section About (hero, tim, breadcrumb) -->
        <link href="assets/css/portal.css" rel="stylesheet" />
    </head>
    <!-- End Head -->
    <!-- Body: flex column — main mengisi, footer di bawah -->
    <body class="d-flex flex-column">
        <!-- Main: seluruh konten utama halaman -->
        <main class="flex-shrink-0">
            <!-- Navbar: fixed-top (perlu body padding-top di CSS); link aktif = About -->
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
                            <li class="nav-item"><a class="nav-link active" aria-current="page" href="about.php">About</a></li>
                            <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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
                            <div class="dropdown position-relative" id="search-dropdown" style="min-width: 200px;">
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2" id="search-input" type="search" placeholder="Cari..." aria-label="Search" autocomplete="off" />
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
                        <li class="breadcrumb-item active" aria-current="page">About</li>
                    </ol>
                </div>
            </nav>
            <!-- End Breadcrumb -->

            <!-- Header -->
            <header class="about-hero py-5 position-relative">
                <div class="page-hero-dots"><span></span><span></span><span></span><span></span></div>
                <div class="container px-5 position-relative">
                    <div class="row justify-content-center">
                        <div class="col-lg-9 col-xxl-7">
                            <div class="text-center my-5">
                                <p class="section-badge mb-3" style="color:rgba(255,255,255,0.9);"><i class="bi bi-info-circle-fill"></i> Tentang Kami</p>
                                <h1 class="fw-bolder mb-4 display-5">Misi kami: membuat pembangunan website lebih mudah untuk semua orang</h1>
                                <p class="lead mb-4 opacity-90" style="font-size: 1.15rem;">Kami percaya template dan tema website berkualitas harus dapat diakses semua orang. Gunakan produk open source kami secara gratis, atau dukung kami dengan layanan premium.</p>
                                <a class="btn btn-light btn-lg px-4 py-3 fw-semibold rounded-pill" href="#scroll-target"><i class="bi bi-arrow-down-circle me-2"></i>Lihat Cerita Kami</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- End Header -->

            <!-- About Section One -->
            <section class="py-5 bg-light" id="scroll-target">
                <div class="container px-5 my-5">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            <div class="about-section-img">
                                <img class="img-fluid w-100" src="assets/images/600x400.png" alt="Our founding" loading="lazy" />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <p class="section-badge"><i class="bi bi-bullseye"></i> Awal Mula</p>
                            <h2 class="fw-bolder mb-4">Dari Ide Menjadi Kenyataan</h2>
                            <p class="lead fw-normal text-muted mb-4">Kami memulai dengan visi sederhana: membuat solusi digital yang andal dan mudah digunakan. Setiap langkah dirancang untuk mendukung kebutuhan bisnis dan komunitas.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Fokus pada kualitas dan inovasi</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Dibangun untuk skalabilitas</li>
                                <li class="mb-0"><i class="bi bi-check-circle-fill text-primary me-2"></i>Berorientasi pada kebutuhan pengguna</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End About Section One -->

            <!-- About Section Two -->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-6 order-first order-lg-last mb-5 mb-lg-0">
                            <div class="about-section-img">
                                <img class="img-fluid w-100" src="assets/images/600x400.png" alt="Growth & beyond" loading="lazy" />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <p class="section-badge"><i class="bi bi-graph-up-arrow"></i> Pertumbuhan</p>
                            <h2 class="fw-bolder mb-4">Tumbuh &amp; Terus Berkembang</h2>
                            <p class="lead fw-normal text-muted mb-4">Perjalanan kami terus berlanjut. Dengan dukungan komunitas dan komitmen pada inovasi, kami berkomitmen untuk senantiasa memberikan nilai terbaik.</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3"><i class="bi bi-award text-primary fs-4"></i></div>
                                        <div>
                                            <div class="h5 mb-0 fw-bold">5+</div>
                                            <small class="text-muted">Tahun Pengalaman</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3"><i class="bi bi-people text-primary fs-4"></i></div>
                                        <div>
                                            <div class="h5 mb-0 fw-bold">1K+</div>
                                            <small class="text-muted">Klien Puas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End About Section Two -->

            <!-- Team Members Section -->
            <section class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="text-center mb-5">
                        <p class="section-badge justify-content-center"><i class="bi bi-people-fill"></i> Tim Kami</p>
                        <h2 class="fw-bolder mb-2">Kenali Tim Kami</h2>
                        <p class="lead fw-normal text-muted">Berdedikasi pada kualitas dan kesuksesan Anda</p>
                    </div>
                    <div class="row gx-4 row-cols-1 row-cols-sm-2 row-cols-xl-4 justify-content-center">
                        <div class="col mb-4 mb-xl-0">
                            <div class="text-center team-card bg-white rounded-4 shadow-sm border">
                                <img class="img-fluid rounded-circle mb-3" src="assets/images/150x150.png" alt="Ibbie Eckart" style="width: 120px; height: 120px; object-fit: cover;" loading="lazy" />
                                <h5 class="fw-bolder mb-1">Ibbie Eckart</h5>
                                <div class="fst-italic text-muted small mb-2">Founder &amp; CEO</div>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-linkedin me-1"></i> LinkedIn</a>
                            </div>
                        </div>
                        <div class="col mb-4 mb-xl-0">
                            <div class="text-center team-card bg-white rounded-4 shadow-sm border">
                                <img class="img-fluid rounded-circle mb-3" src="assets/images/150x150.png" alt="Arden Vasek" style="width: 120px; height: 120px; object-fit: cover;" loading="lazy" />
                                <h5 class="fw-bolder mb-1">Arden Vasek</h5>
                                <div class="fst-italic text-muted small mb-2">CFO</div>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-linkedin me-1"></i> LinkedIn</a>
                            </div>
                        </div>
                        <div class="col mb-4 mb-sm-0">
                            <div class="text-center team-card bg-white rounded-4 shadow-sm border">
                                <img class="img-fluid rounded-circle mb-3" src="assets/images/150x150.png" alt="Toribio Nerthus" style="width: 120px; height: 120px; object-fit: cover;" loading="lazy" />
                                <h5 class="fw-bolder mb-1">Toribio Nerthus</h5>
                                <div class="fst-italic text-muted small mb-2">Operations Manager</div>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-linkedin me-1"></i> LinkedIn</a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-center team-card bg-white rounded-4 shadow-sm border">
                                <img class="img-fluid rounded-circle mb-3" src="assets/images/150x150.png" alt="Malvina Cilla" style="width: 120px; height: 120px; object-fit: cover;" loading="lazy" />
                                <h5 class="fw-bolder mb-1">Malvina Cilla</h5>
                                <div class="fst-italic text-muted small mb-2">CTO</div>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-linkedin me-1"></i> LinkedIn</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Team Members Section -->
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

        <!-- Tombol kembali ke atas: tampil setelah scroll, perilaku di portal.js -->
        <button class="btn btn-primary btn-lg rounded-circle shadow" id="back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

        <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- portal.js: tema, pencarian (#search-input), warna accent, back-to-top -->
        <script src="assets/js/portal.js"></script>
    </body>
    <!-- End Body -->
</html>
