<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase — Online Store') ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? 'ShopEase adalah aplikasi toko online modern berbasis CodeIgniter 4.') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php
        $currentPage = $activePage ?? 'home';
        $isLoggedIn  = (bool) session()->get('isLoggedIn');
        $role        = (string) session()->get('user_role');
        $cartCount   = current_cart_count();
    ?>

    <nav class="navbar navbar-expand-lg sticky-top se-navbar py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="<?= site_url('/') ?>">
                <span class="se-brand-icon">
                    <i class="bi bi-bag-heart-fill fs-5"></i>
                </span>
                <span>
                    ShopEase
                    <small class="d-block fw-medium text-muted" style="font-size: 0.7rem; line-height: 1;">Online Store</small>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <?php if (! $isLoggedIn || $role === 'customer'): ?>
                    <a
                        href="<?= $isLoggedIn ? site_url('cart') : site_url('login') ?>"
                        class="btn btn-outline-primary position-relative rounded-3 px-3"
                        aria-label="Keranjang Belanja"
                    >
                        <i class="bi bi-cart3"></i>
                        <span class="d-none d-xl-inline ms-1 small fw-semibold">Keranjang</span>
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>

                <?php if ($isLoggedIn): ?>
                    <?php
                        $dashboardUrl = in_array($role, ['admin', 'operator'], true) ? site_url('admin/dashboard') : site_url('dashboard');
                        $roleBadgeClass = match ($role) {
                            'admin'    => 'bg-danger',
                            'operator' => 'bg-warning text-dark',
                            default    => 'bg-primary',
                        };
                    ?>
                    <div class="dropdown">
                        <button class="btn btn-primary rounded-3 px-3 dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span class="d-none d-md-inline small fw-semibold"><?= esc(session()->get('user_name')) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="min-width: 240px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold small"><?= esc(session()->get('user_name')) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= esc(session()->get('user_email')) ?></div>
                                <span class="badge <?= $roleBadgeClass ?> mt-1 text-uppercase" style="font-size: 0.68rem;"><?= esc($role) ?></span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 small" href="<?= $dashboardUrl ?>">
                                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard <?= ucfirst($role) ?>
                                </a>
                            </li>
                            <?php if ($role === 'customer'): ?>
                                <li><a class="dropdown-item py-2 small" href="<?= site_url('cart') ?>"><i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja</a></li>
                                <li><a class="dropdown-item py-2 small" href="<?= site_url('orders') ?>"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat Pesanan</a></li>
                            <?php else: ?>
                                <?php if ($role === 'admin'): ?>
                                    <li><a class="dropdown-item py-2 small" href="<?= site_url('admin/categories') ?>"><i class="bi bi-tags me-2 text-primary"></i>CRUD Kategori</a></li>
                                    <li><a class="dropdown-item py-2 small" href="<?= site_url('admin/products') ?>"><i class="bi bi-box-seam me-2 text-primary"></i>CRUD Produk</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-2 small" href="<?= site_url('admin/orders') ?>"><i class="bi bi-bag-check me-2 text-primary"></i>Kelola Pesanan</a></li>
                                <?php if ($role === 'admin'): ?>
                                    <li><a class="dropdown-item py-2 small" href="<?= site_url('admin/reports') ?>"><i class="bi bi-graph-up me-2 text-primary"></i>Laporan Penjualan</a></li>
                                    <li><a class="dropdown-item py-2 small" href="<?= site_url('admin/users') ?>"><i class="bi bi-people me-2 text-primary"></i>Manajemen Pengguna</a></li>
                                <?php endif; ?>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li class="px-2 pb-1">
                                <form action="<?= site_url('logout') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger fw-semibold rounded-2 py-2 small">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-secondary rounded-3 px-3 small fw-semibold">Masuk</a>
                    <a href="<?= site_url('register') ?>" class="btn btn-primary rounded-3 px-3 small fw-semibold d-none d-sm-inline-block">Daftar</a>
                <?php endif; ?>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'catalog' ? 'active' : '' ?>" href="<?= site_url('products') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Contact</a>
                    </li>
                    <?php if ($isLoggedIn && in_array($role, ['admin', 'operator'], true)): ?>
                        <li class="nav-item">
                            <a class="nav-link se-nav-link <?= str_starts_with($currentPage, 'admin_') ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>">
                                <i class="bi bi-shield-lock me-1"></i>Panel <?= ucfirst($role) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="se-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="se-brand-icon"><i class="bi bi-bag-heart-fill fs-5"></i></span>
                        <span class="fs-5 fw-bold text-white">ShopEase</span>
                    </div>
                    <p class="small mb-3">
                        Aplikasi toko online lengkap berbasis CodeIgniter 4, MySQL, dan Bootstrap 5 dengan katalog terpusat, keranjang, checkout transaksional, verifikasi pembayaran, dan manajemen pengiriman.
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">CodeIgniter 4</span>
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">MySQL (10 Tabel)</span>
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">RBAC + CRUD</span>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('/') ?>">Home</a></li>
                        <li><a href="<?= site_url('products') ?>">Katalog Produk</a></li>
                        <li><a href="<?= site_url('about') ?>">About Us</a></li>
                        <li><a href="<?= site_url('contact') ?>">Contact</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Layanan Pelanggan</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('login') ?>">Masuk / Login</a></li>
                        <li><a href="<?= site_url('register') ?>">Daftar Customer</a></li>
                        <li><a href="<?= site_url('cart') ?>">Keranjang Belanja</a></li>
                        <li><a href="<?= site_url('orders') ?>">Riwayat Pesanan</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Kontak Toko (Contoh)</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><i class="bi bi-geo-alt me-2 text-primary"></i>Jl. Teknologi Web No. 10, Surabaya</li>
                        <li><i class="bi bi-envelope me-2 text-primary"></i>halo@shopease.id</li>
                        <li><i class="bi bi-telephone me-2 text-primary"></i>(021) 555-0192</li>
                        <li><i class="bi bi-clock me-2 text-primary"></i>Senin - Sabtu, 08.00 - 20.00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-secondary gap-2">
                <div>&copy; <?= date('Y') ?> <strong>ShopEase Online Store</strong>. Sistem E-Commerce Lengkap — CodeIgniter 4.</div>
                <div>Mata uang: Rupiah (IDR) &bull; Versi 1.0</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
