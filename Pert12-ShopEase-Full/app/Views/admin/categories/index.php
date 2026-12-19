<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h2 fw-bold mb-1">Manajemen Kategori</h1>
            <p class="text-white-50 small mb-0">Tambah, ubah, dan kelola kategori produk ShopEase.</p>
        </div>
        <a href="<?= site_url('admin/categories/create') ?>" class="btn se-btn-accent">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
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

        <div class="se-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Produk</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= esc($cat['id']) ?></td>
                                <td class="fw-bold"><?= esc($cat['name']) ?></td>
                                <td><code><?= esc($cat['slug']) ?></code></td>
                                <td><?= esc($cat['product_count']) ?> produk</td>
                                <td>
                                    <?= (int) $cat['is_active'] === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= site_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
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
