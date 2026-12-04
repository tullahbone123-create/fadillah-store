<?php
/**
 * Form Edit Variasi Produk (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/variants/edit.php
 */

declare(strict_types=1);

$variantId = (int) $variant['id'];
$productId = (int) $variant['product_id'];
$selectedSize = old('size', (string) $variant['size']);
$typeLabel = ($variant['clothing_type'] ?? 'atasan') === 'bawahan'
    ? 'Celana / Bawahan (28–38)'
    : 'Atasan (S–XXL)';
?>
<div class="mb-4">
  <a href="<?php echo e(base_url('products/show?id=' . $productId)); ?>" class="text-decoration-none small text-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Produk
  </a>
  <h2 class="h5 fw-bold mt-2 mb-0">Edit Variasi Produk</h2>
</div>

<div class="fs-card p-3 p-md-4 mb-3" style="max-width: 720px;">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" style="border-color: #E5EAF0 !important;">
    <div>
      <div class="small text-secondary"><?php echo e($variant['category_name']); ?> · <?php echo e($typeLabel); ?></div>
      <div class="fw-bold text-dark">
        <span class="font-monospace me-1"><?php echo e($variant['product_code']); ?></span>
        — <?php echo e($variant['product_name']); ?>
      </div>
    </div>
    <div class="text-end">
      <div class="small text-secondary">Stok Saat Ini</div>
      <div class="fw-bold tabular-nums" style="color: #16A085;"><?php echo (int) $variant['stock']; ?> pcs</div>
    </div>
  </div>

  <form method="post" action="<?php echo e(base_url('variants/update')); ?>" data-loading-form>
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo $variantId; ?>">

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="color" class="form-label small fw-semibold">Warna</label>
        <input
          type="text"
          class="form-control"
          id="color"
          name="color"
          value="<?php echo e(old('color', (string) $variant['color'])); ?>"
          maxlength="50"
          required
        >
      </div>

      <div class="col-6 col-md-3">
        <label for="size" class="form-label small fw-semibold">Ukuran</label>
        <select class="form-select" id="size" name="size" required>
          <?php foreach ($allowedSizes as $sz): ?>
            <option value="<?php echo e($sz); ?>" <?php echo $selectedSize === $sz ? 'selected' : ''; ?>>
              <?php echo e($sz); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-5">
        <label for="sku" class="form-label small fw-semibold">Kode SKU</label>
        <input
          type="text"
          class="form-control font-monospace text-uppercase"
          id="sku"
          name="sku"
          value="<?php echo e(old('sku', (string) $variant['sku'])); ?>"
          maxlength="50"
          required
        >
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-6 col-md-4">
        <label for="cost_price" class="form-label small fw-semibold">Harga Modal (Rp)</label>
        <input
          type="number"
          min="0"
          step="500"
          class="form-control"
          id="cost_price"
          name="cost_price"
          value="<?php echo e(old('cost_price', (string) (float) $variant['cost_price'])); ?>"
          required
        >
      </div>

      <div class="col-6 col-md-4">
        <label for="selling_price" class="form-label small fw-semibold">Harga Jual (Rp)</label>
        <input
          type="number"
          min="0"
          step="500"
          class="form-control"
          id="selling_price"
          name="selling_price"
          value="<?php echo e(old('selling_price', (string) (float) $variant['selling_price'])); ?>"
          required
        >
      </div>

      <div class="col-12 col-md-4">
        <label for="minimum_stock" class="form-label small fw-semibold">Batas Min. Stok</label>
        <input
          type="number"
          min="0"
          class="form-control"
          id="minimum_stock"
          name="minimum_stock"
          value="<?php echo e(old('minimum_stock', (string) $variant['minimum_stock'])); ?>"
          required
        >
      </div>
    </div>

    <div class="p-3 rounded mb-4 small" style="background-color: #F5F7FA; border: 1px solid #E5EAF0;">
      <i class="bi bi-info-circle me-1 text-secondary"></i>
      Perubahan jumlah stok fisik tidak dilakukan di halaman ini agar setiap penambahan/pengurangan tercatat di riwayat stok.
      <a href="<?php echo e(base_url('stocks/adjust?variant_id=' . $variantId)); ?>" class="fw-semibold text-decoration-none ms-1" style="color: #16A085;">
        Buka Penyesuaian Stok &rarr;
      </a>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary px-4" data-loading-btn data-loading-text="Menyimpan...">
        Simpan Perubahan
      </button>
      <a href="<?php echo e(base_url('products/show?id=' . $productId)); ?>" class="btn btn-outline-secondary px-4">Batal</a>
    </div>
  </form>
</div>
