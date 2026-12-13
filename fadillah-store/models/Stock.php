<?php

class Stock
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Mengambil semua riwayat pergerakan stok beserta nama produk dan petugas
    public function getAllMovements()
    {
        $query = "SELECT sm.*, p.product_code, p.name AS product_name, u.name AS user_name, s.invoice_number
                  FROM stock_movements sm
                  INNER JOIN products p ON sm.product_id = p.id
                  INNER JOIN users u ON sm.user_id = u.id
                  LEFT JOIN sales s ON sm.sale_id = s.id
                  ORDER BY sm.created_at DESC, sm.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Mengambil daftar produk untuk dropdown form
    public function getProducts()
    {
        $query = "SELECT id, product_code, name, stock FROM products ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Mencatat pergerakan stok (IN / OUT) dan update stok produk secara atomik
    public function recordMovement($data)
    {
        try {
            $this->db->beginTransaction();

            // 1. Kunci baris produk untuk mengecek stok terkini secara akurat
            $checkQuery = "SELECT stock FROM products WHERE id = :product_id FOR UPDATE";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(':product_id', $data['product_id'], PDO::PARAM_INT);
            $checkStmt->execute();
            $product = $checkStmt->fetch();

            if (!$product) {
                throw new Exception("Produk tidak ditemukan.");
            }

            // 2. Validasi jika stok keluar melebihi stok yang tersedia
            if ($data['movement_type'] === 'OUT' && $product['stock'] < $data['quantity']) {
                throw new Exception("Stok tidak mencukupi. Sisa stok saat ini: " . $product['stock']);
            }

            // 3. Simpan catatan ke tabel stock_movements
            $insertQuery = "INSERT INTO stock_movements (product_id, user_id, sale_id, movement_type, quantity, notes)
                            VALUES (:product_id, :user_id, NULL, :movement_type, :quantity, :notes)";
            $insertStmt = $this->db->prepare($insertQuery);
            $insertStmt->execute([
                ':product_id'    => $data['product_id'],
                ':user_id'       => $data['user_id'],
                ':movement_type' => $data['movement_type'],
                ':quantity'      => $data['quantity'],
                ':notes'         => $data['notes']
            ]);

            // 4. Tambah atau kurangi jumlah stok di tabel products
            if ($data['movement_type'] === 'IN') {
                $updateQuery = "UPDATE products SET stock = stock + :quantity WHERE id = :product_id";
            } else {
                $updateQuery = "UPDATE products SET stock = stock - :quantity WHERE id = :product_id";
            }

            $updateStmt = $this->db->prepare($updateQuery);
            $updateStmt->execute([
                ':quantity'   => $data['quantity'],
                ':product_id' => $data['product_id']
            ]);

            $this->db->commit();
            return ['status' => true];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}