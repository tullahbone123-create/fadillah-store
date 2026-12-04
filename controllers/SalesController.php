<?php
/**
 * Controller Transaksi Penjualan Tunai (POS Kasir) — FADILLAH STORE
 * Lokasi: app/controllers/SaleController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Report.php';

class SaleController extends Controller
{
    private Sale $saleModel;
    private Category $categoryModel;
    private Report $reportModel;

    public function __construct()
    {
        $this->saleModel = new Sale();
        $this->categoryModel = new Category();
        $this->reportModel = new Report();
    }

    /**
     * Menampilkan halaman pencatatan transaksi penjualan tunai (Admin & Kasir).
     */
    public function create(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $catalog = $this->saleModel->getSellableCatalog();
        $categories = $this->categoryModel->getAllSimple();

        // Pulihkan keranjang & nominal uang diterima jika terjadi gagal validasi sebelumnya
        $oldItemsRaw = $_SESSION['old_input']['items'] ?? [];
        $oldCart = [];
        if (is_array($oldItemsRaw)) {
            foreach ($oldItemsRaw as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $vId = (int) ($row['variant_id'] ?? 0);
                $qty = (int) ($row['quantity'] ?? 0);
                if ($vId > 0 && $qty > 0) {
                    $oldCart[] = [
                        'variant_id' => $vId,
                        'quantity'   => $qty,
                    ];
                }
            }
        }

        $this->view('sales/create', [
            'pageTitle'   => 'Transaksi Penjualan Tunai',
            'activeMenu'  => 'sales_create',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Transaksi Penjualan'],
            ],
            'currentUser' => $user,
            'catalog'     => $catalog,
            'categories'  => $categories,
            'oldCart'     => $oldCart,
            'oldCash'     => old('cash_received'),
        ]);
    }

    /**
     * Memvalidasi & menyimpan transaksi penjualan tunai ke database secara atomik.
     */
    public function store(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $this->requirePost('sales/create');
        $this->requireValidCsrf('sales/create');

        $rawItems = $_POST['items'] ?? null;
        $cashRaw = trim((string) ($_POST['cash_received'] ?? ''));

        $errors = [];

        if (!is_array($rawItems) || empty($rawItems)) {
            $errors[] = 'Keranjang belanja masih kosong. Tambahkan minimal 1 produk sebelum menyimpan transaksi.';
        }

        $parsedItems = [];
        if (is_array($rawItems)) {
            foreach ($rawItems as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantId = filter_var($item['variant_id'] ?? null, FILTER_VALIDATE_INT);
                $qty = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

                if ($variantId === false || $variantId <= 0 || $qty === false || $qty <= 0) {
                    $errors[] = 'Terdapat item keranjang dengan jumlah atau variasi yang tidak valid.';
                    break;
                }

                $parsedItems[] = [
                    'variant_id' => $variantId,
                    'quantity'   => $qty,
                ];
            }
        }

        if (empty($parsedItems) && empty($errors)) {
            $errors[] = 'Keranjang belanja tidak memiliki item yang valid.';
        }

        // Bersihkan pemisah ribuan jika ada lalu validasi angka murni
        $normalizedCash = str_replace(['.', ',', ' '], ['', '.', ''], $cashRaw);
        if ($cashRaw === '') {
            $errors[] = 'Jumlah uang diterima wajib diisi.';
        } elseif (!is_numeric($cashRaw) && !is_numeric($normalizedCash)) {
            $errors[] = 'Uang diterima harus berupa angka yang valid.';
        }

        $cashAmount = is_numeric($cashRaw) ? (float) $cashRaw : (is_numeric($normalizedCash) ? (float) $normalizedCash : -1.0);
        if ($cashRaw !== '' && $cashAmount < 0) {
            $errors[] = 'Uang diterima tidak boleh bernilai negatif.';
        }

        if (!empty($errors)) {
            set_old([
                'items'         => $parsedItems,
                'cash_received' => $cashRaw,
            ]);
            set_flash('danger', implode(' ', $errors));
            redirect('sales/create');
        }

        try {
            $result = $this->saleModel->createCashSale((int) $user['id'], $parsedItems, $cashAmount);

            // Simpan fallback struk di session apabila kolom cash_received belum dimigrasikan pada DB lama
            $_SESSION['sale_receipts'][$result['sale_id']] = [
                'cash_received' => $result['cash_received'],
                'change_amount' => $result['change_amount'],
            ];

            set_flash(
                'success',
                'Transaksi ' . $result['invoice_number'] . ' berhasil disimpan. Stok barang telah diperbarui otomatis.'
            );
            redirect('sales/show?id=' . (int) $result['sale_id']);
        } catch (InvalidArgumentException|RuntimeException $e) {
            set_old([
                'items'         => $parsedItems,
                'cash_received' => $cashRaw,
            ]);
            set_flash('danger', $e->getMessage());
            redirect('sales/create');
        }
    }

    /**
     * Menampilkan struk / bukti detail transaksi penjualan tunai.
     * Admin dapat melihat seluruh transaksi; Kasir hanya transaksi yang ia catat sendiri.
     */
    public function show(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $saleId = (int) ($_GET['id'] ?? 0);
        $sale = $this->saleModel->findWithDetails($saleId);

        if ($sale === null) {
            set_flash('danger', 'Data transaksi tidak ditemukan.');
            redirect('sales/create');
        }

        if ($user['role'] === 'kasir' && (int) $sale['user_id'] !== (int) $user['id']) {
            http_response_code(403);
            $currentUser = $user;
            require __DIR__ . '/../views/errors/403.php';
            return;
        }

        $sessionReceipt = $_SESSION['sale_receipts'][$saleId] ?? null;
        $totalAmount = (float) $sale['total_amount'];
        $cashReceived = isset($sale['cash_received']) && $sale['cash_received'] !== null
            ? (float) $sale['cash_received']
            : (float) ($sessionReceipt['cash_received'] ?? $totalAmount);
        $changeAmount = isset($sale['change_amount']) && $sale['change_amount'] !== null
            ? (float) $sale['change_amount']
            : (float) ($sessionReceipt['change_amount'] ?? max(0.0, $cashReceived - $totalAmount));

        $this->view('sales/show', [
            'pageTitle'    => 'Struk Transaksi: ' . $sale['invoice_number'],
            'activeMenu'   => 'sales_create',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Transaksi Penjualan', 'url' => base_url('sales/create')],
                ['label' => $sale['invoice_number']],
            ],
            'currentUser'  => $user,
            'sale'         => $sale,
            'cashReceived' => $cashReceived,
            'changeAmount' => $changeAmount,
        ]);
    }

    /**
     * Menampilkan riwayat transaksi penjualan.
     * Admin dapat melihat seluruh transaksi; Kasir hanya melihat transaksi yang ia catat sendiri.
     */
    public function history(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $isAdmin = $user['role'] === 'admin';
        $dashUrl = $isAdmin ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $today = date('Y-m-d');
        $startDate = (string) ($_GET['start_date'] ?? date('Y-m-01'));
        $endDate = (string) ($_GET['end_date'] ?? $today);

        $isValidDate = static function (string $d): bool {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
                return false;
            }
            $dt = DateTime::createFromFormat('Y-m-d', $d);
            return $dt !== false && $dt->format('Y-m-d') === $d;
        };

        if (!$isValidDate($startDate)) {
            $startDate = date('Y-m-01');
        }
        if (!$isValidDate($endDate)) {
            $endDate = $today;
        }
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        // Hak akses server: Kasir wajib terkunci ke user_id dirinya sendiri
        $cashierId = $isAdmin ? max(0, (int) ($_GET['cashier_id'] ?? 0)) : (int) $user['id'];

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'cashier_id' => $cashierId,
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->reportModel->getSalesReport($filters, $page, 15);
        $cashiers = $isAdmin ? $this->reportModel->getCashierFilterOptions() : [];

        $this->view('sales/history', [
            'pageTitle'   => $isAdmin ? 'Riwayat Penjualan Toko' : 'Riwayat Penjualan Saya',
            'activeMenu'  => 'sales_history',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Riwayat Penjualan'],
            ],
            'currentUser' => $user,
            'filters'     => $filters,
            'result'      => $result,
            'cashiers'    => $cashiers,
        ]);
    }
}
