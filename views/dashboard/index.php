
<?php

if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION['user'];

$chartJson = json_encode(
    $salesChartData ?? [],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';

?>

$user = $_SESSION["user"];

$chartJson = json_encode(
    $salesChartData ?? [],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Fadillah Store</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l2-6h14l2 6"/>
                <path d="M4 9v12h16V9"/>
                <path d="M3 9h18"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </div>
        <div>
            <div class="brand-name">FADILLAH STORE</div>
            <div class="brand-subtitle">Management System</div>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard" class="active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="8" height="8" rx="1"/>
                <rect x="13" y="3" width="8" height="5" rx="1"/>
                <rect x="13" y="10" width="8" height="11" rx="1"/>
                <rect x="3" y="13" width="8" height="8" rx="1"/>
            </svg>
            Dashboard
        </a>

        <a href="index.php?page=categories">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20 13l-7 7-10-10V3h7l10 10z"/>
                <circle cx="7.5" cy="7.5" r="1.5"/>
            </svg>
            Kategori
        </a>

        <a href="index.php?page=products">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M12 3l9 5-9 5-9-5 9-5z"/>
                <path d="M3 8v9l9 5 9-5V8"/>
                <path d="M12 13v9"/>
            </svg>
            Produk
        </a>

        <a href="index.php?page=sales">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="9" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2 3h2l3 13h13l3-10H5"/>
            </svg>
            Penjualan
        </a>

        <a href="index.php?page=stock">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
                <path d="M12 11v10"/>
            </svg>
            Stok
        </a>

        <a href="index.php?page=reports">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 19V5"/>
                <path d="M4 19h17"/>
                <path d="M8 16v-5"/>
                <path d="M13 16V7"/>
                <path d="M18 16v-8"/>
            </svg>
            Laporan
        </a>
    
        <?php if (($user['role'] ?? '') === 'admin'): ?>

            <a href="index.php?page=users">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <circle cx="9" cy="8" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 4.5a4 4 0 0 1 0 7.5"/>
                    <path d="M18 14a5 5 0 0 1 3 4.5V21"/>
                </svg>
                Pengguna
            </a>

        <?php endif; ?>

    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="index.php?page=logout">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

            <button type="submit" class="logout-link"
                style="width:100%; border:0; background:transparent; cursor:pointer; text-align:left;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                </svg>
                Logout
            </button>
        </form>
    </div>

</aside>


<!-- MAIN -->
<main class="main">

    <header class="topbar">
        <div class="page-title">Dashboard</div>

        <div class="account">
            <div class="account-avatar">
                <?= strtoupper(substr($user["name"], 0, 1)) ?>
            </div>

            <div>
                <div class="account-name">
                    <?= htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8") ?>
                </div>
                <div class="account-role">
                    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
                </div>
            </div>
        </div>
    </header>


    <section class="content">

        <div class="breadcrumb">Halaman Utama / Dashboard</div>

        <div class="welcome">
            <h1>Selamat datang, <?= htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8") ?>!</h1>
            <p>Berikut ringkasan aktivitas Toko Fadillah Store.</p>
        </div>


        <!-- STATISTIK -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Penjualan Hari Ini</span>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">
                    Rp <?= number_format((float)($statistics['today_sales'] ?? 0), 0, ',', '.') ?>
                </div>
                <div class="stat-note">Total nilai penjualan hari ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Transaksi Hari Ini</span>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 9h8M8 13h8M8 17h5"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">
                    <?= number_format((int)($statistics['today_transactions'] ?? 0)) ?>
                </div>
                <div class="stat-note">Jumlah transaksi hari ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Produk</span>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l9 5-9 5-9-5 9-5z"/>
                            <path d="M3 8v9l9 5 9-5V8"/>
                            <path d="M12 13v9"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">
                    <?= number_format((int)($statistics['total_products'] ?? 0)) ?>
                </div>
                <div class="stat-note">Jumlah produk terdaftar</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Stok Menipis</span>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3L2 21h20L12 3z"/>
                            <path d="M12 9v5M12 17h.01"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">
                    <?= number_format((int)($statistics['low_stock_count'] ?? 0)) ?>
                </div>
                <div class="stat-note">Produk perlu diperiksa stoknya</div>
            </div>

        </div>


        <!-- GRAFIK PENJUALAN -->
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Grafik Penjualan</h2>
                    <div class="panel-subtitle">Ringkasan nilai penjualan berdasarkan periode</div>
                </div>

                <div class="period-buttons">
                    <button class="period-button active" data-period="daily">Harian</button>
                    <button class="period-button" data-period="weekly">Mingguan</button>
                    <button class="period-button" data-period="monthly">Bulanan</button>
                    <button class="period-button" data-period="yearly">Tahunan</button>
                </div>
            </div>

            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>

            <div id="chartEmpty" class="chart-empty">
                Belum ada data penjualan pada periode ini.
            </div>

        </section>


        <!-- TRANSAKSI DAN STOK -->
        <div class="bottom-grid">

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Transaksi Terbaru</h2>
                        <div class="panel-subtitle">Lima transaksi terakhir</div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($latestSales)): ?>

                                <?php foreach ($latestSales as $sale): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($sale['invoice_number']) ?>
                                        </td>

                                        <td>
                                            <?= date('d/m/Y', strtotime($sale['sale_date'])) ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format((float)$sale['total_amount'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="3" class="empty">
                                        Belum ada transaksi penjualan.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </section>


            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Peringatan Stok</h2>
                        <div class="panel-subtitle">Produk yang perlu ditambah stoknya</div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Stok</th>
                                <th>Minimum</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($lowStockProducts)): ?>

                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($product['name']) ?>
                                        </td>

                                        <td>
                                            <span class="stock-badge">
                                                <?= (int)$product['stock'] ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= (int)$product['minimum_stock'] ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="3" class="empty">
                                        Tidak ada stok yang menipis.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </section>

        </div>

    </section>

</main>


<script>
    window.salesChartData = <?= $chartJson ?: '{}' ?>;
</script>

<script src="public/js/app.js"></script>

</body>
</html>
