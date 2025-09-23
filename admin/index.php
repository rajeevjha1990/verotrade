<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db_constant.php';
require_once __DIR__ . '/Adminapi/AdminController.php';
require_once __DIR__ . '/Adminapi/DashboardController.php';
require_once __DIR__ . '/Adminapi/SupportController.php';
require_once __DIR__ . '/Adminapi/UserController.php';
require_once __DIR__ . '/Adminapi/DepositeController.php';
require_once __DIR__ . '/Adminapi/TradeController.php';
require_once __DIR__ . '/Adminapi/WithdrawController.php';
require_once __DIR__ . '/Adminapi/MessageController.php';

$adminController = new AdminController($conn);
$action = $_GET['action'] ?? 'dashboard';
// Routing
switch ($action) {
  case 'login':
    $adminController->login();
    break;
  case 'loginAction':
    $adminController->loginAction();
    break;
  case 'logout':
    $adminController->logout();
    break;
  case 'dashboard':
    $dashboardController = new DashboardController($conn);
    $dashboardController->dashboard();
    break;
  case 'openOrders':
    $tradeController = new TradeController($conn);
    $tradeController->dashboard();
    break;
  case 'priceConvertorFormDeposite':
    $supportController = new SupportController($conn);
    $supportController->priceConvertorFormDeposite();
    break;
  case 'convertPrice':
    $supportController = new SupportController($conn);
    $supportController->convertPrice();
    break;
  case 'priceConvertorFormWithdrawal':
    $supportController = new SupportController($conn);
    $supportController->priceConvertorFormWithdrawal();
    break;

  case 'convertPriceWithdrawal':
    $supportController = new SupportController($conn);
    $supportController->convertPriceWithdrawal();
    break;
  case 'exserver_updates':
    $supportController = new SupportController($conn);
    $supportController->exserver_updates();
    break;
  case 'serverUpdate':
    $supportController = new SupportController($conn);
    $supportController->serverUpdate();
    break;
  case 'userList':
    $userController = new UserController($conn);
    $userController->userList();
    break;
  case 'change_user_status':
    $userController = new UserController($conn);
    $userController->change_user_status();
    break;
  case 'activeUsers':
    $userController = new UserController($conn);
    $userController->activeUsers();
    break;
  case 'blockedUsers':
    $userController = new UserController($conn);
    $userController->blockedUsers();
    break;
  case 'walletManage':
    $depositeController = new DepositeController($conn);
    $depositeController->walletManage();
    break;
  case 'walletupdate':
    $depositeController = new DepositeController($conn);
    $depositeController->walletupdate();
    break;
  case 'openOrder':
    $tradeController = new TradeController($conn);
    $tradeController->openOrder();
    break;
  case 'closeOrder':
    $tradeController = new TradeController($conn);
    $tradeController->closeOrder();
    break;
  case 'pendingOrder':
    $tradeController = new TradeController($conn);
    $tradeController->pendingOrder();
    break;
  case 'alldeposits':
    $depositeController = new DepositeController($conn);
    $depositeController->alldeposits();
    break;
  case 'pendingDeposite':
    $depositeController = new DepositeController($conn);
    $depositeController->pendingDeposite();
    break;
  case 'failedDeposite':
    $depositeController = new DepositeController($conn);
    $depositeController->failedDeposite();
    break;
  case 'successDeposite':
    $depositeController = new DepositeController($conn);
    $depositeController->successDeposite();
    break;
  case 'updateDepositStatus':
    $depositeController = new DepositeController($conn);
    $depositeController->updateDepositStatus();
    break;
  case 'update_swap':
    $tradeController = new TradeController($conn);
    $tradeController->update_swap();
    break;
  case 'update_single_swap':
    $tradeController = new TradeController($conn);
    $tradeController->update_single_swap();
    break;
  case 'allWithdraw':
    $withdarawController = new WithdrawController($conn);
    $withdarawController->allWithdraw();
    break;
  case 'pendingWithdraw':
    $withdarawController = new WithdrawController($conn);
    $withdarawController->pendingWithdraw();
    break;
  case 'rejectedWithdraw':
    $withdarawController = new WithdrawController($conn);
    $withdarawController->rejectedWithdraw();
    break;
  case 'approvedWithdraw':
    $withdarawController = new WithdrawController($conn);
    $withdarawController->approvedWithdraw();
    break;
  case 'updateWithdrawStatus':
    $withdarawController = new WithdrawController($conn);
    $withdarawController->updateWithdrawStatus();
    break;
  case 'slides':
    $adminController = new AdminController($conn);
    $adminController->slides();
    break;
  case 'remove_slides':
    $adminController = new AdminController($conn);
    $adminController->remove_slides();
    break;
  case 'new_slide':
    $adminController = new AdminController($conn);
    $adminController->new_slide();
    break;
  case 'add_slide':
    $adminController = new AdminController($conn);
    $adminController->add_slide();
    break;
  case 'edit_slide':
    $adminController = new AdminController($conn);
    $id = $_GET['id'] ?? null;
    if ($id) {
      $adminController->edit_slide($id);
    } else {
      echo "ID missing!";
    }
    break;
  case 'tradeReport':
    $adminController = new AdminController($conn);
    $adminController->tradeReport();
    break;
  case 'walletBalance':
    $adminController = new AdminController($conn);
    $adminController->walletBalance();
    break;
  case 'puchMessage':
    $messageController = new MessageController($conn);
    $messageController->puchMessage();
    break;
  case 'support':
    $adminController = new AdminController($conn);
    $adminController->support();
    break;
  case 'suport_view':
    $adminController = new AdminController($conn);
    $tkt_id = $_GET['tkt_id'] ?? null;
    if ($tkt_id) {
      $adminController->suport_view($tkt_id);
    } else {
      echo "ID missing!";
    }
  break;
  case 'reply_ticket':
    $adminController = new AdminController($conn);
    $adminController->reply_ticket();
    break;
  case 'view_user':
    $userController = new UserController($conn);
    $id = $_GET['id'] ?? null;
    if ($id) {
      $userController->view_user($id);
    } else {
      echo "ID missing!";
    }
    break;
case 'getUnreadTicketCountAjax':
      $adminController = new AdminController($conn);
      $adminController->getUnreadTicketCountAjax();
    break;
case 'getTicketsTable':
      $adminController = new AdminController($conn);
      $adminController->getUnreadTicketCountAjax();
    break;
  case 'notifications':
    $adminController = new AdminController($conn);
    $adminController->notifications();
    break;
  case 'notification_count':
    $adminController = new AdminController($conn);
    $adminController->notification_count();
    break;
  case 'mark_notification_read':
    $adminController = new AdminController($conn);
    $adminController->mark_notification_read();
    break;
 case 'exportOpenOrdersExcel':
    $TradeController = new TradeController($conn);
    $TradeController->exportOpenOrdersExcel();
    break;
 case 'exportClosedOrdersExcel':
    $TradeController = new TradeController($conn);
    $TradeController->exportClosedOrdersExcel();
    break;
 case 'generatePdf':
    $type = isset($_GET['type']) ? $_GET['type'] : 1;
    $TradeController = new TradeController($conn);
    $TradeController->generatePdf($type);
    break;
 case 'exportUserExcel':
    $userController = new UserController($conn);
    $userController->exportUserExcel();
    break;
 case 'generateUserPdf':
    $userController = new UserController($conn);
    $userController->generateUserPdf();
    break;
case 'exportDepositsPdf':
    $depositeController = new DepositeController($conn);
    $status = $_GET['status'] ?? 'all'; // pending / success / failed / all
    $depositeController->exportDepositsPdf($status);
    break;

case 'exportDepositsExcel':
    $depositeController = new DepositeController($conn);
    $status = $_GET['status'] ?? 'all';
    $depositeController->exportDepositsExcel($status);
    break;

case 'exportWithdrawPdf':
    $withdrawController = new WithdrawController($conn);
    $status = $_GET['status'] ?? 'all'; // pending / success / failed / all
    $withdrawController->exportWithdrawPdf($status);
    break;

case 'exportWithdrawExcel':
    $withdrawController = new WithdrawController($conn);
    $status = $_GET['status'] ?? 'all';
    $withdrawController->exportWithdrawExcel($status);
    break;

  default:
    echo "404 - Page Not Found";
    break;
}
?>
