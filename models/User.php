
<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mencari pengguna berdasarkan username
    public function findByUsername(string $username)
    {
        $query = "SELECT * FROM users
                  WHERE username = :username
                  AND is_active = 1
                  LIMIT 1";

        $statement = $this->db->prepare($query);

        $statement->execute([
            "username" => $username
        ]);

        return $statement->fetch();
    }

    // Membuat akun pengguna baru
    public function create(
        string $name,
        string $username,
        string $email,
        string $password,
        string $role
    ): bool {
        $query = "INSERT INTO users
                  (name, username, email, password, role)
                  VALUES
                  (:name, :username, :email, :password, :role)";

        $statement = $this->db->prepare($query);

        return $statement->execute([
            "name" => $name,
            "username" => $username,
            "email" => $email,
            "password" => $password,
            "role" => $role
        ]);
    }
}
