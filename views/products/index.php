<?php
/**
 * Daftar Produk Pakaian (Lihat untuk Admin & Kasir; Kelola Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/products/index.php
 */

declare(strict_types=1);

$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$items = $result['items'] ?? [];
$page = (int) ($result['page'] ?? 1);
$totalPages = (int) ($result['total_pages'] ?? 1);
$totalItems = (int) ($result['total_items'] ?? 0);

$buildPageUrl = static function (int $targetPage) use ($filters): string {
    $query = array_merge($filters, ['page' => $targetPage]);
    return base_url('products?' . http_build_query($query));
};
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Daftar Produk Pakaian</h2>
    <p class="small text-secondary mb-0">
      <?php echo $isAdmin
        ? 'Kelola master produk, rentang harga, dan lanjutkan ke rincian varian warna serta ukuran.'
        : 'Lihat katalog produk dan periksa ketersediaan stok per variasi warna dan ukuran.'; ?>
    </p>
  </div>
  <?php if ($isAdmin): ?>
    <a href="<?php echo e(base_url('products/create')); ?>" class="btn fs-btn-accent btn-sm px-3 py-2 fw-semibold">
      <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
  <?php endif; ?>
</div>

<div class="fs-card p-3 p-md-4">
  <!-- Bar Pencarian & Filter -->
  <form method="get" action="<?php echo e(base_url('products')); ?>" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
      <div class="input-group input-group-sm">
        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
        <input
          type="text"
          name="q"
          value="<?php echo e($filters['q']); ?>"
          class="form-control"
          placeholder="Cari nama produk, kode, atau SKU..."
        >
      </div>
    </div>

    <div class="col-6 col-md-3">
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
      <select name="stock_status" class="form-select form-select-sm">
        <option value="all" <?php echo $filters['stock_status'] === 'all' ? 'selected' : ''; ?>>Semua Stok</option>
        <option value="available" <?php echo $filters['stock_status'] === 'available' ? 'selected' : ''; ?>>Tersedia</option>
        <option value="low" <?php echo $filters['stock_status'] === 'low' ? 'selected' : ''; ?>>Ada Stok Menipis</option>
        <option value="out" <?php echo $filters['stock_status'] === 'out' ? 'selected' : ''; ?>>Stok Habis (0)</option>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <select name="sort" class="form-select form-select-sm">
        <option value="newest" <?php echo $filters['sort'] === 'newest' ? 'selected' : ''; ?>>Terbaru</option>
        <option value="name_asc" <?php echo $filters['sort'] === 'name_asc' ? 'selected' : ''; ?>>Nama A–Z</option>
        <option value="name_desc" <?php echo $filters['sort'] === 'name_desc' ? 'selected' : ''; ?>>Nama Z–A</option>
        <option value="oldest" <?php echo $filters['sort'] === 'oldest' ? 'selected' : ''; ?>>Terlama</option>
      </select>
    </div>

    <div class="col-6 col-md-1 d-flex gap-1">
      <button type="submit" class="btn fs-btn-primary btn-sm w-100">Filter</button>
    </div>
  </form>

  <?php if ($filters['q'] !== '' || (int) $filters['category_id'] > 0 || $filters['stock_status'] !== 'all'): ?>
    <div class="d-flex align-items-center justify-content-between mb-3 small text-secondary">
      <span>Menampilkan <?php echo $totalItems; ?> produk sesuai filter.</span>
      <a href="<?php echo e(base_url('products')); ?>" class="text-decoration-none fw-semibold" style="color: #16A085;">Reset Filter</a>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Produk</th>
          <th>Kategori</th>
          <?php if ($isAdmin): ?>
            <th class="text-end">Harga Modal</th>
          <?php endif; ?>
          <th class="text-end">Harga Jual</th>
          <th class="text-end">Varian</th>
          <th class="text-end">Total Stok</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="<?php echo $isAdmin ? 9 : 8; ?>">
              <div class="fs-empty-state">
                <i class="bi bi-box-seam"></i>
                <p class="fw-semibold text-dark mb-1">Tidak ada produk yang ditemukan</p>
                <p class="small mb-0">Coba ubah kata kunci pencarian atau filter kategori dan status stok.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $row): ?>
            <?php
            $totalStock = (int) $row['total_stock'];
            $lowVariants = (int) $row['low_stock_variants'];
            $totalVariants = (int) $row['total_variants'];
            $isActive = (int) $row['is_active'] === 1;
            ?>
            <tr>
              <td class="font-monospace small fw-semibold text-nowrap"><?php echo e($row['product_code']); ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if (!empty($row['image'])): ?>
                    <img
                      src="<?php echo e(asset_url('uploads/products/' . $row['image'])); ?>"
                      alt="<?php echo e($row['name']); ?>"
                      style="width: 38px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid #E5EAF0;"
                    >
                  <?php else: ?>
                    <span class="d-inline-flex align-items-center justify-content-center bg-light border text-secondary" style="width: 38px; height: 38px; border-radius: 6px; flex-shrink: 0;">
                      <i class="bi bi-image"></i>
                    </span>
                  <?php endif; ?>
                  <div>
                    <a href="<?php echo e(base_url('products/show?id=' . (int) $row['id'])); ?>" class="fw-semibold text-dark text-decoration-none">
                      <?php echo e($row['name']); ?>
                    </a>
                    <div class="small text-secondary">
                      <?php echo e($row['clothing_type'] === 'bawahan' ? 'Bawahan (28–38)' : 'Atasan (S–XXL)'); ?>
                    </div>
                  </div>
                </div>
              </td>
              <td class="small"><?php echo e($row['category_name']); ?></td>

              <?php if ($isAdmin): ?>
                <td class="text-end small tabular-nums text-nowrap">
                  <?php if ($row['min_cost_price'] !== null): ?>
                    <?php echo e(format_rupiah($row['min_cost_price'])); ?>
                    <?php if ((float) $row['min_cost_price'] !== (float) $row['max_cost_price']): ?>
                      – <?php echo e(format_rupiah($row['max_cost_price'])); ?>
                    <?php endif; ?>
                  <?php else: ?>
                    <span class="text-secondary">-</span>
                  <?php endif; ?>
                </td>
              <?php endif; ?>

              <td class="text-end small tabular-nums fw-semibold text-nowrap">
                <?php if ($row['min_selling_price'] !== null): ?>
                  <?php echo e(format_rupiah($row['min_selling_price'])); ?>
                  <?php if ((float) $row['min_selling_price'] !== (float) $row['max_selling_price']): ?>
                    – <?php echo e(format_rupiah($row['max_selling_price'])); ?>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="text-secondary">Belum ada varian</span>
                <?php endif; ?>
              </td>

              <td class="text-end small tabular-nums"><?php echo $totalVariants; ?></td>

              <td class="text-end tabular-nums text-nowrap">
                <?php if ($totalVariants === 0): ?>
                  <span class="text-secondary small">0 pcs</span>
                <?php elseif ($totalStock === 0): ?>
                  <span class="text-danger fw-bold">Stok Habis (0)</span>
                <?php elseif ($lowVariants > 0): ?>
                  <span class="fw-bold text-dark"><?php echo $totalStock; ?> pcs</span>
                  <div class="small text-warning fw-semibold">Ada stok menipis</div>
                <?php else: ?>
                  <span class="fw-bold" style="color: #16A085;"><?php echo $totalStock; ?> pcs</span>
                <?php endif; ?>
              </td>

              <td class="small">
                <?php echo $isActive
                  ? '<span class="text-success fw-semibold">Aktif</span>'
                  : '<span class="text-secondary fw-semibold">Nonaktif</span>'; ?>
              </td>

              <td class="text-end text-nowrap">
                <a href="<?php echo e(base_url('products/show?id=' . (int) $row['id'])); ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-eye me-1"></i> Detail &amp; Varian
                </a>
                <?php if ($isAdmin): ?>
                  <a href="<?php echo e(base_url('products/edit?id=' . (int) $row['id'])); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form
                    method="post"
                    action="<?php echo e(base_url('products/delete')); ?>"
                    class="d-inline"
                    onsubmit="return confirm('Hapus produk <?php echo e($row['name']); ?>? Tindakan ini tidak dapat dibatalkan.');"
                  >
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Produk">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav aria-label="Navigasi halaman produk" class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span class="small text-secondary">
        Halaman <?php echo $page; ?> dari <?php echo $totalPages; ?> (Total <?php echo $totalItems; ?> produk)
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
