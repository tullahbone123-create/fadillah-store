<?php
/**
 * Riwayat Transaksi Penjualan (Role-Based: Admin semua / Kasir milik sendiri) — FADILLAH STORE
 * Lokasi: app/views/sales/history.php
 */

declare(strict_types=1);

$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$items = $result['items'] ?? [];
$summary = $result['summary'] ?? [];
$page = (int) ($result['page'] ?? 1);
$totalPages = (int) ($result['total_pages'] ?? 1);
$totalItems = (int) ($result['total_items'] ?? 0);

$buildPageUrl = static function (int $targetPage) use ($filters): string {
    return base_url('sales/history?' . http_build_query([
        'start_date' => $filters['start_date'],
        'end_date'   => $filters['end_date'],
        'cashier_id' => $filters['cashier_id'],
        'page'       => $targetPage,
    ]));
};
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1"><?php echo $isAdmin ? 'Riwayat Transaksi Penjualan' : 'Riwayat Transaksi Anda'; ?></h2>
    <p class="small text-secondary mb-0">
      <?php echo $isAdmin
        ? 'Pantau seluruh transaksi tunai di toko dan buka struk per nomor transaksi.'
        : 'Menampilkan transaksi penjualan tunai yang Anda catat sendiri.'; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <?php if ($isAdmin): ?>
      <a href="<?php echo e(base_url('reports/sales')); ?>" class="btn btn-outline-secondary btn-sm px-3">
        <i class="bi bi-bar-chart-line me-1"></i> Buka Laporan Lengkap
      </a>
    <?php endif; ?>
    <a href="<?php echo e(base_url('sales/create')); ?>" class="btn fs-btn-accent btn-sm px-3 fw-semibold">
      <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
    </a>
  </div>
</div>

<!-- Ringkasan Periode -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-4">
    <div class="fs-stat-card">
      <div class="small text-secondary">Jumlah Transaksi</div>
      <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) ($summary['total_transactions'] ?? 0); ?> Trx</div>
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
        <?php echo e(format_rupiah($summary['total_revenue'] ?? 0)); ?>
      </div>
    </div>
  </div>
</div>

<div class="fs-card p-3 p-md-4">
  <form method="get" action="<?php echo e(base_url('sales/history')); ?>" class="row g-2 align-items-end mb-3">
    <div class="col-6 col-md-3">
      <label for="start_date" class="form-label small fw-semibold">Dari Tanggal</label>
      <input type="date" id="start_date" name="start_date" value="<?php echo e($filters['start_date']); ?>" class="form-control form-control-sm">
    </div>
    <div class="col-6 col-md-3">
      <label for="end_date" class="form-label small fw-semibold">Sampai Tanggal</label>
      <input type="date" id="end_date" name="end_date" value="<?php echo e($filters['end_date']); ?>" class="form-control form-control-sm">
    </div>
    <?php if ($isAdmin): ?>
      <div class="col-12 col-md-3">
        <label for="cashier_id" class="form-label small fw-semibold">Kasir</label>
        <select id="cashier_id" name="cashier_id" class="form-select form-select-sm">
          <option value="0">Semua Kasir</option>
          <?php foreach ($cashiers as $c): ?>
            <option value="<?php echo (int) $c['id']; ?>" <?php echo (int) $filters['cashier_id'] === (int) $c['id'] ? 'selected' : ''; ?>>
              <?php echo e($c['name']); ?> (<?php echo e($c['role']); ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>
    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary btn-sm px-3">Tampilkan</button>
      <a href="<?php echo e(base_url('sales/history')); ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>No. Transaksi</th>
          <th>Tanggal</th>
          <th>Kasir</th>
          <th class="text-end">Item</th>
          <th class="text-end">Total Penjualan</th>
          <th class="text-end">Uang Diterima</th>
          <th class="text-end">Kembalian</th>
          <th class="text-end">Struk</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="8">
              <div class="fs-empty-state">
                <i class="bi bi-receipt"></i>
                <p class="fw-semibold text-dark mb-1">Belum ada transaksi pada periode ini</p>
                <p class="small mb-0">Ubah rentang tanggal filter atau catat transaksi baru.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $row): ?>
            <tr>
              <td class="font-monospace small fw-semibold text-nowrap"><?php echo e($row['invoice_number']); ?></td>
              <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $row['transaction_date'], true)); ?></td>
              <td class="small"><?php echo e($row['cashier_name']); ?></td>
              <td class="text-end small tabular-nums"><?php echo (int) $row['total_items']; ?> pcs</td>
              <td class="text-end fw-semibold tabular-nums text-nowrap"><?php echo e(format_rupiah($row['total_amount'])); ?></td>
              <td class="text-end small tabular-nums text-nowrap"><?php echo e(format_rupiah($row['cash_received'])); ?></td>
              <td class="text-end small tabular-nums text-nowrap"><?php echo e(format_rupiah($row['change_amount'])); ?></td>
              <td class="text-end text-nowrap">
                <a href="<?php echo e(base_url('sales/show?id=' . (int) $row['id'])); ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-eye me-1"></i> Struk
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Navigasi riwayat transaksi" class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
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
