<?php
/**
 * Dashboard Admin — FADILLAH STORE
 * Lokasi: app/views/dashboard/admin.php
 */

declare(strict_types=1);

$chartLabels = array_map(static fn($p) => $p['label'], $chart7Days['points'] ?? []);
$chartRevenues = array_map(static fn($p) => $p['total_revenue'], $chart7Days['points'] ?? []);
$chartCounts = array_map(static fn($p) => $p['trx_count'], $chart7Days['points'] ?? []);
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Ringkasan Operasional Toko</h2>
    <p class="small text-secondary mb-0">
      Data persediaan, transaksi penjualan tunai, dan estimasi keuntungan kotor Toko Fadillah · <?php echo e(format_tanggal_indo(date('Y-m-d'))); ?>.
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?php echo e(base_url('sales/create')); ?>" class="btn fs-btn-accent btn-sm px-3">
      <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
    </a>
    <a href="<?php echo e(base_url('stocks')); ?>" class="btn btn-outline-secondary btn-sm px-3 bg-white">
      <i class="bi bi-search me-1"></i> Cek Stok
    </a>
  </div>
</div>

<!-- 6 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Produk</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $stockSummary['total_products']; ?></div>
        <div class="small text-secondary mt-1">
          <?php echo (int) $stockSummary['available_products']; ?> produk memiliki stok tersedia
        </div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-box-seam"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Variasi Produk</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $stockSummary['total_variants']; ?></div>
        <div class="small text-secondary mt-1">SKU berdasarkan warna &amp; ukuran</div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-tags"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Stok Barang</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo number_format((int) $stockSummary['total_stock'], 0, ',', '.'); ?> pcs</div>
        <div class="small text-secondary mt-1">Akumulasi seluruh variasi aktif</div>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-archive"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Penjualan Hari Ini</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $todaySales['today_transactions']; ?> Transaksi</div>
        <div class="small text-secondary mt-1">
          <?php echo (int) $todaySales['today_items_sold']; ?> item terjual hari ini
        </div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-receipt"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Pendapatan Hari Ini</div>
        <div class="fs-4 fw-bold tabular-nums mt-1" style="color: #16A085;">
          <?php echo e(format_rupiah($todaySales['today_revenue'])); ?>
        </div>
        <div class="small text-secondary mt-1 tabular-nums">
          Estimasi laba kotor: <?php echo e(format_rupiah($todaySales['today_profit'])); ?>
        </div>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-cash-stack"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Produk dengan Stok Menipis</div>
        <div class="fs-4 fw-bold tabular-nums mt-1 <?php echo (int) $stockSummary['low_stock_count'] > 0 ? 'text-warning' : ''; ?>">
          <?php echo (int) $stockSummary['low_stock_count']; ?> SKU
        </div>
        <div class="small text-secondary mt-1">
          Termasuk <?php echo (int) $stockSummary['out_of_stock_count']; ?> SKU stok habis (0)
        </div>
      </div>
      <span class="fs-stat-icon warning"><i class="bi bi-exclamation-triangle"></i></span>
    </div>
  </div>
</div>

<!-- Baris Grafik Penjualan + Ringkasan Performa Toko -->
<div class="row g-3 mb-4">
  <div class="col-12 col-lg-8">
    <div class="fs-card p-3 p-md-4 h-100">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
          <h3 class="h6 fw-bold mb-0">Grafik Penjualan 7 Hari Terakhir</h3>
          <p class="small text-secondary mb-0">Total pendapatan penjualan tunai harian berdasarkan tanggal transaksi.</p>
        </div>
        <span class="small text-secondary">Periode 7 hari</span>
      </div>

      <?php if (empty($chart7Days['has_data'])): ?>
        <div class="fs-empty-state">
          <i class="bi bi-bar-chart"></i>
          <p class="fw-semibold text-dark mb-1">Belum ada transaksi dalam 7 hari terakhir</p>
          <p class="small mb-0">Grafik penjualan harian akan terisi otomatis setelah transaksi tunai tersimpan.</p>
        </div>
      <?php else: ?>
        <div class="fs-chart-box">
          <canvas id="adminSalesChart" aria-label="Grafik Penjualan 7 Hari Terakhir"></canvas>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="fs-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
      <div>
        <h3 class="h6 fw-bold mb-1">Ringkasan Performa Toko</h3>
        <p class="small text-secondary mb-3">Akumulasi transaksi selesai 30 hari terakhir.</p>

        <div class="d-flex flex-column gap-3">
          <div class="d-flex justify-content-between align-items-center pb-2 border-bottom" style="border-color: var(--fs-border) !important;">
            <span class="small text-secondary">Pendapatan 30 Hari</span>
            <span class="fw-bold tabular-nums"><?php echo e(format_rupiah($performance30Days['total_revenue'])); ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center pb-2 border-bottom" style="border-color: var(--fs-border) !important;">
            <span class="small text-secondary">Total Modal Barang Terjual</span>
            <span class="fw-semibold tabular-nums"><?php echo e(format_rupiah($performance30Days['total_cost'])); ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center pb-2 border-bottom" style="border-color: var(--fs-border) !important;">
            <span class="small text-secondary">Estimasi Keuntungan Kotor</span>
            <span class="fw-bold tabular-nums" style="color: #16A085;"><?php echo e(format_rupiah($performance30Days['gross_profit'])); ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center pb-2 border-bottom" style="border-color: var(--fs-border) !important;">
            <span class="small text-secondary">Jumlah Transaksi / Item</span>
            <span class="fw-semibold tabular-nums">
              <?php echo (int) $performance30Days['total_transactions']; ?> trx · <?php echo (int) $performance30Days['total_items']; ?> pcs
            </span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="small text-secondary">Rata-rata Nilai Transaksi</span>
            <span class="fw-semibold tabular-nums"><?php echo e(format_rupiah($performance30Days['avg_transaction'])); ?></span>
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-top" style="border-color: var(--fs-border) !important;">
        <div class="small fw-semibold mb-2">Produk Paling Laris</div>
        <?php if (empty($topProducts)): ?>
          <div class="small text-secondary">Belum ada data produk terjual.</div>
        <?php else: ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($topProducts as $tp): ?>
              <div class="d-flex justify-content-between align-items-center small">
                <span class="text-truncate pe-2">
                  <?php echo e($tp['product_name_snapshot']); ?>
                  <span class="text-secondary">(<?php echo e($tp['color_snapshot'] . ' ' . $tp['size_snapshot']); ?>)</span>
                </span>
                <span class="fw-semibold tabular-nums flex-shrink-0"><?php echo (int) $tp['total_sold']; ?> pcs</span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Baris Transaksi Terbaru & Daftar Stok Menipis -->
