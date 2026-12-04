<?php
/**
 * Daftar Kategori Pakaian (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/categories/index.php
 */

declare(strict_types=1);
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Daftar Kategori Pakaian</h2>
    <p class="small text-secondary mb-0">Kelompok jenis pakaian Toko Fadillah (Kaos, Polo Shirt, Kemeja, Jaket, Celana, Baju Koko).</p>
  </div>
  <a href="<?php echo e(base_url('categories/create')); ?>" class="btn fs-btn-accent btn-sm px-3 py-2 fw-semibold">
    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
  </a>
</div>

<div class="fs-card p-3 p-md-4">
  <form method="get" action="<?php echo e(base_url('categories')); ?>" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
      <div class="input-group input-group-sm">
        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
        <input type="text" name="q" value="<?php echo e($search ?? ''); ?>" class="form-control" placeholder="Cari nama atau deskripsi kategori...">
      </div>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn fs-btn-primary btn-sm px-3">Cari</button>
      <?php if (!empty($search)): ?>
        <a href="<?php echo e(base_url('categories')); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th style="width: 56px;">No</th>
          <th>Nama Kategori</th>
          <th>Deskripsi</th>
          <th class="text-end">Jumlah Produk</th>
          <th>Dibuat</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr>
            <td colspan="6">
              <div class="fs-empty-state">
                <i class="bi bi-tags"></i>
                <p class="fw-semibold text-dark mb-1">Belum ada kategori ditemukan</p>
                <p class="small mb-0">Tambahkan kategori pakaian atau ubah kata kunci pencarian Anda.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($categories as $index => $cat): ?>
            <?php $prodCount = (int) $cat['total_products']; ?>
            <tr>
              <td class="tabular-nums text-secondary"><?php echo $index + 1; ?></td>
              <td class="fw-semibold"><?php echo e($cat['name']); ?></td>
              <td class="small text-secondary"><?php echo e($cat['description'] ?: '-'); ?></td>
              <td class="text-end tabular-nums fw-semibold"><?php echo $prodCount; ?></td>
              <td class="small text-secondary text-nowrap"><?php echo e(format_tanggal_indo((string) $cat['created_at'])); ?></td>
              <td class="text-end text-nowrap">
                <a href="<?php echo e(base_url('categories/edit?id=' . (int) $cat['id'])); ?>" class="btn btn-outline-secondary btn-sm">
                  <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <form
                  method="post"
                  action="<?php echo e(base_url('categories/delete')); ?>"
                  class="d-inline"
                  onsubmit="return confirm('Hapus kategori <?php echo e($cat['name']); ?>?');"
                >
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int) $cat['id']; ?>">
                  <button
                    type="submit"
                    class="btn btn-outline-danger btn-sm"
                    <?php echo $prodCount > 0 ? 'title="Kategori masih digunakan produk"' : ''; ?>
                  >
                    <i class="bi bi-trash me-1"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
