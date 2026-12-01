<?php
/** @var array $category */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Fadillah Store</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #252b36;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
        }

        .panel {
            background: white;
            border: 1px solid #e8eaf0;
            border-radius: 7px;
            padding: 28px;
        }

        h1 { font-size: 23px; margin: 0 0 8px; }

        .subtitle {
            color: #737b89;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d9dee7;
            border-radius: 5px;
            font: inherit;
            font-size: 14px;
            margin-bottom: 20px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #536783;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .primary { background: #172033; color: white; }
        .secondary { background: #e9edf3; color: #34415a; }

        .alert {
            padding: 12px;
            background: #fff0f0;
            color: #b42318;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .actions { display: flex; gap: 10px; }
    </style>
</head>

<body>

<div class="container">
    <section class="panel">

        <h1>Edit Kategori</h1>
        <p class="subtitle">Perbarui informasi kategori produk.</p>

        <?php if (!empty($error)): ?>
            <div class="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=category-update">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <input type="hidden" name="id"
                   value="<?= (int) $category['id'] ?>">

            <label for="name">Nama Kategori</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                value="<?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="description">Deskripsi</label>
            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            <div class="actions">
                <button type="submit" class="button primary">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=categories" class="button secondary">
                    Kembali
                </a>
            </div>

        </form>

    </section>
</div>

</body>
</html>
