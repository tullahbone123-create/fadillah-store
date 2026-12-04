<?php
/**
 * Model Laporan & Rekapitulasi (Agregasi PDO) — FADILLAH STORE
 * Lokasi: app/models/Report.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Report
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Ringkasan dashboard laporan untuk Admin (seluruh angka dari query database nyata).
     */
    public function getDashboardReportSummary(): array
    {
        $todayStart = date('Y-m-d 00:00:00');
        $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $sqlTodaySales = 'SELECT
                            COUNT(s.id) AS today_transactions,
                            COALESCE(SUM(s.total_amount), 0) AS today_revenue
                          FROM sales s
                          WHERE s.status = :status
                            AND s.transaction_date >= :today_start
                            AND s.transaction_date < :tomorrow_start';
        $stmtToday = $this->db->prepare($sqlTodaySales);
        $stmtToday->execute([
            'status'         => 'selesai',
            'today_start'    => $todayStart,
            'tomorrow_start' => $tomorrowStart,
        ]);
        $todayRow = $stmtToday->fetch() ?: [];

        $sqlTodayUnits = 'SELECT
                            COALESCE(SUM(sd.quantity), 0) AS today_units,
                            COALESCE(SUM(sd.cost_price_snapshot * sd.quantity), 0) AS today_cost,
                            COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS today_profit
                          FROM sale_details sd
                          INNER JOIN sales s ON s.id = sd.sale_id
                          WHERE s.status = :status
                            AND s.transaction_date >= :today_start
                            AND s.transaction_date < :tomorrow_start';
        $stmtUnits = $this->db->prepare($sqlTodayUnits);
        $stmtUnits->execute([
            'status'         => 'selesai',
            'today_start'    => $todayStart,
            'tomorrow_start' => $tomorrowStart,
        ]);
        $unitRow = $stmtUnits->fetch() ?: [];

        $sqlAllUnits = 'SELECT COALESCE(SUM(sd.quantity), 0) AS total_units_sold
                        FROM sale_details sd
                        INNER JOIN sales s ON s.id = sd.sale_id
                        WHERE s.status = :status';
        $stmtAllUnits = $this->db->prepare($sqlAllUnits);
        $stmtAllUnits->execute(['status' => 'selesai']);
        $totalUnitsSold = (int) $stmtAllUnits->fetchColumn();

        $sqlTop = 'SELECT
                      COALESCE(p.name, sd.product_name_snapshot) AS product_name,
                      c.name AS category_name,
                      SUM(sd.quantity) AS total_units,
                      SUM(sd.subtotal) AS total_sales
                   FROM sale_details sd
                   INNER JOIN sales s ON s.id = sd.sale_id
                   LEFT JOIN product_variants pv ON pv.id = sd.variant_id
                   LEFT JOIN products p ON p.id = pv.product_id
                   LEFT JOIN categories c ON c.id = p.category_id
                   WHERE s.status = :status
                   GROUP BY p.id, COALESCE(p.name, sd.product_name_snapshot), c.name
                   ORDER BY total_units DESC, total_sales DESC
                   LIMIT 1';
        $stmtTop = $this->db->prepare($sqlTop);
        $stmtTop->execute(['status' => 'selesai']);
        $topProduct = $stmtTop->fetch() ?: null;

        $sqlStock = 'SELECT
                        COUNT(pv.id) AS total_variants,
                        COALESCE(SUM(pv.stock), 0) AS total_stock,
                        COALESCE(SUM(CASE WHEN pv.stock > 0 AND pv.stock <= pv.minimum_stock THEN 1 ELSE 0 END), 0) AS low_only_count,
                        COALESCE(SUM(CASE WHEN pv.stock <= pv.minimum_stock THEN 1 ELSE 0 END), 0) AS low_including_out,
                        COALESCE(SUM(CASE WHEN pv.stock = 0 THEN 1 ELSE 0 END), 0) AS out_of_stock_count,
                        COALESCE(SUM(pv.stock * pv.cost_price), 0) AS inventory_cost_value
                     FROM product_variants pv
                     INNER JOIN products p ON p.id = pv.product_id
                     WHERE p.is_active = 1';
        $stockRow = $this->db->query($sqlStock)->fetch() ?: [];

        return [
            'today_transactions'   => (int) ($todayRow['today_transactions'] ?? 0),
            'today_revenue'        => (float) ($todayRow['today_revenue'] ?? 0),
            'today_units'          => (int) ($unitRow['today_units'] ?? 0),
            'today_cost'           => (float) ($unitRow['today_cost'] ?? 0),
            'today_profit'         => (float) ($unitRow['today_profit'] ?? 0),
            'total_units_sold'     => $totalUnitsSold,
            'top_product'          => $topProduct,
            'total_variants'       => (int) ($stockRow['total_variants'] ?? 0),
            'total_stock'          => (int) ($stockRow['total_stock'] ?? 0),
            'low_stock_only'       => (int) ($stockRow['low_only_count'] ?? 0),
            'low_including_out'    => (int) ($stockRow['low_including_out'] ?? 0),
            'out_of_stock_count'   => (int) ($stockRow['out_of_stock_count'] ?? 0),
            'inventory_cost_value' => (float) ($stockRow['inventory_cost_value'] ?? 0),
        ];
    }

    /**
     * Seri harian omzet vs estimasi keuntungan kotor untuk grafik laporan.
     */
    public function getRevenueAndProfitSeries(string $startDate, string $endDate): array
    {
        $startDt = $startDate . ' 00:00:00';
        $endDtExclusive = date('Y-m-d 00:00:00', strtotime($endDate . ' +1 day'));

        $sql = 'SELECT
                    DATE(s.transaction_date) AS sale_date,
                    COUNT(DISTINCT s.id) AS trx_count,
                    COALESCE(SUM(sd.subtotal), 0) AS total_revenue,
                    COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS gross_profit
                FROM sales s
                INNER JOIN sale_details sd ON sd.sale_id = s.id
                WHERE s.status = :status
                  AND s.transaction_date >= :start_dt
                  AND s.transaction_date < :end_dt
                GROUP BY DATE(s.transaction_date)
                ORDER BY sale_date ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status'   => 'selesai',
            'start_dt' => $startDt,
            'end_dt'   => $endDtExclusive,
        ]);
        $rows = $stmt->fetchAll();

        $byDate = [];
        foreach ($rows as $r) {
            $byDate[$r['sale_date']] = [
                'trx_count'     => (int) $r['trx_count'],
                'total_revenue' => (float) $r['total_revenue'],
                'gross_profit'  => (float) $r['gross_profit'],
            ];
        }

        $points = [];
        $hasData = false;
        $cursor = strtotime($startDate);
        $endTs = strtotime($endDate);

        while ($cursor <= $endTs) {
            $key = date('Y-m-d', $cursor);
            $rev = $byDate[$key]['total_revenue'] ?? 0.0;
            $prof = $byDate[$key]['gross_profit'] ?? 0.0;
            $cnt = $byDate[$key]['trx_count'] ?? 0;

            if ($cnt > 0 || $rev > 0) {
                $hasData = true;
            }

            $points[] = [
                'date'          => $key,
                'label'         => date('d M', $cursor),
                'trx_count'     => $cnt,
                'total_revenue' => $rev,
                'gross_profit'  => $prof,
            ];
            $cursor = strtotime('+1 day', $cursor);
        }

        return [
            'has_data' => $hasData,
            'points'   => $points,
        ];
    }

    /**
     * Laporan penjualan dengan filter periode (rentang inklusif) & kasir, plus ringkasan total.
     */
    public function getSalesReport(array $filters, ?int $page = 1, int $perPage = 15): array
    {
        [$whereSql, $params] = $this->buildSalesWhere($filters);

        $hasCashCols = $this->hasCashColumns();
        $cashSelect = $hasCashCols
            ? 'MAX(COALESCE(s.cash_received, s.total_amount)) AS cash_received, MAX(COALESCE(s.change_amount, 0)) AS change_amount,'
            : 's.total_amount AS cash_received, 0 AS change_amount,';

        // Ringkasan agregasi berdasarkan filter aktif
        $sqlSummary = "SELECT
                          COUNT(DISTINCT s.id) AS total_transactions,
                          COALESCE(SUM(sd.quantity), 0) AS total_units,
                          COALESCE(SUM(sd.subtotal), 0) AS total_revenue,
                          COALESCE(SUM(sd.cost_price_snapshot * sd.quantity), 0) AS total_cost,
                          COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS gross_profit
                       FROM sales s
                       LEFT JOIN sale_details sd ON sd.sale_id = s.id
                       {$whereSql}";
        $stmtSum = $this->db->prepare($sqlSummary);
        $stmtSum->execute($params);
        $sumRow = $stmtSum->fetch() ?: [];

        $totalItems = (int) ($sumRow['total_transactions'] ?? 0);

        $limitSql = '';
        $safePage = 1;
        $totalPages = 1;
        if ($page !== null) {
            $totalPages = max(1, (int) ceil($totalItems / $perPage));
            $safePage = max(1, min($page, $totalPages));
            $offset = ($safePage - 1) * $perPage;
            $limitSql = ' LIMIT :limit_rows OFFSET :offset_rows';
        }

        $sqlData = "SELECT
                        s.id,
                        s.invoice_number,
                        s.user_id,
                        s.transaction_date,
                        s.total_amount,
                        {$cashSelect}
                        s.payment_method,
                        s.status,
                        u.name AS cashier_name,
                        COALESCE(SUM(sd.quantity), 0) AS total_items,
                        COALESCE(SUM(sd.cost_price_snapshot * sd.quantity), 0) AS total_cost,
                        COALESCE(SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity), 0) AS gross_profit
                    FROM sales s
                    INNER JOIN users u ON u.id = s.user_id
                    LEFT JOIN sale_details sd ON sd.sale_id = s.id
                    {$whereSql}
                    GROUP BY s.id, s.invoice_number, s.user_id, s.transaction_date, s.total_amount, s.payment_method, s.status, u.name
                    ORDER BY s.transaction_date DESC, s.id DESC{$limitSql}";

        $stmtData = $this->db->prepare($sqlData);
        foreach ($params as $key => $val) {
            $stmtData->bindValue(':' . $key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        if ($page !== null) {
            $stmtData->bindValue(':limit_rows', $perPage, PDO::PARAM_INT);
            $stmtData->bindValue(':offset_rows', $offset, PDO::PARAM_INT);
        }
        $stmtData->execute();

        return [
            'items'       => $stmtData->fetchAll(),
            'total_items' => $totalItems,
            'total_pages' => $totalPages,
            'page'        => $safePage,
            'summary'     => [
                'total_transactions' => $totalItems,
                'total_units'        => (int) ($sumRow['total_units'] ?? 0),
                'total_revenue'      => (float) ($sumRow['total_revenue'] ?? 0),
                'total_cost'         => (float) ($sumRow['total_cost'] ?? 0),
                'gross_profit'       => (float) ($sumRow['gross_profit'] ?? 0),
            ],
        ];
    }

    /**
     * Laporan produk terlaris berdasarkan jumlah unit terjual.
     */
    public function getTopProductsReport(array $filters): array
    {
        $startDt = $filters['start_date'] . ' 00:00:00';
        $endDtExclusive = date('Y-m-d 00:00:00', strtotime($filters['end_date'] . ' +1 day'));

        $sql = 'SELECT
                    COALESCE(p.id, 0) AS product_id,
                    COALESCE(p.product_code, "-") AS product_code,
                    COALESCE(p.name, sd.product_name_snapshot) AS product_name,
                    COALESCE(c.name, "Lainnya") AS category_name,
                    SUM(sd.quantity) AS total_units,
                    SUM(sd.subtotal) AS total_sales,
                    SUM(sd.cost_price_snapshot * sd.quantity) AS total_cost,
                    SUM((sd.selling_price_snapshot - sd.cost_price_snapshot) * sd.quantity) AS gross_profit
                FROM sale_details sd
                INNER JOIN sales s ON s.id = sd.sale_id
                LEFT JOIN product_variants pv ON pv.id = sd.variant_id
                LEFT JOIN products p ON p.id = pv.product_id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE s.status = :status
                  AND s.transaction_date >= :start_dt
                  AND s.transaction_date < :end_dt
                GROUP BY COALESCE(p.id, 0), COALESCE(p.product_code, "-"), COALESCE(p.name, sd.product_name_snapshot), COALESCE(c.name, "Lainnya")
                ORDER BY total_units DESC, total_sales DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status'   => 'selesai',
            'start_dt' => $startDt,
            'end_dt'   => $endDtExclusive,
        ]);

        $items = $stmt->fetchAll();
        $totalUnits = 0;
        $totalSales = 0.0;
        $totalProfit = 0.0;

        foreach ($items as $row) {
            $totalUnits += (int) $row['total_units'];
            $totalSales += (float) $row['total_sales'];
            $totalProfit += (float) $row['gross_profit'];
        }

        return [
            'items'   => $items,
            'summary' => [
                'product_count' => count($items),
                'total_units'   => $totalUnits,
                'total_sales'   => $totalSales,
                'gross_profit'  => $totalProfit,
            ],
        ];
    }

    /**
     * Laporan persediaan barang per varian beserta valuasi modal dan filter stok.
     */
    public function getStockReport(array $filters): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        $categoryId = (int) ($filters['category_id'] ?? 0);
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $status = (string) ($filters['stock_status'] ?? 'all');
        if ($status === 'available') {
            $where[] = 'pv.stock > pv.minimum_stock';
        } elseif ($status === 'low') {
            $where[] = 'pv.stock > 0 AND pv.stock <= pv.minimum_stock';
        } elseif ($status === 'out') {
            $where[] = 'pv.stock = 0';
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $sql = "SELECT
                    pv.id,
                    pv.sku,
                    pv.color,
                    pv.size,
                    pv.stock,
                    pv.minimum_stock,
                    pv.cost_price,
                    pv.selling_price,
                    (pv.stock * pv.cost_price) AS cost_valuation,
                    (pv.stock * pv.selling_price) AS sell_valuation,
                    p.id AS product_id,
                    p.product_code,
                    p.name AS product_name,
                    c.name AS category_name
                FROM product_variants pv
                INNER JOIN products p ON p.id = pv.product_id
                INNER JOIN categories c ON c.id = p.category_id
                {$whereSql}
                ORDER BY p.name ASC, pv.color ASC, FIELD(pv.size, \"S\",\"M\",\"L\",\"XL\",\"XXL\",\"28\",\"30\",\"32\",\"34\",\"36\",\"38\"), pv.size ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        $totalStock = 0;
        $totalCostVal = 0.0;
        $totalSellVal = 0.0;
        $lowCount = 0;
        $outCount = 0;

        foreach ($items as $item) {
            $st = (int) $item['stock'];
            $min = (int) $item['minimum_stock'];
            $totalStock += $st;
            $totalCostVal += (float) $item['cost_valuation'];
            $totalSellVal += (float) $item['sell_valuation'];
            if ($st === 0) {
                $outCount++;
            } elseif ($st <= $min) {
                $lowCount++;
            }
        }

        return [
            'items'   => $items,
            'summary' => [
                'total_variants'  => count($items),
                'total_stock'     => $totalStock,
                'low_stock_count' => $lowCount,
                'out_stock_count' => $outCount,
                'total_cost_val'  => $totalCostVal,
                'total_sell_val'  => $totalSellVal,
            ],
        ];
    }

    /**
     * Laporan riwayat pergerakan stok berdasarkan tabel stock_movements.
     */
    public function getStockMovementsReport(array $filters, int $page = 1, int $perPage = 20): array
    {
        $startDt = $filters['start_date'] . ' 00:00:00';
        $endDtExclusive = date('Y-m-d 00:00:00', strtotime($filters['end_date'] . ' +1 day'));

        $where = [
            'sm.created_at >= :start_dt',
            'sm.created_at < :end_dt',
        ];
        $params = [
            'start_dt' => $startDt,
            'end_dt'   => $endDtExclusive,
        ];

        $type = (string) ($filters['movement_type'] ?? 'all');
        if (in_array($type, ['IN', 'OUT', 'ADJUSTMENT'], true)) {
            $where[] = 'sm.movement_type = :movement_type';
            $params['movement_type'] = $type;
        }

        $productId = (int) ($filters['product_id'] ?? 0);
        if ($productId > 0) {
            $where[] = 'p.id = :product_id';
            $params['product_id'] = $productId;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $countSql = "SELECT COUNT(*)
                     FROM stock_movements sm
                     INNER JOIN product_variants pv ON pv.id = sm.variant_id
                     INNER JOIN products p ON p.id = pv.product_id
                     {$whereSql}";
        $stmtCount = $this->db->prepare($countSql);
        $stmtCount->execute($params);
        $totalItems = (int) $stmtCount->fetchColumn();

        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $safePage = max(1, min($page, $totalPages));
        $offset = ($safePage - 1) * $perPage;

        $dataSql = "SELECT
                        sm.*,
                        pv.sku,
                        pv.color,
                        pv.size,
                        p.product_code,
                        p.name AS product_name,
                        u.name AS user_name
                    FROM stock_movements sm
                    INNER JOIN product_variants pv ON pv.id = sm.variant_id
                    INNER JOIN products p ON p.id = pv.product_id
                    INNER JOIN users u ON u.id = sm.user_id
                    {$whereSql}
                    ORDER BY sm.created_at DESC, sm.id DESC
                    LIMIT :limit_rows OFFSET :offset_rows";

        $stmtData = $this->db->prepare($dataSql);
        foreach ($params as $key => $val) {
            $stmtData->bindValue(':' . $key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmtData->bindValue(':limit_rows', $perPage, PDO::PARAM_INT);
        $stmtData->bindValue(':offset_rows', $offset, PDO::PARAM_INT);
        $stmtData->execute();

        return [
            'items'       => $stmtData->fetchAll(),
            'total_items' => $totalItems,
            'total_pages' => $totalPages,
            'page'        => $safePage,
        ];
    }

    /**
     * Mengambil daftar seluruh pengguna aktif/pernah mencatat transaksi untuk filter kasir.
     */
    public function getCashierFilterOptions(): array
    {
        $sql = 'SELECT id, name, username, role
                FROM users
                ORDER BY role ASC, name ASC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil daftar produk sederhana untuk filter riwayat pergerakan stok.
     */
    public function getProductFilterOptions(): array
    {
        $sql = 'SELECT id, product_code, name
                FROM products
                ORDER BY name ASC';
        return $this->db->query($sql)->fetchAll();
    }

    private function buildSalesWhere(array $filters): array
    {
        $startDt = $filters['start_date'] . ' 00:00:00';
        $endDtExclusive = date('Y-m-d 00:00:00', strtotime($filters['end_date'] . ' +1 day'));

        $where = [
            's.status = :status',
            's.transaction_date >= :start_dt',
            's.transaction_date < :end_dt',
        ];
        $params = [
            'status'   => 'selesai',
            'start_dt' => $startDt,
            'end_dt'   => $endDtExclusive,
        ];

        $cashierId = (int) ($filters['cashier_id'] ?? 0);
        if ($cashierId > 0) {
            $where[] = 's.user_id = :cashier_id';
            $params['cashier_id'] = $cashierId;
        }

        return ['WHERE ' . implode(' AND ', $where), $params];
    }

    private function hasCashColumns(): bool
    {
        $stmt = $this->db->query("SHOW COLUMNS FROM sales LIKE 'cash_received'");
        return (bool) $stmt->fetch();
    }
}
