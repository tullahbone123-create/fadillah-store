<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok - Fadillah Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?page=dashboard">FADILLAH STORE</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php?page=dashboard">Dashboard</a>
            <a class="nav-link" href="index.php?page=products">Produk</a>
            <a class="nav-link active" href="index.php?page=stock">Stok</a>
            <a class="nav-link text-danger" href="index.php?page=logout">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Riwayat Pergerakan Stok</h3>
        <a href="index.php?page=stock&action=create" class="btn btn-primary">+ Catat Stok Masuk / Keluar</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movements)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pergerakan stok.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($movements as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($row['product_code']); ?></span>
                                    <?= htmlspecialchars($row['product_name']); ?>
                                </td>
                                <td>
                                    <?php if ($row['movement_type'] === 'IN'): ?>
                                        <span class="badge bg-success">MASUK (IN)</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">KELUAR (OUT)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold">
                                    <?= ($row['movement_type'] === 'IN' ? '+' : '-') . $row['quantity']; ?>
                                </td>
                                <td><?= htmlspecialchars($row['user_name']); ?></td>
                                <td>
                                    <?= htmlspecialchars($row['notes'] ?? '-'); ?>
                                    <?php if (!empty($row['invoice_number'])): ?>
                                        <br><small class="text-muted">Ref: <?= htmlspecialchars($row['invoice_number']); ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>