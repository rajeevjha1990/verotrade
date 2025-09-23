<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class AdminModel
{
    private $db;

  public function __construct()
  {
      $this->db = new DBConn("web");
  }

  public function adminLogin($email)
  {
      return $this->db->fetchSingle("admin", "admin_email='" . $this->db->conn->real_escape_string($email) . "'");
  }
public function getAdminData($adminId)
  {
    return $this->db->fetchSingle("admin", "admin_id='" . $this->db->conn->real_escape_string($adminId) . "'");
  }
public function getAllSlides()
 {
  return  $result = $this->db->fetch(
        "slide_notification",
        "status=1",
        "id",
        "DESC"
    );
   }
 public function remove_slides($id)
  {
    return $this->db->softDelete("slide_notification", "id='" . intval($id) . "'");
  }
public function insertSlide($data)
 {
    $fields = [];
    foreach ($data as $key => $value) {
        $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
    }
    $string = implode(", ", $fields);
        return $this->db->insertSet("slide_notification", $string);
  }
public function getSlide($id)
{
    $id = (int)$id;
    $slide = $this->db->fetchSingle('slide_notification', "id = $id");
    if ($slide) {
        return $slide;
    } else {
        return false;
    }
  }
public function updateSlide($id, $data)
  {
    $id = (int)$id;
    $set = [];
    foreach($data as $key => $val){
        $val =$this->db->conn->real_escape_string($val);
        $set[] = "$key='$val'";
    }
    $sql = "UPDATE slide_notification SET ".implode(',', $set)." WHERE id=$id";
    return$this->db->conn->query($sql);
  }
public function getTradeSummary() {
    $sql = "
        SELECT
            SUM(profit) AS total_profit,
            SUM(swap_charge) AS total_swaps,
            SUM(commission) AS total_commission,
            (SUM(profit) + SUM(swap_charge) - SUM(commission)) AS total_pl,
            SUM(volume) AS total_volume
        FROM trade_history
        WHERE status = 0
    ";

    $res = $this->db->executeQuery($sql);

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        return [
            'total_profit'     => (float)($row['total_profit'] ?? 0),
            'total_swaps'      => (float)($row['total_swaps'] ?? 0),
            'total_commission' => (float)($row['total_commission'] ?? 0),
            'total_pl'         => (float)($row['total_pl'] ?? 0),
            'total_volume'     => (float)($row['total_volume'] ?? 0),
        ];
    }

    return [
        'total_profit'     => 0,
        'total_swaps'      => 0,
        'total_commission' => 0,
        'total_pl'         => 0,
        'total_volume'     => 0
    ];
}


}
?>
