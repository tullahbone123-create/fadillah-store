
<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private Product $productModel;

    public function __construct(PDO $db)
    {
        $this->productModel = new Product($db);
    }

    private function checkLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // Menampilkan daftar produk
    public function index(): void
    {
        $this->checkLogin();

        $products = $this->productModel->getAll();

        require __DIR__ . '/../views/products/index.php';
    }

    // Menampilkan form tambah produk
    public function create(): void
    {
        $this->checkLogin();

        $categories = $this->productModel->getCategories();

        require __DIR__ . '/../views/products/create.php';
    }

    // Menyimpan produk
    public function store(): void
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products');
            exit;
        }

        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'product_code' => strtoupper(trim($_POST['product_code'] ?? '')),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'purchase_price' => (float) ($_POST['purchase_price'] ?? 0),
            'selling_price' => (float) ($_POST['selling_price'] ?? 0),
            'stock' => (int) ($_POST['stock'] ?? 0),
            'minimum_stock' => (int) ($_POST['minimum_stock'] ?? 5)
        ];

        $errors = $this->validate($data, true);

        if ($this->productModel->isProductCodeExists($data['product_code'])) {
            $errors[] = 'Kode produk sudah terdaftar.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;

            header('Location: index.php?page=products&action=create');
            exit;
        }

        try {
            if ($this->productModel->create($data)) {
                $_SESSION['success'] = 'Produk berhasil ditambahkan.';
                header('Location: index.php?page=products');
            } else {
                $_SESSION['errors'] = ['Gagal menyimpan data produk.'];
                header('Location: index.php?page=products&action=create');
            }
        } catch (PDOException $e) {
            $_SESSION['errors'] = ['Terjadi kesalahan database saat menyimpan produk.'];
            header('Location: index.php?page=products&action=create');
        }

        exit;
    }

    // Menampilkan form edit
    public function edit($id): void
    {
        $this->checkLogin();

        $product = $this->productModel->getById($id);

        if (!$product) {
            $_SESSION['errors'] = ['Data produk tidak ditemukan.'];
            header('Location: index.php?page=products');
            exit;
        }

        $categories = $this->productModel->getCategories();

        require __DIR__ . '/../views/products/edit.php';
    }

    // Memperbarui produk
    public function update($id): void
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products');
            exit;
        }

        $existingProduct = $this->productModel->getById($id);

        if (!$existingProduct) {
            $_SESSION['errors'] = ['Data produk tidak ditemukan.'];
            header('Location: index.php?page=products');
            exit;
        }

        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'product_code' => strtoupper(trim($_POST['product_code'] ?? '')),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'purchase_price' => (float) ($_POST['purchase_price'] ?? 0),
            'selling_price' => (float) ($_POST['selling_price'] ?? 0),
            'minimum_stock' => (int) ($_POST['minimum_stock'] ?? 5)
        ];

        $errors = $this->validate($data, false);

        if ($this->productModel->isProductCodeExists($data['product_code'], $id)) {
            $errors[] = 'Kode produk sudah digunakan produk lain.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;

            header('Location: index.php?page=products&action=edit&id=' . $id);
            exit;
        }

        try {
            if ($this->productModel->update($id, $data)) {
                $_SESSION['success'] = 'Data produk berhasil diperbarui.';
                header('Location: index.php?page=products');
            } else {
                $_SESSION['errors'] = ['Gagal memperbarui data produk.'];
                header('Location: index.php?page=products&action=edit&id=' . $id);
            }
        } catch (PDOException $e) {
            $_SESSION['errors'] = ['Terjadi kesalahan database saat memperbarui produk.'];
            header('Location: index.php?page=products&action=edit&id=' . $id);
        }

        exit;
    }

    // Menghapus produk
    public function delete($id): void
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products');
            exit;
        }

        $product = $this->productModel->getById($id);

        if (!$product) {
            $_SESSION['errors'] = ['Data produk tidak ditemukan.'];
            header('Location: index.php?page=products');
            exit;
        }

        try {
            if ($this->productModel->delete($id)) {
                $_SESSION['success'] = 'Produk berhasil dihapus.';
            }
        } catch (PDOException $e) {
            $_SESSION['errors'] = [
                'Produk tidak dapat dihapus karena sudah tercatat dalam transaksi atau riwayat stok.'
            ];
        }

        header('Location: index.php?page=products');
        exit;
    }

    // Validasi produk
    private function validate(array $data, bool $isCreate = true): array
    {
        $errors = [];

        if ($data['category_id'] <= 0) {
            $errors[] = 'Kategori wajib dipilih.';
        }

        if (empty($data['product_code'])) {
            $errors[] = 'Kode produk wajib diisi.';
        } elseif (strlen($data['product_code']) > 50) {
            $errors[] = 'Kode produk maksimal 50 karakter.';
        }

        if (empty($data['name'])) {
            $errors[] = 'Nama produk wajib diisi.';
        } elseif (strlen($data['name']) > 150) {
            $errors[] = 'Nama produk maksimal 150 karakter.';
        }

        if ($data['purchase_price'] < 0 || $data['selling_price'] < 0) {
            $errors[] = 'Harga tidak boleh negatif.';
        }

        if ($data['selling_price'] < $data['purchase_price']) {
            $errors[] = 'Harga jual tidak boleh lebih kecil dari harga beli.';
        }

        if ($isCreate && $data['stock'] < 0) {
            $errors[] = 'Stok awal tidak boleh kurang dari 0.';
        }

        if ($data['minimum_stock'] < 0) {
            $errors[] = 'Minimum stok tidak boleh kurang dari 0.';
        }

        return $errors;
    }
}
