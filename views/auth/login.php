<?php
/**
 * Halaman Login — FADILLAH STORE
 * Lokasi: app/views/auth/login.php
 */

declare(strict_types=1);

$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($pageTitle ?? 'Login — ' . APP_NAME); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?php echo e(asset_url('css/style.css')); ?>?v=3" rel="stylesheet">
</head>
<body>
<div class="fs-login-wrapper">
  <div class="fs-login-card">
    <div class="text-center mb-4">
      <div class="fs-login-emblem mx-auto mb-3">
        <span>FS</span>
      </div>
      <h1 class="h5 fw-bold mb-1" style="color: #101C32; letter-spacing: -0.01em;">FADILLAH STORE</h1>
      <p class="mb-0" style="font-size: 0.8125rem; color: #7A8496;">
        Manajemen Stok &amp; Kasir · Toko Fadillah Lewa-Lewa
      </p>
    </div>

    <?php if ($flash !== null): ?>
      <div class="alert alert-<?php echo e($flash['type']); ?> py-2 px-3 small rounded-3 border-0" role="alert">
        <?php echo e($flash['message']); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?php echo e(base_url('login')); ?>" data-loading-form novalidate>
      <?php echo csrf_field(); ?>

      <div class="mb-3">
        <label for="username" class="form-label small fw-semibold text-dark">Username</label>
        <input
          type="text"
          class="form-control fs-login-input"
          id="username"
          name="username"
          value="<?php echo e(old('username')); ?>"
          placeholder="Masukkan username"
          autocomplete="username"
          required
          autofocus
        >
      </div>

      <div class="mb-4">
        <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control fs-login-input"
            id="password"
            name="password"
            placeholder="Masukkan kata sandi"
            autocomplete="current-password"
            required
          >
          <button
            type="button"
            class="btn btn-outline-secondary fs-login-eye"
            data-toggle-password="password"
            aria-label="Tampilkan kata sandi"
          >
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button
        type="submit"
        class="btn fs-btn-primary fs-login-submit w-100 fw-semibold"
        data-loading-btn
        data-loading-text="Memverifikasi..."
      >
        Masuk ke Sistem
      </button>
    </form>

    <div class="mt-4 pt-3 border-top text-center" style="border-color: #E5EAF0 !important;">
      <p class="mb-0" style="font-size: 0.75rem; color: #7A8496;">
        Akses internal staf Toko Fadillah · Lewa-Lewa
      </p>
    </div>
  </div>
</div>

<script src="<?php echo e(asset_url('js/app.js')); ?>?v=3"></script>
</body>
</html>
<?php clear_old(); ?>
