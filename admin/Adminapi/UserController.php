<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require_once __DIR__ . '/../vendor/autoload.php';
use Mpdf\Mpdf;

require_once 'BaseController.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/WalletModel.php';
require_once __DIR__ . '/../Models/TradeModel.php';

class UserController extends BaseController
{
    private $userModel;
    private $tradeModel;
    private $walletModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->userModel = new UserModel($db);
        $this->tradeModel = new TradeModel($db);
        $this->walletModel = new WalletModel($db);
    }
  public function userList()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $users = $this->userModel->getAllUser();

      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/all_users.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function activeUsers()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $users = $this->userModel->activeUsers();

      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/all_users.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function blockedUsers()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $users = $this->userModel->blockedUsers();

      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/all_users.php';
      include __DIR__ . "/../includes/footer.php";
    }
public function change_user_status()
{
    header('Content-Type: application/json');
    $userid = trim($_POST['userid'] ?? '');
    $status = trim($_POST['status'] ?? '');
    if (!$userid || $status === '') {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request!"
        ]);
        exit;
    }
    $resp = $this->userModel->change_user_status($userid, $status);
    if ($resp) {
        echo json_encode([
            "success" => true,
            "message" => "User status updated successfully!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to update user status!"
        ]);
    }
    exit;
  }
public function view_user($userid)
  {
    $loggedAdmin = $this->getLoggedAdmin();
    $tradeDetais=$this->tradeModel->getTradeDetails($userid);
    $wallethistory=$this->walletModel->getTransactionDetails($userid);
    $userdetails=$this->userModel->getUserDetails($userid);
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/user_details.php';
    include __DIR__ . "/../includes/footer.php";
  }
public function exportUserExcel()
{
    $users = $this->userModel->getAllUser();
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'User ID');
    $sheet->setCellValue('B1', 'User Name');
    $sheet->setCellValue('C1', 'Email');
    $sheet->setCellValue('D1', 'Balance');
    $sheet->setCellValue('E1', 'Status');

    // Data rows
    $rowNum = 2;
    foreach ($users as $user) {
        $statusText = ($user['status'] == 1) ? 'Active' : (($user['status'] == 2) ? 'Inactive' : 'Blocked');

        $sheet->setCellValue('A'.$rowNum, $user['userid']);
        $sheet->setCellValue('B'.$rowNum, $user['username']);
        $sheet->setCellValue('C'.$rowNum, $user['email']);
        $sheet->setCellValue('D'.$rowNum, $user['balance']);
        $sheet->setCellValue('E'.$rowNum, $statusText);

        $rowNum++;
    }
    $sheet->getStyle('A1:E1')->getFont()->setBold(true);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(30);
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="UsersReport.xlsx"');
    $writer->save("php://output");
    exit;
}

public function generateUserPdf()
{
    $users = $this->userModel->getAllUser();
    $filename = 'UsersReport.pdf';
    $viewFile = __DIR__ . '/../views/users_pdf.php';
    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => __DIR__ . '/../tmp'
    ]);
    ob_start();
    include $viewFile;
    $html = ob_get_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output($filename, 'I');
}


}
?>
