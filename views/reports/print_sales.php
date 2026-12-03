
<?php

/**
 * Variabel yang dikirim dari ReportController::printSalesPdf()
 *
 * @var string $startDate
 * @var string $endDate
 * @var array $salesReport
 * @var array $summary
 */

$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');
$salesReport = $salesReport ?? [];
$summary = $summary ?? [];

$totalRevenue = (float) ($summary['total_revenue'] ?? 0);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Penjualan - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #000;
            padding: 20px;
            background: #fff;
        }

        .kop {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .kop h2,
        .kop p {
            margin: 4px 0;
        }

        .kop h2 {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .kop p {
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .total {
            font-weight: bold;
            background: #f9f9f9;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            border: none;
            background: #17243a;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="kop">
    <h2>FADILLAH STORE</h2>
    <p>Alamat: Lewa-Lewa</p>
    <p><strong>LAPORAN PENJUALAN</strong></p>
    <p>
        Periode:
        <?= htmlspecialchars($startDate) ?>
        s/d
        <?= htmlspecialchars($endDate) ?>
    </p>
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

        <?php if (!empty($salesReport)): ?>

            <?php foreach ($salesReport as $index => $row): ?>

                <tr>
                    <td><?= $index + 1 ?></td>

                    <td>
                        <?= htmlspecialchars($row['invoice_number'] ?? '-') ?>
                    </td>

                    <td>
                        <?= !empty($row['sale_date'])
                            ? date('d/m/Y H:i', strtotime($row['sale_date']))
                            : '-' ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['cashier_name'] ?? '-') ?>
                    </td>

                    <td>
                        <?= strtoupper(htmlspecialchars($row['payment_method'] ?? '-')) ?>
                    </td>

                    <td>
                        <?= (int) ($row['total_items'] ?? 0) ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            (float) ($row['total_amount'] ?? 0),
                            0,
                            ',',
                            '.'
                        ) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7" class="empty">
                    Tidak ada transaksi pada periode ini.
                </td>
            </tr>

        <?php endif; ?>

        <tr class="total">
            <td colspan="6" style="text-align:right;">
                TOTAL PENDAPATAN
            </td>

            <td>
                Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
            </td>
        </tr>

    </tbody>
</table>

<button class="print-button" onclick="window.print()">
    Cetak Laporan
</button>

</body>
</html>
