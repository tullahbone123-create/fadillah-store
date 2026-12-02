<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Stok - Fadillah Store</title>
    <style>
        body { font-family: Arial, sans-serif; color: #000; padding: 20px; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h2, .kop p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body onload="window.print()">

<div class="kop">
    <h2>FADILLAH STORE</h2>
    <p>Alamat: Lewa-Lewa</p>
    <p><strong>LAPORAN PERSEDIAAN STOK BARANG</strong></p>
    <p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Sisa Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stockReport as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['product_code']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td>Rp <?= number_format((float)$row['purchase_price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format((float)$row['selling_price'], 0, ',', '.') ?></td>
                <td><?= (int)$row['stock'] ?></td>
                <td><?= ($row['stock'] <= $row['minimum_stock']) ? 'MENIPIS' : 'AMAN' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>