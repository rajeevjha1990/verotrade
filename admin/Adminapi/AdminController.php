<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/AdminModel.php';
require_once __DIR__ . '/../Models/WalletModel.php';
require_once __DIR__ . '/../Models/MessageModel.php';

class AdminController extends BaseController
{
    private $adminModel;
    private $walletModel;
    private $msgModel;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->adminModel = new AdminModel($db);
        $this->walletModel = new WalletModel($db);
        $this->msgModel = new MessageModel($db);
    }
    public function login()
    {
      if (isset($_SESSION['admin_id'])) {
            //header("Location: /verontrade/admin/adminpages/dashboard.php");
            header("Location: " . SITE_URL . "admin/views/dashboard.php");

            exit();
        }
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);
        include __DIR__ . '/../views/login.php';
    }
    public function loginAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $admin = $this->adminModel->adminLogin($email);
            if ($admin && password_verify($password, $admin['admin_password'])) {
                session_start();

                $authKey = bin2hex(random_bytes(32));
                $_SESSION['authKey'] = $authKey;
                $_SESSION['admin_id'] = $admin['admin_id'];
                header("X-Auth-Key: $authKey");
                header("Location: " . SITE_URL . "admin/index.php?action=dashboard");
                exit;
            } else {
                $_SESSION['error'] = "Invalid email or password!";
                header("Location: " . SITE_URL . "admin/index.php");
                exit;

            }
        }
    }
public function logout(): void
{
    session_start();
    $_SESSION = [];
    session_destroy();
    header("Location: " . SITE_URL . "admin/index.php?action=login");
    exit;
}
public function slides()
  {
   $loggedAdmin = $this->getLoggedAdmin();
    $slides=$this->adminModel->getAllSlides();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/slides.php';
    include __DIR__ . "/../includes/footer.php";
  }
public function remove_slides()
{
  $loggedAdmin = $this->getLoggedAdmin();
    header('Content-Type: application/json');
    $id = $_POST['id'] ?? '';
    if (!$id) {
        echo json_encode([
            "success" => false,
            "message" => "No ID provided"
        ]);
        return;
    }
    $result=$this->adminModel->remove_slides($id);
    if ($result) {
        echo json_encode([
            "success" => true,
            "message" => "Slide status updated (soft deleted)"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to update slide status"
        ]);
    }
}
public function new_slide()
  {
$loggedAdmin = $this->getLoggedAdmin();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/new_slide_form.php';
    include __DIR__ . "/../includes/footer.php";
  }
