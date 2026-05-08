<!DOCTYPE html>
<!--
  admin/komentar.php — Moderasi komentar publik pada posting berita.
  Panel filter (status, artikel, teks) mensimulasikan query backend; tombol Setujui/Tolak per baris.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Judul & stylesheet admin -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Komentar - Admin Panel" />
        <title>Komentar - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- admin-wrapper, overlay, sidebar: pola umum folder admin/ -->
        <div class="admin-wrapper">
            <div class="admin-overlay" id="sidebarOverlay"></div>

            <aside class="admin-sidebar" id="adminSidebar">
                <div class="sidebar-brand d-flex align-items-center">
                    <i class="bi bi-gear-wide-connected me-2"></i>
                    Admin Panel
                </div>
                <!-- Daftar menu: tepat satu .nav-link.active menandai halaman ini -->
                <nav class="py-3 sidebar-nav">
                    <div class="nav-section">Menu Utama</div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="berita.php"><i class="bi bi-newspaper"></i> Berita</a></li>
                        <li class="nav-item"><a class="nav-link" href="kategori.php"><i class="bi bi-folder"></i> Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="media.php"><i class="bi bi-images"></i> Media</a></li>
                        <li class="nav-item"><a class="nav-link" href="slider.php"><i class="bi bi-easel"></i> Slider</a></li>
                        <li class="nav-item"><a class="nav-link" href="halaman.php"><i class="bi bi-file-earmark-text"></i> Halaman</a></li>
                    </ul>
                    <div class="nav-section mt-3">Pengaturan</div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="profil.php"><i class="bi bi-person-circle"></i> Profil</a></li>
                        <li class="nav-item"><a class="nav-link" href="pengguna.php"><i class="bi bi-people"></i> Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link active" href="komentar.php"><i class="bi bi-chat-dots"></i> Komentar</a></li>
                        <li class="nav-item"><a class="nav-link" href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a></li>
                        <li class="nav-item"><a class="nav-link" href="seo.php"><i class="bi bi-signpost-2"></i> SEO</a></li>
                        <li class="nav-item"><a class="nav-link" href="backup.php"><i class="bi bi-cloud-arrow-down"></i> Backup</a></li>
                        <li class="nav-item"><a class="nav-link" href="log.php"><i class="bi bi-journal-text"></i> Log Aktivitas</a></li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-warning" href="../index.php"><i class="bi bi-box-arrow-left"></i> Kembali ke Situs</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="admin-main">
                <!-- Topbar: sama di semua halaman; id #theme-toggle dll. dipakai admin.js -->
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

                <main class="admin-content">
                    <!-- Header modul -->
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-chat-dots"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Komentar</h1>
                                    <p class="admin-page-hero__lead">Setujui, tolak, atau tandai spam untuk komentar pada artikel.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Toolbar filter: nanti di-bind ke parameter GET/POST -->
                    <div class="card shadow-sm content-panel mb-4">
                        <div class="card-body py-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Status</label>
                                    <select class="form-select form-select-sm">
                                        <option>Menunggu moderasi</option>
                                        <option>Disetujui</option>
                                        <option>Ditolak</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Artikel</label>
                                    <select class="form-select form-select-sm">
                                        <option>Semua</option>
                                        <option>Teknologi AI...</option>
                                        <option>Infrastruktur...</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small mb-1">Cari</label>
                                    <input type="search" class="form-control form-control-sm" placeholder="Nama atau isi..." />
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-primary btn-sm w-100">Terapkan</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar komentar dengan badge status -->
                    <div class="card shadow-sm content-panel">
                        <div class="card-header bg-transparent"><h5 class="mb-0">Antrian moderasi</h5></div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Pengunjung</th>
                                        <th>Artikel</th>
                                        <th>Isi</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <strong>Rina</strong><br />
                                            <span class="text-muted small">rina@email.test</span>
                                        </td>
                                        <td class="small">Teknologi AI dan Pendidikan</td>
                                        <td class="small">Artikel sangat informatif, terima kasih.</td>
                                        <td class="text-muted small">30 Mar 10:02</td>
                                        <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                                        <td class="text-nowrap">
                                            <button type="button" class="btn btn-sm btn-success">Setujui</button>
                                            <button type="button" class="btn btn-sm btn-outline-danger">Tolak</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Guest</strong><br />
                                            <span class="text-muted small">103.x.x.x</span>
                                        </td>
                                        <td class="small">Infrastruktur Nasional</td>
                                        <td class="small">Link iklan...</td>
                                        <td class="text-muted small">29 Mar 18:41</td>
                                        <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                                        <td class="text-nowrap">
                                            <button type="button" class="btn btn-sm btn-outline-secondary">Spam</button>
                                            <button type="button" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Andi</strong><br />
                                            <span class="text-muted small">andi@email.test</span>
                                        </td>
                                        <td class="small">Olahraga: kualifikasi</td>
                                        <td class="small">Semangat timnas!</td>
                                        <td class="text-muted small">28 Mar 09:15</td>
                                        <td><span class="badge bg-success">Disetujui</span></td>
                                        <td class="text-nowrap">
                                            <button type="button" class="btn btn-sm btn-outline-danger">Cabut</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- JS: Bootstrap + admin.js (sidebar & tema) -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
