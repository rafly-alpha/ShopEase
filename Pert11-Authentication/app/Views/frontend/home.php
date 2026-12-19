<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="se-hero py-5">
    <div class="container py-lg-4 position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-25 border border-white border-opacity-25 text-white rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-sparkles text-warning me-1"></i>Aplikasi Toko Online Berbasis CodeIgniter 4
                </span>
                <h1 class="display-4 fw-extrabold mb-3" style="font-weight: 800; letter-spacing: -0.02em;">
                    Belanja Online <span class="text-warning">Mudah &amp; Aman</span> di ShopEase
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 560px;">
                    Temukan berbagai produk pilihan dengan harga terbaik, informasi stok terpusat, alur checkout praktis, dan pemantauan status pesanan yang transparan.
                </p>

                <!-- Hero Search Bar -->
                <form id="heroSearchForm" class="se-hero-search d-flex align-items-center gap-2 mb-4" style="max-width: 540px;">
                    <span class="ps-3 text-muted"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        id="heroSearchInput"
                        class="form-control"
                        placeholder="Cari produk (mis. Headphone, Sneakers, Serum)..."
                        aria-label="Cari produk"
                    >
                    <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-3">Cari</button>
                </form>

                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="#produk-unggulan" class="btn se-btn-accent">
                        Belanja Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="<?= site_url('about') ?>" class="btn btn-outline-light rounded-3 px-4 py-2 fw-semibold">
                        Tentang ShopEase
                    </a>
                </div>

                <!-- Quick Trust Metrics -->
                <div class="row g-3 mt-4 pt-3 border-top border-white border-opacity-15" style="max-width: 520px;">
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white">270+</div>
                        <div class="small text-white-50">Produk Pilihan</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white">100%</div>
                        <div class="small text-white-50">Transaksi Terverifikasi</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white">5</div>
                        <div class="small text-white-50">Kategori Utama</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Showcase -->
            <div class="col-lg-5">
                <div class="se-showcase-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                            <i class="bi bi-fire me-1"></i>Sorotan Hari Ini
                        </span>
                        <span class="small text-white-50"><i class="bi bi-shield-lock me-1"></i>Aman &amp; Terpercaya</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="se-mini-product h-100">
                                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="height: 110px; background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                                    <i class="bi bi-headphones text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-1">Elektronik</span>
                                <h6 class="fw-bold mb-1 small">Headphone Pro</h6>
                                <div class="fw-bold text-primary">Rp489.000</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="se-mini-product h-100">
                                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="height: 110px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe);">
                                    <i class="bi bi-lightning-charge-fill text-indigo" style="font-size: 3rem; color: #3730a3;"></i>
                                </div>
                                <span class="badge bg-warning bg-opacity-25 text-dark mb-1">Fashion</span>
                                <h6 class="fw-bold mb-1 small">Sneakers Casual</h6>
                                <div class="fw-bold text-primary">Rp350.000</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 p-3 rounded-3 bg-white bg-opacity-10 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="small">
                            <div class="fw-bold text-white">Pelacakan Pesanan Real-Time</div>
                            <div class="text-white-50">Nomor resi &amp; status pengiriman langsung dari toko</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Value Proposition Strip -->
<section class="bg-white border-bottom py-4">
    <div class="container">
        <div class="row g-3 text-center text-md-start">
            <div class="col-6 col-lg-3">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary fs-4"><i class="bi bi-grid-1x2"></i></div>
                    <div>
                        <div class="fw-bold small">Katalog Terpusat</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Stok &amp; harga selalu konsisten</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="rounded-3 p-2 bg-success bg-opacity-10 text-success fs-4"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="fw-bold small">Verifikasi Pembayaran</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Upload bukti bayar &amp; validasi admin</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="rounded-3 p-2 bg-warning bg-opacity-15 text-warning fs-4"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="fw-bold small">Pengiriman Terlacak</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Kurir &amp; nomor resi tercatat rapi</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="rounded-3 p-2 bg-info bg-opacity-10 text-info fs-4"><i class="bi bi-phone"></i></div>
                    <div>
                        <div class="fw-bold small">Desain Responsif</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Nyaman di desktop maupun mobile</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Pilihan -->
