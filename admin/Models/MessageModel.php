<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class MessageModel
{
    private $db;

    public function __construct()
    {
        $this->db = new DBConn("web");
    }
    /**
     * Get all active currencies
     * Returns array or false
     */
  public function getTickets()
    {
      $result = $this->db->fetch(
          "support",
          "",
          "id",
          "DESC"
      );
      if ($result && is_array($result)) {
          return $result;
      }
      return [];
   }
public function getTicketDetails($tkt_id)
  {
    $cond = "tkt_id = '" . $this->db->conn->real_escape_string($tkt_id) . "'";
    return $this->db->fetchSingle("support", $cond);
  }
public function conversations($tkt_id)
  {
    $cond = "tkt_id = '" . $this->db->conn->real_escape_string($tkt_id) . "'";
        $result = $this->db->fetch(
            "support_detail",
            $cond,
            "res_date",
            "ASC"
        );
        if ($result && is_array($result)) {
            return $result;
        }
        return [];
  }
public function addReply($tkt_id, $reply_by_ref, $reply_msg,$media)
{
    $data = [];
    $data[] = "tkt_id = '" . $this->db->conn->real_escape_string($tkt_id) . "'";
    $data[] = "reply_by_ref = '" . $this->db->conn->real_escape_string($reply_by_ref) . "'";
    $data[] = "reply_msg = '" . $this->db->conn->real_escape_string($reply_msg) . "'";
    $data[] = "media = '" . $this->db->conn->real_escape_string($media) . "'";
    $data[] = "status = 1";
    $data[] = "res_date = NOW()";
    $string = implode(", ", $data);
    return $this->db->insertSet("support_detail", $string,$media);
}
public function getUnreadTicketCount()
  {
    $cond = "status = 0";
    return $this->db->countRows("support", $cond);
  }
public function markTicketRead($tkt_id)
  {
      $tkt_id = $this->db->conn->real_escape_string($tkt_id);
      $sql = "UPDATE support SET status = 1 WHERE tkt_id = '$tkt_id' AND status = 0";
      return $this->db->conn->query($sql);
  }
public function closeTicket($tkt_id)
  {
      $tkt_id = $this->db->conn->real_escape_string($tkt_id);
      $sql = "UPDATE support
              SET status = 2, closed_at = NOW()
              WHERE tkt_id = '$tkt_id'";
      return $this->db->conn->query($sql);
  }
  /*Notification functions*/
  public function getUnreadNotificationCount()
    {
      $cond = "status = 0";
      return $this->db->countRows("notifications", $cond);
    }
public function getUnreadNotifications()
{
    $result = $this->db->fetch(
        "notifications",
        "status='0'"
    );
    return $result ? $result : false;
}

  public function markNotificationRead($id)
    {
        $id = $this->db->conn->real_escape_string($id);
        $sql = "UPDATE notifications SET status = 1 WHERE id = '$id' AND status = 0";
        return $this->db->conn->query($sql);
    }

}
?>
