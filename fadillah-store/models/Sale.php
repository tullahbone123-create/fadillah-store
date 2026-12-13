<?php

class Sale
{
    private $db;

    public function __construct($db)
    {
        $this->db =$db;
    }

    // Mengambil semua riwayat transaksi penjualan beserta nama kasir
    public function getAll()
    {
        $query = "SELECT s.*, u.name AS cashier_name 
                  FROM sales s 
                  INNER JOIN users u ON s.user_id = u.id 
                  ORDER BY s.sale_date DESC, s.id DESC";
        $stmt =$this->db->prepare($query);$stmt->execute();
        return $stmt->fetchAll();
    }

    // Mengambil data header satu transaksi berdasarkan ID
    public function getById($id)
    {
        $query = "SELECT s.*, u.name AS cashier_name 
                  FROM sales s 
                  INNER JOIN users u ON s.user_id = u.id 
                  WHERE s.id = :id LIMIT 1";
        $stmt =$this->db->prepare($query);$stmt->bindParam(':id', $id, PDO::PARAM_INT);$stmt->execute();
        return $stmt->fetch();
    }

    // Mengambil rincian produk pada satu transaksi penjualan
    public function getDetailsBySaleId($saleId)
    {
        $query = "SELECT sd.*, p.product_code, p.name AS product_name 
                  FROM sale_details sd 
                  INNER JOIN products p ON sd.product_id = p.id 
                  WHERE sd.sale_id = :sale_id 
                  ORDER BY sd.id ASC";
        $stmt =$this->db->prepare($query);$stmt->bindParam(':sale_id', $saleId, PDO::PARAM_INT);$stmt->execute();
        return $stmt->fetchAll();
    }

    // Mengambil daftar produk yang tersedia (stok > 0) untuk form kasir
    public function getAvailableProducts()
    {
        $query = "SELECT id, product_code, name, selling_price, stock 
                  FROM products 
                  WHERE stock > 0 
                  ORDER BY name ASC";
        $stmt =$this->db->prepare($query);$stmt->execute();
        return $stmt->fetchAll();
    }

    // Membuat nomor invoice unik (Contoh: INV-20261202-0001)
    public function generateInvoiceNumber()
    {
        $prefix = "INV-" . date("Ymd") . "-";
        $query = "SELECT invoice_number FROM sales 
                  WHERE invoice_number LIKE :prefix 
                  ORDER BY id DESC LIMIT 1";
        $stmt = $this->db->prepare($query);
        $likeParam =$prefix . "%";
        $stmt->bindParam(':prefix', $likeParam);$stmt->execute();
        $lastSale =$stmt->fetch();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale['invoice_number'], -4);
            $nextNumber = str_pad($lastNumber + 1, 4, "0", STR_PAD_LEFT);
        } else {
            $nextNumber = "0001";
        }

        return $prefix .$nextNumber;
    }

    // Menyimpan transaksi penjualan lengkap menggunakan Database Transaction
    public function createTransaction($saleData,$items)
    {
        try {
            $this->db->beginTransaction();

            $invoiceNumber = $this->generateInvoiceNumber();$totalAmount = 0;
            $validatedItems = [];

            // 1. Validasi stok & ambil harga resmi dari database untuk setiap item
            $productStmt =$this->db->prepare("SELECT id, name, selling_price, stock FROM products WHERE id = :id FOR UPDATE");

            foreach ($items as$item) {
                $productId = (int)$item['product_id'];
                $qty = (int)$item['quantity'];

                $productStmt->execute([':id' =>$productId]);
                $product =$productStmt->fetch();

                if (!$product) {
                    throw new Exception("Salah satu produk yang dipilih tidak ditemukan.");
                }

                if ($product['stock'] <$qty) {
                    throw new Exception("Stok produk '{$product['name']}' tidak mencukupi (Sisa: {$product['stock']}).");
                }

                $price = (float) $product['selling_price'];$subtotal = $price * $qty;
                $totalAmount +=$subtotal;

                $validatedItems[] = [
                    'product_id' => $productId,
                    'quantity'   => $qty,
                    'price'      => $price,
                    'subtotal'   => $subtotal
                ];
            }

            // 2. Simpan data utama ke tabel sales
            $insertSaleQuery = "INSERT INTO sales (invoice_number, user_id, sale_date, total_amount, payment_method, notes) 
                                VALUES (:invoice_number, :user_id, NOW(), :total_amount, :payment_method, :notes)";
            $insertSaleStmt =$this->db->prepare($insertSaleQuery);$insertSaleStmt->execute([
                ':invoice_number' => $invoiceNumber,
                ':user_id'        => $saleData['user_id'],
                ':total_amount'   => $totalAmount,
                ':payment_method' => $saleData['payment_method'],
                ':notes'          => $saleData['notes']
            ]);

            $saleId =$this->db->lastInsertId();

            // 3. Simpan ke sale_details, kurangi stok products, dan catat di stock_movements
            $detailStmt =$this->db->prepare(
                "INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
                 VALUES (:sale_id, :product_id, :quantity, :price, :subtotal)"
            );

            $updateStockStmt =$this->db->prepare(
                "UPDATE products SET stock = stock - :quantity WHERE id = :product_id"
            );

            $movementStmt =$this->db->prepare(
                "INSERT INTO stock_movements (product_id, user_id, sale_id, movement_type, quantity, notes) 
                 VALUES (:product_id, :user_id, :sale_id, 'OUT', :quantity, :notes)"
            );

            foreach ($validatedItems as$vItem) {
                // Insert detail transaksi
                $detailStmt->execute([
                    ':sale_id'    => $saleId,
                    ':product_id' => $vItem['product_id'],
                    ':quantity'   => $vItem['quantity'],
                    ':price'      => $vItem['price'],
                    ':subtotal'   => $vItem['subtotal']
                ]);

                // Kurangi stok produk
                $updateStockStmt->execute([
                    ':quantity'   => $vItem['quantity'],
                    ':product_id' => $vItem['product_id']
                ]);

                // Catat ke riwayat pergerakan stok
                $movementStmt->execute([
                    ':product_id' => $vItem['product_id'],
                    ':user_id'    => $saleData['user_id'],
                    ':sale_id'    => $saleId,
                    ':quantity'   => $vItem['quantity'],
                    ':notes'      => "Penjualan " . $invoiceNumber
                ]);
            }

            $this->db->commit();
            return ['status' => true, 'sale_id' => $saleId, 'invoice_number' =>$invoiceNumber];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {$this->db->rollBack();
            }
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}