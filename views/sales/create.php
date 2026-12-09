
<?php
$catalog = $catalog ?? [];
$categories = $categories ?? [];
$oldCart = $oldCart ?? [];
$oldCash = $oldCash ?? '';

$categoryMap = [];
foreach ($categories as $category) {
    $categoryMap[(int) $category['id']] = $category['name'];
}

$initialCart = [];
foreach ($oldCart as $item) {
    $initialCart[(int) $item['variant_id']] =
        ($initialCart[(int) $item['variant_id']] ?? 0) + (int) $item['quantity'];
}
?>

<div class="fs-page-header">
    <div>
        <h1>Transaksi Penjualan</h1>
        <p>Catat pembelian pelanggan dan proses pembayaran tunai.</p>
    </div>
    <a href="<?= e(base_url('sales/history')) ?>" class="fs-btn fs-btn-secondary">
        Riwayat Penjualan
    </a>
</div>

<?php if (empty($catalog)): ?>
    <div class="fs-alert fs-alert-warning">
        Belum ada produk aktif yang dapat dijual. Periksa data produk dan variasinya.
    </div>
<?php else: ?>

<form method="POST" action="<?= e(base_url('sales/store')) ?>" id="sales-form">
    <?= csrf_field() ?>

    <div class="fs-card">
        <div class="fs-card-header">
            <div>
                <h2>Tambah Barang</h2>
                <p>Pilih produk, warna, ukuran, dan jumlah pembelian.</p>
            </div>
        </div>

        <div class="fs-form-grid">
            <div class="fs-form-group">
                <label for="category-filter">Kategori</label>
                <select id="category-filter" class="fs-form-control">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>">
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="fs-form-group">
                <label for="product-filter">Cari produk</label>
                <input type="text" id="product-filter"
                       class="fs-form-control"
                       placeholder="Nama atau kode produk...">
            </div>
        </div>

        <div class="fs-form-group">
            <label for="variant-select">Pilih varian produk</label>
            <select id="variant-select" class="fs-form-control">
                <option value="">-- Pilih produk / warna / ukuran --</option>
                <?php foreach ($catalog as $item): ?>
                    <option
                        value="<?= (int) $item['variant_id'] ?>"
                        data-category="<?= (int) $item['category_id'] ?>"
                        data-search="<?= e(strtolower($item['product_name'] . ' ' . $item['product_code'] . ' ' . $item['sku'] . ' ' . $item['color'] . ' ' . $item['size'])) ?>"
                        data-name="<?= e($item['product_name']) ?>"
                        data-code="<?= e($item['product_code']) ?>"
                        data-color="<?= e($item['color']) ?>"
                        data-size="<?= e($item['size']) ?>"
                        data-price="<?= (float) $item['selling_price'] ?>"
                        data-stock="<?= (int) $item['stock'] ?>"
                    >
                        <?= e($item['product_name']) ?>
                        | <?= e($item['color']) ?>
                        | Ukuran <?= e($item['size']) ?>
                        | Stok <?= (int) $item['stock'] ?>
                        | <?= e(format_rupiah($item['selling_price'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="fs-form-hint" id="variant-info">
                Pilih varian yang ingin dimasukkan ke keranjang.
            </small>
        </div>

        <div class="fs-form-group" style="max-width:180px">
            <label for="add-quantity">Jumlah</label>
            <input type="number" id="add-quantity"
                   class="fs-form-control" value="1" min="1">
        </div>

        <button type="button" class="fs-btn fs-btn-primary" id="add-item">
            + Tambahkan ke Keranjang
        </button>
    </div>

    <div class="fs-card" style="margin-top:20px">
        <div class="fs-card-header">
            <div>
                <h2>Keranjang Belanja</h2>
                <p>Periksa kembali produk dan jumlah pembelian.</p>
            </div>
            <span class="fs-badge" id="item-count">0 item</span>
        </div>

        <div class="fs-table-responsive">
            <table class="fs-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Varian</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <tr id="empty-cart">
                        <td colspan="6" style="text-align:center;padding:30px">
                            Keranjang masih kosong.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="fs-card" style="margin-top:20px">
        <div class="fs-card-header">
            <div>
                <h2>Pembayaran</h2>
                <p>Masukkan uang tunai yang diterima dari pelanggan.</p>
            </div>
        </div>

        <div class="fs-payment-summary">
            <div>
                <span>Total Belanja</span>
                <strong id="grand-total">Rp 0</strong>
            </div>
            <div class="fs-form-group">
                <label for="cash-received">Uang Diterima (Rp)</label>
                <input type="number" name="cash_received"
                       id="cash-received" class="fs-form-control"
                       min="0" step="1" required
                       value="<?= e($oldCash) ?>"
                       placeholder="Contoh: 200000">
            </div>
            <div>
                <span>Kembalian</span>
                <strong id="change-total">Rp 0</strong>
            </div>
        </div>

        <div id="payment-warning" class="fs-alert fs-alert-warning"
             style="display:none;margin-top:15px">
            Uang yang diterima belum mencukupi total belanja.
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px">
            <button type="submit" class="fs-btn fs-btn-primary" id="submit-sale">
                Simpan Transaksi
            </button>
            <a href="<?= e(base_url('sales/history')) ?>"
               class="fs-btn fs-btn-secondary">Batal</a>
        </div>
    </div>
</form>
<?php endif; ?>

<script>
(() => {
    const catalog = <?= json_encode(
        array_map(static function ($item) {
            return [
                'variant_id' => (int) $item['variant_id'],
                'name' => $item['product_name'],
                'code' => $item['product_code'],
                'color' => $item['color'],
                'size' => $item['size'],
                'price' => (float) $item['selling_price'],
                'stock' => (int) $item['stock'],
            ];
        }, $catalog),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const cart = new Map();
    const body = document.getElementById('cart-body');
    if (!body) return;

    const variantSelect = document.getElementById('variant-select');
    const categoryFilter = document.getElementById('category-filter');
    const productFilter = document.getElementById('product-filter');
    const quantityInput = document.getElementById('add-quantity');
    const cashInput = document.getElementById('cash-received');

    const money = value => 'Rp ' + Math.round(value).toLocaleString('id-ID');

    const initialCart = <?= json_encode(
        $initialCart,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    Object.entries(initialCart).forEach(([id, qty]) => {
        const item = catalog.find(p => p.variant_id === Number(id));
        if (item && item.stock > 0) {
            cart.set(item.variant_id, Math.min(Number(qty), item.stock));
        }
    });

    function render() {
        body.innerHTML = '';
        let total = 0;
        let count = 0;

        if (cart.size === 0) {
            body.innerHTML = `
                <tr><td colspan="6" style="text-align:center;padding:30px">
                    Keranjang masih kosong.
                </td></tr>`;
        }

        let index = 0;

        cart.forEach((qty, id) => {
            const item = catalog.find(p => p.variant_id === id);
            if (!item) return;

            const subtotal = item.price * qty;
            total += subtotal;
            count += qty;

            const tr = document.createElement('tr');
            const cells = [
                item.name + ' (' + item.code + ')',
                item.color + ' / ' + item.size,
                money(item.price)
            ];

            cells.forEach(value => {
                const td = document.createElement('td');
                td.textContent = value;
                tr.appendChild(td);
            });

            const qtyCell = document.createElement('td');
            const qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.min = '1';
            qtyInput.max = String(item.stock);
            qtyInput.value = qty;
            qtyInput.className = 'fs-form-control';
            qtyInput.style.maxWidth = '90px';
            qtyInput.addEventListener('change', () => {
                const next = Math.max(1, Math.min(item.stock, Number(qtyInput.value) || 1));
                cart.set(id, next);
                render();
            });
            qtyCell.appendChild(qtyInput);
            tr.appendChild(qtyCell);

            const subtotalCell = document.createElement('td');
            subtotalCell.textContent = money(subtotal);
            tr.appendChild(subtotalCell);

            const actionCell = document.createElement('td');
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'fs-btn fs-btn-danger';
            remove.textContent = 'Hapus';
            remove.addEventListener('click', () => {
                cart.delete(id);
                render();
            });
            actionCell.appendChild(remove);
            tr.appendChild(actionCell);

            const hiddenId = document.createElement('input');
            hiddenId.type = 'hidden';
            hiddenId.name = `items[${index}][variant_id]`;
            hiddenId.value = id;

            const hiddenQty = document.createElement('input');
            hiddenQty.type = 'hidden';
            hiddenQty.name = `items[${index}][quantity]`;
            hiddenQty.value = qty;

            tr.appendChild(hiddenId);
            tr.appendChild(hiddenQty);
            body.appendChild(tr);
            index++;
        });

        document.getElementById('item-count').textContent = count + ' item';
        document.getElementById('grand-total').textContent = money(total);

        const cash = Number(cashInput.value) || 0;
        const difference = cash - total;
        document.getElementById('change-total').textContent =
            money(Math.max(0, difference));

        const warning = document.getElementById('payment-warning');
        warning.style.display = cart.size > 0 && cash < total ? 'block' : 'none';
    }

    function filterVariants() {
        const category = categoryFilter.value;
        const search = productFilter.value.toLowerCase().trim();

        Array.from(variantSelect.options).forEach((option, index) => {
            if (index === 0) return;
            const categoryMatch = !category || option.dataset.category === category;
            const searchMatch = !search || option.dataset.search.includes(search);
            option.hidden = !(categoryMatch && searchMatch);
        });

        if (variantSelect.selectedOptions[0]?.hidden) {
            variantSelect.value = '';
        }
    }

    categoryFilter.addEventListener('change', filterVariants);
    productFilter.addEventListener('input', filterVariants);

    variantSelect.addEventListener('change', () => {
        const option = variantSelect.selectedOptions[0];
        if (!option || !option.value) return;
        document.getElementById('variant-info').textContent =
            `Stok tersedia: ${option.dataset.stock} | Harga: ${money(Number(option.dataset.price))}`;
    });

    document.getElementById('add-item').addEventListener('click', () => {
        const id = Number(variantSelect.value);
        const qty = Number(quantityInput.value);
        const item = catalog.find(p => p.variant_id === id);

        if (!item) {
            alert('Silakan pilih varian produk terlebih dahulu.');
            return;
        }

        if (!Number.isInteger(qty) || qty < 1) {
            alert('Jumlah pembelian minimal 1.');
            return;
        }

        const nextQty = (cart.get(id) || 0) + qty;

        if (nextQty > item.stock) {
            alert(`Stok ${item.name} hanya tersedia ${item.stock}.`);
            return;
        }

        cart.set(id, nextQty);
        variantSelect.value = '';
        quantityInput.value = 1;
        document.getElementById('variant-info').textContent =
            'Pilih varian yang ingin dimasukkan ke keranjang.';
        render();
    });

    cashInput.addEventListener('input', render);

    document.getElementById('sales-form').addEventListener('submit', event => {
        const total = Array.from(cart.entries()).reduce((sum, [id, qty]) => {
            const item = catalog.find(p => p.variant_id === id);
            return sum + (item ? item.price * qty : 0);
        }, 0);

        if (cart.size === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
            return;
        }

        if (!cashInput.value || Number(cashInput.value) < total) {
            event.preventDefault();
            alert('Uang diterima harus sama dengan atau lebih besar dari total belanja.');
        }
    });

    render();
})();
</script>
