
<?php

require_once __DIR__ . '/../models/Category.php';

class CategoryController
{
    private PDO $db;
    private Category $category;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->category = new Category($db);
    }

    // Memastikan pengguna sudah login
    private function checkLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    // Memeriksa token CSRF
    private function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            empty($token) ||
            empty($sessionToken) ||
            !hash_equals($sessionToken, $token)
        ) {
            header('Location: index.php?page=categories&status=csrf');
            exit;
        }
    }

    // Mengambil ID kategori dari GET atau POST
    private function validId(): int
    {
        $id = $_POST['id'] ?? $_GET['id'] ?? null;

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id < 1) {
            header('Location: index.php?page=categories&status=invalid');
            exit;
        }

        return (int) $id;
    }

    // Menampilkan seluruh kategori
    public function index(): void
    {
        $this->checkLogin();

        $categories = $this->category->getAll();

        require __DIR__ . '/../views/categories/index.php';
    }

    // Menampilkan halaman tambah kategori
    public function create(): void
    {
        $this->checkLogin();

        $error = '';

        require __DIR__ . '/../views/categories/create.php';
    }

    // Menyimpan kategori baru
    public function store(): void
    {
        $this->checkLogin();
        $this->checkCsrf();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            header('Location: index.php?page=category-create&status=empty');
            exit;
        }

        try {
            $this->category->create(
                $name,
                $description !== '' ? $description : null
            );

            header('Location: index.php?page=categories&status=created');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?page=category-create&status=duplicate');
                exit;
            }

            throw $e;
        }
    }

    // Menampilkan halaman edit kategori
    public function edit(): void
    {
        $this->checkLogin();

        $id = $this->validId();

        $category = $this->category->findById($id);

        if (!$category) {
            header('Location: index.php?page=categories&status=notfound');
            exit;
        }

        $error = '';

        require __DIR__ . '/../views/categories/edit.php';
    }

    // Memperbarui kategori
    public function update(): void
    {
        $this->checkLogin();
        $this->checkCsrf();

        $id = $this->validId();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            header('Location: index.php?page=category-edit&id=' . $id . '&status=empty');
            exit;
        }

        $existingCategory = $this->category->findById($id);

        if (!$existingCategory) {
            header('Location: index.php?page=categories&status=notfound');
            exit;
        }

        try {
            $this->category->update(
                $id,
                $name,
                $description !== '' ? $description : null
            );

            header('Location: index.php?page=categories&status=updated');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?page=category-edit&id=' . $id . '&status=duplicate');
                exit;
            }

            throw $e;
        }
    }

    // Menghapus kategori
    public function delete(): void
    {
        $this->checkLogin();
        $this->checkCsrf();

        $id = $this->validId();

        try {
            $this->category->delete($id);

            header('Location: index.php?page=categories&status=deleted');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?page=categories&status=used');
                exit;
            }

            throw $e;
        }
    }
}
