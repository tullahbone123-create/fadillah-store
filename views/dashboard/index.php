
<?php

if (!isset($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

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

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #263244;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #17243a;
            color: white;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            border-bottom: 1px solid #34445a;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: #e5edf6;
            color: #17243a;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
        }

        .brand-icon svg { width: 22px; height: 22px; }

        .brand-name {
            font-size: 16px;
            font-weight: bold;
        }

        .brand-subtitle {
            color: #aab8ca;
            font-size: 11px;
            margin-top: 4px;
        }

        .menu-title {
            color: #91a1b6;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 28px 12px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            color: #bdc9d8;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #344760;
            color: white;
        }

        .nav-menu a.active { font-weight: bold; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #34445a;
            padding-top: 16px;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            color: #e3b8b8;
            text-decoration: none;
            font-size: 14px;
            border-radius: 7px;
        }

        .logout-link:hover { background: #293a52; }
        .logout-link svg { width: 19px; height: 19px; }

        /* MAIN */
        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e9ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-title {
            font-size: 15px;
            font-weight: bold;
        }

        .account {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e8edf4;
            color: #263d59;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .account-name { font-size: 13px; font-weight: bold; }

        .account-role {
            font-size: 11px;
            color: #7b8798;
            margin-top: 3px;
            text-transform: capitalize;
        }

        /* CONTENT */
        .content {
            padding: 30px 35px;
            max-width: 1450px;
        }

        .breadcrumb {
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .welcome { margin-bottom: 25px; }

        .welcome h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .welcome p {
            margin: 0;
            color: #7b8798;
            font-size: 14px;
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 9px;
            padding: 20px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #7b8798;
            font-size: 13px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf2f7;
            color: #526b89;
            border-radius: 8px;
        }

        .stat-icon svg { width: 20px; height: 20px; }

        .stat-value {
            font-size: 23px;
            font-weight: bold;
            color: #263d59;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 11px;
            color: #8b96a5;
            margin-top: 7px;
        }

        /* PANELS */
        .panel {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 9px;
            padding: 22px;
            margin-bottom: 22px;
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .panel-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .panel-subtitle {
            font-size: 12px;
            color: #8792a1;
            margin-top: 6px;
        }

        /* CHART */
        .period-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .period-button {
            padding: 8px 12px;
            border: 1px solid #e1e6ed;
            background: white;
            color: #64748b;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .period-button:hover,
        .period-button.active {
            background: #263d59;
            border-color: #263d59;
            color: white;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 310px;
        }

        .chart-empty {
            display: none;
            text-align: center;
            color: #8b96a5;
            font-size: 13px;
            padding: 25px;
        }

        /* TABLES */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 350px;
        }

        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
        }

        th {
            color: #7b8798;
            font-weight: bold;
            background: #f8f9fb;
        }

        td { color: #465366; }

        .empty {
            text-align: center;
            color: #929dac;
            padding: 25px;
        }

        .stock-badge {
            display: inline-block;
            background: #fff1df;
            color: #a45b12;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .stock-safe {
            background: #e5f4eb;
            color: #287447;
        }

        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 850px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; }
            .content { padding: 25px 20px; }
            .bottom-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 16px;
            }

            .brand { padding-bottom: 15px; }
            .menu-title { padding-top: 17px; }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom { margin-top: 15px; }
            .main { margin-left: 0; }
            .topbar { height: 60px; padding: 0 18px; }
            .content { padding: 22px 15px; }
            .stats-grid { gap: 10px; }
            .stat-card { padding: 14px; }
            .stat-value { font-size: 19px; }
            .chart-container { height: 250px; }
            .welcome h1 { font-size: 21px; }
        }
    </style>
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
    const chartData = <?= $chartJson ?: '{}' ?>;

    const canvas = document.getElementById('salesChart');
    const emptyMessage = document.getElementById('chartEmpty');

    let salesChart = null;

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function showChart(period) {
        const rows = chartData[period] || [];

        const labels = rows.map(row => row.label);
        const values = rows.map(row => Number(row.total));

        const hasData = values.some(value => value > 0);

        emptyMessage.style.display = hasData ? 'none' : 'block';
        canvas.style.display = hasData ? 'block' : 'none';

        if (salesChart) {
            salesChart.destroy();
        }

        if (!hasData) {
            return;
        }

        salesChart = new Chart(canvas, {
            type: 'line',

            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan',
                    data: values,
                    borderColor: '#526f91',
                    backgroundColor: 'rgba(82, 111, 145, 0.12)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 3,
                    pointBackgroundColor: '#526f91'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return formatRupiah(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: '#edf0f4'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    document.querySelectorAll('.period-button').forEach(button => {
        button.addEventListener('click', function() {

            document.querySelectorAll('.period-button').forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');

            showChart(this.dataset.period);
        });
    });

    showChart('daily');
</script>

</body>
</html>
