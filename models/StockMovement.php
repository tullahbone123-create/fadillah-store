<?php
/**
 * Model Riwayat Pergerakan Stok (stock_movements) — FADILLAH STORE
 * Lokasi: app/models/StockMovement.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class StockMovement
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil riwayat pergerakan stok terbaru di seluruh toko.
     */
    public function getRecentAll(int $limit = 15): array
    {
        $sql = 'SELECT
                    sm.*,
                    pv.sku,
                    pv.color,
                    pv.size,
                    p.name AS product_name,
                    u.name AS user_name
                FROM stock_movements sm
                INNER JOIN product_variants pv ON pv.id = sm.variant_id
                INNER JOIN products p ON p.id = pv.product_id
                INNER JOIN users u ON u.id = sm.user_id
                ORDER BY sm.created_at DESC, sm.id DESC
                LIMIT :limit_rows';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil riwayat pergerakan stok untuk satu variasi tertentu.
     */
    public function getByVariantId(int $variantId, int $limit = 10): array
    {
        $sql = 'SELECT sm.*, u.name AS user_name
                FROM stock_movements sm
                INNER JOIN users u ON u.id = sm.user_id
                WHERE sm.variant_id = :variant_id
                ORDER BY sm.created_at DESC, sm.id DESC
                LIMIT :limit_rows';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':variant_id', $variantId, PDO::PARAM_INT);
        $stmt->bindValue(':limit_rows', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
