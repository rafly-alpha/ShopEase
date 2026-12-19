<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h2 fw-bold mb-1">Laporan Penjualan</h1>
            <p class="text-white-50 small mb-0">Rekap transaksi berdasarkan periode tanggal dan status pesanan.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn se-btn-accent">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </button>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

<section class="py-5">
    <div class="container">
        <form action="<?= site_url('admin/reports') ?>" method="get" class="se-card p-3 mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="<?= esc($filters['start_date']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="<?= esc($filters['end_date']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Pesanan</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
                            <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Tampilkan</button>
                </div>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="se-card p-3">
                    <div class="text-muted small">Jumlah Transaksi</div>
                    <div class="fs-3 fw-bold text-primary"><?= esc($totalOrders) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="se-card p-3">
                    <div class="text-muted small">Pembayaran Terverifikasi</div>
                    <div class="fs-3 fw-bold text-success"><?= esc($verifiedCount) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="se-card p-3">
                    <div class="text-muted small">Total Pendapatan Terverifikasi</div>
                    <div class="fs-3 fw-bold text-primary"><?= format_rupiah($totalRevenue) ?></div>
                </div>
            </div>
        </div>

        <div class="se-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Order</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($o['order_number']) ?></td>
                                    <td><?= esc($o['order_date']) ?></td>
                                    <td><?= esc($o['customer_name']) ?></td>
                                    <td><?= payment_status_badge($o['payment_status'] ?? 'unpaid') ?></td>
                                    <td><?= order_status_badge($o['order_status']) ?></td>
                                    <td class="text-end fw-bold"><?= format_rupiah($o['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
