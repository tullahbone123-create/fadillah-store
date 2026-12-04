<?php
/**
 * Halaman Error 404 Not Found — FADILLAH STORE
 * Lokasi: app/views/errors/404.php
 */

declare(strict_types=1);

$homePath = Auth::isAdmin() ? 'dashboard/admin' : (Auth::isKasir() ? 'dashboard/kasir' : 'login');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 Halaman Tidak Ditemukan — <?php echo e(APP_NAME); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo e(asset_url('css/style.css')); ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
  <div class="fs-card p-4 text-center" style="max-width: 460px;">
    <div class="fw-bold mb-2" style="font-size: 2.25rem; color: #101C32;">404</div>
    <h1 class="h5 fw-bold mb-2">Halaman Tidak Ditemukan</h1>
    <p class="small text-secondary mb-4">
      Alamat halaman yang Anda tuju tidak tersedia di sistem FADILLAH STORE.
    </p>
    <a href="<?php echo e(base_url($homePath)); ?>" class="btn fs-btn-primary btn-sm px-4">
      Kembali ke Beranda
    </a>
  </div>
</body>
</html>
