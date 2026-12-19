<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $isEdit = ! empty($product); ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="se-card p-4">
                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                    <form action="<?= $isEdit ? site_url('admin/products/update/' . $product['id']) : site_url('admin/products/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Nama Produk *</label>
                                <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $product['name'] ?? '') ?>" required>
                                <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= esc($errors['name']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Kategori *</label>
                                <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= esc($c['id']) ?>" <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>>
                                            <?= esc($c['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Harga (IDR) *</label>
                                <input type="number" name="price" min="0" step="100" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= old('price', isset($product['price']) ? (int) $product['price'] : '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Stok *</label>
                                <input type="number" name="stock" min="0" class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>" value="<?= old('stock', $product['stock'] ?? 0) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Status *</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?= old('status', $product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="inactive" <?= old('status', $product['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Deskripsi Produk</label>
                                <textarea name="description" class="form-control" rows="4"><?= old('description', $product['description'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Gambar Produk (JPG/PNG/WebP, maks 2MB)</label>
                                <input type="file" name="image" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp">
                                <?php if (isset($errors['image'])): ?><div class="invalid-feedback"><?= esc($errors['image']) ?></div><?php endif; ?>
                                <?php if ($isEdit && ! empty($product['image'])): ?>
                                    <div class="mt-2">
                                        <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="" class="rounded-3 border" style="max-height: 120px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12 pt-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary fw-semibold px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
                                <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
