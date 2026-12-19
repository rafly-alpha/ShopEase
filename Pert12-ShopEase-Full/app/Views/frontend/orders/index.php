<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Riwayat Pesanan Saya</h1>
        <p class="text-white-50 small mb-0">Pantau status pembayaran, pemrosesan, dan nomor resi pengiriman pesanan Anda.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="se-card p-5 text-center">
                <i class="bi bi-receipt display-4 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold">Belum Ada Pesanan</h5>
                <p class="text-muted small mb-3">Anda belum pernah melakukan transaksi di ShopEase.</p>
                <a href="<?= site_url('products') ?>" class="btn btn-primary btn-sm rounded-3 px-4">Belanja Sekarang</a>
            </div>
        <?php else: ?>
            <div class="se-card p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($o['order_number']) ?></td>
                                    <td><?= esc($o['order_date']) ?></td>
                                    <td class="fw-bold"><?= format_rupiah($o['total']) ?></td>
                                    <td><?= payment_status_badge($o['payment_status'] ?? 'unpaid') ?></td>
                                    <td><?= order_status_badge($o['order_status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= site_url('orders/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold">Lihat Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4 d-flex justify-content-center"><?= $pager->links('my_orders', 'default_full') ?></div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
