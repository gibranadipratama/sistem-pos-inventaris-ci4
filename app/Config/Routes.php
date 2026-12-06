<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Keamanan: Matikan Auto-Routing agar semua akses melewati rute resmi
$routes->setAutoRoute(false);

// Halaman awal langsung diarahkan ke Login
$routes->get('/', 'AuthController::index', ['as' => 'home']);

// =========================================================================
// MODUL AUTENTIKASI (Dikerjakan: Danar & Frilliant)
// =========================================================================
$routes->group('', static function ($routes) {
    $routes->get('login', 'AuthController::index', ['as' => 'login']);
    $routes->post('login', 'AuthController::attemptLogin', ['as' => 'login.process']);
    
    $routes->get('register', 'AuthController::register', ['as' => 'register']);
    $routes->post('register', 'AuthController::attemptRegister', ['as' => 'register.process']);
    
    $routes->get('logout', 'AuthController::logout', ['as' => 'logout']);
});

// =========================================================================
// MODUL ADMIN / OWNER (Namespace: App\Controllers\Admin)
// Catatan: Aktifkan 'filter' => 'auth:admin' setelah AuthFilter selesai dibuat Danar
// =========================================================================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin' /*, 'filter' => 'auth:admin' */], static function ($routes) {
    
    // Dashboard Laporan Penjualan (Damar & Frilliant)
    $routes->get('dashboard', 'DashboardController::index', ['as' => 'admin.dashboard']);

    // Manajemen Kategori Produk (Damar & Agiel)
    $routes->group('kategori', static function ($routes) {
        $routes->get('/', 'CategoryController::index', ['as' => 'admin.kategori.index']);
        $routes->post('simpan', 'CategoryController::store', ['as' => 'admin.kategori.store']);
        $routes->post('update/(:num)', 'CategoryController::update/$1', ['as' => 'admin.kategori.update']);
        $routes->post('hapus/(:num)', 'CategoryController::delete/$1', ['as' => 'admin.kategori.delete']);
    });

    // Manajemen Produk & Stok Inventaris (Damar & Agiel)
    $routes->group('produk', static function ($routes) {
        $routes->get('/', 'ProductController::index', ['as' => 'admin.produk.index']);
        $routes->post('simpan', 'ProductController::store', ['as' => 'admin.produk.store']);
        $routes->post('update/(:num)', 'ProductController::update/$1', ['as' => 'admin.produk.update']);
        $routes->post('hapus/(:num)', 'ProductController::delete/$1', ['as' => 'admin.produk.delete']);
    });

    // Manajemen Akun Pengguna (Danar & Agiel)
    $routes->group('user', static function ($routes) {
        $routes->get('/', 'UserController::index', ['as' => 'admin.user.index']);
        $routes->post('simpan', 'UserController::store', ['as' => 'admin.user.store']);
        $routes->post('update/(:num)', 'UserController::update/$1', ['as' => 'admin.user.update']);
        $routes->post('hapus/(:num)', 'UserController::delete/$1', ['as' => 'admin.user.delete']);
    });
});

// =========================================================================
// MODUL KASIR (Namespace: App\Controllers\Kasir)
// Catatan: Aktifkan 'filter' => 'auth:kasir' setelah AuthFilter selesai dibuat Danar
// =========================================================================
$routes->group('kasir', ['namespace' => 'App\Controllers\Kasir' /*, 'filter' => 'auth:kasir' */], static function ($routes) {
    
    // Halaman Transaksi Penjualan Kasir (Damar & Frilliant)
    $routes->get('transaksi', 'TransactionController::index', ['as' => 'kasir.transaksi']);
    $routes->post('transaksi/simpan', 'TransactionController::store', ['as' => 'kasir.transaksi.store']);
    
    // Cetak Struk Thermal (Damar & Agiel)
    $routes->get('transaksi/struk/(:num)', 'TransactionController::receipt/$1', ['as' => 'kasir.transaksi.struk']);

    // Riwayat Transaksi Kasir (Damar & Agiel)
    $routes->get('riwayat', 'TransactionController::history', ['as' => 'kasir.riwayat']);
});