public function add_slide()
{
    $loggedAdmin = $this->getLoggedAdmin();
    unset($_SESSION['error'], $_SESSION['success']);

    $errors = [];
    $id = trim($_POST['id'] ?? ''); // empty if new insert
    $notification = trim($_POST['notification'] ?? '');
    $link = trim($_POST['link'] ?? '');

    // Validation
    if (!$notification) {
        $errors[] = "Notification is required.";
    }

    if (empty($errors)) {
        $data = [
            'notification' => $notification,
            'link' => $link,
        ];

        if ($id) {
            // Edit / Update
            $resp = $this->adminModel->updateSlide($id, $data);
            if (is_array($resp) && isset($resp['error'])) {
                $_SESSION['error'] = $resp['error'];
                header("Location: index.php?action=edit_slide&id=$id");
                exit;
            } elseif ($resp) {
                $_SESSION['success'] = "Slide updated successfully!";
                header("Location: index.php?action=slides");
                exit;
            } else {
                $_SESSION['error'] = "Update failed! Please try again.";
                header("Location: index.php?action=edit_slide&id=$id");
                exit;
            }
        } else {
            // Insert new slide
            $resp = $this->adminModel->insertSlide($data);
            if (is_array($resp) && isset($resp['error'])) {
                $_SESSION['error'] = $resp['error'];
                header("Location: index.php?action=new_slide");
                exit;
            } elseif ($resp) {
                $_SESSION['success'] = "Notification saved successfully!";
                header("Location: index.php?action=slides");
                exit;
            } else {
                $_SESSION['error'] = "Insert failed! Please try again.";
                header("Location: index.php?action=new_slide");
                exit;
            }
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
        if ($id) {
            header("Location: index.php?action=edit_slide&id=$id");
        } else {
            header("Location: index.php?action=new_slide");
        }
        exit;
    }
}
 public function edit_slide($id)
  {
    $loggedAdmin = $this->getLoggedAdmin();
    $slide=$this->adminModel->getSlide($id);
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/new_slide_form.php';
    include __DIR__ . "/../includes/footer.php";
  }
  public function walletBalance()
    {
      $loggedAdmin = $this->getLoggedAdmin();
      $wallets=$this->walletModel->getAllUsersWalletBalance();
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/wallet_balance.php';
      include __DIR__ . "/../includes/footer.php";
    }
  public function support()
  {
    $loggedAdmin = $this->getLoggedAdmin();
    $tickets=$this->msgModel->getTickets();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/suport.php';
    include __DIR__ . "/../includes/footer.php";
  }

  public function suport_view($tkt_id)
  {
    $loggedAdmin = $this->getLoggedAdmin();
    $updateread=$this->msgModel->markTicketRead($tkt_id);
    if($updateread){
    $ticket = $this->msgModel->getTicketDetails($tkt_id);
    $conversations = $this->msgModel->conversations($tkt_id);
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/suport_view.php';
    include __DIR__ . "/../includes/footer.php";
    }
  }
public function reply_ticket()
{
    $loggedAdmin = $this->getLoggedAdmin();
    $tkt_id = $_POST['tkt_id'];
    $user_id = $_POST['user_id'];
    $action = $_POST['action'];

    if ($action === "reply") {
        $reply_msg = $_POST['reply_msg'] ?? "";
        $media = "";

        if (!empty($_FILES['media']['name'])) {
            $uploadDir = __DIR__ . "/../uploads/support/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . "_" . basename($_FILES['media']['name']);
            $targetFile = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
                $media = "uploads/support/" . $filename;
            }
        }

        $this->msgModel->addReply($tkt_id, "admin", $reply_msg, $media);
        header("Location: index.php?action=suport_view&tkt_id=" . $tkt_id);
        exit;

    } elseif ($action === "close") {
        if ($loggedAdmin) {
            $this->msgModel->closeTicket($tkt_id, $loggedAdmin['id']);
        }
        header("Location: index.php?action=support");
        exit;
    }
}

public function getUnreadTicketCountAjax()
  {
      header('Content-Type: application/json');
      $count = $this->msgModel->getUnreadTicketCount();
      echo json_encode([
          "count" => $count
      ]);
  }
public function getTicketsTable()
{
    header('Content-Type: application/json');
    $tickets = $this->msgModel->getAllTickets();
    $data = [];
    foreach ($tickets as $t) {
        $status = $t['status']==1 ? "Open" : "Closed";
        $data[] = [
            $t['tkt_id'],
            $t['user_id'],
            substr($t['message'],0,50) . "...",
            $status,
            $t['date'],
            '<a href="index.php?action=suport_view&tkt_id='.$t['tkt_id'].'">View</a>'
        ];
    }

    echo json_encode(["data" => $data]);
    exit;
}
public function notification_count()
{
    header('Content-Type: application/json');
    $count = $this->msgModel->getUnreadNotificationCount(); // ye sirf number return kare
    echo json_encode(["count" => $count]);
    exit;
}
public function notifications()
{
  $loggedAdmin = $this->getLoggedAdmin();
  $notifications=$this->msgModel->getUnreadNotifications();
  include __DIR__ . "/../includes/header.php";
  include __DIR__ . "/../includes/sidebar.php";
  include __DIR__ . '/../views/notifications.php';
  include __DIR__ . "/../includes/footer.php";
}
public function mark_notification_read()
{
    $loggedAdmin = $this->getLoggedAdmin();
    $notifId = $_POST['id'] ?? 0;

    if($notifId){
        $result = $this->msgModel->markNotificationRead($notifId);
        // सिर्फ JSON return करें, कोई भी echo या print ना हो
        echo json_encode(['success' => $result ? true : false]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}
}
?>
