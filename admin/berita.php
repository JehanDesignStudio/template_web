<?php
$connection_db = mysqli_connect("localhost", "root", "", "portal_cms");

if (!$connection_db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$data_edit = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = mysqli_prepare($connection_db, "SELECT * FROM posts WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
}

if (isset($_POST['tambah_berita'])) {

    $title = mysqli_real_escape_string($connection_db, $_POST['title']);
    $slug  = mysqli_real_escape_string($connection_db, $_POST['slug']);
    $category_id = $_POST['category_id'] ?: "NULL";
    $author_id = 1; // sementara (bisa dari session nanti)
    $excerpt = mysqli_real_escape_string($connection_db, $_POST['excerpt']);
    $body = mysqli_real_escape_string($connection_db, $_POST['body']);
    $image = $_POST['image'];
    $status = $_POST['status'];
    $is_featured_home = isset($_POST['is_featured_home']) ? 1 : 0;
    $published_at = $_POST['published_at'];

    $sql = "INSERT INTO posts
    (category_id, author_id, title, slug, excerpt, body, image, status, is_featured_home, published_at, created_at, updated_at)
    VALUES
    ($category_id, '$author_id', '$title', '$slug', '$excerpt', '$body', '$image', '$status', '$is_featured_home', '$published_at', NOW(), NOW())";

    mysqli_query($connection_db, $sql);

    header("Location: berita.php");
    exit;
}

if (isset($_POST['update_berita'])) {

    $id = $_POST['id_update'];

    $title = mysqli_real_escape_string($connection_db, $_POST['title']);
    $slug  = mysqli_real_escape_string($connection_db, $_POST['slug']);
    $category_id = $_POST['category_id'] ?: "NULL";
    $excerpt = mysqli_real_escape_string($connection_db, $_POST['excerpt']);
    $body = mysqli_real_escape_string($connection_db, $_POST['body']);
    $image = $_POST['image'];
    $status = $_POST['status'];
    $is_featured_home = isset($_POST['is_featured_home']) ? 1 : 0;
    $published_at = $_POST['published_at'];

    $sql = "UPDATE posts SET
        category_id=$category_id,
        title='$title',
        slug='$slug',
        excerpt='$excerpt',
        body='$body',
        image='$image',
        status='$status',
        is_featured_home='$is_featured_home',
        published_at='$published_at',
        updated_at=NOW()
        WHERE id='$id'";

    mysqli_query($connection_db, $sql);

    header("Location: berita.php");
    exit;
}
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($connection_db, "UPDATE posts SET deleted_at=NOW() WHERE id='$id'");

    header("Location: berita.php");
    exit;
}

$sql_read = mysqli_query($connection_db, "SELECT * FROM posts WHERE deleted_at IS NULL ORDER BY id DESC");

?>

