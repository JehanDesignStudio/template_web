<?php
session_start();

// =============================
// KONEKSI DATABASE
// =============================
$connection_db = mysqli_connect('localhost', 'root', '', 'portal_cms');

if (!$connection_db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// =============================
// HELPER CEK QUERY
// =============================
function check($q, $db, $nama){
    if(!$q){
        die("Error $nama: " . mysqli_error($db));
    }
}

// =============================
// DATA USER LOGIN (sementara)
// =============================
$user_id = 1;

$stmt_user = mysqli_prepare($connection_db, "SELECT * FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);
$data_user_login = mysqli_fetch_assoc($result_user);

// =============================
// TOTAL BERITA (POSTS)
// =============================
$sql_berita = mysqli_query($connection_db, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status='published' THEN 1 ELSE 0 END) as terbit,
        SUM(CASE WHEN status='draft' THEN 1 ELSE 0 END) as draft
    FROM posts
");
check($sql_berita, $connection_db, "berita");
$data_berita = mysqli_fetch_assoc($sql_berita);

// =============================
// TOTAL KATEGORI
// =============================
$sql_kategori = mysqli_query($connection_db, "
    SELECT COUNT(*) as total FROM categories
");
check($sql_kategori, $connection_db, "kategori");
$data_kategori = mysqli_fetch_assoc($sql_kategori);

// =============================
// KOMENTAR
// =============================
$sql_komentar = mysqli_query($connection_db, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending
    FROM comments
");
check($sql_komentar, $connection_db, "komentar");
$data_komentar = mysqli_fetch_assoc($sql_komentar);

// =============================
// USER
// =============================
$sql_user = mysqli_query($connection_db, "
    SELECT COUNT(*) as total FROM users
");
check($sql_user, $connection_db, "users");
$data_user = mysqli_fetch_assoc($sql_user);

// =============================
// MEDIA
// =============================
$sql_media = mysqli_query($connection_db, "
    SELECT 
        COUNT(*) as total,
        SUM(size_bytes) as total_size
    FROM media
");
check($sql_media, $connection_db, "media");
$data_media = mysqli_fetch_assoc($sql_media);

$total_media_mb = $data_media['total_size'] 
    ? round($data_media['total_size'] / 1024 / 1024, 2) 
    : 0;

// =============================
// HALAMAN
// =============================
$sql_halaman = mysqli_query($connection_db, "
    SELECT COUNT(*) as total FROM pages
");
check($sql_halaman, $connection_db, "halaman");
$data_halaman = mysqli_fetch_assoc($sql_halaman);

// =============================
// ARTIKEL 7 HARI
// =============================
$sql_7hari = mysqli_query($connection_db, "
    SELECT COUNT(*) as total 
    FROM posts 
    WHERE created_at >= NOW() - INTERVAL 7 DAY
");
check($sql_7hari, $connection_db, "7 hari");
$data_7hari = mysqli_fetch_assoc($sql_7hari);

// =============================
// KOMENTAR PENDING
// =============================
$sql_pending = mysqli_query($connection_db, "
    SELECT COUNT(*) as total 
    FROM comments 
    WHERE status='pending'
");
check($sql_pending, $connection_db, "pending");
$data_pending = mysqli_fetch_assoc($sql_pending);

// =============================
// BERITA TERBARU
// =============================
$sql_recent = mysqli_query($connection_db, "
    SELECT 
        p.id,
        p.title,
        p.created_at,
        c.name as kategori
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
    LIMIT 5
");
check($sql_recent, $connection_db, "recent");
?>

<!DOCTYPE html>
<!--
  admin/index.php — Dashboard (ringkasan statistik, berita terbaru, aksi cepat).
  Halaman lain: berita, kategori, media, slider, halaman, profil, pengguna, komentar, pengaturan, seo, backup, log.
  Path asset selalu ../assets/ karena file berada di subfolder admin/.
  Interaksi: admin.js (tema terang/gelap, warna accent, sidebar drawer di layar kecil).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Charset, viewport, deskripsi, judul tab -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Admin Panel Web Portal" />
        <title>Admin Panel - Web Portal</title>
        <!-- Favicon + Bootstrap 5 + Icons + gaya panel (sidebar, topbar, .content-panel) -->
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- .admin-wrapper: flex row — sidebar kiri + kolom .admin-main -->
        <div class="admin-wrapper">
            <!-- #sidebarOverlay: layar gelap saat menu mobile terbuka; klik/tutup di admin.js -->
            <div class="admin-overlay" id="sidebarOverlay"></div>

            <!-- #adminSidebar: navigasi; di lg+ tetap terlihat, di bawah lg jadi drawer (.show) -->
            <aside class="admin-sidebar" id="adminSidebar">
                <div class="sidebar-brand d-flex align-items-center">
                    <i class="bi bi-gear-wide-connected me-2"></i>
                    Admin Panel
                </div>
                <!-- .nav-section = grup label; .nav-link.active = halaman yang sedang dibuka (di sini: Dashboard) -->
                <nav class="py-3 sidebar-nav">
                    <div class="nav-section">Menu Utama</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="berita.php">
                                <i class="bi bi-newspaper"></i> Berita
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="kategori.php">
                                <i class="bi bi-folder"></i> Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="media.php">
                                <i class="bi bi-images"></i> Media
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="slider.php">
                                <i class="bi bi-easel"></i> Slider
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="halaman.php">
                                <i class="bi bi-file-earmark-text"></i> Halaman
                            </a>
                        </li>
                    </ul>
                    <div class="nav-section mt-3">Pengaturan</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="profil.php">
                                <i class="bi bi-person-circle"></i> Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pengguna.php">
                                <i class="bi bi-people"></i> Pengguna
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="komentar.php">
                                <i class="bi bi-chat-dots"></i> Komentar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pengaturan.php">
                                <i class="bi bi-gear"></i> Pengaturan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="seo.php">
                                <i class="bi bi-signpost-2"></i> SEO
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="backup.php">
                                <i class="bi bi-cloud-arrow-down"></i> Backup
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="log.php">
                                <i class="bi bi-journal-text"></i> Log Aktivitas
                            </a>
                        </li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="../index.php">
                                <i class="bi bi-box-arrow-left"></i> Kembali ke Situs
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Area konten: topbar sticky + main scroll -->
            <div class="admin-main">
                <!-- #sidebarToggle hamburger; dropdown .color-option; #theme-toggle; menu user -->
                <header class="admin-topbar d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <button class="btn btn-link text-decoration-none d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <div class="d-flex align-items-center gap-3 ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-link text-decoration-none dropdown-toggle py-2 px-2" data-bs-toggle="dropdown" title="Color theme">
                                <i class="bi bi-palette-fill fs-5 text-primary"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item color-option" href="#" data-color="blue"><span class="color-dot blue"></span>Blue</a></li>
                                <li><a class="dropdown-item color-option" href="#" data-color="purple"><span class="color-dot purple"></span>Purple</a></li>
                                <li><a class="dropdown-item color-option" href="#" data-color="green"><span class="color-dot green"></span>Green</a></li>
                                <li><a class="dropdown-item color-option" href="#" data-color="teal"><span class="color-dot teal"></span>Teal</a></li>
                                <li><a class="dropdown-item color-option" href="#" data-color="red"><span class="color-dot red"></span>Red</a></li>
                                <li><a class="dropdown-item color-option" href="#" data-color="orange"><span class="color-dot orange"></span>Orange</a></li>
                            </ul>
                        </div>
                        <button class="btn btn-link text-decoration-none" id="theme-toggle" title="Dark mode"><i class="bi bi-moon-stars-fill fs-5" id="theme-icon"></i></button>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                                <span class="rounded-circle bg-primary d-inline-block me-2" style="width:32px;height:32px;line-height:32px;text-align:center;color:#fff;">A</span>
                                Admin
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profil.php"><i class="bi bi-person me-2"></i>Profil</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </header>

                <!-- Ringkasan dashboard: kartu statistik, tabel berita, widget aksi & info sistem -->
                <main class="admin-content">
                    <!-- Hero: sambutan + cuplikan tanggal (data statis; bisa diisi server nanti) -->
                    <div class="content-panel admin-dashboard-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-speedometer2"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Dashboard</h1>
                                    <p class="admin-page-hero__lead">Ringkasan konten, modul, dan aktivitas panel.</p>
                                </div>
                            </div>
                            <div class="admin-page-hero__aside">
                                <span class="badge rounded-pill bg-primary opacity-90 px-3 py-2 shadow-sm">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= date('l, d F Y') ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <p class="admin-dashboard-section-title mb-0">Metrik utama</p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-primary shadow-sm">
                                <div class="admin-stat-card__body">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="min-w-0">
                                            <div class="admin-stat-card__label">Total berita</div>
                                            <div class="admin-stat-card__value">
                                                <?= $data_berita['total'] ?>
                                            </div>
                                            <div class="admin-stat-card__meta">
                                                <?= $data_berita['terbit'] ?> terbit · <?= $data_berita['draft'] ?> draft
                                            </div>
                                            <div class="admin-stat-card__trend text-success"><i class="bi bi-graph-up-arrow"></i> +8% vs minggu lalu</div>
                                        </div>
                                        <div class="admin-stat-card__icon bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-newspaper"></i>
                                        </div>
                                    </div>
                                    <div class="admin-stat-spark" aria-hidden="true">
                                        <span style="height:35%"></span><span style="height:55%"></span><span style="height:42%"></span><span style="height:70%"></span><span style="height:48%"></span><span style="height:88%"></span><span style="height:62%"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-success shadow-sm">
                                <div class="admin-stat-card__body">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="min-w-0">
                                            <div class="admin-stat-card__label">Kategori</div>
                                            <div class="admin-stat-card__value"> <?= $data_kategori['total'] ?></div>
                                            <div class="admin-stat-card__meta">3 tingkat hierarki</div>
                                            <div class="admin-stat-card__trend text-success"><i class="bi bi-plus-lg"></i> 2 baru bulan ini</div>
                                        </div>
                                        <div class="admin-stat-card__icon bg-success bg-opacity-10 text-success">
                                            <i class="bi bi-folder"></i>
                                        </div>
                                    </div>
                                    <div class="admin-stat-spark" aria-hidden="true">
                                        <span style="height:50%"></span><span style="height:65%"></span><span style="height:45%"></span><span style="height:72%"></span><span style="height:58%"></span><span style="height:80%"></span><span style="height:68%"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-warning shadow-sm">
                                <div class="admin-stat-card__body">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="min-w-0">
                                            <div class="admin-stat-card__label">Komentar</div>
                                            <div class="admin-stat-card__value"> <?=$data_komentar['total'] ?>
                                            </div>
                                            <div class="admin-stat-card__meta">24 menunggu moderasi</div>
                                            <div class="admin-stat-card__trend text-danger"><i class="bi bi-hourglass-split"></i> +6 antrean</div>
                                        </div>
                                        <div class="admin-stat-card__icon bg-warning bg-opacity-10 text-warning">
                                            <i class="bi bi-chat-dots"></i>
                                        </div>
                                    </div>
                                    <div class="admin-stat-spark" aria-hidden="true">
                                        <span style="height: 60%"></span><span style="height: 45%"></span><span style="height: 52%"></span><span style="height: 38%"></span><span style="height: 72%"></span><span style="height: 55%"></span><span style="height: 48%"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-info shadow-sm">
                                <div class="admin-stat-card__body">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="min-w-0">
                                            <div class="admin-stat-card__label">Pengguna panel</div>
                                            <div class="admin-stat-card__value"><?= $data_user['total'] ?? 0 ?></div>
                                            <div class="admin-stat-card__meta"><?= $data_user['aktif'] ?? 0 ?> aktif · <?= $data_user['editor'] ?? 0 ?> editor</div>
                                            <div class="admin-stat-card__trend text-muted"><i class="bi bi-dash-lg"></i> stabil</div>
                                        </div>
                                        <div class="admin-stat-card__icon bg-info bg-opacity-10 text-info">
                                            <i class="bi bi-people"></i>
                                        </div>
                                    </div>
                                    <div class="admin-stat-spark" aria-hidden="true">
                                        <span style="height: 70%"></span><span style="height: 70%"></span><span style="height: 68%"></span><span style="height: 72%"></span><span style="height: 69%"></span><span style="height: 71%"></span><span style="height: 70%"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="admin-dashboard-section-title mb-0">Konten &amp; aset</p>
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-purple shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;background:rgba(111,66,193,0.12);color:#6f42c1;">
                                            <i class="bi bi-images"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">Media</div>
                                    </div>
                                    <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                        <?= $data_media['total'] ?? 0 ?>
                                    </div>

                                    <div class="admin-stat-card__meta mb-0">
                                        file · <?= $total_media_mb ?> MB
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-teal shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon bg-opacity-10 text-teal mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;background:rgba(32,201,151,0.15);color:#20c997;">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">Halaman</div>
                                    </div>
                                    <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                        <?= $data_halaman['total'] ?? 0 ?>
                                    </div>
                                    <div class="admin-stat-card__meta mb-0">
                                        Total halaman
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-primary shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon bg-primary bg-opacity-10 text-primary mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;">
                                            <i class="bi bi-easel"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">Slider</div>
                                    </div>
                                        <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                            <?= $data_slider['total'] ?? 0 ?>
                                        </div>
                                        <div class="admin-stat-card__meta mb-0">
                                            Total slider
                                        </div>
                                    <div class="admin-stat-card__meta mb-0">4 aktif di beranda</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-danger shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon bg-danger bg-opacity-10 text-danger mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;">
                                            <i class="bi bi-file-earmark-richtext"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">Draft</div>
                                    </div>
                                    <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                        <?= $data_draft['total'] ?? 0 ?>
                                    </div>
                                    <div class="admin-stat-card__meta mb-0">
                                        artikel belum terbit
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-info shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon bg-info bg-opacity-10 text-info mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;">
                                            <i class="bi bi-eye"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">Kunjungan*</div>
                                    </div>
                                    <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                        -
                                    </div>
                                    <div class="admin-stat-card__meta mb-0">
                                        belum tersedia
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="admin-stat-card admin-stat-card--accent admin-stat-card--accent-success shadow-sm">
                                <div class="admin-stat-card__body py-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="admin-stat-card__icon bg-success bg-opacity-10 text-success mb-0" style="width:2.25rem;height:2.25rem;font-size:1.1rem;">
                                            <i class="bi bi-calendar-week"></i>
                                        </div>
                                        <div class="admin-stat-card__label mb-0">7 hari</div>
                                    </div>
                                    <div class="admin-stat-card__value" style="font-size:1.35rem;">
                                        <?= $data_7hari['total'] ?? 0 ?>
                                    </div>
                                    <div class="admin-stat-card__meta mb-0">
                                        artikel terbit
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="admin-dashboard-section-title mb-0">Sistem &amp; aktivitas</p>
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="admin-stat-card shadow-sm border-0">
                                <div class="admin-stat-card__body py-3 d-flex align-items-center gap-3">
                                    <div class="admin-stat-card__icon bg-secondary bg-opacity-10 text-secondary mb-0">
                                        <i class="bi bi-journal-text"></i>
                                    </div>
                                    <div>
                                        <div class="admin-stat-card__label mb-0">Log 24 jam</div>
                                        <div class="admin-stat-card__value" style="font-size:1.25rem;">
                                            <?= $data_log['total'] ?? 0 ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="admin-stat-card shadow-sm border-0">
                                <div class="admin-stat-card__body py-3 d-flex align-items-center gap-3">
                                    <div class="admin-stat-card__icon bg-secondary bg-opacity-10 text-secondary mb-0">
                                        <i class="bi bi-cloud-arrow-down"></i>
                                    </div>
                                    <div>
                                        <div class="admin-stat-card__label mb-0">Backup</div>
                                        <div class="admin-stat-card__value text-body" style="font-size:1rem;">
                                            -
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="admin-stat-card shadow-sm border-0">
                                <div class="admin-stat-card__body py-3 d-flex align-items-center gap-3">
                                    <div class="admin-stat-card__icon bg-secondary bg-opacity-10 text-secondary mb-0">
                                        <i class="bi bi-signpost-2"></i>
                                    </div>
                                    <div>
                                        <div class="admin-stat-card__label mb-0">SEO</div>
                                        <div class="admin-stat-card__value" style="font-size:1.25rem;">OK</div>
                                        <div class="admin-stat-card__meta mb-0">meta dasar terisi</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="admin-stat-card shadow-sm border-0">
                                <div class="admin-stat-card__body py-3 d-flex align-items-center gap-3">
                                    <div class="admin-stat-card__icon bg-secondary bg-opacity-10 text-secondary mb-0">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <div>
                                        <div class="admin-stat-card__label mb-0">Moderasi</div>
                                        <div class="admin-stat-card__value" style="font-size:1.25rem;"><?= $data_moderasi['total'] ?? 0 ?></div>
                                        <div class="admin-stat-card__meta mb-0">komentar antrean</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="small text-muted mb-3"><i class="bi bi-info-circle"></i> Angka bertanda * contoh UI; sambungkan ke query database / analytics di backend.</p>

                    <!-- Recent & Quick Actions -->
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Berita Terbaru</h5>
                                    <a href="berita.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Judul</th>
                                                <th>Kategori</th>
                                                <th>Tanggal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php if(mysqli_num_rows($sql_recent) > 0): ?>
                                            <?php while($row = mysqli_fetch_assoc($sql_recent)): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($row['title']) ?></td>

                                                    <td>
                                                        <span class="badge bg-primary">
                                                            <?= htmlspecialchars($row['kategori'] ?? 'Tanpa kategori') ?>
                                                        </span>
                                                    </td>

                                                    <td class="text-muted small">
                                                        <?= date('d M Y', strtotime($row['created_at'])) ?>
                                                    </td>

                                                    <td>
                                                        <a href="edit_berita.php?id=<?= $row['id'] ?>" 
                                                        class="btn btn-sm btn-outline-secondary">
                                                        Edit
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">
                                                    Belum ada data berita
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Aksi Cepat</h5></div>
                                <div class="card-body">
                                    <a href="berita.php" class="btn btn-primary w-100 mb-2"><i class="bi bi-plus-circle me-2"></i>Tambah Berita</a>
                                    <a href="kategori.php" class="btn btn-outline-secondary w-100 mb-2"><i class="bi bi-folder-plus me-2"></i>Tambah Kategori</a>
                                    <a href="media.php" class="btn btn-outline-secondary w-100 mb-2"><i class="bi bi-upload me-2"></i>Unggah Media</a>
                                </div>
                            </div>
                            <div class="card shadow-sm content-panel mt-4">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Info Sistem</h5></div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between"><span>Versi</span><span>1.0</span></li>
                                    <li class="list-group-item d-flex justify-content-between"><span>PHP</span><span>7.4+</span></li>
                                    <li class="list-group-item d-flex justify-content-between"><span>Bootstrap</span><span>5.3.8</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Bundle Bootstrap (modal, dropdown); admin.js = tema, warna, burger sidebar + overlay -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
