<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detail Pesanan <?= esc($order['order_number']) ?></h1>
            <p class="text-white-50 small mb-0">Tanggal Pemesanan: <?= esc($order['order_date']) ?></p>
        </div>
        <a href="<?= site_url('orders') ?>" class="btn btn-outline-light btn-sm rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat
        </a>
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
            <div class="col-lg-7">
                <!-- Rincian Item (Snapshot Harga & Nama) -->
                <div class="se-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">Rincian Item Pesanan</h5>
                        <div class="d-flex gap-2">
                            <?= payment_status_badge($payment['payment_status'] ?? 'unpaid') ?>
                            <?= order_status_badge($order['order_status']) ?>
                        </div>
                    </div>

                    <table class="table align-middle small mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Produk (Snapshot)</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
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

                    <div class="border-top pt-3 small">
                        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span><?= format_rupiah($order['subtotal']) ?></span></div>
                        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Ongkos Kirim</span><span><?= format_rupiah($order['shipping_cost']) ?></span></div>
                        <div class="d-flex justify-content-between fs-5 fw-bold text-primary"><span>Total</span><span><?= format_rupiah($order['total']) ?></span></div>
                    </div>
                </div>

                <!-- Alamat & Pengiriman -->
                <div class="se-card p-4">
                    <h5 class="fw-bold mb-3">Informasi Pengiriman</h5>
                    <?php if ($address): ?>
                        <div class="small mb-3">
                            <div class="fw-bold"><?= esc($address['recipient_name']) ?> (<?= esc($address['phone']) ?>)</div>
                            <div class="text-muted"><?= esc($address['address']) ?>, <?= esc($address['city']) ?>, <?= esc($address['province']) ?> <?= esc($address['postal_code']) ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="p-3 rounded-3 bg-light small d-grid gap-1">
                        <div>Status Pengiriman: <?= shipment_status_badge($shipment['shipment_status'] ?? 'pending') ?></div>
                        <div>Kurir: <strong><?= esc($shipment['courier'] ?: 'Belum ditentukan') ?></strong></div>
                        <div>Nomor Resi: <strong><?= esc($shipment['tracking_number'] ?: 'Belum tersedia') ?></strong></div>
                    </div>

                    <?php if ($order['order_status'] === 'shipped'): ?>
                        <form action="<?= site_url('orders/' . $order['id'] . '/complete') ?>" method="post" class="mt-3">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success fw-semibold w-100">
                                <i class="bi bi-check-circle me-1"></i>Konfirmasi Pesanan Diterima (Selesai)
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pembayaran Manual -->
            <div class="col-lg-5">
                <div class="se-card p-4">
                    <h5 class="fw-bold mb-2">Instruksi &amp; Bukti Pembayaran</h5>
                    <div class="alert alert-light border small mb-3">
                        <div class="fw-bold mb-1">Transfer Bank Manual (Contoh):</div>
                        <div>Bank BCA: <strong>1234-5678-90</strong> a.n. <strong>ShopEase Store</strong></div>
                        <div>Nominal Transfer: <strong class="text-primary"><?= format_rupiah($order['total']) ?></strong></div>
                    </div>

                    <?php if (! empty($payment['proof_file'])): ?>
                        <div class="mb-3">
                            <div class="small fw-semibold mb-2">Bukti Pembayaran Terunggah:</div>
                            <?php if (str_ends_with(strtolower($payment['proof_file']), '.pdf')): ?>
                                <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Lihat Bukti PDF
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank">
                                    <img src="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" alt="Bukti Pembayaran" class="img-fluid rounded-3 border" style="max-height: 240px;">
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)): ?>
                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                        <form action="<?= site_url('orders/' . $order['id'] . '/payment') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Metode Pembayaran</label>
                                <select name="method" class="form-select form-select-sm">
                                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                    <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                    <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                                    <option value="QRIS Manual">QRIS Manual</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Unggah Bukti Pembayaran (JPG/PNG/PDF, maks 2MB)</label>
                                <input type="file" name="proof_file" class="form-control form-control-sm <?= isset($errors['proof_file']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.pdf" required>
                                <?php if (isset($errors['proof_file'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['proof_file']) ?></div>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-upload me-1"></i>Kirim Bukti Pembayaran
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
