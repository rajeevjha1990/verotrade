<?php 

include_once("../common/application-top.php");

if (isset($_POST['trade']) && isset($_POST['wallet']) && isset($_POST['size']) && isset($_POST['current']) && isset($_POST['stoploss']) && isset($_POST['tradeprofit'])) {
     
    $trade   = $_POST['trade'];
    $size    = $_POST['size'];
    $wallet  = $_POST['wallet'];
    $current = $_POST['current'];
    $stoploss = $_POST['stoploss'];
    $tradeprofit = $_POST['tradeprofit'];



    $userId = $_SESSION['user_id'];
    $fetchdata = $dbcon->fetchSingle("`user`","`userid` = '{$userId}'");
    $wallet = $fetchdata['balance'] - $trade;
    $query = "`balance` = $wallet";
    $dbcon->updateTable("`user`", $query, "`userid` = '{$userId}'");

    $result = $dbcon->getLastid("`trade_history`"); 

    $orderid='';
    if ($result) {
        $no = (int) filter_var($result['order_id'], FILTER_SANITIZE_NUMBER_INT);
        $orderid = 'TR' . ($no + 1);

    } else {
        $orderid = 'TR100001';
    }


    $insertdata = "
        `user_id`     = '{$userId}',
        `order_id`    = '{$orderid}',
        `sell_date`   = '',
        `type`        = 'buy',
        `volume`      = '{$size}',
        `price`       = '{$trade}',
        `buy_price`= '{$current}',
        `stop_loss`   = '{$stoploss}',
        `trade_profit`= '{$tradeprofit}',
        `swap`        = '0.10',
        `profit`      = '',
        `commission`  = '',
        `status`      = '1'
    ";

    $done = $dbcon->insertSet("`trade_history`", $insertdata);
    
    
    date_default_timezone_set('Asia/Kolkata');
    $currentDateTime = date("Y-m-d H:i:s");
    
    $transaction= "
    
    `userid`      = '{$userId}',
    `amount`       = '{$trade}',
    `post_balance` = '{$wallet}',
    `trx_type`     = '-',
    `trx`          = '{$orderid}',
    `remark`       = 'buy_trade',
    `date`         =  '{$currentDateTime}'
    
    ";
    
    $dbcon->insertSet("`transaction_history`", $transaction);
    

    if($done){
        echo json_encode([
        'class' => 'confirm',
        'message' => 'Trade confirmed',
        'wallet' => $wallet,
        'current' => $current,
        'size'    => $size,
        'orderid' => $orderid,
        'trade' => $trade,
        'stoploss' => $stoploss,
        'tradeprofit' => $tradeprofit
        ]);
    }
   
}
?>