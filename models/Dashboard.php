<?php

require_once __DIR__ . '/../config/database.php';

class Dashboard
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getStatistics()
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

        return $data;
    }

    public function getLowStockProducts()
    {
        $sql = "SELECT name, stock, minimum_stock
                FROM products
                WHERE stock <= minimum_stock
                ORDER BY stock ASC
                LIMIT 5";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestSales()
    {
        $sql = "SELECT invoice_number, sale_date, total_amount
                FROM sales
                ORDER BY id DESC
                LIMIT 5";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}