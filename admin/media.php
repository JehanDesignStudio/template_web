<?php
include '../config/connetion_db.php';

/* =========================
   UPLOAD FILE
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['files'])) {

    $upload_dir = "../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    foreach ($_FILES['files']['tmp_name'] as $key => $tmp_name) {

        $original_name = $_FILES['files']['name'][$key];
        $size = $_FILES['files']['size'][$key];
        $type = $_FILES['files']['type'][$key];

        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $new_name = uniqid() . "." . $ext;

        $target = $upload_dir . $new_name;

        if (move_uploaded_file($tmp_name, $target)) {

            $public_url = "uploads/" . $new_name;
            $alt = $_POST['alt'] ?? '';

            $stmt = mysqli_prepare($koneksi, "
                INSERT INTO media
                (stored_path, public_url, original_name, mime_type, size_bytes, alt_text, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");

            mysqli_stmt_bind_param($stmt, "ssssis",
                $target,
                $public_url,
                $original_name,
                $type,
                $size,
                $alt
            );

            mysqli_stmt_execute($stmt);
        }
    }

    header("Location: media.php");
    exit;
}

/* =========================
   DELETE
========================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $get = mysqli_query($koneksi, "SELECT * FROM media WHERE id='$id'");
    $data = mysqli_fetch_assoc($get);

    if ($data && file_exists($data['stored_path'])) {
        unlink($data['stored_path']);
    }

    mysqli_query($koneksi, "DELETE FROM media WHERE id='$id'");
    header("Location: media.php");
    exit;
}

/* =========================
   READ DATA
========================= */
$data_media = mysqli_query($koneksi, "
    SELECT * FROM media 
    WHERE deleted_at IS NULL 
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<!--
  admin/media.php — Perpustakaan file (gambar, PDF, dll.).
  Kelas .admin-upload-zone & .admin-media-grid didefinisikan di admin.css; thumbnail contoh memakai layanan eksternal (ganti path lokal jika offline).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Meta & stylesheet panel; semua link ke ../assets/ -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Media library - Admin Panel" />
        <title>Media - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Layout admin: wrapper → sidebar + .admin-main -->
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
                        <li class="nav-item"><a class="nav-link active" href="media.php"><i class="bi bi-images"></i> Media</a></li>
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
                        <li class="nav-item"><a class="nav-link" href="log.php"><i class="bi bi-journal-text"></i> Log Aktivitas</a></li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-warning" href="../index.php"><i class="bi bi-box-arrow-left"></i> Kembali ke Situs</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="admin-main">
                <!-- Topbar standar (sama semua halaman admin) -->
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
                    <!-- Judul + toggle tampilan (ikon grid/list — UI saja, tanpa JS) -->
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-images"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Media</h1>
                                    <p class="admin-page-hero__lead">Unggah gambar dan file; salin URL untuk dipakai di berita atau slider.</p>
                                </div>
                            </div>
                            <div class="admin-page-hero__aside">
                                <div class="btn-group shadow-sm">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" title="Tampilan grid"><i class="bi bi-grid-3x3-gap"></i></button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" title="Daftar"><i class="bi bi-list-ul"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form multipart: enctype wajib untuk upload file ke server -->
                    <div class="card shadow-sm content-panel mb-4">
                        <div class="card-header bg-transparent"><h5 class="mb-0">Unggah file</h5></div>
                        <div class="card-body">
                            <form action="#" method="post" enctype="multipart/form-data" class="admin-form-section">
                                <div class="admin-upload-zone mb-3">
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary d-block mb-2"></i>
                                    <p class="mb-2">Seret file ke sini atau pilih dari perangkat.</p>
                                    <input type="file" class="form-control form-control-sm mx-auto" style="max-width:320px" name="files[]" multiple accept="image/*,.pdf" />
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label" for="alt">Teks alternatif (alt)</label>
                                        <input type="text" class="form-control form-control-sm" id="alt" name="alt" placeholder="Deskripsi singkat gambar" />
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Unggah</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Grid pratinjau: .admin-media-thumb untuk rasio & tombol hapus -->
                    <div class="card shadow-sm content-panel">
                        <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="mb-0">Perpustakaan</h5>
                            <input type="search" class="form-control form-control-sm" style="max-width:200px" placeholder="Cari nama file..." />
                        </div>
                        <div class="card-body">
                            <div class="admin-media-grid">
                                <div class="admin-media-thumb">
                                    <div class="admin-media-grid">

                                    <?php while($row = mysqli_fetch_assoc($data_media)) { ?>

                                        <div class="admin-media-thumb">
                                            <img src="../<?= $row['public_url']; ?>" alt="<?= $row['alt_text']; ?>">

                                            <a href="?hapus=<?= $row['id']; ?>" 
                                            onclick="return confirm('Hapus file?')" 
                                            class="btn btn-dark btn-remove">&times;</a>
                                        </div>

                                    <?php } ?>

                                    </div>
                                    <button type="button" class="btn btn-dark btn-remove" aria-label="Hapus">&times;</button>
                                </div>
                            </div>
                            <p class="text-muted small mt-3 mb-0">Klik pratinjau untuk menyalin URL (implementasi backend nanti).</p>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Dependensi UI panel -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
