<?php
/**
 * Navigasi Tab Modul Laporan (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/reports/_nav.php
 */

declare(strict_types=1);

$activeReportTab = $activeReportTab ?? 'index';
$tabs = [
    'index'           => ['label' => 'Ringkasan',        'url' => 'reports',                 'icon' => 'bi-speedometer2'],
    'sales'           => ['label' => 'Penjualan',        'url' => 'reports/sales',           'icon' => 'bi-receipt'],
    'top_products'    => ['label' => 'Produk Terlaris',  'url' => 'reports/top-products',    'icon' => 'bi-award'],
    'stocks'          => ['label' => 'Stok Barang',      'url' => 'reports/stocks',          'icon' => 'bi-box-seam'],
    'stock_movements' => ['label' => 'Pergerakan Stok',  'url' => 'reports/stock-movements', 'icon' => 'bi-arrow-left-right'],
];
?>
<div class="d-flex flex-wrap gap-2 mb-4 no-print">
  <?php foreach ($tabs as $key => $tab): ?>
    <?php $isCurrent = $activeReportTab === $key; ?>
    <a
      href="<?php echo e(base_url($tab['url'])); ?>"
      class="btn btn-sm px-3 py-2 <?php echo $isCurrent ? 'fs-btn-primary fw-semibold' : 'btn-outline-secondary bg-white'; ?>"
    >
      <i class="bi <?php echo e($tab['icon']); ?> me-1"></i> <?php echo e($tab['label']); ?>
    </a>
  <?php endforeach; ?>
</div>
