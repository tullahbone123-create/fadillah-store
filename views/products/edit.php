<?php
/**
 * Form Edit Produk (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/products/edit.php
 */

declare(strict_types=1);

$selectedType = old('clothing_type', (string) $product['clothing_type']);
$selectedCat = old('category_id', (string) $product['category_id']);
$selectedActive = old('is_active', (string) $product['is_active']);
?>
<div class="mb-4">
  <a href="<?php echo e(base_url('products/show?id=' . (int) $product['id'])); ?>" class="text-decoration-none small text-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Produk
  </a>
  <h2 class="h5 fw-bold mt-2 mb-0">Edit Produk: <?php echo e($product['name']); ?></h2>
</div>

<div class="fs-card p-3 p-md-4" style="max-width: 720px;">
  <form method="post" action="<?php echo e(base_url('products/update')); ?>" enctype="multipart/form-data" data-loading-form>
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>">

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="product_code" class="form-label small fw-semibold">Kode Produk</label>
        <input
          type="text"
          class="form-control text-uppercase font-monospace"
          id="product_code"
          name="product_code"
          value="<?php echo e(old('product_code', (string) $product['product_code'])); ?>"
          maxlength="30"
          required
        >
      </div>

      <div class="col-12 col-md-8">
        <label for="name" class="form-label small fw-semibold">Nama Produk</label>
        <input
          type="text"
          class="form-control"
          id="name"
          name="name"
          value="<?php echo e(old('name', (string) $product['name'])); ?>"
          maxlength="150"
          required
        >
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="category_id" class="form-label small fw-semibold">Kategori</label>
        <select class="form-select" id="category_id" name="category_id" required>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo (int) $cat['id']; ?>" <?php echo $selectedCat == (string) $cat['id'] ? 'selected' : ''; ?>>
              <?php echo e($cat['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12 col-md-4">
        <label for="clothing_type" class="form-label small fw-semibold">Jenis Ukuran</label>
        <?php if (!empty($hasVariants)): ?>
          <input type="hidden" name="clothing_type" value="<?php echo e($product['clothing_type']); ?>">
          <input type="text" class="form-control bg-light" value="<?php echo e($product['clothing_type'] === 'bawahan' ? 'Bawahan (28–38)' : 'Atasan (S–XXL)'); ?>" readonly>
          <div class="form-text">Terkunci karena sudah ada variasi.</div>
        <?php else: ?>
          <select class="form-select" id="clothing_type" name="clothing_type">
            <option value="atasan" <?php echo $selectedType === 'atasan' ? 'selected' : ''; ?>>Atasan (S–XXL)</option>
            <option value="bawahan" <?php echo $selectedType === 'bawahan' ? 'selected' : ''; ?>>Bawahan (28–38)</option>
          </select>
        <?php endif; ?>
      </div>

      <div class="col-12 col-md-4">
        <label for="is_active" class="form-label small fw-semibold">Status</label>
        <select class="form-select" id="is_active" name="is_active">
          <option value="1" <?php echo $selectedActive === '1' ? 'selected' : ''; ?>>Aktif</option>
          <option value="0" <?php echo $selectedActive === '0' ? 'selected' : ''; ?>>Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label small fw-semibold">Deskripsi</label>
      <textarea class="form-control" id="description" name="description" rows="3"><?php echo e(old('description', (string) ($product['description'] ?? ''))); ?></textarea>
    </div>

    <div class="mb-4">
      <label for="image" class="form-label small fw-semibold">Ganti Foto Produk (Opsional)</label>
      <?php if (!empty($product['image'])): ?>
        <div class="mb-2">
          <img
            src="<?php echo e(asset_url('uploads/products/' . $product['image'])); ?>"
            alt="<?php echo e($product['name']); ?>"
            style="width: 72px; height: 72px; object-fit: cover; border-radius: 6px; border: 1px solid #E5EAF0;"
          >
        </div>
      <?php endif; ?>
      <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary px-4" data-loading-btn data-loading-text="Memperbarui...">
        Simpan Perubahan
      </button>
      <a href="<?php echo e(base_url('products/show?id=' . (int) $product['id'])); ?>" class="btn btn-outline-secondary px-4">Batal</a>
    </div>
  </form>
</div>
