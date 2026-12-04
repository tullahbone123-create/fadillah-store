<?php
/**
 * Controller Manajemen Data Produk — FADILLAH STORE
 * Lokasi: app/controllers/ProductController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/ProductVariant.php';

class ProductController extends Controller
{
    private Product $productModel;
    private Category $categoryModel;
    private ProductVariant $variantModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->variantModel = new ProductVariant();
    }

    /**
     * Menampilkan daftar produk dengan pencarian, filter kategori, filter status stok, dan pagination.
     * Dapat diakses oleh Admin dan Kasir (Kasir bersifat lihat-saja).
     */
    public function index(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $filters = [
            'q'            => trim((string) ($_GET['q'] ?? '')),
            'category_id'  => (int) ($_GET['category_id'] ?? 0),
            'stock_status' => (string) ($_GET['stock_status'] ?? 'all'),
            'sort'         => (string) ($_GET['sort'] ?? 'newest'),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->productModel->paginateWithFilters($filters, $page, 10);
        $categories = $this->categoryModel->getAllSimple();

        $this->view('products/index', [
            'pageTitle'   => 'Data Produk',
            'activeMenu'  => 'products',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Data Produk'],
            ],
            'currentUser' => $user,
            'result'      => $result,
            'filters'     => $filters,
            'categories'  => $categories,
        ]);
    }

    /**
     * Menampilkan detail produk beserta daftar variasi warna, ukuran, dan stoknya.
     * Admin dapat mengelola variasi; Kasir hanya melihat informasi produk & stok.
     */
    public function show(): void
    {
        $user = Auth::requireRole(['admin', 'kasir']);
        $dashUrl = $user['role'] === 'admin' ? base_url('dashboard/admin') : base_url('dashboard/kasir');

        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product === null) {
            set_flash('danger', 'Data produk tidak ditemukan.');
            redirect('products');
        }

        $variants = $this->variantModel->getByProductId($id);
        $allowedSizes = ProductVariant::allowedSizesForType((string) $product['clothing_type']);

        $totalStock = 0;
        foreach ($variants as $v) {
            $totalStock += (int) $v['stock'];
        }

        $this->view('products/show', [
            'pageTitle'    => 'Detail Produk: ' . $product['name'],
            'activeMenu'   => 'products',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => $dashUrl],
                ['label' => 'Data Produk', 'url' => base_url('products')],
                ['label' => $product['product_code']],
            ],
            'currentUser'  => $user,
            'product'      => $product,
            'variants'     => $variants,
            'allowedSizes' => $allowedSizes,
            'totalStock'   => $totalStock,
        ]);
    }

    /**
     * Form tambah produk baru (Khusus Admin).
     */
    public function create(): void
    {
        $user = Auth::requireRole('admin');
        $categories = $this->categoryModel->getAllSimple();

        $this->view('products/create', [
            'pageTitle'   => 'Tambah Produk Baru',
            'activeMenu'  => 'products',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Data Produk', 'url' => base_url('products')],
                ['label' => 'Tambah Produk'],
            ],
            'currentUser' => $user,
            'categories'  => $categories,
        ]);
    }

    /**
     * Menyimpan produk baru (dan varian pertama jika diisi) ke database (Khusus Admin).
     */
    public function store(): void
    {
        $user = Auth::requireRole('admin');
        $this->requirePost('products');
        $this->requireValidCsrf('products/create');

        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $productCode = strtoupper(trim((string) ($_POST['product_code'] ?? '')));
        $name = trim((string) ($_POST['name'] ?? ''));
        $clothingType = (string) ($_POST['clothing_type'] ?? 'atasan');
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive = (int) ($_POST['is_active'] ?? 1) === 1 ? 1 : 0;

        // Opsional varian pertama saat membuat produk
        $firstColor = trim((string) ($_POST['first_color'] ?? ''));
        $firstSize = trim((string) ($_POST['first_size'] ?? ''));
        $firstSku = strtoupper(trim((string) ($_POST['first_sku'] ?? '')));
        $firstCost = trim((string) ($_POST['first_cost_price'] ?? ''));
        $firstSell = trim((string) ($_POST['first_selling_price'] ?? ''));
        $firstStock = (int) ($_POST['first_stock'] ?? 0);
        $firstMinStock = (int) ($_POST['first_minimum_stock'] ?? 5);

        $errors = $this->validateProductInput($categoryId, $productCode, $name, $clothingType);
        if ($this->productModel->codeExists($productCode)) {
            $errors[] = 'Kode produk "' . $productCode . '" sudah digunakan oleh produk lain.';
        }

        $addInitialVariant = ($firstColor !== '' || $firstSize !== '' || $firstCost !== '' || $firstSell !== '');
        if ($addInitialVariant) {
            $allowedSizes = ProductVariant::allowedSizesForType($clothingType);
            if ($firstColor === '') {
                $errors[] = 'Warna varian awal wajib diisi jika menambahkan varian pertama.';
            }
            if (!in_array($firstSize, $allowedSizes, true)) {
                $errors[] = 'Ukuran varian awal tidak sesuai jenis pakaian (' . implode(', ', $allowedSizes) . ').';
            }
            if (!is_numeric($firstCost) || (float) $firstCost < 0) {
                $errors[] = 'Harga modal varian awal harus berupa angka >= 0.';
            }
            if (!is_numeric($firstSell) || (float) $firstSell < 0) {
                $errors[] = 'Harga jual varian awal harus berupa angka >= 0.';
            }
            if ($firstStock < 0 || $firstMinStock < 0) {
                $errors[] = 'Stok awal dan batas minimum stok tidak boleh negatif.';
            }
            if ($firstSku === '') {
                $colorCode = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $firstColor) ?: 'VAR', 0, 3));
                $firstSku = $productCode . '-' . $colorCode . '-' . strtoupper($firstSize);
            }
            if ($this->variantModel->skuExists($firstSku)) {
                $errors[] = 'SKU "' . $firstSku . '" sudah digunakan.';
            }
        }

        $uploadedImage = null;
        if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            [$okUpload, $uploadResult] = $this->handleImageUpload($_FILES['image']);
            if (!$okUpload) {
                $errors[] = $uploadResult;
            } else {
                $uploadedImage = $uploadResult;
            }
        }

        if (!empty($errors)) {
            if ($uploadedImage !== null) {
                $this->deleteUploadedImage($uploadedImage);
            }
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('products/create');
        }

        $productId = $this->productModel->create([
            'category_id'   => $categoryId,
            'product_code'  => $productCode,
            'name'          => $name,
            'clothing_type' => $clothingType,
            'description'   => $description,
            'image'         => $uploadedImage,
            'is_active'     => $isActive,
        ]);

        if ($addInitialVariant) {
            $this->variantModel->createWithInitialStock([
                'product_id'    => $productId,
                'sku'           => $firstSku,
                'color'         => $firstColor,
                'size'          => $firstSize,
                'cost_price'    => (float) $firstCost,
                'selling_price' => (float) $firstSell,
                'stock'         => $firstStock,
                'minimum_stock' => $firstMinStock,
            ], (int) $user['id']);
        }

        set_flash('success', 'Produk "' . $name . '" berhasil ditambahkan. Silakan kelola variasi warna dan ukuran.');
        redirect('products/show?id=' . $productId);
    }

    /**
     * Form edit produk (Khusus Admin).
     */
    public function edit(): void
    {
        $user = Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product === null) {
            set_flash('danger', 'Data produk tidak ditemukan.');
            redirect('products');
        }

        $categories = $this->categoryModel->getAllSimple();
        $variants = $this->variantModel->getByProductId($id);

        $this->view('products/edit', [
            'pageTitle'   => 'Edit Produk',
            'activeMenu'  => 'products',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Data Produk', 'url' => base_url('products')],
                ['label' => 'Edit ' . $product['product_code']],
            ],
            'currentUser' => $user,
            'product'     => $product,
            'categories'  => $categories,
            'hasVariants' => !empty($variants),
        ]);
    }

    /**
     * Memperbarui data produk (Khusus Admin).
     */
    public function update(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('products');

        $id = (int) ($_POST['id'] ?? 0);
        $this->requireValidCsrf('products/edit?id=' . $id);

        $existing = $this->productModel->findById($id);
        if ($existing === null) {
            set_flash('danger', 'Data produk tidak ditemukan.');
            redirect('products');
        }

        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $productCode = strtoupper(trim((string) ($_POST['product_code'] ?? '')));
        $name = trim((string) ($_POST['name'] ?? ''));
        $clothingType = (string) ($_POST['clothing_type'] ?? $existing['clothing_type']);
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive = (int) ($_POST['is_active'] ?? 0) === 1 ? 1 : 0;

        $errors = $this->validateProductInput($categoryId, $productCode, $name, $clothingType);
        if ($this->productModel->codeExists($productCode, $id)) {
            $errors[] = 'Kode produk "' . $productCode . '" sudah digunakan oleh produk lain.';
        }

        $existingVariants = $this->variantModel->getByProductId($id);
        if (!empty($existingVariants) && $clothingType !== $existing['clothing_type']) {
            $errors[] = 'Jenis pakaian tidak dapat diubah karena produk sudah memiliki variasi ukuran.';
        }

        $imageName = $existing['image'];
        $newlyUploaded = null;
        if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            [$okUpload, $uploadResult] = $this->handleImageUpload($_FILES['image']);
            if (!$okUpload) {
                $errors[] = $uploadResult;
            } else {
                $newlyUploaded = $uploadResult;
                $imageName = $newlyUploaded;
            }
        }

        if (!empty($errors)) {
            if ($newlyUploaded !== null) {
                $this->deleteUploadedImage($newlyUploaded);
            }
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('products/edit?id=' . $id);
        }

        $this->productModel->update($id, [
            'category_id'   => $categoryId,
            'product_code'  => $productCode,
            'name'          => $name,
            'clothing_type' => $clothingType,
            'description'   => $description,
            'image'         => $imageName,
            'is_active'     => $isActive,
        ]);

        if ($newlyUploaded !== null && !empty($existing['image'])) {
            $this->deleteUploadedImage((string) $existing['image']);
        }

        set_flash('success', 'Data produk "' . $name . '" berhasil diperbarui.');
        redirect('products/show?id=' . $id);
    }

    /**
     * Menghapus produk apabila belum memiliki riwayat penjualan/pergerakan stok (Khusus Admin).
     */
    public function delete(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('products');
        $this->requireValidCsrf('products');

        $id = (int) ($_POST['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product === null) {
            set_flash('danger', 'Data produk tidak ditemukan.');
            redirect('products');
        }

        if ($this->productModel->hasTransactionOrStockHistory($id)) {
            set_flash(
                'danger',
                'Produk "' . $product['name'] . '" tidak dapat dihapus karena sudah memiliki riwayat stok atau transaksi penjualan. Ubah status menjadi Nonaktif jika tidak dijual lagi.'
            );
            redirect('products');
        }

        $this->productModel->deleteWithUnusedVariants($id);
        if (!empty($product['image'])) {
            $this->deleteUploadedImage((string) $product['image']);
        }

        set_flash('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
        redirect('products');
    }

    private function validateProductInput(int $categoryId, string $productCode, string $name, string $clothingType): array
    {
        $errors = [];

        if ($categoryId <= 0 || $this->categoryModel->findById($categoryId) === null) {
            $errors[] = 'Kategori pakaian wajib dipilih.';
        }

        if (!preg_match('/^[A-Z0-9-]{3,30}$/', $productCode)) {
            $errors[] = 'Kode produk harus 3–30 karakter (huruf kapital, angka, atau tanda hubung).';
        }

        if (mb_strlen($name) < 3 || mb_strlen($name) > 150) {
            $errors[] = 'Nama produk harus diisi antara 3 sampai 150 karakter.';
        }

        if (!in_array($clothingType, ['atasan', 'bawahan'], true)) {
            $errors[] = 'Jenis pakaian harus dipilih (Atasan atau Bawahan).';
        }

        return $errors;
    }

    private function handleImageUpload(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [false, 'Gagal mengunggah file gambar produk.'];
        }

        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            return [false, 'Ukuran gambar maksimal 2 MB.'];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, (string) $file['tmp_name']) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMime[$mime])) {
            return [false, 'Format foto produk harus JPG, PNG, atau WEBP.'];
        }

        $uploadDir = __DIR__ . '/../../public/uploads/products';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'prod_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMime[$mime];
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file((string) $file['tmp_name'], $destination)) {
            return [false, 'Tidak dapat menyimpan gambar produk ke folder upload.'];
        }

        return [true, $filename];
    }

    private function deleteUploadedImage(string $filename): void
    {
        $safeName = basename($filename);
        $path = __DIR__ . '/../../public/uploads/products/' . $safeName;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
