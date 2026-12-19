<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="se-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">About</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Tentang ShopEase</h1>
        <p class="lead text-white-50 mb-0" style="max-width: 680px;">
            Digitalisasi proses penjualan toko online modern menggunakan arsitektur MVC pada Framework CodeIgniter 4.
        </p>
    </div>
</section>

<!-- Ringkasan & Latar Belakang -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="se-card p-4 p-lg-5 h-100">
                    <span class="se-section-eyebrow">Ringkasan Produk</span>
                    <h2 class="fw-bold mb-3">Apa itu ShopEase?</h2>
                    <p class="text-muted">
                        <strong>ShopEase</strong> adalah aplikasi toko online (<em>e-commerce</em>) berbasis web yang membantu toko mengelola katalog produk, persediaan stok, pelanggan, pesanan, pembayaran, dan pengiriman secara terintegrasi.
                    </p>
                    <p class="text-muted mb-0">
                        Aplikasi ini lahir untuk menjawab permasalahan pencatatan penjualan manual yang sering menyebabkan informasi produk dan stok tidak konsisten, kesulitan merekap pesanan, serta keterlambatan pembaruan status transaksi. Selain berfungsi sebagai platform belanja, ShopEase juga menjadi studi kasus lengkap penerapan <strong>CodeIgniter 4 (MVC)</strong>, CRUD, relasi database, session, validasi, dan keamanan web.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="se-card p-4 p-lg-5 h-100 bg-primary text-white border-0">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 mb-3">Tujuan Produk</span>
                    <h4 class="fw-bold mb-3">Fokus Utama Pengembangan</h4>
                    <ul class="list-unstyled d-grid gap-3 mb-0 small">
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span>Menyediakan katalog produk terpusat yang mudah diakses melalui browser desktop maupun mobile.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span>Menyediakan alur belanja terstruktur mulai dari pemilihan produk, keranjang, hingga checkout.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span>Mempermudah verifikasi pembayaran manual, pemenuhan pesanan, dan pelacakan pengiriman.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span>Menyediakan dashboard administrasi dan laporan penjualan dasar bagi pemilik toko.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Utama -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-eyebrow">Ruang Lingkup Fitur</span>
            <h2 class="fw-bold mb-2">Fitur Utama ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Dirancang dengan pemisahan hak akses yang jelas antara pengalaman belanja pelanggan (Frontend) dan pengelolaan toko (Backend).
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="se-card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-4">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Customer (Frontend)</h5>
                            <small class="text-muted">Pengalaman belanja yang cepat &amp; intuitif</small>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($customerFeatures as $feat): ?>
                            <li class="list-group-item px-0 d-flex align-items-center gap-2 border-light">
                                <i class="bi bi-check2-circle text-success fs-5"></i>
                                <span><?= esc($feat) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="se-card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 p-3 bg-info bg-opacity-10 text-primary fs-4">
                            <i class="bi bi-sliders2-vertical"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Admin &amp; Operator (Backend)</h5>
                            <small class="text-muted">Kontrol penuh terhadap operasional toko</small>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($adminFeatures as $feat): ?>
                            <li class="list-group-item px-0 d-flex align-items-center gap-2 border-light">
                                <i class="bi bi-check2-circle text-primary fs-5"></i>
                                <span><?= esc($feat) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Aktor & Peran -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-eyebrow">Role-Based Access Control</span>
            <h2 class="fw-bold mb-2">Aktor &amp; Peran Pengguna</h2>
            <p class="text-muted mb-0">Setiap pengguna memiliki kewenangan spesifik demi menjaga integritas dan keamanan data.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($actors as $actor): ?>
                <div class="col-md-4">
                    <div class="se-card p-4 h-100 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px; background: <?= esc($actor['bg']) ?>; color: <?= esc($actor['color']) ?>;">
                            <i class="bi <?= esc($actor['icon']) ?> fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= esc($actor['role']) ?></h5>
                        <p class="text-muted small mb-0"><?= esc($actor['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Teknologi -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mb-4">
            <span class="se-section-eyebrow">Arsitektur &amp; Stack</span>
            <h2 class="fw-bold mb-2">Teknologi yang Digunakan</h2>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5 justify-content-center">
            <?php foreach ($techStack as $tech): ?>
                <div class="col">
                    <div class="se-card p-3 text-center h-100">
                        <i class="bi <?= esc($tech['icon']) ?> fs-1 mb-2 d-block" style="color: <?= esc($tech['color']) ?>;"></i>
                        <div class="fw-bold small"><?= esc($tech['name']) ?></div>
                        <div class="text-muted" style="font-size: 0.78rem;"><?= esc($tech['role']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?= site_url('/') ?>" class="btn btn-primary rounded-3 px-4 fw-semibold me-2">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
            </a>
            <a href="<?= site_url('contact') ?>" class="btn btn-outline-primary rounded-3 px-4 fw-semibold">
                Hubungi Tim Kami
            </a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
