<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Checkout Pesanan</h1>
        <p class="text-white-50 small mb-0">Pilih alamat pengiriman dan konfirmasi pesanan Anda. Total dihitung ulang secara aman di server.</p>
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
                <!-- Pilih Alamat + Form Checkout -->
                <form action="<?= site_url('checkout') ?>" method="post" id="checkoutForm" class="se-card p-4 mb-4">
                    <?= csrf_field() ?>
                    <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt text-primary me-2"></i>1. Pilih Alamat Pengiriman</h5>

                    <?php if (empty($addresses)): ?>
                        <div class="alert alert-warning small">Belum ada alamat tersimpan. Silakan tambahkan alamat baru pada formulir di bawah.</div>
                    <?php else: ?>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach ($addresses as $idx => $addr): ?>
                                <label class="border rounded-3 p-3 d-flex gap-3 align-items-start" style="cursor: pointer;">
                                    <input type="radio" name="address_id" value="<?= esc($addr['id']) ?>" class="form-check-input mt-1" <?= $idx === 0 ? 'checked' : '' ?> required>
                                    <div class="small">
                                        <div class="fw-bold"><?= esc($addr['recipient_name']) ?> <span class="text-muted fw-normal">(<?= esc($addr['phone']) ?>)</span></div>
                                        <div class="text-muted"><?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>, <?= esc($addr['province']) ?> <?= esc($addr['postal_code']) ?></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <h5 class="fw-bold mb-2"><i class="bi bi-chat-left-text text-primary me-2"></i>2. Catatan Pesanan (Opsional)</h5>
                    <textarea name="notes" class="form-control mb-3" rows="2" placeholder="Misal: Tolong bungkus dengan bubble wrap tambahan..."></textarea>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold rounded-3" <?= empty($addresses) ? 'disabled' : '' ?>>
                        <i class="bi bi-bag-check me-2"></i>Buat Pesanan Sekarang (<?= format_rupiah($total) ?>)
                    </button>
                </form>

                <!-- Tambah Alamat Baru -->
                <div class="se-card p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Alamat Pengiriman Baru</h6>
                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                    <form action="<?= site_url('checkout/address') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Penerima</label>
                                <input type="text" name="recipient_name" class="form-control form-control-sm" value="<?= old('recipient_name', session()->get('user_name')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">No. Telepon</label>
                                <input type="text" name="phone" class="form-control form-control-sm" value="<?= old('phone', session()->get('user_phone')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Alamat Lengkap</label>
                                <textarea name="address" class="form-control form-control-sm" rows="2" required><?= old('address') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kota/Kabupaten</label>
                                <input type="text" name="city" class="form-control form-control-sm" value="<?= old('city') ?>" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Provinsi</label>
                                <input type="text" name="province" class="form-control form-control-sm" value="<?= old('province') ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control form-control-sm" value="<?= old('postal_code') ?>" required>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold">Simpan Alamat</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="se-card p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <ul class="list-group list-group-flush small mb-3">
                        <?php foreach ($items as $item): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <div>
                                    <div class="fw-semibold"><?= esc($item['name']) ?></div>
                                    <div class="text-muted"><?= esc($item['quantity']) ?> x <?= format_rupiah($item['price']) ?></div>
                                </div>
                                <span class="fw-bold"><?= format_rupiah($item['subtotal']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-semibold"><?= format_rupiah($subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-3 pb-3 border-bottom">
                        <span class="text-muted">Ongkos Kirim (Flat)</span>
                        <span class="fw-semibold"><?= format_rupiah($shippingCost) ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fs-4 fw-bold text-primary"><?= format_rupiah($total) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
