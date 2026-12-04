<?php
/**
 * Skrip Uji Koneksi Database Tahap 2 — FADILLAH STORE
 * Lokasi: database/cek_koneksi.php
 *
 * Jalankan di browser XAMPP:
 * http://localhost/fadillah-store/database/cek_koneksi.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/config/Database.php';

header('Content-Type: text/html; charset=UTF-8');

$expectedTables = [
    'users',
    'categories',
    'products',
    'product_variants',
    'stock_movements',
    'sales',
    'sale_details',
];

$statusOk = false;
$errorMessage = '';
$tableCounts = [];

try {
    $pdo = Database::getConnection();

    foreach ($expectedTables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) AS total FROM `{$table}`");
        $row = $stmt->fetch();
        $tableCounts[$table] = (int) ($row['total'] ?? 0);
    }

    $statusOk = true;
} catch (Throwable $e) {
    $errorMessage = $e->getMessage();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Uji Koneksi Database — <?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #F5F7FA; color: #172033; margin: 0; padding: 32px 16px; }
    .card { max-width: 680px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E5EAF0; border-radius: 8px; padding: 24px; }
    h1 { font-size: 20px; margin: 0 0 8px; color: #101C32; }
    p { font-size: 14px; color: #7A8496; margin: 0 0 20px; }
    .ok { padding: 12px 14px; border-radius: 6px; background: #E9F7F4; color: #117A65; font-size: 14px; font-weight: 600; margin-bottom: 16px; }
    .err { padding: 12px 14px; border-radius: 6px; background: #FDECEC; color: #B93838; font-size: 14px; font-weight: 600; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #E5EAF0; }
    th { color: #7A8496; font-weight: 600; }
    td.num { text-align: right; font-variant-numeric: tabular-nums; font-weight: 600; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Verifikasi Koneksi Database — FADILLAH STORE (Tahap 2)</h1>
    <p>Pengujian koneksi PHP PDO ke MySQL pada XAMPP serta verifikasi 7 tabel inti.</p>

    <?php if ($statusOk): ?>
      <div class="ok">Koneksi PDO ke database <code><?php echo htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8'); ?></code> berhasil.</div>
      <table>
        <thead>
          <tr>
            <th>Nama Tabel</th>
            <th style="text-align:right;">Jumlah Data</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tableCounts as $tableName => $total): ?>
            <tr>
              <td><code><?php echo htmlspecialchars($tableName, ENT_QUOTES, 'UTF-8'); ?></code></td>
              <td class="num"><?php echo $total; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="err"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
