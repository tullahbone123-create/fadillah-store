
<?php

if (!isset($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION["user"];

$messages = [
    'created' => 'Kategori berhasil ditambahkan.',
    'updated' => 'Kategori berhasil diperbarui.',
    'deleted' => 'Kategori berhasil dihapus.',
    'used' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'
];

$status = $_GET['status'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kategori - Fadillah Store</title>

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

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .welcome p {
            margin: 0;
            color: #7b8798;
            font-size: 14px;
        }

        /* BUTTON */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .button-primary {
            background: #263d59;
            color: white;
        }

        .button-primary:hover {
            background: #344f70;
        }

        .button-secondary {
            background: #edf2f7;
            color: #405875;
        }

        .button-secondary:hover {
            background: #dfe7f0;
        }

        .button-danger {
            background: #fff0f0;
            color: #b94444;
        }

        .button-danger:hover {
            background: #fbe0e0;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            background: #e5f4eb;
            color: #287447;
            border: 1px solid #d1eadb;
            font-size: 13px;
        }

        .alert.warning {
            background: #fff1df;
            color: #a45b12;
            border-color: #f5dfc2;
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

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th,
        td {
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

        td {
            color: #465366;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .category-name {
            color: #263d59;
            font-weight: bold;
        }

        .product-badge {
            display: inline-block;
            background: #edf2f7;
            color: #526b89;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #929dac;
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: #929dac;
            font-size: 11px;
            padding: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .content {
                padding: 25px 20px;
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

            .welcome h1 {
                font-size: 21px;
            }

            .panel {
                padding: 16px;
            }

            .actions {
                flex-wrap: wrap;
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

        <a href="index.php?page=categories" class="active">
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

    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="index.php?page=logout">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? '', ENT_QUOTES, 'UTF-8') ?>">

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

        <div class="page-title">Data Kategori</div>

        <div class="account">

            <div class="account-avatar">
                <?= strtoupper(substr($user["name"] ?? "U", 0, 1)) ?>
            </div>

            <div>
                <div class="account-name">
                    <?= htmlspecialchars($user["name"] ?? "Pengguna", ENT_QUOTES, "UTF-8") ?>
                </div>

                <div class="account-role">
                    <?= htmlspecialchars($user["role"] ?? "", ENT_QUOTES, "UTF-8") ?>
                </div>
            </div>

        </div>

    </header>


    <section class="content">

        <div class="breadcrumb">
            Halaman Utama / Kategori
        </div>

        <div class="welcome">
            <h1>Data Kategori</h1>
            <p>Kelola dan atur kategori produk Toko Fadillah Store.</p>
        </div>


        <!-- NOTIFIKASI -->
        <?php if (isset($messages[$status])): ?>

            <div class="alert <?= $status === 'used' ? 'warning' : '' ?>">
                <?= htmlspecialchars($messages[$status], ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>


        <!-- DAFTAR KATEGORI -->
        <section class="panel">

            <div class="panel-header">

                <div>
                    <h2 class="panel-title">Daftar Kategori</h2>
                    <div class="panel-subtitle">
                        Informasi seluruh kategori produk yang terdaftar.
                    </div>
                </div>

                <a href="index.php?page=category-create" class="button button-primary">
                    + Tambah Kategori
                </a>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($categories)): ?>

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($categories as $index => $item): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td class="category-name">
                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <span class="product-badge">
                                        <?= (int) $item['total_products'] ?> Produk
                                    </span>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a class="button button-secondary"
                                           href="index.php?page=category-edit&id=<?= (int) $item['id'] ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="index.php?page=category-delete"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            <input type="hidden" name="id"
                                                value="<?= (int) $item['id'] ?>">

                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                                            <button type="submit" class="button button-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <div class="footer">
            FADILLAH STORE &copy; <?= date('Y') ?>
        </div>

    </section>

</main>

</body>
</html>
