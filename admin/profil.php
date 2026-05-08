<?php
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'portal_cms';

    $connection_db = mysqli_connect($hostname, $username, $password, $database);

    $sql_read = "SELECT * FROM users WHERE id = 1";
    $sql_edit = mysqli_query($connection_db, "SELECT * FROM users WHERE id = 1");
    $data_edit = mysqli_fetch_assoc($sql_edit);

    if (!empty($_POST['id_update'])) {
        $id = $_POST['id_update'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $biografi = $_POST['biografi'];

        $sql_update = "UPDATE users SET name='$name', email='$email', phone='$phone', biografi='$biografi' WHERE id='1'";

        mysqli_query($connection_db, $sql_update);
        header("Location: profil.php");
    }
?>    

<!DOCTYPE html>
<!--
  admin/profil.php — Akun pengguna yang sedang login (data diri, foto, ubah kata sandi).
  action="#" placeholder; hubungkan ke API/PHP saat integrasi (bisa petakan ke tabel users).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Profil - Admin Panel" />
        <title>Profil - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <div class="admin-wrapper">
            <div class="admin-overlay" id="sidebarOverlay"></div>

            <aside class="admin-sidebar" id="adminSidebar">
                <div class="sidebar-brand d-flex align-items-center">
                    <i class="bi bi-gear-wide-connected me-2"></i>
                    Admin Panel
                </div>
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
                        <li class="nav-item"><a class="nav-link active" href="profil.php"><i class="bi bi-person-circle"></i> Profil</a></li>
                        <li class="nav-item"><a class="nav-link" href="pengguna.php"><i class="bi bi-people"></i> Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link" href="komentar.php"><i class="bi bi-chat-dots"></i> Komentar</a></li>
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-person-circle"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Profil</h1>
                                    <p class="admin-page-hero__lead">Perbarui tampilan nama, kontak, dan kata sandi akun Anda. Peran akun hanya dapat diubah oleh administrator.</p>
                                </div>
                            </div>
                            <div class="admin-page-hero__aside">
                                <span class="badge bg-primary bg-opacity-75 rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-shield-check me-1"></i>Administrator</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 align-items-start">
                        <div class="col-lg-4">
                            <div class="card shadow-sm content-panel admin-form-section h-100">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Foto profil</h5></div>
                                <div class="card-body text-center">
                                    <div class="admin-profile-avatar mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width:120px;height:120px;font-size:2.5rem;">
                                        A
                                    </div>
                                    <p class="text-muted small mb-3">PNG atau JPG, disarankan persegi, maks. 2&nbsp;MB (unggah diproses di server).</p>
                                    <input type="file" class="form-control form-control-sm" name="avatar" accept="image/jpeg,image/png,image/webp" />
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <form action="" method="post" class="admin-form-section">
                                <div class="card shadow-sm content-panel mb-4">
                                    <div class="card-header bg-transparent section-title mb-0">Data diri</div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="pfnama">Nama tampilan</label>
                                                <input type="text" class="form-control" id="pfnama" name="name" value="<?php echo $data_edit['name']; ?>" autocomplete="name" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pfemail">Email</label>
                                                <input type="email" class="form-control" id="pfemail" name="email" value="<?php echo $data_edit['email']; ?>" autocomplete="email" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pftelp">Telepon (opsional)</label>
                                                <input type="tel" class="form-control" id="pftelp" name="phone" value="<?php echo $data_edit['phone']; ?>" placeholder="+62 …" autocomplete="tel" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pfrole">Peran</label>
                                                <input type="text" class="form-control" id="pfrole" name="role" value="<?php echo $data_edit['role']; ?>" readonly disabled />
                                                <div class="form-text">Hubungi admin lain untuk mengubah peran.</div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="pfbio">Bio singkat (opsional)</label>
                                                <textarea class="form-control" id="pfbio" name="biografi" rows="2" maxlength="500" placeholder="Satu atau dua kalimat untuk ditampilkan di laporan internal."><?php echo $data_edit['biografi']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card shadow-sm content-panel mb-4">
                                    <div class="card-header bg-transparent section-title mb-0">Ubah kata sandi</div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label class="form-label" for="pfpasslama">Kata sandi saat ini</label>
                                                <input type="password" class="form-control" id="pfpasslama" name="current_password" autocomplete="current-password" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pfpassbaru">Kata sandi baru</label>
                                                <input type="password" class="form-control" id="pfpassbaru" name="new_password" autocomplete="new-password" />
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pfpassulang">Ulangi kata sandi baru</label>
                                                <input type="password" class="form-control" id="pfpassulang" name="new_password_confirmation" autocomplete="new-password" />
                                            </div>
                                        </div>
                                        <p class="text-muted small mt-3 mb-0">Kosongkan ketiga field kata sandi jika tidak ingin mengganti.</p>
                                    </div>
                                </div>

                                <input type="hidden" name="id_update" value="<?php echo $data_edit['id']; ?>" />

                                <button type="submit" name="update_profile" class="btn btn-primary">Simpan perubahan</button>
                                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            </form>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
