
<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $user;

    public function __construct(PDO $db)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // Khusus admin
        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            exit('Akses ditolak. Halaman ini hanya untuk admin.');
        }

        $this->user = new User($db);
    }

    // Validasi CSRF
    private function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Permintaan tidak valid.');
        }
    }

    // Menampilkan daftar pengguna
    public function index(): void
    {
        $users = $this->user->getAll();

        require __DIR__ . '/../views/users/index.php';
    }

    // Form tambah pengguna
    public function create(): void
    {
        require __DIR__ . '/../views/users/create.php';
    }

    // Menyimpan pengguna baru
    public function store(): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (
            $name === '' ||
            $username === '' ||
            $password === '' ||
            !in_array($role, ['admin', 'staff'], true)
        ) {
            $_SESSION['errors'] = ['Semua data wajib diisi dengan benar.'];
            header('Location: index.php?page=users&action=create');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['errors'] = ['Password minimal 8 karakter.'];
            header('Location: index.php?page=users&action=create');
            exit;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['errors'] = ['Format email tidak valid.'];
            header('Location: index.php?page=users&action=create');
            exit;
        }

        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $this->user->create(
                $name,
                $username,
                $email !== '' ? $email : null,
                $hashedPassword,
                $role
            );

            $_SESSION['success'] = 'Pengguna berhasil ditambahkan.';
            header('Location: index.php?page=users');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['errors'] = [
                    'Username atau email sudah digunakan.'
                ];
            } else {
                throw $e;
            }

            header('Location: index.php?page=users&action=create');
            exit;
        }
    }

    // Form edit pengguna
    public function edit(int $id): void
    {
        $userData = $this->user->findById($id);

        if (!$userData) {
            http_response_code(404);
            exit('Pengguna tidak ditemukan.');
        }

        require __DIR__ . '/../views/users/edit.php';
    }

    // Memperbarui data pengguna
    public function update(int $id): void
    {
        $this->validateCsrf();

        $userData = $this->user->findById($id);

        if (!$userData) {
            http_response_code(404);
            exit('Pengguna tidak ditemukan.');
        }

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';

        if (
            $name === '' ||
            $username === '' ||
            !in_array($role, ['admin', 'staff'], true)
        ) {
            $_SESSION['errors'] = ['Data pengguna tidak valid.'];
            header("Location: index.php?page=users&action=edit&id=$id");
            exit;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['errors'] = ['Format email tidak valid.'];
            header("Location: index.php?page=users&action=edit&id=$id");
            exit;
        }

        // Admin tidak boleh mengubah role akunnya sendiri
        if (
            $id === (int) $_SESSION['user']['id'] &&
            $role !== 'admin'
        ) {
            $_SESSION['errors'] = [
                'Role akun admin yang sedang digunakan tidak dapat diubah.'
            ];

            header("Location: index.php?page=users&action=edit&id=$id");
            exit;
        }

        try {
            $this->user->update(
                $id,
                $name,
                $username,
                $email !== '' ? $email : null,
                $role
            );

            // Perbarui identitas session jika admin mengedit dirinya
            if ($id === (int) $_SESSION['user']['id']) {
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['username'] = $username;
            }

            $_SESSION['success'] = 'Data pengguna berhasil diperbarui.';
            header('Location: index.php?page=users');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['errors'] = [
                    'Username atau email sudah digunakan.'
                ];
            } else {
                throw $e;
            }

            header("Location: index.php?page=users&action=edit&id=$id");
            exit;
        }
    }

    // Mengaktifkan atau menonaktifkan akun
    public function toggle(int $id): void
    {
        $this->validateCsrf();

        if ($id === (int) $_SESSION['user']['id']) {
            $_SESSION['errors'] = [
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            ];

            header('Location: index.php?page=users');
            exit;
        }

        $userData = $this->user->findById($id);

        if (!$userData) {
            http_response_code(404);
            exit('Pengguna tidak ditemukan.');
        }

        $newStatus = (int) !$userData['is_active'];

        $this->user->setActive($id, $newStatus);

        $_SESSION['success'] = $newStatus
            ? 'Akun berhasil diaktifkan.'
            : 'Akun berhasil dinonaktifkan.';

        header('Location: index.php?page=users');
        exit;
    }
}
