<?php
/**
 * Form Penambahan & Penyesuaian Stok Varian (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/stocks/adjust.php
 */

declare(strict_types=1);

$variantId = (int) $variant['id'];
$productId = (int) $variant['product_id'];
$currentStock = (int) $variant['stock'];
$minStock = (int) $variant['minimum_stock'];
$selectedMode = old('mode', 'IN');
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
  <div>
    <a href="<?php echo e(base_url('stocks')); ?>" class="text-decoration-none small text-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Stok
    </a>
    <h2 class="h5 fw-bold mt-2 mb-0">Penyesuaian Stok Varian</h2>
  </div>
  <a href="<?php echo e(base_url('products/show?id=' . $productId)); ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-box-seam me-1"></i> Lihat Detail Produk
  </a>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-5">
    <div class="fs-card p-3 p-md-4">
      <!-- Ringkasan Varian -->
      <div class="pb-3 mb-3 border-bottom" style="border-color: #E5EAF0 !important;">
        <div class="small text-secondary"><?php echo e($variant['category_name']); ?></div>
        <div class="fw-bold text-dark fs-6"><?php echo e($variant['product_name']); ?></div>
        <div class="d-flex flex-wrap gap-2 mt-2 small">
          <span class="font-monospace fw-semibold px-2 py-0.5 rounded bg-light border"><?php echo e($variant['sku']); ?></span>
          <span class="px-2 py-0.5 rounded bg-light border">Warna: <strong><?php echo e($variant['color']); ?></strong></span>
          <span class="px-2 py-0.5 rounded bg-light border">Ukuran: <strong><?php echo e($variant['size']); ?></strong></span>
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between p-3 rounded mb-3" style="background-color: #F5F7FA; border: 1px solid #E5EAF0;">
        <div>
          <div class="small text-secondary">Stok Saat Ini</div>
          <div class="fs-4 fw-bold tabular-nums" style="color: #101C32;"><?php echo $currentStock; ?> pcs</div>
        </div>
        <div class="text-end">
          <div class="small text-secondary">Batas Minimum</div>
          <div class="fw-semibold tabular-nums"><?php echo $minStock; ?> pcs</div>
        </div>
      </div>

      <form method="post" action="<?php echo e(base_url('stocks/adjust')); ?>" data-loading-form>
        <?php echo csrf_field(); ?>
        <input type="hidden" name="variant_id" value="<?php echo $variantId; ?>">

        <div class="mb-3">
          <label for="mode" class="form-label small fw-semibold">Jenis Perubahan Stok</label>
          <select class="form-select" id="mode" name="mode" required>
            <option value="IN" <?php echo $selectedMode === 'IN' ? 'selected' : ''; ?>>
              Stok Masuk (+ Tambah dari jumlah saat ini)
            </option>
            <option value="ADJUSTMENT" <?php echo $selectedMode === 'ADJUSTMENT' ? 'selected' : ''; ?>>
              Penyesuaian Opname (= Tetapkan stok fisik baru)
            </option>
          </select>
        </div>

        <div class="mb-3">
          <label for="amount" class="form-label small fw-semibold" id="amount_label">
            Jumlah Stok Masuk (pcs)
          </label>
          <input
            type="number"
            class="form-control"
            id="amount"
            name="amount"
            min="1"
            step="1"
            value="<?php echo e(old('amount')); ?>"
            placeholder="Masukkan angka bulat"
            required
          >
          <div class="form-text" id="preview_after">
            Estimasi stok akhir akan dihitung otomatis dan divalidasi di server (anti-negatif).
          </div>
        </div>

        <div class="mb-4">
          <label for="notes" class="form-label small fw-semibold">Keterangan / Alasan Perubahan</label>
          <textarea
            class="form-control"
            id="notes"
            name="notes"
            rows="2"
            maxlength="255"
            placeholder="Contoh: Restock kiriman supplier, atau hasil cek fisik rak"
            required
          ><?php echo e(old('notes')); ?></textarea>
        </div>

        <button type="submit" class="btn fs-btn-primary w-100" data-loading-btn data-loading-text="Memproses Stok...">
          Simpan Penyesuaian Stok
        </button>
      </form>
    </div>
  </div>

  <!-- Riwayat Pergerakan Stok Varian Ini -->
  <div class="col-12 col-lg-7">
    <div class="fs-card p-3 p-md-4 h-100">
      <h3 class="h6 fw-bold mb-1">Riwayat Stok Varian <?php echo e($variant['sku']); ?></h3>
      <p class="small text-secondary mb-3">10 catatan pergerakan stok terakhir untuk varian ini.</p>

      <div class="table-responsive">
        <table class="table fs-table mb-0">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Jenis</th>
              <th class="text-end">Qty</th>
              <th class="text-end">Saldo</th>
              <th>Petugas</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($history)): ?>
              <tr>
                <td colspan="6">
                  <div class="fs-empty-state">
                    <i class="bi bi-clock-history"></i>
                    <p class="small mb-0">Belum ada riwayat pergerakan stok untuk varian ini.</p>
                  </div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($history as $h): ?>
                <?php
                $qty = (int) $h['quantity'];
                $type = (string) $h['movement_type'];
                $typeLabel = $type === 'IN' ? 'Masuk' : ($type === 'OUT' ? 'Keluar' : 'Opname');
                $qtyText = $qty > 0 ? '+' . $qty : (string) $qty;
                ?>
                <tr>
                  <td class="small text-secondary text-nowrap">
                    <?php echo e(format_tanggal_indo((string) $h['created_at'], true)); ?>
                    <div class="font-monospace" style="font-size: 0.7rem;"><?php echo e($h['movement_code']); ?></div>
                  </td>
                  <td class="small text-nowrap">
                    <?php if ($type === 'IN'): ?>
                      <span class="fw-semibold" style="color: #16A085;"><?php echo e($typeLabel); ?></span>
                    <?php elseif ($type === 'OUT'): ?>
                      <span class="text-danger fw-semibold"><?php echo e($typeLabel); ?></span>
                    <?php else: ?>
                      <span class="text-primary fw-semibold"><?php echo e($typeLabel); ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end fw-bold tabular-nums <?php echo $qty >= 0 ? 'text-success' : 'text-danger'; ?>">
                    <?php echo e($qtyText); ?>
                  </td>
                  <td class="text-end small tabular-nums text-nowrap">
                    <?php echo (int) $h['stock_before']; ?> &rarr; <strong><?php echo (int) $h['stock_after']; ?></strong>
                  </td>
                  <td class="small text-nowrap"><?php echo e($h['user_name']); ?></td>
                  <td class="small text-secondary"><?php echo e($h['notes'] ?: '-'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var currentStock = <?php echo $currentStock; ?>;
  var modeSelect = document.getElementById('mode');
  var amountInput = document.getElementById('amount');
  var amountLabel = document.getElementById('amount_label');
  var previewEl = document.getElementById('preview_after');

  function updatePreview() {
    var mode = modeSelect.value;
    var val = parseInt(amountInput.value, 10);

    previewEl.textContent = '';

    if (mode === 'IN') {
      amountLabel.textContent = 'Jumlah Stok Masuk (pcs)';
      amountInput.min = '1';
      if (!isNaN(val) && val > 0) {
        previewEl.appendChild(document.createTextNode('Estimasi stok setelah ditambah: '));
        var strongIn = document.createElement('strong');
        strongIn.textContent = (currentStock + val) + ' pcs';
        previewEl.appendChild(strongIn);
      } else {
        previewEl.textContent = 'Masukkan jumlah barang baru yang masuk (minimal 1 pcs).';
      }
    } else {
      amountLabel.textContent = 'Stok Fisik Akhir yang Baru (pcs)';
      amountInput.min = '0';
      if (!isNaN(val) && val >= 0) {
        var diff = val - currentStock;
        var diffText = diff >= 0 ? '+' + diff : String(diff);
        previewEl.appendChild(document.createTextNode('Stok akan diubah menjadi '));
        var strongAdj = document.createElement('strong');
        strongAdj.textContent = val + ' pcs';
        previewEl.appendChild(strongAdj);
        previewEl.appendChild(document.createTextNode(' (selisih ' + diffText + ' pcs).'));
      } else {
        previewEl.textContent = 'Masukkan jumlah stok fisik hasil penghitungan ulang (minimal 0).';
      }
    }
  }

  modeSelect.addEventListener('change', updatePreview);
  amountInput.addEventListener('input', updatePreview);
  updatePreview();
});
</script>
