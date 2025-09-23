<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = new DBConn("web");
    }
public function getAllUser()
{
    $result = $this->db->fetch(
        "user",
        "",
        "id",
        "DESC"
    );

    if ($result && is_array($result)) {
        return $result;
    }
    return [];
}
public function activeUsers()
{
    $result = $this->db->fetch(
        "user",
        "status=1",
        "id",
        "DESC"
    );

    if ($result && is_array($result)) {
        return $result;
    }
    return [];
}
public function blockedUsers()
{
    $result = $this->db->fetch(
        "user",
        "status=0",
        "id",
        "DESC"
    );

    if ($result && is_array($result)) {
        return $result;
    }
    return [];
}

public function updateDepositeBalance($userid, $requsd)
  {
        $userid = $userid;
        $requsd = (float)$requsd;

        $condition = "userid ='{$userid}'";
        $setString = "balance = {$requsd}";
        return $this->db->updateTable("user", $setString, $condition);
    }

public function getUserBalance($userid)
{
    $cond = "userid = '".$this->db->conn->real_escape_string($userid)."'";
    $row  = $this->db->fetchSingle("user", $cond);
    if ($row && isset($row['balance'])) {
        return (float)$row['balance'];
    }
    return false;
}
public function change_user_status($userid, $status)
  {
      $userid = $userid;
      $status = $status;
      $condition = "userid ='{$userid}'";
      $setString = "status = '{$status}'";
      return $this->db->updateTable("user", $setString, $condition);
    }
public function getUserDetails($userid)
    {
        $cond = "userid = '".$this->db->conn->real_escape_string($userid)."'";
        return $this->db->fetchSingle("user", $cond);

    }
}
?>
