<?php
/**
 * Controller Pencarian & Penyesuaian Stok Varian — FADILLAH STORE
 * Lokasi: app/controllers/StockController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/StockMovement.php';

class StockController extends Controller
{
    private ProductVariant $variantModel;
    private Category $categoryModel;
    private StockMovement $movementModel;

    public function __construct()
    {
        $this->variantModel = new ProductVariant();
        $this->categoryModel = new Category();
        $this->movementModel = new StockMovement();
    }

    /**
     * Halaman pencarian cepat stok varian berdasarkan SKU, nama, warna, ukuran, dan status.
     * Admin dapat melihat & menyesuaikan stok; Kasir hanya melihat ketersediaan stok.
     */
    public function index(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $filters = [
            'q'            => trim((string) ($_GET['q'] ?? '')),
            'category_id'  => (int) ($_GET['category_id'] ?? 0),
            'color'        => trim((string) ($_GET['color'] ?? '')),
            'size'         => trim((string) ($_GET['size'] ?? '')),
            'stock_status' => (string) ($_GET['stock_status'] ?? 'all'),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->variantModel->searchStockVariants($filters, $page, 12);
        $categories = $this->categoryModel->getAllSimple();
        $colors = $this->variantModel->getDistinctColors();
        $sizes = $this->variantModel->getDistinctSizes();
        $recentMovements = $user['role'] === 'admin' ? $this->movementModel->getRecentAll(10) : [];

        $this->view('stocks/index', [
            'pageTitle'       => 'Stok Varian Produk',
            'activeMenu'      => 'stocks',
            'breadcrumbs'     => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Stok Varian'],
            ],
            'currentUser'     => $user,
            'result'          => $result,
            'filters'         => $filters,
            'categories'      => $categories,
            'colors'          => $colors,
            'sizes'           => $sizes,
            'recentMovements' => $recentMovements,
        ]);
    }

    /**
     * Form penyesuaian / penambahan stok varian (Khusus Admin).
     */
    public function adjustForm(): void
    {
        $user = Auth::requireRole('admin');
        $variantId = (int) ($_GET['variant_id'] ?? 0);
        $variant = $this->variantModel->findById($variantId);

        if ($variant === null) {
            set_flash('danger', 'Variasi produk tidak ditemukan.');
            redirect('stocks');
        }

        $history = $this->movementModel->getByVariantId($variantId, 10);

        $this->view('stocks/adjust', [
            'pageTitle'   => 'Penyesuaian Stok: ' . $variant['sku'],
            'activeMenu'  => 'stocks',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Stok Varian', 'url' => base_url('stocks')],
                ['label' => 'Penyesuaian Stok'],
            ],
            'currentUser' => $user,
            'variant'     => $variant,
            'history'     => $history,
        ]);
    }

    /**
     * Menyimpan penyesuaian stok atau stok masuk ke database beserta log stock_movements (Khusus Admin).
     */
    public function adjust(): void
    {
        $user = Auth::requireRole('admin');
        $this->requirePost('stocks');

        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $this->requireValidCsrf('stocks/adjust?variant_id=' . $variantId);

        $mode = (string) ($_POST['mode'] ?? '');
        $amountRaw = $_POST['amount'] ?? '';
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if (!is_numeric($amountRaw) || (int) $amountRaw != (float) $amountRaw) {
            set_old($_POST);
            set_flash('danger', 'Jumlah stok harus berupa bilangan bulat.');
            redirect('stocks/adjust?variant_id=' . $variantId);
        }

        $amount = (int) $amountRaw;
        if ($notes === '') {
            set_old($_POST);
            set_flash('danger', 'Keterangan penyesuaian stok wajib diisi agar tercatat di riwayat.');
            redirect('stocks/adjust?variant_id=' . $variantId);
        }

        try {
            $res = $this->variantModel->adjustStock($variantId, (int) $user['id'], $mode, $amount, $notes);
            set_flash(
                'success',
                'Stok SKU ' . $res['sku'] . ' berhasil diperbarui (' . $res['stock_before'] . ' -> ' . $res['stock_after'] . ' pcs) dengan kode log ' . $res['movement_code'] . '.'
            );
            redirect('stocks/adjust?variant_id=' . $variantId);
        } catch (InvalidArgumentException|RuntimeException $e) {
            set_old($_POST);
            set_flash('danger', $e->getMessage());
            redirect('stocks/adjust?variant_id=' . $variantId);
        }
    }
}
