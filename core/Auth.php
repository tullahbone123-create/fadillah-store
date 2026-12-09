<?php
declare(strict_types=1);

class Auth
{
    /**
     * Memulai session aplikasi.
     */
    public static function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Memastikan pengguna sudah login dan memiliki role yang sesuai.
     *
     * @param string|array $allowedRoles
     */
    public static function requireRole(string|array $allowedRoles): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            self::initSession();
        }

        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
        $roles = (array) $allowedRoles;

        if (!in_array($user['role'] ?? '', $roles, true)) {
            http_response_code(403);
            exit('Akses ditolak. Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        return $user;
    }

    /**
     * Memeriksa apakah pengguna sudah login.
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    /**
     * Mengambil data pengguna yang sedang login.
     */
    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function isAdmin(): bool
{
    return (self::user()['role'] ?? '') === 'admin';
}

public static function isKasir(): bool
{
    return (self::user()['role'] ?? '') === 'kasir';
}

}
