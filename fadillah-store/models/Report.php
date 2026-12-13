<?php

class Report
{
    private $db;

    public function __construct($db)
    {
        $this->db =$db;
    }

    // Mengambil data laporan penjualan berdasarkan rentang tanggal
    public function getSalesReport($startDate,$endDate)
    {
        $query = "SELECT s.*, u.name AS cashier_name,
                         (SELECT COALESCE(SUM(sd.quantity), 0) FROM sale_details sd WHERE sd.sale_id = s.id) AS total_items
                  FROM sales s
                  INNER JOIN users u ON s.user_id = u.id
                  WHERE DATE(s.sale_date) BETWEEN :start_date AND :end_date
                  ORDER BY s.sale_date DESC, s.id DESC";
        $stmt =$this->db->prepare($query);$stmt->execute([
            ':start_date' => $startDate,
            ':end_date'   => $endDate
        ]);
        return $stmt->fetchAll();
    }

    // Mengambil ringkasan total omzet dan jumlah transaksi pada periode tersebut
    public function getSalesSummary($startDate,$endDate)
    {
        $query = "SELECT COUNT(id) AS total_transactions,
                         COALESCE(SUM(total_amount), 0) AS total_revenue
                  FROM sales
                  WHERE DATE(sale_date) BETWEEN :start_date AND :end_date";
        $stmt =$this->db->prepare($query);$stmt->execute([
            ':start_date' => $startDate,
            ':end_date'   => $endDate
        ]);
        return $stmt->fetch();
    }

    // Mengambil laporan seluruh stok barang beserta kategorinya
    public function getStockReport()
    {
        $query = "SELECT p.*, c.name AS category_name,
                         (p.stock * p.purchase_price) AS asset_value
                  FROM products p
                  INNER JOIN categories c ON p.category_id = c.id
                  ORDER BY p.stock ASC, p.name ASC";
        $stmt =$this->db->prepare($query);$stmt->execute();
        return $stmt->fetchAll();
    }
}