<?php
/**
 * Pencarian & Manajemen Stok Varian Produk — FADILLAH STORE
 * Lokasi: app/views/stocks/index.php
 */

declare(strict_types=1);

$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$items = $result['items'] ?? [];
$page = (int) ($result['page'] ?? 1);
$totalPages = (int) ($result['total_pages'] ?? 1);
$totalItems = (int) ($result['total_items'] ?? 0);

$buildPageUrl = static function (int $targetPage) use ($filters): string {
    $query = array_merge($filters, ['page' => $targetPage]);
    return base_url('stocks?' . http_build_query($query));
};

$hasActiveFilter = $filters['q'] !== ''
    || (int) $filters['category_id'] > 0
    || $filters['color'] !== ''
    || $filters['size'] !== ''
    || $filters['stock_status'] !== 'all';
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Pencarian &amp; Ketersediaan Stok Varian</h2>
    <p class="small text-secondary mb-0">
      <?php echo $isAdmin
        ? 'Periksa stok per warna dan ukuran, atau lakukan penambahan serta penyesuaian stok opname.'
        : 'Cari ketersediaan pakaian berdasarkan SKU, nama produk, kategori, warna, dan ukuran dengan cepat.'; ?>
    </p>
  </div>
  <a href="<?php echo e(base_url('products')); ?>" class="btn btn-outline-secondary btn-sm px-3">
    <i class="bi bi-box-seam me-1"></i> Lihat Daftar Produk
  </a>
</div>

