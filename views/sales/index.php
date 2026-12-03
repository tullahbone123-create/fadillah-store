
<?php

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user = $_SESSION['user'];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penjualan - Fadillah Store</title>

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
            padding: 0 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 70px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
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
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #334155;
            color: white;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #cbd5e1;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* MAIN CONTENT */
        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 7px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover {
            background: #4338ca;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            overflow-x: auto;
        }

        .card h2 {
            margin: 0 0 20px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            background: #e0e7ff;
            color: #3730a3;
            text-transform: uppercase;
        }

        .detail-btn {
            background: #0284c7;
            padding: 8px 12px;
        }

        .detail-btn:hover {
            background: #0369a1;
        }

        .message {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .nav-menu {
                width: 100%;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }

            .container {
                margin: 25px auto;
                padding: 0 15px;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="brand">
        FADILLAH STORE
    </div>

    <div class="nav-menu">
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=categories">Kategori</a>
        <a href="index.php?page=products">Produk</a>
        <a href="index.php?page=sales" class="active">Penjualan</a>
        <a href="index.php?page=stock">Stok</a>
        <a href="index.php?page=reports">Laporan</a>
    </div>

    <div class="user-info">
        <span>
            <?= htmlspecialchars($user['name'] ?? 'Pengguna') ?>
            (<?= htmlspecialchars($user['role'] ?? '') ?>)
        </span>

        <form action="index.php?page=logout" method="POST" style="margin:0;">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </div>

</nav>

<!-- CONTENT -->
<div class="container">

    <div class="header">

        <div>
            <h1>Transaksi Penjualan</h1>
            <p>Kelola dan lihat riwayat transaksi penjualan Fadillah Store.</p>
        </div>

        <div>
            <a href="index.php?page=sales&action=create" class="button">
                + Transaksi Baru
            </a>
        </div>

    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if (!empty($_SESSION['success'])): ?>

        <div class="message">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->
    <?php if (!empty($_SESSION['errors'])): ?>

        <div class="message error">

            <?php foreach ($_SESSION['errors'] as $error): ?>

                <p style="margin:0 0 5px;">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endforeach; ?>

        </div>

        <?php unset($_SESSION['errors']); ?>

    <?php endif; ?>


    <!-- SALES TABLE -->
    <div class="card">

        <h2>Riwayat Penjualan</h2>

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Total Belanja</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($sales)): ?>

                    <?php foreach ($sales as $index => $sale): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($sale['invoice_number']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($sale['cashier_name']) ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= htmlspecialchars($sale['payment_method']) ?>
                                </span>
                            </td>

                            <td>
                                <strong>
                                    Rp <?= number_format((float)$sale['total_amount'], 0, ',', '.') ?>
                                </strong>
                            </td>

                            <td>
                                <a
                                    class="button detail-btn"
                                    href="index.php?page=sales&action=detail&id=<?= (int)$sale['id'] ?>"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada transaksi penjualan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
