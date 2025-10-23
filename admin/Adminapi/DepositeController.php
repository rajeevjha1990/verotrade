<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/DepositeModel.php';
require_once __DIR__ . '/../Models/WalletModel.php';
require_once __DIR__ . '/../includes/EmailHelper.php';

class DepositeController extends BaseController
{
    private $userModel;
    private $depositeModel;
    private $walletModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->userModel = new UserModel($db);
        $this->depositeModel = new DepositeModel($db);
        $this->walletModel = new WalletModel($db);
    }

  public function walletManage()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $users = $this->userModel->getAllUser();
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/wallet_manage_form.php';
      include __DIR__ . "/../includes/footer.php";
    }
public function walletupdate()
{
    $errors = [];
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId       = $_POST['user'] ?? '';
        $amount       = $_POST['amount'] ?? '';
        $type         = $_POST['type'] ?? '';
        $payment_mode = $_POST['payment_mode'] ?? '';
        $remark       = $_POST['remark'] ?? '';

        // --- Basic validation ---
        if (empty($userId)) {
            $errors[] = "User is required.";
        }
        if ($amount === '' || !is_numeric($amount) || $amount <= 0) {
            $errors[] = "Valid amount is required.";
        }
        if (empty($type)) {
            $errors[] = "Type is required.";
        }
        if (empty($payment_mode)) {
            $errors[] = "Payment mode is required.";
        }
        if (empty($errors)) {
          if (empty($errors)) {
            if ($type === "credit" || $type === "cashback" || $type === "refund") {
              $amount = $amount; // positive
            } elseif ($type === "debit" || $type === "adjustment") {
               $amount = - $amount; // negative
             }
          $data=array(
              'wallet_user'      => $userId,
              'wallet_amount'       =>0, //$amount,
              'wallet_type'         => $type,
              'wallet_payment_mode' => $payment_mode,
              'wallet_remark'       => $remark,
          );
            $resp = $this->depositeModel->inserWallet($data);
            if ($resp) {
                $_SESSION['success'] = "Wallet update successfully!";
                header("Location: index.php?action=walletManage");
                exit;
            } else {
                $errors[] = "Insert Failed! Please try again.";
            }
          }
       }
     }
  }
  /*Deposite call function*/
  public function alldeposits()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $deposits = $this->depositeModel->alldepostis();
      $statusType="All";
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/userdeposits.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function pendingDeposite()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $deposits = $this->depositeModel->pendingDeposites();
      $statusType="Pending";
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/userdeposits.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function successDeposite()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $deposits = $this->depositeModel->successDeposites();
      $statusType="Success";
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/userdeposits.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function failedDeposite()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $deposits = $this->depositeModel->failedDeposites();
      $statusType="Failed";
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/userdeposits.php';
      include __DIR__ . "/../includes/footer.php";
    }
