<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $vis = category_visual($product['category_slug'] ?? ''); ?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('products') ?>">Katalog</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('products?kategori=' . urlencode($product['category_slug'] ?? '')) ?>"><?= esc($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
            </ol>
        </nav>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="se-card p-4 p-lg-5 mb-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="rounded-4 d-flex align-items-center justify-content-center overflow-hidden" style="min-height: 320px; background: <?= esc($vis['bg']) ?>;">
                        <?php if (! empty($product['image'])): ?>
                            <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100 object-fit-cover" style="max-height: 380px;">
                        <?php else: ?>
                            <i class="bi <?= esc($vis['icon']) ?>" style="font-size: 6rem; color: <?= esc($vis['color']) ?>;"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2"><?= esc($product['category_name']) ?></span>
                    <h1 class="h2 fw-bold mb-2"><?= esc($product['name']) ?></h1>
                    <div class="fs-2 fw-bold text-primary mb-3"><?= format_rupiah($product['price']) ?></div>

                    <div class="mb-3">
                        <?php if ((int) $product['stock'] > 0): ?>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i>Stok tersedia: <?= esc($product['stock']) ?> unit
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger px-3 py-2">Stok Habis</span>
                        <?php endif; ?>
                    </div>

                    <p class="text-muted mb-4"><?= nl2br(esc((string) $product['description'])) ?></p>

                    <?php if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
                        <form action="<?= site_url('cart/add') ?>" method="post" class="d-flex flex-wrap gap-3 align-items-end">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
                            <div style="width: 110px;">
                                <label for="qty" class="form-label small fw-semibold">Kuantitas</label>
                                <input type="number" id="qty" name="quantity" class="form-control" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>">
                            </div>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>>
                                <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                            </button>
                        </form>
                    <?php elseif (! session()->get('isLoggedIn')): ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Menambah ke Keranjang
                        </a>
                    <?php else: ?>
                        <div class="alert alert-info small mb-0">Anda sedang login sebagai <strong><?= esc(session()->get('user_role')) ?></strong>. Fitur keranjang &amp; checkout khusus untuk akun Customer.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (! empty($related)): ?>
            <h4 class="fw-bold mb-3">Produk Serupa</h4>
            <div class="row g-4">
                <?php foreach ($related as $rel): ?>
                    <?php $rv = category_visual($rel['category_slug'] ?? ''); ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="se-product-card">
                            <a href="<?= site_url('products/' . $rel['slug']) ?>" class="text-decoration-none">
                                <div class="se-product-visual" style="height: 150px; background: <?= esc($rv['bg']) ?>;">
                                    <?php if (! empty($rel['image'])): ?>
                                        <img src="<?= base_url('uploads/products/' . $rel['image']) ?>" alt="<?= esc($rel['name']) ?>" class="w-100 h-100 object-fit-cover">
                                    <?php else: ?>
                                        <i class="bi <?= esc($rv['icon']) ?>" style="font-size: 3rem; color: <?= esc($rv['color']) ?>;"></i>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="p-3">
                                <a href="<?= site_url('products/' . $rel['slug']) ?>" class="text-decoration-none text-dark">
                                    <h6 class="fw-bold small mb-1"><?= esc($rel['name']) ?></h6>
                                </a>
                                <div class="fw-bold text-primary"><?= format_rupiah($rel['price']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
