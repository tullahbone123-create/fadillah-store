<?php
declare(strict_types=1);

$activeReportTab = 'stock_movements';
require __DIR__ . '/_nav.php';

$items = $result['items'] ?? [];
$page = (int) ($result['page'] ?? 1);
$totalPages = (int) ($result['total_pages'] ?? 1);
$totalItems = (int) ($result['total_items'] ?? 0);

$preset = $filters['preset'] ?? 'this_month';
$movementType = $filters['movement_type'] ?? 'all';
$productId = (int) ($filters['product_id'] ?? 0);

$filterQuery = [
    'preset' => $preset,
    'month' => $filters['month'] ?? date('Y-m'),
    'start_date' => $filters['start_date'] ?? date('Y-m-01'),
    'end_date' => $filters['end_date'] ?? date('Y-m-d'),
    'movement_type' => $movementType,
    'product_id' => $productId,
];

$paginationUrl = static function (int $targetPage) use ($filterQuery): string {
    return base_url('reports/stock-movements') . '?' . http_build_query($filterQuery + ['page' => $targetPage]);
};
?>

<div class="print-only-header mb-3 pb-2 border-bottom">
    <h4 class="fw-bold mb-1"><?php echo e(APP_NAME . ' - ' . STORE_NAME); ?></h4>
    <div>Laporan Pergerakan Stok</div>
    <small>Periode: <?php echo e($filters['period_label'] ?? '-'); ?></small>
</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4 no-print">
    <div>
        <h2 class="h5 fw-bold mb-1">Pergerakan Stok</h2>
        <p class="small text-secondary mb-0">Riwayat barang masuk, keluar, dan penyesuaian persediaan.</p>
    </div>
    <button type="button" onclick="window.print()" class="btn fs-btn-primary btn-sm">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Total Pergerakan</div>
            <div class="fs-4 fw-bold mt-1"><?php echo number_format($totalItems); ?></div>
            <small class="text-secondary">Catatan pada periode terpilih</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Periode Laporan</div>
            <div class="fw-bold mt-2"><?php echo e($filters['period_label'] ?? '-'); ?></div>
            <small class="text-secondary">Berdasarkan tanggal pencatatan</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="fs-stat-card h-100">
            <div class="small text-secondary">Halaman</div>
            <div class="fs-4 fw-bold mt-1"><?php echo $page; ?> / <?php echo $totalPages; ?></div>
            <small class="text-secondary">20 catatan per halaman</small>
        </div>
    </div>
</div>