public function updateDepositStatus()
{
    $loggedAdmin = $this->getLoggedAdmin();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !isset($_POST['id'], $_POST['userid'], $_POST['requsd'], $_POST['status'])) {
        $_SESSION['error_message'] = "Invalid request!";
        header("Location: index.php?action=alldeposits");
        exit;
    }

    $userid =  $_POST['userid'];
    $id     = (int)$_POST['id'];
    $requsd = (float)$_POST['requsd'];
    $status = (int)$_POST['status'];

    $result = false;
    $emailStatus = true; // Assume email sent successfully
    $emailError = '';

    if ($status === 1) {
        // Check current balance
        $currentBalance = $this->userModel->getUserBalance($userid);
        if ($currentBalance === false) {
            $_SESSION['error_message'] = "User balance not found!";
            header("Location: index.php?action=alldeposits");
            exit;
        }

        // Update deposit status
        if ($this->depositeModel->updateDipositeStatus($id, $status)) {

            $newBalance = $currentBalance + $requsd;

            // Update user balance
            if ($this->userModel->updateDepositeBalance($userid, $newBalance)) {

                // Create unique TRX ID
                $trxId = $userid . "_" . strtoupper(uniqid() . mt_rand(1000, 9999));

                // Insert wallet transaction
                $data = [
                    'userid'       => $userid,
                    'amount'       =>0, //$requsd,
                    'post_balance' => $newBalance,
                    'trx_type'     => "+",
                    'trx'          => $trxId,
                    'date'         => date("Y-m-d H:i:s"),
                    'remark'       => "Deposit request accepted by admin",
                ];

                $result = $this->walletModel->insertTransaction($data);

                // Send email
                $user = $this->userModel->getUserDetails($userid);
                if (!empty($user['email'])) {
                    $email = new EmailHelper();
                    $subject = "Deposit Approved!";
                    $body = "<h3>Hello User $userid</h3>
                             <p>Your deposit of <b>₹$requsd</b> has been approved successfully.</p>
                             <p>Transaction ID: <b>$trxId</b></p>
                             <p>New Balance: <b>₹$newBalance</b></p>";

                    $sendResult = $email->send($user['email'], $subject, $body);

                    if ($sendResult !== true) {
                        $emailStatus = false;
                        $emailError = $sendResult; // PHPMailer error message
                    }
                }
            }
        }
    } else {
        // Only status update for Pending/Failed
        $result = $this->depositeModel->updateDipositeStatus($id, $status);
    }

    // Set session messages
    if ($result && $emailStatus) {
        $_SESSION['success_message'] = "Status updated successfully and email sent!";
    } elseif ($result && !$emailStatus) {
        $_SESSION['success_message'] = "Status updated successfully but email could not be sent! Error: $emailError";
    } else {
        $_SESSION['error_message'] = "Failed to update status!";
    }

    header("Location: index.php?action=alldeposits");
    exit;
}
public function exportDepositsExcel($status = 'all')
{
    switch (strtolower($status)) {
        case 'pending':
            $deposits = $this->depositeModel->pendingDeposites();
            $statusType = "Pending";
            break;
        case 'success':
            $deposits = $this->depositeModel->successDeposites();
            $statusType = "Success";
            break;
        case 'failed':
            $deposits = $this->depositeModel->failedDeposites();
            $statusType = "Failed";
            break;
        default:
            $deposits = $this->depositeModel->alldepostis();
            $statusType = "All";
            break;
    }

    // Ensure no output before headers
    if (ob_get_length()) {
        ob_end_clean();
    }

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header row
    $sheet->setCellValue('A1', 'User ID');
    $sheet->setCellValue('B1', 'Txn No');
    $sheet->setCellValue('C1', 'Requested USD');
    $sheet->setCellValue('D1', 'Paid INR');
    $sheet->setCellValue('E1', 'UTR No');
    $sheet->setCellValue('F1', 'Status');
    $sheet->setCellValue('G1', 'Request Date');
    $sheet->setCellValue('H1', 'Response Date');

    $rowNum = 2;
    foreach ($deposits as $row) {
        $statusText = ($row['status'] == 0) ? 'Pending' :
                      (($row['status'] == 1) ? 'Success' : 'Failed');

        $sheet->setCellValue('A'.$rowNum, $row['userid']);
        $sheet->setCellValue('B'.$rowNum, $row['txn_no']);
        $sheet->setCellValue('C'.$rowNum, $row['req_usd']);
        $sheet->setCellValue('D'.$rowNum, $row['paid_inr']);
        $sheet->setCellValue('E'.$rowNum, $row['utr_no']);
        $sheet->setCellValue('F'.$rowNum, $statusText);
        $sheet->setCellValue('G'.$rowNum, $row['req_date']);
        $sheet->setCellValue('H'.$rowNum, $row['res_date']);
        $rowNum++;
    }

    $sheet->getStyle('A1:H1')->getFont()->setBold(true);

    // Force headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"{$statusType}_Deposits.xlsx\"");
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save("php://output");
    exit;
}
public function exportDepositsPdf($status = 'all')
{
    switch (strtolower($status)) {
        case 'pending':
            $deposits = $this->depositeModel->pendingDeposites();
            $statusType = "Pending";
            break;
        case 'success':
            $deposits = $this->depositeModel->successDeposites();
            $statusType = "Success";
            break;
        case 'failed':
            $deposits = $this->depositeModel->failedDeposites();
            $statusType = "Failed";
            break;
        default:
            $deposits = $this->depositeModel->alldepostis();
            $statusType = "All";
            break;
    }

    $mpdf = new \Mpdf\Mpdf(['tempDir' => __DIR__ . '/../tmp']);

    ob_start();
    include __DIR__ . '/../views/deposits_pdf.php'; // PDF HTML Layout file
    $html = ob_get_clean();

    $mpdf->WriteHTML($html);
    $mpdf->Output("{$statusType}_Deposits.pdf", 'I'); // Direct browser open
}

}
?>
