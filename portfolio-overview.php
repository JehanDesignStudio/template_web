<!DOCTYPE html>
<!--
  portfolio-overview.php — Galeri proyek dalam grid (.portfolio-card, .cta-section)
-->
<html lang="en" data-bs-theme="light">
    <head>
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
        <!-- portal.css -->
        <link href="assets/css/portal.css" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">
            <!-- Navbar — submenu Portfolio aktif -->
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
                                <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Portfolio</a>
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
                        <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
                    </ol>
                </div>
            </nav>
            <!-- End Breadcrumb -->

            <header class="page-hero py-5 position-relative">
                <div class="page-hero-dots"><span></span><span></span><span></span><span></span></div>
                <div class="container px-5 position-relative">
                    <div class="text-center">
                        <p class="section-badge mb-2" style="color:rgba(255,255,255,0.9);"><i class="bi bi-grid-3x3-gap-fill"></i> Portfolio</p>
                        <h1 class="fw-bolder display-6 mb-3">Karya Kami</h1>
                        <p class="lead mb-0 opacity-90">Portfolio perusahaan — proyek dan hasil kerja tim kami.</p>
                    </div>
                </div>
            </header>

            <!-- Portfolio Grid Section -->
            <section class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5">
                        <div class="col-lg-6 mb-5">
                            <div class="portfolio-card position-relative rounded-3 overflow-hidden shadow-sm">
                                <img class="img-fluid w-100 mb-3" src="assets/images/600x400.png" alt="..." loading="lazy" style="height:220px;object-fit:cover;" />
                                <div class="p-3">
                                    <a class="h4 fw-bolder text-decoration-none stretched-link" href="portfolio-item.php">Nama Proyek</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="portfolio-card position-relative rounded-3 overflow-hidden shadow-sm">
                                <img class="img-fluid w-100 mb-3" src="assets/images/600x400.png" alt="..." loading="lazy" style="height:220px;object-fit:cover;" />
                                <div class="p-3">
                                    <a class="h4 fw-bolder text-decoration-none stretched-link" href="portfolio-item.php">Nama Proyek</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="portfolio-card position-relative rounded-3 overflow-hidden shadow-sm">
                                <img class="img-fluid w-100 mb-3" src="assets/images/600x400.png" alt="..." loading="lazy" style="height:220px;object-fit:cover;" />
                                <div class="p-3">
                                    <a class="h4 fw-bolder text-decoration-none stretched-link" href="portfolio-item.php">Nama Proyek</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="portfolio-card position-relative rounded-3 overflow-hidden shadow-sm">
                                <img class="img-fluid w-100 mb-3" src="assets/images/600x400.png" alt="..." loading="lazy" style="height:220px;object-fit:cover;" />
                                <div class="p-3">
                                    <a class="h4 fw-bolder text-decoration-none stretched-link" href="portfolio-item.php">Nama Proyek</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Portfolio Grid Section -->

            <!-- Call to Action Section -->
            <section class="py-5">
                <div class="container px-5">
                    <div class="cta-section p-5 text-center">
                        <h2 class="fw-bolder mb-4">Mari kita bangun sesuatu bersama</h2>
                        <a class="btn btn-light btn-lg rounded-pill px-4" href="contact.php">Hubungi Kami</a>
                    </div>
                </div>
            </section>
            <!-- End Call to Action Section -->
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
        <!-- portal.js -->
        <script src="assets/js/portal.js"></script>
    </body>
    <!-- End Body -->
</html>
