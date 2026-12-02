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
    <title>Laporan Penjualan - Fadillah Store</title>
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
        .card { background: white; padding: 22px; border-radius: 12px; margin-bottom: 20px; overflow-x: auto; }
        .filter-form { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-form label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .filter-form input { padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .summary-box { background: white; padding: 18px; border-radius: 12px; border-left: 5px solid #4f46e5; }
        .summary-box p { margin: 0 0 6px 0; font-size: 13px; color: #64748b; }
        .summary-box h2 { margin: 0; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; min-width: 750px; }
        th, td { padding: 13px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; font-size: 13px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Laporan Penjualan</h1>
            <p>Rekapitulasi transaksi Fadillah Store</p>
        </div>
        <div>
            <a href="index.php?page=dashboard" class="button back">Kembali</a>
            <a href="index.php?page=reports&action=stock" class="button switch-tab">Lihat Laporan Stok</a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="index.php" class="filter-form">
            <input type="hidden" name="page" value="reports">
            <input type="hidden" name="action" value="sales">
            <div>
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>" required>
            </div>
            <div>
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>" required>
            </div>
            <div>
                <button type="submit" class="button">Filter Laporan</button>
                <a href="index.php?page=reports&action=export-sales-excel&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>" class="button excel">Ekspor Excel</a>
                <a href="index.php?page=reports&action=print-sales-pdf&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>" target="_blank" class="button pdf">Cetak / PDF</a>
            </div>
        </form>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <p>Total Transaksi (Periode Terpilih)</p>
            <h2><?= (int)$summary['total_transactions'] ?> Transaksi</h2>
        </div>
        <div class="summary-box" style="border-left-color: #059669;">
            <p>Total Pendapatan / Omzet</p>
            <h2>Rp <?= number_format((float)$summary['total_revenue'], 0, ',', '.') ?></h2>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Jumlah Item</th>
                    <th>Total Belanja</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($salesReport)): ?>
                    <?php foreach ($salesReport as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['invoice_number']) ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($row['cashier_name']) ?></td>
                            <td><?= strtoupper(htmlspecialchars($row['payment_method'])) ?></td>
                            <td><?= (int)$row['total_items'] ?> pcs</td>
                            <td><strong>Rp <?= number_format((float)$row['total_amount'], 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">Tidak ada data penjualan pada rentang tanggal ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>