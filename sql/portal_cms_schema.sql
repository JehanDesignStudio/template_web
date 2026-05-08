-- =============================================================================
-- portal_cms_schema.sql — Skema database untuk fitur panel admin template_web
-- Varian soft delete (kolom deleted_at): portal_cms_schema_soft_delete.sql
-- Berita/News: tabel `posts` (bukan `news`). Lihat bagian 6 + INSERT contoh di bawah.
-- Target: MySQL 5.7+ / MariaDB 10.2+ (XAMPP). Charset utf8mb4 untuk teks Indonesia.
-- Cara pakai: impor via phpMyAdmin atau: mysql -u root -p < portal_cms_schema.sql
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Buat database (sesuaikan nama jika perlu)
CREATE DATABASE IF NOT EXISTS `portal_cms`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `portal_cms`;

-- -----------------------------------------------------------------------------
-- 1. Pengguna (admin/pengguna.php) — akun panel & opsional penulis artikel
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `backups`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `pages`;
DROP TABLE IF EXISTS `sliders`;
DROP TABLE IF EXISTS `media`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik pengguna',
    `name`            VARCHAR(191) NOT NULL COMMENT 'Nama lengkap',
    `email`           VARCHAR(191) NOT NULL COMMENT 'Alamat email login (unik)',
    `password_hash`   VARCHAR(255) NOT NULL COMMENT 'Hash sandi PHP password_hash()',
    `role`            ENUM('admin','editor','author') NOT NULL DEFAULT 'author' COMMENT 'Hak akses: admin, editor, atau author',
    `is_active`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = boleh login, 0 = dinonaktifkan',
    `last_login_at`   DATETIME NULL DEFAULT NULL COMMENT 'Waktu login terakhir ke panel',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu rekaman pertama dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu rekaman diubah terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Pengguna panel & penulis';

