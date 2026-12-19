<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-header py-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h2 fw-bold mb-1">Manajemen Produk</h1>
            <p class="text-white-50 small mb-0">CRUD produk lengkap dengan upload gambar, manajemen stok, dan status aktif/nonaktif.</p>
        </div>
        <a href="<?= site_url('admin/products/create') ?>" class="btn se-btn-accent">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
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

        <!-- Filter -->
        <form action="<?= site_url('admin/products') ?>" method="get" class="se-card p-3 mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($filters['q']) ?>" placeholder="Cari nama produk...">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= esc($c['id']) ?>" <?= $filters['category_id'] === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Filter</button>
                </div>
            </div>
        </form>

        <div class="se-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga (IDR)</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (! empty($p['image'])): ?>
                                            <img src="<?= base_url('uploads/products/' . $p['image']) ?>" alt="" class="rounded-2 object-fit-cover" style="width: 42px; height: 42px;">
                                        <?php else: ?>
                                            <div class="rounded-2 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 42px; height: 42px;"><i class="bi bi-image"></i></div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-bold"><?= esc($p['name']) ?></div>
                                            <code style="font-size: 0.72rem;"><?= esc($p['slug']) ?></code>
                                        </div>
                                    </div>
                                </td>
                                <td><?= esc($p['category_name']) ?></td>
                                <td class="fw-bold text-primary"><?= format_rupiah($p['price']) ?></td>
                                <td><?= esc($p['stock']) ?></td>
                                <td><?= $p['status'] === 'active' ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td class="text-end">
                                    <a href="<?= site_url('admin/products/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="<?= site_url('admin/products/delete/' . $p['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus/nonaktifkan produk ini?');">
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

        <div class="mt-4 d-flex justify-content-center"><?= $pager->links('products', 'default_full') ?></div>
    </div>
</section>

<?= $this->endSection() ?>
