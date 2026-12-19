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
                <h1 class="display-4 mb-3" style="font-weight: 800; letter-spacing: -0.02em;">
                    Belanja Online <span class="text-warning">Mudah &amp; Aman</span> di ShopEase
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 560px;">
                    Jelajahi katalog produk terpusat, kelola keranjang belanja, lakukan checkout transaksional, unggah bukti pembayaran, dan lacak pengiriman secara transparan.
                </p>

                <form action="<?= site_url('products') ?>" method="get" class="se-hero-search d-flex align-items-center gap-2 mb-4" style="max-width: 540px;">
                    <span class="ps-3 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Cari produk (mis. Headphone, Sneakers, Serum)..." aria-label="Cari produk">
                    <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-3">Cari</button>
                </form>

                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="<?= site_url('products') ?>" class="btn se-btn-accent">
                        Belanja Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="<?= site_url('about') ?>" class="btn btn-outline-light rounded-3 px-4 py-2 fw-semibold">
                        Tentang ShopEase
                    </a>
                </div>

                <div class="row g-3 mt-4 pt-3 border-top border-white border-opacity-15" style="max-width: 520px;">
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white"><?= esc($totalProducts) ?>+</div>
                        <div class="small text-white-50">Produk Aktif</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white">100%</div>
                        <div class="small text-white-50">Terverifikasi</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-white"><?= esc($totalCategories) ?></div>
                        <div class="small text-white-50">Kategori Utama</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="se-showcase-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                            <i class="bi bi-fire me-1"></i>Sorotan Katalog
                        </span>
                        <span class="small text-white-50"><i class="bi bi-shield-lock me-1"></i>Aman &amp; Terpercaya</span>
                    </div>
                    <div class="row g-3">
                        <?php foreach (array_slice($products, 0, 2) as $spot): ?>
                            <?php $vis = category_visual($spot['category_slug'] ?? ''); ?>
                            <div class="col-6">
                                <a href="<?= site_url('products/' . $spot['slug']) ?>" class="text-decoration-none">
                                    <div class="se-mini-product h-100">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-3 overflow-hidden" style="height: 110px; background: <?= esc($vis['bg']) ?>;">
                                            <?php if (! empty($spot['image'])): ?>
                                                <img src="<?= base_url('uploads/products/' . $spot['image']) ?>" alt="<?= esc($spot['name']) ?>" class="w-100 h-100 object-fit-cover">
                                            <?php else: ?>
                                                <i class="bi <?= esc($vis['icon']) ?>" style="font-size: 2.8rem; color: <?= esc($vis['color']) ?>;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary mb-1"><?= esc($spot['category_name']) ?></span>
                                        <h6 class="fw-bold mb-1 small text-dark text-truncate"><?= esc($spot['name']) ?></h6>
                                        <div class="fw-bold text-primary"><?= format_rupiah($spot['price']) ?></div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3 p-3 rounded-3 bg-white bg-opacity-10 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="small">
                            <div class="fw-bold text-white">Pelacakan Pesanan &amp; Resi</div>
                            <div class="text-white-50">Status pembayaran &amp; pengiriman tercatat rapi di database</div>
                        </div>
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
                <p class="text-muted mb-0">Pilih kategori untuk menjelajahi produk aktif di katalog ShopEase.</p>
            </div>
            <a href="<?= site_url('products') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua Katalog</a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($categories as $cat): ?>
                <?php $vis = category_visual($cat['slug']); ?>
                <div class="col">
                    <a href="<?= site_url('products?kategori=' . urlencode($cat['slug'])) ?>" class="text-decoration-none text-dark">
                        <div class="se-category-card">
                            <div class="se-category-icon" style="background-color: <?= esc($vis['bg']) ?>; color: <?= esc($vis['color']) ?>;">
                                <i class="bi <?= esc($vis['icon']) ?>"></i>
                            </div>
                            <h6 class="fw-bold mb-1"><?= esc($cat['name']) ?></h6>
                            <small class="text-muted"><?= esc($cat['product_count']) ?> Produk</small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section id="produk-unggulan" class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="se-section-eyebrow">Katalog Produk</span>
                <h2 class="fw-bold mb-1">Produk Terbaru ShopEase</h2>
                <p class="text-muted mb-0">Menampilkan produk aktif langsung dari database <code>db_shopease</code>.</p>
            </div>
            <a href="<?= site_url('products') ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($products as $item): ?>
                <?php $vis = category_visual($item['category_slug'] ?? ''); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="se-product-card">
                        <a href="<?= site_url('products/' . $item['slug']) ?>" class="text-decoration-none">
                            <div class="se-product-visual" style="background: <?= esc($vis['bg']) ?>;">
                                <span class="se-stock-badge">Stok: <?= esc($item['stock']) ?></span>
                                <?php if (! empty($item['image'])): ?>
                                    <img src="<?= base_url('uploads/products/' . $item['image']) ?>" alt="<?= esc($item['name']) ?>" class="w-100 h-100 object-fit-cover">
                                <?php else: ?>
                                    <i class="bi <?= esc($vis['icon']) ?>" style="color: <?= esc($vis['color']) ?>;"></i>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="text-muted small fw-semibold mb-1"><?= esc($item['category_name']) ?></span>
                            <a href="<?= site_url('products/' . $item['slug']) ?>" class="text-decoration-none text-dark">
                                <h6 class="fw-bold mb-2"><?= esc($item['name']) ?></h6>
                            </a>
                            <p class="text-muted small mb-3 flex-grow-1">
                                <?= esc(mb_strimwidth((string) $item['description'], 0, 80, '...')) ?>
                            </p>
                            <div class="fs-5 fw-bold text-primary mb-3"><?= format_rupiah($item['price']) ?></div>
                            <div class="d-flex gap-2">
                                <?php if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
                                    <form action="<?= site_url('cart/add') ?>" method="post" class="flex-grow-1">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['id']) ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold" <?= (int) $item['stock'] < 1 ? 'disabled' : '' ?>>
                                            <i class="bi bi-cart-plus me-1"></i><?= (int) $item['stock'] < 1 ? 'Habis' : '+ Keranjang' ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?= site_url('products/' . $item['slug']) ?>" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">
                                        Lihat Detail
                                    </a>
                                <?php endif; ?>
                                <a href="<?= site_url('products/' . $item['slug']) ?>" class="btn btn-outline-secondary btn-sm" aria-label="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Alur Belanja -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-eyebrow">Alur Transaksi</span>
            <h2 class="fw-bold mb-2">6 Langkah Mudah Berbelanja</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Seluruh proses transaksi di ShopEase tercatat otomatis dan transparan.</p>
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

<?= $this->endSection() ?>
