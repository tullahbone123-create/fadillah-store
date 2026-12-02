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
    <title>Laporan Stok - Fadillah Store</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 30px; font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 1100px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .header h1 { margin: 0; }
        .button { display: inline-block; padding: 10px 15px; border-radius: 7px; background: #4f46e5; color: white; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .back { background: #64748b; }
        .excel { background: #059669; }
        .pdf { background: #dc2626; }
        .switch-tab { background: #0284c7; }
        .card { background: white; padding: 22px; border-radius: 12px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 750px; }
        th, td { padding: 13px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; font-size: 13px; }
        .badge-aman { padding: 4px 8px; border-radius: 5px; font-size: 12px; font-weight: bold; background: #dcfce7; color: #166534; }
        .badge-tipis { padding: 4px 8px; border-radius: 5px; font-size: 12px; font-weight: bold; background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Laporan Persediaan Stok</h1>
            <p>Status stok terkini seluruh produk Fadillah Store</p>
        </div>
        <div>
            <a href="index.php?page=dashboard" class="button back">Kembali</a>
            <a href="index.php?page=reports&action=sales" class="button switch-tab">Laporan Penjualan</a>
            <a href="index.php?page=reports&action=export-stock-excel" class="button excel">Ekspor Excel</a>
            <a href="index.php?page=reports&action=print-stock-pdf" target="_blank" class="button pdf">Cetak / PDF</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($stockReport)): ?>
                    <?php foreach ($stockReport as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['product_code']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td>Rp <?= number_format((float)$row['purchase_price'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format((float)$row['selling_price'], 0, ',', '.') ?></td>
                            <td><strong><?= (int)$row['stock'] ?></strong> (Min: <?= (int)$row['minimum_stock'] ?>)</td>
                            <td>
                                <?php if ($row['stock'] <= $row['minimum_stock']): ?>
                                    <span class="badge-tipis">STOK MENIPIS</span>
                                <?php else: ?>
                                    <span class="badge-aman">AMAN</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>