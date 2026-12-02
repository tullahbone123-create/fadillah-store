<?php

session_start();

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/StockController.php';
require_once __DIR__ . '/controllers/SalesController.php';
require_once __DIR__ . '/controllers/ReportController.php';

// Membuat koneksi database
$database = new Database();
$db = $database->connect();

// Membuat objek controller
$auth = new AuthController($db);
$dashboardController = new DashboardController($db);
$categoryController = new CategoryController($db);
$productController = new ProductController($db);

// Menentukan halaman
$page = $_GET['page'] ?? 'login';

// Mengatur halaman berdasarkan permintaan
switch ($page) {

    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    case 'dashboard':
        $dashboardController->index();
        break;

    // =========================
    // MANAJEMEN KATEGORI
    // =========================

    case 'categories':
        $categoryController->index();
        break;

    case 'category-create':
        $categoryController->create();
        break;

    case 'category-store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $categoryController->store();
        break;

    case 'category-edit':
        $categoryController->edit();
        break;

    case 'category-update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $categoryController->update();
        break;

    case 'category-delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $categoryController->delete();
        break;

    // =========================
    // MANAJEMEN PRODUK
    // =========================

    case 'products':

        $action = $_GET['action'] ?? 'index';
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        switch ($action) {

            case 'create':
                $productController->create();
                break;

            case 'store':
                $productController->store();
                break;

            case 'edit':
                $productController->edit($id);
                break;

            case 'update':
                $productController->update($id);
                break;

            case 'delete':
                $productController->delete($id);
                break;

            default:
                $productController->index();
                break;
        }

        break;

    // =========================
    // MANAJEMEN STOK
    // =========================

    case 'stock':
        $stockController = new StockController($db);
        $action = $_GET['action'] ?? 'index';

        switch ($action) {

            case 'create':
                $stockController->create();
                break;

            case 'store':
                $stockController->store();
                break;

            default:
                $stockController->index();
                break;
        }

        break;

    // =========================
    // TRANSAKSI PENJUALAN
    // =========================

    case 'sales':
        $salesController = new SalesController($db);
        $action = $_GET['action'] ?? 'index';
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        switch ($action) {

            case 'create':
                $salesController->create();
                break;

            case 'store':
                $salesController->store();
                break;

            case 'detail':
                $salesController->detail($id);
                break;

            default:
                $salesController->index();
                break;
        }

        break;

    // =========================
    // LAPORAN & EKSPOR
    // =========================

    case 'reports':
        $reportController = new ReportController($db);
        $action = $_GET['action'] ?? 'sales';

        switch ($action) {

            case 'stock':
                $reportController->stock();
                break;

            case 'export-sales-excel':
                $reportController->exportSalesExcel();
                break;

            case 'export-stock-excel':
                $reportController->exportStockExcel();
                break;

            case 'print-sales-pdf':
                $reportController->printSalesPdf();
                break;

            case 'print-stock-pdf':
                $reportController->printStockPdf();
                break;

            default:
                $reportController->sales();
                break;
        }

        break;

    default:
        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
        break;
}