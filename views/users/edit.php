<?php
/**
 * Form Edit Akun Kasir — FADILLAH STORE
 * Lokasi: app/views/users/edit.php
 */

declare(strict_types=1);

$nameValue = old('name', (string) $cashier['name']);
$usernameValue = old('username', (string) $cashier['username']);
$activeValue = old('is_active', (string) $cashier['is_active']);
?>
<div class="mb-4">
  <a href="<?php echo e(base_url('users')); ?>" class="text-decoration-none small text-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kasir
  </a>
  <h2 class="h5 fw-bold mt-2 mb-0">Edit Akun Kasir</h2>
</div>

<div class="fs-card p-3 p-md-4" style="max-width: 620px;">
  <form method="post" action="<?php echo e(base_url('users/update')); ?>" data-loading-form>
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo (int) $cashier['id']; ?>">

    <div class="mb-3">
      <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
      <input
        type="text"
        class="form-control"
        id="name"
        name="name"
        value="<?php echo e($nameValue); ?>"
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
        value="<?php echo e($usernameValue); ?>"
        minlength="4"
        maxlength="50"
        required
      >
    </div>

    <div class="mb-3">
      <label for="is_active" class="form-label small fw-semibold">Status Akun</label>
      <select class="form-select" id="is_active" name="is_active">
        <option value="1" <?php echo $activeValue === '1' ? 'selected' : ''; ?>>Aktif (Dapat Login)</option>
        <option value="0" <?php echo $activeValue === '0' ? 'selected' : ''; ?>>Nonaktif (Ditolak Login)</option>
      </select>
    </div>

    <hr class="my-4" style="border-color: #E5EAF0;">

    <p class="small fw-semibold mb-2">Ubah Kata Sandi (Opsional)</p>
    <p class="small text-secondary mb-3">Kosongkan kolom kata sandi di bawah jika tidak ingin mengubah kata sandi kasir.</p>

    <div class="row g-3 mb-4">
      <div class="col-12 col-md-6">
        <label for="edit_password" class="form-label small fw-semibold">Kata Sandi Baru</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control"
            id="edit_password"
            name="password"
            minlength="6"
          >
          <button type="button" class="btn btn-outline-secondary" data-toggle-password="edit_password" aria-label="Tampilkan kata sandi baru">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <label for="edit_password_confirm" class="form-label small fw-semibold">Ulangi Kata Sandi Baru</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control"
            id="edit_password_confirm"
            name="password_confirmation"
            minlength="6"
          >
          <button type="button" class="btn btn-outline-secondary" data-toggle-password="edit_password_confirm" aria-label="Tampilkan konfirmasi kata sandi baru">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn fs-btn-primary px-4" data-loading-btn data-loading-text="Memperbarui...">
        Simpan Perubahan
      </button>
      <a href="<?php echo e(base_url('users')); ?>" class="btn btn-outline-secondary px-4">Batal</a>
    </div>
  </form>
</div>
