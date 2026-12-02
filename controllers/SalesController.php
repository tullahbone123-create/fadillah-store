<?php

require_once __DIR__ . '/../models/Sale.php';

class SalesController
{
    private $saleModel;

    public function __construct($db)
    {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $this->saleModel = new Sale($db);
    }

    // Menampilkan riwayat semua transaksi penjualan
    public function index()
    {
        $sales = $this->saleModel->getAll();
        require __DIR__ . '/../views/sales/index.php';
    }

    // Menampilkan form transaksi penjualan baru
    public function create()
    {
        $products = $this->saleModel->getAvailableProducts();
        require __DIR__ . '/../views/sales/create.php';
    }

    // Memproses penyimpanan transaksi penjualan
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=sales");
            exit;
        }

        $userId        = (int) ($_SESSION['user']['id'] ?? 0);
        $paymentMethod = trim($_POST['payment_method'] ?? 'cash');
        $notes         = trim($_POST['notes'] ?? '');
        $productIds    = $_POST['product_id'] ?? [];
        $quantities    = $_POST['quantity'] ?? [];

        $errors = [];

        if ($userId <= 0) {
            $errors[] = "Sesi pengguna tidak valid. Silakan login ulang.";
        }

        if (!in_array($paymentMethod, ['cash', 'transfer', 'other'])) {
            $errors[] = "Metode pembayaran tidak valid.";
        }

        // Gabungkan jumlah jika produk yang sama dipilih lebih dari sekali
        $groupedItems = [];
        for ($i = 0; $i < count($productIds); $i++) {
            $pId = (int) ($productIds[$i] ?? 0);
            $qty = (int) ($quantities[$i] ?? 0);

            if ($pId > 0 && $qty > 0) {
                if (!isset($groupedItems[$pId])) {
                    $groupedItems[$pId] = 0;
                }
                $groupedItems[$pId] += $qty;
            }
        }

        if (empty($groupedItems)) {
            $errors[] = "Pilih minimal 1 produk dengan jumlah lebih dari 0.";
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: index.php?page=sales&action=create");
            exit;
        }

        $items = [];
        foreach ($groupedItems as $pId => $qty) {
            $items[] = [
                'product_id' => $pId,
                'quantity'   => $qty
            ];
        }

        $saleData = [
            'user_id'        => $userId,
            'payment_method' => $paymentMethod,
            'notes'          => $notes
        ];

        $result = $this->saleModel->createTransaction($saleData, $items);

        if ($result['status']) {
            $_SESSION['success'] = "Transaksi berhasil disimpan dengan No. Invoice: " . $result['invoice_number'];
            header("Location: index.php?page=sales&action=detail&id=" . $result['sale_id']);
        } else {
            $_SESSION['errors'] = [$result['message']];
            header("Location: index.php?page=sales&action=create");
        }
        exit;
    }

    // Menampilkan detail / struk transaksi penjualan
    public function detail($id)
    {
        $sale = $this->saleModel->getById($id);
        if (!$sale) {
            $_SESSION['errors'] = ["Data transaksi penjualan tidak ditemukan."];
            header("Location: index.php?page=sales");
            exit;
        }

        $saleDetails = $this->saleModel->getDetailsBySaleId($id);
        require __DIR__ . '/../views/sales/detail.php';
    }
}