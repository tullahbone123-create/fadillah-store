<?php
/**
 * Front Controller & Pendaftaran Rute — FADILLAH STORE
 * Lokasi: index.php
 */

declare(strict_types=1);

require_once __DIR__ . '/app/config/Config.php';
require_once __DIR__ . '/app/core/Helpers.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Router.php';

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

Auth::initSession();

$router = new Router();

// Rute Autentikasi
$router->get('/', 'AuthController', 'home');
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->post('/logout', 'AuthController', 'logout');

// Rute Dashboard (Terproteksi Role)
$router->get('/dashboard/admin', 'DashboardController', 'admin');
$router->get('/dashboard/kasir', 'DashboardController', 'kasir');

// Rute Kategori Pakaian (Tahap 5 — Khusus Admin)
$router->get('/categories', 'CategoryController', 'index');
$router->get('/categories/create', 'CategoryController', 'create');
$router->post('/categories/store', 'CategoryController', 'store');
$router->get('/categories/edit', 'CategoryController', 'edit');
$router->post('/categories/update', 'CategoryController', 'update');
$router->post('/categories/delete', 'CategoryController', 'delete');

// Rute Data Produk (Tahap 5 — Lihat untuk Admin & Kasir; CRUD Khusus Admin)
$router->get('/products', 'ProductController', 'index');
$router->get('/products/show', 'ProductController', 'show');
$router->get('/products/create', 'ProductController', 'create');
$router->post('/products/store', 'ProductController', 'store');
$router->get('/products/edit', 'ProductController', 'edit');
$router->post('/products/update', 'ProductController', 'update');
$router->post('/products/delete', 'ProductController', 'delete');

// Rute Variasi Produk (Tahap 5 — Khusus Admin)
$router->post('/variants/store', 'VariantController', 'store');
$router->get('/variants/edit', 'VariantController', 'edit');
$router->post('/variants/update', 'VariantController', 'update');
$router->post('/variants/delete', 'VariantController', 'delete');

// Rute Manajemen & Pencarian Stok (Tahap 5 — Pencarian untuk Admin & Kasir; Penyesuaian Khusus Admin)
$router->get('/stocks', 'StockController', 'index');
$router->get('/stocks/adjust', 'StockController', 'adjustForm');
$router->post('/stocks/adjust', 'StockController', 'adjust');

// Rute Transaksi & Riwayat Penjualan Tunai (Tahap 6 & 7 — Admin & Kasir sesuai role)
$router->get('/sales/create', 'SaleController', 'create');
$router->post('/sales/store', 'SaleController', 'store');
$router->get('/sales/show', 'SaleController', 'show');
$router->get('/sales/history', 'SaleController', 'history');

// Rute Laporan & Rekapitulasi (Tahap 7 — Khusus Admin)
$router->get('/reports', 'ReportController', 'index');
$router->get('/reports/sales', 'ReportController', 'sales');
$router->get('/reports/sales/export-excel', 'ReportController', 'exportSalesExcel');
$router->get('/reports/sales/export-pdf', 'ReportController', 'exportSalesPdf');
$router->get('/reports/top-products', 'ReportController', 'topProducts');
$router->get('/reports/stocks', 'ReportController', 'stocks');
$router->get('/reports/stocks/export-excel', 'ReportController', 'exportStocksExcel');
$router->get('/reports/stocks/export-pdf', 'ReportController', 'exportStocksPdf');
$router->get('/reports/stock-movements', 'ReportController', 'stockMovements');

// Rute Manajemen Akun Kasir (Tahap 3 — Khusus Admin)
$router->get('/users', 'UserController', 'index');
$router->get('/users/create', 'UserController', 'create');
$router->post('/users/store', 'UserController', 'store');
$router->get('/users/edit', 'UserController', 'edit');
$router->post('/users/update', 'UserController', 'update');
$router->post('/users/toggle-status', 'UserController', 'toggleStatus');

try {
    $router->dispatch();
} catch (Throwable $e) {
    error_log('[FADILLAH STORE][APP ERROR] ' . $e->getMessage());
    http_response_code(500);
    echo '<!doctype html><html lang="id"><head><meta charset="UTF-8"><title>Kesalahan Sistem</title></head>';
    echo '<body style="font-family:sans-serif;padding:40px;background:#F5F7FA;color:#172033;">';
    echo '<div style="max-width:520px;margin:auto;background:#fff;border:1px solid #E5EAF0;border-radius:8px;padding:24px;">';
    echo '<h2 style="margin-top:0;color:#101C32;">Terjadi Kesalahan Sistem</h2>';
    echo '<p style="color:#7A8496;">Aplikasi tidak dapat memproses permintaan Anda saat ini. Silakan periksa log server atau koneksi database XAMPP.</p>';
    echo '</div></body></html>';
}