<div class="row g-3">
  <div class="col-12 col-xl-6">
    <div class="fs-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h3 class="h6 fw-bold mb-0">Transaksi Terbaru</h3>
          <p class="small text-secondary mb-0">6 transaksi terakhir yang tercatat di toko.</p>
        </div>
        <a href="<?php echo e(base_url('sales/history')); ?>" class="small text-decoration-none fw-semibold" style="color: #16A085;">
          Lihat Semua
        </a>
      </div>

      <?php if (empty($recentSales)): ?>
        <div class="fs-empty-state">
          <i class="bi bi-receipt"></i>
          <p class="fw-semibold text-dark mb-1">Belum ada transaksi penjualan</p>
          <p class="small mb-0">Transaksi tunai yang dicatat kasir akan muncul di daftar ini.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table fs-table mb-0">
            <thead>
              <tr>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="text-end">Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentSales as $sale): ?>
                <tr>
                  <td class="font-monospace small fw-semibold">
                    <a href="<?php echo e(base_url('sales/show?id=' . (int) $sale['id'])); ?>" class="text-decoration-none" style="color: #101C32;">
                      <?php echo e($sale['invoice_number']); ?>
                    </a>
                  </td>
                  <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $sale['transaction_date'], true)); ?></td>
                  <td class="small"><?php echo e($sale['cashier_name']); ?></td>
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

  <div class="col-12 col-xl-6">
    <div class="fs-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h3 class="h6 fw-bold mb-0">Daftar Produk Stok Menipis</h3>
          <p class="small text-secondary mb-0">Variasi dengan stok di bawah atau sama dengan batas minimum.</p>
        </div>
        <a href="<?php echo e(base_url('stocks')); ?>" class="small text-decoration-none fw-semibold" style="color: #16A085;">
          Kelola Stok
        </a>
      </div>

      <?php if (empty($lowStockVariants)): ?>
        <div class="fs-empty-state">
          <i class="bi bi-check-circle"></i>
          <p class="fw-semibold text-dark mb-1">Seluruh stok variasi dalam kondisi aman</p>
          <p class="small mb-0">Belum ada variasi produk yang stoknya di bawah batas minimum.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table fs-table mb-0">
            <thead>
              <tr>
                <th>SKU</th>
                <th>Produk</th>
                <th>Variasi</th>
                <th class="text-end">Sisa Stok</th>
                <th class="text-end">Min.</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($lowStockVariants as $item): ?>
                <?php $qty = (int) $item['stock']; ?>
                <tr>
                  <td class="font-monospace small fw-semibold text-nowrap"><?php echo e($item['sku']); ?></td>
                  <td class="small"><?php echo e($item['product_name']); ?></td>
                  <td class="small text-secondary text-nowrap"><?php echo e($item['color'] . ' · ' . $item['size']); ?></td>
                  <td class="text-end fw-bold tabular-nums <?php echo $qty === 0 ? 'text-danger' : 'text-warning'; ?>">
                    <?php echo $qty === 0 ? 'Habis (0)' : $qty . ' pcs'; ?>
                  </td>
                  <td class="text-end small text-secondary tabular-nums"><?php echo (int) $item['minimum_stock']; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if (!empty($chart7Days['has_data'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var canvas = document.getElementById('adminSalesChart');
  if (!canvas || typeof Chart === 'undefined') return;

  var labels = <?php echo json_encode($chartLabels, JSON_UNESCAPED_UNICODE); ?>;
  var revenues = <?php echo json_encode($chartRevenues, JSON_NUMERIC_CHECK); ?>;
  var counts = <?php echo json_encode($chartCounts, JSON_NUMERIC_CHECK); ?>;

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Pendapatan Penjualan (Rp)',
        data: revenues,
        backgroundColor: '#16A085',
        borderRadius: 5,
        maxBarThickness: 38
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function (ctx) {
              var val = Number(ctx.parsed.y || 0);
              var trx = counts[ctx.dataIndex] || 0;
              return 'Rp' + val.toLocaleString('id-ID') + ' (' + trx + ' transaksi)';
            }
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: '#7A8496', font: { size: 11 } }
        },
        y: {
          beginAtZero: true,
          grid: { color: '#E5EAF0' },
          ticks: {
            color: '#7A8496',
            font: { size: 11 },
            callback: function (value) {
              return 'Rp' + Number(value).toLocaleString('id-ID');
            }
          }
        }
      }
    }
  });
});
</script>
<?php endif; ?>
