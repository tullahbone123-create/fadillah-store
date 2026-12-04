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
    <title>Transaksi Baru - Fadillah Store</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 30px; font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 950px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .header h1 { margin: 0; }
        .card { background: white; padding: 25px; border-radius: 12px; }
        .button { display: inline-block; padding: 11px 16px; border-radius: 7px; background: #4f46e5; color: white; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .back { background: #64748b; }
        .add-row { background: #059669; margin-bottom: 15px; }
        .remove-row { background: #dc2626; padding: 8px 12px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; font-size: 14px; }
        select, input, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; font-size: 13px; }
        .total-box { text-align: right; font-size: 20px; font-weight: bold; margin: 20px 0; padding: 15px; background: #f8fafc; border-radius: 8px; }
        .error { padding: 12px; margin-bottom: 15px; border-radius: 7px; background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Transaksi Penjualan Baru</h1>
            <p>Input barang yang dibeli pelanggan</p>
        </div>
        <a href="index.php?page=sales" class="button back">Kembali</a>
    </div>

    <?php if (!empty($_SESSION['errors'])): ?>
        <div class="error">
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <p style="margin:0;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="index.php?page=sales&action=store">
            
            <button type="button" class="button add-row" onclick="tambahBaris()">+ Tambah Barang</button>

            <table id="tabel-item">
                <thead>
                    <tr>
                        <th width="45%">Produk</th>
                        <th width="20%">Harga Satuan</th>
                        <th width="15%">Jumlah</th>
                        <th width="15%">Subtotal</th>
                        <th width="5%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="item-list">
                    <tr>
                        <td>
                            <select name="product_id[]" class="product-select" onchange="hitungTotal()" required>
                                <option value="" data-price="0">-- Pilih Produk --</option>
                                <?php foreach ($products as $prod): ?>
                                    <option value="<?= (int)$prod['id'] ?>" data-price="<?= (float)$prod['selling_price'] ?>" data-stock="<?= (int)$prod['stock'] ?>">
                                        [<?= htmlspecialchars($prod['product_code']) ?>] <?= htmlspecialchars($prod['name']) ?> (Stok: <?= (int)$prod['stock'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="harga-text">Rp 0</td>
                        <td>
                            <input type="number" name="quantity[]" class="qty-input" value="1" min="1" oninput="hitungTotal()" required>
                        </td>
                        <td class="subtotal-text">Rp 0</td>
                        <td>
                            <button type="button" class="button remove-row" onclick="hapusBaris(this)">X</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="total-box">
                Total Belanja: <span id="grand-total">Rp 0</span>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran *</label>
                <select name="payment_method" required>
                    <option value="cash">Tunai (Cash)</option>
                    <option value="transfer">Transfer Bank / QRIS</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Catatan Transaksi (Opsional)</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Pelanggan umum / diskon khusus"></textarea>
            </div>

            <button type="submit" class="button">Simpan Transaksi Penjualan</button>
        </form>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let grandTotal = 0;
        const rows = document.querySelectorAll('#item-list tr');

        rows.forEach(row => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.qty-input');
            const hargaText = row.querySelector('.harga-text');
            const subtotalText = row.querySelector('.subtotal-text');

            const selectedOption = select.options[select.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const maxStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            let qty = parseInt(qtyInput.value) || 0;

            if (maxStock > 0 && qty > maxStock) {
                qty = maxStock;
                qtyInput.value = maxStock;
            }

            const subtotal = price * qty;
            hargaText.textContent = formatRupiah(price);
            subtotalText.textContent = formatRupiah(subtotal);
            grandTotal += subtotal;
        });

        document.getElementById('grand-total').textContent = formatRupiah(grandTotal);
    }

    function tambahBaris() {
        const tbody = document.getElementById('item-list');
        const firstRow = tbody.querySelector('tr');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.product-select').selectedIndex = 0;
        newRow.querySelector('.qty-input').value = 1;
        newRow.querySelector('.harga-text').textContent = 'Rp 0';
        newRow.querySelector('.subtotal-text').textContent = 'Rp 0';

        tbody.appendChild(newRow);
    }

    function hapusBaris(btn) {
        const tbody = document.getElementById('item-list');
        if (tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
            hitungTotal();
        }
    }
</script>

</body>
</html>