<?php
include '../config/connetion_db.php';

$pesan = "";
$data_edit = null;

/* =========================
   AMBIL DATA EDIT
========================= */
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM sliders WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
}

/* =========================
   INSERT & UPDATE
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $button_url = $_POST['button_url'];
    $button_label = $_POST['button_label'];
    $image = $_POST['image'];
    $sort = $_POST['sort'];
    $active = $_POST['active'];

    if ($title == "" || $image == "") {
        $pesan = "Judul & gambar wajib diisi!";
    } else {

        // UPDATE
        if (isset($_POST['id_update'])) {

            $id = $_POST['id_update'];

            $stmt = mysqli_prepare($koneksi, "
                UPDATE sliders SET
                title=?,
                subtitle=?,
                button_url=?,
                button_label=?,
                image_url=?,
                sort_order=?,
                is_active=?,
                updated_at=NOW()
                WHERE id=?
            ");

            mysqli_stmt_bind_param($stmt, "sssssiii",
                $title,
                $subtitle,
                $button_url,
                $button_label,
                $image,
                $sort,
                $active,
                $id
            );

        } else {
            // INSERT
            $stmt = mysqli_prepare($koneksi, "
                INSERT INTO sliders
                (title, subtitle, button_url, button_label, image_url, sort_order, is_active, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");

            mysqli_stmt_bind_param($stmt, "sssssii",
                $title,
                $subtitle,
                $button_url,
                $button_label,
                $image,
                $sort,
                $active
            );
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: slider.php");
            exit;
        } else {
            $pesan = "Gagal: " . mysqli_error($koneksi);
        }
    }
}

/* =========================
   DELETE
========================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM sliders WHERE id='$id'");
    header("Location: slider.php");
    exit;
}

/* =========================
   READ DATA
========================= */
$data_slider = mysqli_query($koneksi, "
    SELECT * FROM sliders
    ORDER BY sort_order ASC
");
?>

<!DOCTYPE html>
<!--
  admin/slider.php — Banner/slide di hero beranda.
  Field gambar bisa diisi URL dari halaman Media; kolom urutan untuk sort tampil (drag-drop bisa ditambah dengan JS terpisah).
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Dokumen head: meta + CSS Bootstrap & admin.css (path ../assets/) -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Kelola slider - Admin Panel" />
        <title>Slider - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Kerangka halaman admin — sama struktur dengan berita.php, media.php, dll. -->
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
                        <li class="nav-item"><a class="nav-link active" href="slider.php"><i class="bi bi-easel"></i> Slider</a></li>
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
                <!-- Topbar: hamburger, tema warna, dark mode, profil -->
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
                    <!-- Judul modul slider -->
                    <div class="content-panel admin-page-hero p-4 mb-4">
                        <div class="admin-page-hero__row">
                            <div class="admin-page-hero__main">
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-easel"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Slider</h1>
                                    <p class="admin-page-hero__lead">Atur gambar promosi di bagian atas beranda: teks, tautan, dan urutan tampil.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kiri: satu form per slide; kanan: tabel dengan thumbnail -->
                    <div class="row g-4 align-items-start">
                        <div class="col-xl-5">
                            <div class="card shadow-sm content-panel admin-form-section">
                                <div class="card-header bg-transparent"><h5 class="mb-0">Slide baru</h5></div>
                                <div class="card-body">
                                    <form action="" method="post">
                                    <?php if ($data_edit): ?>
                                        <input type="hidden" name="id_update" value="<?= $data_edit['id'] ?>">
                                    <?php endif; ?>
                                        <div class="mb-3">
                                            <label class="form-label" for="stitle">Judul</label>
                                            <input type="text" class="form-control" id="stitle" name="title" value="<?= $data_edit ? $data_edit['title'] : '' ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="ssub">Subtitle / teks kecil</label>
                                            <input type="text" class="form-control" id="ssub" name="subtitle" value="<?= $data_edit ? $data_edit['subtitle'] : '' ?>" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="slink">Tautan tombol (opsional)</label>
                                            <input type="url" class="form-control" id="slink" name="button_url" value="<?= $data_edit ? $data_edit['button_url'] : '' ?>" placeholder="https://..." />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="slabel">Label tombol</label>
                                            <input type="text" class="form-control" id="slabel" name="button_label" value="<?= $data_edit ? $data_edit['button_label'] : '' ?>" placeholder="Selengkapnya" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="simg">Gambar latar</label>
                                            <input type="url" class="form-control" id="simg" name="image" value="<?= $data_edit ? $data_edit['image'] : '' ?>" placeholder="URL dari Media atau eksternal" />
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label" for="sorder">Urutan</label>
                                                <input type="number" class="form-control" id="sorder" name="sort" value="<?= $data_edit ? $data_edit['sort'] : '0' ?>" min="0" />
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label" for="saktif">Status</label>
                                                <select class="form-select" id="saktif" name="active">
                                                    <option value="1" <?= $data_edit && $data_edit['active'] == 1 ? 'selected' : '' ?>>Aktif</option>
                                                    <option value="0" <?= $data_edit && $data_edit['active'] == 0 ? 'selected' : '' ?>>Nonaktif</option>
                                                </select>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan slide</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-7">
                            <div class="card shadow-sm content-panel">
                                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Daftar slide</h5>
                                    <span class="text-muted small">Seret untuk mengurutkan (nanti + JS/backend)</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width:48px">#</th>
                                                <th>Pratinjau</th>
                                                <th>Judul</th>
                                                <th>Urutan</th>
                                                <th>Status</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php $no = 1; while($row = mysqli_fetch_assoc($data_slider)) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <img src="<?= $row['image_url']; ?>" 
                                                    width="80" height="48"
                                                    style="object-fit:cover" class="rounded">
                                            </td>

                                            <td><?= $row['title']; ?></td>

                                            <td><?= $row['sort_order']; ?></td>

                                            <td>
                                                <?php if ($row['is_active'] == 1): ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Off</span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-nowrap">
                                                <a href="?edit=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>

                                                <a href="?hapus=<?= $row['id']; ?>"
                                                onclick="return confirm('Hapus slide?')"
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

        <!-- Bootstrap + perilaku panel (admin.js) -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
