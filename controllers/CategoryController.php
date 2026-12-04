<?php
/**
 * Controller Manajemen Kategori Pakaian (Khusus Admin) — FADILLAH STORE
 * Lokasi: app/controllers/CategoryController.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryController extends Controller
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function index(): void
    {
        $user = Auth::requireRole('admin');
        $search = trim((string) ($_GET['q'] ?? ''));
        $categories = $this->categoryModel->getAllWithProductCount($search);

        $this->view('categories/index', [
            'pageTitle'   => 'Kategori Pakaian',
            'activeMenu'  => 'categories',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Kategori Pakaian'],
            ],
            'currentUser' => $user,
            'categories'  => $categories,
            'search'      => $search,
        ]);
    }

    public function create(): void
    {
        $user = Auth::requireRole('admin');

        $this->view('categories/create', [
            'pageTitle'   => 'Tambah Kategori',
            'activeMenu'  => 'categories',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Kategori Pakaian', 'url' => base_url('categories')],
                ['label' => 'Tambah Kategori'],
            ],
            'currentUser' => $user,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('categories');
        $this->requireValidCsrf('categories/create');

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            $errors[] = 'Nama kategori harus diisi antara 2 sampai 80 karakter.';
        }
        if ($this->categoryModel->nameExists($name)) {
            $errors[] = 'Kategori "' . $name . '" sudah terdaftar.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('categories/create');
        }

        $this->categoryModel->create($name, $description);
        set_flash('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
        redirect('categories');
    }

    public function edit(): void
    {
        $user = Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->findById($id);

        if ($category === null) {
            set_flash('danger', 'Data kategori tidak ditemukan.');
            redirect('categories');
        }

        $this->view('categories/edit', [
            'pageTitle'   => 'Edit Kategori',
            'activeMenu'  => 'categories',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => base_url('dashboard/admin')],
                ['label' => 'Kategori Pakaian', 'url' => base_url('categories')],
                ['label' => 'Edit Kategori'],
            ],
            'currentUser' => $user,
            'category'    => $category,
        ]);
    }

    public function update(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('categories');

        $id = (int) ($_POST['id'] ?? 0);
        $this->requireValidCsrf('categories/edit?id=' . $id);

        $existing = $this->categoryModel->findById($id);
        if ($existing === null) {
            set_flash('danger', 'Data kategori tidak ditemukan.');
            redirect('categories');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            $errors[] = 'Nama kategori harus diisi antara 2 sampai 80 karakter.';
        }
        if ($this->categoryModel->nameExists($name, $id)) {
            $errors[] = 'Nama kategori "' . $name . '" sudah digunakan oleh kategori lain.';
        }

        if (!empty($errors)) {
            set_old($_POST);
            set_flash('danger', implode(' ', $errors));
            redirect('categories/edit?id=' . $id);
        }

        $this->categoryModel->update($id, $name, $description);
        set_flash('success', 'Kategori "' . $name . '" berhasil diperbarui.');
        redirect('categories');
    }

    public function delete(): void
    {
        Auth::requireRole('admin');
        $this->requirePost('categories');
        $this->requireValidCsrf('categories');

        $id = (int) ($_POST['id'] ?? 0);
        $category = $this->categoryModel->findById($id);

        if ($category === null) {
            set_flash('danger', 'Kategori tidak ditemukan.');
            redirect('categories');
        }

        if ($this->categoryModel->countProducts($id) > 0) {
            set_flash(
                'danger',
                'Kategori "' . $category['name'] . '" tidak dapat dihapus karena masih digunakan oleh produk.'
            );
            redirect('categories');
        }

        $this->categoryModel->delete($id);
        set_flash('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
        redirect('categories');
    }
}
