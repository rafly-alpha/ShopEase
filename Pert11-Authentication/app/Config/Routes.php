<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman Publik (Landing Page)
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::submitContact');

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
});

// Admin & Operator Area (Role: admin, operator)
$routes->group('admin', ['filter' => ['auth', 'role:admin,operator']], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
});

// Admin-Only Area (Role: admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('users', 'Admin\DashboardController::users');
    $routes->post('users/toggle/(:num)', 'Admin\DashboardController::toggleStatus/$1');
});
