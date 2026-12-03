
<?php

class Dashboard
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil statistik utama
    public function getStatistics(): array
    {
        $data = [];

        $data['total_products'] = $this->db
            ->query("SELECT COUNT(*) FROM products")
            ->fetchColumn();

        $data['total_categories'] = $this->db
            ->query("SELECT COUNT(*) FROM categories")
            ->fetchColumn();

        $data['total_stock'] = $this->db
            ->query("SELECT COALESCE(SUM(stock), 0) FROM products")
            ->fetchColumn();

        $data['total_sales'] = $this->db
            ->query("SELECT COUNT(*) FROM sales")
            ->fetchColumn();

        $data['today_sales'] = $this->db
            ->query("SELECT COALESCE(SUM(total_amount), 0)
                     FROM sales
                     WHERE DATE(sale_date) = CURDATE()")
            ->fetchColumn();

        $data['today_transactions'] = $this->db
            ->query("SELECT COUNT(*)
                     FROM sales
                     WHERE DATE(sale_date) = CURDATE()")
            ->fetchColumn();

        $data['low_stock_count'] = $this->db
            ->query("SELECT COUNT(*)
                     FROM products
                     WHERE stock <= minimum_stock")
            ->fetchColumn();

        return $data;
    }

    // Mengambil produk dengan stok menipis
    public function getLowStockProducts(): array
    {
        $sql = "SELECT name, stock, minimum_stock
                FROM products
                WHERE stock <= minimum_stock
                ORDER BY stock ASC
                LIMIT 5";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil transaksi terbaru
    public function getLatestSales(): array
    {
        $sql = "SELECT invoice_number, sale_date, total_amount
                FROM sales
                ORDER BY sale_date DESC
                LIMIT 5";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data grafik penjualan
    public function getSalesChartData(string $period): array
    {
        switch ($period) {

            case 'daily':
                $sql = "SELECT
                            DATE_FORMAT(sale_date, '%H:00') AS label,
                            SUM(total_amount) AS total
                        FROM sales
                        WHERE DATE(sale_date) = CURDATE()
                        GROUP BY HOUR(sale_date)
                        ORDER BY HOUR(sale_date)";
                break;

            case 'weekly':
                $sql = "SELECT
                            DATE_FORMAT(sale_date, '%d/%m') AS label,
                            SUM(total_amount) AS total
                        FROM sales
                        WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                          AND sale_date < DATE_ADD(CURDATE(), INTERVAL 1 DAY)
                        GROUP BY DATE(sale_date)
                        ORDER BY DATE(sale_date)";
                break;

            case 'monthly':
                $sql = "SELECT
                            DATE_FORMAT(sale_date, '%d/%m') AS label,
                            SUM(total_amount) AS total
                        FROM sales
                        WHERE YEAR(sale_date) = YEAR(CURDATE())
                          AND MONTH(sale_date) = MONTH(CURDATE())
                        GROUP BY DATE(sale_date)
                        ORDER BY DATE(sale_date)";
                break;

            case 'yearly':
                $sql = "SELECT
                            DATE_FORMAT(sale_date, '%b') AS label,
                            SUM(total_amount) AS total
                        FROM sales
                        WHERE YEAR(sale_date) = YEAR(CURDATE())
                        GROUP BY MONTH(sale_date)
                        ORDER BY MONTH(sale_date)";
                break;

            default:
                return [];
        }

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
