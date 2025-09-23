<?php
require_once(__DIR__ . '/../../config/db_constant.php');
require_once(__DIR__ . '/../../config/dbconn.php');

class CurrencyModel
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
    public function getAllCurrencies()
    {
        $result = $this->db->fetch(
            "currencies",
            "currency_status=1",
            "currency_name",
            "DESC"
        );
        return $result ? $result : false;
    }
public function insertConvertor($data)
{
    $currency = $this->db->conn->real_escape_string($data['cv_currency']);

    // Check if this currency already exists
    $check = $this->db->conn->query("SELECT cv_id FROM currencyconvertordeposite WHERE cv_currency='$currency'");

    // Prepare fields string
    $fields = [];
    foreach ($data as $key => $value) {
        $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
    }
    $string = implode(", ", $fields);

    if ($check && $check->num_rows > 0) {
        // Record exists → UPDATE
        return $this->db->updateTable("currencyconvertordeposite", $string, "cv_currency='$currency'");
    } else {
        // Record does not exist → INSERT
        return $this->db->insertSet("currencyconvertordeposite", $string);
    }
}
public function getAllExchangesValue()
{
    $result = $this->db->fetch(
        "currencyconvertordeposite",
        "cv_status=1",
    );
    return $result ? $result : false;
}
public function insertConvertorwithdrawal($data)
{
    $currency = $this->db->conn->real_escape_string($data['cw_currency']);

    // Check if this currency already exists
    $check = $this->db->conn->query("SELECT cw_id FROM currencyconvertorwithdrawal WHERE cw_currency='$currency'");

    // Prepare fields string
    $fields = [];
    foreach ($data as $key => $value) {
        $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
    }
    $string = implode(", ", $fields);

    if ($check && $check->num_rows > 0) {
        // Record exists → UPDATE
        return $this->db->updateTable("currencyconvertorwithdrawal", $string, "cw_currency='$currency'");
    } else {
        // Record does not exist → INSERT
        return $this->db->insertSet("currencyconvertorwithdrawal", $string);
    }
}
public function getAllExchangesValueWithdrawal()
{
    $result = $this->db->fetch(
        "currencyconvertorwithdrawal",
        "cw_status=1",
    );
    return $result ? $result : false;
 }
 public function insertServerUpdate($data)
 {
     $update_orderId = $this->db->conn->real_escape_string($data['update_orderId']);

     // Check if this orderId already exists
     $check = $this->db->conn->query("SELECT update_id FROM server_update WHERE update_orderId='$update_orderId'");

     // Prepare fields string
     $fields = [];
     foreach ($data as $key => $value) {
         $fields[] = "$key='" . $this->db->conn->real_escape_string($value) . "'";
     }
     $string = implode(", ", $fields);

     if ($check && $check->num_rows > 0) {
         // Record exists → UPDATE
         return $this->db->updateTable("server_update", $string, "update_orderId='$update_orderId'");
     } else {
         // Record does not exist → INSERT
         return $this->db->insertSet("server_update", $string);
     }
 }

}
?>
