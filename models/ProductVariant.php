<?php
/**
 * Model Variasi Produk (product_variants) — FADILLAH STORE
 * Lokasi: app/models/ProductVariant.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class ProductVariant
{
    private PDO $db;

    public const TOP_SIZES = ['S', 'M', 'L', 'XL', 'XXL'];
    public const BOTTOM_SIZES = ['28', '30', '32', '34', '36', '38'];

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public static function allowedSizesForType(string $clothingType): array
    {
        return $clothingType === 'bawahan' ? self::BOTTOM_SIZES : self::TOP_SIZES;
    }

    /**
     * Mengambil ringkasan statistik produk & stok untuk Dashboard Admin dan Kasir.
     */
    public function getDashboardStockSummary(): array
    {
        $stmtProducts = $this->db->prepare('SELECT COUNT(*) AS total FROM products WHERE is_active = :active');
        $stmtProducts->execute(['active' => 1]);
        $totalProducts = (int) $stmtProducts->fetchColumn();

        $sqlAvailableProducts = 'SELECT COUNT(DISTINCT p.id) AS total
                                 FROM products p
                                 INNER JOIN product_variants pv ON pv.product_id = p.id
                                 WHERE p.is_active = :active AND pv.stock > 0';
        $stmtAvailable = $this->db->prepare($sqlAvailableProducts);
        $stmtAvailable->execute(['active' => 1]);
        $availableProducts = (int) $stmtAvailable->fetchColumn();

        $sqlVariants = 'SELECT
                            COUNT(pv.id) AS total_variants,
                            COALESCE(SUM(pv.stock), 0) AS total_stock,
                            COALESCE(SUM(CASE WHEN pv.stock <= pv.minimum_stock THEN 1 ELSE 0 END), 0) AS low_stock_count,
                            COALESCE(SUM(CASE WHEN pv.stock = 0 THEN 1 ELSE 0 END), 0) AS out_of_stock_count
                        FROM product_variants pv
                        INNER JOIN products p ON p.id = pv.product_id
                        WHERE p.is_active = :active';
        $stmtVariants = $this->db->prepare($sqlVariants);
        $stmtVariants->execute(['active' => 1]);
        $variantRow = $stmtVariants->fetch() ?: [];

        return [
            'total_products'     => $totalProducts,
            'available_products' => $availableProducts,
            'total_variants'     => (int) ($variantRow['total_variants'] ?? 0),
            'total_stock'        => (int) ($variantRow['total_stock'] ?? 0),
            'low_stock_count'    => (int) ($variantRow['low_stock_count'] ?? 0),
            'out_of_stock_count' => (int) ($variantRow['out_of_stock_count'] ?? 0),
        ];
    }

    /**
     * Mengambil daftar variasi dengan stok menipis atau habis (stock <= minimum_stock).
     */
    public function getLowStockVariants(int $limit = 8): array
    {
        $sql = 'SELECT
                    pv.id,
                    pv.sku,
                    pv.color,
                    pv.size,
                    pv.stock,
                    pv.minimum_stock,
                    p.product_code,
                    p.name AS product_name,
                    c.name AS category_name
                FROM product_variants pv
                INNER JOIN products p ON p.id = pv.product_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = :active
                  AND pv.stock <= pv.minimum_stock
                ORDER BY pv.stock ASC, (pv.minimum_stock - pv.stock) DESC, p.name ASC
                LIMIT :limit_rows';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':active', 1, PDO::PARAM_INT);
        $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil seluruh variasi milik satu produk.
     */
    public function getByProductId(int $productId): array
    {
        $sql = 'SELECT *
                FROM product_variants
                WHERE product_id = :product_id
                ORDER BY color ASC, FIELD(size, "S","M","L","XL","XXL","28","30","32","34","36","38"), size ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT pv.*, p.product_code, p.name AS product_name, p.clothing_type, c.name AS category_name
                FROM product_variants pv
                INNER JOIN products p ON p.id = pv.product_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE pv.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM product_variants WHERE sku = :sku AND id != :exclude_id LIMIT 1');
            $stmt->execute(['sku' => $sku, 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM product_variants WHERE sku = :sku LIMIT 1');
            $stmt->execute(['sku' => $sku]);
        }
        return (bool) $stmt->fetch();
    }

    public function combinationExists(int $productId, string $color, string $size, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql = 'SELECT id FROM product_variants
                    WHERE product_id = :product_id AND LOWER(color) = LOWER(:color) AND size = :size AND id != :exclude_id
                    LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'product_id' => $productId,
                'color'      => trim($color),
                'size'       => trim($size),
                'exclude_id' => $excludeId,
            ]);
        } else {
            $sql = 'SELECT id FROM product_variants
                    WHERE product_id = :product_id AND LOWER(color) = LOWER(:color) AND size = :size
                    LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'product_id' => $productId,
                'color'      => trim($color),
                'size'       => trim($size),
            ]);
        }

        return (bool) $stmt->fetch();
    }

    /**
     * Membuat variasi baru dan mencatat stok awal (jika > 0) ke stock_movements dalam transaksi.
     */
    public function createWithInitialStock(array $data, int $userId): int
    {
        $initialStock = max(0, (int) ($data['stock'] ?? 0));

        $this->db->beginTransaction();
        try {
            $sql = 'INSERT INTO product_variants (product_id, sku, color, size, cost_price, selling_price, stock, minimum_stock)
                    VALUES (:product_id, :sku, :color, :size, :cost_price, :selling_price, :stock, :minimum_stock)';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'product_id'    => (int) $data['product_id'],
                'sku'           => strtoupper(trim((string) $data['sku'])),
                'color'         => trim((string) $data['color']),
                'size'          => trim((string) $data['size']),
                'cost_price'    => (float) $data['cost_price'],
                'selling_price' => (float) $data['selling_price'],
                'stock'         => $initialStock,
                'minimum_stock' => max(0, (int) ($data['minimum_stock'] ?? 5)),
            ]);

            $variantId = (int) $this->db->lastInsertId();

            if ($initialStock > 0) {
                $this->insertStockMovement(
                    $variantId,
                    $userId,
                    'IN',
                    $initialStock,
                    0,
                    $initialStock,
                    'Stok awal penambahan variasi baru'
                );
            }

            $this->db->commit();
            return $variantId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Memperbarui informasi variasi (warna, ukuran, SKU, harga modal, harga jual, batas minimum).
     * Jumlah stok tidak diubah diam-diam dari halaman edit variasi; gunakan modul Penyesuaian Stok.
     */
    public function updateVariant(int $id, array $data): bool
    {
        $sql = 'UPDATE product_variants
                SET sku = :sku,
                    color = :color,
                    size = :size,
                    cost_price = :cost_price,
                    selling_price = :selling_price,
                    minimum_stock = :minimum_stock
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'sku'           => strtoupper(trim((string) $data['sku'])),
            'color'         => trim((string) $data['color']),
            'size'          => trim((string) $data['size']),
            'cost_price'    => (float) $data['cost_price'],
            'selling_price' => (float) $data['selling_price'],
            'minimum_stock' => max(0, (int) ($data['minimum_stock'] ?? 5)),
            'id'            => $id,
        ]);
    }

    public function hasHistory(int $variantId): bool
    {
        $stmtSale = $this->db->prepare('SELECT COUNT(*) FROM sale_details WHERE variant_id = :id');
        $stmtSale->execute(['id' => $variantId]);
        if ((int) $stmtSale->fetchColumn() > 0) {
            return true;
        }

        $stmtMov = $this->db->prepare('SELECT COUNT(*) FROM stock_movements WHERE variant_id = :id');
        $stmtMov->execute(['id' => $variantId]);
        return (int) $stmtMov->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM product_variants WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menambah stok masuk (IN) atau menyesuaikan stok fisik (ADJUSTMENT) secara transaksional
     * dengan penguncian baris (SELECT ... FOR UPDATE) dan pencatatan stock_movements.
     */
    public function adjustStock(int $variantId, int $userId, string $mode, int $amount, string $notes): array
    {
        $this->db->beginTransaction();
        try {
            $stmtLock = $this->db->prepare('SELECT id, sku, stock FROM product_variants WHERE id = :id FOR UPDATE');
            $stmtLock->execute(['id' => $variantId]);
            $variant = $stmtLock->fetch();

            if (!$variant) {
                throw new RuntimeException('Variasi produk tidak ditemukan.');
            }

            $stockBefore = (int) $variant['stock'];

            if ($mode === 'IN') {
                if ($amount <= 0) {
                    throw new InvalidArgumentException('Jumlah stok masuk harus lebih dari 0.');
                }
                $stockAfter = $stockBefore + $amount;
                $movementQty = $amount;
                $movementType = 'IN';
            } elseif ($mode === 'ADJUSTMENT') {
                if ($amount < 0) {
                    throw new InvalidArgumentException('Stok akhir tidak boleh bernilai negatif.');
                }
                if ($amount === $stockBefore) {
                    throw new InvalidArgumentException('Jumlah stok baru sama dengan stok saat ini.');
                }
                $stockAfter = $amount;
                $movementQty = $stockAfter - $stockBefore;
                $movementType = 'ADJUSTMENT';
            } else {
                throw new InvalidArgumentException('Jenis penyesuaian stok tidak valid.');
            }

            if ($stockAfter < 0) {
                throw new InvalidArgumentException('Stok tidak diperbolehkan menjadi negatif.');
            }

            $stmtUpdate = $this->db->prepare('UPDATE product_variants SET stock = :stock WHERE id = :id');
            $stmtUpdate->execute([
                'stock' => $stockAfter,
                'id'    => $variantId,
            ]);

            $movementCode = $this->insertStockMovement(
                $variantId,
                $userId,
                $movementType,
                $movementQty,
                $stockBefore,
                $stockAfter,
                $notes
            );

            $this->db->commit();

            return [
                'movement_code' => $movementCode,
                'sku'           => $variant['sku'],
                'stock_before'  => $stockBefore,
                'stock_after'   => $stockAfter,
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Pencarian cepat variasi & stok berdasarkan SKU, nama produk, kategori, warna, ukuran, dan status stok.
     */
    public function searchStockVariants(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(pv.sku LIKE :q_sku OR p.name LIKE :q_name OR p.product_code LIKE :q_code)';
            $like = '%' . $search . '%';
            $params['q_sku'] = $like;
            $params['q_name'] = $like;
            $params['q_code'] = $like;
        }

        $categoryId = (int) ($filters['category_id'] ?? 0);
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $color = trim((string) ($filters['color'] ?? ''));
        if ($color !== '') {
            $where[] = 'pv.color = :color';
            $params['color'] = $color;
        }

        $size = trim((string) ($filters['size'] ?? ''));
        if ($size !== '') {
            $where[] = 'pv.size = :size';
            $params['size'] = $size;
        }

        $stockStatus = (string) ($filters['stock_status'] ?? 'all');
        if ($stockStatus === 'available') {
            $where[] = 'pv.stock > pv.minimum_stock';
        } elseif ($stockStatus === 'low') {
            $where[] = 'pv.stock > 0 AND pv.stock <= pv.minimum_stock';
        } elseif ($stockStatus === 'out') {
            $where[] = 'pv.stock = 0';
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $countSql = "SELECT COUNT(*)
                     FROM product_variants pv
                     INNER JOIN products p ON p.id = pv.product_id
                     {$whereSql}";
        $stmtCount = $this->db->prepare($countSql);
        $stmtCount->execute($params);
        $totalItems = (int) $stmtCount->fetchColumn();

        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $safePage = max(1, min($page, $totalPages));
        $offset = ($safePage - 1) * $perPage;

        $dataSql = "SELECT
                        pv.*,
                        p.product_code,
                        p.name AS product_name,
                        p.clothing_type,
                        c.name AS category_name
                    FROM product_variants pv
                    INNER JOIN products p ON p.id = pv.product_id
                    INNER JOIN categories c ON c.id = p.category_id
                    {$whereSql}
                    ORDER BY pv.stock ASC, p.name ASC, pv.color ASC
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
            'per_page'    => $perPage,
        ];
    }

    public function getDistinctColors(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT color FROM product_variants ORDER BY color ASC');
        return array_column($stmt->fetchAll(), 'color');
    }

    public function getDistinctSizes(): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT size FROM product_variants ORDER BY FIELD(size, "S","M","L","XL","XXL","28","30","32","34","36","38"), size ASC'
        );
        return array_column($stmt->fetchAll(), 'size');
    }

    private function insertStockMovement(
        int $variantId,
        int $userId,
        string $type,
        int $quantity,
        int $stockBefore,
        int $stockAfter,
        string $notes
    ): string {
        $code = 'STK-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $sql = 'INSERT INTO stock_movements (movement_code, variant_id, user_id, movement_type, quantity, stock_before, stock_after, notes)
                VALUES (:movement_code, :variant_id, :user_id, :movement_type, :quantity, :stock_before, :stock_after, :notes)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'movement_code' => $code,
            'variant_id'    => $variantId,
            'user_id'       => $userId,
            'movement_type' => $type,
            'quantity'      => $quantity,
            'stock_before'  => $stockBefore,
            'stock_after'   => $stockAfter,
            'notes'         => $notes,
        ]);

        return $code;
    }
}
