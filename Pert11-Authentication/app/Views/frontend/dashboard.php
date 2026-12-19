<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2">Area Customer</span>
                <h1 class="h2 fw-bold mb-1">Halo, <?= esc($user['name'] ?? session()->get('user_name')) ?>!</h1>
                <p class="text-white-50 small mb-0">Anda berhasil login menggunakan sistem autentikasi berbasis session CodeIgniter 4.</p>
            </div>
            <a href="<?= site_url('/') ?>#produk-unggulan" class="btn se-btn-accent">
                <i class="bi bi-bag me-1"></i>Mulai Belanja
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-shield-x me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="se-card p-4 h-100">
                    <span class="se-section-eyebrow">Profil Akun</span>
                    <h5 class="fw-bold mb-3">Informasi Pengguna</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Nama Lengkap</span>
                            <span class="fw-semibold"><?= esc($user['name'] ?? '-') ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold"><?= esc($user['email'] ?? '-') ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">No. Telepon</span>
                            <span class="fw-semibold"><?= esc($user['phone'] ?? 'Belum diisi') ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Role / Peran</span>
                            <span class="badge bg-primary text-uppercase"><?= esc($user['role'] ?? 'customer') ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Status Akun</span>
                            <span class="badge bg-success">Aktif</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Terdaftar Sejak</span>
                            <span class="fw-semibold"><?= esc($user['created_at'] ?? '-') ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="se-card p-4 mb-4">
                    <span class="se-section-eyebrow">Status Autentikasi</span>
                    <h5 class="fw-bold mb-2">Hak Akses Customer (RBAC)</h5>
                    <p class="text-muted small mb-3">
                        Halaman ini dilindungi oleh <code>AuthFilter</code> dan <code>RoleFilter (role:customer)</code>. Sesuai aturan bisnis PRD ShopEase, customer hanya dapat mengakses fitur belanja miliknya dan tidak dapat membuka halaman Admin.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= site_url('/') ?>#produk-unggulan" class="btn btn-primary btn-sm fw-semibold">
                            <i class="bi bi-grid me-1"></i>Lihat Katalog
                        </a>
                        <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                            <i class="bi bi-shield-exclamation me-1"></i>Uji Akses Halaman Admin (Ditolak)
                        </a>
                    </div>
                </div>

                <div class="se-card p-4">
                    <h6 class="fw-bold mb-2"><i class="bi bi-receipt text-primary me-2"></i>Riwayat Pesanan Saya</h6>
                    <p class="text-muted small mb-0">
                        Belum ada pesanan tercatat. Fitur keranjang permanen, checkout, dan upload bukti pembayaran akan diintegrasikan pada tahap transaksi berikutnya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
