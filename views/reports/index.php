<?php
/**
 * Dashboard Ringkasan Laporan (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/reports/index.php
 */

declare(strict_types=1);

$activeReportTab = 'index';
require __DIR__ . '/_nav.php';

$top = $summary['top_product'] ?? null;
$points = $chartSeries['points'] ?? [];
$hasChartData = !empty($chartSeries['has_data']);
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Ringkasan Laporan Toko Fadillah</h2>
    <p class="small text-secondary mb-0">
      Rekapitulasi penjualan, keuntungan kotor historis, dan kondisi persediaan barang secara real-time.
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?php echo e(base_url('reports/sales')); ?>" class="btn fs-btn-accent btn-sm px-3">
      <i class="bi bi-file-earmark-spreadsheet me-1"></i> Laporan Penjualan
    </a>
    <a href="<?php echo e(base_url('reports/stocks')); ?>" class="btn btn-outline-secondary btn-sm px-3 bg-white">
      <i class="bi bi-archive me-1"></i> Laporan Stok
    </a>
  </div>
</div>

<!-- 6 Kartu Ringkasan Utama -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Penjualan Hari Ini</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo e(format_rupiah($summary['today_revenue'])); ?></div>
        <div class="small tabular-nums mt-1" style="color: #16A085;">
          Laba Kotor Hari Ini: <?php echo e(format_rupiah($summary['today_profit'])); ?>
        </div>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-cash-stack"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Transaksi Hari Ini</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $summary['today_transactions']; ?> Transaksi</div>
        <div class="small text-secondary mt-1">
          <?php echo (int) $summary['today_units']; ?> unit terjual hari ini
        </div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-receipt"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Total Unit Terjual (Akumulasi)</div>
        <div class="fs-4 fw-bold tabular-nums mt-1"><?php echo (int) $summary['total_units_sold']; ?> pcs</div>
        <div class="small text-secondary mt-1">Dari seluruh transaksi berstatus selesai</div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-bag-check"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div class="min-w-0">
        <div class="small text-secondary">Produk Terlaris</div>
        <?php if ($top !== null): ?>
          <div class="fw-bold text-dark mt-1 text-truncate"><?php echo e($top['product_name']); ?></div>
          <div class="small text-secondary mt-1 tabular-nums">
            <?php echo (int) $top['total_units']; ?> pcs · <?php echo e(format_rupiah($top['total_sales'])); ?>
          </div>
        <?php else: ?>
          <div class="fw-semibold text-secondary mt-1">Belum ada penjualan</div>
        <?php endif; ?>
      </div>
      <span class="fs-stat-icon accent"><i class="bi bi-award"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Varian Stok Menipis</div>
        <div class="fs-4 fw-bold tabular-nums mt-1 <?php echo (int) $summary['low_stock_only'] > 0 ? 'text-warning' : ''; ?>">
          <?php echo (int) $summary['low_stock_only']; ?> Varian
        </div>
        <div class="small text-secondary mt-1">Stok &gt; 0 dan &le; batas minimum</div>
      </div>
      <span class="fs-stat-icon warning"><i class="bi bi-exclamation-triangle"></i></span>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-4">
    <div class="fs-stat-card d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="small text-secondary">Varian Stok Habis</div>
        <div class="fs-4 fw-bold tabular-nums mt-1 <?php echo (int) $summary['out_of_stock_count'] > 0 ? 'text-danger' : ''; ?>">
          <?php echo (int) $summary['out_of_stock_count']; ?> Varian
        </div>
        <div class="small text-secondary mt-1">
          Nilai persediaan modal: <?php echo e(format_rupiah($summary['inventory_cost_value'])); ?>
        </div>
      </div>
      <span class="fs-stat-icon"><i class="bi bi-x-octagon"></i></span>
    </div>
  </div>
</div>

<!-- Grafik Penjualan & Laba Kotor -->
<div class="fs-card p-3 p-md-4 mb-4">
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
    <div>
      <h3 class="h6 fw-bold mb-1">Grafik Omzet Penjualan &amp; Estimasi Keuntungan Kotor</h3>
      <p class="small text-secondary mb-0">
        Periode: <strong><?php echo e($chartPeriod); ?></strong> · Keuntungan kotor dihitung dari <span class="font-monospace">(harga jual - harga modal saat transaksi) &times; qty</span>.
      </p>
    </div>

    <form method="get" action="<?php echo e(base_url('reports')); ?>" class="d-flex align-items-center gap-2">
      <select name="chart_range" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="7_days" <?php echo $chartRange === '7_days' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
        <option value="14_days" <?php echo $chartRange === '14_days' ? 'selected' : ''; ?>>14 Hari Terakhir</option>
        <option value="30_days" <?php echo $chartRange === '30_days' ? 'selected' : ''; ?>>30 Hari Terakhir</option>
        <option value="this_month" <?php echo $chartRange === 'this_month' ? 'selected' : ''; ?>>Bulan Ini</option>
      </select>
    </form>
  </div>

  <?php if (!$hasChartData): ?>
    <div class="fs-empty-state">
      <i class="bi bi-bar-chart"></i>
      <p class="fw-semibold text-dark mb-1">Belum ada transaksi penjualan pada rentang periode ini</p>
      <p class="small mb-0">Grafik akan otomatis terisi setelah ada transaksi tunai yang disimpan.</p>
    </div>
  <?php else: ?>
    <div class="fs-chart-box" style="height: 300px;">
      <canvas id="reportRevenueProfitChart"></canvas>
    </div>
  <?php endif; ?>
</div>

<!-- Penjelasan Akurasi Laba Historis -->
<div class="fs-card p-3 p-md-4">
  <div class="d-flex align-items-start gap-3">
    <span class="fs-stat-icon accent"><i class="bi bi-shield-check"></i></span>
    <div class="small">
      <div class="fw-bold text-dark mb-1">Integritas Perhitungan Omzet vs Keuntungan Kotor</div>
      <p class="text-secondary mb-0">
        Sistem membedakan secara tegas antara <strong>Omzet (Total Penjualan)</strong> dan <strong>Keuntungan Kotor</strong>.
        Setiap detail transaksi di tabel <span class="font-monospace">sale_details</span> menyimpan snapshot
        <span class="font-monospace">cost_price_snapshot</span> dan <span class="font-monospace">selling_price_snapshot</span>
        saat transaksi terjadi, sehingga perubahan harga modal/jual di master produk di kemudian hari tidak merusak laporan keuangan lama.
      </p>
    </div>
  </div>
</div>

<?php if ($hasChartData): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var canvas = document.getElementById('reportRevenueProfitChart');
  if (!canvas || typeof Chart === 'undefined') return;

  var points = <?php echo json_encode($points, JSON_UNESCAPED_UNICODE); ?>;
  var labels = points.map(function (p) { return p.label; });
  var revenues = points.map(function (p) { return Number(p.total_revenue); });
  var profits = points.map(function (p) { return Number(p.gross_profit); });

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Omzet Penjualan (Rp)',
          data: revenues,
          backgroundColor: 'rgba(16, 28, 50, 0.85)',
          borderRadius: 4
        },
        {
          label: 'Keuntungan Kotor (Rp)',
          data: profits,
          backgroundColor: 'rgba(22, 160, 133, 0.85)',
          borderRadius: 4
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'top' },
        tooltip: {
          callbacks: {
            label: function (ctx) {
              return ctx.dataset.label + ': Rp' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (val) {
              return 'Rp' + Number(val).toLocaleString('id-ID');
            }
          }
        }
      }
    }
  });
});
</script>
<?php endif; ?>
