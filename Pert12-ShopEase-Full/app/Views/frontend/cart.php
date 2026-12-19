<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h1>
        <p class="text-white-50 small mb-0">Periksa kembali item belanja Anda sebelum melanjutkan ke proses checkout.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show small"><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show small"><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <div class="se-card p-5 text-center">
                <i class="bi bi-cart-x display-4 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold">Keranjang Belanja Masih Kosong</h5>
                <p class="text-muted small mb-4">Yuk, jelajahi katalog produk ShopEase dan tambahkan barang favorit Anda.</p>
                <a href="<?= site_url('products') ?>" class="btn btn-primary rounded-3 px-4 fw-semibold">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="se-card p-4">
                        <div class="table-responsive">
                            <table class="table align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th style="width: 165px;">Kuantitas</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= site_url('products/' . $item['slug']) ?>" class="fw-bold text-dark text-decoration-none d-block"><?= esc($item['name']) ?></a>
                                                <small class="text-muted"><?= esc($item['category_name']) ?> &bull; Stok: <?= esc($item['stock']) ?></small>
                                            </td>
                                            <td class="fw-semibold"><?= format_rupiah($item['price']) ?></td>
                                            <td>
                                                <form action="<?= site_url('cart/update/' . $item['id']) ?>" method="post" class="d-flex gap-1">
                                                    <?= csrf_field() ?>
                                                    <input type="number" name="quantity" class="form-control form-control-sm" value="<?= esc($item['quantity']) ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                                </form>
                                            </td>
                                            <td class="fw-bold text-primary"><?= format_rupiah($item['subtotal']) ?></td>
                                            <td class="text-end">
                                                <form action="<?= site_url('cart/remove/' . $item['id']) ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="se-card p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Total Item</span>
                            <span class="fw-semibold"><?= count($items) ?> jenis produk</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted fw-semibold">Subtotal</span>
                            <span class="fs-5 fw-bold text-primary"><?= format_rupiah($subtotal) ?></span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= site_url('checkout') ?>" class="btn btn-primary py-2 fw-semibold rounded-3">
                                Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary btn-sm">Lanjut Belanja</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
