<?php
/**
 * Controller Manajemen Variasi Produk (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/controllers/VariantController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';

class VariantController extends Controller
{
    private Product $productModel;
    private ProductVariant $variantModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->variantModel = new ProductVariant();
    }

    /**
     * Menambahkan variasi warna dan ukuran baru untuk sebuah produk (Khusus Admin).
     */
    public function store(): void
    {
        $user = Auth::requireRole('admin');
        $this->requirePost('products');

        $productId = (int) ($_POST['product_id'] ?? 0);
        $this->requireValidCsrf('products/show?id=' . $productId);

        $product = $this->productModel->findById($productId);
        if ($product === null) {
            set_flash('danger', 'Produk induk tidak ditemukan.');
            redirect('products');
        }

        $color = trim((string) ($_POST['color'] ?? ''));
        $size = trim((string) ($_POST['size'] ?? ''));
        $sku = strtoupper(trim((string) ($_POST['sku'] ?? '')));
        $costPrice = trim((string) ($_POST['cost_price'] ?? ''));
        $sellingPrice = trim((string) ($_POST['selling_price'] ?? ''));
        $stock = (int) ($_POST['stock'] ?? 0);
        $minStock = (int) ($_POST['minimum_stock'] ?? 5);

        if ($sku === '' && $color !== '' && $size !== '') {
            $colorCode = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $color) ?: 'VAR', 0, 3));
            $sku = $product['product_code'] . '-' . $colorCode . '-' . strtoupper($size);
        }

        $errors = $this->validateVariantInput($product, $color, $size, $sku, $costPrice, $sellingPrice, $minStock);
        if ($stock < 0) {
            $errors[] = 'Stok awal tidak boleh bernilai negatif.';
        }
        if ($this->variantModel->skuExists($sku)) {
            $errors[] = 'Kode SKU "' . $sku . '" sudah digunakan.';
        }
        if ($this->variantModel->combinationExists($productId, $color, $size)) {
            $errors[] = 'Kombinasi warna "' . $color . '" dan ukuran "' . $size . '" untuk produk ini sudah ada.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('products/show?id=' . $productId);
        }

        $this->variantModel->createWithInitialStock([
            'product_id'    => $productId,
            'sku'           => $sku,
            'color'         => $color,
            'size'          => $size,
            'cost_price'    => (float) $costPrice,
            'selling_price' => (float) $sellingPrice,
            'stock'         => $stock,
            'minimum_stock' => $minStock,
        ], (int) $user['id']);

        set_flash('success', 'Varian "' . $sku . '" (' . $color . ' · ' . $size . ') berhasil ditambahkan.');
        redirect('products/show?id=' . $productId);
    }

    /**
     * Form edit variasi produk (Khusus Admin).
     */
    public function edit(): void
    {
        $user = Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $variant = $this->variantModel->findById($id);

        if ($variant === null) {
            set_flash('danger', 'Data variasi tidak ditemukan.');
            redirect('products');
        }

        $allowedSizes = ProductVariant::allowedSizesForType((string) $variant['clothing_type']);

        $this->view('variants/edit', [
            'pageTitle'    => 'Edit Variasi: ' . $variant['sku'],
            'activeMenu'   => 'products',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Data Produk', 'url' => base_url('products')],
                ['label' => $variant['product_code'], 'url' => base_url('products/show?id=' . (int) $variant['product_id'])],
                ['label' => 'Edit Variasi'],
            ],
            'currentUser'  => $user,
            'variant'      => $variant,
            'allowedSizes' => $allowedSizes,
        ]);
    }

    /**
     * Memperbarui data variasi (Khusus Admin).
     */
    public function update(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('products');

        $id = (int) ($_POST['id'] ?? 0);
        $this->requireValidCsrf('variants/edit?id=' . $id);

        $existing = $this->variantModel->findById($id);
        if ($existing === null) {
            set_flash('danger', 'Data variasi tidak ditemukan.');
            redirect('products');
        }

        $product = $this->productModel->findById((int) $existing['product_id']);
        $color = trim((string) ($_POST['color'] ?? ''));
        $size = trim((string) ($_POST['size'] ?? ''));
        $sku = strtoupper(trim((string) ($_POST['sku'] ?? '')));
        $costPrice = trim((string) ($_POST['cost_price'] ?? ''));
        $sellingPrice = trim((string) ($_POST['selling_price'] ?? ''));
        $minStock = (int) ($_POST['minimum_stock'] ?? 5);

        $errors = $this->validateVariantInput($product, $color, $size, $sku, $costPrice, $sellingPrice, $minStock);
        if ($this->variantModel->skuExists($sku, $id)) {
            $errors[] = 'Kode SKU "' . $sku . '" sudah digunakan oleh variasi lain.';
        }
        if ($this->variantModel->combinationExists((int) $existing['product_id'], $color, $size, $id)) {
            $errors[] = 'Kombinasi warna "' . $color . '" dan ukuran "' . $size . '" sudah ada pada produk ini.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('variants/edit?id=' . $id);
        }

        $this->variantModel->updateVariant($id, [
            'sku'           => $sku,
            'color'         => $color,
            'size'          => $size,
            'cost_price'    => (float) $costPrice,
            'selling_price' => (float) $sellingPrice,
            'minimum_stock' => $minStock,
        ]);

        set_flash('success', 'Varian "' . $sku . '" berhasil diperbarui.');
        redirect('products/show?id=' . (int) $existing['product_id']);
    }

    /**
     * Menghapus variasi jika belum memiliki riwayat penjualan/pergerakan stok (Khusus Admin).
     */
    public function delete(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('products');

        $id = (int) ($_POST['id'] ?? 0);
        $variant = $this->variantModel->findById($id);

        if ($variant === null) {
            set_flash('danger', 'Variasi tidak ditemukan.');
            redirect('products');
        }

        $productId = (int) $variant['product_id'];
        $this->requireValidCsrf('products/show?id=' . $productId);

        if ($this->variantModel->hasHistory($id)) {
            set_flash(
                'danger',
                'Variasi "' . $variant['sku'] . '" tidak dapat dihapus karena sudah tercatat dalam riwayat stok atau transaksi.'
            );
            redirect('products/show?id=' . $productId);
        }

        $this->variantModel->delete($id);
        set_flash('success', 'Variasi "' . $variant['sku'] . '" berhasil dihapus.');
        redirect('products/show?id=' . $productId);
    }

    private function validateVariantInput(
        array $product,
        string $color,
        string $size,
        string $sku,
        string $costPrice,
        string $sellingPrice,
        int $minStock
    ): array {
        $errors = [];

        if (mb_strlen($color) < 2 || mb_strlen($color) > 50) {
            $errors[] = 'Warna harus diisi antara 2 sampai 50 karakter.';
        }

        $allowedSizes = ProductVariant::allowedSizesForType((string) $product['clothing_type']);
        if (!in_array($size, $allowedSizes, true)) {
            $errors[] = 'Ukuran harus salah satu dari: ' . implode(', ', $allowedSizes) . '.';
        }

        if (!preg_match('/^[A-Z0-9-]{3,50}$/', $sku)) {
            $errors[] = 'SKU harus 3–50 karakter (huruf kapital, angka, atau tanda hubung).';
        }

        if (!is_numeric($costPrice) || (float) $costPrice < 0) {
            $errors[] = 'Harga modal harus berupa angka >= 0.';
        }

        if (!is_numeric($sellingPrice) || (float) $sellingPrice < 0) {
            $errors[] = 'Harga jual harus berupa angka >= 0.';
        }

        if ($minStock < 0) {
            $errors[] = 'Batas minimum stok tidak boleh negatif.';
        }

        return $errors;
    }
}
