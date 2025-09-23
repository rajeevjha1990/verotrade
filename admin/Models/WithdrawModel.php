<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class WithdrawModel
{
  private $db;

  public function __construct()
  {
    $this->db = new DBConn("web");
  }
  public function allWithdraw()
  {
    return $result = $this->db->fetch(
      "withdraw_request",
      "",
      "id",
      "DESC"
    );
  }
  public function pendingWithdraw()
  {
    return $result = $this->db->fetch(
      "withdraw_request",
      "status=0",
      "id",
      "DESC"
    );
  }
  public function approvedWithdraw()
  {
    return $result = $this->db->fetch(
      "withdraw_request",
      "status=1",
      "id",
      "DESC"
    );
  }
  public function rejectedWithdraw()
  {
    return $result = $this->db->fetch(
      "withdraw_request",
      "status=2",
      "id",
      "DESC"
    );
  }
  public function updateWithdrawStatus($id, $status)
  {
    $id = $id;
    $status = $status;
    $updateStr = "status = " . $status;
    $condition = "id = " . $id . " LIMIT 1";
    return $this->db->updateTable("withdraw_request", $updateStr, $condition);
  }
}
?>
