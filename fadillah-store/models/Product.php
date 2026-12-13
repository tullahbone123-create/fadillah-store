<?php

class Product
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Mengambil semua data produk beserta nama kategorinya
    public function getAll()
    {
        $query = "SELECT p.*, c.name AS category_name 
                  FROM products p 
                  INNER JOIN categories c ON p.category_id = c.id 
                  ORDER BY p.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Mengambil satu produk berdasarkan ID
    public function getById($id)
    {
        $query = "SELECT p.*, c.name AS category_name 
                  FROM products p 
                  INNER JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Mengambil daftar kategori untuk dropdown form
    public function getCategories()
    {
        $query = "SELECT id, name FROM categories ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Mengecek apakah product_code sudah terdaftar (validasi UNIQUE)
    public function isProductCodeExists($productCode, $excludeId = null)
    {
        if ($excludeId !== null) {
            $query = "SELECT id FROM products WHERE product_code = :product_code AND id != :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':product_code', $productCode);
            $stmt->bindParam(':id', $excludeId, PDO::PARAM_INT);
        } else {
            $query = "SELECT id FROM products WHERE product_code = :product_code LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':product_code', $productCode);
        }
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    // Menyimpan produk baru sesuai struktur tabel products
    public function create($data)
    {
        $query = "INSERT INTO products 
                  (category_id, product_code, name, description, purchase_price, selling_price, stock, minimum_stock) 
                  VALUES 
                  (:category_id, :product_code, :name, :description, :purchase_price, :selling_price, :stock, :minimum_stock)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':category_id'    => $data['category_id'],
            ':product_code'   => $data['product_code'],
            ':name'           => $data['name'],
            ':description'    => $data['description'],
            ':purchase_price' => $data['purchase_price'],
            ':selling_price'  => $data['selling_price'],
            ':stock'          => $data['stock'],
            ':minimum_stock'  => $data['minimum_stock']
        ]);
    }

    // Mengubah data produk
    public function update($id, $data)
    {
        $query = "UPDATE products SET 
                    category_id = :category_id,
                    product_code = :product_code,
                    name = :name,
                    description = :description,
                    purchase_price = :purchase_price,
                    selling_price = :selling_price,
                    minimum_stock = :minimum_stock
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':category_id'    => $data['category_id'],
            ':product_code'   => $data['product_code'],
            ':name'           => $data['name'],
            ':description'    => $data['description'],
            ':purchase_price' => $data['purchase_price'],
            ':selling_price'  => $data['selling_price'],
            ':minimum_stock'  => $data['minimum_stock'],
            ':id'             => $id
        ]);
    }

    // Menghapus produk
    public function delete($id)
    {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}