
<?php
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Fadillah Store</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 { margin: 0; }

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

        .back { background: #64748b; }
        .edit { background: #2563eb; }
        .delete { background: #dc2626; }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            font-size: 13px;
        }

        td { font-size: 14px; }

        .action {
            display: flex;
            gap: 7px;
        }

        .action form { margin: 0; }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Produk</h1>
            <p>Manajemen produk Fadillah Store</p>
        </div>

        <div>
            <a href="index.php?page=dashboard" class="button back">
                Kembali
            </a>

            <a href="index.php?page=products&action=create" class="button">
                + Tambah Produk
            </a>
        </div>
    </div>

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
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <div class="card">

        <table>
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

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($product['product_code']) ?>
                            </td>

                            <td>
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

                            <td><?= (int)$product['stock'] ?></td>

                            <td>
                                <div class="action">

                                    <a
                                        class="button edit"
                                        href="index.php?page=products&action=edit&id=<?= (int)$product['id'] ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="index.php?page=products&action=delete&id=<?= (int)$product['id'] ?>"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        <button type="submit" class="button delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align:center">
                            Belum ada data produk.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
