<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class DepositeModel
{
    private $db;

    public function __construct()
    {
        $this->db = new DBConn("web");
    }

  public function alldepostis()
  {
  return  $result = $this->db->fetch(
        "deposit_request",
        "",
        "id",
        "DESC"
    );
  }
  public function pendingDeposites()
  {
  return  $result = $this->db->fetch(
        "deposit_request",
        "status=0",
        "id",
        "DESC"
    );
  }
  public function successDeposites()
  {
  return  $result = $this->db->fetch(
        "deposit_request",
        "status=1",
        "id",
        "DESC"
    );
  }
  public function failedDeposites()
  {
  return  $result = $this->db->fetch(
        "deposit_request",
        "status=2",
        "id",
        "DESC"
    );
  }
  public function updateDipositeStatus($id, $status)
      {
        $id = $id;
        $status    =$status;
        $updateStr = "status = " . $status;
        $condition = "id = " . $id . " LIMIT 1";
       return $this->db->updateTable("deposit_request", $updateStr, $condition);
  }


}
?>
