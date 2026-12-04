<?php
/**
 * Kelas Koneksi Database PDO — FADILLAH STORE
 * Lokasi: app/config/Database.php
 *
 * Mengelola koneksi tunggal (Singleton) ke MySQL/MariaDB menggunakan PHP PDO
 * dengan Prepared Statements asli dan mode error exception.
 */

declare(strict_types=1);

require_once __DIR__ . '/Config.php';

class Database
{
    private static ?PDO $connection = null;

    /**
     * Mencegah instansiasi langsung dari luar kelas.
     */
    private function __construct()
    {
    }

    /**
     * Mencegah kloning instance koneksi.
     */
    private function __clone()
    {
    }

    /**
     * Mengembalikan instance PDO yang aktif atau membuat koneksi baru.
     *
     * @throws RuntimeException Jika koneksi ke database gagal.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            return self::$connection;
        } catch (PDOException $e) {
            // Catat error asli ke log server PHP tanpa membocorkan kredensial ke layar pengguna
            error_log('[FADILLAH STORE][DB ERROR] ' . $e->getMessage());

            throw new RuntimeException(
                'Gagal terhubung ke database MySQL. Pastikan layanan MySQL di XAMPP aktif dan database db_toko_baju sudah di-import.'
            );
        }
    }
}
