<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Katalog Produk ShopEase</h1>
        <p class="text-white-50 small mb-0">Cari, filter berdasarkan kategori, dan urutkan produk aktif pilihan Anda.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Filter Bar -->
        <form action="<?= site_url('products') ?>" method="get" class="se-card p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Cari Produk</label>
                    <input type="text" name="q" class="form-control" value="<?= esc($filters['q']) ?>" placeholder="Nama atau deskripsi produk...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['slug']) ?>" <?= $filters['kategori'] === $cat['slug'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?> (<?= esc($cat['product_count']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="" <?= $filters['sort'] === '' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Nama (A - Z)</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid gap-1">
                    <button type="submit" class="btn btn-primary fw-semibold">Terapkan</button>
                    <?php if ($filters['q'] !== '' || $filters['kategori'] !== '' || $filters['sort'] !== ''): ?>
                        <a href="<?= site_url('products') ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <?php if (empty($products)): ?>
            <div class="se-card p-5 text-center">
                <i class="bi bi-search display-5 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold">Produk tidak ditemukan</h5>
                <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= site_url('products') ?>" class="btn btn-primary btn-sm rounded-pill px-4">Lihat Semua Produk</a>
            </div>
        <?php else: ?>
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
                                        <a href="<?= site_url('products/' . $item['slug']) ?>" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">Detail Produk</a>
                                    <?php endif; ?>
                                    <a href="<?= site_url('products/' . $item['slug']) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                <?= $pager->links('catalog', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