-- -----------------------------------------------------------------------------
-- 2. Kategori (admin/kategori.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `categories` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik kategori',
    `parent_id`       INT UNSIGNED NULL DEFAULT NULL COMMENT 'ID kategori induk (subkategori); NULL = akar',
    `name`            VARCHAR(191) NOT NULL COMMENT 'Nama tampil kategori',
    `slug`            VARCHAR(191) NOT NULL COMMENT 'Slug URL (unik), huruf kecil tanpa spasi',
    `description`     TEXT NULL COMMENT 'Deskripsi panjang untuk halaman kategori',
    `sort_order`      INT NOT NULL DEFAULT 0 COMMENT 'Urutan tampil (angka kecil lebih dulu)',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu kategori dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug` (`slug`),
    KEY `idx_categories_parent` (`parent_id`),
    CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Kategori berita & konten';

-- -----------------------------------------------------------------------------
-- 3. Media (admin/media.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `media` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik berkas',
    `stored_path`     VARCHAR(512) NOT NULL COMMENT 'Path relatif penyimpanan di server',
    `public_url`      VARCHAR(512) NULL COMMENT 'URL publik untuk <img> / tautan unduh',
    `original_name`   VARCHAR(255) NULL COMMENT 'Nama file asli saat diunggah',
    `mime_type`       VARCHAR(127) NULL COMMENT 'Tipe MIME, mis. image/jpeg',
    `size_bytes`      BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Ukuran file dalam byte',
    `alt_text`        VARCHAR(255) NULL COMMENT 'Teks alternatif untuk aksesibilitas',
    `uploaded_by`     INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id pengunggah (opsional)',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu unggah',
    PRIMARY KEY (`id`),
    KEY `idx_media_created` (`created_at`),
    KEY `idx_media_uploaded_by` (`uploaded_by`),
    CONSTRAINT `fk_media_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Perpustakaan unggahan';

-- -----------------------------------------------------------------------------
-- 4. Slider / banner (admin/slider.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `sliders` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik slide',
    `title`           VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Judul utama di atas banner',
    `subtitle`        VARCHAR(255) NULL DEFAULT NULL COMMENT 'Subjudul / teks pendamping',
    `button_url`      VARCHAR(512) NULL DEFAULT NULL COMMENT 'Tujuan tombol ajakan (CTA)',
    `button_label`    VARCHAR(100) NULL DEFAULT NULL COMMENT 'Teks pada tombol CTA',
    `image_url`       VARCHAR(512) NOT NULL COMMENT 'URL gambar latar slider',
    `sort_order`      INT NOT NULL DEFAULT 0 COMMENT 'Urutan tampil di carousel',
    `is_active`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = ditampilkan di situs',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu slide dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    KEY `idx_sliders_sort` (`sort_order`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Slide hero beranda';

-- -----------------------------------------------------------------------------
-- 5. Halaman statis (admin/halaman.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `pages` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik halaman',
    `title`             VARCHAR(255) NOT NULL COMMENT 'Judul halaman (judul tab/heading)',
    `slug`              VARCHAR(191) NOT NULL COMMENT 'Slug URL unik, mis. tentang-kami',
    `meta_description`  VARCHAR(320) NULL DEFAULT NULL COMMENT 'Ringkasan untuk meta description SEO',
    `body`              LONGTEXT NOT NULL COMMENT 'Isi halaman (HTML dari editor)',
    `show_in_menu`      TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = tampil di menu navigasi situs',
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu halaman dibuat',
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pages_slug` (`slug`),
    KEY `idx_pages_menu` (`show_in_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Halaman CMS (Tentang, Kebijakan, dll.)';

-- -----------------------------------------------------------------------------
-- 6. Berita / artikel / "news" (admin/berita.php)
--    Catatan: satu tabel `posts` dipakai untuk semua artikel; tidak ada tabel terpisah `news`.
-- -----------------------------------------------------------------------------
CREATE TABLE `posts` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik artikel',
    `category_id`       INT UNSIGNED NULL DEFAULT NULL COMMENT 'categories.id; NULL jika tanpa kategori',
    `author_id`         INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id penulis',
    `title`             VARCHAR(255) NOT NULL COMMENT 'Judul berita / artikel',
    `slug`              VARCHAR(191) NOT NULL COMMENT 'Slug URL unik untuk permalink',
    `excerpt`           TEXT NULL COMMENT 'Ringkasan / cuplikan untuk daftar & meta',
    `body`              LONGTEXT NOT NULL COMMENT 'Isi penuh artikel (HTML)',
    `featured_image`    VARCHAR(512) NULL DEFAULT NULL COMMENT 'URL gambar utama / thumbnail',
    `status`            ENUM('draft','published') NOT NULL DEFAULT 'draft' COMMENT 'draft = belum tayang, published = tayang',
    `is_featured_home`  TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = disorot di blok beranda',
    `published_at`      DATETIME NULL DEFAULT NULL COMMENT 'Waktu tayang resmi (untuk urutan & RSS)',
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu rekaman dibuat',
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_posts_slug` (`slug`),
    KEY `idx_posts_category` (`category_id`),
    KEY `idx_posts_author` (`author_id`),
    KEY `idx_posts_status_published` (`status`, `published_at`),
    CONSTRAINT `fk_posts_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_posts_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Artikel / berita';

-- -----------------------------------------------------------------------------
-- 7. Komentar moderasi (admin/komentar.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `comments` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik komentar',
    `post_id`         INT UNSIGNED NOT NULL COMMENT 'posts.id artikel yang dikomentari',
    `parent_id`       INT UNSIGNED NULL DEFAULT NULL COMMENT 'comments.id induk untuk thread balasan',
    `author_name`     VARCHAR(191) NOT NULL COMMENT 'Nama pengunjung yang berkomentar',
    `author_email`    VARCHAR(191) NULL DEFAULT NULL COMMENT 'Email pengunjung (moderasi / notifikasi)',
    `ip_address`      VARCHAR(45) NULL DEFAULT NULL COMMENT 'Alamat IP pengunjung (IPv4 atau IPv6)',
    `body`            TEXT NOT NULL COMMENT 'Isi komentar',
    `status`          ENUM('pending','approved','rejected','spam') NOT NULL DEFAULT 'pending' COMMENT 'Status moderasi',
    `moderated_at`    DATETIME NULL DEFAULT NULL COMMENT 'Waktu keputusan moderasi',
    `moderated_by`    INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id moderator yang menyetujui/menolak',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu komentar dikirim',
    PRIMARY KEY (`id`),
    KEY `idx_comments_post` (`post_id`),
    KEY `idx_comments_status` (`status`),
    KEY `idx_comments_parent` (`parent_id`),
    CONSTRAINT `fk_comments_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_comments_parent` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_comments_moderator` FOREIGN KEY (`moderated_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Komentar pengunjung pada artikel';

-- -----------------------------------------------------------------------------
-- 8. Pengaturan situs key-value (admin/pengaturan.php) — mudah ditambah tanpa ALTER
-- -----------------------------------------------------------------------------
CREATE TABLE `settings` (
    `setting_key`     VARCHAR(100) NOT NULL COMMENT 'Kunci unik pengaturan, mis. site_name',
    `setting_value`   TEXT NULL COMMENT 'Nilai teks (string atau JSON sesuai kebutuhan aplikasi)',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu nilai terakhir diubah',
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Konfigurasi umum situs & SEO (admin/pengaturan.php, admin/seo.php)';

-- -----------------------------------------------------------------------------
-- 9. Riwayat backup (admin/backup.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `backups` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik entri cadangan',
    `backup_type`     ENUM('database','media_zip','full') NOT NULL DEFAULT 'database' COMMENT 'Jenis cadangan yang dibuat',
    `file_path`       VARCHAR(512) NOT NULL COMMENT 'Path file .sql / .zip di server',
    `size_bytes`      BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Ukuran file cadangan (byte)',
    `created_by_user_id` INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id yang memicu backup; NULL jika otomatis',
    `note`            VARCHAR(255) NULL DEFAULT NULL COMMENT 'Catatan bebas (versi, label, dll.)',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu file/entri dicatat',
    PRIMARY KEY (`id`),
    KEY `idx_backups_created` (`created_at`),
    KEY `idx_backups_type` (`backup_type`),
    CONSTRAINT `fk_backups_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Log file cadangan';

-- -----------------------------------------------------------------------------
-- 10. Log aktivitas admin (admin/log.php)
-- -----------------------------------------------------------------------------
CREATE TABLE `activity_logs` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik log',
    `user_id`         INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id akun yang beraksi; NULL jika anonim',
    `ip_address`      VARCHAR(45) NULL DEFAULT NULL COMMENT 'IP saat aksi dicatat',
    `action`          VARCHAR(64) NOT NULL COMMENT 'Jenis aksi: login, create, update, delete, ...',
    `detail`          TEXT NULL COMMENT 'Payload JSON atau teks penjelasan singkat',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu kejadian',
    PRIMARY KEY (`id`),
    KEY `idx_activity_created` (`created_at`),
    KEY `idx_activity_user` (`user_id`),
    KEY `idx_activity_action` (`action`),
    CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Audit trail panel';

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
-- Data awal (opsional)
-- =============================================================================

-- Kolom pada INSERT settings: setting_key = kunci unik; setting_value = nilai string.
-- Arti tiap setting_key (selaras admin/pengaturan.php & admin/seo.php):
--   site_name, tagline, logo_url — identitas & branding
--   canonical_url — URL kanonis situs (https://...)
--   contact_email, contact_phone, address — kontak publik
--   timezone — zona waktu PHP/DB, contoh Asia/Jakarta
--   comments_enabled — '1'/'0' aktifkan komentar
--   comments_moderate — '1'/'0' komentar perlu persetujuan
--   guest_comments — '1'/'0' izinkan komentar tanpa login
--   maintenance — '1'/'0' mode pemeliharaan
--   maintenance_message — teks ditampilkan saat maintenance
--   seo_* — judul template, meta default, Open Graph, Twitter Card, verifikasi search, GA4/GTM, JSON-LD, head kustom, ping sitemap
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
    ('site_name', 'Web Portal'),
    ('tagline', ''),
    ('canonical_url', ''),
    ('logo_url', ''),
    ('contact_email', ''),
    ('contact_phone', ''),
    ('timezone', 'Asia/Jakarta'),
    ('address', ''),
    ('comments_enabled', '1'),
    ('comments_moderate', '1'),
    ('guest_comments', '1'),
    ('maintenance', '0'),
    ('maintenance_message', 'Kami sedang memperbarui sistem. Silakan cek kembali nanti.'),
    ('seo_title_template', '{title} | Web Portal'),
    ('seo_default_description', ''),
    ('seo_meta_keywords', ''),
    ('seo_robots_default', 'index,follow'),
    ('seo_og_site_name', 'Web Portal'),
    ('seo_og_default_image', ''),
    ('seo_og_locale', 'id_ID'),
    ('seo_twitter_card', 'summary_large_image'),
    ('seo_twitter_site', ''),
    ('seo_google_verification', ''),
    ('seo_bing_verification', ''),
    ('seo_ga4_id', ''),
    ('seo_gtm_id', ''),
    ('seo_schema_org_json', ''),
    ('seo_custom_head_html', ''),
    ('seo_sitemap_ping', '0')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;

-- Akun admin contoh: email admin@portal.test | password: admin123
-- Hapus atau ganti setelah produksi (password_hash PHP 7.4 pada saat file ini dibuat).
INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `is_active`) VALUES
    ('Administrator', 'admin@portal.test', '$2y$10$SuA5kvdKTKG5KUUJdk.4fOSwMGNCg4t5HB0h5IGgKLEIu357y4UD6', 'admin', 1);

-- Kategori contoh
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`, `sort_order`) VALUES
    (NULL, 'Teknologi', 'teknologi', 'Berita teknologi', 1),
    (NULL, 'Politik', 'politik', NULL, 2),
    (NULL, 'Olahraga', 'olahraga', NULL, 3);

-- Berita / artikel contoh (tabel `posts`; author_id = 1 admin, category_id 1–3 sesuai INSERT kategori di atas)
INSERT INTO `posts` (`category_id`, `author_id`, `title`, `slug`, `excerpt`, `body`, `featured_image`, `status`, `is_featured_home`, `published_at`) VALUES
    (1, 1, 'Teknologi AI Ubah Dunia Pendidikan 2026', 'teknologi-ai-ubah-dunia-pendidikan-2026',
     'Kecerdasan buatan semakin memengaruhi cara mahasiswa dan pengajar mengakses materi pembelajaran.',
     '<p>Paragraf pembuka artikel contoh. Pada aplikasi nyata, isi ini berasal dari editor atau textarea di panel admin.</p><p>Paragraf kedua dapat memuat kutipan, daftar, atau tautan sumber.</p>',
     NULL, 'published', 1, '2026-03-02 08:00:00'),
    (2, 1, 'Presiden Resmikan Proyek Infrastruktur Baru', 'presiden-resmikan-proyek-infrastruktur-baru',
     'Proyek jalan dan jembatan di wilayah timur diresmikan sebagai bagian program nasional.',
     '<p>Konten lengkap berita politik dan infrastruktur.</p>',
     NULL, 'published', 0, '2026-03-01 14:30:00'),
    (3, 1, 'Timnas Indonesia Raih Kemenangan di Kualifikasi', 'timnas-indonesia-kemenangan-kualifikasi',
     'Tim nasional menambah poin penting di babak kualifikasi dengan penampilan solid.',
     '<p>Laporan pertandingan, susunan pemain, dan statistik singkat.</p>',
     NULL, 'published', 0, '2026-02-28 19:00:00'),
    (1, 1, 'Draf: Seminar Kampus Semester Depan', 'draft-seminar-kampus-semester-depan',
     'Rencana seminar literasi digital untuk mahasiswa baru — masih disusun.',
     '<p>Naskah belum final.</p>',
     NULL, 'draft', 0, NULL);

-- Selesai. Dashboard admin bisa menghitung:
-- SELECT COUNT(*) FROM posts;
-- SELECT COUNT(*) FROM categories;
-- SELECT COUNT(*) FROM comments;
-- SELECT COUNT(*) FROM users;
-- =============================================================================
