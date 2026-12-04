<?php
/**
 * Fungsi Pembantu Global — FADILLAH STORE
 * Lokasi: app/core/Helpers.php
 */

declare(strict_types=1);

/**
 * Mengamankan output HTML dari serangan XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Menghasilkan URL lengkap berdasarkan path rute aplikasi.
 */
function base_url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    if ($cleanPath === '') {
        return BASE_PATH === '' ? '/' : BASE_PATH . '/';
    }
    return BASE_PATH . '/' . $cleanPath;
}

/**
 * Menghasilkan URL aset statis di dalam folder public/.
 */
function asset_url(string $path = ''): string
{
    return base_url('public/' . ltrim($path, '/'));
}

/**
 * Mengalihkan pengguna ke URL aplikasi tertentu dan menghentikan eksekusi.
 */
function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Menyimpan pesan notifikasi sementara (flash message) di session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message,
    ];
}

/**
 * Mengambil lalu menghapus flash message dari session.
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Menyimpan input form lama saat validasi gagal.
 */
function set_old(array $data): void
{
    unset($data['password'], $data['password_confirmation'], $data['csrf_token']);
    $_SESSION['old_input'] = $data;
}

/**
 * Mengambil nilai input form lama yang aman untuk ditampilkan kembali.
 */
function old(string $key, string $default = ''): string
{
    $value = $_SESSION['old_input'][$key] ?? $default;
    return is_scalar($value) ? (string) $value : $default;
}

/**
 * Menghapus cache input form lama setelah halaman dirender.
 */
function clear_old(): void
{
    unset($_SESSION['old_input']);
}

/**
 * Menghasilkan atau mengambil token CSRF yang aktif pada session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/**
 * Menghasilkan input hidden HTML untuk token CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Memvalidasi token CSRF secara aman terhadap timing attack.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

/**
 * Format angka ke format mata uang Rupiah (contoh: Rp75.000).
 */
function format_rupiah(float|int|string $amount): string
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

/**
 * Format tanggal ke format Indonesia (contoh: 26 November 2026).
 */
function format_tanggal_indo(string $datetime, bool $withTime = false): string
{
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return '-';
    }

    $bulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $hari = date('j', $timestamp);
    $namaBulan = $bulan[(int) date('n', $timestamp)] ?? '';
    $tahun = date('Y', $timestamp);

    if ($withTime) {
        return sprintf('%s %s %s, %s', $hari, $namaBulan, $tahun, date('H:i', $timestamp));
    }

    return sprintf('%s %s %s', $hari, $namaBulan, $tahun);
}
