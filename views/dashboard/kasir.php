<?php
/**
 * Dashboard Kasir — FADILLAH STORE
 * Lokasi: app/views/dashboard/kasir.php
 */

declare(strict_types=1);
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Halo, <?php echo e($currentUser['name']); ?></h2>
    <p class="small text-secondary mb-0">
      Fokus layanan kasir Toko Fadillah · <?php echo e(format_tanggal_indo(date('Y-m-d'))); ?>.
    </p>
  </div>
  <a href="<?php echo e(base_url('sales/create')); ?>" class="btn fs-btn-accent btn-sm px-3 py-2 fw-semibold">
    <i class="bi bi-cart-check me-1"></i> Catat Penjualan Tunai
  </a>
</div>

<!-- 4 Kartu Statistik Kasir -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Produk Tersedia</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $stockSummary['available_products']; ?> Produk</div>
        <div class="small text-secondary mt-1">Memiliki stok &gt; 0</div>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-box-seam"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Variasi Produk</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $stockSummary['total_variants']; ?> SKU</div>
        <div class="small text-secondary mt-1">Kombinasi warna &amp; ukuran</div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-tags"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Produk Stok Menipis</div>
        <div class="fs-4 fw-bold tabular-nums mt-1 <?php echo (int) $stockSummary['low_stock_count'] > 0 ? 'text-warning' : ''; ?>">
          <?php echo (int) $stockSummary['low_stock_count']; ?> SKU
        </div>
        <div class="small text-secondary mt-1">Termasuk <?php echo (int) $stockSummary['out_of_stock_count']; ?> stok habis</div>
      </div>
      <span class="fs-stat-icon warning"><i class="bi bi-exclamation-triangle"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Transaksi Anda Hari Ini</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $todayMySales['today_transactions']; ?> Trx</div>
        <div class="small tabular-nums mt-1" style="color: #16A085;">
          Total: <?php echo e(format_rupiah($todayMySales['today_revenue'])); ?>
        </div>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-receipt"></i></span>
    </div>
  </div>
</div>

<!-- Akses Cepat Pekerjaan Kasir -->
<div class="fs-card p-3 p-md-4 mb-4">
  <h3 class="h6 fw-bold mb-1">Akses Cepat Kasir</h3>
  <p class="small text-secondary mb-3">Pilih aksi berikut untuk melayani pelanggan di toko maupun pertanyaan stok via WhatsApp.</p>
  <div class="row g-3">
    <div class="col-12 col-md-4">
      <a href="<?php echo e(base_url('products')); ?>" class="fs-quick-tile">
        <span class="fs-stat-icon"><i class="bi bi-box-seam"></i></span>
        <span>
          <span class="d-block fw-semibold text-dark small">Pencarian Produk</span>
          <span class="d-block text-secondary" style="font-size: 0.75rem;">Cari berdasarkan nama &amp; kategori</span>
        </span>
      </a>
    </div>
    <div class="col-12 col-md-4">
      <a href="<?php echo e(base_url('stocks')); ?>" class="fs-quick-tile">
        <span class="fs-stat-icon accent"><i class="bi bi-search"></i></span>
        <span>
          <span class="d-block fw-semibold text-dark small">Pemeriksaan Stok</span>
          <span class="d-block text-secondary" style="font-size: 0.75rem;">Cek stok per SKU, warna, &amp; ukuran</span>
        </span>
      </a>
    </div>
    <div class="col-12 col-md-4">
      <a href="<?php echo e(base_url('sales/create')); ?>" class="fs-quick-tile primary-tile">
        <span class="fs-stat-icon" style="background-color: #1D2C46; border-color: #2C3F60; color: #16A085;">
          <i class="bi bi-cart-check"></i>
        </span>
        <span>
          <span class="d-block fw-semibold text-white small">Pencatatan Penjualan</span>
          <span class="d-block" style="font-size: 0.75rem; color: #CBD5E1;">Buat transaksi tunai &amp; cetak struk</span>
        </span>
      </a>
    </div>
  </div>
</div>

<!-- Ringkasan Transaksi Terbaru Kasir & Stok Menipis -->
<div class="row g-3">
  <div class="col-12 col-xl-7">
    <div class="fs-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h3 class="h6 fw-bold mb-0">Ringkasan Transaksi Terbaru Anda</h3>
          <p class="small text-secondary mb-0">Riwayat transaksi tunai yang Anda catat.</p>
        </div>
        <a href="<?php echo e(base_url('sales/history')); ?>" class="small text-decoration-none fw-semibold" style="color: #16A085;">
          Riwayat Lengkap
        </a>
      </div>

      <?php if (empty($recentMySales)): ?>
        <div class="fs-empty-state">
          <i class="bi bi-receipt"></i>
          <p class="fw-semibold text-dark mb-1">Anda belum mencatat transaksi</p>
          <p class="small mb-0">Klik "Pencatatan Penjualan" untuk memulai transaksi tunai pertama Anda.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table fs-table mb-0">
            <thead>
              <tr>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th class="text-end">Item</th>
                <th class="text-end">Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentMySales as $sale): ?>
                <tr>
                  <td class="font-monospace small fw-semibold">
                    <a href="<?php echo e(base_url('sales/show?id=' . (int) $sale['id'])); ?>" class="text-decoration-none" style="color: #101C32;">
                      <?php echo e($sale['invoice_number']); ?>
                    </a>
                  </td>
                  <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $sale['transaction_date'], true)); ?></td>
                  <td class="text-end small tabular-nums"><?php echo (int) $sale['total_qty']; ?> pcs</td>
                  <td class="text-end fw-semibold tabular-nums text-nowrap"><?php echo e(format_rupiah($sale['total_amount'])); ?></td>
                  <td>
                    <?php if ($sale['status'] === 'selesai'): ?>
                      <span class="text-success small fw-semibold">Selesai</span>
                    <?php else: ?>
                      <span class="text-danger small fw-semibold">Dibatalkan</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-12 col-xl-5">
    <div class="fs-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h3 class="h6 fw-bold mb-0">Stok Perlu Diperhatikan</h3>
          <p class="small text-secondary mb-0">Variasi menipis atau habis di rak.</p>
        </div>
        <a href="<?php echo e(base_url('stocks')); ?>" class="small text-decoration-none fw-semibold" style="color: #16A085;">
          Cek Stok
        </a>
      </div>

      <?php if (empty($lowStockVariants)): ?>
        <div class="fs-empty-state">
          <i class="bi bi-check-circle"></i>
          <p class="fw-semibold text-dark mb-1">Stok tersedia aman</p>
          <p class="small mb-0">Tidak ada variasi produk yang stoknya menipis saat ini.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table fs-table mb-0">
            <thead>
              <tr>
                <th>SKU</th>
                <th>Variasi</th>
                <th class="text-end">Sisa</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($lowStockVariants as $item): ?>
                <?php $qty = (int) $item['stock']; ?>
                <tr>
                  <td class="font-monospace small fw-semibold"><?php echo e($item['sku']); ?></td>
                  <td class="small">
                    <div class="fw-semibold text-dark"><?php echo e($item['product_name']); ?></div>
                    <div class="text-secondary" style="font-size: 0.75rem;"><?php echo e($item['color'] . ' · ' . $item['size']); ?></div>
                  </td>
                  <td class="text-end fw-bold tabular-nums <?php echo $qty === 0 ? 'text-danger' : 'text-warning'; ?>">
                    <?php echo $qty === 0 ? 'Habis (0)' : $qty . ' pcs'; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