<div class="fs-card p-3 p-md-4 mb-4">
  <!-- Filter Pencarian Cepat -->
  <form method="get" action="<?php echo e(base_url('stocks')); ?>" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
      <div class="input-group input-group-sm">
        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
        <input
          type="text"
          name="q"
          value="<?php echo e($filters['q']); ?>"
          class="form-control"
          placeholder="Cari SKU, nama produk, atau kode..."
        >
      </div>
    </div>

    <div class="col-6 col-md-2">
      <select name="category_id" class="form-select form-select-sm">
        <option value="0">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo (int) $cat['id']; ?>" <?php echo (int) $filters['category_id'] === (int) $cat['id'] ? 'selected' : ''; ?>>
            <?php echo e($cat['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <select name="color" class="form-select form-select-sm">
        <option value="">Semua Warna</option>
        <?php foreach ($colors as $col): ?>
          <option value="<?php echo e($col); ?>" <?php echo $filters['color'] === $col ? 'selected' : ''; ?>>
            <?php echo e($col); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-4 col-md-1">
      <select name="size" class="form-select form-select-sm">
        <option value="">Ukuran</option>
        <?php foreach ($sizes as $sz): ?>
          <option value="<?php echo e($sz); ?>" <?php echo $filters['size'] === $sz ? 'selected' : ''; ?>>
            <?php echo e($sz); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-5 col-md-2">
      <select name="stock_status" class="form-select form-select-sm">
        <option value="all" <?php echo $filters['stock_status'] === 'all' ? 'selected' : ''; ?>>Semua Status</option>
        <option value="available" <?php echo $filters['stock_status'] === 'available' ? 'selected' : ''; ?>>Stok Aman</option>
        <option value="low" <?php echo $filters['stock_status'] === 'low' ? 'selected' : ''; ?>>Stok Menipis</option>
        <option value="out" <?php echo $filters['stock_status'] === 'out' ? 'selected' : ''; ?>>Stok Habis (0)</option>
      </select>
    </div>

    <div class="col-3 col-md-1">
      <button type="submit" class="btn fs-btn-primary btn-sm w-100">Cari</button>
    </div>
  </form>

  <?php if ($hasActiveFilter): ?>
    <div class="d-flex align-items-center justify-content-between mb-3 small text-secondary">
      <span>Ditemukan <?php echo $totalItems; ?> variasi sesuai filter.</span>
      <a href="<?php echo e(base_url('stocks')); ?>" class="text-decoration-none fw-semibold" style="color: #16A085;">Reset Filter</a>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>SKU</th>
          <th>Produk</th>
          <th>Kategori</th>
          <th>Warna</th>
          <th>Ukuran</th>
          <th class="text-end">Harga Jual</th>
          <th class="text-end">Stok</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="9">
              <div class="fs-empty-state">
                <i class="bi bi-archive"></i>
                <p class="fw-semibold text-dark mb-1">Variasi produk tidak ditemukan</p>
                <p class="small mb-0">Ubah kata kunci pencarian atau pilih warna/ukuran yang lain.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $row): ?>
            <?php
            $stock = (int) $row['stock'];
            $minStock = (int) $row['minimum_stock'];
            $variantId = (int) $row['id'];
            $productId = (int) $row['product_id'];
            ?>
            <tr>
              <td class="font-monospace small fw-semibold text-nowrap"><?php echo e($row['sku']); ?></td>
              <td>
                <a href="<?php echo e(base_url('products/show?id=' . $productId)); ?>" class="fw-semibold text-dark text-decoration-none">
                  <?php echo e($row['product_name']); ?>
                </a>
                <div class="small text-secondary font-monospace"><?php echo e($row['product_code']); ?></div>
              </td>
              <td class="small"><?php echo e($row['category_name']); ?></td>
              <td class="small"><?php echo e($row['color']); ?></td>
              <td>
                <span class="fw-semibold px-2 py-0.5 rounded bg-light border small">
                  <?php echo e($row['size']); ?>
                </span>
              </td>
              <td class="text-end small tabular-nums fw-semibold text-nowrap">
                <?php echo e(format_rupiah($row['selling_price'])); ?>
              </td>
              <td class="text-end fw-bold tabular-nums text-nowrap">
                <?php echo $stock; ?> <span class="small fw-normal text-secondary">/ min <?php echo $minStock; ?></span>
              </td>
              <td class="small text-nowrap">
                <?php if ($stock === 0): ?>
                  <span class="text-danger fw-bold">Stok Habis</span>
                <?php elseif ($stock <= $minStock): ?>
                  <span class="text-warning fw-semibold">Menipis</span>
                <?php else: ?>
                  <span class="fw-semibold" style="color: #16A085;">Aman</span>
                <?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <?php if ($isAdmin): ?>
                  <a href="<?php echo e(base_url('stocks/adjust?variant_id=' . $variantId)); ?>" class="btn fs-btn-accent btn-sm">
                    <i class="bi bi-plus-slash-minus me-1"></i> Sesuaikan Stok
                  </a>
                <?php else: ?>
                  <a href="<?php echo e(base_url('products/show?id=' . $productId)); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-eye me-1"></i> Detail
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Navigasi halaman stok" class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span class="small text-secondary">
        Halaman <?php echo $page; ?> dari <?php echo $totalPages; ?> (Total <?php echo $totalItems; ?> variasi)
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

<?php if ($isAdmin): ?>
  <!-- Riwayat Pergerakan Stok Terbaru (Khusus Admin) -->
  <div class="fs-card p-3 p-md-4">
    <div class="mb-3">
      <h3 class="h6 fw-bold mb-1">Riwayat Pergerakan Stok Terbaru</h3>
      <p class="small text-secondary mb-0">
        Jejak audit otomatis setiap penambahan stok masuk, penyesuaian opname, maupun transaksi penjualan.
      </p>
    </div>

    <div class="table-responsive">
      <table class="table fs-table mb-0">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Kode Log</th>
            <th>SKU &amp; Produk</th>
            <th>Jenis</th>
            <th class="text-end">Perubahan</th>
            <th class="text-end">Saldo</th>
            <th>Petugas</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentMovements)): ?>
            <tr>
              <td colspan="8">
                <div class="fs-empty-state">
                  <i class="bi bi-clock-history"></i>
                  <p class="small mb-0">Belum ada riwayat pergerakan stok yang tercatat.</p>
                </div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentMovements as $m): ?>
              <?php
              $qty = (int) $m['quantity'];
              $type = (string) $m['movement_type'];
              $typeLabel = $type === 'IN' ? 'Stok Masuk' : ($type === 'OUT' ? 'Keluar' : 'Penyesuaian');
              $qtyText = $qty > 0 ? '+' . $qty : (string) $qty;
              ?>
              <tr>
                <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $m['created_at'], true)); ?></td>
                <td class="font-monospace small text-nowrap"><?php echo e($m['movement_code']); ?></td>
                <td>
                  <div class="font-monospace small fw-semibold"><?php echo e($m['sku']); ?></div>
                  <div class="small text-secondary"><?php echo e($m['product_name']); ?> (<?php echo e($m['color']); ?> · <?php echo e($m['size']); ?>)</div>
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
                  <?php echo (int) $m['stock_before']; ?> &rarr; <strong><?php echo (int) $m['stock_after']; ?></strong>
                </td>
                <td class="small text-nowrap"><?php echo e($m['user_name']); ?></td>
                <td class="small text-secondary"><?php echo e($m['notes'] ?: '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
