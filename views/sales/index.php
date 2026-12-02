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
    <title>Riwayat Penjualan - Fadillah Store</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 30px; font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 1100px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; }
        .button { display: inline-block; padding: 11px 16px; border-radius: 7px; background: #4f46e5; color: white; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .back { background: #64748b; }
        .detail-btn { background: #0284c7; padding: 8px 12px; }
        .card { background: white; padding: 22px; border-radius: 12px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 750px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-size: 13px; }
        td { font-size: 14px; }
        .badge { padding: 4px 8px; border-radius: 5px; font-size: 12px; font-weight: bold; background: #e0e7ff; color: #3730a3; text-transform: uppercase; }
        .message { padding: 12px; margin-bottom: 15px; border-radius: 7px; background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Transaksi Penjualan</h1>
            <p>Riwayat penjualan Fadillah Store</p>
        </div>
        <div>
            <a href="index.php?page=dashboard" class="button back">Kembali</a>
            <a href="index.php?page=sales&action=create" class="button">+ Transaksi Baru</a>
        </div>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="message"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['errors'])): ?>
        <div class="message error">
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <p style="margin:0;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <div class="card">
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
                            <td><strong><?= htmlspecialchars($sale['invoice_number']) ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($sale['cashier_name']) ?></td>
                            <td><span class="badge"><?= htmlspecialchars($sale['payment_method']) ?></span></td>
                            <td><strong>Rp <?= number_format((float)$sale['total_amount'], 0, ',', '.') ?></strong></td>
                            <td>
                                <a class="button detail-btn" href="index.php?page=sales&action=detail&id=<?= (int)$sale['id'] ?>">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">Belum ada transaksi penjualan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>