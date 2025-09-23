<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/AdminModel.php';

class DashboardController extends BaseController
{
    private $adminModel;
    private $userModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->adminModel = new AdminModel($db);
        $this->userModel = new UserModel($db);
    }
public function dashboard()
    {
        if (!isset($_SESSION['admin_id'])) {
            //header("Location: /verontrade/admin/index.php?action=login");
            header("Location: " . SITE_URL . "admin/index.php?action=login");

            exit;
        }
        $loggedAdmin = $this->getLoggedAdmin();
        $tradesummary=$this->adminModel->getTradeSummary();
        $allusers=$this->userModel->getAllUser();
        $activeUsers=$this->userModel->activeUsers();
        $blockedUsers=$this->userModel->blockedUsers();
        include __DIR__ . "/../includes/header.php";
        include __DIR__ . "/../includes/sidebar.php";
        include __DIR__ . '/../views/dashboard.php';
        include __DIR__ . "/../includes/footer.php";
    }
}
?>
