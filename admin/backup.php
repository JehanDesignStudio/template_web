<!DOCTYPE html>
<!--
  admin/backup.php — Antarmuka cadangan DB & folder upload.
  Tombol Generate hanya contoh UI; implementasi nyata memerlukan endpoint aman (otorisasi admin + path file di luar web root jika perlu).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Resource halaman admin -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Backup - Admin Panel" />
        <title>Backup - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Panel layout -->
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
                        <li class="nav-item"><a class="nav-link active" href="backup.php"><i class="bi bi-cloud-arrow-down"></i> Backup</a></li>
                        <li class="nav-item"><a class="nav-link" href="log.php"><i class="bi bi-journal-text"></i> Log Aktivitas</a></li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-warning" href="../index.php"><i class="bi bi-box-arrow-left"></i> Kembali ke Situs</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="admin-main">
                <!-- Topbar standar panel -->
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-cloud-arrow-down"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Backup</h1>
                                    <p class="admin-page-hero__lead">Buat cadangan database dan folder unggahan. Tombol di bawah adalah mockup; hubungkan ke skrip PHP/cron di server.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tiga kartu: aksi SQL, aksi ZIP media, opsi jadwal retensi -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm content-panel h-100">
                                <div class="card-body text-center py-4">
                                    <i class="bi bi-database fs-1 text-primary d-block mb-3"></i>
                                    <h5 class="card-title">Backup database</h5>
                                    <p class="card-text small text-muted">Dump SQL (MySQL/MariaDB) termasuk struktur dan data.</p>
                                    <button type="button" class="btn btn-primary"><i class="bi bi-download me-1"></i>Generate .sql</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm content-panel h-100">
                                <div class="card-body text-center py-4">
                                    <i class="bi bi-folder-symlink fs-1 text-success d-block mb-3"></i>
                                    <h5 class="card-title">Backup berkas media</h5>
                                    <p class="card-text small text-muted">Arsip ZIP folder uploads (besar — jalankan di server).</p>
                                    <button type="button" class="btn btn-success"><i class="bi bi-file-zip me-1"></i>Generate ZIP</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow-sm content-panel h-100 admin-form-section">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Jadwal (opsional)</h5></div>
                                <div class="card-body">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="bauto" />
                                        <label class="form-check-label" for="bauto">Cadangan otomatis harian</label>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="bjam">Jam eksekusi</label>
                                        <input type="time" class="form-control" id="bjam" value="02:00" />
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label" for="bret">Retensi (hari)</label>
                                        <input type="number" class="form-control" id="bret" value="14" min="1" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel arsip: checkbox untuk bulk delete (logika belum diimplementasi) -->
                    <div class="card shadow-sm content-panel">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Riwayat cadangan</h5>
                            <button type="button" class="btn btn-sm btn-outline-danger">Hapus yang dipilih</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40px"><input type="checkbox" class="form-check-input" title="Pilih semua" /></th>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Ukuran</th>
                                        <th>Oleh</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><input type="checkbox" class="form-check-input" /></td>
                                        <td class="text-muted small">30 Mar 2026, 02:01</td>
                                        <td><span class="badge bg-primary">Database</span></td>
                                        <td>2,4 MB</td>
                                        <td>sistem</td>
                                        <td><a href="#" class="btn btn-sm btn-outline-primary">Unduh</a></td>
                                    </tr>
                                    <tr>
                                        <td><input type="checkbox" class="form-check-input" /></td>
                                        <td class="text-muted small">29 Mar 2026, 02:00</td>
                                        <td><span class="badge bg-success">Media ZIP</span></td>
                                        <td>156 MB</td>
                                        <td>admin</td>
                                        <td><a href="#" class="btn btn-sm btn-outline-primary">Unduh</a></td>
                                    </tr>
                                    <tr>
                                        <td><input type="checkbox" class="form-check-input" /></td>
                                        <td class="text-muted small">28 Mar 2026, 02:00</td>
                                        <td><span class="badge bg-primary">Database</span></td>
                                        <td>2,3 MB</td>
                                        <td>sistem</td>
                                        <td><a href="#" class="btn btn-sm btn-outline-primary">Unduh</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Bootstrap + admin.js -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
