<?php
include '../config/connetion_db.php';

$pesan = "";
$data_edit = null;

/* =========================
   AMBIL DATA EDIT
========================= */
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM categories WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
}

/* =========================
   INSERT & UPDATE
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_kategori = $_POST['nama_kategori'];
    $slug = $_POST['slug'];
    $deskripsi = $_POST['deskripsi'];
    $urutan = $_POST['urutan_tampil'];
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;

    if ($nama_kategori == "" || $slug == "") {
        $pesan = "Nama & slug wajib diisi!";
    } else {

        if (isset($_POST['id_update'])) {
            // UPDATE
            $id = $_POST['id_update'];

            $stmt = mysqli_prepare($koneksi, "
                UPDATE categories SET
                parent_id=?,
                name=?,
                slug=?,
                description=?,
                sort_order=?,
                updated_at=NOW()
                WHERE id=?
            ");

            mysqli_stmt_bind_param($stmt, "isssii",
                $parent_id,
                $nama_kategori,
                $slug,
                $deskripsi,
                $urutan,
                $id
            );

        } else {
            // INSERT
            $stmt = mysqli_prepare($koneksi, "
                INSERT INTO categories
                (parent_id, name, slug, description, sort_order, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ");

            mysqli_stmt_bind_param($stmt, "isssi",
                $parent_id,
                $nama_kategori,
                $slug,
                $deskripsi,
                $urutan
            );
        }

        mysqli_stmt_execute($stmt);
        header("Location: kategori.php");
        exit;
    }
}

/* =========================
   DELETE (AMAN)
========================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $stmt = mysqli_prepare($koneksi, "DELETE FROM categories WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: kategori.php");
    exit;
}

/* =========================
   READ DATA
========================= */
$data_kategori = mysqli_query($koneksi, "
    SELECT c.*, p.name as parent_name
    FROM categories c
    LEFT JOIN categories p ON c.parent_id = p.id
    ORDER BY c.sort_order ASC
");

/* ambil parent untuk dropdown */
$parent_list = mysqli_query($koneksi, "SELECT id, name FROM categories WHERE parent_id IS NULL");
?>

<!DOCTYPE html>
<!--
  admin/kategori.php — Modul kategori konten (taxonomi artikel).
  Isi: form nama/slug/induk/urutan + tabel ringkasan; dropdown "induk" mensimulasikan hierarki parent/child.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Meta, title, stylesheet (../assets/) — sama pola dengan halaman admin lain -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Kelola kategori - Admin Panel" />
        <title>Kategori - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- .admin-wrapper: sidebar + main; overlay & #adminSidebar diatur admin.js -->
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
                        <li class="nav-item"><a class="nav-link active" href="kategori.php"><i class="bi bi-folder"></i> Kategori</a></li>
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
                <!-- Topbar: toggle mobile, palet warna accent, dark mode, menu pengguna -->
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
                    <!-- Judul modul -->
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-folder"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Kategori</h1>
                                    <p class="admin-page-hero__lead">Kelompokkan berita dan konten dengan hierarki sederhana (induk/anak).</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form di kiri; kanan hanya tabel daftar kategori -->
                    <div class="row g-4 align-items-start">
                        <!-- start form kategori -->
                        <div class="col-lg-4">
                            <div class="card shadow-sm content-panel admin-form-section">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Tambah / ubah kategori</h5></div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <?php if ($data_edit): ?>
                                        <input type="hidden" name="id_update" value="<?= $data_edit['id'] ?>">
                                        <?php endif; ?>

                                        <div class="mb-3">
                                            <label class="form-label">Nama</label>
                                            <input type="text" class="form-control" name="nama_kategori"
                                            value="<?= $data_edit ? $data_edit['name'] : '' ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Slug</label>
                                            <input type="text" class="form-control" name="slug"
                                            value="<?= $data_edit ? $data_edit['slug'] : '' ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea class="form-control" name="deskripsi"><?= $data_edit ? $data_edit['description'] : '' ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Urutan</label>
                                            <input type="number" class="form-control" name="urutan_tampil"
                                            value="<?= $data_edit ? $data_edit['sort_order'] : '0' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Parent</label>
                                            <select name="parent_id" class="form-control">
                                                <option value="">-- Tidak ada --</option>
                                                <?php
                                                $parent = mysqli_query($koneksi, "SELECT * FROM categories");
                                                while($p = mysqli_fetch_assoc($parent)) {
                                                ?>
                                                    <option value="<?= $p['id']; ?>">
                                                        <?= $p['name']; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <?= $data_edit ? 'Update' : 'Simpan' ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- end form kategori -->

                        <!-- start tabel kategori-->
                        <div class="col-lg-8">
                            <!-- Tabel: kolom induk & jumlah artikel untuk audit cepat -->
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Tabel kategori</h5></div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <tbody>
                                        <?php while($row = mysqli_fetch_assoc($data_kategori)) { ?>
                                        <tr>
                                            <td><?= $row['name']; ?></td>
                                            <td><code class="small"><?= $row['slug']; ?></code></td>
                                            
                                            <td class="text-muted">
                                                <?= $row['parent_name'] ? $row['parent_name'] : '—'; ?>
                                            </td>

                                            <td><?= $row['sort_order']; ?></td>

                                            <td class="text-nowrap">
                                                <a href="?edit=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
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
                        <!-- end tabel kategori -->
                    </div>
                </main>
            </div>
        </div>

        <!-- Bootstrap JS + admin.js (sidebar, tema, data-color pada .color-option) -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>

<?php
// Tutup koneksi database
mysqli_close($koneksi);
?>