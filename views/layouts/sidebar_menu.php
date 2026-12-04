<?php
/**
 * Komponen Menu Navigasi Sidebar (Dipakai Bersama Desktop & Mobile) — FADILLAH STORE
 * Lokasi: app/views/layouts/sidebar_menu.php
 */

declare(strict_types=1);

$role = $role ?? '';
$active = $active ?? '';
?>
<div class="d-flex flex-column gap-1">
  <?php if ($role === 'admin'): ?>
    <div class="fs-nav-section-title">Utama</div>
    <a href="<?php echo e(base_url('dashboard/admin')); ?>" class="fs-nav-link <?php echo $active === 'dashboard' ? 'active' : ''; ?>">
      <i class="bi bi-grid-1x2"></i>
      <span>Dashboard</span>
    </a>

    <div class="fs-nav-section-title">Katalog &amp; Inventaris</div>
    <a href="<?php echo e(base_url('products')); ?>" class="fs-nav-link <?php echo $active === 'products' ? 'active' : ''; ?>">
      <i class="bi bi-box-seam"></i>
      <span>Produk</span>
    </a>
    <a href="<?php echo e(base_url('categories')); ?>" class="fs-nav-link <?php echo $active === 'categories' ? 'active' : ''; ?>">
      <i class="bi bi-tags"></i>
      <span>Kategori</span>
    </a>
    <a href="<?php echo e(base_url('stocks')); ?>" class="fs-nav-link <?php echo $active === 'stocks' ? 'active' : ''; ?>">
      <i class="bi bi-archive"></i>
      <span>Stok</span>
    </a>

    <div class="fs-nav-section-title">Penjualan &amp; Laporan</div>
    <a href="<?php echo e(base_url('sales/create')); ?>" class="fs-nav-link <?php echo $active === 'sales_create' ? 'active' : ''; ?>">
      <i class="bi bi-cart-check"></i>
      <span>Transaksi</span>
    </a>
    <a href="<?php echo e(base_url('sales/history')); ?>" class="fs-nav-link <?php echo $active === 'sales_history' ? 'active' : ''; ?>">
      <i class="bi bi-receipt"></i>
      <span>Riwayat Penjualan</span>
    </a>
    <a href="<?php echo e(base_url('reports')); ?>" class="fs-nav-link <?php echo $active === 'reports' ? 'active' : ''; ?>">
      <i class="bi bi-bar-chart-line"></i>
      <span>Laporan</span>
    </a>

    <div class="fs-nav-section-title">Pengaturan</div>
    <a href="<?php echo e(base_url('users')); ?>" class="fs-nav-link <?php echo $active === 'users' ? 'active' : ''; ?>">
      <i class="bi bi-people"></i>
      <span>Akun Kasir</span>
    </a>
  <?php else: ?>
    <div class="fs-nav-section-title">Utama</div>
    <a href="<?php echo e(base_url('dashboard/kasir')); ?>" class="fs-nav-link <?php echo $active === 'dashboard' ? 'active' : ''; ?>">
      <i class="bi bi-grid-1x2"></i>
      <span>Dashboard</span>
    </a>

    <div class="fs-nav-section-title">Operasional Toko</div>
    <a href="<?php echo e(base_url('products')); ?>" class="fs-nav-link <?php echo $active === 'products' ? 'active' : ''; ?>">
      <i class="bi bi-box-seam"></i>
      <span>Produk</span>
    </a>
    <a href="<?php echo e(base_url('stocks')); ?>" class="fs-nav-link <?php echo $active === 'stocks' ? 'active' : ''; ?>">
      <i class="bi bi-search"></i>
      <span>Stok</span>
    </a>
    <a href="<?php echo e(base_url('sales/create')); ?>" class="fs-nav-link <?php echo $active === 'sales_create' ? 'active' : ''; ?>">
      <i class="bi bi-cart-check"></i>
      <span>Transaksi</span>
    </a>
    <a href="<?php echo e(base_url('sales/history')); ?>" class="fs-nav-link <?php echo $active === 'sales_history' ? 'active' : ''; ?>">
      <i class="bi bi-receipt"></i>
      <span>Riwayat Penjualan</span>
    </a>
  <?php endif; ?>
</div>
