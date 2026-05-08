<?php
include '../config/connetion_db.php';

$pesan = "";
$data_edit = null;

/* =========================
   INSERT
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $slug = $_POST['slug'];
    $meta = $_POST['meta_description'];
    $body = $_POST['body'];
    $menu = isset($_POST['show_in_menu']) ? 1 : 0;

    if ($title == "" || $slug == "") {
        $pesan = "Judul & slug wajib diisi!";
    } else {

        $stmt = mysqli_prepare($koneksi, "
            INSERT INTO pages
            (title, slug, meta_description, body, show_in_menu, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ");

        mysqli_stmt_bind_param($stmt, "ssssi",
            $title,
            $slug,
            $meta,
            $body,
            $menu
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: halaman.php");
            exit;
        } else {
            $pesan = "Gagal simpan!";
        }
    }
}

/* =========================
   DELETE
========================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM pages WHERE id='$id'");
    header("Location: halaman.php");
    exit;
}

/* =========================
   READ DATA
========================= */
$data_pages = mysqli_query($koneksi, "
    SELECT * FROM pages
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<!--
  admin/halaman.php — Konten halaman statis (CMS page): Tentang, Kebijakan, landing kustom.
  Biasanya slug dipetakan ke rute publik; checkbox "menu" mengontrol apakah link muncul di navbar situs.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Head standar admin -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Halaman statis - Admin Panel" />
        <title>Halaman - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Wrapper panel admin -->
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
                        <li class="nav-item"><a class="nav-link active" href="halaman.php"><i class="bi bi-file-earmark-text"></i> Halaman</a></li>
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
                <!-- Topbar global -->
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Halaman</h1>
                                    <p class="admin-page-hero__lead">Halaman statis dengan URL kustom (Tentang Kami, Kebijakan Privasi, Kontak kantor, dll.).</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form editor kiri; daftar halaman & link pratinjau kanan -->
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-5">
                            <div class="card shadow-sm content-panel admin-form-section">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Form halaman</h5></div>
                                <div class="card-body">
                                    <form action="#" method="post">
                                        <div class="mb-3">
                                            <label class="form-label" for="hjdl">Judul halaman</label>
                                            <input type="text" class="form-control" id="hjdl" name="title" value="<?= $data_edit ? $data_edit['title'] : '' ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="hslug">Slug</label>
                                            <input type="text" class="form-control" id="hslug" name="slug" value="<?= $data_edit ? $data_edit['slug'] : '' ?>" placeholder="tentang-kami" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="hmeta">Meta deskripsi (SEO)</label>
                                            <textarea class="form-control" id="hmeta" name="meta_description" rows="2"><?= $data_edit ? $data_edit['meta_description'] : '' ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="hkonten">Konten HTML/teks</label>
                                            <textarea class="form-control" id="hkonten" name="body" rows="10" placeholder="Isi halaman..."><?= $data_edit ? $data_edit['body'] : '' ?></textarea>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="hmenu" name="show_in_menu" <?= $data_edit && $data_edit['show_in_menu'] ? 'checked' : '' ?> />
                                            <label class="form-check-label" for="hmenu">Tampilkan di menu navigasi</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <!-- Tabel ringkas; tombol Lihat contoh ke about.php di root template -->
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Halaman yang ada</h5></div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Judul</th>
                                                <th>Slug</th>
                                                <th>Menu</th>
                                                <th>Diperbarui</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php while($row = mysqli_fetch_assoc($data_pages)) { ?>
                                        <tr>
                                            <td><?= $row['title']; ?></td>

                                            <td>
                                                <code class="small"><?= $row['slug']; ?></code>
                                            </td>

                                            <td>
                                                <?= $row['show_in_menu'] ? 
                                                    '<i class="bi bi-check-circle text-success"></i>' : 
                                                    '<i class="bi bi-x-circle text-muted"></i>'; ?>
                                            </td>

                                            <td class="text-muted small">
                                                <?= date('d M Y', strtotime($row['updated_at'])); ?>
                                            </td>

                                            <td class="text-nowrap">
                                                <a href="?hapus=<?= $row['id']; ?>"
                                                onclick="return confirm('Hapus data?')"
                                                class="btn btn-sm btn-outline-danger">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- admin.js: jangan dihapus agar sidebar mobile & toggle tema berfungsi -->
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
