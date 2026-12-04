<?php
/**
 * Detail Produk & Pengelolaan Variasi Warna/Ukuran — FADILLAH STORE
 * Lokasi: app/views/products/show.php
 */

declare(strict_types=1);

$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$productId = (int) $product['id'];
$isActive = (int) ($product['is_active'] ?? 1) === 1;
$typeLabel = ($product['clothing_type'] ?? 'atasan') === 'bawahan'
    ? 'Celana / Bawahan (Ukuran 28–38)'
    : 'Atasan (Ukuran S–XXL)';
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <a href="<?php echo e(base_url('products')); ?>" class="text-decoration-none small text-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
    </a>
    <h2 class="h5 fw-bold mt-2 mb-0"><?php echo e($product['name']); ?></h2>
  </div>
  <?php if ($isAdmin): ?>
    <div class="d-flex flex-wrap gap-2">
      <a href="<?php echo e(base_url('products/edit?id=' . $productId)); ?>" class="btn btn-outline-secondary btn-sm px-3">
        <i class="bi bi-pencil me-1"></i> Edit Produk
      </a>
      <form
        method="post"
        action="<?php echo e(base_url('products/delete')); ?>"
        class="d-inline"
        onsubmit="return confirm('Hapus produk <?php echo e($product['name']); ?>? Pastikan belum ada riwayat transaksi atau stok.');"
      >
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo $productId; ?>">
        <button type="submit" class="btn btn-outline-danger btn-sm px-3">
          <i class="bi bi-trash me-1"></i> Hapus Produk
        </button>
      </form>
    </div>
  <?php endif; ?>
</div>

<!-- Ringkasan Produk Induk -->
<div class="fs-card p-3 p-md-4 mb-4">
  <div class="row g-3 align-items-center">
    <div class="col-auto">
      <?php if (!empty($product['image'])): ?>
        <img
          src="<?php echo e(asset_url('uploads/products/' . $product['image'])); ?>"
          alt="<?php echo e($product['name']); ?>"
          style="width: 92px; height: 92px; object-fit: cover; border-radius: 8px; border: 1px solid #E5EAF0;"
        >
      <?php else: ?>
        <div
          class="d-flex align-items-center justify-content-center bg-light border text-secondary"
          style="width: 92px; height: 92px; border-radius: 8px;"
        >
          <i class="bi bi-image fs-3"></i>
        </div>
      <?php endif; ?>
    </div>

    <div class="col">
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="font-monospace small fw-bold px-2 py-1 rounded bg-light border text-dark">
          <?php echo e($product['product_code']); ?>
        </span>
        <span class="small text-secondary"><?php echo e($product['category_name']); ?></span>
        <span class="text-secondary small">·</span>
        <span class="small text-secondary"><?php echo e($typeLabel); ?></span>
        <span class="text-secondary small">·</span>
        <?php echo $isActive
          ? '<span class="small text-success fw-semibold">Aktif</span>'
          : '<span class="small text-secondary fw-semibold">Nonaktif</span>'; ?>
      </div>

      <p class="small text-secondary mb-2">
        <?php echo !empty($product['description'])
          ? nl2br(e($product['description']))
          : 'Belum ada deskripsi produk.'; ?>
      </p>

      <div class="d-flex flex-wrap gap-4 small">
        <div>
          <span class="text-secondary">Jumlah Variasi:</span>
          <strong class="ms-1 tabular-nums"><?php echo count($variants); ?> varian</strong>
        </div>
        <div>
          <span class="text-secondary">Total Stok Fisik:</span>
          <strong class="ms-1 tabular-nums" style="color: #16A085;"><?php echo (int) $totalStock; ?> pcs</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Daftar Variasi Warna & Ukuran -->
