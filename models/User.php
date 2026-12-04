<?php
/**
 * Model Pengguna (users) — FADILLAH STORE
 * Lokasi: app/models/User.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mencari pengguna berdasarkan username (untuk proses login).
     */
    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT id, name, username, password, role, is_active, created_at, updated_at
                FROM users
                WHERE username = :username
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Mencari pengguna berdasarkan ID tanpa mengambil kolom password.
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name, username, role, is_active, created_at, updated_at
                FROM users
                WHERE id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Mengambil daftar akun kasir dengan pencarian nama atau username.
     * Kolom password tidak pernah diambil untuk keamanan tampilan.
     */
    public function getAllCashiers(string $search = ''): array
    {
        $search = trim($search);

        if ($search !== '') {
            $sql = 'SELECT id, name, username, role, is_active, created_at, updated_at
                    FROM users
                    WHERE role = :role
                      AND (name LIKE :q_name OR username LIKE :q_user)
                    ORDER BY is_active DESC, name ASC';
            $stmt = $this->db->prepare($sql);
            $like = '%' . $search . '%';
            $stmt->execute([
                'role'   => 'kasir',
                'q_name' => $like,
                'q_user' => $like,
            ]);
        } else {
            $sql = 'SELECT id, name, username, role, is_active, created_at, updated_at
                    FROM users
                    WHERE role = :role
                    ORDER BY is_active DESC, name ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['role' => 'kasir']);
        }

        return $stmt->fetchAll();
    }

    /**
     * Memeriksa apakah username sudah digunakan oleh akun lain.
     */
    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql = 'SELECT id FROM users WHERE username = :username AND id != :exclude_id LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'username'   => $username,
                'exclude_id' => $excludeId,
            ]);
        } else {
            $sql = 'SELECT id FROM users WHERE username = :username LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['username' => $username]);
        }

        return (bool) $stmt->fetch();
    }

    /**
     * Menghitung jumlah akun admin yang masih aktif.
     */
    public function countActiveAdmins(?int $excludeId = null): int
    {
        if ($excludeId !== null) {
            $sql = 'SELECT COUNT(*) AS total FROM users WHERE role = :role AND is_active = 1 AND id != :exclude_id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'role'       => 'admin',
                'exclude_id' => $excludeId,
            ]);
        } else {
            $sql = 'SELECT COUNT(*) AS total FROM users WHERE role = :role AND is_active = 1';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['role' => 'admin']);
        }

        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Menambahkan akun kasir baru dengan password ter-hash bcrypt.
     */
    public function createCashier(string $name, string $username, string $plainPassword, int $isActive = 1): int
    {
        $sql = 'INSERT INTO users (name, username, password, role, is_active)
                VALUES (:name, :username, :password, :role, :is_active)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'      => $name,
            'username'  => $username,
            'password'  => password_hash($plainPassword, PASSWORD_BCRYPT),
            'role'      => 'kasir',
            'is_active' => $isActive ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Memperbarui data akun kasir (nama, username, status aktif, dan password opsional).
     */
    public function updateCashier(int $id, string $name, string $username, int $isActive, ?string $newPlainPassword = null): bool
    {
        if ($newPlainPassword !== null && $newPlainPassword !== '') {
            $sql = 'UPDATE users
                    SET name = :name,
                        username = :username,
                        is_active = :is_active,
                        password = :password
                    WHERE id = :id AND role = :role';
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'name'      => $name,
                'username'  => $username,
                'is_active' => $isActive ? 1 : 0,
                'password'  => password_hash($newPlainPassword, PASSWORD_BCRYPT),
                'id'        => $id,
                'role'      => 'kasir',
            ]);
        }

        $sql = 'UPDATE users
                SET name = :name,
                    username = :username,
                    is_active = :is_active
                WHERE id = :id AND role = :role';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name'      => $name,
            'username'  => $username,
            'is_active' => $isActive ? 1 : 0,
            'id'        => $id,
            'role'      => 'kasir',
        ]);
    }

    /**
     * Mengubah status aktif/nonaktif akun kasir.
     */
    public function setActiveStatus(int $id, int $isActive): bool
    {
        $sql = 'UPDATE users SET is_active = :is_active WHERE id = :id AND role = :role';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'is_active' => $isActive ? 1 : 0,
            'id'        => $id,
            'role'      => 'kasir',
        ]);
    }
}
