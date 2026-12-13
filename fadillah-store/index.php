<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Memuat seluruh file Controller
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/StockController.php';
require_once __DIR__ . '/controllers/SalesController.php';
require_once __DIR__ . '/controllers/ReportController.php';
require_once __DIR__ . '/controllers/UserController.php';

// Membuat koneksi database
$database = new Database();
$db = $database->connect();

// Menentukan halaman tujuan (default ke login jika tidak ada parameter page)
$page = $_GET['page'] ?? 'login';

switch ($page) {

    // =========================
    // AUTENTIKASI & DASHBOARD
    // =========================
    case 'login':
        $auth = new AuthController($db);
        $auth->login();
        break;

    case 'logout':
        $auth = new AuthController($db);
        $auth->logout();
        break;
    
    // =========================
    // MANAJEMEN PENGGUNA (ADMIN)
    // =========================
    case 'users':
        $userController = new UserController($db);
        $action = $_GET['action'] ?? 'index';
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $userController->create();
                break;

            case 'store':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $userController->store();
                break;

            case 'edit':
                $userController->edit($id);
                break;

            case 'update':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $userController->update($id);
                break;

            case 'toggle':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $userController->toggle($id);
                break;

            default:
                $userController->index();
                break;
        }
        break;

    case 'dashboard':
        $dashboardController = new DashboardController($db);
        $dashboardController->index();
        break;

    // =========================
    // MANAJEMEN KATEGORI (DEV 1)
    // =========================
    case 'categories':
        $categoryController = new CategoryController($db);
        $categoryController->index();
        break;

    case 'category-create':
        $categoryController = new CategoryController($db);
        $categoryController->create();
        break;

    case 'category-store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        $categoryController = new CategoryController($db);
        $categoryController->store();
        break;

    case 'category-edit':
        $categoryController = new CategoryController($db);
        $categoryController->edit();
        break;

    case 'category-update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        $categoryController = new CategoryController($db);
        $categoryController->update();
        break;

    case 'category-delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        $categoryController = new CategoryController($db);
        $categoryController->delete();
        break;

    // =========================
    // MANAJEMEN PRODUK (DEV 2)
    // =========================
    case 'products':
        $productController = new ProductController($db);
        $action = $_GET['action'] ?? 'index';
        $id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $productController->create();
                break;

            case 'store':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $productController->store();
                break;

            case 'edit':
                $productController->edit($id);
                break;

            case 'update':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $productController->update($id);
                break;

            case 'delete':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $productController->delete($id);
                break;

            default:
                $productController->index();
                break;
        }
        break;

    // =========================
    // MANAJEMEN STOK (DEV 2)
    // =========================
    case 'stock':
        $stockController = new StockController($db);
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'create':
                $stockController->create();
                break;

            case 'store':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
                $stockController->store();
                break;

            default:
                $stockController->index();
                break;
        }
        break;

    // =========================
    // TRANSAKSI PENJUALAN (DEV 2)
    // =========================
    case 'sales':
        $salesController = new SalesController($db);
        $action = $_GET['action'] ?? 'index';
        $id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        switch ($action) {
            case 'create':
                $salesController->create();
                break;

            case 'store':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Metode tidak diizinkan.');
                }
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
    // LAPORAN & EKSPOR (DEV 2)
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

    // =========================
    // HALAMAN TIDAK DITEMUKAN
    // =========================
    default:
        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
        break;
}