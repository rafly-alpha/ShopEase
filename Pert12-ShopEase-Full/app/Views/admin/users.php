<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-danger fw-bold rounded-pill px-3 py-1 mb-2">ADMIN ONLY</span>
                <h1 class="h2 fw-bold mb-1">Manajemen Pengguna</h1>
                <p class="text-white-50 small mb-0">Kelola status aktif/nonaktif akun pengguna yang terdaftar di ShopEase.</p>
            </div>
            <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-light rounded-3 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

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
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="se-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= esc($u['id']) ?></td>
                                <td class="fw-semibold"><?= esc($u['name']) ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td><?= esc($u['phone'] ?: '-') ?></td>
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
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ((int) $u['id'] === (int) session()->get('user_id')): ?>
                                        <span class="text-muted fst-italic">Akun Anda</span>
                                    <?php else: ?>
                                        <form action="<?= site_url('admin/users/toggle/' . $u['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm <?= (int) $u['is_active'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                                <?= (int) $u['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
