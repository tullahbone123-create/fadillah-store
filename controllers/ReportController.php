
<?php

require_once __DIR__ . '/../models/Report.php';

class ReportController
{
    private $reportModel;

    public function __construct($db)
    {
        // Memastikan pengguna sudah login
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $this->reportModel = new Report($db);
    }

    /**
     * Halaman Laporan Penjualan
     */
    public function sales()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date'] ?? date('Y-m-d');

        $salesReport = $this->reportModel->getSalesReport(
            $startDate,
            $endDate
        );

        $summary = $this->reportModel->getSalesSummary(
            $startDate,
            $endDate
        );

        require __DIR__ . '/../views/reports/sales.php';
    }

    /**
     * Halaman Laporan Stok
     */
    public function stock()
    {
        $stockReport = $this->reportModel->getStockReport();

        require __DIR__ . '/../views/reports/stock.php';
    }

    /**
     * Ekspor Laporan Penjualan ke Excel
     */
    public function exportSalesExcel()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date'] ?? date('Y-m-d');

        $salesReport = $this->reportModel->getSalesReport(
            $startDate,
            $endDate
        );

        $summary = $this->reportModel->getSalesSummary(
            $startDate,
            $endDate
        );

        $filename = "Laporan_Penjualan_Fadillah_Store_{$startDate}_sd_{$endDate}.xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";

        echo "
            <tr>
                <th colspan='7'>LAPORAN PENJUALAN - FADILLAH STORE (LEWA-LEWA)</th>
            </tr>
            <tr>
                <th colspan='7'>
                    Periode: " . htmlspecialchars($startDate) . "
                    s/d " . htmlspecialchars($endDate) . "
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Total Item</th>
                <th>Total Belanja (Rp)</th>
            </tr>
        ";

        $no = 1;

        foreach ($salesReport as $row) {
            echo "
                <tr>
                    <td>" . $no++ . "</td>
                    <td>" . htmlspecialchars($row['invoice_number']) . "</td>
                    <td>" . date('d/m/Y H:i', strtotime($row['sale_date'])) . "</td>
                    <td>" . htmlspecialchars($row['cashier_name']) . "</td>
                    <td>" . strtoupper(htmlspecialchars($row['payment_method'])) . "</td>
                    <td>" . (int) $row['total_items'] . "</td>
                    <td>" . (float) $row['total_amount'] . "</td>
                </tr>
            ";
        }

        echo "
            <tr>
                <th colspan='6' style='text-align:right;'>
                    TOTAL PENDAPATAN
                </th>
                <th>" . (float) ($summary['total_revenue'] ?? 0) . "</th>
            </tr>
        ";

        echo "</table>";
        exit;
    }

    /**
     * Ekspor Laporan Stok ke Excel
     */
    public function exportStockExcel()
    {
        $stockReport = $this->reportModel->getStockReport();
        $tanggal = date('Y-m-d');

        $filename = "Laporan_Stok_Fadillah_Store_{$tanggal}.xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";

        echo "
            <tr>
                <th colspan='8'>
                    LAPORAN STOK BARANG - FADILLAH STORE (LEWA-LEWA)
                </th>
            </tr>
            <tr>
                <th colspan='8'>
                    Dicetak pada: " . date('d/m/Y H:i') . "
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga Beli (Rp)</th>
                <th>Harga Jual (Rp)</th>
                <th>Sisa Stok</th>
                <th>Status</th>
            </tr>
        ";

        $no = 1;

        foreach ($stockReport as $row) {
            $status = (
                $row['stock'] <= $row['minimum_stock']
            ) ? 'MENIPIS' : 'AMAN';

            echo "
                <tr>
                    <td>" . $no++ . "</td>
                    <td>" . htmlspecialchars($row['product_code']) . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['category_name']) . "</td>
                    <td>" . (float) $row['purchase_price'] . "</td>
                    <td>" . (float) $row['selling_price'] . "</td>
                    <td>" . (int) $row['stock'] . "</td>
                    <td>" . $status . "</td>
                </tr>
            ";
        }

        echo "</table>";
        exit;
    }

    /**
     * Cetak / Simpan PDF Laporan Penjualan
     */
    public function printSalesPdf()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date'] ?? date('Y-m-d');

        $salesReport = $this->reportModel->getSalesReport(
            $startDate,
            $endDate
        );

        $summary = $this->reportModel->getSalesSummary(
            $startDate,
            $endDate
        );

        require __DIR__ . '/../views/reports/print_sales.php';
    }

    /**
     * Cetak / Simpan PDF Laporan Stok
     */
    public function printStockPdf()
    {
        $stockReport = $this->reportModel->getStockReport();

        require __DIR__ . '/../views/reports/print_stock.php';
    }
}
