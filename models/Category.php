
<?php

class Category
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT
                    c.id,
                    c.name,
                    c.description,
                    c.created_at,
                    COUNT(p.id) AS total_products
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id, c.name, c.description, c.created_at
                ORDER BY c.name ASC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(string $name, ?string $description): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (name, description)
             VALUES (:name, :description)"
        );

        return $stmt->execute([
            'name' => $name,
            'description' => $description
        ]);
    }

    public function update(
        int $id,
        string $name,
        ?string $description
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE categories
             SET name = :name, description = :description
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM categories WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}
