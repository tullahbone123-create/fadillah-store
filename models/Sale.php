<?php
/**
 * Model Penjualan (sales & sale_details) — FADILLAH STORE
 * Lokasi: app/models/Sale.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Sale
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil ringkasan penjualan & estimasi keuntungan kotor hari ini.
     * Pendapatan berasal dari sales.total_amount; keuntungan dihitung dari
     * (selling_price_snapshot - cost_price_snapshot) * quantity pada sale_details.
     */
    public function getTodaySummary(?int $cashierUserId = null): array
    {
        $todayStart = date('Y-m-d 00:00:00');
        $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $params = [
            'status'         => 'selesai',
            'today_start'    => $todayStart,
            'tomorrow_start' => $tomorrowStart,
        ];

        $cashierFilter = '';
        if ($cashierUserId !== null) {
            $cashierFilter = ' AND s.user_id = :user_id';
            $params['user_id'] = $cashierUserId;
        }

        $sqlSales = "SELECT
                        COUNT(s.id) AS total_transactions,
                        COALESCE(SUM(s.total_amount), 0) AS total_revenue
                     FROM sales s
                     WHERE s.status = :status
                       AND s.transaction_date >= :today_start
                       AND s.transaction_date < :tomorrow_start{$cashierFilter}";

        $stmtSales = $this->db->prepare($sqlSales);
        $stmtSales->execute($params);
        $salesRow = $stmtSales->fetch() ?: [];

        $sqlProfit = "SELECT
                        COALESCE(SUM(sd.quantity), 0) AS total_items_sold,
                        COALESCE(SUM(sd.cost_price_snapshot * sd.quantity), 0) AS total_cost,
                        COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS gross_profit
                      FROM sale_details sd
                      INNER JOIN sales s ON s.id = sd.sale_id
                      WHERE s.status = :status
                        AND s.transaction_date >= :today_start
                        AND s.transaction_date < :tomorrow_start{$cashierFilter}";

        $stmtProfit = $this->db->prepare($sqlProfit);
        $stmtProfit->execute($params);
        $profitRow = $stmtProfit->fetch() ?: [];

        return [
            'today_transactions' => (int) ($salesRow['total_transactions'] ?? 0),
            'today_revenue'      => (float) ($salesRow['total_revenue'] ?? 0),
            'today_items_sold'   => (int) ($profitRow['total_items_sold'] ?? 0),
            'today_cost'         => (float) ($profitRow['total_cost'] ?? 0),
            'today_profit'       => (float) ($profitRow['gross_profit'] ?? 0),
        ];
    }

    /**
     * Mengambil ringkasan performa toko N hari terakhir (untuk Admin).
     */
    public function getStorePerformance(int $days = 30): array
    {
        $safeDays = max(1, $days);
        $startDate = date('Y-m-d 00:00:00', strtotime('-' . ($safeDays - 1) . ' days'));

        $sql = 'SELECT
                    COUNT(s.id) AS total_transactions,
                    COALESCE(SUM(s.total_amount), 0) AS total_revenue
                FROM sales s
                WHERE s.status = :status
                  AND s.transaction_date >= :start_date';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status'     => 'selesai',
            'start_date' => $startDate,
        ]);
        $row = $stmt->fetch() ?: [];

        $sqlDetail = 'SELECT
                        COALESCE(SUM(sd.quantity), 0) AS total_items,
                        COALESCE(SUM(sd.cost_price_snapshot * sd.quantity), 0) AS total_cost,
                        COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS gross_profit
                      FROM sale_details sd
                      INNER JOIN sales s ON s.id = sd.sale_id
                      WHERE s.status = :status
                        AND s.transaction_date >= :start_date';

        $stmtDetail = $this->db->prepare($sqlDetail);
        $stmtDetail->execute([
            'status'     => 'selesai',
            'start_date' => $startDate,
        ]);
        $detailRow = $stmtDetail->fetch() ?: [];

        $totalTransactions = (int) ($row['total_transactions'] ?? 0);
        $totalRevenue = (float) ($row['total_revenue'] ?? 0);

        return [
            'total_transactions' => $totalTransactions,
            'total_revenue'      => $totalRevenue,
            'total_items'        => (int) ($detailRow['total_items'] ?? 0),
            'total_cost'         => (float) ($detailRow['total_cost'] ?? 0),
            'gross_profit'       => (float) ($detailRow['gross_profit'] ?? 0),
            'avg_transaction'    => $totalTransactions > 0 ? ($totalRevenue / $totalTransactions) : 0.0,
        ];
    }

    /**
     * Mengambil data penjualan harian selama N hari terakhir untuk grafik penjualan.
     * Tanggal tanpa transaksi tetap diisi nilai 0 agar grafik berurutan.
     */
    public function getDailySalesSeries(int $days = 7): array
    {
        $safeDays = max(1, min(30, $days));
        $startDate = date('Y-m-d 00:00:00', strtotime('-' . ($safeDays - 1) . ' days'));

        $sql = 'SELECT
                    DATE(transaction_date) AS sale_date,
                    COUNT(id) AS trx_count,
                    COALESCE(SUM(total_amount), 0) AS total_revenue
                FROM sales
                WHERE status = :status
                  AND transaction_date >= :start_date
                GROUP BY DATE(transaction_date)
                ORDER BY sale_date ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status'     => 'selesai',
            'start_date' => $startDate,
        ]);
        $rows = $stmt->fetchAll();

        $byDate = [];
        foreach ($rows as $row) {
            $byDate[$row['sale_date']] = [
                'trx_count'     => (int) $row['trx_count'],
                'total_revenue' => (float) $row['total_revenue'],
            ];
        }

        $series = [];
        $hasAnyTransaction = false;

        for ($i = $safeDays - 1; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $label = date('d M', strtotime($dateKey));
            $revenue = $byDate[$dateKey]['total_revenue'] ?? 0.0;
            $count = $byDate[$dateKey]['trx_count'] ?? 0;

            if ($count > 0 || $revenue > 0) {
                $hasAnyTransaction = true;
            }

            $series[] = [
                'date'          => $dateKey,
                'label'         => $label,
                'trx_count'     => $count,
                'total_revenue' => $revenue,
            ];
        }

        return [
            'has_data' => $hasAnyTransaction,
            'points'   => $series,
        ];
    }

    /**
     * Mengambil daftar transaksi terbaru (seluruh toko untuk Admin, atau milik kasir tertentu).
     */
    public function getRecentTransactions(int $limit = 6, ?int $cashierUserId = null): array
    {
        $whereUser = $cashierUserId !== null ? ' WHERE s.user_id = :user_id' : '';

        $sql = "SELECT
                    s.id,
                    s.invoice_number,
                    s.transaction_date,
                    s.total_amount,
                    s.payment_method,
                    s.payment_status,
                    s.status,
                    u.name AS cashier_name,
                    COALESCE(SUM(sd.quantity), 0) AS total_qty
                FROM sales s
                INNER JOIN users u ON u.id = s.user_id
                LEFT JOIN sale_details sd ON sd.sale_id = s.id
                {$whereUser}
                GROUP BY s.id, s.invoice_number, s.transaction_date, s.total_amount, s.payment_method, s.payment_status, s.status, u.name
                ORDER BY s.transaction_date DESC, s.id DESC
                LIMIT :limit_rows";

        $stmt = $this->db->prepare($sql);
        if ($cashierUserId !== null) {
            $stmt->bindValue(':user_id', $cashierUserId, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil daftar produk paling laris terjual (berdasarkan snapshot sale_details).
     */
    public function getTopSellingProducts(int $limit = 5): array
    {
        $sql = 'SELECT
                    sd.sku_snapshot,
                    sd.product_name_snapshot,
                    sd.color_snapshot,
                    sd.size_snapshot,
                    SUM(sd.quantity) AS total_sold,
                    SUM(sd.subtotal) AS total_revenue
                FROM sale_details sd
                INNER JOIN sales s ON s.id = sd.sale_id
                WHERE s.status = :status
                GROUP BY sd.variant_id, sd.sku_snapshot, sd.product_name_snapshot, sd.color_snapshot, sd.size_snapshot
                ORDER BY total_sold DESC, total_revenue DESC
                LIMIT :limit_rows';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', 'selesai', PDO::PARAM_STR);
        $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil katalog produk aktif dan seluruh variasinya untuk halaman Kasir (POS).
     * Sengaja TIDAK mengembalikan cost_price agar harga modal tidak terekspos ke browser kasir.
     */
    public function getSellableCatalog(): array
    {
        $sql = 'SELECT
                    pv.id AS variant_id,
                    pv.product_id,
                    pv.sku,
                    pv.color,
                    pv.size,
                    pv.selling_price,
                    pv.stock,
                    pv.minimum_stock,
                    p.product_code,
                    p.name AS product_name,
                    p.clothing_type,
                    c.id AS category_id,
                    c.name AS category_name
                FROM product_variants pv
                INNER JOIN products p ON p.id = pv.product_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = :active
                ORDER BY p.name ASC,
                         pv.color ASC,
                         FIELD(pv.size, "S","M","L","XL","XXL","28","30","32","34","36","38"),
                         pv.size ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['active' => 1]);
        $rows = $stmt->fetchAll();

        $catalog = [];
        foreach ($rows as $row) {
            $catalog[] = [
                'variant_id'    => (int) $row['variant_id'],
                'product_id'    => (int) $row['product_id'],
                'product_code'  => (string) $row['product_code'],
                'product_name'  => (string) $row['product_name'],
                'clothing_type' => (string) $row['clothing_type'],
                'category_id'   => (int) $row['category_id'],
                'category_name' => (string) $row['category_name'],
                'sku'           => (string) $row['sku'],
                'color'         => (string) $row['color'],
                'size'          => (string) $row['size'],
                'selling_price' => (float) $row['selling_price'],
                'stock'         => (int) $row['stock'],
                'minimum_stock' => (int) $row['minimum_stock'],
            ];
        }

        return $catalog;
    }

    /**
     * Memproses transaksi penjualan tunai secara atomik (PDO Transaction + SELECT ... FOR UPDATE):
     * 1. Mengunci baris stok setiap variasi yang dibeli.
     * 2. Memvalidasi produk aktif dan ketersediaan stok (anti-negatif).
     * 3. Menghitung ulang total belanja dari harga server (selling_price).
     * 4. Memvalidasi uang diterima >= total belanja.
     * 5. Menyimpan header sales, snapshot sale_details, mengurangi stok, dan mencatat stock_movements.
     */
    public function createCashSale(int $userId, array $requestedItems, float $cashReceived): array
    {
        if (empty($requestedItems)) {
            throw new InvalidArgumentException('Keranjang penjualan tidak boleh kosong.');
        }

        // Gabungkan kuantitas jika ada variant_id duplikat dan urutkan ID untuk mencegah deadlock
        $normalizedQty = [];
        foreach ($requestedItems as $item) {
            $variantId = (int) ($item['variant_id'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);
            if ($variantId <= 0 || $qty <= 0) {
                throw new InvalidArgumentException('Item keranjang tidak valid. Pastikan jumlah barang minimal 1.');
            }
            $normalizedQty[$variantId] = ($normalizedQty[$variantId] ?? 0) + $qty;
        }
        ksort($normalizedQty);

        $hasCashCols = $this->hasCashColumns();

        $this->db->beginTransaction();
        try {
            $stmtLock = $this->db->prepare(
                'SELECT
                    pv.id,
                    pv.product_id,
                    pv.sku,
                    pv.color,
                    pv.size,
                    pv.cost_price,
                    pv.selling_price,
                    pv.stock,
                    p.name AS product_name,
                    p.is_active
                 FROM product_variants pv
                 INNER JOIN products p ON p.id = pv.product_id
                 WHERE pv.id = :id
                 FOR UPDATE'
            );

            $verifiedItems = [];
            $totalAmount = 0.0;

            foreach ($normalizedQty as $variantId => $qty) {
                $stmtLock->execute(['id' => $variantId]);
                $variant = $stmtLock->fetch();

                if (!$variant) {
                    throw new RuntimeException('Salah satu variasi produk tidak ditemukan di database.');
                }

                if ((int) $variant['is_active'] !== 1) {
                    throw new RuntimeException('Produk "' . $variant['product_name'] . '" berstatus nonaktif dan tidak dapat dijual.');
                }

                $stockBefore = (int) $variant['stock'];
                if ($stockBefore < $qty) {
                    throw new InvalidArgumentException(
                        'Stok untuk ' . $variant['product_name'] . ' (' . $variant['color'] . ' · ' . $variant['size'] . ' / ' . $variant['sku'] . ') tidak mencukupi. Tersedia: ' . $stockBefore . ' pcs, diminta: ' . $qty . ' pcs.'
                    );
                }

                $unitCost = (float) $variant['cost_price'];
                $unitSell = (float) $variant['selling_price'];
                $subtotal = round($unitSell * $qty, 2);
                $totalAmount = round($totalAmount + $subtotal, 2);

                $verifiedItems[] = [
                    'variant_id'            => (int) $variant['id'],
                    'product_name_snapshot' => (string) $variant['product_name'],
                    'sku_snapshot'          => (string) $variant['sku'],
                    'color_snapshot'        => (string) $variant['color'],
                    'size_snapshot'         => (string) $variant['size'],
                    'cost_price_snapshot'   => $unitCost,
                    'selling_price_snapshot'=> $unitSell,
                    'quantity'              => $qty,
                    'subtotal'              => $subtotal,
                    'stock_before'          => $stockBefore,
                    'stock_after'           => $stockBefore - $qty,
                ];
            }

            if ($totalAmount <= 0) {
                throw new InvalidArgumentException('Total transaksi tidak valid.');
            }

            $cashRounded = round($cashReceived, 2);
            if ($cashRounded < $totalAmount) {
                throw new InvalidArgumentException(
                    'Uang diterima (' . format_rupiah($cashRounded) . ') tidak boleh kurang dari total belanja (' . format_rupiah($totalAmount) . ').'
                );
            }

            $changeAmount = round($cashRounded - $totalAmount, 2);
            $transactionDate = date('Y-m-d H:i:s');
            $invoiceNumber = $this->generateInvoiceNumber();

            if ($hasCashCols) {
                $sqlSale = 'INSERT INTO sales (invoice_number, user_id, transaction_date, total_amount, cash_received, change_amount, payment_method, payment_status, status)
                            VALUES (:invoice_number, :user_id, :transaction_date, :total_amount, :cash_received, :change_amount, :payment_method, :payment_status, :status)';
                $stmtSale = $this->db->prepare($sqlSale);
                $stmtSale->execute([
                    'invoice_number'   => $invoiceNumber,
                    'user_id'          => $userId,
                    'transaction_date' => $transactionDate,
                    'total_amount'     => $totalAmount,
                    'cash_received'    => $cashRounded,
                    'change_amount'    => $changeAmount,
                    'payment_method'   => 'tunai',
                    'payment_status'   => 'lunas',
                    'status'           => 'selesai',
                ]);
            } else {
                $sqlSale = 'INSERT INTO sales (invoice_number, user_id, transaction_date, total_amount, payment_method, payment_status, status)
                            VALUES (:invoice_number, :user_id, :transaction_date, :total_amount, :payment_method, :payment_status, :status)';
                $stmtSale = $this->db->prepare($sqlSale);
                $stmtSale->execute([
                    'invoice_number'   => $invoiceNumber,
                    'user_id'          => $userId,
                    'transaction_date' => $transactionDate,
                    'total_amount'     => $totalAmount,
                    'payment_method'   => 'tunai',
                    'payment_status'   => 'lunas',
                    'status'           => 'selesai',
                ]);
            }

            $saleId = (int) $this->db->lastInsertId();

            $stmtDetail = $this->db->prepare(
                'INSERT INTO sale_details (
                    sale_id, variant_id, product_name_snapshot, sku_snapshot,
                    color_snapshot, size_snapshot, cost_price_snapshot,
                    selling_price_snapshot, quantity, subtotal
                 ) VALUES (
                    :sale_id, :variant_id, :product_name_snapshot, :sku_snapshot,
                    :color_snapshot, :size_snapshot, :cost_price_snapshot,
                    :selling_price_snapshot, :quantity, :subtotal
                 )'
            );

            $stmtUpdateStock = $this->db->prepare(
                'UPDATE product_variants SET stock = :stock_after WHERE id = :id'
            );

            $stmtMovement = $this->db->prepare(
                'INSERT INTO stock_movements (
                    movement_code, variant_id, user_id, movement_type,
                    quantity, stock_before, stock_after, notes
                 ) VALUES (
                    :movement_code, :variant_id, :user_id, :movement_type,
                    :quantity, :stock_before, :stock_after, :notes
                 )'
            );

            foreach ($verifiedItems as $idx => $vItem) {
                $stmtDetail->execute([
                    'sale_id'               => $saleId,
                    'variant_id'            => $vItem['variant_id'],
                    'product_name_snapshot' => $vItem['product_name_snapshot'],
                    'sku_snapshot'          => $vItem['sku_snapshot'],
                    'color_snapshot'        => $vItem['color_snapshot'],
                    'size_snapshot'         => $vItem['size_snapshot'],
                    'cost_price_snapshot'   => $vItem['cost_price_snapshot'],
                    'selling_price_snapshot'=> $vItem['selling_price_snapshot'],
                    'quantity'              => $vItem['quantity'],
                    'subtotal'              => $vItem['subtotal'],
                ]);

                $stmtUpdateStock->execute([
                    'stock_after' => $vItem['stock_after'],
                    'id'          => $vItem['variant_id'],
                ]);

                $movementCode = 'STK-' . date('YmdHis') . '-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . strtoupper(bin2hex(random_bytes(2)));
                $stmtMovement->execute([
                    'movement_code' => $movementCode,
                    'variant_id'    => $vItem['variant_id'],
                    'user_id'       => $userId,
                    'movement_type' => 'OUT',
                    'quantity'      => -$vItem['quantity'],
                    'stock_before'  => $vItem['stock_before'],
                    'stock_after'   => $vItem['stock_after'],
                    'notes'         => 'Penjualan tunai ' . $invoiceNumber,
                ]);
            }

            $this->db->commit();

            return [
                'sale_id'          => $saleId,
                'invoice_number'   => $invoiceNumber,
                'transaction_date' => $transactionDate,
                'total_amount'     => $totalAmount,
                'cash_received'    => $cashRounded,
                'change_amount'    => $changeAmount,
                'item_count'       => count($verifiedItems),
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Mengambil detail transaksi penjualan lengkap beserta daftar item untuk halaman struk.
     */
    public function findWithDetails(int $saleId): ?array
    {
        $sqlSale = 'SELECT s.*, u.name AS cashier_name, u.username AS cashier_username
                    FROM sales s
                    INNER JOIN users u ON u.id = s.user_id
                    WHERE s.id = :id
                    LIMIT 1';
        $stmtSale = $this->db->prepare($sqlSale);
        $stmtSale->execute(['id' => $saleId]);
        $sale = $stmtSale->fetch();

        if (!$sale) {
            return null;
        }

        $sqlDetails = 'SELECT *
                       FROM sale_details
                       WHERE sale_id = :sale_id
                       ORDER BY id ASC';
        $stmtDetails = $this->db->prepare($sqlDetails);
        $stmtDetails->execute(['sale_id' => $saleId]);
        $sale['details'] = $stmtDetails->fetchAll();

        return $sale;
    }

    private function hasCashColumns(): bool
    {
        $stmt = $this->db->query("SHOW COLUMNS FROM sales LIKE 'cash_received'");
        return (bool) $stmt->fetch();
    }

    private function generateInvoiceNumber(): string
    {
        $datePrefix = 'INV-' . date('Ymd') . '-';
        $stmtCount = $this->db->prepare('SELECT COUNT(*) FROM sales WHERE invoice_number LIKE :prefix');
        $stmtCount->execute(['prefix' => $datePrefix . '%']);
        $seq = (int) $stmtCount->fetchColumn() + 1;

        $stmtExists = $this->db->prepare('SELECT id FROM sales WHERE invoice_number = :inv LIMIT 1');
        do {
            $candidate = $datePrefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $stmtExists->execute(['inv' => $candidate]);
            if (!$stmtExists->fetch()) {
                return $candidate;
            }
            $seq++;
        } while ($seq < 99999);

        return $datePrefix . strtoupper(bin2hex(random_bytes(3)));
    }
}
