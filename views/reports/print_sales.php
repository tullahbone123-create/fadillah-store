<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Penjualan - Fadillah Store</title>
    <style>
        body { font-family: Arial, sans-serif; color: #000; padding: 20px; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h2, .kop p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #eee; }
        .total { font-weight: bold; background: #f9f9f9; }
    </style>
</head>
<body onload="window.print()">

<div class="kop">
    <h2>FADILLAH STORE</h2>
    <p>Alamat: Lewa-Lewa</p>
    <p><strong>LAPORAN PENJUALAN</strong></p>
    <p>Periode: <?= htmlspecialchars($startDate) ?> s/d <?= htmlspecialchars($endDate) ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>No. Invoice</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Metode</th>
            <th>Total Item</th>
            <th>Total Belanja</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($salesReport as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['invoice_number']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['sale_date'])) ?></td>
                <td><?= htmlspecialchars($row['cashier_name']) ?></td>
                <td><?= strtoupper(htmlspecialchars($row['payment_method'])) ?></td>
                <td><?= (int)$row['total_items'] ?></td>
                <td>Rp <?= number_format((float)$row['total_amount'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td colspan="6" style="text-align:right;">TOTAL PENDAPATAN</td>
            <td>Rp <?= number_format((float)$summary['total_revenue'], 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>

</body>
</html>