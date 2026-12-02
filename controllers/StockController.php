<?php

require_once __DIR__ . '/../models/Stock.php';

class StockController
{
    private $stockModel;

    public function __construct($db)
    {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $this->stockModel = new Stock($db);
    }

    // Menampilkan halaman riwayat pergerakan stok
    public function index()
    {
        $movements = $this->stockModel->getAllMovements();
        require __DIR__ . '/../views/stock/index.php';
    }

    // Menampilkan form tambah stok masuk / keluar
    public function create()
    {
        $products = $this->stockModel->getProducts();
        require __DIR__ . '/../views/stock/create.php';
    }

    // Memproses penyimpanan transaksi stok
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=stock");
            exit;
        }

        $data = [
            'product_id'    => (int) ($_POST['product_id'] ?? 0),
            'user_id'       => (int) ($_SESSION['user']['id'] ?? 0),
            'movement_type' => trim($_POST['movement_type'] ?? ''),
            'quantity'      => (int) ($_POST['quantity'] ?? 0),
            'notes'         => trim($_POST['notes'] ?? '')
        ];

        $errors = [];

        if ($data['product_id'] <= 0) {
            $errors[] = "Produk wajib dipilih.";
        }
        if (!in_array($data['movement_type'], ['IN', 'OUT'])) {
            $errors[] = "Jenis pergerakan stok harus Masuk (IN) atau Keluar (OUT).";
        }
        if ($data['quantity'] <= 0) {
            $errors[] = "Jumlah barang harus lebih dari 0.";
        }
        if ($data['user_id'] <= 0) {
            $errors[] = "Sesi pengguna tidak valid. Silakan login ulang.";
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            header("Location: index.php?page=stock&action=create");
            exit;
        }

        $result = $this->stockModel->recordMovement($data);

        if ($result['status']) {
            $_SESSION['success'] = "Pergerakan stok berhasil dicatat dan stok produk telah diperbarui.";
            header("Location: index.php?page=stock");
        } else {
            $_SESSION['errors'] = [$result['message']];
            $_SESSION['old'] = $data;
            header("Location: index.php?page=stock&action=create");
        }
        exit;
    }
}