<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helpers.php';

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    /**
     * Halaman utama: arahkan pengguna sesuai status login.
     */
    public function home(): void
    {
        if (!Auth::check()) {
            redirect('/login');
        }

        $this->redirectByRole();
    }

    /**
     * Menampilkan halaman login.
     */
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirectByRole();
        }

        $pageTitle = 'Login - ' . APP_NAME;

        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Memproses autentikasi pengguna.
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (Auth::check()) {
            $this->redirectByRole();
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (!is_string($csrfToken) || !verify_csrf($csrfToken)) {
            set_flash('danger', 'Permintaan tidak valid. Silakan coba lagi.');
            redirect('/login');
        }

        if ($username === '' || $password === '') {
            set_old(['username' => $username]);
            set_flash('warning', 'Username dan kata sandi wajib diisi.');
            redirect('/login');
        }

        $account = $this->user->findByUsername($username);

        if (
            !$account ||
            !password_verify($password, $account['password'])
        ) {
            set_old(['username' => $username]);
            set_flash('danger', 'Username atau kata sandi salah.');
            redirect('/login');
        }

        if ((int) $account['is_active'] !== 1) {
            set_old(['username' => $username]);
            set_flash('danger', 'Akun ini sudah dinonaktifkan.');
            redirect('/login');
        }

        if (!in_array($account['role'], ['admin', 'kasir'], true)) {
            set_flash('danger', 'Role akun tidak dikenali.');
            redirect('/login');
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'       => (int) $account['id'],
            'name'     => $account['name'],
            'username' => $account['username'],
            'role'     => $account['role'],
        ];

        // Buat token CSRF baru setelah login.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->redirectByRole();
    }

    /**
     * Mengakhiri session pengguna.
     */
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Permintaan tidak valid.');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        redirect('/login');
    }

    /**
     * Mengarahkan pengguna berdasarkan role.
     */
    private function redirectByRole(): void
    {
        $user = Auth::user();

        if (!$user) {
            redirect('/login');
        }

        if (($user['role'] ?? '') === 'admin') {
            redirect('/dashboard/admin');
        }

        if (($user['role'] ?? '') === 'kasir') {
            redirect('/dashboard/kasir');
        }

        http_response_code(403);
        exit('Role pengguna tidak valid.');
    }
}
