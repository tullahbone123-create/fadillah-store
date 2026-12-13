
<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua pengguna
    public function getAll(): array
    {
        $query = "
            SELECT id, name, username, email, role, is_active, created_at
            FROM users
            ORDER BY id DESC
        ";

        $statement = $this->db->prepare($query);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mencari pengguna berdasarkan ID
    public function findById(int $id): array|false
    {
        $query = "
            SELECT id, name, username, email, role, is_active
            FROM users
            WHERE id = :id
            LIMIT 1
        ";

        $statement = $this->db->prepare($query);
        $statement->execute([
            'id' => $id
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    // Mencari pengguna berdasarkan username untuk login
    public function findByUsername(string $username): array|false
    {
        $query = "
            SELECT *
            FROM users
            WHERE username = :username
            AND is_active = 1
            LIMIT 1
        ";

        $statement = $this->db->prepare($query);
        $statement->execute([
            'username' => $username
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan pengguna baru
    public function create(
        string $name,
        string $username,
        ?string $email,
        string $password,
        string $role
    ): bool {
        $query = "
            INSERT INTO users
                (name, username, email, password, role)
            VALUES
                (:name, :username, :email, :password, :role)
        ";

        $statement = $this->db->prepare($query);

        return $statement->execute([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ]);
    }

    // Memperbarui data pengguna
    public function update(
        int $id,
        string $name,
        string $username,
        ?string $email,
        string $role
    ): bool {
        $query = "
            UPDATE users
            SET
                name = :name,
                username = :username,
                email = :email,
                role = :role
            WHERE id = :id
        ";

        $statement = $this->db->prepare($query);

        return $statement->execute([
            'id' => $id,
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'role' => $role
        ]);
    }

    // Mengaktifkan atau menonaktifkan akun
    public function setActive(int $id, int $status): bool
    {
        $query = "
            UPDATE users
            SET is_active = :status
            WHERE id = :id
        ";

        $statement = $this->db->prepare($query);

        return $statement->execute([
            'id' => $id,
            'status' => $status
        ]);
    }
}
