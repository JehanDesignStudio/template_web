-- =============================================================================
-- portal_cms_schema_soft_delete.sql — Skema portal_cms + soft delete
-- Dasar sama dengan portal_cms_schema.sql; ditambah kolom deleted_at pada tabel
-- yang biasa “dihapus” dari panel (bukan hard DELETE).
--
-- Konvensi:
--   deleted_at IS NULL  → baris masih aktif (tampil di query normal)
--   deleted_at IS NOT NULL → waktu penghapusan lunak (sembunyikan dari situs/admin)
-- Query contoh: ... WHERE deleted_at IS NULL
--
-- Catatan UNIQUE (slug / email):
--   Baris terhapus lunak tetap memegang slug/email; uniqueness global.
--   Untuk pakai slug lagi: pulihkan baris lama atau ubah slug sebelum hapus lunak,
--   atau hard-delete baris lama setelah arsip.
--
-- Target: MySQL 5.7+ / MariaDB 10.2+ (XAMPP). Charset utf8mb4.
-- Tanpa FOREIGN KEY di level database; relasi dijaga di aplikasi (lebih fleksibel untuk soft delete).
-- =============================================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `portal_cms`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `portal_cms`;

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

-- -----------------------------------------------------------------------------
-- 1. Pengguna — soft delete: akun diarsipkan, tidak login
-- -----------------------------------------------------------------------------
CREATE TABLE `users` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik pengguna',
    `name`            VARCHAR(191) NOT NULL COMMENT 'Nama lengkap',
    `email`           VARCHAR(191) NOT NULL COMMENT 'Alamat email login (unik)',
    `password_hash`   VARCHAR(255) NOT NULL COMMENT 'Hash sandi PHP password_hash()',
    `role`            ENUM('admin','editor','author') NOT NULL DEFAULT 'author' COMMENT 'Hak akses: admin, editor, atau author',
    `is_active`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = boleh login, 0 = dinonaktifkan',
    `last_login_at`   DATETIME NULL DEFAULT NULL COMMENT 'Waktu login terakhir ke panel',
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif, lainnya = dihapus lunak',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu rekaman pertama dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu rekaman diubah terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_active` (`is_active`),
    KEY `idx_users_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Pengguna panel & penulis (soft delete)';

-- -----------------------------------------------------------------------------
-- 2. Kategori
-- -----------------------------------------------------------------------------
CREATE TABLE `categories` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik kategori',
    `parent_id`       INT UNSIGNED NULL DEFAULT NULL COMMENT 'ID kategori induk (subkategori); NULL = akar',
    `name`            VARCHAR(191) NOT NULL COMMENT 'Nama tampil kategori',
    `slug`            VARCHAR(191) NOT NULL COMMENT 'Slug URL (unik), huruf kecil tanpa spasi',
    `description`     TEXT NULL COMMENT 'Deskripsi panjang untuk halaman kategori',
    `sort_order`      INT NOT NULL DEFAULT 0 COMMENT 'Urutan tampil (angka kecil lebih dulu)',
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu kategori dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug` (`slug`),
    KEY `idx_categories_parent` (`parent_id`),
    KEY `idx_categories_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Kategori berita & konten (soft delete)';

-- -----------------------------------------------------------------------------
-- 3. Media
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
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu unggah',
    PRIMARY KEY (`id`),
    KEY `idx_media_created` (`created_at`),
    KEY `idx_media_uploaded_by` (`uploaded_by`),
    KEY `idx_media_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Perpustakaan unggahan (soft delete)';

