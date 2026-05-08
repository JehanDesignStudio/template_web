<?php
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'portal_cms';

    $connection_db = mysqli_connect($hostname, $username, $password, $database);

    $sql_read = "SELECT * FROM settings";
    $query_read = mysqli_query($connection_db, $sql_read);

    $data_settings = [];
    while ($row = mysqli_fetch_assoc($query_read)) {
        $data_settings[$row['setting_key']] = $row['setting_value'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data_settings = [
            'seo_og_site_name' => $_POST['seo_og_site_name'] ?? '',
            'tagline' => $_POST['tagline'] ?? '',
            'canonical_url' => $_POST['canonical_url'] ?? '',
            'logo_url' => $_POST['logo_url'] ?? '',
            'contact_email' => $_POST['contact_email'] ?? '',
            'contact_phone' => $_POST['contact_phone'] ?? '',
            'address' => $_POST['address'] ?? '',
            'timezone' => $_POST['timezone'] ?? '',
            'comments_enabled' => isset($_POST['comments_enabled']) ? '1' : '0',
            'comments_moderate' => isset($_POST['comments_moderate']) ? '1' : '0',
            'guest_comments' => $_POST['guest_comments'] ?? '0',
            'maintenance' => isset($_POST['maintenance']) ? '1' : '0',
            'maintenance_message' => $_POST['maintenance_message'] ?? ''
        ];  

    foreach ($data_settings as $key => $value) {
        
        $key = mysqli_real_escape_string($connection_db, $key);
        $value = mysqli_real_escape_string($connection_db, $value);

        $sql = "INSERT INTO settings (setting_key, setting_value)
                VALUES ('$key', '$value')
                ON DUPLICATE KEY UPDATE setting_value='$value'"; 
        
        mysqli_query($connection_db, $sql);
        }
        echo "<script>alert('Pengaturan berhasil disimpan!'); window.location.href='pengaturan.php';</script>";
    }

?>

<!DOCTYPE html>
<!--
  admin/pengaturan.php — Konfigurasi global situs publik & perilaku CMS.
  Satu <form> membungkus beberapa kartu: identitas, kontak, komentar, pemeliharaan (sering disimpan sebagai key-value di DB).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Resource head admin -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Pengaturan - Admin Panel" />
        <title>Pengaturan - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Struktur halaman admin generik -->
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
                        <li class="nav-item"><a class="nav-link active" href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a></li>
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
                <!-- Topbar -->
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-gear"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Pengaturan situs</h1>
                                    <p class="admin-page-hero__lead">Identitas publik, kontak, perilaku komentar, dan mode pemeliharaan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Satu form kirim semua panel; .admin-form-section memakai gaya label di admin.css -->
                    <form action="#" method="post" class="admin-form-section">
                        <div class="row g-4">
                            <!-- Baris 1: identitas situs | kontak & zona waktu -->
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent section-title mb-0">Identitas</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="snama">Nama situs</label>
                                            <input type="text" class="form-control" id="snama" name="seo_og_site_name" value="<?php echo ($data_settings['seo_og_site_name'] ?? ''); ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="stag">Tagline</label>
                                            <input type="text" class="form-control" id="stag" name="tagline" placeholder="Slogan singkat" value="<?php echo ($data_settings['tagline'] ?? ''); ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="surl">URL kanonis</label>
                                            <input type="url" class="form-control" id="surl" name="canonical_url" placeholder="https://..." value="<?php echo ($data_settings['canonical_url'] ?? ''); ?>" />
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="slogo">URL logo</label>
                                            <input type="url" class="form-control" id="slogo" name="logo_url" value="<?php echo ($data_settings['logo_url'] ?? ''); ?>" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent section-title mb-0">Kontak & wilayah</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="semail">Email publik</label>
                                            <input type="email" class="form-control" id="semail" name="contact_email" value="<?php echo ($data_settings['contact_email'] ?? ''); ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="stelp">Telepon / WhatsApp</label>
                                            <input type="text" class="form-control" id="stelp" name="contact_phone" value="<?php echo ($data_settings['contact_phone'] ?? ''); ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="stz">Zona waktu</label>
                                            <select class="form-select" id="stz" name="timezone">
                                                <option value="Asia/Jakarta" <?php echo ($data_settings['timezone'] ?? 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : ''; ?>>Asia/Jakarta (WIB)</option>
                                                <option value="Asia/Makassar" <?php echo ($data_settings['timezone'] ?? 'Asia/Jakarta') === 'Asia/Makassar' ? 'selected' : ''; ?>>Asia/Makassar (WITA)</option>
                                                <option value="Asia/Jayapura" <?php echo ($data_settings['timezone'] ?? 'Asia/Jakarta') === 'Asia/Jayapura' ? 'selected' : ''; ?>>Asia/Jayapura (WIT)</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="salmt">Alamat kantor (opsional)</label>
                                            <textarea class="form-control" id="salmt" name="address" rows="2"><?php echo ($data_settings['address'] ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Baris 2: switch komentar | kartu pemeliharaan (border-warning untuk penekanan) -->
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent section-title mb-0">Komentar</div>
                                    <div class="card-body">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="scmnt" name="comments_enabled" <?php echo ($data_settings['comments_enabled'] ?? 1) ? 'checked' : ''; ?> />
                                            <label class="form-check-label" for="scmnt">Izinkan komentar pada artikel</label>
                                        </div>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="smmod" name="comments_moderate" <?php echo ($data_settings['comments_moderate'] ?? 1) ? 'checked' : ''; ?> />
                                            <label class="form-check-label" for="smmod">Wajib moderasi sebelum tampil</label>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="sguest">Izinkan komentar tanpa login</label>
                                            <select class="form-select" id="sguest" name="guest_comments">
                                                <option value="1" <?php echo ($data_settings['guest_comments'] ?? 0) === 1 ? 'selected' : ''; ?> >Ya (dengan CAPTCHA nanti)</option>
                                                <option value="0" <?php echo ($data_settings['guest_comments'] ?? 0) === 0 ? 'selected' : ''; ?>>Tidak, hanya pengguna terdaftar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <!-- Mode maintenance: pengunjung umum melihat pesan; admin tetap login -->
                                <div class="card shadow-sm content-panel h-100 border-warning">
                                    <div class="card-header bg-transparent section-title mb-0">Pemeliharaan</div>
                                    <div class="card-body">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="smaint" name="maintenance" <?php echo ($data_settings['maintenance'] ?? 0) ? 'checked' : ''; ?> />
                                            <label class="form-check-label" for="smaint">Mode pemeliharaan (situs publik menampilkan pesan)</label>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="smmsg">Pesan pemeliharaan</label>
                                            <textarea class="form-control" id="smmsg" name="maintenance_message" rows="3" placeholder="Kami sedang memperbarui sistem..."><?php echo ($data_settings['maintenance_message'] ?? ''); ?></textarea>
                                        </div>
                                        <p class="text-muted small mb-0">Akun admin tetap bisa mengakses panel saat mode ini aktif.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Aksi form: submit ke endpoint penyimpanan konfigurasi -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan pengaturan</button>
                            <button type="reset" class="btn btn-outline-secondary">Kembalikan isian</button>
                        </div>
                    </form>
                </main>
            </div>
        </div>

        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- admin.js memuat state tema dari localStorage -->
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
