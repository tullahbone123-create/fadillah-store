<?php
/**
 * Struk / Detail Transaksi Penjualan Tunai — FADILLAH STORE
 * Lokasi: app/views/sales/show.php
 */

declare(strict_types=1);

$details = $sale['details'] ?? [];
$totalQty = 0;
foreach ($details as $d) {
    $totalQty += (int) $d['quantity'];
}
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4 no-print">
  <div>
    <a href="<?php echo e(base_url('sales/create')); ?>" class="text-decoration-none small text-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Transaksi
    </a>
    <h2 class="h5 fw-bold mt-2 mb-0">Bukti Transaksi Penjualan</h2>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm px-3">
      <i class="bi bi-printer me-1"></i> Cetak Struk
    </button>
    <a href="<?php echo e(base_url('sales/create')); ?>" class="btn fs-btn-accent btn-sm px-3 fw-semibold">
      <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
    </a>
  </div>
</div>

<div class="fs-card fs-receipt-card p-4 mx-auto" style="max-width: 720px;">
  <!-- Header Toko -->
  <div class="d-flex flex-column flex-sm-row justify-content-between gap-3 pb-3 mb-3 border-bottom" style="border-color: #E5EAF0 !important;">
    <div>
      <div class="fw-bold fs-5" style="color: #101C32;"><?php echo e(APP_NAME); ?></div>
      <div class="small text-secondary"><?php echo e(STORE_NAME . ' · ' . STORE_LOCATION); ?></div>
      <div class="small text-secondary">Penjualan Pakaian Laki-Laki</div>
    </div>
    <div class="text-sm-end">
      <div class="small text-secondary">Nomor Invoice</div>
      <div class="font-monospace fw-bold text-dark"><?php echo e($sale['invoice_number']); ?></div>
      <div class="small text-secondary mt-1">
        <?php echo e(format_tanggal_indo((string) $sale['transaction_date'], true)); ?>
      </div>
    </div>
  </div>

  <!-- Info Kasir & Status -->
  <div class="row g-2 small mb-4">
    <div class="col-6 col-sm-4">
      <div class="text-secondary">Kasir</div>
      <div class="fw-semibold text-dark"><?php echo e($sale['cashier_name']); ?></div>
    </div>
    <div class="col-6 col-sm-4">
      <div class="text-secondary">Metode Pembayaran</div>
      <div class="fw-semibold text-dark">Tunai (Lunas)</div>
    </div>
    <div class="col-12 col-sm-4 text-sm-end">
      <div class="text-secondary">Status Transaksi</div>
      <?php if ($sale['status'] === 'selesai'): ?>
        <div class="fw-bold" style="color: #16A085;">Selesai</div>
      <?php else: ?>
        <div class="fw-bold text-danger">Dibatalkan</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Daftar Item Terjual -->
  <div class="table-responsive mb-4">
    <table class="table fs-table mb-0">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Variasi</th>
          <th class="text-end">Harga</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($details as $item): ?>
          <tr>
            <td>
              <div class="fw-semibold text-dark"><?php echo e($item['product_name_snapshot']); ?></div>
              <div class="font-monospace small text-secondary"><?php echo e($item['sku_snapshot']); ?></div>
            </td>
            <td class="small text-nowrap">
              <?php echo e($item['color_snapshot'] . ' · ' . $item['size_snapshot']); ?>
            </td>
            <td class="text-end small tabular-nums text-nowrap">
              <?php echo e(format_rupiah($item['selling_price_snapshot'])); ?>
            </td>
            <td class="text-end small tabular-nums">
              <?php echo (int) $item['quantity']; ?>
            </td>
            <td class="text-end fw-semibold tabular-nums text-nowrap">
              <?php echo e(format_rupiah($item['subtotal'])); ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Ringkasan Pembayaran Tunai -->
  <div class="ms-auto" style="max-width: 320px;">
    <div class="d-flex justify-content-between small py-1">
      <span class="text-secondary">Total Item</span>
      <span class="fw-semibold tabular-nums"><?php echo $totalQty; ?> pcs</span>
    </div>
    <div class="d-flex justify-content-between py-2 border-top border-bottom my-1" style="border-color: #E5EAF0 !important;">
      <span class="fw-bold text-dark">Total Belanja</span>
      <span class="fw-bold fs-5 tabular-nums" style="color: #101C32;">
        <?php echo e(format_rupiah($sale['total_amount'])); ?>
      </span>
    </div>
    <div class="d-flex justify-content-between small py-1">
      <span class="text-secondary">Uang Diterima (Tunai)</span>
      <span class="fw-semibold tabular-nums"><?php echo e(format_rupiah($cashReceived)); ?></span>
    </div>
    <div class="d-flex justify-content-between small py-1">
      <span class="text-secondary">Uang Kembalian</span>
      <span class="fw-bold tabular-nums" style="color: #16A085;"><?php echo e(format_rupiah($changeAmount)); ?></span>
    </div>
  </div>

  <div class="text-center small text-secondary mt-4 pt-3 border-top" style="border-color: #E5EAF0 !important;">
    Terima kasih telah berbelanja di <?php echo e(STORE_NAME); ?>, <?php echo e(STORE_LOCATION); ?>.
  </div>
</div>
