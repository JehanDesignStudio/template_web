<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'portal_cms';

$connection_db = mysqli_connect($hostname, $username, $password, $database);

if (!$connection_db) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

$data_edit = null;

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = mysqli_prepare($connection_db, "SELECT * FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
}

if (isset($_POST['tambah_user'])) {

    $name  = mysqli_real_escape_string($connection_db, $_POST['name']);
    $email = mysqli_real_escape_string($connection_db, $_POST['email']);
    $role  = mysqli_real_escape_string($connection_db, $_POST['role']);

    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $is_active = isset($_POST['active']) ? 1 : 0;

    // kolom NOT NULL di tabel Anda
    $phone = '';
    $biografi = '';

    $cek = mysqli_query($connection_db, "SELECT id FROM users WHERE email='$email' AND deleted_at IS NULL");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah digunakan');</script>";
    } else {

        $sql = "INSERT INTO users
        (name,email,phone,biografi,password_hash,role,is_active,created_at,updated_at)
        VALUES
        ('$name','$email','$phone','$biografi','$password_hash','$role','$is_active',NOW(),NOW())";

        if (mysqli_query($connection_db, $sql)) {
            header("Location: /template_pembelajaran/admin/pengguna.php");
            exit;
        } else {
            echo mysqli_error($connection_db);
        }
    }
}

if (isset($_POST['update_user'])) {

    $id    = $_POST['id_update'];
    $name  = mysqli_real_escape_string($connection_db, $_POST['name']);
    $email = mysqli_real_escape_string($connection_db, $_POST['email']);
    $role  = mysqli_real_escape_string($connection_db, $_POST['role']);

    $sql_update = "UPDATE users SET
        name='$name',
        email='$email',
        role='$role',
        updated_at=NOW()
        WHERE id='$id'";

    mysqli_query($connection_db, $sql_update);

    header("Location: pengguna.php");
    exit;
}

/* ==================================
   HAPUS USER
================================== */
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($connection_db, "
        UPDATE users
        SET deleted_at = NOW()
        WHERE id='$id'
    ");

    header("Location: pengguna.php");
    exit;
}


