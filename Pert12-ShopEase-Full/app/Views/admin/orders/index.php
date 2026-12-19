<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Manajemen Pesanan</h1>
        <p class="text-white-50 small mb-0">Pantau pesanan masuk, verifikasi pembayaran (Admin), dan perbarui pengiriman (Admin/Operator).</p>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

<section class="py-5">
    <div class="container">
        <form action="<?= site_url('admin/orders') ?>" method="get" class="se-card p-3 mb-4 d-flex gap-2 align-items-center flex-wrap">
            <select name="status" class="form-select form-select-sm" style="max-width: 240px;">
                <option value="">Semua Status Pesanan</option>
                <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm fw-semibold">Filter</button>
            <?php if ($status !== ''): ?>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-link btn-sm text-decoration-none">Reset</a>
            <?php endif; ?>
        </form>

        <div class="se-card p-4">
            <?php if (empty($orders)): ?>
                <p class="text-muted small mb-0">Belum ada data pesanan.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Order</th>
                                <th>Customer</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($o['order_number']) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($o['customer_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.74rem;"><?= esc($o['customer_email']) ?></div>
                                    </td>
                                    <td><?= esc($o['order_date']) ?></td>
                                    <td class="fw-bold"><?= format_rupiah($o['total']) ?></td>
                                    <td><?= payment_status_badge($o['payment_status'] ?? 'unpaid') ?></td>
                                    <td><?= order_status_badge($o['order_status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= site_url('admin/orders/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold">Kelola</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 d-flex justify-content-center"><?= $pager->links('orders', 'default_full') ?></div>
    </div>
</section>

<?= $this->endSection() ?>
