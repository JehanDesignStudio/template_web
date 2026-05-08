<!DOCTYPE html>
<!--
  admin/seo.php — Pengaturan SEO global (meta default, Open Graph, verifikasi, analitik).
  Nilai disimpan sebagai key-value di tabel settings (kunci seo_*); lihat portal_cms_schema.sql.
-->
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="SEO - Admin Panel" />
        <title>SEO - Admin Panel</title>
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
                        <li class="nav-item"><a class="nav-link" href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a></li>
                        <li class="nav-item"><a class="nav-link active" href="seo.php"><i class="bi bi-signpost-2"></i> SEO</a></li>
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
                                <div class="admin-page-hero__icon" aria-hidden="true"><i class="bi bi-signpost-2"></i></div>
                                <div>
                                    <h1 class="admin-page-hero__title">SEO</h1>
                                    <p class="admin-page-hero__lead">Meta bawaan situs, pratinjau sosial (Open Graph / Twitter), verifikasi mesin telusur, dan ID analitik. Detail per artikel tetap diisi di modul Berita.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="#" method="post" class="admin-form-section">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent fw-semibold">Meta HTML default</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_title_template">Pola judul halaman</label>
                                            <input type="text" class="form-control" id="seo_title_template" name="seo_title_template" placeholder="{judul_halaman} | Nama Situs" />
                                            <div class="form-text">Placeholder contoh: <code>{title}</code> diisi backend saat render.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_default_description">Meta deskripsi default</label>
                                            <textarea class="form-control" id="seo_default_description" name="seo_default_description" rows="3" maxlength="320" placeholder="Ringkasan situs jika halaman tidak punya deskripsi sendiri."></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_meta_keywords">Meta keywords (opsional)</label>
                                            <input type="text" class="form-control" id="seo_meta_keywords" name="seo_meta_keywords" placeholder="portal, berita, teknologi" />
                                            <div class="form-text">Banyak mesin telusur mengabaikan; isi hanya jika ada kebutuhan khusus.</div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="seo_robots_default">Robots default</label>
                                            <select class="form-select" id="seo_robots_default" name="seo_robots_default">
                                                <option value="index,follow" selected>index, follow</option>
                                                <option value="noindex,nofollow">noindex, nofollow</option>
                                                <option value="index,nofollow">index, nofollow</option>
                                                <option value="noindex,follow">noindex, follow</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent fw-semibold">Open Graph &amp; Twitter</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_og_site_name">og:site_name</label>
                                            <input type="text" class="form-control" id="seo_og_site_name" name="seo_og_site_name" placeholder="Web Portal" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_og_default_image">Gambar default (URL absolut)</label>
                                            <input type="url" class="form-control" id="seo_og_default_image" name="seo_og_default_image" placeholder="https://..." />
                                            <div class="form-text">Dipakai jika halaman tidak punya gambar unggulan (min. 1200×630 px disarankan).</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_og_locale">og:locale</label>
                                            <input type="text" class="form-control" id="seo_og_locale" name="seo_og_locale" value="id_ID" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_twitter_card">twitter:card</label>
                                            <select class="form-select" id="seo_twitter_card" name="seo_twitter_card">
                                                <option value="summary_large_image" selected>summary_large_image</option>
                                                <option value="summary">summary</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="seo_twitter_site">twitter:site</label>
                                            <input type="text" class="form-control" id="seo_twitter_site" name="seo_twitter_site" placeholder="@akun" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent fw-semibold">Verifikasi &amp; pelacakan</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_google_verification">Google Search Console (konten meta)</label>
                                            <input type="text" class="form-control" id="seo_google_verification" name="seo_google_verification" placeholder="kode_verifikasi_tanpa_tag" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_bing_verification">Bing Webmaster</label>
                                            <input type="text" class="form-control" id="seo_bing_verification" name="seo_bing_verification" placeholder="kode meta msvalidate.01" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_ga4_id">Google Analytics 4 (Measurement ID)</label>
                                            <input type="text" class="form-control" id="seo_ga4_id" name="seo_ga4_id" placeholder="G-XXXXXXXXXX" />
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label" for="seo_gtm_id">Google Tag Manager (Container ID)</label>
                                            <input type="text" class="form-control" id="seo_gtm_id" name="seo_gtm_id" placeholder="GTM-XXXXXXX" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card shadow-sm content-panel h-100">
                                    <div class="card-header bg-transparent fw-semibold">Struktur data &amp; lanjutan</div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_schema_org_json">JSON-LD Organization (opsional)</label>
                                            <textarea class="form-control font-monospace small" id="seo_schema_org_json" name="seo_schema_org_json" rows="6" placeholder='{"@context":"https://schema.org",...}'></textarea>
                                            <div class="form-text">Validasi di Google Rich Results Test setelah deploy.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="seo_custom_head_html">Cuplikan tambahan &lt;head&gt;</label>
                                            <textarea class="form-control font-monospace small" id="seo_custom_head_html" name="seo_custom_head_html" rows="4" placeholder="&lt;!-- hati-hati XSS; hanya admin tepercaya --&gt;"></textarea>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="seo_sitemap_ping" name="seo_sitemap_ping" />
                                            <label class="form-check-label" for="seo_sitemap_ping">Kirim ping ke mesin telusur saat sitemap diperbarui (implementasi backend)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-4 mt-1">
                            <div class="col-12">
                                <div class="card shadow-sm content-panel border-info">
                                    <div class="card-header bg-transparent fw-semibold"><i class="bi bi-info-circle me-1"></i>Checklist cepat</div>
                                    <div class="card-body small">
                                        <ul class="mb-0 ps-3">
                                            <li>Pastikan <strong>URL kanonis</strong> di Pengaturan sudah benar (HTTPS).</li>
                                            <li>Sediakan <strong>sitemap.xml</strong> dan <strong>robots.txt</strong> di root situs (routing backend).</li>
                                            <li>Setiap artikel: judul unik, meta deskripsi, gambar unggulan untuk OG.</li>
                                            <li>Uji pratinjau dengan Facebook Sharing Debugger &amp; Twitter Card Validator.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan pengaturan SEO</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset form</button>
                        </div>
                    </form>
                </main>
            </div>
        </div>

        <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/admin.js"></script>
    </body>
</html>
