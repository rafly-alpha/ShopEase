<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $currentRole = (string) session()->get('user_role'); ?>

<section class="se-page-header py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge <?= $currentRole === 'admin' ? 'bg-danger' : 'bg-warning text-dark' ?> fw-bold rounded-pill px-3 py-1 mb-2 text-uppercase">Panel <?= esc($currentRole) ?></span>
            <h1 class="h2 fw-bold mb-1">Dashboard <?= ucfirst(esc($currentRole)) ?> ShopEase</h1>
            <p class="text-white-50 small mb-0">Ringkasan operasional produk, pelanggan, pesanan, dan total penjualan terverifikasi.</p>
        </div>
        <?php if ($currentRole === 'admin'): ?>
            <a href="<?= site_url('admin/products/create') ?>" class="btn se-btn-accent">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        <?php endif; ?>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

<section class="py-5">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Total Produk</div>
                    <div class="fs-2 fw-bold text-primary"><?= esc($stats['total_products']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= esc($stats['active_products']) ?> aktif &bull; <?= esc($stats['total_categories']) ?> kategori</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Total Pelanggan</div>
                    <div class="fs-2 fw-bold text-success"><?= esc($stats['total_customers']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Akun customer terdaftar</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Total Pesanan</div>
                    <div class="fs-2 fw-bold text-warning"><?= esc($stats['total_orders']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= esc($stats['waiting_verify']) ?> menunggu verifikasi</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Penjualan Terverifikasi</div>
                    <div class="fs-4 fw-bold text-primary mt-1"><?= format_rupiah($stats['total_sales']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Akumulasi pembayaran valid</div>
                </div>
            </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="se-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-primary">Kelola Semua Pesanan</a>
            </div>
            <?php if (empty($recentOrders)): ?>
                <p class="text-muted small mb-0">Belum ada pesanan yang masuk.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $o): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($o['order_number']) ?></td>
                                    <td><?= esc($o['customer_name']) ?></td>
                                    <td class="fw-semibold"><?= format_rupiah($o['total']) ?></td>
                                    <td><?= payment_status_badge($o['payment_status'] ?? 'unpaid') ?></td>
                                    <td><?= order_status_badge($o['order_status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= site_url('admin/orders/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
