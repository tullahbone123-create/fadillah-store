<?php
/**
 * Laporan Produk Terlaris (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/reports/top_products.php
 */

declare(strict_types=1);

$activeReportTab = 'top_products';
require __DIR__ . '/_nav.php';

$items = $result['items'] ?? [];
$summary = $result['summary'] ?? [];
?>
<div class="print-only-header mb-3 pb-2 border-bottom" style="border-color: #101C32 !important;">
  <div class="fw-bold fs-5"><?php echo e(APP_NAME . ' — ' . STORE_NAME . ', ' . STORE_LOCATION); ?></div>
  <div class="fw-semibold">Laporan Produk Terlaris</div>
  <div class="small text-secondary">
    Periode: <?php echo e($filters['period_label']); ?> | Tanggal Cetak: <?php echo e(format_tanggal_indo(date('Y-m-d H:i:s'), true)); ?>
  </div>
</div>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4 no-print">
  <div>
    <h2 class="h5 fw-bold mb-1">Laporan Produk Terlaris</h2>
    <p class="small text-secondary mb-0">
      Diurutkan berdasarkan jumlah unit terjual terbanyak · Periode: <strong><?php echo e($filters['period_label']); ?></strong>
    </p>
  </div>
  <button type="button" onclick="window.print()" class="btn fs-btn-primary btn-sm px-3">
    <i class="bi bi-printer me-1"></i> Cetak Laporan
  </button>
</div>

<div class="row g-3 mb-4">
  <div class="col-12 col-sm-4">
    <div class="fs-stat-card">
      <div class="small text-secondary">Jumlah Produk Terjual</div>
      <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) ($summary['product_count'] ?? 0); ?> Produk</div>
    </div>
  </div>
  <div class="col-12 col-sm-4">
    <div class="fs-stat-card">
      <div class="small text-secondary">Total Unit Terjual</div>
      <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) ($summary['total_units'] ?? 0); ?> pcs</div>
    </div>
  </div>
  <div class="col-12 col-sm-4">
    <div class="fs-stat-card">
      <div class="small text-secondary">Total Nilai Penjualan</div>
      <div class="fs-4 fw-bold tabular-nums mt-1" style="color: #16A085;">
        <?php echo e(format_rupiah($summary['total_sales'] ?? 0)); ?>
      </div>
    </div>
  </div>
</div>

<div class="fs-card p-3 p-md-4">
  <form method="get" action="<?php echo e(base_url('reports/top-products')); ?>" class="row g-2 align-items-end mb-4 no-print">
    <div class="col-12 col-md-3">
      <label for="preset" class="form-label small fw-semibold">Periode Cepat</label>
      <select name="preset" id="preset" class="form-select form-select-sm">
        <option value="today" <?php echo $filters['preset'] === 'today' ? 'selected' : ''; ?>>Hari Ini</option>
        <option value="yesterday" <?php echo $filters['preset'] === 'yesterday' ? 'selected' : ''; ?>>Kemarin</option>
        <option value="last_7_days" <?php echo $filters['preset'] === 'last_7_days' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
        <option value="this_month" <?php echo $filters['preset'] === 'this_month' ? 'selected' : ''; ?>>Bulan Ini</option>
        <option value="month" <?php echo $filters['preset'] === 'month' ? 'selected' : ''; ?>>Bulan Tertentu</option>
        <option value="custom" <?php echo $filters['preset'] === 'custom' ? 'selected' : ''; ?>>Rentang Khusus</option>
      </select>
    </div>

    <div class="col-6 col-md-2" id="wrapMonth" style="<?php echo $filters['preset'] === 'month' ? '' : 'display:none;'; ?>">
      <label for="month" class="form-label small fw-semibold">Pilih Bulan</label>
      <input type="month" id="month" name="month" value="<?php echo e($filters['month']); ?>" class="form-control form-control-sm">
    </div>

    <div class="col-6 col-md-2 wrap-custom-date" style="<?php echo $filters['preset'] === 'custom' ? '' : 'display:none;'; ?>">
      <label for="start_date" class="form-label small fw-semibold">Dari Tanggal</label>
      <input type="date" id="start_date" name="start_date" value="<?php echo e($filters['start_date']); ?>" class="form-control form-control-sm">
    </div>

    <div class="col-6 col-md-2 wrap-custom-date" style="<?php echo $filters['preset'] === 'custom' ? '' : 'display:none;'; ?>">
      <label for="end_date" class="form-label small fw-semibold">Sampai Tanggal</label>
      <input type="date" id="end_date" name="end_date" value="<?php echo e($filters['end_date']); ?>" class="form-control form-control-sm">
    </div>

    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary btn-sm px-3">Tampilkan</button>
      <a href="<?php echo e(base_url('reports/top-products')); ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th style="width: 60px;">Peringkat</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th class="text-end">Unit Terjual</th>
          <th class="text-end">Total Nilai Penjualan</th>
          <th class="text-end">Laba Kotor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="6">
              <div class="fs-empty-state">
                <i class="bi bi-award"></i>
                <p class="fw-semibold text-dark mb-1">Belum ada data penjualan produk pada periode ini</p>
                <p class="small mb-0">Pilih rentang tanggal lain untuk melihat peringkat produk terlaris.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $idx => $row): ?>
            <tr>
              <td class="fw-bold tabular-nums">#<?php echo $idx + 1; ?></td>
              <td>
                <div class="fw-semibold text-dark"><?php echo e($row['product_name']); ?></div>
                <div class="font-monospace small text-secondary"><?php echo e($row['product_code']); ?></div>
              </td>
              <td class="small"><?php echo e($row['category_name']); ?></td>
              <td class="text-end fw-bold tabular-nums"><?php echo (int) $row['total_units']; ?> pcs</td>
              <td class="text-end fw-semibold tabular-nums text-nowrap"><?php echo e(format_rupiah($row['total_sales'])); ?></td>
              <td class="text-end small fw-semibold tabular-nums text-nowrap" style="color: #16A085;">
                <?php echo e(format_rupiah($row['gross_profit'])); ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var preset = document.getElementById('preset');
  var wrapMonth = document.getElementById('wrapMonth');
  var customCols = document.querySelectorAll('.wrap-custom-date');

  function toggleDateInputs() {
    if (!preset) return;
    wrapMonth.style.display = preset.value === 'month' ? '' : 'none';
    customCols.forEach(function (el) {
      el.style.display = preset.value === 'custom' ? '' : 'none';
    });
  }

  if (preset) {
    preset.addEventListener('change', toggleDateInputs);
    toggleDateInputs();
  }
});
</script>
