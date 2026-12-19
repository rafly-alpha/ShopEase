<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center align-items-start g-4">
            <div class="col-lg-5">
                <div class="se-card p-4 p-md-5 shadow-sm">
                    <div class="text-center mb-4">
                        <span class="se-brand-icon mb-3" style="width: 52px; height: 52px;">
                            <i class="bi bi-shield-lock-fill fs-4"></i>
                        </span>
                        <h2 class="fw-bold mb-1">Masuk ke ShopEase</h2>
                        <p class="text-muted small mb-0">Gunakan akun Anda untuk mengakses dashboard &amp; layanan belanja.</p>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                    <form action="<?= site_url('login') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-semibold small">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                <input
                                    type="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    id="loginEmail"
                                    name="email"
                                    value="<?= old('email') ?>"
                                    placeholder="nama@shopease.id"
                                    required
                                    autofocus
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input
                                    type="password"
                                    class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                    id="loginPassword"
                                    name="password"
                                    placeholder="Masukkan password"
                                    required
                                >
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold rounded-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                            </button>
                        </div>
                    </form>

                    <div class="text-center small text-muted pt-3 border-top">
                        Belum punya akun customer?
                        <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Daftar di sini</a>
                    </div>
                </div>
            </div>

            <!-- Akun Demo Praktikum -->
            <div class="col-lg-4">
                <div class="se-card p-4 bg-white">
                    <span class="se-section-eyebrow">Pengujian Role (RBAC)</span>
                    <h5 class="fw-bold mb-2">Akun Demo Praktikum</h5>
                    <p class="text-muted small mb-3">
                        Klik salah satu peran di bawah untuk mengisi email &amp; password otomatis dari <code>UserSeeder</code>:
                    </p>

                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-danger text-start p-3 rounded-3 demo-fill-btn" data-email="admin@shopease.id" data-pass="Admin123!">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold small"><i class="bi bi-shield-check me-2"></i>Administrator</span>
                                <span class="badge bg-danger">admin</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.78rem;">admin@shopease.id &bull; Admin123!</div>
                        </button>

                        <button type="button" class="btn btn-outline-warning text-dark text-start p-3 rounded-3 demo-fill-btn" data-email="operator@shopease.id" data-pass="Operator123!">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold small"><i class="bi bi-box-seam me-2"></i>Operator Toko</span>
                                <span class="badge bg-warning text-dark">operator</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.78rem;">operator@shopease.id &bull; Operator123!</div>
                        </button>

                        <button type="button" class="btn btn-outline-primary text-start p-3 rounded-3 demo-fill-btn" data-email="customer@shopease.id" data-pass="Customer123!">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold small"><i class="bi bi-person-heart me-2"></i>Customer</span>
                                <span class="badge bg-primary">customer</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.78rem;">customer@shopease.id &bull; Customer123!</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('toggleLoginPassword');
    const passInput = document.getElementById('loginPassword');
    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    }

    document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('loginEmail').value = btn.getAttribute('data-email');
            document.getElementById('loginPassword').value = btn.getAttribute('data-pass');
        });
    });
});
</script>

<?= $this->endSection() ?>
