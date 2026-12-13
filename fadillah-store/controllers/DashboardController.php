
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
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // Statistik Dashboard
        $statistics = $this->dashboard->getStatistics();

        // Produk dengan stok menipis
        $lowStockProducts = $this->dashboard->getLowStockProducts();

        // Transaksi terbaru
        $latestSales = $this->dashboard->getLatestSales();

        // Data grafik berdasarkan periode
        $salesChartData = [
            'daily' => $this->dashboard->getSalesChartData('daily'),
            'weekly' => $this->dashboard->getSalesChartData('weekly'),
            'monthly' => $this->dashboard->getSalesChartData('monthly'),
            'yearly' => $this->dashboard->getSalesChartData('yearly')
        ];

        require __DIR__ . '/../views/dashboard/index.php';
    }
}
