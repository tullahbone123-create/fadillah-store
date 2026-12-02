
<?php
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            padding: 12px;
            margin-bottom: 15px;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 6px;
        }

        button, .back {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        button {
            background: #2563eb;
            color: white;
        }

        .back {
            background: #e2e8f0;
            color: #1e293b;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Produk</h2>
    <p>Perbarui informasi produk Fadillah Store.</p>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form
        action="index.php?page=products&action=update&id=<?= (int) $product['id'] ?>"
        method="POST"
    >

        <div class="form-group">
            <label>Kode Produk</label>
            <input
                type="text"
                name="product_code"
                value="<?= htmlspecialchars($product['product_code']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($product['name']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int) $category['id'] ?>"
                        <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Harga Beli</label>
            <input
                type="number"
                name="purchase_price"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($product['purchase_price']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Jual</label>
            <input
                type="number"
                name="selling_price"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($product['selling_price']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Minimum Stok</label>
            <input
                type="number"
                name="minimum_stock"
                min="0"
                value="<?= (int) $product['minimum_stock'] ?>"
                required
            >
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php?page=products" class="back">Kembali</a>

    </form>

</div>

</body>
</html>
