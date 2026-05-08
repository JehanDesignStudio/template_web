<!DOCTYPE html>
<!--
  index.php — Halaman beranda (landing) Web Portal
  Struktur: navbar → breaking news → carousel → hero → fitur → testimoni → preview blog + sidebar → footer.
  data-bs-theme / data-color-theme pada <html>: diatur portal.js (mode terang/gelap + warna accent).
  ID penting untuk JS: theme-toggle, theme-icon, search-input, search-results, live-datetime, back-to-top, .share-buttons
  Asset: assets/css/portal.css | assets/js/portal.js | Bootstrap 5 + Icons
-->
<html lang="en" data-bs-theme="light">
    <head>
        <!-- Head: meta, title, CSS, favicon -->
        <meta charset="utf-8" />
        <!-- viewport: agar tampilan responsif di mobile, tanpa shrink-to-fit (tidak diperlukan di Bootstrap 5) -->
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Web Portal</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Urutan penting: Bootstrap CSS harus diload sebelum Bootstrap Icons -->
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <!-- Gaya kustom situs (tema warna, dark mode, ticker, kartu, dll.) — lihat komentar di portal.css -->
        <link href="assets/css/portal.css" rel="stylesheet" />
    </head>
    <!-- End Head -->
    <!-- Body: wrapper utama seluruh konten halaman -->
    <body class="d-flex flex-column h-100">
        <!-- Main: area konten utama (navbar + sections) -->
        <main class="flex-shrink-0">
            <!-- Navbar: menu navigasi utama (navbar-expand-lg = kolaps di mobile) -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top portal-site-navbar">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                        <span class="portal-navbar-brand-icon rounded-2 d-inline-flex align-items-center justify-content-center" aria-hidden="true"><i class="bi bi-globe2"></i></span>
                        Web Portal
                    </a>
                    <!-- data-bs-toggle & data-bs-target: atribut Bootstrap 5 untuk collapse/expand menu di mobile -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php">Contact</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="pricing.php">Pricing</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="faq.php">FAQ</a>
                            </li>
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
                        <!-- Bagian kanan navbar: Color theme, Mode toggle, Search -->
                        <div class="d-flex align-items-center gap-2">
                            <!-- Dropdown pilihan warna tema (blue, purple, green, dll) -->
                            <div class="dropdown">
                                <button class="btn btn-link nav-link py-2 px-2 text-white dropdown-toggle" id="color-theme-dropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Color theme">
                                    <i class="bi bi-palette-fill fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" id="color-theme-menu">
                                    <li><a class="dropdown-item color-option" href="#" data-color="blue"><span class="color-dot blue"></span>Blue</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="purple"><span class="color-dot purple"></span>Purple</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="green"><span class="color-dot green"></span>Green</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="teal"><span class="color-dot teal"></span>Teal</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="red"><span class="color-dot red"></span>Red</a></li>
                                    <li><a class="dropdown-item color-option" href="#" data-color="orange"><span class="color-dot orange"></span>Orange</a></li>
                                </ul>
                            </div>
                            <!-- Tombol toggle light/dark mode, id="theme-toggle" dipakai di JavaScript -->
                            <button class="btn btn-link nav-link py-2 px-2 text-white" id="theme-toggle" type="button" aria-label="Toggle dark mode" title="Toggle dark mode">
                                <i class="bi bi-moon-stars-fill fs-5" id="theme-icon"></i>
                            </button>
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
             

            <!-- Breaking News Ticker: berita terbaru/urgent -->
            <div class="breaking-news">
                <div class="container-fluid">
                    <div class="ticker-wrap d-flex align-items-center">
                        <span class="ticker-label"><i class="bi bi-lightning-charge-fill me-1"></i> Breaking</span>
                        <div class="ticker-content flex-grow-1">
                            <a href="#!">Presiden Resmikan Proyek Infrastruktur Baru di Ibukota</a>
                            <span class="text-white-50 mx-2">|</span>
                            <a href="#!">Timnas Indonesia Raih Kemenangan di Kualifikasi Piala Dunia</a>
                            <span class="text-white-50 mx-2">|</span>
                            <a href="#!">Harga Bahan Pokok Turun, Ekonomi Membaik</a>
                            <span class="text-white-50 mx-2">|</span>
                            <a href="#!">Teknologi AI Ubah Dunia Pendidikan di 2025</a>
                        </div>
                        <!-- #live-datetime: isi tanggal/jam diperbarui setiap detik oleh portal.js -->
                        <span class="ticker-datetime ms-2 px-2 border-start border-white border-opacity-50 d-none d-sm-inline">
                            <i class="bi bi-clock me-1"></i><span id="live-datetime">--</span>
                        </span>
                    </div>
                </div>
            </div>
            <!-- End Breaking News Ticker -->

            <!-- Carousel: slider gambar/ banner di bagian atas -->
            <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img src="assets/images/1200x400.png" class="d-block w-100" alt="..." loading="eager">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>First slide label</h5>
                      <p>Some representative placeholder content for the first slide.</p>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <img src="assets/images/1200x400.png" class="d-block w-100" alt="..." loading="lazy">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>Second slide label</h5>
                      <p>Some representative placeholder content for the second slide.</p>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <img src="assets/images/1200x400.png" class="d-block w-100" alt="..." loading="lazy">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>Third slide label</h5>
                      <p>Some representative placeholder content for the third slide.</p>
                    </div>
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            <!-- End Carousel -->

            <!-- Header: hero section dengan judul dan CTA buttons (ikut dark mode) -->
            <header class="bg-dark py-5 hero-section">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start">
                                <h1 class="display-5 fw-bolder text-white mb-2">A Bootstrap 5 template for modern businesses</h1>
                                <p class="lead fw-normal text-white-50 mb-4">Quickly design and customize responsive mobile-first sites with Bootstrap, the world’s most popular front-end open source toolkit!</p>
                                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xl-start">
                                    <a class="btn btn-primary btn-lg px-4 me-sm-3" href="#features">Jelajahi Berita</a>
                                    <a class="btn btn-outline-light btn-lg px-4" href="contact.php">Hubungi Kami</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-xxl-6 d-none d-xl-block text-center"><img class="img-fluid rounded-3 my-5" src="assets/images/600x400.png" alt="..." loading="lazy" /></div>
                    </div>
                </div>
            </header>
            <!-- End Header -->

            <!-- Features Section: tampilan fitur dengan ikon dan deskripsi -->
            <section class="py-5" id="features">
                <div class="container px-5 my-5">
                    <div class="row gx-5">
                        <div class="col-lg-4 mb-5 mb-lg-0"><h2 class="fw-bolder mb-0">A better way to start building.</h2></div>
                        <div class="col-lg-8">
                            <div class="row gx-5 row-cols-1 row-cols-md-2">
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-collection"></i></div>
                                    <h2 class="h5">Featured title</h2>
                                    <p class="mb-0">Paragraph of text beneath the heading to explain the heading. Here is just a bit more text.</p>
                                </div>
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-building"></i></div>
                                    <h2 class="h5">Featured title</h2>
                                    <p class="mb-0">Paragraph of text beneath the heading to explain the heading. Here is just a bit more text.</p>
                                </div>
                                <div class="col mb-5 mb-md-0 h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-toggles2"></i></div>
                                    <h2 class="h5">Featured title</h2>
                                    <p class="mb-0">Paragraph of text beneath the heading to explain the heading. Here is just a bit more text.</p>
                                </div>
                                <div class="col h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-toggles2"></i></div>
                                    <h2 class="h5">Featured title</h2>
                                    <p class="mb-0">Paragraph of text beneath the heading to explain the heading. Here is just a bit more text.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Features Section -->

            <!-- Testimonial Section: kutipan testimonial dari pelanggan -->
            <div class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10 col-xl-7">
                            <div class="text-center">
                                <div class="fs-4 mb-4 fst-italic">"Working with Start Bootstrap templates has saved me tons of development time when building new projects! Starting with a Bootstrap template just makes things easier!"</div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <img class="rounded-circle me-3" src="assets/images/40x40.png" alt="..." loading="lazy" />
                                    <div class="fw-bold">
                                        Tom Ato
                                        <span class="fw-bold text-primary mx-1">/</span>
                                        CEO, Pomodoro
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Testimonial Section -->

            <!-- Blog Preview Section: preview card berita/artikel terbaru -->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <!-- Trending Topics: tag populer berita -->
                    <div class="mb-4">
                        <span class="text-muted small me-2">Trending:</span>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Ekonomi</a>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Olahraga</a>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Teknologi</a>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Politik</a>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Kesehatan</a>
                        <a href="#!" class="badge bg-primary bg-opacity-25 text-primary text-decoration-none me-1 mb-1">Pendidikan</a>
                    </div>
                    <div class="row gx-5 justify-content-center mb-5">
                        <div class="col-lg-8 col-xl-6">
                            <div class="text-center">
                                <h2 class="fw-bolder">Berita Terkini</h2>
                                <p class="lead fw-normal text-muted mb-0">Berita terbaru dan terpercaya dari berbagai kategori.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row gx-5">
                        <!-- Main Content: kartu berita -->
                        <div class="col-lg-8">
                            <div class="row gx-4">
                        <div class="col-md-6 mb-5">
                            <div class="card h-100 shadow border-0 widget-card">
                                <div class="position-relative overflow-hidden">
                                    <div class="skeleton position-absolute top-0 start-0 w-100" style="height: 200px; opacity: 0.5;" data-skeleton></div>
                                    <img class="card-img-top" src="assets/images/600x350.png" alt="..." loading="lazy" onload="var p=this.parentNode; var s=p.querySelector('[data-skeleton]'); if(s)s.remove()" />
                                </div>
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">Blog post title</h5></a>
                                    <p class="card-text mb-0">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="share-buttons mb-2" data-url="https://example.com/blog-post.php" data-title="Blog post title">
                                        <small class="text-muted me-1">Bagikan:</small>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-fb" title="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-twitter" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-wa" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary share-copy" title="Salin link"><i class="bi bi-link-45deg"></i></button>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="assets/images/40x40.png" alt="..." loading="lazy" />
                                            <div class="small">
                                                <div class="fw-bold">Kelly Rowan</div>
                                                <div class="text-muted">March 12, 2023 &middot; <span class="read-mins">6</span> min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-5">
                            <div class="card h-100 shadow border-0 widget-card">
                                <img class="card-img-top" src="assets/images/600x350.png" alt="..." loading="lazy" />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">Media</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">Another blog post title</h5></a>
                                    <p class="card-text mb-0">This text is a bit longer to illustrate the adaptive height of each card. Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="share-buttons mb-2" data-url="https://example.com/blog-post.php" data-title="Another blog post title">
                                        <small class="text-muted me-1">Bagikan:</small>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-fb" title="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-twitter" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-wa" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary share-copy" title="Salin link"><i class="bi bi-link-45deg"></i></button>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="assets/images/40x40.png" alt="..." loading="lazy" />
                                            <div class="small">
                                                <div class="fw-bold">Josiah Barclay</div>
                                                <div class="text-muted">March 23, 2023 &middot; <span class="read-mins">4</span> min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-5">
                            <div class="card h-100 shadow border-0 widget-card">
                                <img class="card-img-top" src="assets/images/600x350.png" alt="..." loading="lazy" />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">The last blog post title is a little bit longer than the others</h5></a>
                                    <p class="card-text mb-0">Some more quick example text to build on the card title and make up the bulk of the card's content.</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="share-buttons mb-2" data-url="https://example.com/blog-post.php" data-title="The last blog post title">
                                        <small class="text-muted me-1">Bagikan:</small>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-fb" title="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-twitter" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary share-wa" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary share-copy" title="Salin link"><i class="bi bi-link-45deg"></i></button>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="assets/images/40x40.png" alt="..." loading="lazy" />
                                            <div class="small">
                                                <div class="fw-bold">Evelyn Martinez</div>
                                                <div class="text-muted">April 2, 2023 &middot; <span class="read-mins">10</span> min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>
                        <!-- Sidebar Widgets -->
                        <div class="col-lg-4">
                            <!-- Widget: Berita Populer -->
                            <div class="card shadow border-0 mb-4 widget-card">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0"><i class="bi bi-fire me-1"></i> Berita Populer</h6>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex align-items-center py-2">
                                        <span class="badge bg-primary rounded-pill me-2">1</span>
                                        <a href="#!" class="text-decoration-none text-dark small">Pemerintah Luncurkan Program Baru untuk UMKM</a>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center py-2">
                                        <span class="badge bg-secondary rounded-pill me-2">2</span>
                                        <a href="#!" class="text-decoration-none text-dark small">Inflasi Turun, Daya Beli Masyarakat Meningkat</a>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center py-2">
                                        <span class="badge bg-secondary rounded-pill me-2">3</span>
                                        <a href="#!" class="text-decoration-none text-dark small">Startup Lokal Raup Pendanaan Seri B</a>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center py-2">
                                        <span class="badge bg-secondary rounded-pill me-2">4</span>
                                        <a href="#!" class="text-decoration-none text-dark small">Pendidikan Digital Jadi Prioritas 2025</a>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center py-2">
                                        <span class="badge bg-secondary rounded-pill me-2">5</span>
                                        <a href="#!" class="text-decoration-none text-dark small">Cuaca Ekstrem Melanda Beberapa Daerah</a>
                                    </li>
                                </ul>
                            </div>
                            <!-- Widget: Kategori -->
                            <div class="card shadow border-0 mb-4 widget-card">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="bi bi-folder2-open me-1"></i> Kategori</h6>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <a href="#!" class="text-decoration-none">Ekonomi</a>
                                        <span class="badge bg-primary rounded-pill">12</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <a href="#!" class="text-decoration-none">Olahraga</a>
                                        <span class="badge bg-primary rounded-pill">8</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <a href="#!" class="text-decoration-none">Teknologi</a>
                                        <span class="badge bg-primary rounded-pill">15</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <a href="#!" class="text-decoration-none">Politik</a>
                                        <span class="badge bg-primary rounded-pill">6</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <a href="#!" class="text-decoration-none">Kesehatan</a>
                                        <span class="badge bg-primary rounded-pill">9</span>
                                    </li>
                                </ul>
                            </div>
                            <!-- Widget: Ikuti Kami -->
                            <div class="card shadow border-0 mb-4 widget-card">
                                <div class="card-body text-center py-4">
                                    <h6 class="mb-3"><i class="bi bi-share me-1"></i> Ikuti Kami</h6>
                                    <a href="#!" class="btn btn-outline-primary btn-sm me-1" title="Facebook"><i class="bi bi-facebook"></i></a>
                                    <a href="#!" class="btn btn-outline-danger btn-sm me-1" title="Instagram"><i class="bi bi-instagram"></i></a>
                                    <a href="#!" class="btn btn-outline-info btn-sm me-1" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#!" class="btn btn-outline-success btn-sm" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Call to Action: widget newsletter signup -->
                    <aside class="bg-primary bg-gradient rounded-3 p-4 p-sm-5 mt-5">
                        <div class="d-flex align-items-center justify-content-between flex-column flex-xl-row text-center text-xl-start">
                            <div class="mb-4 mb-xl-0">
                                <div class="fs-3 fw-bold text-white"><i class="bi bi-envelope-heart me-2"></i> Dapatkan Berita Terkini</div>
                                <div class="text-white-50">Daftar newsletter untuk update berita terbaru langsung ke email Anda.</div>
                            </div>
                            <div class="ms-xl-4">
                                <div class="input-group mb-2">
                                    <input class="form-control" type="email" placeholder="Alamat email Anda..." aria-label="Email" aria-describedby="button-newsletter" />
                                    <button class="btn btn-outline-light" id="button-newsletter" type="button">Daftar</button>
                                </div>
                                <div class="small text-white-50">Data Anda aman dan tidak akan dibagikan ke pihak lain.</div>
                            </div>
                        </div>
                    </aside>
                    <!-- End Call to Action -->
                </div>
            </section>
            <!-- End Blog Preview Section -->
        </main>
        <!-- End Main -->

        <!-- Footer: bagian bawah halaman (copyright, links) -->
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

        <!-- Back to top button -->
        <button class="btn btn-primary btn-lg rounded-circle shadow" id="back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
        <!-- End Back to top -->

        <!-- JS: bundle Bootstrap (dropdown, collapse, carousel, modal, …) -->
        <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- portal.js: tema, warna, pencarian cepat, share, jam live, estimasi baca, tombol kembali ke atas -->
        <script src="assets/js/portal.js"></script>
    </body>
    <!-- End Body -->
</html>
