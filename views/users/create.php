<?php
/**
 * Form Tambah Akun Kasir — FADILLAH STORE
 * Lokasi: app/views/users/create.php
 */

declare(strict_types=1);
?>
<div class="mb-4">
  <a href="<?php echo e(base_url('users')); ?>" class="text-decoration-none small text-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kasir
  </a>
  <h2 class="h5 fw-bold mt-2 mb-0">Tambah Akun Kasir</h2>
</div>

<div class="fs-card p-3 p-md-4" style="max-width: 620px;">
  <form method="post" action="<?php echo e(base_url('users/store')); ?>" data-loading-form>
    <?php echo csrf_field(); ?>

    <div class="mb-3">
      <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
      <input
        type="text"
        class="form-control"
        id="name"
        name="name"
        value="<?php echo e(old('name')); ?>"
        placeholder="Contoh: Ahmad Fadli"
        minlength="3"
        maxlength="100"
        required
      >
    </div>

    <div class="mb-3">
      <label for="username" class="form-label small fw-semibold">Username</label>
      <input
        type="text"
        class="form-control"
        id="username"
        name="username"
        value="<?php echo e(old('username')); ?>"
        placeholder="Contoh: kasir_ahmad (tanpa spasi)"
        minlength="4"
        maxlength="50"
        required
      >
      <div class="form-text">Hanya huruf, angka, titik, garis bawah, atau tanda hubung (4–50 karakter).</div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6">
        <label for="create_password" class="form-label small fw-semibold">Kata Sandi</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control"
            id="create_password"
            name="password"
            minlength="6"
            required
          >
          <button type="button" class="btn btn-outline-secondary" data-toggle-password="create_password" aria-label="Tampilkan kata sandi">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        <div class="form-text">Minimal 6 karakter.</div>
      </div>

      <div class="col-12 col-md-6">
        <label for="create_password_confirm" class="form-label small fw-semibold">Ulangi Kata Sandi</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control"
            id="create_password_confirm"
            name="password_confirmation"
            minlength="6"
            required
          >
          <button type="button" class="btn btn-outline-secondary" data-toggle-password="create_password_confirm" aria-label="Tampilkan konfirmasi kata sandi">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="mb-4">
      <label for="is_active" class="form-label small fw-semibold">Status Akun</label>
      <select class="form-select" id="is_active" name="is_active">
        <option value="1" <?php echo old('is_active', '1') === '1' ? 'selected' : ''; ?>>Aktif (Dapat Login)</option>
        <option value="0" <?php echo old('is_active', '1') === '0' ? 'selected' : ''; ?>>Nonaktif</option>
      </select>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary px-4" data-loading-btn data-loading-text="Menyimpan...">
        Simpan Akun
      </button>
      <a href="<?php echo e(base_url('users')); ?>" class="btn btn-outline-secondary px-4">Batal</a>
    </div>
  </form>
</div>
