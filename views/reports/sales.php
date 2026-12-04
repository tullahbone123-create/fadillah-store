<?php
/**
 * Laporan Penjualan & Filter Lengkap (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/reports/sales.php
 */

declare(strict_types=1);

$activeReportTab = 'sales';
require __DIR__ . '/_nav.php';

$items = $result['items'] ?? [];
$summary = $result['summary'] ?? [];
$page = (int) ($result['page'] ?? 1);
$totalPages = (int) ($result['total_pages'] ?? 1);
$totalItems = (int) ($result['total_items'] ?? 0);

$filterParams = [
    'preset'     => $filters['preset'],
    'month'      => $filters['month'],
    'start_date' => $filters['start_date'],
    'end_date'   => $filters['end_date'],
    'cashier_id' => $filters['cashier_id'],
];
$exportQuery = http_build_query($filterParams);
$buildPageUrl = static function (int $targetPage) use ($filterParams): string {
    return base_url('reports/sales?' . http_build_query(array_merge($filterParams, ['page' => $targetPage])));
};
?>
<!-- Header khusus mode cetak -->
<div class="print-only-header mb-3 pb-2 border-bottom" style="border-color: #101C32 !important;">
  <div class="fw-bold fs-5"><?php echo e(APP_NAME . ' — ' . STORE_NAME . ', ' . STORE_LOCATION); ?></div>
  <div class="fw-semibold">Laporan Penjualan Tunai</div>
  <div class="small text-secondary">
    Periode: <?php echo e($filters['period_label']); ?> | Tanggal Cetak: <?php echo e(format_tanggal_indo(date('Y-m-d H:i:s'), true)); ?>
  </div>
</div>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4 no-print">
  <div>
    <h2 class="h5 fw-bold mb-1">Laporan Penjualan</h2>
    <p class="small text-secondary mb-0">
      Periode aktif: <strong><?php echo e($filters['period_label']); ?></strong>
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?php echo e(base_url('reports/sales/export-excel?' . $exportQuery)); ?>" class="btn btn-outline-success btn-sm px-3 bg-white">
      <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
    </a>
    <a href="<?php echo e(base_url('reports/sales/export-pdf?' . $exportQuery)); ?>" class="btn btn-outline-danger btn-sm px-3 bg-white">
      <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
    </a>
    <button type="button" onclick="window.print()" class="btn fs-btn-primary btn-sm px-3">
      <i class="bi bi-printer me-1"></i> Cetak
    </button>
  </div>
</div>

<!-- Kartu Ringkasan Hasil Filter -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="fs-stat-card">
      <div class="small text-secondary">Jumlah Transaksi</div>
      <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) ($summary['total_transactions'] ?? 0); ?></div>
      <div class="small text-secondary mt-1"><?php echo (int) ($summary['total_units'] ?? 0); ?> unit terjual</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="fs-stat-card">
      <div class="small text-secondary">Total Pendapatan (Omzet)</div>
      <div class="fs-4 fw-bold tabular-nums mt-1" style="color: #101C32;"><?php echo e(format_rupiah($summary['total_revenue'] ?? 0)); ?></div>
      <div class="small text-secondary mt-1">Nilai penjualan tunai</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="fs-stat-card">
      <div class="small text-secondary">Total Harga Modal</div>
      <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo e(format_rupiah($summary['total_cost'] ?? 0)); ?></div>
      <div class="small text-secondary mt-1">Modal historis item terjual</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="fs-stat-card">
      <div class="small text-secondary">Estimasi Keuntungan Kotor</div>
      <div class="fs-4 fw-bold tabular-nums mt-1" style="color: #16A085;"><?php echo e(format_rupiah($summary['gross_profit'] ?? 0)); ?></div>
      <div class="small text-secondary mt-1">Pendapatan &minus; harga modal</div>
    </div>
  </div>
</div>

<div class="fs-card p-3 p-md-4">
  <!-- Filter Laporan Penjualan -->
  <form method="get" action="<?php echo e(base_url('reports/sales')); ?>" class="row g-2 align-items-end mb-4 no-print" id="salesFilterForm">
    <div class="col-12 col-md-2">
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

    <div class="col-12 col-md-2">
      <label for="cashier_id" class="form-label small fw-semibold">Kasir</label>
      <select name="cashier_id" id="cashier_id" class="form-select form-select-sm">
        <option value="0">Semua Kasir</option>
        <?php foreach ($cashiers as $c): ?>
          <option value="<?php echo (int) $c['id']; ?>" <?php echo (int) $filters['cashier_id'] === (int) $c['id'] ? 'selected' : ''; ?>>
            <?php echo e($c['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-12 col-md-2 d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary btn-sm px-3">Terapkan</button>
      <a href="<?php echo e(base_url('reports/sales')); ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>No. Transaksi</th>
          <th>Tanggal Transaksi</th>
          <th>Kasir</th>
          <th class="text-end">Item</th>
          <th class="text-end">Total Penjualan</th>
          <th class="text-end">Uang Diterima</th>
          <th class="text-end">Kembalian</th>
          <th class="text-end">Laba Kotor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="8">
              <div class="fs-empty-state">
                <i class="bi bi-receipt"></i>
                <p class="fw-semibold text-dark mb-1">Tidak ada transaksi penjualan pada filter ini</p>
                <p class="small mb-0">Coba pilih rentang tanggal yang lebih luas atau filter kasir lainnya.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $row): ?>
            <tr>
              <td class="font-monospace small fw-semibold text-nowrap">
                <a href="<?php echo e(base_url('sales/show?id=' . (int) $row['id'])); ?>" class="text-decoration-none" style="color: #101C32;">
                  <?php echo e($row['invoice_number']); ?>
                </a>
              </td>
              <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $row['transaction_date'], true)); ?></td>
              <td class="small"><?php echo e($row['cashier_name']); ?></td>
              <td class="text-end small tabular-nums"><?php echo (int) $row['total_items']; ?> pcs</td>
              <td class="text-end fw-semibold tabular-nums text-nowrap"><?php echo e(format_rupiah($row['total_amount'])); ?></td>
              <td class="text-end small tabular-nums text-nowrap"><?php echo e(format_rupiah($row['cash_received'])); ?></td>
              <td class="text-end small tabular-nums text-nowrap"><?php echo e(format_rupiah($row['change_amount'])); ?></td>
              <td class="text-end small fw-semibold tabular-nums text-nowrap" style="color: #16A085;">
                <?php echo e(format_rupiah($row['gross_profit'])); ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Navigasi halaman laporan penjualan" class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
      <span class="small text-secondary">
        Halaman <?php echo $page; ?> dari <?php echo $totalPages; ?> (Total <?php echo $totalItems; ?> transaksi)
      </span>
      <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
          <a class="page-link" href="<?php echo e($buildPageUrl(max(1, $page - 1))); ?>">Sebelumnya</a>
        </li>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
            <a class="page-link" href="<?php echo e($buildPageUrl($p)); ?>"><?php echo $p; ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
          <a class="page-link" href="<?php echo e($buildPageUrl(min($totalPages, $page + 1))); ?>">Berikutnya</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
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
