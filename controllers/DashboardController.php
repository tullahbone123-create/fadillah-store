
<?php

require_once __DIR__ . '/../models/Dashboard.php';

class DashboardController
{
    private Dashboard $dashboard;

    public function __construct(PDO $db)
    {
        $this->dashboard = new Dashboard($db);
    }

    public function index(): void
    {
        // Pastikan pengguna sudah login
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // Ambil data untuk Dashboard
        $statistics = $this->dashboard->getStatistics();
        $lowStockProducts = $this->dashboard->getLowStockProducts();
        $latestSales = $this->dashboard->getLatestSales();

        // Tampilkan halaman Dashboard
        require __DIR__ . '/../views/dashboard/index.php';
    }
}
