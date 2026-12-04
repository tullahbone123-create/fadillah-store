<?php
/**
 * Controller Manajemen Akun Kasir (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/controllers/UserController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Menampilkan daftar akun kasir dan pencarian.
     */
    public function index(): void
    {
        $currentUser = Auth::requireRole('admin');
        $search = trim((string) ($_GET['q'] ?? ''));
        $cashiers = $this->userModel->getAllCashiers($search);

        $this->view('users/index', [
            'pageTitle'   => 'Manajemen Akun Kasir',
            'activeMenu'  => 'users',
            'currentUser' => $currentUser,
            'cashiers'    => $cashiers,
            'search'      => $search,
        ]);
    }

    /**
     * Menampilkan form tambah akun kasir.
     */
    public function create(): void
    {
        $currentUser = Auth::requireRole('admin');

        $this->view('users/create', [
            'pageTitle'   => 'Tambah Akun Kasir',
            'activeMenu'  => 'users',
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * Menyimpan akun kasir baru ke database.
     */
    public function store(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('users');
        $this->requireValidCsrf('users/create');

        $name = trim((string) ($_POST['name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirmation'] ?? '');
        $isActive = (int) ($_POST['is_active'] ?? 1) === 1 ? 1 : 0;

        $errors = $this->validateCashierInput($name, $username, $password, $passwordConfirm, true);

        if ($this->userModel->usernameExists($username)) {
            $errors[] = 'Username "' . $username . '" sudah digunakan. Silakan pilih username lain.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('users/create');
        }

        $this->userModel->createCashier($name, $username, $password, $isActive);
        set_flash('success', 'Akun kasir "' . $name . '" berhasil ditambahkan.');
        redirect('users');
    }

    /**
     * Menampilkan form edit akun kasir.
     */
    public function edit(): void
    {
        $currentUser = Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);

        $cashier = $this->userModel->findById($id);
        if ($cashier === null || $cashier['role'] !== 'kasir') {
            set_flash('danger', 'Data akun kasir tidak ditemukan.');
            redirect('users');
        }

        $this->view('users/edit', [
            'pageTitle'   => 'Edit Akun Kasir',
            'activeMenu'  => 'users',
            'currentUser' => $currentUser,
            'cashier'     => $cashier,
        ]);
    }

    /**
     * Memperbarui data akun kasir (nama, username, status aktif, password opsional).
     */
    public function update(): void
    {
        $currentUser = Auth::requireRole('admin');
        $this->requirePost('users');

        $id = (int) ($_POST['id'] ?? 0);
        $this->requireValidCsrf('users/edit?id=' . $id);

        $existing = $this->userModel->findById($id);
        if ($existing === null || $existing['role'] !== 'kasir') {
            set_flash('danger', 'Akun kasir tidak ditemukan.');
            redirect('users');
        }

        if ($id === (int) $currentUser['id']) {
            set_flash('danger', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            redirect('users');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirmation'] ?? '');
        $isActive = (int) ($_POST['is_active'] ?? 0) === 1 ? 1 : 0;

        $requirePassword = ($password !== '' || $passwordConfirm !== '');
        $errors = $this->validateCashierInput($name, $username, $password, $passwordConfirm, $requirePassword);

        if ($this->userModel->usernameExists($username, $id)) {
            $errors[] = 'Username "' . $username . '" sudah digunakan oleh akun lain.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('users/edit?id=' . $id);
        }

        $this->userModel->updateCashier(
            $id,
            $name,
            $username,
            $isActive,
            $requirePassword ? $password : null
        );

        set_flash('success', 'Data akun kasir "' . $name . '" berhasil diperbarui.');
        redirect('users');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun kasir.
     */
    public function toggleStatus(): void
    {
        $currentUser = Auth::requireRole('admin');
        $this->requirePost('users');
        $this->requireValidCsrf('users');

        $id = (int) ($_POST['id'] ?? 0);
        $target = $this->userModel->findById($id);

        if ($target === null) {
            set_flash('danger', 'Akun pengguna tidak ditemukan.');
            redirect('users');
        }

        if ($id === (int) $currentUser['id']) {
            set_flash('danger', 'Admin tidak diperbolehkan menonaktifkan akunnya sendiri.');
            redirect('users');
        }

        if ($target['role'] === 'admin' && $this->userModel->countActiveAdmins($id) < 1) {
            set_flash('danger', 'Tidak dapat menonaktifkan satu-satunya akun administrator aktif.');
            redirect('users');
        }

        if ($target['role'] !== 'kasir') {
            set_flash('danger', 'Halaman ini hanya mengelola akun kasir.');
            redirect('users');
        }

        $newStatus = (int) $target['is_active'] === 1 ? 0 : 1;
        $this->userModel->setActiveStatus($id, $newStatus);

        $statusLabel = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
        set_flash('success', 'Akun kasir "' . $target['name'] . '" berhasil ' . $statusLabel . '.');
        redirect('users');
    }

    /**
     * Validasi server-side untuk input akun kasir.
     */
    private function validateCashierInput(
        string $name,
        string $username,
        string $password,
        string $passwordConfirm,
        bool $requirePassword
    ): array {
        $errors = [];

        if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
            $errors[] = 'Nama lengkap harus diisi antara 3 sampai 100 karakter.';
        }

        if (!preg_match('/^[a-zA-Z0-9._-]{4,50}$/', $username)) {
            $errors[] = 'Username harus 4–50 karakter dan hanya boleh huruf, angka, titik, garis bawah, atau tanda hubung.';
        }

        if ($requirePassword) {
            if (strlen($password) < 6) {
                $errors[] = 'Kata sandi minimal 6 karakter.';
            }
            if ($password !== $passwordConfirm) {
                $errors[] = 'Konfirmasi kata sandi tidak cocok.';
            }
        }

        return $errors;
    }
}
