<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="se-card p-4 p-md-5 shadow-sm">
                    <div class="text-center mb-4">
                        <span class="se-brand-icon mb-3" style="width: 52px; height: 52px;">
                            <i class="bi bi-person-plus-fill fs-4"></i>
                        </span>
                        <h2 class="fw-bold mb-1">Buat Akun Customer</h2>
                        <p class="text-muted small mb-0">Daftar gratis untuk mulai berbelanja dan memantau pesanan di ShopEase.</p>
                    </div>

                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                    <form action="<?= site_url('register') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="regName" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                    id="regName"
                                    name="name"
                                    value="<?= old('name') ?>"
                                    placeholder="Contoh: Siti Rahmawati"
                                    required
                                >
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="regEmail" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    id="regEmail"
                                    name="email"
                                    value="<?= old('email') ?>"
                                    placeholder="siti@contoh.com"
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="regPhone" class="form-label fw-semibold small">Nomor HP (Opsional)</label>
                                <input
                                    type="text"
                                    class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                                    id="regPhone"
                                    name="phone"
                                    value="<?= old('phone') ?>"
                                    placeholder="0812xxxxxxxx"
                                >
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['phone']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="regPassword" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                                <input
                                    type="password"
                                    class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                    id="regPassword"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                >
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="regPasswordConfirm" class="form-label fw-semibold small">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input
                                    type="password"
                                    class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                                    id="regPasswordConfirm"
                                    name="password_confirm"
                                    placeholder="Ulangi password"
                                    required
                                >
                                <?php if (isset($errors['password_confirm'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password_confirm']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <div class="alert alert-light border small text-muted mb-2 py-2">
                                    <i class="bi bi-lock-fill text-primary me-1"></i>
                                    Password disimpan menggunakan hashing aman (<code>PASSWORD_DEFAULT / Bcrypt</code>), bukan teks biasa.
                                </div>
                            </div>

                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-primary py-2 fw-semibold rounded-3">
                                    <i class="bi bi-check2-circle me-2"></i>Daftar Akun
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="text-center small text-muted pt-3 mt-3 border-top">
                        Sudah memiliki akun?
                        <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
