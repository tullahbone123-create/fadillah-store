<?php
/**
 * Daftar Akun Kasir (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/views/users/index.php
 */

declare(strict_types=1);
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <h2 class="h5 fw-bold mb-1">Daftar Akun Kasir</h2>
    <p class="mb-0 small text-secondary">Kelola akun karyawan kasir, status aktif, dan akses masuk aplikasi.</p>
  </div>
  <a href="<?php echo e(base_url('users/create')); ?>" class="btn fs-btn-accent btn-sm px-3 py-2 fw-semibold">
    <i class="bi bi-plus-lg me-1"></i> Tambah Akun Kasir
  </a>
</div>

<div class="fs-card p-3 p-md-4">
  <form method="get" action="<?php echo e(base_url('users')); ?>" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
      <div class="input-group input-group-sm">
        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
        <input
          type="text"
          name="q"
          value="<?php echo e($search ?? ''); ?>"
          class="form-control"
          placeholder="Cari nama atau username kasir..."
        >
      </div>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn fs-btn-primary btn-sm px-3">Cari</button>
      <?php if (!empty($search)): ?>
        <a href="<?php echo e(base_url('users')); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th style="width: 56px;">No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Peran</th>
          <th>Status</th>
          <th>Dibuat</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($cashiers)): ?>
          <tr>
            <td colspan="7" class="text-center py-5 text-secondary">
              <?php if (!empty($search)): ?>
                Tidak ada akun kasir yang cocok dengan kata kunci "<?php echo e($search); ?>".
              <?php else: ?>
                Belum ada akun kasir yang terdaftar. Klik "Tambah Akun Kasir" untuk membuat akun baru.
              <?php endif; ?>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($cashiers as $index => $row): ?>
            <?php $isActive = (int) $row['is_active'] === 1; ?>
            <tr>
              <td class="tabular-nums text-secondary"><?php echo $index + 1; ?></td>
              <td class="fw-semibold"><?php echo e($row['name']); ?></td>
              <td><code><?php echo e($row['username']); ?></code></td>
              <td>Kasir</td>
              <td>
                <?php if ($isActive): ?>
                  <span class="text-success fw-semibold">Aktif</span>
                <?php else: ?>
                  <span class="text-danger fw-semibold">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td class="text-secondary"><?php echo e(format_tanggal_indo((string) $row['created_at'])); ?></td>
              <td class="text-end text-nowrap">
                <a href="<?php echo e(base_url('users/edit?id=' . (int) $row['id'])); ?>" class="btn btn-outline-secondary btn-sm">
                  <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <form
                  method="post"
                  action="<?php echo e(base_url('users/toggle-status')); ?>"
                  class="d-inline"
                  onsubmit="return confirm('<?php echo e($isActive ? 'Nonaktifkan akun kasir ini? Kasir tidak akan bisa login.' : 'Aktifkan kembali akun kasir ini?'); ?>');"
                >
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                  <?php if ($isActive): ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                      Nonaktifkan
                    </button>
                  <?php else: ?>
                    <button type="submit" class="btn btn-outline-success btn-sm">
                      Aktifkan
                    </button>
                  <?php endif; ?>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
