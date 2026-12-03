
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

    <title>Riwayat Stok - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: #0f172a;
            color: white;
            padding: 0 6%;
            min-height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            text-decoration: none;
            color: white;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #334155;
            color: white;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-role {
            color: #cbd5e1;
            font-size: 13px;
        }

        .logout-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #b91c1c;
        }

        /* CONTENT */
        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 26px;
            margin: 0 0 8px;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .btn-primary {
            display: inline-block;
            background: #3730a3;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #312e81;
        }

        /* ALERT */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-success button {
            border: none;
            background: transparent;
            color: #166534;
            font-size: 20px;
            cursor: pointer;
        }

        /* TABLE */
        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h3 {
            margin: 0;
            font-size: 17px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #0f172a;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-code {
            background: #e2e8f0;
            color: #334155;
        }

        .badge-in {
            background: #dcfce7;
            color: #166534;
        }

        .badge-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .quantity-in {
            color: #16a34a;
            font-weight: bold;
        }

        .quantity-out {
            color: #dc2626;
            font-weight: bold;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #64748b;
        }

        .product-name {
            display: inline-block;
            margin-top: 5px;
            font-weight: bold;
        }

        .reference {
            color: #64748b;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                padding: 18px 5%;
            }

            .nav-menu {
                order: 3;
                width: 100%;
            }

            .nav-menu a {
                padding: 10px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                align-items: flex-start;
            }

            .nav-menu {
                gap: 3px;
            }

            .nav-menu a {
                font-size: 12px;
                padding: 9px;
            }

            .nav-right {
                margin-left: auto;
            }

            .user-role {
                display: none;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .btn-primary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a href="index.php?page=dashboard" class="brand">
        FADILLAH STORE
    </a>

    <div class="nav-menu">

        <a href="index.php?page=dashboard">
            Dashboard
        </a>

        <a href="index.php?page=categories">
            Kategori
        </a>

        <a href="index.php?page=products">
            Produk
        </a>

        <a href="index.php?page=sales">
            Penjualan
        </a>

        <a href="index.php?page=stock" class="active">
            Stok
        </a>

        <a href="index.php?page=reports">
            Laporan
        </a>

    </div>

    <div class="nav-right">

        <span class="user-role">
            <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
        </span>

        <form method="POST" action="index.php?page=logout">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>"
            >

            <button class="logout-button" type="submit">
                Logout
            </button>

        </form>

    </div>

</nav>

<!-- CONTENT -->
<main class="container">

    <div class="page-header">

        <div>
            <h1>Riwayat Pergerakan Stok</h1>

            <p>
                Pantau seluruh aktivitas stok masuk dan stok keluar.
            </p>
        </div>

        <a href="index.php?page=stock&action=create" class="btn-primary">
            + Catat Stok Masuk / Keluar
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert-success">

            <span>
                <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?>
            </span>

            <button
                type="button"
                onclick="this.parentElement.remove()"
            >
                &times;
            </button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <!-- TABLE -->
    <section class="card">

        <div class="card-header">
            <h3>Data Riwayat Stok</h3>
        </div>

        <div class="table-wrapper">

            <table>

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
                            <td colspan="7" class="empty-state">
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

    </section>

</main>

</body>
</html>
