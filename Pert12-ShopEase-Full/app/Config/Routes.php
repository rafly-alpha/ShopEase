<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman Publik & Katalog
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::submitContact');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');

// Authentication (Guest Only)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});

// Logout (Authenticated Users)
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Customer Area (Role: customer)
$routes->group('', ['filter' => ['auth', 'role:customer']], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::dashboard');

    // Keranjang Belanja
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    // Checkout & Alamat
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/address', 'CheckoutController::storeAddress');
    $routes->post('checkout', 'CheckoutController::process');

    // Riwayat & Detail Pesanan + Pembayaran
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::complete/$1');
});

// Admin & Operator Area (Role: admin, operator)
$routes->group('admin', ['filter' => ['auth', 'role:admin,operator']], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:num)/shipment', 'Admin\OrderController::updateShipment/$1');
});

// Admin-Only Area (Role: admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    // CRUD Kategori
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // CRUD Produk
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'Admin\ProductController::delete/$1');

    // Verifikasi Pembayaran (Hanya Admin — BR-007)
    $routes->post('orders/(:num)/verify', 'Admin\OrderController::verifyPayment/$1');

    // Laporan Penjualan
    $routes->get('reports', 'Admin\ReportController::index');

    // Manajemen Pengguna
    $routes->get('users', 'Admin\DashboardController::users');
    $routes->post('users/toggle/(:num)', 'Admin\DashboardController::toggleStatus/$1');
});
