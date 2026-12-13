
<?php

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['old'], $_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 20px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .button {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back {
            background: #64748b;
        }

        .error-box {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Produk</h1>

        <p>Masukkan informasi produk baru Fadillah Store.</p>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=products&action=store">

            <div class="form-group">
                <label for="product_code">Kode Produk</label>
                <input
                    type="text"
                    id="product_code"
                    name="product_code"
                    maxlength="50"
                    value="<?= htmlspecialchars($old['product_code'] ?? '') ?>"
                    placeholder="Contoh: BJK001"
                    required
                >
            </div>

            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="150"
                    value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                    placeholder="Contoh: Kaos Polos Hitam"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>

                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int)$category['id'] ?>"
                            <?= (string)($old['category_id'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Produk</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Masukkan deskripsi produk"
                ><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="purchase_price">Harga Beli (Rp)</label>
                    <input
                        type="number"
                        id="purchase_price"
                        name="purchase_price"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($old['purchase_price'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="selling_price">Harga Jual (Rp)</label>
                    <input
                        type="number"
                        id="selling_price"
                        name="selling_price"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($old['selling_price'] ?? '') ?>"
                        required
                    >
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="stock">Stok Awal</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        value="<?= htmlspecialchars($old['stock'] ?? '0') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="minimum_stock">Minimum Stok</label>
                    <input
                        type="number"
                        id="minimum_stock"
                        name="minimum_stock"
                        min="0"
                        value="<?= htmlspecialchars($old['minimum_stock'] ?? '5') ?>"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="button">
                Simpan Produk
            </button>

            <a href="index.php?page=products" class="button back">
                Batal
            </a>

        </form>

    </div>

</div>

</body>
</html>
