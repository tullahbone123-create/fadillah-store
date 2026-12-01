
<?php
$user = $_SESSION['user'];
$messages = [
    'created' => 'Kategori berhasil ditambahkan.',
    'updated' => 'Kategori berhasil diperbarui.',
    'deleted' => 'Kategori berhasil dihapus.',
    'used' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'
];
?>

<?php
$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori | Fadillah Store</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #252b36;
        }

        .navbar {
            background: #172033;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 13px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        h1 {
            font-size: 24px;
            margin: 0 0 7px;
        }

        .subtitle {
            color: #737b89;
            font-size: 14px;
            margin: 0;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .primary {
            background: #172033;
            color: white;
        }

        .primary:hover { background: #27354e; }

        .secondary {
            background: #e9edf3;
            color: #34415a;
        }

        .danger {
            background: #dc4444;
            color: white;
        }

        .panel {
            background: white;
            border: 1px solid #e8eaf0;
            border-radius: 7px;
            overflow: hidden;
        }

        .panel-header {
            padding: 18px 20px;
            border-bottom: 1px solid #edf0f3;
            font-weight: 600;
            font-size: 15px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            text-align: left;
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f3;
        }

        th {
            color: #737b89;
            background: #fafbfc;
            font-weight: 600;
        }

        td { color: #454d5b; }

        tr:last-child td { border-bottom: none; }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            margin-bottom: 18px;
            background: #edf7ef;
            color: #28643b;
            font-size: 13px;
        }

        .alert.warning {
            background: #fff4e5;
            color: #8a5700;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #858c98;
        }

        .footer {
            text-align: center;
            color: #969da8;
            font-size: 12px;
            padding: 25px;
        }

        @media(max-width: 600px) {
            .navbar { padding: 17px; }
            .nav-links { gap: 10px; }
            .container { padding: 0 14px; }
            .heading { align-items: flex-start; flex-direction: column; }
            th, td { padding: 12px 10px; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">FADILLAH STORE</div>

    <div class="nav-links">
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=categories">Kategori</a>

        <form method="POST" action="index.php?page=logout">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button class="button danger" type="submit">Logout</button>
        </form>
    </div>
</nav>

<main class="container">

    <div class="heading">
        <div>
            <h1>Data Kategori</h1>
            <p class="subtitle">Kelola kategori produk toko.</p>
        </div>

        <a href="index.php?page=category-create" class="button primary">
            + Tambah Kategori
        </a>
    </div>

    <?php if (isset($messages[$status])): ?>
        <div class="alert <?= $status === 'used' ? 'warning' : '' ?>">
            <?= htmlspecialchars($messages[$status], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <div class="panel-header">
            Daftar Kategori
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
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($item['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td><?= (int) $item['total_products'] ?></td>
                            <td>
                                <div class="actions">
                                    <a class="button secondary"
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

                                        <button type="submit" class="button danger">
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

</main>

</body>
</html>
