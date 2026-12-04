
<?php

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user = $_SESSION['user'];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');
$salesReport = $salesReport ?? [];
$summary = $summary ?? [];

$totalTransactions = (int) ($summary['total_transactions'] ?? 0);
$totalRevenue = (float) ($summary['total_revenue'] ?? 0);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan - Fadillah Store</title>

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
            flex-shrink: 0;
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
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
            font-family: Arial, sans-serif;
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

        .heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .heading h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .heading p {
            margin: 0;
            color: #7b8798;
            font-size: 14px;
        }

        /* BUTTONS */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            transition: 0.2s;
        }

        .button:hover { opacity: 0.85; }

        .button-primary {
            background: #263d59;
            color: white;
        }

        .button-excel {
            background: #e5f4eb;
            color: #287447;
        }

        .button-pdf {
            background: #f8e9e9;
            color: #a33c3c;
        }

        .button-secondary {
            background: #edf0f4;
            color: #34445a;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 9px;
            padding: 20px;
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .summary-label {
            color: #7b8798;
            font-size: 13px;
        }

        .summary-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf2f7;
            color: #526b89;
            border-radius: 8px;
        }

        .summary-icon svg {
            width: 20px;
            height: 20px;
        }

        .summary-value {
            font-size: 23px;
            font-weight: bold;
            color: #263d59;
            overflow-wrap: anywhere;
        }

        .summary-note {
            font-size: 11px;
            color: #8b96a5;
            margin-top: 7px;
        }

        /* PANEL */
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

        /* FILTER */
        .filter-form {
            display: flex;
            align-items: flex-end;
            gap: 13px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: bold;
            color: #596579;
        }

        .filter-group input {
            height: 38px;
            padding: 0 10px;
            border: 1px solid #dce2e9;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            color: #263244;
            background: white;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* TABLE */
        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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
            white-space: nowrap;
        }

        td { color: #465366; }

        tbody tr:last-child td { border-bottom: none; }

        .invoice {
            color: #263244;
            font-weight: bold;
        }

        .amount {
            color: #263d59;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #929dac;
            padding: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .summary-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 850px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; }
            .content { padding: 25px 20px; }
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

            .summary-grid { grid-template-columns: 1fr; }

            .filter-group,
            .filter-group input {
                width: 100%;
            }

            .filter-actions { width: 100%; }
            .filter-actions .button { flex: 1; }
            .heading h1 { font-size: 21px; }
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

        <a href="index.php?page=dashboard">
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

        <a href="index.php?page=reports" class="active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 19V5"/>
                <path d="M4 19h17"/>
                <path d="M8 16v-5"/>
                <path d="M13 16V7"/>
                <path d="M18 16v-8"/>
            </svg>
            Laporan
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="index.php?page=logout">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="logout-link">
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
        <div class="page-title">Laporan Penjualan</div>

        <div class="account">
            <div class="account-avatar">
                <?= strtoupper(substr($user['name'] ?? 'P', 0, 1)) ?>
            </div>

            <div>
                <div class="account-name">
                    <?= htmlspecialchars($user['name'] ?? 'Pengguna', ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div class="account-role">
                    <?= htmlspecialchars($user['role'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="breadcrumb">Halaman Utama / Laporan / Penjualan</div>

        <div class="heading">
            <div>
                <h1>Laporan Penjualan</h1>
                <p>Rekapitulasi transaksi Fadillah Store.</p>
            </div>

            <a href="index.php?page=reports&action=stock" class="button button-secondary">
                Laporan Stok
            </a>
        </div>

        <!-- FILTER PERIODE -->
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Filter Periode Laporan</h2>
                    <div class="panel-subtitle">Pilih rentang tanggal transaksi yang ingin ditampilkan.</div>
                </div>
            </div>

            <form method="GET" action="index.php" class="filter-form">

                <input type="hidden" name="page" value="reports">
                <input type="hidden" name="action" value="sales">

                <div class="filter-group">
                    <label for="start_date">Dari Tanggal</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="filter-group">
                    <label for="end_date">Sampai Tanggal</label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="filter-actions">
                    <button type="submit" class="button button-primary">
                        Filter Laporan
                    </button>

                    <a
                        href="index.php?page=reports&action=export-sales-excel&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>"
                        class="button button-excel"
                    >
                        Ekspor Excel
                    </a>

                    <a
                        href="index.php?page=reports&action=print-sales-pdf&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>"
                        target="_blank"
                        class="button button-pdf"
                    >
                        Cetak / PDF
                    </a>
                </div>

            </form>

        </section>

        <!-- RINGKASAN -->
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-top">
                    <span class="summary-label">Total Transaksi</span>

                    <div class="summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 9h8M8 13h8M8 17h5"/>
                        </svg>
                    </div>
                </div>

                <div class="summary-value">
                    <?= number_format($totalTransactions) ?> Transaksi
                </div>

                <div class="summary-note">
                    Jumlah transaksi pada periode terpilih
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <span class="summary-label">Total Pendapatan / Omzet</span>

                    <div class="summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                </div>

                <div class="summary-value">
                    Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                </div>

                <div class="summary-note">
                    Total nilai penjualan pada periode terpilih
                </div>
            </div>

        </div>

        <!-- TABEL PENJUALAN -->
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Data Transaksi Penjualan</h2>
                    <div class="panel-subtitle">
                        Daftar transaksi berdasarkan periode yang dipilih.
                    </div>
                </div>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Jumlah Item</th>
                            <th>Total Belanja</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($salesReport)): ?>

                            <?php foreach ($salesReport as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td class="invoice">
                                        <?= htmlspecialchars($row['invoice_number'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= !empty($row['sale_date'])
                                            ? date('d/m/Y H:i', strtotime($row['sale_date']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['cashier_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= strtoupper(htmlspecialchars($row['payment_method'] ?? '-', ENT_QUOTES, 'UTF-8')) ?>
                                    </td>

                                    <td>
                                        <?= (int) ($row['total_items'] ?? 0) ?> pcs
                                    </td>

                                    <td class="amount">
                                        Rp <?= number_format(
                                            (float) ($row['total_amount'] ?? 0),
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="empty">
                                    Tidak ada data penjualan pada rentang tanggal ini.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </section>

</main>

</body>
</html>
