<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/MessageModel.php';

class MessageController extends BaseController
{
  private $messageModel;

  public function __construct($db)
  {
    parent::__construct($db);
    $this->messageModel = new MessageModel($db);
  }
  public function puchMessage()
  {
    $loggedAdmin = $this->getLoggedAdmin();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/send_message.php';
    include __DIR__ . "/../includes/footer.php";
  }
  

}
?>