<div class="fs-card p-3 p-md-4 mb-4">
  <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
    <div>
      <h3 class="h6 fw-bold mb-1">Daftar Variasi Warna &amp; Ukuran</h3>
      <p class="small text-secondary mb-0">
        Setiap kombinasi warna dan ukuran memiliki kode SKU dan jumlah stok masing-masing.
      </p>
    </div>
    <a href="<?php echo e(base_url('stocks?q=' . urlencode((string) $product['product_code']))); ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-archive me-1"></i> Cek di Modul Stok
    </a>
  </div>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>SKU</th>
          <th>Warna</th>
          <th>Ukuran</th>
          <?php if ($isAdmin): ?>
            <th class="text-end">Harga Modal</th>
          <?php endif; ?>
          <th class="text-end">Harga Jual</th>
          <th class="text-end">Stok</th>
          <th class="text-end">Min. Stok</th>
          <th>Status Stok</th>
          <?php if ($isAdmin): ?>
            <th class="text-end">Aksi</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($variants)): ?>
          <tr>
            <td colspan="<?php echo $isAdmin ? 9 : 6; ?>">
              <div class="fs-empty-state">
                <i class="bi bi-layers"></i>
                <p class="fw-semibold text-dark mb-1">Belum ada variasi warna dan ukuran</p>
                <p class="small mb-0">
                  <?php echo $isAdmin
                    ? 'Gunakan formulir di bawah untuk menambahkan variasi pertama produk ini.'
                    : 'Hubungi Admin toko untuk menambahkan variasi produk ini.'; ?>
                </p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($variants as $v): ?>
            <?php
            $vId = (int) $v['id'];
            $stock = (int) $v['stock'];
            $minStock = (int) $v['minimum_stock'];
            ?>
            <tr>
              <td class="font-monospace small fw-semibold text-nowrap"><?php echo e($v['sku']); ?></td>
              <td><?php echo e($v['color']); ?></td>
              <td>
                <span class="fw-semibold px-2 py-0.5 rounded bg-light border small">
                  <?php echo e($v['size']); ?>
                </span>
              </td>
              <?php if ($isAdmin): ?>
                <td class="text-end small tabular-nums text-nowrap"><?php echo e(format_rupiah($v['cost_price'])); ?></td>
              <?php endif; ?>
              <td class="text-end small tabular-nums fw-semibold text-nowrap"><?php echo e(format_rupiah($v['selling_price'])); ?></td>
              <td class="text-end fw-bold tabular-nums"><?php echo $stock; ?></td>
              <td class="text-end small text-secondary tabular-nums"><?php echo $minStock; ?></td>
              <td class="small text-nowrap">
                <?php if ($stock === 0): ?>
                  <span class="text-danger fw-bold">Stok Habis (0)</span>
                <?php elseif ($stock <= $minStock): ?>
                  <span class="text-warning fw-semibold">Stok Menipis</span>
                <?php else: ?>
                  <span class="fw-semibold" style="color: #16A085;">Stok Aman</span>
                <?php endif; ?>
              </td>
              <?php if ($isAdmin): ?>
                <td class="text-end text-nowrap">
                  <a
                    href="<?php echo e(base_url('stocks/adjust?variant_id=' . $vId)); ?>"
                    class="btn btn-outline-success btn-sm"
                    title="Tambah atau sesuaikan stok varian ini"
                  >
                    <i class="bi bi-plus-slash-minus me-1"></i> Stok
                  </a>
                  <a
                    href="<?php echo e(base_url('variants/edit?id=' . $vId)); ?>"
                    class="btn btn-outline-secondary btn-sm"
                    title="Edit Variasi"
                  >
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form
                    method="post"
                    action="<?php echo e(base_url('variants/delete')); ?>"
                    class="d-inline"
                    onsubmit="return confirm('Hapus variasi <?php echo e($v['sku']); ?>? Variasi hanya bisa dihapus jika belum memiliki riwayat stok atau transaksi.');"
                  >
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $vId; ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Variasi">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($isAdmin): ?>
  <!-- Form Tambah Variasi Baru (Khusus Admin) -->
  <div class="fs-card p-3 p-md-4">
    <h3 class="h6 fw-bold mb-1">Tambah Variasi Baru</h3>
    <p class="small text-secondary mb-3">
      Kombinasi warna dan ukuran tidak boleh duplikat pada produk yang sama.
      Ukuran yang tersedia mengikuti jenis pakaian (<strong><?php echo e($typeLabel); ?></strong>).
    </p>

    <form method="post" action="<?php echo e(base_url('variants/store')); ?>" data-loading-form>
      <?php echo csrf_field(); ?>
      <input type="hidden" name="product_id" value="<?php echo $productId; ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
          <label for="var_color" class="form-label small fw-semibold">Warna</label>
          <input
            type="text"
            class="form-control"
            id="var_color"
            name="color"
            value="<?php echo e(old('color')); ?>"
            placeholder="Contoh: Hitam, Navy, Putih"
            maxlength="50"
            required
          >
        </div>

        <div class="col-6 col-md-3">
          <label for="var_size" class="form-label small fw-semibold">Ukuran</label>
          <select class="form-select" id="var_size" name="size" required>
            <option value="">-- Pilih Ukuran --</option>
            <?php foreach ($allowedSizes as $sz): ?>
              <option value="<?php echo e($sz); ?>" <?php echo old('size') === $sz ? 'selected' : ''; ?>>
                <?php echo e($sz); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-6 col-md-5">
          <label for="var_sku" class="form-label small fw-semibold">Kode SKU Varian</label>
          <input
            type="text"
            class="form-control font-monospace text-uppercase"
            id="var_sku"
            name="sku"
            value="<?php echo e(old('sku')); ?>"
            placeholder="Otomatis: <?php echo e($product['product_code']); ?>-WAR-UK"
            maxlength="50"
          >
          <div class="form-text">Kosongkan untuk generate otomatis dari kode produk, warna, dan ukuran.</div>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
          <label for="var_cost_price" class="form-label small fw-semibold">Harga Modal (Rp)</label>
          <input
            type="number"
            min="0"
            step="500"
            class="form-control"
            id="var_cost_price"
            name="cost_price"
            value="<?php echo e(old('cost_price')); ?>"
            placeholder="45000"
            required
          >
        </div>

        <div class="col-6 col-md-3">
          <label for="var_selling_price" class="form-label small fw-semibold">Harga Jual (Rp)</label>
          <input
            type="number"
            min="0"
            step="500"
            class="form-control"
            id="var_selling_price"
            name="selling_price"
            value="<?php echo e(old('selling_price')); ?>"
            placeholder="75000"
            required
          >
        </div>

        <div class="col-6 col-md-3">
          <label for="var_stock" class="form-label small fw-semibold">Stok Awal (pcs)</label>
          <input
            type="number"
            min="0"
            class="form-control"
            id="var_stock"
            name="stock"
            value="<?php echo e(old('stock', '0')); ?>"
            required
          >
        </div>

        <div class="col-6 col-md-3">
          <label for="var_minimum_stock" class="form-label small fw-semibold">Batas Min. Stok</label>
          <input
            type="number"
            min="0"
            class="form-control"
            id="var_minimum_stock"
            name="minimum_stock"
            value="<?php echo e(old('minimum_stock', '5')); ?>"
            required
          >
        </div>
      </div>

      <button type="submit" class="btn fs-btn-accent px-4" data-loading-btn data-loading-text="Menambahkan...">
        <i class="bi bi-plus-lg me-1"></i> Tambah Variasi
      </button>
    </form>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var productCode = <?php echo json_encode((string) $product['product_code']); ?>;
    var colorInput = document.getElementById('var_color');
    var sizeSelect = document.getElementById('var_size');
    var skuInput = document.getElementById('var_sku');
    var manuallyEdited = skuInput.value.trim() !== '';

    skuInput.addEventListener('input', function () {
      manuallyEdited = skuInput.value.trim() !== '';
    });

    function suggestSku() {
      if (manuallyEdited) return;
      var color = (colorInput.value || '').replace(/[^a-zA-Z0-9]/g, '').substring(0, 3).toUpperCase();
      var size = (sizeSelect.value || '').trim().toUpperCase();
      if (color && size) {
        skuInput.value = productCode + '-' + color + '-' + size;
      }
    }

    colorInput.addEventListener('input', suggestSku);
    sizeSelect.addEventListener('change', suggestSku);
  });
  </script>
<?php endif; ?>