-- -----------------------------------------------------------------------------
-- 4. Slider / banner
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
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu slide dibuat',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    KEY `idx_sliders_sort` (`sort_order`, `is_active`),
    KEY `idx_sliders_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Slide hero beranda (soft delete)';

-- -----------------------------------------------------------------------------
-- 5. Halaman statis
-- -----------------------------------------------------------------------------
CREATE TABLE `pages` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik halaman',
    `title`             VARCHAR(255) NOT NULL COMMENT 'Judul halaman (judul tab/heading)',
    `slug`              VARCHAR(191) NOT NULL COMMENT 'Slug URL unik, mis. tentang-kami',
    `meta_description`  VARCHAR(320) NULL DEFAULT NULL COMMENT 'Ringkasan untuk meta description SEO',
    `body`              LONGTEXT NOT NULL COMMENT 'Isi halaman (HTML dari editor)',
    `show_in_menu`      TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = tampil di menu navigasi situs',
    `deleted_at`        DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif',
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu halaman dibuat',
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pages_slug` (`slug`),
    KEY `idx_pages_menu` (`show_in_menu`),
    KEY `idx_pages_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Halaman CMS (soft delete)';

-- -----------------------------------------------------------------------------
-- 6. Berita / artikel (posts)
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
    `deleted_at`        DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif',
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu rekaman dibuat',
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Perubahan terakhir',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_posts_slug` (`slug`),
    KEY `idx_posts_category` (`category_id`),
    KEY `idx_posts_author` (`author_id`),
    KEY `idx_posts_status_published` (`status`, `published_at`),
    KEY `idx_posts_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Artikel / berita (soft delete)';

-- -----------------------------------------------------------------------------
-- 7. Komentar — bisa disembunyikan tanpa menghapus permanen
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
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete: NULL = aktif (selain filter status)',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu komentar dikirim',
    PRIMARY KEY (`id`),
    KEY `idx_comments_post` (`post_id`),
    KEY `idx_comments_status` (`status`),
    KEY `idx_comments_parent` (`parent_id`),
    KEY `idx_comments_deleted_at` (`deleted_at`),
    KEY `idx_comments_moderated_by` (`moderated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Komentar pengunjung (soft delete)';

-- -----------------------------------------------------------------------------
-- 8. Settings — tanpa soft delete (key-value konfigurasi)
-- -----------------------------------------------------------------------------
CREATE TABLE `settings` (
    `setting_key`     VARCHAR(100) NOT NULL COMMENT 'Kunci unik pengaturan, mis. site_name',
    `setting_value`   TEXT NULL COMMENT 'Nilai teks (string atau JSON sesuai kebutuhan aplikasi)',
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu nilai terakhir diubah',
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Konfigurasi umum situs & SEO';

-- -----------------------------------------------------------------------------
-- 9. Backup — entri log bisa dihapus lunak dari daftar tanpa hapus file (opsional app)
-- -----------------------------------------------------------------------------
CREATE TABLE `backups` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik entri cadangan',
    `backup_type`     ENUM('database','media_zip','full') NOT NULL DEFAULT 'database' COMMENT 'Jenis cadangan yang dibuat',
    `file_path`       VARCHAR(512) NOT NULL COMMENT 'Path file .sql / .zip di server',
    `size_bytes`      BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Ukuran file cadangan (byte)',
    `created_by_user_id` INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id yang memicu backup; NULL jika otomatis',
    `note`            VARCHAR(255) NULL DEFAULT NULL COMMENT 'Catatan bebas (versi, label, dll.)',
    `deleted_at`      DATETIME NULL DEFAULT NULL COMMENT 'Soft delete dari daftar admin; file bisa tetap ada',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu file/entri dicatat',
    PRIMARY KEY (`id`),
    KEY `idx_backups_created` (`created_at`),
    KEY `idx_backups_type` (`backup_type`),
    KEY `idx_backups_deleted_at` (`deleted_at`),
    KEY `idx_backups_created_by_user` (`created_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Log file cadangan (soft delete)';

-- -----------------------------------------------------------------------------
-- 10. Activity logs — tanpa soft delete (audit permanen)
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
    KEY `idx_activity_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Audit trail panel';

-- =============================================================================
-- Data awal (sama dengan skema standar; deleted_at default NULL)
-- =============================================================================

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

INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `is_active`) VALUES
    ('Administrator', 'admin@portal.test', '$2y$10$SuA5kvdKTKG5KUUJdk.4fOSwMGNCg4t5HB0h5IGgKLEIu357y4UD6', 'admin', 1);

INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`, `sort_order`) VALUES
    (NULL, 'Teknologi', 'teknologi', 'Berita teknologi', 1),
    (NULL, 'Politik', 'politik', NULL, 2),
    (NULL, 'Olahraga', 'olahraga', NULL, 3);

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

-- Contoh query dashboard (hanya data aktif):
-- SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL;
-- SELECT COUNT(*) FROM categories WHERE deleted_at IS NULL;
-- SELECT COUNT(*) FROM comments WHERE deleted_at IS NULL;
-- SELECT COUNT(*) FROM users WHERE deleted_at IS NULL;
-- =============================================================================
