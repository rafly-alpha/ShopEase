<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase — Online Store') ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? 'ShopEase adalah aplikasi toko online modern berbasis CodeIgniter 4 untuk pengalaman belanja mudah, aman, dan nyaman.') ?>">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- ShopEase Custom Styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php $currentPage = $activePage ?? 'home'; ?>

    <!-- Navbar -->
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
                <button
                    class="btn btn-outline-primary position-relative rounded-3 px-3"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#demoCartOffcanvas"
                    aria-controls="demoCartOffcanvas"
                    aria-label="Buka Keranjang Belanja"
                >
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-xl-inline ms-1 small fw-semibold">Keranjang</span>
                    <span id="cartBadgeCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                </button>

                <?php if (session()->get('isLoggedIn')): ?>
                    <?php
                        $role = (string) session()->get('user_role');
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
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="min-width: 230px;">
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
                            <?php if ($role === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item py-2 small" href="<?= site_url('admin/users') ?>">
                                        <i class="bi bi-people me-2 text-primary"></i>Manajemen Pengguna
                                    </a>
                                </li>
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
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-secondary rounded-3 px-3 small fw-semibold">
                        Masuk
                    </a>
                    <a href="<?= site_url('register') ?>" class="btn btn-primary rounded-3 px-3 small fw-semibold d-none d-sm-inline-block">
                        Daftar
                    </a>
                <?php endif; ?>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="<?= site_url('/') ?>#kategori">
                            Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="<?= site_url('/') ?>#produk-unggulan">
                            Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">
                            Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="se-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="se-brand-icon">
                            <i class="bi bi-bag-heart-fill fs-5"></i>
                        </span>
                        <span class="fs-5 fw-bold text-white">ShopEase</span>
                    </div>
                    <p class="small mb-3">
                        Aplikasi toko online berbasis web yang dibangun dengan CodeIgniter 4 untuk menghadirkan pengalaman belanja online yang mudah, aman, dan terstruktur.
                    </p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">CodeIgniter 4</span>
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">Bootstrap 5</span>
                        <span class="badge bg-primary bg-opacity-25 text-info fw-semibold">MVC</span>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('/') ?>">Home</a></li>
                        <li><a href="<?= site_url('/') ?>#kategori">Kategori Pilihan</a></li>
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Produk Unggulan</a></li>
                        <li><a href="<?= site_url('about') ?>">About Us</a></li>
                        <li><a href="<?= site_url('contact') ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Kategori Populer</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Elektronik</a></li>
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Fashion</a></li>
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Aksesoris</a></li>
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Rumah Tangga</a></li>
                        <li><a href="<?= site_url('/') ?>#produk-unggulan">Kecantikan</a></li>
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
                <div>&copy; <?= date('Y') ?> <strong>ShopEase Online Store</strong>. Tugas Pertemuan 11 — Authentication &amp; RBAC (CodeIgniter 4).</div>
                <div>Mata uang: Rupiah (IDR) &bull; Versi 1.0</div>
            </div>
        </div>
    </footer>

    <!-- Offcanvas Demo Cart -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="demoCartOffcanvas" aria-labelledby="demoCartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="demoCartOffcanvasLabel">
                <i class="bi bi-cart3 text-primary me-2"></i>Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column bg-light">
            <div id="demoCartItems" class="flex-grow-1"></div>

            <div class="border-top pt-3 mt-3 bg-white p-3 rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Estimasi Total</span>
                    <span id="demoCartTotal" class="fs-5 fw-bold text-primary">Rp0</span>
                </div>
                <div class="d-grid gap-2">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary fw-semibold">
                        <i class="bi bi-bag-check me-1"></i>Lanjut ke Pemesanan
                    </a>
                    <button id="clearDemoCartBtn" type="button" class="btn btn-outline-secondary btn-sm">
                        Kosongkan Keranjang
                    </button>
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size: 0.72rem;">
                    *Pratinjau keranjang untuk halaman Landing Page (Pertemuan 10). Fitur checkout & login akan diintegrasikan pada tahap berikutnya.
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/shopease.js') ?>"></script>
</body>
</html>
