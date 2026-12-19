<?php
$role = (string) session()->get('user_role');
$ap   = $activePage ?? '';
?>
<div class="bg-white border-bottom py-2">
    <div class="container">
        <ul class="nav nav-pills small gap-1 flex-wrap">
            <li class="nav-item">
                <a class="nav-link <?= $ap === 'admin_dashboard' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                </a>
            </li>
            <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $ap === 'admin_categories' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/categories') ?>">
                        <i class="bi bi-tags me-1"></i>Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $ap === 'admin_products' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/products') ?>">
                        <i class="bi bi-box-seam me-1"></i>Produk
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?= $ap === 'admin_orders' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/orders') ?>">
                    <i class="bi bi-bag-check me-1"></i>Pesanan
                </a>
            </li>
            <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $ap === 'admin_reports' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/reports') ?>">
                        <i class="bi bi-graph-up me-1"></i>Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $ap === 'admin_users' ? 'active' : 'text-dark' ?>" href="<?= site_url('admin/users') ?>">
                        <i class="bi bi-people me-1"></i>Pengguna
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
