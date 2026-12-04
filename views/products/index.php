
<?php

if (!isset($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION["user"];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Produk - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        .brand-icon svg {
            width: 22px;
            height: 22px;
        }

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

        .nav-menu a.active {
            font-weight: bold;
        }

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

        .logout-link:hover {
            background: #293a52;
        }

        .logout-link svg {
            width: 19px;
            height: 19px;
        }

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

        .account-name {
            font-size: 13px;
            font-weight: bold;
        }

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

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .page-heading p {
            margin: 0;
            color: #7b8798;
            font-size: 14px;
        }

        /* BUTTONS */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: 0.2s;
            font-family: Arial, sans-serif;
        }

        .button-primary {
            background: #263d59;
            color: white;
        }

        .button-primary:hover {
            background: #344f70;
        }

        .button-edit {
            background: #edf2f7;
            color: #365574;
        }

        .button-edit:hover {
            background: #dce6f0;
        }

        .button-delete {
            background: #fcecec;
            color: #b33b3b;
        }

        .button-delete:hover {
            background: #f8dada;
        }

        /* NOTIFICATION */
        .message {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            background: #e5f4eb;
            color: #287447;
            font-size: 13px;
        }

        .error {
            background: #feecec;
            color: #a83232;
        }

        .error p {
            margin: 4px 0;
        }

        /* PRODUCT PANEL */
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
            border: 1px solid #dfe5ec;
            border-radius: 6px;
            font-size: 12px;
            outline: none;
        }

        .search-box:focus {
            border-color: #526f91;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 14px 12px;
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

        td {
            color: #465366;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .product-code {
            color: #526b89;
            font-weight: bold;
        }

        .product-name {
            color: #263d59;
            font-weight: bold;
        }

        .stock-badge {
            display: inline-block;
            background: #e5f4eb;
            color: #287447;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .stock-low {
            background: #fff1df;
            color: #a45b12;
        }

        .stock-empty {
            background: #feecec;
            color: #a83232;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .action form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #929dac;
            padding: 35px 15px;
        }

        .empty svg {
            width: 35px;
            height: 35px;
            color: #aab5c3;
            margin-bottom: 10px;
        }

        .empty-text {
            font-size: 13px;
        }

        .no-result {
            display: none;
        }

        @media (max-width: 1100px) {
            .content {
                padding: 25px 20px;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 16px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-title {
                padding-top: 17px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 60px;
                padding: 0 18px;
            }

            .content {
                padding: 22px 15px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .panel {
                padding: 16px;
            }

            .search-box {
                width: 100%;
            }

            .panel-header {
                align-items: stretch;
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

        <a href="index.php?page=products" class="active">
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

    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="index.php?page=logout">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES, "UTF-8") ?>"
            >

            <button
                type="submit"
                class="logout-link"
                style="width:100%; border:0; background:transparent; cursor:pointer; text-align:left;"
            >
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
        <div class="page-title">Data Produk</div>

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

        <div class="breadcrumb">
            Halaman Utama / Data Produk
        </div>

        <div class="page-heading">
            <div>
                <h1>Data Produk</h1>
                <p>Kelola daftar produk yang tersedia di Fadillah Store.</p>
            </div>

            <a href="index.php?page=products&action=create" class="button button-primary">
                + Tambah Produk
            </a>
        </div>


        <!-- NOTIFIKASI -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="message">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>

            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>


        <?php if (!empty($_SESSION['errors'])): ?>
            <div class="message error">
                <?php foreach ($_SESSION['errors'] as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>

                <?php unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>


        <!-- TABEL PRODUK -->
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Daftar Produk</h2>
                    <div class="panel-subtitle">
                        Informasi kode, kategori, harga, dan stok produk
                    </div>
                </div>

                <input
                    type="text"
                    id="searchProduct"
                    class="search-box"
                    placeholder="Cari nama atau kode produk..."
                >
            </div>


            <div class="table-wrapper">

                <table id="productTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        <?php if (!empty($products)): ?>

                            <?php foreach ($products as $index => $product): ?>

                                <?php
                                    $stock = (int)$product['stock'];
                                    $minimumStock = (int)($product['minimum_stock'] ?? 0);

                                    if ($stock <= 0) {
                                        $stockClass = 'stock-empty';
                                    } elseif ($stock <= $minimumStock) {
                                        $stockClass = 'stock-low';
                                    } else {
                                        $stockClass = '';
                                    }
                                ?>

                                <tr class="product-row">

                                    <td><?= $index + 1 ?></td>

                                    <td class="product-code">
                                        <?= htmlspecialchars($product['product_code']) ?>
                                    </td>

                                    <td class="product-name">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product['category_name']) ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format((float)$product['purchase_price'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format((float)$product['selling_price'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <span class="stock-badge <?= $stockClass ?>">
                                            <?= $stock ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action">

                                            <a
                                                class="button button-edit"
                                                href="index.php?page=products&action=edit&id=<?= (int)$product['id'] ?>"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="index.php?page=products&action=delete&id=<?= (int)$product['id'] ?>"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                            >
                                                <button
                                                    type="submit"
                                                    class="button button-delete"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="empty">
                                    <div class="empty-text">
                                        Belum ada data produk.
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                        <tr id="noSearchResult" class="no-result">
                            <td colspan="8" class="empty">
                                Produk yang dicari tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </section>

</main>


<script>
    // Pencarian produk berdasarkan kode atau nama
    const searchInput = document.getElementById('searchProduct');
    const productRows = document.querySelectorAll('.product-row');
    const noResult = document.getElementById('noSearchResult');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        productRows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();
            const match = rowText.includes(keyword);

            row.style.display = match ? '' : 'none';

            if (match) {
                visibleCount++;
            }
        });

        noResult.style.display =
            visibleCount === 0 && productRows.length > 0 ? 'table-row' : 'none';
    });
</script>

</body>
</html>
