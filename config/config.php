<?php
/**
 * Konfigurasi Aplikasi & Database — FADILLAH STORE
 * Lokasi: app/config/Config.php
 *
 * Sesuaikan nilai konstanta di bawah apabila aplikasi dijalankan
 * pada port atau folder htdocs yang berbeda di XAMPP.
 */

declare(strict_types=1);

// Pengaturan zona waktu (WITA untuk wilayah Lewa-Lewa / NTT; ubah ke Asia/Jakarta jika perlu)
date_default_timezone_set('Asia/Makassar');

// Identitas Aplikasi
define('APP_NAME', 'FADILLAH STORE');
define('APP_SUBTITLE', 'Sistem Informasi Manajemen Stok dan Penjualan');
define('STORE_NAME', 'Toko Fadillah');
define('STORE_LOCATION', 'Lewa-Lewa');

// Deteksi otomatis base path folder proyek di XAMPP (mis. /fadillah-store)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/fadillah-store/index.php';
$detectedBasePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($detectedBasePath === '' || $detectedBasePath === '.') {
    $detectedBasePath = '';
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

define('BASE_PATH', $detectedBasePath);
define('BASE_URL', $scheme . '://' . $host . $detectedBasePath);

// Mode aplikasi: 'development' saat belajar/pengujian lokal, 'production' saat rilis
define('APP_ENV', 'development');

// Konfigurasi Database MySQL / MariaDB (Default XAMPP)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_toko_baju');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
