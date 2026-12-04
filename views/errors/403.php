<?php
/**
 * Halaman Penanda Modul Tahap Berikutnya — FADILLAH STORE
 * Lokasi: app/views/dashboard/module_pending.php
 */

declare(strict_types=1);
?>
<div class="fs-card p-4" style="max-width: 680px;">
  <div class="d-flex align-items-start gap-3">
    <span class="fs-stat-icon accent"><i class="bi bi-layers"></i></span>
    <div>
      <div class="small fw-semibold" style="color: #16A085;"><?php echo e($moduleInfo['stage']); ?></div>
      <h2 class="h5 fw-bold mt-1 mb-2"><?php echo e($moduleInfo['title']); ?></h2>
      <p class="small text-secondary mb-4"><?php echo e($moduleInfo['desc']); ?></p>
      <a href="<?php echo e($dashboardUrl); ?>" class="btn fs-btn-primary btn-sm px-4">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
      </a>
    </div>
  </div>
</div>