<section id="kategori" class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="se-section-eyebrow">Eksplorasi Katalog</span>
                <h2 class="fw-bold mb-1">Kategori Pilihan</h2>
                <p class="text-muted mb-0">Klik kategori untuk memfilter produk unggulan secara instan.</p>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 align-self-start align-self-md-auto active" data-filter-category="all">
                Tampilkan Semua
            </button>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($categories as $cat): ?>
                <div class="col">
                    <div class="se-category-card" data-filter-category="<?= esc($cat['slug']) ?>" data-scroll-to-products>
                        <div class="se-category-icon" style="background-color: <?= esc($cat['bg']) ?>; color: <?= esc($cat['color']) ?>;">
                            <i class="bi <?= esc($cat['icon']) ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?= esc($cat['name']) ?></h6>
                        <small class="text-muted"><?= esc($cat['count']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section id="produk-unggulan" class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-eyebrow">Katalog Produk</span>
            <h2 class="fw-bold mb-2">Produk Unggulan ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 580px;">
                Pilihan produk aktif terbaik dengan harga transparan dalam Rupiah (IDR) dan ketersediaan stok yang jelas.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($products as $item): ?>
                <div
                    class="col-sm-6 col-lg-3"
                    data-product-item
                    data-category="<?= esc($item['slug_cat']) ?>"
                    data-name="<?= esc($item['name']) ?>"
                >
                    <div class="se-product-card">
                        <div class="se-product-visual" style="background: <?= esc($item['gradient']) ?>;">
                            <span class="se-product-badge <?= esc($item['badge_class']) ?>"><?= esc($item['badge']) ?></span>
                            <span class="se-stock-badge">Stok: <?= esc($item['stock']) ?></span>
                            <i class="bi <?= esc($item['icon']) ?>" style="color: <?= esc($item['icon_color']) ?>;"></i>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="text-muted small fw-semibold mb-1"><?= esc($item['category']) ?></span>
                            <h6 class="fw-bold mb-2"><?= esc($item['name']) ?></h6>
                            <p class="text-muted small mb-3 flex-grow-1">
                                <?= esc(mb_strimwidth($item['desc'], 0, 82, '...')) ?>
                            </p>
                            <div class="fs-5 fw-bold text-primary mb-3">
                                Rp<?= number_format($item['price'], 0, ',', '.') ?>
                            </div>
                            <div class="d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm flex-grow-1 fw-semibold"
                                    data-add-cart
                                    data-name="<?= esc($item['name']) ?>"
                                    data-price="<?= esc($item['price']) ?>"
                                >
                                    <i class="bi bi-cart-plus me-1"></i>+ Keranjang
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#productDetailModal"
                                    data-name="<?= esc($item['name']) ?>"
                                    data-category="<?= esc($item['category']) ?>"
                                    data-price="<?= esc($item['price']) ?>"
                                    data-stock="<?= esc($item['stock']) ?>"
                                    data-desc="<?= esc($item['desc']) ?>"
                                    aria-label="Lihat detail <?= esc($item['name']) ?>"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Empty State saat filter tidak cocok -->
        <div id="productEmptyState" class="text-center py-5 d-none">
            <i class="bi bi-search display-5 text-muted opacity-50 d-block mb-3"></i>
            <h5 class="fw-bold">Produk tidak ditemukan</h5>
            <p class="text-muted mb-3">Coba kata kunci lain atau tampilkan semua kategori produk.</p>
            <button id="resetFilterBtn" type="button" class="btn btn-primary rounded-pill px-4">Reset Pencarian</button>
        </div>
    </div>
</section>

<!-- Alur Belanja (Proses Bisnis) -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-eyebrow">Alur Transaksi</span>
            <h2 class="fw-bold mb-2">6 Langkah Mudah Berbelanja</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Dari memilih produk hingga pesanan sampai di tangan Anda, seluruh proses di ShopEase tercatat rapi dan mudah dipantau.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($steps as $step): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="se-step-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="se-step-number"><?= esc($step['num']) ?></span>
                            <i class="bi <?= esc($step['icon']) ?> fs-3 text-primary opacity-75"></i>
                        </div>
                        <h6 class="fw-bold mb-2"><?= esc($step['title']) ?></h6>
                        <p class="text-muted small mb-0"><?= esc($step['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="py-4">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #1d4ed8 0%, #0f172a 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-2">Ingin Mengetahui Arsitektur &amp; Fitur Lengkap ShopEase?</h3>
                    <p class="text-white-50 mb-0">
                        Pelajari visi produk, pembagian peran Customer, Admin, dan Operator, atau hubungi tim kami untuk informasi lebih lanjut.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="<?= site_url('about') ?>" class="btn se-btn-accent">Lihat Tentang Kami</a>
                    <a href="<?= site_url('contact') ?>" class="btn btn-outline-light rounded-3 px-4 fw-semibold">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="modalProductName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom">
                <div>
                    <span id="modalProductCategory" class="badge bg-primary bg-opacity-10 text-primary mb-1">Kategori</span>
                    <h5 class="modal-title fw-bold" id="modalProductName">Detail Produk</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 bg-light">
                    <span id="modalProductPrice" class="fs-4 fw-bold text-primary">Rp0</span>
                    <span id="modalProductStock" class="badge bg-success bg-opacity-10 text-success px-3 py-2">Stok tersedia</span>
                </div>
                <p id="modalProductDesc" class="text-muted mb-0"></p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="<?= site_url('contact') ?>" class="btn btn-primary fw-semibold">Tanyakan Produk</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
