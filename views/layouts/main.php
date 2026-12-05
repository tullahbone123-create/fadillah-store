
<?php
$role = $currentUser['role'] ?? '';
$active = $activeMenu ?? '';
$isAdmin = $role === 'admin';
$dashboardUrl = $isAdmin ? base_url('dashboard/admin') : base_url('dashboard/kasir');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?> - <?= APP_NAME ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('css/style.css') ?>" rel="stylesheet">

    <?php if (!empty($useChartJs)): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>
</head>
<body>

<header class="fs-topbar">
    <a href="<?= e($dashboardUrl) ?>" class="fs-topbar-brand text-decoration-none">
        <span class="fs-brand-mark">FS</span>
        <span class="fs-brand-text">FADILLAH STORE</span>
    </a>

    <div class="d-flex align-items-center gap-3">
        <span class="small text-secondary d-none d-sm-inline">
            <i class="bi bi-person-circle me-1"></i>
            <?= e($currentUser['name'] ?? 'Pengguna') ?>
        </span>
        <span class="badge bg-light text-dark border">
            <?= $isAdmin ? 'Administrator' : 'Kasir' ?>
        </span>
    </div>
</header>

<div class="fs-shell-body">

    <aside class="fs-sidebar">
        <div class="fs-sidebar-cta-wrap">
            <a href="<?= e(base_url('sales/create')) ?>" class="fs-sidebar-cta">
                <i class="bi bi-plus-circle"></i>
                Transaksi Baru
            </a>
        </div>

        <nav class="fs-sidebar-nav-wrap">
            <?php require __DIR__ . '/sidebar_menu.php'; ?>
        </nav>

        <div class="fs-sidebar-footer">
            <div class="small text-white-50 mb-2">
                Login sebagai <?= e($currentUser['name'] ?? 'Pengguna') ?>
            </div>

            <form action="<?= e(base_url('logout')) ?>" method="POST" class="m-0">
    <?= csrf_field() ?>
    <button type="submit" class="fs-logout-btn text-decoration-none border-0 w-100 text-start">
        <i class="bi bi-box-arrow-left"></i>
        Keluar
    </button>
</form>
        </div>
    </aside>

    <main class="fs-main">
        <div class="fs-workspace-body p-3 p-md-4">
            <?php if (!empty($breadcrumbs)): ?>
                <div class="fs-breadcrumb-bar">
                    <div class="fs-breadcrumb">
                        <?php foreach ($breadcrumbs as $index => $crumb): ?>
                            <?php if ($index > 0): ?>
                                <i class="bi bi-chevron-right mx-1"></i>
                            <?php endif; ?>

                            <?php if (!empty($crumb['url'])): ?>
                                <a href="<?= e($crumb['url']) ?>" class="text-decoration-none">
                                    <?= e($crumb['label']) ?>
                                </a>
                            <?php else: ?>
                                <span class="fw-semibold text-dark">
                                    <?= e($crumb['label']) ?>
                                </span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>

</body>
</html>
