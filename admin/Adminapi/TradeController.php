<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require_once __DIR__ . '/../vendor/autoload.php';
use Mpdf\Mpdf;
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/TradeModel.php';

class TradeController extends BaseController
{
    private $tradeModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->tradeModel = new TradeModel($db);
    }

  public function openOrder()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $tradeOrders = $this->tradeModel->openOrders();

      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/tradehistory.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function closeOrder()
    {
      $closedtradeOrders = $this->tradeModel->closedOrders();

      $loggedAdmin = $this->getLoggedAdmin();
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/closedtradehistory.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function pendingOrder()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $tradeOrders = $this->tradeModel->pendingOrders();
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/tradehistory.php';
      include __DIR__ . "/../includes/footer.php";
  }
public function update_swap()
{
  $loggedAdmin = $this->getLoggedAdmin();
    if (isset($_POST['swap'])) {
        $swap = (float)$_POST['swap'];
        $result = $this->tradeModel->updateSwap($swap);
        header("Location: index.php?action=openOrder");
        exit;
    } else {
        header("Location: index.php?action=openOrder");
        exit;
    }
}
public function update_single_swap()
{
    header('Content-Type: application/json');
$loggedAdmin = $this->getLoggedAdmin();
    if (isset($_POST['id'], $_POST['swap'])) {
        $id   = (int)$_POST['id'];
        $swap = (float)$_POST['swap'];

        $result = $this->tradeModel->updateSingleSwap($swap, $id);

        if ($result) {
            echo json_encode([
                "success" => true,
                "message" => "Swap updated successfully!"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Failed to update swap!"
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request!"
        ]);
    }

    exit;
}
public function generatePdf($type = 1)
{
    if ($type == 1) {
        $tradeOrders = $this->tradeModel->openOrders(); // Open orders
        $filename = 'OpenOrdersReport.pdf';
        $viewFile = __DIR__ . '/../views/open_orders_pdf.php'; // Open orders layout
    } else {
        $tradeOrders = $this->tradeModel->closedOrders(); // Closed orders
        $filename = 'ClosedOrdersReport.pdf';
        $viewFile = __DIR__ . '/../views/closed_orders_pdf.php'; // Closed orders layout
    }
    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => __DIR__ . '/../tmp'
    ]);
    ob_start();
    include $viewFile;
    $html = ob_get_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output($filename, 'I');
}
public function exportOpenOrdersExcel()
{
    $tradeOrders = $this->tradeModel->openOrders();
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header row
    $sheet->setCellValue('A1', 'OID');
    $sheet->setCellValue('B1', 'UID');
    $sheet->setCellValue('C1', 'BDate');
    $sheet->setCellValue('D1', 'Volume');
    $sheet->setCellValue('E1', 'BPrice');
    $sheet->setCellValue('F1', 'SLoss');
    $sheet->setCellValue('G1', 'TProfit');
    $sheet->setCellValue('H1', 'Swap');
    $sheet->setCellValue('I1', 'Status');

    // Data rows
    $row = 2;
    foreach ($tradeOrders as $order) {
        $sheet->setCellValue("A{$row}", $order["order_id"]);
        $sheet->setCellValue("B{$row}", $order["user_id"]);
        $sheet->setCellValue("C{$row}", $order["buy_date"]);
        $sheet->setCellValue("D{$row}", $order["volume"]);
        $sheet->setCellValue("E{$row}", $order["buy_price"]);
        $sheet->setCellValue("F{$row}", $order["stop_loss"]);
        $sheet->setCellValue("G{$row}", $order["trade_profit"]);
        $sheet->setCellValue("H{$row}", $order["swap"]);
        $sheet->setCellValue("I{$row}", "Open");
        $row++;
    }

    // Auto column width
    foreach (range('A', 'I') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Clean output buffer
    if (ob_get_length()) ob_end_clean();

    // Output as Excel file
    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="open_orders.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}

public function exportClosedOrdersExcel()
{
    $closedtradeOrders = $this->tradeModel->closedOrders();
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header row
    $sheet->setCellValue('A1', 'OID');
    $sheet->setCellValue('B1', 'UID');
    $sheet->setCellValue('C1', 'BDate');
    $sheet->setCellValue('D1', 'Volume');
    $sheet->setCellValue('E1', 'BPrice');
    $sheet->setCellValue('F1', 'Sell Price');
    $sheet->setCellValue('G1', 'SLoss');
    $sheet->setCellValue("H1", "Profit");
    $sheet->setCellValue("I1", "Comm's");
    $sheet->setCellValue('J1', 'Status');

    // Data rows
    $row = 2;
    foreach ($closedtradeOrders as $order) {
        $sheet->setCellValue("A{$row}", $order["order_id"]);
        $sheet->setCellValue("B{$row}", $order["user_id"]);
        $sheet->setCellValue("C{$row}", $order["buy_date"]);
        $sheet->setCellValue("D{$row}", $order["volume"]);
        $sheet->setCellValue("E{$row}", $order["buy_price"]);
        $sheet->setCellValue("F{$row}", $order["current_rate"]);
        $sheet->setCellValue("G{$row}", $order["stop_loss"]);
        $sheet->setCellValue("H{$row}", $order["profit"]);
        $sheet->setCellValue("I{$row}", $order["commission"]);
        $sheet->setCellValue("J{$row}", "Closed");
        $row++;
    }

    // Auto column width
    foreach (range('A', 'J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Clean output buffer
    if (ob_get_length()) ob_end_clean();

    // Output as Excel file
    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="closed_orders.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}


}
?>
