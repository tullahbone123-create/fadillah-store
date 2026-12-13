<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Stok - Fadillah Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pencatatan Stok Masuk / Keluar</h5>
                </div>
                <div class="card-body">

                    <?php if (isset($_SESSION['errors'])): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($_SESSION['errors'] as $error): ?>
                                    <li><?= htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php unset($_SESSION['errors']); ?>
                    <?php endif; ?>

                    <?php $old = $_SESSION['old'] ?? []; unset($_SESSION['old']); ?>

                    <form action="index.php?page=stock&action=store" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Pilih Produk *</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($products as $prod): ?>
                                    <option value="<?= $prod['id']; ?>" <?= (($old['product_id'] ?? '') == $prod['id']) ? 'selected' : ''; ?>>
                                        [<?= htmlspecialchars($prod['product_code']); ?>] <?= htmlspecialchars($prod['name']); ?> (Sisa Stok: <?= $prod['stock']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Pergerakan *</label>
                                <select name="movement_type" class="form-select" required>
                                    <option value="IN" <?= (($old['movement_type'] ?? '') === 'IN') ? 'selected' : ''; ?>>Stok Masuk (IN) - Restock</option>
                                    <option value="OUT" <?= (($old['movement_type'] ?? '') === 'OUT') ? 'selected' : ''; ?>>Stok Keluar (OUT) - Rusak / Hilang / Retur</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Barang *</label>
                                <input type="number" name="quantity" class="form-control" min="1" value="<?= htmlspecialchars($old['quantity'] ?? '1'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan / Keterangan</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Barang datang dari supplier Makassar / Baju cacat jahitan"><?= htmlspecialchars($old['notes'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?page=stock" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Pergerakan Stok</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>