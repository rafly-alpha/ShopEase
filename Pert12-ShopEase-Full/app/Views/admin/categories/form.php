<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $isEdit = ! empty($category); ?>

<section class="se-page-header py-4">
    <div class="container">
        <h1 class="h2 fw-bold mb-1"><?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h1>
    </div>
</section>

<?= view('admin/partials/nav', ['activePage' => $activePage]) ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="se-card p-4">
                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                    <form action="<?= $isEdit ? site_url('admin/categories/update/' . $category['id']) : site_url('admin/categories/store') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kategori *</label>
                            <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $category['name'] ?? '') ?>" required>
                            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= esc($errors['name']) ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"><?= old('description', $category['description'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= (string) old('is_active', $category['is_active'] ?? '1') === '1' ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= (string) old('is_active', $category['is_active'] ?? '1') === '0' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-semibold px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
                            <a href="<?= site_url('admin/categories') ?>" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
