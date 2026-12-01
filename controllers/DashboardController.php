<?php

require_once __DIR__ . '/../models/Dashboard.php';

class DashboardController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $dashboard = new Dashboard();

        $statistics = $dashboard->getStatistics();
        $lowStockProducts = $dashboard->getLowStockProducts();
        $latestSales = $dashboard->getLatestSales();

        require __DIR__ . '/../views/dashboard/index.php';
    }
}