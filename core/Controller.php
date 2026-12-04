<?php
/**
 * Base Controller MVC — FADILLAH STORE
 * Lokasi: app/core/Controller.php
 */

declare(strict_types=1);

class Controller
{
    /**
     * Merender file view beserta layout (atau tanpa layout jika $layout === null).
     */
    protected function view(string $viewPath, array $data = [], ?string $layout = 'main'): void
    {
        $viewFile = __DIR__ . '/../views/' . ltrim($viewPath, '/') . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException('File tampilan tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            clear_old();
            return;
        }

        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new RuntimeException('File layout tidak ditemukan.');
        }

        require $layoutFile;
        clear_old();
    }

    /**
     * Memastikan request menggunakan metode HTTP POST.
     */
    protected function requirePost(string $fallbackPath = ''): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            if ($fallbackPath !== '') {
                set_flash('danger', 'Metode permintaan tidak valid.');
                redirect($fallbackPath);
            }
            exit('Metode tidak diizinkan.');
        }
    }

    /**
     * Memvalidasi token CSRF pada form yang mengubah data.
     */
    protected function requireValidCsrf(string $redirectPath): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!verify_csrf(is_string($token) ? $token : null)) {
            set_flash('danger', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi kembali.');
            redirect($redirectPath);
        }
    }
}
