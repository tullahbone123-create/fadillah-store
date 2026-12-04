<?php
/**
 * Form Tambah Produk Baru (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/products/create.php
 */

declare(strict_types=1);

$selectedType = old('clothing_type', 'atasan');
?>
<div class="mb-4">
  <a href="<?php echo e(base_url('products')); ?>" class="text-decoration-none small text-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
  </a>
  <h2 class="h5 fw-bold mt-2 mb-0">Tambah Produk Pakaian</h2>
</div>

<div class="fs-card p-3 p-md-4" style="max-width: 780px;">
  <form method="post" action="<?php echo e(base_url('products/store')); ?>" enctype="multipart/form-data" data-loading-form>
    <?php echo csrf_field(); ?>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="product_code" class="form-label small fw-semibold">Kode Produk</label>
        <input
          type="text"
          class="form-control text-uppercase font-monospace"
          id="product_code"
          name="product_code"
          value="<?php echo e(old('product_code')); ?>"
          placeholder="Contoh: KPS002"
          maxlength="30"
          required
        >
        <div class="form-text">Harus unik, tanpa spasi.</div>
      </div>

      <div class="col-12 col-md-8">
        <label for="name" class="form-label small fw-semibold">Nama Produk</label>
        <input
          type="text"
          class="form-control"
          id="name"
          name="name"
          value="<?php echo e(old('name')); ?>"
          placeholder="Contoh: Kaos Polos Combed 24s"
          maxlength="150"
          required
        >
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="category_id" class="form-label small fw-semibold">Kategori</label>
        <select class="form-select" id="category_id" name="category_id" required>
          <option value="">-- Pilih Kategori --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo (int) $cat['id']; ?>" <?php echo old('category_id') == (string) $cat['id'] ? 'selected' : ''; ?>>
              <?php echo e($cat['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12 col-md-4">
        <label for="clothing_type" class="form-label small fw-semibold">Jenis Ukuran Pakaian</label>
        <select class="form-select" id="clothing_type" name="clothing_type" required>
          <option value="atasan" <?php echo $selectedType === 'atasan' ? 'selected' : ''; ?>>Atasan (S, M, L, XL, XXL)</option>
          <option value="bawahan" <?php echo $selectedType === 'bawahan' ? 'selected' : ''; ?>>Celana / Bawahan (28–38)</option>
        </select>
      </div>

      <div class="col-12 col-md-4">
        <label for="is_active" class="form-label small fw-semibold">Status Produk</label>
        <select class="form-select" id="is_active" name="is_active">
          <option value="1" <?php echo old('is_active', '1') === '1' ? 'selected' : ''; ?>>Aktif</option>
          <option value="0" <?php echo old('is_active', '1') === '0' ? 'selected' : ''; ?>>Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label small fw-semibold">Deskripsi Produk</label>
      <textarea class="form-control" id="description" name="description" rows="2" placeholder="Bahan, potongan, atau keterangan singkat produk..."><?php echo e(old('description')); ?></textarea>
    </div>

    <div class="mb-4">
      <label for="image" class="form-label small fw-semibold">Foto Produk (Opsional)</label>
      <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
      <div class="form-text">Format JPG, PNG, atau WEBP maksimal 2 MB.</div>
    </div>

    <hr class="my-4" style="border-color: #E5EAF0;">

    <h3 class="h6 fw-bold mb-1">Varian Pertama (Opsional — Bisa Ditambahkan Nanti di Detail Produk)</h3>
    <p class="small text-secondary mb-3">Isi bagian di bawah jika ingin langsung mencatat warna, ukuran, harga modal, harga jual, dan stok awal produk ini.</p>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="first_color" class="form-label small fw-semibold">Warna</label>
        <input type="text" class="form-control" id="first_color" name="first_color" value="<?php echo e(old('first_color')); ?>" placeholder="Contoh: Hitam">
      </div>
      <div class="col-6 col-md-4">
        <label for="first_size" class="form-label small fw-semibold">Ukuran</label>
        <select class="form-select" id="first_size" name="first_size">
          <option value="">-- Pilih Ukuran --</option>
        </select>
      </div>
      <div class="col-6 col-md-4">
        <label for="first_sku" class="form-label small fw-semibold">SKU Varian (Otomatis)</label>
        <input type="text" class="form-control font-monospace text-uppercase" id="first_sku" name="first_sku" value="<?php echo e(old('first_sku')); ?>" placeholder="Contoh: KPS002-HIT-L">
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <label for="first_cost_price" class="form-label small fw-semibold">Harga Modal (Rp)</label>
        <input type="number" min="0" step="500" class="form-control" id="first_cost_price" name="first_cost_price" value="<?php echo e(old('first_cost_price')); ?>" placeholder="45000">
      </div>
      <div class="col-6 col-md-3">
        <label for="first_selling_price" class="form-label small fw-semibold">Harga Jual (Rp)</label>
        <input type="number" min="0" step="500" class="form-control" id="first_selling_price" name="first_selling_price" value="<?php echo e(old('first_selling_price')); ?>" placeholder="75000">
      </div>
      <div class="col-6 col-md-3">
        <label for="first_stock" class="form-label small fw-semibold">Stok Awal</label>
        <input type="number" min="0" class="form-control" id="first_stock" name="first_stock" value="<?php echo e(old('first_stock', '0')); ?>">
      </div>
      <div class="col-6 col-md-3">
        <label for="first_minimum_stock" class="form-label small fw-semibold">Batas Min. Stok</label>
        <input type="number" min="0" class="form-control" id="first_minimum_stock" name="first_minimum_stock" value="<?php echo e(old('first_minimum_stock', '5')); ?>">
      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary px-4" data-loading-btn data-loading-text="Menyimpan...">
        Simpan Produk
      </button>
      <a href="<?php echo e(base_url('products')); ?>" class="btn btn-outline-secondary px-4">Batal</a>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var typeSelect = document.getElementById('clothing_type');
  var sizeSelect = document.getElementById('first_size');
  var codeInput = document.getElementById('product_code');
  var colorInput = document.getElementById('first_color');
  var skuInput = document.getElementById('first_sku');
  var oldSize = <?php echo json_encode(old('first_size')); ?>;

  var sizesMap = {
    atasan: ['S', 'M', 'L', 'XL', 'XXL'],
    bawahan: ['28', '30', '32', '34', '36', '38']
  };

  function renderSizes() {
    var list = sizesMap[typeSelect.value] || sizesMap.atasan;
    sizeSelect.innerHTML = '<option value="">-- Pilih Ukuran --</option>';
    list.forEach(function (sz) {
      var opt = document.createElement('option');
      opt.value = sz;
      opt.textContent = sz;
      if (oldSize === sz) opt.selected = true;
      sizeSelect.appendChild(opt);
    });
  }

  function updateSkuSuggestion() {
    var code = (codeInput.value || '').trim().toUpperCase();
    var color = (colorInput.value || '').replace(/[^a-zA-Z0-9]/g, '').substring(0, 3).toUpperCase();
    var size = (sizeSelect.value || '').trim().toUpperCase();
    if (code && color && size) {
      skuInput.value = code + '-' + color + '-' + size;
    }
  }

  typeSelect.addEventListener('change', function () {
    oldSize = '';
    renderSizes();
    updateSkuSuggestion();
  });
  codeInput.addEventListener('input', updateSkuSuggestion);
  colorInput.addEventListener('input', updateSkuSuggestion);
  sizeSelect.addEventListener('change', updateSkuSuggestion);

  renderSizes();
});
</script>
