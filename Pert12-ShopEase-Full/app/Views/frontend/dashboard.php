<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2">Area Customer</span>
            <h1 class="h2 fw-bold mb-1">Halo, <?= esc($user['name'] ?? session()->get('user_name')) ?>!</h1>
            <p class="text-white-50 small mb-0">Kelola profil, keranjang belanja, dan pantau riwayat pesanan Anda di ShopEase.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('products') ?>" class="btn se-btn-accent"><i class="bi bi-bag me-1"></i>Belanja</a>
            <a href="<?= site_url('orders') ?>" class="btn btn-outline-light rounded-3 fw-semibold">Riwayat Pesanan</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="se-card p-4 h-100">
                    <h5 class="fw-bold mb-3">Profil Akun</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item px-0 d-flex justify-content-between"><span class="text-muted">Nama</span><span class="fw-semibold"><?= esc($user['name'] ?? '-') ?></span></li>
                        <li class="list-group-item px-0 d-flex justify-content-between"><span class="text-muted">Email</span><span class="fw-semibold"><?= esc($user['email'] ?? '-') ?></span></li>
                        <li class="list-group-item px-0 d-flex justify-content-between"><span class="text-muted">Telepon</span><span class="fw-semibold"><?= esc($user['phone'] ?: '-') ?></span></li>
                        <li class="list-group-item px-0 d-flex justify-content-between"><span class="text-muted">Role</span><span class="badge bg-primary text-uppercase"><?= esc($user['role'] ?? 'customer') ?></span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="se-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Pesanan Terbaru Saya</h5>
                        <a href="<?= site_url('orders') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <p class="text-muted small mb-0">Belum ada pesanan. <a href="<?= site_url('products') ?>">Mulai jelajahi katalog sekarang</a>.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small mb-0">
                                <thead class="table-light">
                                    <tr><th>No. Order</th><th>Total</th><th>Pembayaran</th><th>Pesanan</th><th></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $o): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= esc($o['order_number']) ?></td>
                                            <td class="fw-semibold"><?= format_rupiah($o['total']) ?></td>
                                            <td><?= payment_status_badge($o['payment_status'] ?? 'unpaid') ?></td>
                                            <td><?= order_status_badge($o['order_status']) ?></td>
                                            <td class="text-end"><a href="<?= site_url('orders/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