<!DOCTYPE html>
<!--
  admin/berita.php — Modul berita/artikel.
  Isi: form CRUD (judul, slug, kategori, ringkasan, konten, tanggal terbit, status, gambar) + tabel daftar contoh.
  Form action="#" adalah placeholder; sambungkan ke backend (PHP/API) saat integrasi database.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Charset, viewport, meta description, judul unik halaman -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Kelola berita - Admin Panel" />
        <title>Berita - Admin Panel</title>
        <!-- Favicon, Bootstrap, Icons, admin.css — path relatif naik satu folder ke assets/ -->
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Struktur layout panel; lihat komentar panjang di admin/index.php -->
        <div class="admin-wrapper">
            <!-- Overlay + sidebar: perilaku sama seperti index.php (admin.js) -->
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
                        <li class="nav-item"><a class="nav-link active" href="berita.php"><i class="bi bi-newspaper"></i> Berita</a></li>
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
                        <li class="nav-item"><a class="nav-link" href="log.php"><i class="bi bi-journal-text"></i> Log Aktivitas</a></li>
                    </ul>
                    <hr class="my-3 border-secondary" />
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-warning" href="../index.php"><i class="bi bi-box-arrow-left"></i> Kembali ke Situs</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="admin-main">
                <!-- Topbar global panel (tema, user) — identik di semua halaman admin -->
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
                    <!-- Header halaman: ikon + judul + teks bantu -->
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-newspaper"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Berita</h1>
                                    <p class="admin-page-hero__lead">Tambah, ubah, dan kelola artikel untuk situs publik.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom kiri: form entri; kanan: tabel + kolom pencarian (contoh UI saja) -->
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-5">
                            <div class="card shadow-sm content-panel admin-form-section">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Form berita</h5></div>
                                <div class="card-body">
                                    <form action="" method="post">
                                    <?php if(isset($data_edit)) { ?>
                                        <input type="hidden" name="id_update" value="<?= $data_edit['id']; ?>">
                                    <?php } ?>
                                        <div class="mb-3">
                                            <label class="form-label" for="judul">Judul</label>
                                            <input type="text" class="form-control" id="judul" name="title" placeholder="Judul artikel" value="<?= $data_edit['title'] ?? ''; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="slug">Slug URL</label>
                                            <input type="text" class="form-control" id="slug" name="slug" placeholder="contoh-artikel" value="<?= isset($data_edit['slug']) ? $data_edit['slug'] : ''; ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="category">Category</label>
                                            <select class="form-select" id="category" name="category_id">
                                                <option value="">— Pilih —</option>
                                                <option value="1" <?= isset($data_edit['category_id']) && $data_edit['category_id'] == 1 ? 'selected' : ''; ?>>Teknologi</option>
                                                <option value="2" <?= isset($data_edit['category_id']) && $data_edit['category_id'] == 2 ? 'selected' : ''; ?>>Politik</option>
                                                <option value="3" <?= isset($data_edit['category_id']) && $data_edit['category_id'] == 3 ? 'selected' : ''; ?>>Olahraga</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="ringkas">Ringkasan</label>
                                            <textarea class="form-control" id="ringkas" name="excerpt"  rows="2" placeholder="Cuplikan untuk daftar"><?= isset($data_edit['excerpt']) ? $data_edit['excerpt'] : ''; ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="konten">Konten</label>
                                            <textarea class="form-control" id="konten" name="body" rows="6" placeholder="Isi lengkap (nantinya bisa diganti editor WYSIWYG)"><?= isset($data_edit['body']) ? $data_edit['body'] : ''; ?></textarea>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="tgl">Tanggal terbit</label>
                                                <input type="datetime-local" class="form-control" name="published_at" value="<?= isset($data_edit['published_at']) ? date('Y-m-d\TH:i', strtotime($data_edit['published_at'])): ''; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="status">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option value="draft" <?= isset($data_edit['status']) && $data_edit['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                                    <option value="published" <?= isset($data_edit['status']) && $data_edit['status'] == 'published' ? 'selected' : ''; ?>>Terbit</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="gambar">URL gambar utama</label>
                                            <input type="url" class="form-control" name="image" value="<?= $data_edit['image'] ?? ''; ?>">
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="is_featured_home" <?= isset($data_edit['is_featured_home']) && $data_edit['is_featured_home']==1 ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="utama">Tampilkan di beranda</label>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" name="<?= isset($data_edit) ? 'update_berita' : 'tambah_berita'; ?>" class="btn btn-primary"><?= isset($data_edit) ? 'Update' : 'Simpan'; ?></button>
                                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <h5 class="mb-0">Daftar berita</h5>
                                    <div class="input-group input-group-sm" style="max-width:220px">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="search" class="form-control" placeholder="Cari judul..." aria-label="Cari" />
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tbody>
                                            <?php while($data = mysqli_fetch_assoc($sql_read)) { ?>
                                            <tr>
                                                <td><?= $data['title']; ?></td>
                                                <td><?= $data['category_id']; ?></td>
                                                <td>
                                                    <?php if($data['status']=='published'){ ?>
                                                        <span class="badge bg-success">Terbit</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-warning text-dark">Draft</span>
                                                    <?php } ?>
                                                </td>
                                                <td><?= $data['published_at']; ?></td>
                                                <td>
                                                    <a href="?id=<?= $data['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                    <a href="?hapus=<?= $data['id']; ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-outline-danger">Hapus</a>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            </tbody>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- Script wajib panel; tanpa admin.js sidebar & tema tidak jalan -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