/* ==================================
   RESET PASSWORD
================================== */
if (isset($_GET['reset'])) {

    $id = $_GET['reset'];

    $password_hash = password_hash('123456', PASSWORD_DEFAULT);

    mysqli_query($connection_db, "
        UPDATE users
        SET password_hash='$password_hash'
        WHERE id='$id'
    ");

    header("Location: pengguna.php");
    exit;
}


/* ==================================
   NONAKTIFKAN USER
================================== */
if (isset($_GET['nonaktif'])) {

    $id = $_GET['nonaktif'];

    mysqli_query($connection_db, "
        UPDATE users
        SET is_active='0'
        WHERE id='$id'
    ");

    header("Location: pengguna.php");
    exit;
}


/* ==================================
   AKTIFKAN USER
================================== */
if (isset($_GET['aktifkan'])) {

    $id = $_GET['aktifkan'];

    mysqli_query($connection_db, "
        UPDATE users
        SET is_active='1'
        WHERE id='$id'
    ");

    header("Location: pengguna.php");
    exit;
}


/* ==================================
   TAMPIL DATA USER
================================== */
$sql_read = mysqli_query($connection_db, "
SELECT *
FROM users
WHERE deleted_at IS NULL
ORDER BY id DESC
");
?>
<!DOCTYPE html>
<!--
  admin/pengguna.php — Manajemen akun pengguna panel (admin, editor, kontributor).
  Password awal contoh; di produksi hash server-side (bcrypt/argon2) dan jangan log kata sandi.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <!-- Meta + CSS; folder admin memakai prefix ../assets/ -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Pengguna - Admin Panel" />
        <title>Pengguna - Admin Panel</title>
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="../assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="../assets/css/admin.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Layout dua kolom: sidebar navigasi + konten -->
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
                        <li class="nav-item"><a class="nav-link active" href="pengguna.php"><i class="bi bi-people"></i> Pengguna</a></li>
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
                <!-- Topbar sticky: kontrol tampilan + akun -->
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-people"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">Pengguna</h1>
                                    <p class="admin-page-hero__lead">Tambah staf redaksi, atur peran (admin, editor, kontributor), dan status akun.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                   <!-- Undangan pengguna baru + tabel semua akun -->
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-4">
                            <div class="card shadow-sm content-panel admin-form-section">
                                <div class="card-header bg-transparent">
                                    <h5 class="mb-0">Undang / tambah pengguna</h5>
                                </div>

                                <div class="card-body">
                                    <form action="" method="post">

                                        <?php if(isset($data_edit)) { ?>
                                            <input type="hidden" name="id_update" value="<?= $data_edit['id']; ?>">
                                        <?php } ?>

                                        <div class="mb-3">
                                            <label class="form-label">Nama lengkap</label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                name="name"
                                                value="<?= $data_edit['name'] ?? ''; ?>"
                                                required placeholder="isi nama lengkap pengguna">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input 
                                                type="email" 
                                                class="form-control" 
                                                name="email"
                                                value="<?= $data_edit['email'] ?? ''; ?>"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Peran</label>
                                            <select class="form-select" name="role" required>
                                                <option value="admin" <?= (isset($data_edit) && $data_edit['role']=='admin') ? 'selected' : ''; ?>>Administrator</option>
                                                <option value="editor" <?= (isset($data_edit) && $data_edit['role']=='editor') ? 'selected' : ''; ?>>Editor</option>
                                                <option value="author" <?= (isset($data_edit) && $data_edit['role']=='author') ? 'selected' : ''; ?>>Kontributor</option>
                                            </select>
                                        </div>

                                        <?php if(!isset($data_edit)) { ?>
                                        <!-- Password hanya muncul saat tambah -->
                                        <div class="mb-3">
                                            <label class="form-label">Password awal</label>
                                            <input type="password" class="form-control" name="password" required>
                                        </div>
                                        <?php } ?>

                                        <button type="submit" 
                                            name="<?= isset($data_edit) ? 'update_user' : 'tambah_user'; ?>" 
                                            class="btn btn-primary w-100">

                                            <?= isset($data_edit) ? 'Update Pengguna' : 'Simpan Pengguna'; ?>
                                        </button>

                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="card shadow-sm content-panel">

                                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Daftar pengguna</h5>

                                    <select class="form-select form-select-sm" style="max-width:140px">
                                        <option>Semua peran</option>
                                        <option>Admin</option>
                                        <option>Editor</option>
                                        <option>Kontributor</option>
                                    </select>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">

                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Peran</th>
                                                <th>Status</th>
                                                <th width="220">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php while($data = mysqli_fetch_assoc($sql_read)) { ?>
                                            <tr>
                                                <td><?= $data['name']; ?></td>
                                                <td class="small">
                                                    <?= $data['email']; ?>
                                                </td>
                                                <td>
                                                    <?php if($data['role'] == 'admin'){ ?>
                                                        <span class="badge bg-danger">Admin</span>
                                                    <?php } elseif($data['role'] == 'editor'){ ?>
                                                        <span class="badge bg-primary">Editor</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-secondary">Kontributor</span>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                <?php if(isset($data['aktif'])){ ?>
                                                    <?php if($data['aktif'] == 'Y'){ ?>
                                                        <span class="badge bg-success">Aktif</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-dark">Nonaktif</span>
                                                    <?php } ?>
                                                <?php } else { ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php } ?>
                                                </td>
                                                <td class="text-nowrap">
                                                    <a href="?id=<?= $data['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                    <a href="?reset=<?= $data['id']; ?>" onclick="return confirm('Reset password user ini?')"]class="btn btn-sm btn-outline-warning">Reset </a>
                                                    <a href="?hapus=<?= $data['id']; ?>" onclick="return confirm('Hapus pengguna ini?')"class="btn btn-sm btn-outline-danger">Hapus</a>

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

        <!-- Bundle Bootstrap + skrip tema/sidebar (assets/js/admin.js) -->
        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
