<!DOCTYPE html>
<!--
  login.php — Form login (card .login-card). action demo ke admin-panel.php (method get).
  Tanpa kolom pencarian navbar; tetap ada tema & warna via portal.js
-->
<html lang="en" data-bs-theme="light">
    <head>
        <!-- Meta & judul; min-vh-100 pada body membuat footer menempel di bawah viewport pendek -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Login - Web Portal" />
        <meta name="author" content="" />
        <title>Login - Web Portal</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <!-- portal.css: login-card, page-hero, tema -->
        <link href="assets/css/portal.css" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column min-vh-100">
        <main class="flex-shrink-0">
            <!-- Navbar — tombol Login ditandai .active -->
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
                            <a class="btn btn-outline-light btn-sm active" href="login.php" title="Login"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                            <a class="btn btn-light btn-sm" href="admin/index.php">Admin</a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero halaman: gradient .page-hero + dekorasi .page-hero-dots -->
            <header class="page-hero py-5 position-relative">
                <div class="page-hero-dots"><span></span><span></span><span></span><span></span></div>
                <div class="container px-5 position-relative">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 text-center">
                            <span class="section-badge text-white opacity-75"><i class="bi bi-box-arrow-in-right"></i> Masuk ke akun</span>
                            <h1 class="display-5 fw-bolder text-white mb-2">Login</h1>
                            <p class="lead text-white opacity-90 mb-0">Masuk dengan akun Anda untuk mengakses layanan.</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Form: name attribute untuk submission; ganti action/method saat sambung backend -->
            <section class="py-5">
                <div class="container px-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-5 col-md-7">
                            <div class="card login-card shadow-lg">
                                <div class="card-header">
                                    <i class="bi bi-person-circle display-4 d-block mb-2"></i>
                                    <h5 class="mb-0 fw-bold">Selamat Datang</h5>
                                    <small class="opacity-90">Silakan masuk dengan kredensial Anda</small>
                                </div>
                                <div class="card-body p-4 p-lg-5">
                                    <form action="admin/index.php" method="get">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="username" name="u" placeholder="Username atau Email" required autocomplete="username" />
                                            <label for="username"><i class="bi bi-person me-2"></i>Username atau Email</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control" id="password" name="p" placeholder="Password" required autocomplete="current-password" />
                                            <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="remember" name="remember" />
                                            <label class="form-check-label" for="remember">Ingat saya</label>
                                        </div>
                                        <div class="d-grid mb-3">
                                            <button class="btn btn-primary btn-lg" type="submit">
                                                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                                            </button>
                                        </div>
                                        <div class="text-center">
                                            <a href="#" class="text-decoration-none small text-muted">Lupa password?</a>
                                            <span class="text-muted mx-1">&bull;</span>
                                            <a href="index.php" class="text-decoration-none small text-muted">Kembali ke beranda</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-primary py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; Your Website 2023</div></div>
                    <div class="col-auto">
                        <a class="link-light small" href="#!">Privacy</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="#!">Terms</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="contact.php">Contact</a>
                    </div>
                </div>
            </div>
        </footer>

        <button class="btn btn-primary btn-lg rounded-circle shadow" id="back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

        <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- portal.js: tema & warna + back-to-top (tanpa search-input di halaman ini) -->
        <script src="assets/js/portal.js"></script>
    </body>
</html>
