<?php
/**
 * Router URL MVC — FADILLAH STORE
 * Lokasi: app/core/Router.php
 */

declare(strict_types=1);

class Router
{
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = [$controller, $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = [$controller, $action];
    }

    private function normalizePath(string $path): string
    {
        $trimmed = trim($path, '/');
        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    /**
     * Menentukan path rute dari URL bersih (.htaccess) maupun parameter ?route=
     */
    private function resolveCurrentPath(): string
    {
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            return $this->normalizePath($_GET['route']);
        }

        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $parsedPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        if (BASE_PATH !== '' && str_starts_with($parsedPath, BASE_PATH)) {
            $parsedPath = substr($parsedPath, strlen(BASE_PATH));
        }

        if ($parsedPath === '/index.php') {
            return '/';
        }

        return $this->normalizePath((string) $parsedPath);
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = $this->resolveCurrentPath();

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            $pageTitle = 'Halaman Tidak Ditemukan (404)';
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        [$controllerName, $action] = $this->routes[$method][$path];
        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            throw new RuntimeException('Controller tidak ditemukan.');
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $action)) {
            throw new RuntimeException('Aksi controller tidak ditemukan.');
        }

        $controller->$action();
    }
}
