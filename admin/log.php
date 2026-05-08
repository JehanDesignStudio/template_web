<!DOCTYPE html>
<!--
  admin/log.php — Audit trail aktivitas di panel (siapa melakukan apa dan kapan).
  Data contoh statis; di produksi isi dari tabel logs dengan paginasi & filter server-side.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Head admin -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Log aktivitas - Admin Panel" />
        <title>Log Aktivitas - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Kerangka admin -->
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
                        <li class="nav-item"><a class="nav-link" href="komentar.php"><i class="bi bi-chat-dots"></i> Komentar</a></li>
                        <li class="nav-item"><a class="nav-link" href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a></li>
                        <li class="nav-item"><a class="nav-link" href="seo.php"><i class="bi bi-signpost-2"></i> SEO</a></li>
                        <li class="nav-item"><a class="nav-link" href="backup.php"><i class="bi bi-cloud-arrow-down"></i> Backup</a></li>
                        <li class="nav-item"><a class="nav-link active" href="log.php"><i class="bi bi-journal-text"></i> Log Aktivitas</a></li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-warning" href="../index.php"><i class="bi bi-box-arrow-left"></i> Kembali ke Situs</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="admin-main">
                <!-- Topbar panel -->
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
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-journal-text"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Log aktivitas</h1>
                                    <p class="admin-page-hero__lead">Riwayat tindakan di panel (login, simpan konten, pengaturan) untuk audit dan troubleshooting.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter rentang tanggal, pengguna, jenis aksi; tombol ekspor CSV placeholder -->
                    <div class="card shadow-sm content-panel mb-4">
                        <div class="card-body py-3 admin-form-section">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Dari tanggal</label>
                                    <input type="date" class="form-control form-control-sm" value="2026-03-01" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Sampai</label>
                                    <input type="date" class="form-control form-control-sm" value="2026-03-30" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Pengguna</label>
                                    <select class="form-select form-select-sm">
                                        <option>Semua</option>
                                        <option>admin</option>
                                        <option>budi@portal.test</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Aksi</label>
                                    <select class="form-select form-select-sm">
                                        <option>Semua</option>
                                        <option>login</option>
                                        <option>create</option>
                                        <option>update</option>
                                        <option>delete</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="button" class="btn btn-primary btn-sm me-1">Terapkan filter</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm">Ekspor CSV</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hasil log: kolom waktu, user, IP, tipe aksi, detail teks -->
                    <div class="card shadow-sm content-panel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Pengguna</th>
                                        <th>IP</th>
                                        <th>Aksi</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-nowrap text-muted">30 Mar 2026, 09:12:44</td>
                                        <td>admin</td>
                                        <td class="text-muted">127.0.0.1</td>
                                        <td><span class="badge bg-success">update</span></td>
                                        <td>Pengaturan situs disimpan (nama, email)</td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap text-muted">30 Mar 2026, 08:55:02</td>
                                        <td>budi@portal.test</td>
                                        <td class="text-muted">192.168.1.10</td>
                                        <td><span class="badge bg-primary">create</span></td>
                                        <td>Berita baru: “Workshop kampus” (draft)</td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap text-muted">29 Mar 2026, 22:01:18</td>
                                        <td>admin</td>
                                        <td class="text-muted">127.0.0.1</td>
                                        <td><span class="badge bg-danger">delete</span></td>
                                        <td>Media #482 dihapus</td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap text-muted">29 Mar 2026, 14:30:00</td>
                                        <td>admin</td>
                                        <td class="text-muted">127.0.0.1</td>
                                        <td><span class="badge bg-secondary">login</span></td>
                                        <td>Login berhasil</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Skrip global panel -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
