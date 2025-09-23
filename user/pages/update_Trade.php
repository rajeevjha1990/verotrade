<?php
include_once ("../common/application-top.php");
if (isset($_POST['value']) && isset($_POST['order_id'])) {
    $field       = mysqli_real_escape_string($dbcon->conn,$_POST['field']);
    $inputUpdate = mysqli_real_escape_string($dbcon->conn, $_POST['value']);
    $order_id    = $_POST['order_id'];
    $update = $dbcon->updateTable("`trade_history`", "$field='$inputUpdate'", "`order_id`='{$order_id}'");
    if ($update) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
