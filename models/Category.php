<?php
/**
 * Model Kategori Pakaian (categories) — FADILLAH STORE
 * Lokasi: app/models/Category.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil seluruh kategori beserta jumlah produknya (dengan pencarian opsional).
     */
    public function getAllWithProductCount(string $search = ''): array
    {
        $search = trim($search);

        if ($search !== '') {
            $sql = 'SELECT c.*, COUNT(p.id) AS total_products
                    FROM categories c
                    LEFT JOIN products p ON p.category_id = c.id
                    WHERE c.name LIKE :q_name OR c.description LIKE :q_desc
                    GROUP BY c.id, c.name, c.description, c.created_at, c.updated_at
                    ORDER BY c.name ASC';
            $stmt = $this->db->prepare($sql);
            $like = '%' . $search . '%';
            $stmt->execute([
                'q_name' => $like,
                'q_desc' => $like,
            ]);
        } else {
            $sql = 'SELECT c.*, COUNT(p.id) AS total_products
                    FROM categories c
                    LEFT JOIN products p ON p.category_id = c.id
                    GROUP BY c.id, c.name, c.description, c.created_at, c.updated_at
                    ORDER BY c.name ASC';
            $stmt = $this->db->query($sql);
        }

        return $stmt->fetchAll();
    }

    /**
     * Mengambil daftar kategori sederhana untuk dropdown filter/form.
     */
    public function getAllSimple(): array
    {
        $stmt = $this->db->query('SELECT id, name FROM categories ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name AND id != :exclude_id LIMIT 1');
            $stmt->execute(['name' => $name, 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name LIMIT 1');
            $stmt->execute(['name' => $name]);
        }

        return (bool) $stmt->fetch();
    }

    public function countProducts(int $categoryId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE category_id = :id');
        $stmt->execute(['id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    public function create(string $name, ?string $description): int
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        $stmt->execute([
            'name'        => $name,
            'description' => $description !== '' ? $description : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description): bool
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        return $stmt->execute([
            'name'        => $name,
            'description' => $description !== '' ? $description : null,
            'id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
