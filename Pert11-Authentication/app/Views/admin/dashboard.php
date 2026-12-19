<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $currentRole = (string) session()->get('user_role'); ?>

<section class="se-page-header py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge <?= $currentRole === 'admin' ? 'bg-danger' : 'bg-warning text-dark' ?> fw-bold rounded-pill px-3 py-1 mb-2 text-uppercase">
                    Panel <?= esc($currentRole) ?>
                </span>
                <h1 class="h2 fw-bold mb-1">Dashboard <?= ucfirst(esc($currentRole)) ?> ShopEase</h1>
                <p class="text-white-50 small mb-0">
                    Selamat datang, <?= esc(session()->get('user_name')) ?> (<?= esc(session()->get('user_email')) ?>).
                </p>
            </div>
            <?php if ($currentRole === 'admin'): ?>
                <a href="<?= site_url('admin/users') ?>" class="btn se-btn-accent">
                    <i class="bi bi-people-fill me-1"></i>Kelola Pengguna
                </a>
            <?php endif; ?>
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

        <!-- Statistik Pengguna -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Total Pengguna</div>
                    <div class="fs-2 fw-bold text-primary"><?= esc($stats['total_users']) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Customer</div>
                    <div class="fs-2 fw-bold text-success"><?= esc($stats['total_customers']) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Operator Toko</div>
                    <div class="fs-2 fw-bold text-warning"><?= esc($stats['total_operators']) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="se-card p-3">
                    <div class="text-muted small fw-semibold">Administrator</div>
                    <div class="fs-2 fw-bold text-danger"><?= esc($stats['total_admins']) ?></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Tabel Pengguna Terbaru -->
            <div class="col-lg-8">
                <div class="se-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Pengguna Terdaftar di <code>db_shopease</code></h5>
                        <?php if ($currentRole === 'admin'): ?>
                            <a href="<?= site_url('admin/users') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                        <?php endif; ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $u): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($u['name']) ?></td>
                                        <td><?= esc($u['email']) ?></td>
                                        <td>
                                            <?php
                                                $badge = match ($u['role']) {
                                                    'admin'    => 'bg-danger',
                                                    'operator' => 'bg-warning text-dark',
                                                    default    => 'bg-primary',
                                                };
                                            ?>
                                            <span class="badge <?= $badge ?> text-uppercase"><?= esc($u['role']) ?></span>
                                        </td>
                                        <td>
                                            <?php if ((int) $u['is_active'] === 1): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RBAC Info -->
            <div class="col-lg-4">
                <div class="se-card p-4 h-100">
                    <span class="se-section-eyebrow">Proteksi Akses</span>
                    <h5 class="fw-bold mb-2">Kontrol Role (RBAC)</h5>
                    <p class="text-muted small">
                        Halaman <code>/admin/dashboard</code> hanya dapat dibuka oleh role <strong>admin</strong> dan <strong>operator</strong> melalui <code>RoleFilter</code>.
                    </p>
                    <ul class="list-unstyled small d-grid gap-2 mb-3">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Admin:</strong> Akses penuh termasuk <code>/admin/users</code>.</li>
                        <li><i class="bi bi-check-circle-fill text-warning me-2"></i><strong>Operator:</strong> Akses operasional, ditolak pada <code>/admin/users</code>.</li>
                        <li><i class="bi bi-x-circle-fill text-danger me-2"></i><strong>Customer:</strong> Ditolak pada seluruh rute <code>/admin/*</code>.</li>
                    </ul>
                    <?php if ($currentRole === 'operator'): ?>
                        <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                            <i class="bi bi-shield-exclamation me-1"></i>Uji Akses Admin-Only (/admin/users)
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
