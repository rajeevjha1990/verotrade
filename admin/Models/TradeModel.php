<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class TradeModel
{
    private $db;

    public function __construct()
    {
        $this->db = new DBConn("web");
    }
    public function openOrders()
    {
    return  $result = $this->db->fetch(
          "trade_history",
          "status=1",
          "id",
          "DESC"
      );
    }
    public function closedOrders()
    {
    return  $result = $this->db->fetch(
          "trade_history",
          "status=0",
          "id",
          "DESC"
      );
    }
    public function pendingOrders()
    {
    return  $result = $this->db->fetch(
          "trade_history",
          "status=2",
          "id",
          "DESC"
      );
    }
public function updateSwap($swap)
{
    $swap = (float)$swap;
    $conn = $this->db->conn;
    $sql = "UPDATE trade_history
            SET swap = swap + {$swap}
            WHERE status = 1";
    if ($conn->query($sql)) {
        return true;
    } else {
        echo "Error updating swap: " . $conn->error;
        return false;
    }
}
public function updateSingleSwap($swap, $id)
{
    $swap = (float)$swap;
    $id   = (int)$id;
    $conn = $this->db->conn;

    $sql = "UPDATE trade_history
            SET swap = {$swap}
            WHERE status = 1 AND id = {$id}";

    if ($conn->query($sql)) {
        return true;
    } else {
        echo "Error updating swap: " . $conn->error;
        return false;
    }
}
public function getTradeDetails($userid)
    {
        $cond = "user_id = '".$this->db->conn->real_escape_string($userid)."'";
        return $this->db->fetchDesc("trade_history", $cond, "id", "DESC", "50");
    }
}
?>
