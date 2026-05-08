<!DOCTYPE html>
<!--
  blog-post.php — Artikel tunggal: <article>, komentar, share (.share-buttons)
  portal.js menambahkan badge "min read" jika struktur article + header cocok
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
    <body class="d-flex flex-column">
        <main class="flex-shrink-0">
            <!-- Navbar — Blog Post (submenu Blog) -->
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
                                <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Blog</a>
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
                        <li class="breadcrumb-item"><a href="blog-home.php">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Welcome to Blog Post!</li>
                    </ol>
                </div>
            </nav>
            <!-- End Breadcrumb -->

            <header class="page-hero py-4 position-relative">
                <div class="page-hero-dots"><span></span><span></span><span></span><span></span></div>
                <div class="container px-5 position-relative">
                    <div class="text-center">
                        <p class="section-badge mb-2" style="color:rgba(255,255,255,0.9);"><i class="bi bi-journal-text"></i> Blog</p>
                        <h1 class="fw-bolder display-6 mb-2">Detail Artikel</h1>
                        <p class="lead mb-0 opacity-90">Baca artikel lengkap di bawah.</p>
                    </div>
                </div>
            </header>

            <!-- Blog Post Content -->
            <section class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5">
                        <div class="col-lg-3">
                            <div class="d-flex align-items-center mt-lg-5 mb-4">
                                <img class="img-fluid rounded-circle" src="assets/images/50x50.png" alt="..." />
                                <div class="ms-3">
                                    <div class="fw-bold">Valerie Luna</div>
                                    <div class="text-muted">News, Business</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <!-- Post content-->
                            <article>
                                <!-- Post header-->
                                <header class="mb-4">
                                    <h1 class="fw-bolder mb-1" style="font-size:1.5rem;">Selamat Datang di Artikel!</h1>
                                    <!-- Post meta content-->
                                    <div class="text-muted fst-italic mb-2">January 1, 2023</div>
                                    <!-- Post categories-->
                                    <a class="badge bg-secondary text-decoration-none link-light" href="#!">Web Design</a>
                                    <a class="badge bg-secondary text-decoration-none link-light" href="#!">Freebies</a>
                                    <!-- Share buttons -->
                                    <div class="share-buttons mt-3" data-title="Welcome to Blog Post!">
                                        <small class="text-muted me-2">Bagikan:</small>
                                        <a href="#" class="btn btn-sm btn-outline-primary share-fb" title="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-primary share-twitter" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-primary share-wa" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-primary share-copy" title="Salin link"><i class="bi bi-link-45deg"></i></button>
                                    </div>
                                </header>
                                <figure class="mb-4 post-figure"><img class="img-fluid" src="assets/images/900x400.png" alt="..." loading="lazy" /></figure>
                                <!-- Post content-->
                                <section class="mb-5">
                                    <p class="fs-5 mb-4">Science is an enterprise that should be cherished as an activity of the free human mind. Because it transforms who we are, how we live, and it gives us an understanding of our place in the universe.</p>
                                    <p class="fs-5 mb-4">The universe is large and old, and the ingredients for life as we know it are everywhere, so there's no reason to think that Earth would be unique in that regard. Whether of not the life became intelligent is a different question, and we'll see if we find that.</p>
                                    <p class="fs-5 mb-4">If you get asteroids about a kilometer in size, those are large enough and carry enough energy into our system to disrupt transportation, communication, the food chains, and that can be a really bad day on Earth.</p>
                                    <h2 class="fw-bolder mb-4 mt-5">I have odd cosmic thoughts every day</h2>
                                    <p class="fs-5 mb-4">For me, the most fascinating interface is Twitter. I have odd cosmic thoughts every day and I realized I could hold them to myself or share them with people who might be interested.</p>
                                    <p class="fs-5 mb-4">Venus has a runaway greenhouse effect. I kind of want to know what happened there because we're twirling knobs here on Earth without knowing the consequences of it. Mars once had running water. It's bone dry today. Something bad happened there as well.</p>
                                </section>
                            </article>
                            <!-- Comments section-->
                            <section>
                                <div class="card comment-card bg-light shadow-sm">
                                    <div class="card-body">
                                        <!-- Comment form-->
                                        <form class="mb-4"><textarea class="form-control rounded-3" rows="3" placeholder="Bergabung dalam diskusi dan tinggalkan komentar!"></textarea></form>
                                        <!-- Comment with nested comments-->
                                        <div class="d-flex mb-4">
                                            <!-- Parent comment-->
                                            <div class="flex-shrink-0"><img class="rounded-circle" src="assets/images/50x50.png" alt="..." loading="lazy" /></div>
                                            <div class="ms-3">
                                                <div class="fw-bold">Commenter Name</div>
                                                If you're going to lead a space frontier, it has to be government; it'll never be private enterprise. Because the space frontier is dangerous, and it's expensive, and it has unquantified risks.
                                                <!-- Child comment 1-->
                                                <div class="d-flex mt-4">
                                                    <div class="flex-shrink-0"><img class="rounded-circle" src="assets/images/50x50.png" alt="..." loading="lazy" /></div>
                                                    <div class="ms-3">
                                                        <div class="fw-bold">Commenter Name</div>
                                                        And under those conditions, you cannot establish a capital-market evaluation of that enterprise. You can't get investors.
                                                    </div>
                                                </div>
                                                <!-- Child comment 2-->
                                                <div class="d-flex mt-4">
                                                    <div class="flex-shrink-0"><img class="rounded-circle" src="assets/images/50x50.png" alt="..." loading="lazy" /></div>
                                                    <div class="ms-3">
                                                        <div class="fw-bold">Commenter Name</div>
                                                        When you put money directly to a problem, it makes a good headline.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Single comment-->
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img class="rounded-circle" src="assets/images/50x50.png" alt="..." loading="lazy" /></div>
                                            <div class="ms-3">
                                                <div class="fw-bold">Commenter Name</div>
                                                When I look at the universe and all the ways the universe wants to kill us, I find it hard to reconcile that with statements of beneficence.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Blog Post Content -->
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
        <!-- portal.js: share, estimasi baca artikel, tema, pencarian -->
        <script src="assets/js/portal.js"></script>
    </body>
    <!-- End Body -->
</html>
