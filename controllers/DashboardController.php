<?php
/**
 * Controller Dashboard Admin & Kasir — FADILLAH STORE
 * Lokasi: app/controllers/DashboardController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/Sale.php';

class DashboardController extends Controller
{
    private ProductVariant $variantModel;
    private Sale $saleModel;

    public function __construct()
    {
        $this->variantModel = new ProductVariant();
        $this->saleModel = new Sale();
    }

    /**
     * Dashboard khusus Administrator.
     */
    public function admin(): void
    {
        $user = Auth::requireRole('admin');

        $stockSummary = $this->variantModel->getDashboardStockSummary();
        $todaySales = $this->saleModel->getTodaySummary();
        $performance30Days = $this->saleModel->getStorePerformance(30);
        $chart7Days = $this->saleModel->getDailySalesSeries(7);
        $recentSales = $this->saleModel->getRecentTransactions(6);
        $lowStockVariants = $this->variantModel->getLowStockVariants(8);
        $topProducts = $this->saleModel->getTopSellingProducts(5);

        $this->view('dashboard/admin', [
            'pageTitle'         => 'Dashboard Admin',
            'activeMenu'        => 'dashboard',
            'breadcrumbs'       => [
                ['label' => 'Beranda', 'url' => base_url('dashboard/admin')],
                ['label' => 'Dashboard Admin'],
            ],
            'currentUser'       => $user,
            'stockSummary'      => $stockSummary,
            'todaySales'        => $todaySales,
            'performance30Days' => $performance30Days,
            'chart7Days'        => $chart7Days,
            'recentSales'       => $recentSales,
            'lowStockVariants'  => $lowStockVariants,
            'topProducts'       => $topProducts,
            'useChartJs'        => true,
        ]);
    }

    /**
     * Dashboard khusus Kasir.
     */
    public function kasir(): void
    {
        $user = Auth::requireRole('kasir');

        $stockSummary = $this->variantModel->getDashboardStockSummary();
        $todayMySales = $this->saleModel->getTodaySummary((int) $user['id']);
        $recentMySales = $this->saleModel->getRecentTransactions(6, (int) $user['id']);
        $lowStockVariants = $this->variantModel->getLowStockVariants(6);

        $this->view('dashboard/kasir', [
            'pageTitle'        => 'Dashboard Kasir',
            'activeMenu'       => 'dashboard',
            'breadcrumbs'      => [
                ['label' => 'Beranda', 'url' => base_url('dashboard/kasir')],
                ['label' => 'Dashboard Kasir'],
            ],
            'currentUser'      => $user,
            'stockSummary'     => $stockSummary,
            'todayMySales'     => $todayMySales,
            'recentMySales'    => $recentMySales,
            'lowStockVariants' => $lowStockVariants,
        ]);
    }

    /**
     * Penanda modul terproteksi role untuk rute Tahap 5–9 agar navigasi sidebar
     * tetap aman dan tidak menampilkan 404 sebelum tahap masing-masing dibangun.
     */
    public function moduleRoadmap(): void
    {
        $path = trim((string) ($_GET['route'] ?? ''), '/');
        if ($path === '') {
            $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            if (BASE_PATH !== '' && str_starts_with($requestUri, BASE_PATH)) {
                $requestUri = substr($requestUri, strlen(BASE_PATH));
            }
            $path = trim($requestUri, '/');
        }

        $catalog = [
            'categories' => [
                'title' => 'Kategori Pakaian',
                'menu'  => 'categories',
                'roles' => ['admin'],
                'stage' => 'Tahap 5 — CRUD Kategori dan Produk',
                'desc'  => 'Pengelolaan kategori pakaian (T-Shirt, Polo, Kemeja, Jaket, Celana, Baju Koko) akan diimplementasikan pada Tahap 5.',
            ],
            'products' => [
                'title' => 'Data Produk',
                'menu'  => 'products',
                'roles' => ['admin', 'kasir'],
                'stage' => 'Tahap 5 & Tahap 6 — Produk dan Pencarian Variasi',
                'desc'  => 'Daftar produk beserta pencarian cepat berdasarkan kode, warna, dan ukuran akan diimplementasikan pada Tahap 5–6.',
            ],
            'stocks' => [
                'title' => 'Manajemen & Pencarian Stok',
                'menu'  => 'stocks',
                'roles' => ['admin', 'kasir'],
                'stage' => 'Tahap 6 & Tahap 7 — Variasi dan Manajemen Stok',
                'desc'  => 'Pemeriksaan stok per SKU, stok masuk, penyesuaian stok, serta log mutasi akan diimplementasikan pada Tahap 6–7.',
            ],
            'sales/create' => [
                'title' => 'Transaksi Penjualan Tunai',
                'menu'  => 'sales_create',
                'roles' => ['admin', 'kasir'],
                'stage' => 'Tahap 8 — Transaksi Penjualan Tunai',
                'desc'  => 'Halaman kasir untuk pencatatan penjualan tunai dan pengurangan stok otomatis akan diimplementasikan pada Tahap 8.',
            ],
            'sales/history' => [
                'title' => 'Riwayat Penjualan',
                'menu'  => 'sales_history',
                'roles' => ['admin', 'kasir'],
                'stage' => 'Tahap 9 — Riwayat Transaksi',
                'desc'  => 'Daftar riwayat transaksi, detail item terjual, dan cetak struk akan diimplementasikan pada Tahap 9.',
            ],
            'reports' => [
                'title' => 'Laporan Penjualan & Keuntungan',
                'menu'  => 'reports',
                'roles' => ['admin'],
                'stage' => 'Tahap 9 — Laporan Penjualan dan Keuntungan',
                'desc'  => 'Laporan periodik penjualan dan perhitungan keuntungan kotor historis khusus Admin akan diimplementasikan pada Tahap 9.',
            ],
        ];

        $info = $catalog[$path] ?? null;
        if ($info === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $user = Auth::requireRole($info['roles']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $this->view('dashboard/module_pending', [
            'pageTitle'   => $info['title'],
            'activeMenu'  => $info['menu'],
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => $info['title']],
            ],
            'currentUser' => $user,
            'moduleInfo'  => $info,
            'dashboardUrl'=> $dashUrl,
        ]);
    }
}
