<?php
/**
 * Model Produk (products) — FADILLAH STORE
 * Lokasi: app/models/Product.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil daftar produk dengan filter pencarian, kategori, status stok, dan pagination.
     */
    public function paginateWithFilters(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(p.name LIKE :q_name OR p.product_code LIKE :q_code OR EXISTS (
                SELECT 1 FROM product_variants pv_s WHERE pv_s.product_id = p.id AND pv_s.sku LIKE :q_sku
            ))';
            $like = '%' . $search . '%';
            $params['q_name'] = $like;
            $params['q_code'] = $like;
            $params['q_sku'] = $like;
        }

        $categoryId = (int) ($filters['category_id'] ?? 0);
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $having = '';
        $stockStatus = (string) ($filters['stock_status'] ?? 'all');
        if ($stockStatus === 'available') {
            $having = 'HAVING total_stock > 0';
        } elseif ($stockStatus === 'low') {
            $having = 'HAVING low_stock_variants > 0';
        } elseif ($stockStatus === 'out') {
            $having = 'HAVING total_variants = 0 OR total_stock = 0';
        }

        $baseQuery = "SELECT
                        p.id,
                        p.category_id,
                        p.product_code,
                        p.name,
                        p.clothing_type,
                        p.description,
                        p.image,
                        p.is_active,
                        p.created_at,
                        c.name AS category_name,
                        COUNT(pv.id) AS total_variants,
                        COALESCE(SUM(pv.stock), 0) AS total_stock,
                        COALESCE(SUM(CASE WHEN pv.stock <= pv.minimum_stock THEN 1 ELSE 0 END), 0) AS low_stock_variants,
                        MIN(pv.cost_price) AS min_cost_price,
                        MAX(pv.cost_price) AS max_cost_price,
                        MIN(pv.selling_price) AS min_selling_price,
                        MAX(pv.selling_price) AS max_selling_price
                      FROM products p
                      INNER JOIN categories c ON c.id = p.category_id
                      LEFT JOIN product_variants pv ON pv.product_id = p.id
                      {$whereSql}
                      GROUP BY p.id, p.category_id, p.product_code, p.name, p.clothing_type, p.description, p.image, p.is_active, p.created_at, c.name
                      {$having}";

        // Hitung total data untuk pagination
        $countSql = "SELECT COUNT(*) FROM ({$baseQuery}) AS filtered_products";
        $stmtCount = $this->db->prepare($countSql);
        $stmtCount->execute($params);
        $totalItems = (int) $stmtCount->fetchColumn();

        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $safePage = max(1, min($page, $totalPages));
        $offset = ($safePage - 1) * $perPage;

        $sort = (string) ($filters['sort'] ?? 'newest');
        $orderBy = match ($sort) {
            'name_asc'  => 'p.name ASC',
            'name_desc' => 'p.name DESC',
            'oldest'    => 'p.created_at ASC, p.id ASC',
            default     => 'p.created_at DESC, p.id DESC',
        };

        $dataSql = "{$baseQuery} ORDER BY {$orderBy} LIMIT :limit_rows OFFSET :offset_rows";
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
            'per_page'    => $perPage,
        ];
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT p.*, c.name AS category_name
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function codeExists(string $productCode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM products WHERE product_code = :code AND id != :exclude_id LIMIT 1');
            $stmt->execute(['code' => $productCode, 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM products WHERE product_code = :code LIMIT 1');
            $stmt->execute(['code' => $productCode]);
        }

        return (bool) $stmt->fetch();
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO products (category_id, product_code, name, clothing_type, description, image, is_active)
                VALUES (:category_id, :product_code, :name, :clothing_type, :description, :image, :is_active)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'category_id'   => (int) $data['category_id'],
            'product_code'  => strtoupper(trim((string) $data['product_code'])),
            'name'          => trim((string) $data['name']),
            'clothing_type' => $data['clothing_type'],
            'description'   => trim((string) ($data['description'] ?? '')) !== '' ? trim((string) $data['description']) : null,
            'image'         => $data['image'] ?? null,
            'is_active'     => (int) ($data['is_active'] ?? 1),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET category_id = :category_id,
                    product_code = :product_code,
                    name = :name,
                    clothing_type = :clothing_type,
                    description = :description,
                    image = :image,
                    is_active = :is_active
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'category_id'   => (int) $data['category_id'],
            'product_code'  => strtoupper(trim((string) $data['product_code'])),
            'name'          => trim((string) $data['name']),
            'clothing_type' => $data['clothing_type'],
            'description'   => trim((string) ($data['description'] ?? '')) !== '' ? trim((string) $data['description']) : null,
            'image'         => $data['image'] ?? null,
            'is_active'     => (int) ($data['is_active'] ?? 1),
            'id'            => $id,
        ]);
    }

    /**
     * Memeriksa apakah produk atau variannya sudah pernah memiliki riwayat penjualan atau mutasi stok.
     */
    public function hasTransactionOrStockHistory(int $productId): bool
    {
        $sqlSales = 'SELECT COUNT(*)
                     FROM sale_details sd
                     INNER JOIN product_variants pv ON pv.id = sd.variant_id
                     WHERE pv.product_id = :id';
        $stmtSales = $this->db->prepare($sqlSales);
        $stmtSales->execute(['id' => $productId]);
        if ((int) $stmtSales->fetchColumn() > 0) {
            return true;
        }

        $sqlMovements = 'SELECT COUNT(*)
                         FROM stock_movements sm
                         INNER JOIN product_variants pv ON pv.id = sm.variant_id
                         WHERE pv.product_id = :id';
        $stmtMov = $this->db->prepare($sqlMovements);
        $stmtMov->execute(['id' => $productId]);

        return (int) $stmtMov->fetchColumn() > 0;
    }

    /**
     * Menghapus produk beserta varian yang belum memiliki riwayat transaksi/mutasi.
     */
    public function deleteWithUnusedVariants(int $productId): bool
    {
        $this->db->beginTransaction();
        try {
            $stmtVar = $this->db->prepare('DELETE FROM product_variants WHERE product_id = :id');
            $stmtVar->execute(['id' => $productId]);

            $stmtProd = $this->db->prepare('DELETE FROM products WHERE id = :id');
            $stmtProd->execute(['id' => $productId]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
