<?php
declare(strict_types=1);

$activeReportTab = 'stocks';
require __DIR__ . '/_nav.php';

$items = $result['items'] ?? [];
$summary = $result['summary'] ?? [];
$categories = $categories ?? [];

$categoryId = (int) ($filters['category_id'] ?? 0);
$stockStatus = (string) ($filters['stock_status'] ?? 'all');

$query = http_build_query([
    'category_id' => $categoryId,
    'stock_status' => $stockStatus,
]);

$excelUrl = base_url('reports/stocks/export-excel') . '?' . $query;
$pdfUrl = base_url('reports/stocks/export-pdf') . '?' . $query;
?>

<div class="print-only-header mb-3 pb-2 border-bottom">
    <h4 class="fw-bold mb-1"><?php echo e(APP_NAME . ' - ' . STORE_NAME); ?></h4>
    <div>Laporan Stok Barang</div>
    <small>Tanggal cetak: <?php echo e(format_tanggal_indo(date('Y-m-d H:i:s'), true)); ?></small>
</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 no-print">
    <div>
        <h2 class="h5 fw-bold mb-1">Laporan Stok Barang</h2>
        <p class="text-secondary small mb-0">Pantau ketersediaan barang dan nilai persediaan toko.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e($excelUrl); ?>" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Excel
        </a>
        <a href="<?php echo e($pdfUrl); ?>" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
        <button type="button" onclick="window.print()" class="btn fs-btn-primary btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Total Varian</div>
            <div class="fs-4 fw-bold mt-1"><?php echo number_format((int) ($summary['total_variants'] ?? 0)); ?></div>
            <div class="small text-secondary">Varian barang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Total Stok</div>
            <div class="fs-4 fw-bold mt-1"><?php echo number_format((int) ($summary['total_stock'] ?? 0)); ?></div>
            <div class="small text-secondary">Unit tersedia</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Stok Menipis</div>
            <div class="fs-4 fw-bold mt-1 text-warning"><?php echo number_format((int) ($summary['low_stock_count'] ?? 0)); ?></div>
            <div class="small text-secondary">Perlu diperhatikan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Stok Habis</div>
            <div class="fs-4 fw-bold mt-1 text-danger"><?php echo number_format((int) ($summary['out_stock_count'] ?? 0)); ?></div>
            <div class="small text-secondary">Perlu restok</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="fs-card p-3 h-100">
            <div class="small text-secondary">Nilai Modal Persediaan</div>
            <div class="fs-4 fw-bold mt-1"><?php echo e(format_rupiah($summary['total_cost_val'] ?? 0)); ?></div>
            <small class="text-secondary">Berdasarkan jumlah stok dikali harga beli</small>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="fs-card p-3 h-100">
            <div class="small text-secondary">Estimasi Nilai Harga Jual</div>
            <div class="fs-4 fw-bold mt-1"><?php echo e(format_rupiah($summary['total_sell_val'] ?? 0)); ?></div>
            <small class="text-secondary">Berdasarkan jumlah stok dikali harga jual</small>
        </div>
    </div>
</div>

<div class="fs-card p-3 p-md-4">
    <form method="get" action="<?php echo e(base_url('reports/stocks')); ?>" class="row g-2 align-items-end mb-4 no-print">
        <div class="col-12 col-md-5">
            <label class="form-label small fw-semibold" for="category_id">Kategori</label>
            <select name="category_id" id="category_id" class="form-select form-select-sm">
                <option value="0">Semua Kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo (int) $category['id']; ?>" <?php echo $categoryId === (int) $category['id'] ? 'selected' : ''; ?>>
                        <?php echo e($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold" for="stock_status">Kondisi Stok</label>
            <select name="stock_status" id="stock_status" class="form-select form-select-sm">
                <option value="all" <?php echo $stockStatus === 'all' ? 'selected' : ''; ?>>Semua Kondisi</option>
                <option value="available" <?php echo $stockStatus === 'available' ? 'selected' : ''; ?>>Stok Aman</option>
                <option value="low" <?php echo $stockStatus === 'low' ? 'selected' : ''; ?>>Stok Menipis</option>
                <option value="out" <?php echo $stockStatus === 'out' ? 'selected' : ''; ?>>Stok Habis</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn fs-btn-primary btn-sm">Tampilkan</button>
            <a href="<?php echo e(base_url('reports/stocks')); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="h6 fw-bold mb-1">Daftar Persediaan</h3>
            <small class="text-secondary"><?php echo count($items); ?> varian ditemukan</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table fs-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>SKU</th>
                    <th>Warna / Ukuran</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Nilai Modal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$items): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data stok yang sesuai filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $index => $item): ?>
                        <?php
                        $stock = (int) $item['stock'];
                        $minimum = (int) $item['minimum_stock'];
                        $statusLabel = $stock === 0 ? 'Habis' : ($stock <= $minimum ? 'Menipis' : 'Aman');
                        $statusClass = $stock === 0 ? 'bg-danger' : ($stock <= $minimum ? 'bg-warning text-dark' : 'bg-success');
                        ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($item['product_name']); ?></div>
                                <small class="text-secondary"><?php echo e($item['product_code']); ?></small>
                            </td>
                            <td><?php echo e($item['category_name']); ?></td>
                            <td><small><?php echo e($item['sku']); ?></small></td>
                            <td>
                                <?php echo e($item['color']); ?>
                                <small class="text-secondary">/ <?php echo e($item['size']); ?></small>
                            </td>
                            <td class="text-end text-nowrap"><?php echo e(format_rupiah($item['cost_price'])); ?></td>
                            <td class="text-end text-nowrap"><?php echo e(format_rupiah($item['selling_price'])); ?></td>
                            <td class="text-center fw-bold"><?php echo number_format($stock); ?></td>
                            <td class="text-center"><span class="badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                            <td class="text-end text-nowrap"><?php echo e(format_rupiah($item['cost_valuation'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    .no-print, .sidebar, .main-sidebar, nav, .sidebar-overlay { display: none !important; }
    body, .main-content, .content-wrapper { background: #fff !important; color: #111 !important; }
    .fs-card, .fs-stat-card { box-shadow: none !important; border: 1px solid #ddd !important; }
    .table { font-size: 9px !important; }
    .print-only-header { display: block !important; }
}
@media screen {
    .print-only-header { display: none; }
}
</style>