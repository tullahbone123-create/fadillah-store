
<?php

/**
 * Variabel yang dikirim dari ReportController::printStockPdf()
 *
 * @var array $stockReport
 */

$stockReport = $stockReport ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Stok - Fadillah Store</title>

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

        .status-aman {
            font-weight: bold;
        }

        .status-menipis {
            font-weight: bold;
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

        <?php if (!empty($stockReport)): ?>

            <?php foreach ($stockReport as $index => $row): ?>

                <?php
                    $stock = (int) ($row['stock'] ?? 0);
                    $minimumStock = (int) ($row['minimum_stock'] ?? 0);

                    $status = ($stock <= $minimumStock)
                        ? 'MENIPIS'
                        : 'AMAN';
                ?>

                <tr>
                    <td><?= $index + 1 ?></td>

                    <td>
                        <?= htmlspecialchars($row['product_code'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['name'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['category_name'] ?? '-') ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            (float) ($row['purchase_price'] ?? 0),
                            0,
                            ',',
                            '.'
                        ) ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            (float) ($row['selling_price'] ?? 0),
                            0,
                            ',',
                            '.'
                        ) ?>
                    </td>

                    <td>
                        <?= $stock ?>
                    </td>

                    <td class="<?= $status === 'AMAN' ? 'status-aman' : 'status-menipis' ?>">
                        <?= $status ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8" class="empty">
                    Belum ada data stok produk.
                </td>
            </tr>

        <?php endif; ?>

    </tbody>
</table>

<button class="print-button" onclick="window.print()">
    Cetak Laporan
</button>

</body>
</html>