<div class="fs-card p-3 p-md-4">
    <form method="get" action="<?php echo e(base_url('reports/stock-movements')); ?>" class="row g-2 align-items-end mb-4 no-print">
        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold" for="preset">Periode</label>
            <select name="preset" id="preset" class="form-select form-select-sm">
                <option value="today" <?php echo $preset === 'today' ? 'selected' : ''; ?>>Hari Ini</option>
                <option value="yesterday" <?php echo $preset === 'yesterday' ? 'selected' : ''; ?>>Kemarin</option>
                <option value="last_7_days" <?php echo $preset === 'last_7_days' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
                <option value="this_month" <?php echo $preset === 'this_month' ? 'selected' : ''; ?>>Bulan Ini</option>
                <option value="month" <?php echo $preset === 'month' ? 'selected' : ''; ?>>Bulan Tertentu</option>
                <option value="custom" <?php echo $preset === 'custom' ? 'selected' : ''; ?>>Rentang Khusus</option>
            </select>
        </div>

        <div class="col-6 col-md-2" id="wrapMonth" style="<?php echo $preset === 'month' ? '' : 'display:none;'; ?>">
            <label class="form-label small fw-semibold" for="month">Bulan</label>
            <input type="month" name="month" id="month" value="<?php echo e($filters['month'] ?? date('Y-m')); ?>" class="form-control form-control-sm">
        </div>

        <div class="col-6 col-md-2 wrap-custom-date" style="<?php echo $preset === 'custom' ? '' : 'display:none;'; ?>">
            <label class="form-label small fw-semibold" for="start_date">Dari</label>
            <input type="date" name="start_date" id="start_date" value="<?php echo e($filters['start_date']); ?>" class="form-control form-control-sm">
        </div>

        <div class="col-6 col-md-2 wrap-custom-date" style="<?php echo $preset === 'custom' ? '' : 'display:none;'; ?>">
            <label class="form-label small fw-semibold" for="end_date">Sampai</label>
            <input type="date" name="end_date" id="end_date" value="<?php echo e($filters['end_date']); ?>" class="form-control form-control-sm">
        </div>

        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold" for="movement_type">Jenis Pergerakan</label>
            <select name="movement_type" id="movement_type" class="form-select form-select-sm">
                <option value="all" <?php echo $movementType === 'all' ? 'selected' : ''; ?>>Semua Jenis</option>
                <option value="IN" <?php echo $movementType === 'IN' ? 'selected' : ''; ?>>Barang Masuk</option>
                <option value="OUT" <?php echo $movementType === 'OUT' ? 'selected' : ''; ?>>Barang Keluar</option>
                <option value="ADJUSTMENT" <?php echo $movementType === 'ADJUSTMENT' ? 'selected' : ''; ?>>Penyesuaian</option>
            </select>
        </div>

        <div class="col-12 col-md-5">
            <label class="form-label small fw-semibold" for="product_id">Produk</label>
            <select name="product_id" id="product_id" class="form-select form-select-sm">
                <option value="0">Semua Produk</option>
                <?php foreach (($products ?? []) as $product): ?>
                    <option value="<?php echo (int) $product['id']; ?>" <?php echo $productId === (int) $product['id'] ? 'selected' : ''; ?>>
                        <?php echo e($product['product_code'] . ' - ' . $product['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12 col-md-7 d-flex gap-2">
            <button type="submit" class="btn fs-btn-primary btn-sm">Tampilkan</button>
            <a href="<?php echo e(base_url('reports/stock-movements')); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="h6 fw-bold mb-1">Riwayat Stok</h3>
            <small class="text-secondary"><?php echo number_format($totalItems); ?> catatan ditemukan</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table fs-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Pergerakan</th>
                    <th>Produk</th>
                    <th>Varian</th>
                    <th>Jenis</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Stok Sebelum</th>
                    <th class="text-center">Stok Sesudah</th>
                    <th>Catatan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$items): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                            Belum ada riwayat pergerakan stok pada filter ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $type = $item['movement_type'] ?? '';
                        $typeLabel = $type === 'IN' ? 'Masuk' : ($type === 'OUT' ? 'Keluar' : 'Penyesuaian');
                        $typeClass = $type === 'IN' ? 'bg-success' : ($type === 'OUT' ? 'bg-danger' : 'bg-warning text-dark');
                        ?>
                        <tr>
                            <td class="text-nowrap">
                                <div><?php echo e(format_tanggal_indo($item['created_at'], true)); ?></div>
                            </td>
                            <td><small class="fw-semibold"><?php echo e($item['movement_code']); ?></small></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($item['product_name']); ?></div>
                                <small class="text-secondary"><?php echo e($item['product_code']); ?></small>
                            </td>
                            <td>
                                <div><?php echo e($item['color']); ?></div>
                                <small class="text-secondary"><?php echo e($item['size']); ?> · <?php echo e($item['sku']); ?></small>
                            </td>
                            <td><span class="badge <?php echo $typeClass; ?>"><?php echo $typeLabel; ?></span></td>
                            <td class="text-center fw-semibold"><?php echo number_format((int) $item['quantity']); ?></td>
                            <td class="text-center"><?php echo number_format((int) $item['stock_before']); ?></td>
                            <td class="text-center fw-semibold"><?php echo number_format((int) $item['stock_after']); ?></td>
                            <td><small><?php echo e($item['notes'] ?? '-'); ?></small></td>
                            <td><?php echo e($item['user_name'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-4 no-print">
            <small class="text-secondary">Halaman <?php echo $page; ?> dari <?php echo $totalPages; ?></small>
            <nav aria-label="Navigasi halaman riwayat stok">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo e($paginationUrl(max(1, $page - 1))); ?>">Sebelumnya</a>
                    </li>
                    <?php
                    $firstPage = max(1, $page - 2);
                    $lastPage = min($totalPages, $page + 2);
                    for ($number = $firstPage; $number <= $lastPage; $number++):
                    ?>
                        <li class="page-item <?php echo $number === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo e($paginationUrl($number)); ?>"><?php echo $number; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo e($paginationUrl(min($totalPages, $page + 1))); ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const preset = document.getElementById('preset');
    const monthWrap = document.getElementById('wrapMonth');
    const customWraps = document.querySelectorAll('.wrap-custom-date');

    function updateDateFields() {
        const value = preset.value;
        monthWrap.style.display = value === 'month' ? '' : 'none';
        customWraps.forEach(function (element) {
            element.style.display = value === 'custom' ? '' : 'none';
        });
    }

    preset.addEventListener('change', updateDateFields);
    updateDateFields();
});
</script>

<style>
@media print {
    .no-print, .sidebar, .main-sidebar, nav, .sidebar-overlay { display: none !important; }
    body, .main-content, .content-wrapper { background: #fff !important; color: #111 !important; }
    .fs-card, .fs-stat-card { box-shadow: none !important; border: 1px solid #ddd !important; }
    .table { font-size: 8px !important; }
    .print-only-header { display: block !important; }
}
@media screen {
    .print-only-header { display: none; }
}
</style>