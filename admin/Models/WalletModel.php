<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class WalletModel
{
    private $db;

    public function __construct()
    {
        $this->db = new DBConn("web");
    }

public function insertWallet($data)
 {
    $fields = [];
    foreach ($data as $key => $value) {
        $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
    }
    $string = implode(", ", $fields);
        return $this->db->insertSet("wallet", $string);
  }

public function getWalletBalance($userId)
  {
    $sqlCond = "wallet_user = '".$userId."'";
    $result = $this->db->fetchSingle('wallet', $sqlCond, 'wallet_id', 'DESC');
    if($result) {
        $balanceRow = $this->db->executeQuery("SELECT SUM(wallet_amount) as balance FROM wallet WHERE wallet_user = '".$userId."'");
        $row = $balanceRow->fetch_assoc();
        return $row['balance'] ?? 0;
    }
    return 0;
  }
public function getAllUsersWalletBalance() {

    $sql = "SELECT
                wallet_user,
                SUM(
                    CASE
                        WHEN wallet_type = 'credit' THEN wallet_amount
                        WHEN wallet_type = 'debit'  THEN -wallet_amount
                        ELSE 0
                    END
                ) AS balance
            FROM wallet
            WHERE wallet_status = 1
            GROUP BY wallet_user";

    $res = $this->db->executeQuery($sql);

    if($res->num_rows > 0) {
        $resarr = [];
        while($arr = $res->fetch_assoc()) {
            $resarr[] = $arr;
        }
        return $resarr;
    } else {
        return false;
    }
}
public function getWalletDetails($userid)
    {
        $cond = "wallet_user = '".$this->db->conn->real_escape_string($userid)."'";
        return $this->db->fetchDesc("wallet", $cond, "wallet_id", "DESC", "50");
    }
public function insertTransaction($data)
 {
    $fields = [];
    foreach ($data as $key => $value) {
        $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
    }
    $string = implode(", ", $fields);
        return $this->db->insertSet("transaction_history", $string);
  }
  public function getTransactionDetails($userid)
      {
          $cond = "userid = '".$this->db->conn->real_escape_string($userid)."'";
          return $this->db->fetchDesc("transaction_history", $cond, "id", "DESC", "50");
      }
}
?>
