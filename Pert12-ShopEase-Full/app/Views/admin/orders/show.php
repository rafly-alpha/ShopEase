<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $role = (string) session()->get('user_role'); ?>

<section class="se-page-header py-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Pesanan <?= esc($order['order_number']) ?></h1>
            <p class="text-white-50 small mb-0">Customer: <?= esc($order['customer_name']) ?> (<?= esc($order['customer_email']) ?>)</p>
        </div>
        <a href="<?= site_url('admin/orders') ?>" class="btn btn-outline-light btn-sm rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Daftar Pesanan
        </a>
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

        <div class="row g-4">
            <div class="col-lg-7">
                <!-- Item Pesanan -->
                <div class="se-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">Rincian Item (Snapshot)</h5>
                        <div class="d-flex gap-2">
                            <?= payment_status_badge($payment['payment_status'] ?? 'unpaid') ?>
                            <?= order_status_badge($order['order_status']) ?>
                        </div>
                    </div>
                    <table class="table align-middle small mb-3">
                        <thead class="table-light">
                            <tr><th>Produk</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($it['product_name']) ?></td>
                                    <td><?= format_rupiah($it['price']) ?></td>
                                    <td><?= esc($it['quantity']) ?></td>
                                    <td class="text-end fw-bold"><?= format_rupiah($it['subtotal']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="border-top pt-2 small">
                        <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= format_rupiah($order['subtotal']) ?></span></div>
                        <div class="d-flex justify-content-between"><span>Ongkos Kirim</span><span><?= format_rupiah($order['shipping_cost']) ?></span></div>
                        <div class="d-flex justify-content-between fs-5 fw-bold text-primary mt-1"><span>Total</span><span><?= format_rupiah($order['total']) ?></span></div>
                    </div>
                </div>

                <!-- Alamat Tujuan -->
                <div class="se-card p-4">
                    <h6 class="fw-bold mb-2">Alamat Tujuan &amp; Catatan</h6>
                    <?php if ($address): ?>
                        <div class="small text-muted mb-2">
                            <strong><?= esc($address['recipient_name']) ?></strong> (<?= esc($address['phone']) ?>)<br>
                            <?= esc($address['address']) ?>, <?= esc($address['city']) ?>, <?= esc($address['province']) ?> <?= esc($address['postal_code']) ?>
                        </div>
                    <?php endif; ?>
                    <div class="small">Catatan Customer: <em><?= esc($order['notes'] ?: '-') ?></em></div>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Verifikasi Pembayaran (Admin Only — BR-007) -->
                <div class="se-card p-4 mb-4">
                    <h5 class="fw-bold mb-2">Verifikasi Pembayaran</h5>
                    <div class="small mb-3">
                        <div>Metode: <strong><?= esc($payment['method'] ?? '-') ?></strong></div>
                        <div>Status: <?= payment_status_badge($payment['payment_status'] ?? 'unpaid') ?></div>
                        <?php if (! empty($payment['verified_at'])): ?>
                            <div class="text-muted mt-1">Diverifikasi pada: <?= esc($payment['verified_at']) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if (! empty($payment['proof_file'])): ?>
                        <div class="mb-3">
                            <?php if (str_ends_with(strtolower($payment['proof_file']), '.pdf')): ?>
                                <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Buka Bukti PDF</a>
                            <?php else: ?>
                                <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank">
                                    <img src="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" alt="Bukti Bayar" class="img-fluid rounded-3 border" style="max-height: 200px;">
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light border small text-muted mb-3">Customer belum mengunggah bukti pembayaran.</div>
                    <?php endif; ?>

                    <?php if ($role === 'admin'): ?>
                        <div class="d-flex gap-2">
                            <form action="<?= site_url('admin/orders/' . $order['id'] . '/verify') ?>" method="post" class="flex-grow-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i>Terima Pembayaran
                                </button>
                            </form>
                            <form action="<?= site_url('admin/orders/' . $order['id'] . '/verify') ?>" method="post" class="flex-grow-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                                    <i class="bi bi-x-lg me-1"></i>Tolak Bukti
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning small mb-0">Verifikasi pembayaran hanya dapat dilakukan oleh role <strong>Administrator</strong> (BR-007).</div>
                    <?php endif; ?>
                </div>

                <!-- Pengiriman & Status Pesanan (Admin & Operator) -->
                <div class="se-card p-4">
                    <h5 class="fw-bold mb-3">Pengiriman &amp; Pembaruan Status</h5>
                    <form action="<?= site_url('admin/orders/' . $order['id'] . '/shipment') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Kurir</label>
                            <input type="text" name="courier" class="form-control form-control-sm" value="<?= esc($shipment['courier'] ?? '') ?>" placeholder="JNE / J&amp;T / SiCepat / Pos Indonesia">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control form-control-sm" value="<?= esc($shipment['tracking_number'] ?? '') ?>" placeholder="Contoh: JNE1234567890">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Status Pengiriman</label>
                            <select name="shipment_status" class="form-select form-select-sm">
                                <?php foreach (['pending', 'packing', 'shipped', 'delivered'] as $ss): ?>
                                    <option value="<?= $ss ?>" <?= ($shipment['shipment_status'] ?? 'pending') === $ss ? 'selected' : '' ?>><?= $ss ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status Pesanan</label>
                            <select name="order_status" class="form-select form-select-sm">
                                <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $os): ?>
                                    <option value="<?= $os ?>" <?= $order['order_status'] === $os ? 'selected' : '' ?>><?= $os ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Simpan Pembaruan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
