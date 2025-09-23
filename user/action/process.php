<?php
// include_once("../common/application-top.php");

if (isset($_POST['userid']) && isset($_POST['trade']) && isset($_POST['wallet']) && isset($_POST['size']) && isset($_POST['current']) && isset($_POST['stoploss']) && isset($_POST['tradeprofit'])) {
     
    $userid   = $_POST['userid'];
    $trade    = $_POST['trade'];
    $wallet   = $_POST['wallet'];
    $size     = $_POST['size'];
    $current  = $_POST['current'];
    $stoploss  = $_POST['stoploss'];
    $tradeprofit  = $_POST['tradeprofit'];

    if($wallet >= $trade ) {
        echo json_encode(['message' => 'OK', 'class' => 'ok' , 'trade' => $trade ,'wallet' => $wallet, 'size' => $size ,'current' => $current, 'stoploss' => $stoploss , 'tradeprofit' => $tradeprofit ]);
        
    } else{
        echo json_encode(['message' => 'Not Possible', 'class' => 'not']);
    }
}


?>





