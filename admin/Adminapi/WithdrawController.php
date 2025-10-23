<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/WithdrawModel.php';
require_once __DIR__ . '/../Models/WalletModel.php';
require_once __DIR__ . '/../includes/EmailHelper.php';

class WithdrawController extends BaseController
{
    private $userModel;
    private $withdrawModel;
    private $walletModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->userModel = new UserModel($db);
        $this->withdrawModel = new WithdrawModel($db);
        $this->walletModel = new WalletModel($db);
    }

    /* Withdraw listing functions */
    public function allWithdraw()
    {
        $loggedAdmin = $this->getLoggedAdmin();
        $allwithdraw = $this->withdrawModel->allWithdraw();
        $statusType = "All";
        include __DIR__ . "/../includes/header.php";
        include __DIR__ . "/../includes/sidebar.php";
        include __DIR__ . '/../views/userwithdraw.php';
        include __DIR__ . "/../includes/footer.php";
    }

    public function pendingWithdraw()
    {
        $loggedAdmin = $this->getLoggedAdmin();
        $allwithdraw = $this->withdrawModel->pendingWithdraw();
        $statusType = "Pending";
        include __DIR__ . "/../includes/header.php";
        include __DIR__ . "/../includes/sidebar.php";
        include __DIR__ . '/../views/userwithdraw.php';
        include __DIR__ . "/../includes/footer.php";
    }

    public function approvedWithdraw()
    {
        $loggedAdmin = $this->getLoggedAdmin();
        $allwithdraw = $this->withdrawModel->approvedWithdraw();
        $statusType = "Success";
        include __DIR__ . "/../includes/header.php";
        include __DIR__ . "/../includes/sidebar.php";
        include __DIR__ . '/../views/userwithdraw.php';
        include __DIR__ . "/../includes/footer.php";
    }

    public function rejectedWithdraw()
    {
        $loggedAdmin = $this->getLoggedAdmin();
        $allwithdraw = $this->withdrawModel->rejectedWithdraw();
        $statusType = "Rejected";
        include __DIR__ . "/../includes/header.php";
        include __DIR__ . "/../includes/sidebar.php";
        include __DIR__ . '/../views/userwithdraw.php';
        include __DIR__ . "/../includes/footer.php";
    }

    /* Update withdraw status */
    public function updateWithdrawStatus()
    {
        $loggedAdmin = $this->getLoggedAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['userid'], $_POST['requsd'], $_POST['status'])) {
            $id     = (int) $_POST['id'];
            $userid = $_POST['userid'];
            $requsd = (float) $_POST['requsd'];
            $status = (int) $_POST['status'];

            $user = $this->userModel->getUserDetails($userid);
            $userEmail = $user['email'] ?? null;

            if ($status === 1) {
                $currentBalance = $this->userModel->getUserBalance($userid);
                if ($currentBalance === false) {
                    $_SESSION['error_message'] = "User balance not found!";
                    header("Location: index.php?action=allWithdraw");
                    exit;
                }
                if ($currentBalance < $requsd) {
                    $_SESSION['error_message'] = "Insufficient balance!";
                    header("Location: index.php?action=allWithdraw");
                    exit;
                }
            }

            if ($this->withdrawModel->updateWithdrawStatus($id, $status)) {
                $result = true;
                $emailStatus = true;
                $emailError = "";

                if ($status === 1) {
                    $newBalance = $currentBalance - $requsd;
                    $result = $this->userModel->updateDepositeBalance($userid, $newBalance);

                    if ($result) {
                        $trxId = $userid . "_" . strtoupper(uniqid() . mt_rand(1000, 9999));
                        $data = [
                            'userid'       => $userid,
                            'amount'       => 0,//$requsd,
                            'post_balance' => $newBalance,
                            'trx_type'     => "-",
                            'trx'          => $trxId,
                            'date'         => date("Y-m-d H:i:s"),
                            'remark'       => "Withdraw request accepted by admin",
                        ];
                        $this->walletModel->insertTransaction($data);

                        if (!empty($userEmail)) {
                            $email = new EmailHelper();
                            $subject = "Withdrawal Approved!";
                            $body = "<h3>Hello {$user['name']}</h3>
                                     <p>Your withdrawal of <b>₹$requsd</b> has been approved.</p>
                                     <p>Transaction ID: <b>$trxId</b></p>
                                     <p>New Balance: <b>₹$newBalance</b></p>
                                     <p>Thanks,<br>Admin Team</p>";
                            $sendResult = $email->send($userEmail, $subject, $body);
                            if ($sendResult !== true) {
                                $emailStatus = false;
                                $emailError = $sendResult;
                            }
                        }
                    }
                } elseif ($status === 2) {
                    if (!empty($userEmail)) {
                        $email = new EmailHelper();
                        $subject = "Withdrawal Rejected!";
                        $body = "<h3>Hello {$user['name']}</h3>
                                 <p>Your withdrawal request of <b>₹$requsd</b> has been rejected.</p>
                                 <p>Thanks,<br>Admin Team</p>";
                        $sendResult = $email->send($userEmail, $subject, $body);
                        if ($sendResult !== true) {
                            $emailStatus = false;
                            $emailError = $sendResult;
                        }
                    }
                }

                if ($result) {
                    $_SESSION['success_message'] = "Status updated successfully!";
                    if ($emailStatus === false) {
                        $_SESSION['error_message'] = "But email failed: " . $emailError;
                    }
                } else {
                    $_SESSION['error_message'] = "Failed to update balance!";
                }
            } else {
                $_SESSION['error_message'] = "Failed to update withdraw status!";
            }
        } else {
            $_SESSION['error_message'] = "Invalid request!";
        }

        header("Location: index.php?action=allWithdraw");
        exit;
    }

    /* Export Excel */
    public function exportWithdrawExcel($status = 'all')
    {
        switch (strtolower($status)) {
            case 'pending':
                $withdraws = $this->withdrawModel->pendingWithdraw();
                $statusType = "Pending";
                break;
            case 'success':
                $withdraws = $this->withdrawModel->approvedWithdraw();
                $statusType = "Success";
                break;
            case 'rejected':
                $withdraws = $this->withdrawModel->rejectedWithdraw();
                $statusType = "Rejected";
                break;
            default:
                $withdraws = $this->withdrawModel->allWithdraw();
                $statusType = "All";
                break;
        }

        if (ob_get_length()) { ob_end_clean(); }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header row
        $sheet->setCellValue('A1', 'Txn No');
        $sheet->setCellValue('B1', 'Requested INR');
        $sheet->setCellValue('C1', 'Paid USD');
        $sheet->setCellValue('D1', 'User ID');
        $sheet->setCellValue('E1', 'Account Name');
        $sheet->setCellValue('F1', 'IFSC Code');
        $sheet->setCellValue('G1', 'Account No');
        $sheet->setCellValue('H1', 'Status');
        $sheet->setCellValue('I1', 'Request Date');
        $sheet->setCellValue('J1', 'Response Date');

        $rowNum = 2;
        foreach ($withdraws as $row) {
            $statusText = ($row['status'] == 0) ? 'Pending' : (($row['status'] == 1) ? 'Success' : 'Rejected');

            $sheet->setCellValue('A'.$rowNum, $row['txn_no']);
            $sheet->setCellValue('B'.$rowNum, $row['req_inr']);
            $sheet->setCellValue('C'.$rowNum, $row['paid_usd']);
            $sheet->setCellValue('D'.$rowNum, $row['userid']);
            $sheet->setCellValue('E'.$rowNum, $row['account_name']);
            $sheet->setCellValue('F'.$rowNum, $row['ifsc_code']);
            $sheet->setCellValue('G'.$rowNum, $row['account_no']);
            $sheet->setCellValue('H'.$rowNum, $statusText);
            $sheet->setCellValue('I'.$rowNum, $row['req_date']);
            $sheet->setCellValue('J'.$rowNum, $row['res_date']);
            $rowNum++;
        }

        $sheet->getStyle('A1:J1')->getFont()->setBold(true);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$statusType}_Withdraw.xlsx\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save("php://output");
        exit;
    }

    /* Export PDF */
    public function exportWithdrawPdf($status = 'all')
    {
        switch (strtolower($status)) {
            case 'pending':
                $withdraws = $this->withdrawModel->pendingWithdraw();
                $statusType = "Pending";
                break;
            case 'success':
                $withdraws = $this->withdrawModel->approvedWithdraw();
                $statusType = "Success";
                break;
            case 'rejected':
                $withdraws = $this->withdrawModel->rejectedWithdraw();
                $statusType = "Rejected";
                break;
            default:
                $withdraws = $this->withdrawModel->allWithdraw();
                $statusType = "All";
                break;
        }

        $mpdf = new \Mpdf\Mpdf(['tempDir' => __DIR__ . '/../tmp']);

        ob_start();
        include __DIR__ . '/../views/withdraw_pdf.php'; // HTML layout for PDF
        $html = ob_get_clean();

        $mpdf->WriteHTML($html);
        $mpdf->Output("{$statusType}_Withdraw.pdf", 'I'); // Open in browser
    }
}
?>
