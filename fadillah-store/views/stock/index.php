
<?php

if (!isset($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION["user"];

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Stok - Fadillah Store</title>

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

        /* ACTION */
        .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .action-row p {
            margin: 0;
            font-size: 13px;
            color: #7b8798;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            background: #263d59;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #344760;
        }

        .btn-primary svg {
            width: 17px;
            height: 17px;
        }

        /* ALERT */
        .alert-success {
            background: #e5f4eb;
            color: #287447;
            border: 1px solid #cde8d7;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .alert-success button {
            border: none;
            background: transparent;
            color: #287447;
            font-size: 20px;
            cursor: pointer;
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

        .search-box {
            width: 260px;
            max-width: 100%;
            padding: 10px 12px;
            border: 1px solid #e1e6ed;
            border-radius: 6px;
            outline: none;
            font-size: 12px;
        }

        .search-box:focus {
            border-color: #64748b;
        }

        /* TABLE */
        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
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

        tbody tr:hover {
            background: #fafbfc;
        }

        .badge {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-code {
            background: #edf1f6;
            color: #526b89;
        }

        .badge-in {
            background: #e5f4eb;
            color: #287447;
        }

        .badge-out {
            background: #fceaea;
            color: #b54747;
        }

        .quantity-in {
            color: #279452;
            font-weight: bold;
        }

        .quantity-out {
            color: #c64c4c;
            font-weight: bold;
        }

        .product-name {
            display: inline-block;
            margin-top: 5px;
            font-weight: bold;
            color: #465366;
        }

        .reference {
            color: #8490a0;
            font-size: 11px;
            margin-top: 5px;
            display: inline-block;
        }

        .empty {
            text-align: center;
            color: #929dac;
            padding: 25px;
        }

        .table-info {
            color: #929dac;
            font-size: 11px;
            margin-top: 15px;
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

            .action-row {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-primary {
                justify-content: center;
            }

            .search-box {
                width: 100%;
            }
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

        <a href="index.php?page=stock" class="active">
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
        <div class="page-title">Riwayat Stok</div>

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

        <div class="breadcrumb">Halaman Utama / Stok / Riwayat Stok</div>

        <div class="welcome">
            <h1>Riwayat Pergerakan Stok</h1>
            <p>Pantau seluruh aktivitas stok masuk dan stok keluar Toko Fadillah Store.</p>
        </div>


        <div class="action-row">

            <p>Kelola dan pantau catatan pergerakan stok produk.</p>

            <a href="index.php?page=stock&action=create" class="btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Catat Stok Masuk / Keluar
            </a>

        </div>


        <?php if (isset($_SESSION['success'])): ?>

            <div class="alert-success">
                <span>
                    <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?>
                </span>

                <button type="button" onclick="this.parentElement.remove()">
                    &times;
                </button>
            </div>

            <?php unset($_SESSION['success']); ?>

        <?php endif; ?>


        <section class="panel">

            <div class="panel-header">

                <div>
                    <h2 class="panel-title">Data Riwayat Stok</h2>
                    <div class="panel-subtitle">
                        Daftar seluruh aktivitas stok masuk dan stok keluar
                    </div>
                </div>

                <input
                    type="text"
                    id="searchStock"
                    class="search-box"
                    placeholder="Cari produk, petugas, atau keterangan..."
                >

            </div>


            <div class="table-wrapper">

                <table id="stockTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Petugas</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($movements)): ?>

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada riwayat pergerakan stok.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $no = 1; ?>

                            <?php foreach ($movements as $row): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= date(
                                            'd/m/Y H:i',
                                            strtotime($row['created_at'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="badge badge-code">
                                            <?= htmlspecialchars($row['product_code']); ?>
                                        </span>

                                        <br>

                                        <span class="product-name">
                                            <?= htmlspecialchars($row['product_name']); ?>
                                        </span>
                                    </td>

                                    <td>

                                        <?php if ($row['movement_type'] === 'IN'): ?>

                                            <span class="badge badge-in">
                                                MASUK (IN)
                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-out">
                                                KELUAR (OUT)
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <?php if ($row['movement_type'] === 'IN'): ?>

                                            <span class="quantity-in">
                                                +<?= htmlspecialchars((string) $row['quantity']); ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="quantity-out">
                                                -<?= htmlspecialchars((string) $row['quantity']); ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['user_name']); ?>
                                    </td>

                                    <td>

                                        <?= htmlspecialchars($row['notes'] ?? '-'); ?>

                                        <?php if (!empty($row['invoice_number'])): ?>

                                            <br>

                                            <span class="reference">
                                                Ref:
                                                <?= htmlspecialchars($row['invoice_number']); ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="table-info">
                Menampilkan riwayat pergerakan stok.
            </div>

        </section>

    </section>

</main>


<script>
    const searchStock = document.getElementById('searchStock');
    const stockRows = document.querySelectorAll('#stockTable tbody tr');

    searchStock.addEventListener('input', function() {

        const keyword = this.value.toLowerCase();

        stockRows.forEach(function(row) {

            const rowText = row.textContent.toLowerCase();

            row.style.display = rowText.includes(keyword) ? '' : 'none';

        });

    });
</script>

</body>
</html>
