<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReportController extends Controller
{
    private Report $reportModel;
    private array $currentUser;

    public function __construct()
    {
        $this->currentUser = Auth::requireRole('admin');
        $this->reportModel = new Report();
    }

    private function dateFilters(): array
    {
        $preset = (string) ($_GET['preset'] ?? 'this_month');
        $month = (string) ($_GET['month'] ?? date('Y-m'));

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $today = date('Y-m-d');

        switch ($preset) {
            case 'today':
                $start = $today;
                $end = $today;
                $label = 'Hari ini';

                break;

            case 'yesterday':
                $start = date('Y-m-d', strtotime('-1 day'));
                $end = $start;
                $label = 'Kemarin';

                break;

            case 'last_7_days':
                $start = date('Y-m-d', strtotime('-6 days'));
                $end = $today;
                $label = '7 hari terakhir';

                break;

            case 'month':
                $start = $month . '-01';
                $end = date('Y-m-t', strtotime($start));
                $label = date('F Y', strtotime($start));

                break;

            case 'custom':
                $start = (string) ($_GET['start_date'] ?? date('Y-m-01'));
                $end = (string) ($_GET['end_date'] ?? $today);

                if (!strtotime($start) || !strtotime($end) || $start > $end) {
                    $start = date('Y-m-01');
                    $end = $today;
                }

                $label = date('d/m/Y', strtotime($start))
                    . ' - ' . date('d/m/Y', strtotime($end));

                break;

            case 'this_month':
            default:
                $preset = 'this_month';
                $start = date('Y-m-01');
                $end = $today;
                $label = date('F Y');

                break;
        }

        return [
            'preset' => $preset,
            'month' => $month,
            'start_date' => $start,
            'end_date' => $end,
            'period_label' => $label,
        ];
    }

    private function pageData(array $data = []): array
    {
        return array_merge([
            'currentUser' => $this->currentUser,
            'activeMenu' => 'reports',
        ], $data);
    }

    /**
     * Ringkasan laporan dan grafik.
     */
    public function index(): void
    {
        $range = (string) ($_GET['chart_range'] ?? '7_days');

        $ranges = [
            '7_days' => 7,
            '14_days' => 14,
            '30_days' => 30,
            'this_month' => 0,
        ];

        if (!array_key_exists($range, $ranges)) {
            $range = '7_days';
        }

        if ($range === 'this_month') {
            $startDate = date('Y-m-01');
        } else {
            $startDate = date(
                'Y-m-d',
                strtotime('-' . ($ranges[$range] - 1) . ' days')
            );
        }

        $endDate = date('Y-m-d');

        $summary = $this->reportModel->getDashboardReportSummary();

        $chartSeries = $this->reportModel->getRevenueAndProfitSeries(
            $startDate,
            $endDate
        );

        $this->view('reports/index', $this->pageData([
            'pageTitle' => 'Ringkasan Laporan',
            'summary' => $summary,
            'chartSeries' => $chartSeries,
            'chartPeriod' => $range,
            'chartRange' => $range,
            'useChartJs' => true,
        ]));
    }

    /**
     * Laporan penjualan.
     */
    public function sales(): void
    {
        $filters = $this->dateFilters();

        $cashierId = (int) ($_GET['cashier_id'] ?? 0);

        if ($cashierId > 0) {
            $filters['cashier_id'] = $cashierId;
        }

        $result = $this->reportModel->getSalesReport($filters, 1, 15);

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->reportModel->getSalesReport(
            $filters,
            $page,
            15
        );

        $this->view('reports/sales', $this->pageData([
            'pageTitle' => 'Laporan Penjualan',
            'result' => $result,
            'filters' => $filters,
            'cashiers' => $this->reportModel->getCashierFilterOptions(),
        ]));
    }

    /**
     * Laporan produk terlaris.
     */
    public function topProducts(): void
    {
        $filters = $this->dateFilters();

        $result = $this->reportModel->getTopProductsReport($filters);

        $this->view('reports/top_products', $this->pageData([
            'pageTitle' => 'Produk Terlaris',
            'result' => $result,
            'filters' => $filters,
        ]));
    }

    /**
     * Laporan stok barang.
     */
    public function stocks(): void
    {
        $filters = [
            'category_id' => (int) ($_GET['category_id'] ?? 0),
            'stock_status' => (string) ($_GET['stock_status'] ?? 'all'),
        ];

        if (!in_array($filters['stock_status'], ['all', 'available', 'low', 'out'], true)) {
            $filters['stock_status'] = 'all';
        }

        $result = $this->reportModel->getStockReport($filters);

        $this->view('reports/stocks', $this->pageData([
            'pageTitle' => 'Laporan Stok Barang',
            'result' => $result,
            'filters' => $filters,
        ]));
    }

    /**
     * Laporan pergerakan stok.
     */
    public function stockMovements(): void
    {
        $filters = $this->dateFilters();

        $movementType = (string) ($_GET['movement_type'] ?? 'all');

        if (!in_array($movementType, ['all', 'IN', 'OUT', 'ADJUSTMENT'], true)) {
            $movementType = 'all';
        }

        $filters['movement_type'] = $movementType;
        $filters['product_id'] = (int) ($_GET['product_id'] ?? 0);

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->reportModel->getStockMovementsReport(
            $filters,
            $page,
            20
        );

        $this->view('reports/stock_movement', $this->pageData([
            'pageTitle' => 'Pergerakan Stok',
            'result' => $result,
            'filters' => $filters,
            'products' => $this->reportModel->getProductFilterOptions(),
        ]));
    }

    /**
     * Membuat spreadsheet Excel.
     */
    private function createExcel(string $title, array $headers, array $rows, string $filename): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));

        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->setCellValue('A1', $title);
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '14243A'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        $headerRow = 3;

        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . $headerRow, $header);
        }

        $lastHeaderColumn = $lastColumn;

        $sheet->getStyle("A{$headerRow}:{$lastHeaderColumn}{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '263D59'],
            ],
        ]);

        $rowNumber = 4;

        foreach ($rows as $row) {
            foreach (array_values($row) as $index => $value) {
                $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                $sheet->setCellValue($column . $rowNumber, $value);
            }

            $rowNumber++;
        }

        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A4');

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');

        $spreadsheet->disconnectWorksheets();
        exit;
    }

    /**
     * Ekspor laporan penjualan ke Excel.
     */
    public function exportSalesExcel(): void
    {
        $filters = $this->dateFilters();

        $cashierId = (int) ($_GET['cashier_id'] ?? 0);

        if ($cashierId > 0) {
            $filters['cashier_id'] = $cashierId;
        }

        $result = $this->reportModel->getSalesReport($filters, 1, 10000);

        $rows = [];

        foreach ($result['items'] as $index => $item) {
            $rows[] = [
                $index + 1,
                $item['invoice'] ?? '',
                $item['transaction_date'] ?? '',
                $item['user'] ?? '',
                $item['payment_method'] ?? '',
                $item['total_units'] ?? $item['total_items'] ?? 0,
                $item['total_amount'] ?? 0,
            ];
        }

        $this->createExcel(
            'LAPORAN PENJUALAN FADILLAH STORE',
            ['No', 'Invoice', 'Tanggal', 'Kasir', 'Pembayaran', 'Jumlah Item', 'Total Penjualan'],
            $rows,
            'Laporan_Penjualan_' . $filters['start_date'] . '_' . $filters['end_date'] . '.xlsx'
        );
    }

    /**
     * Ekspor laporan stok ke Excel.
     */
    public function exportStocksExcel(): void
    {
        $filters = [
            'category_id' => (int) ($_GET['category_id'] ?? 0),
            'stock_status' => (string) ($_GET['stock_status'] ?? 'all'),
        ];

        $result = $this->reportModel->getStockReport($filters);

        $rows = [];

        foreach ($result['items'] as $index => $item) {
            $stock = (int) ($item['stock'] ?? 0);
            $minimum = (int) ($item['minimum_stock'] ?? 0);

            $status = $stock <= 0
                ? 'HABIS'
                : ($stock <= $minimum ? 'MENIPIS' : 'AMAN');

            $rows[] = [
                $index + 1,
                $item['sku'] ?? '',
                $item['product_code'] ?? '',
                $item['product_name'] ?? '',
                $item['category_name'] ?? '',
                $item['color'] ?? '',
                $item['size'] ?? '',
                $item['cost_price'] ?? 0,
                $item['selling_price'] ?? 0,
                $stock,
                $status,
            ];
        }

        $this->createExcel(
            'LAPORAN STOK BARANG FADILLAH STORE',
            ['No', 'SKU', 'Kode Produk', 'Nama Produk', 'Kategori', 'Warna', 'Ukuran', 'Harga Beli', 'Harga Jual', 'Stok', 'Status'],
            $rows,
            'Laporan_Stok_' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Menghasilkan dokumen PDF dari HTML.
     */
    private function sendPdf(string $title, string $html, string $filename): void
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    /**
     * Ekspor laporan penjualan ke PDF.
     */
    public function exportSalesPdf(): void
    {
        $filters = $this->dateFilters();

        $cashierId = (int) ($_GET['cashier_id'] ?? 0);

        if ($cashierId > 0) {
            $filters['cashier_id'] = $cashierId;
        }

        $result = $this->reportModel->getSalesReport($filters, 1, 10000);

        $html = '<h2 style="text-align:center">FADILLAH STORE</h2>';
        $html .= '<h3 style="text-align:center">Laporan Penjualan</h3>';
        $html .= '<p>Periode: ' . htmlspecialchars($filters['period_label']) . '</p>';
        $html .= '<table width="100%" border="1" cellspacing="0" cellpadding="5">';
        $html .= '<tr><th>No</th><th>Invoice</th><th>Tanggal</th><th>Kasir</th><th>Pembayaran</th><th>Jumlah Item</th><th>Total</th></tr>';

        foreach ($result['items'] as $index => $item) {
            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['invoice'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['transaction_date'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['user'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['payment_method'] ?? '')) . '</td>';
            $html .= '<td>' . (int) ($item['total_units'] ?? $item['total_items'] ?? 0) . '</td>';
            $html .= '<td>Rp ' . number_format((float) ($item['total_amount'] ?? 0), 0, ',', '.') . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';

        $this->sendPdf(
            'Laporan Penjualan',
            $html,
            'Laporan_Penjualan_' . date('Ymd') . '.pdf'
        );
    }

    /**
     * Ekspor laporan stok ke PDF.
     */
    public function exportStocksPdf(): void
    {
        $filters = [
            'category_id' => (int) ($_GET['category_id'] ?? 0),
            'stock_status' => (string) ($_GET['stock_status'] ?? 'all'),
        ];

        $result = $this->reportModel->getStockReport($filters);

        $html = '<h2 style="text-align:center">FADILLAH STORE</h2>';
        $html .= '<h3 style="text-align:center">Laporan Stok Barang</h3>';
        $html .= '<p>Tanggal cetak: ' . date('d/m/Y H:i') . '</p>';
        $html .= '<table width="100%" border="1" cellspacing="0" cellpadding="5">';
        $html .= '<tr><th>No</th><th>Kode</th><th>Produk</th><th>Kategori</th><th>Warna</th><th>Ukuran</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th></tr>';

        foreach ($result['items'] as $index => $item) {
            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['product_code'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['product_name'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['category_name'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['color'] ?? '')) . '</td>';
            $html .= '<td>' . htmlspecialchars((string) ($item['size'] ?? '')) . '</td>';
            $html .= '<td>Rp ' . number_format((float) ($item['cost_price'] ?? 0), 0, ',', '.') . '</td>';
            $html .= '<td>Rp ' . number_format((float) ($item['selling_price'] ?? 0), 0, ',', '.') . '</td>';
            $html .= '<td>' . (int) ($item['stock'] ?? 0) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';

        $this->sendPdf(
            'Laporan Stok',
            $html,
            'Laporan_Stok_' . date('Ymd') . '.pdf'
        );
    }
}
