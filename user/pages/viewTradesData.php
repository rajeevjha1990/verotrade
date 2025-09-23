<?php
//require_once "../../config/dbconn.php";
include_once("../common/application-top.php"); 
//$dbcon = new DBConn('web');

// --- Config ---
$apiUrl   = "https://www.goldapi.io/api/XAU/USD";
$apiToken = "goldapi-5j959sme9liajq-io";
$commissionRate = 0.10;
$swapRate       = 0.01;

// --- Fetch current gold price ---
function fetchGoldPrice($apiUrl, $apiToken) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ["x-access-token: $apiToken"],
    ]);
    $response = curl_exec($ch);
    if (curl_errno($ch)) return null;
    $json = json_decode($response, true);
    if (!isset($json['bid'])) return null;
    return $json;
}

$priceData = fetchGoldPrice($apiUrl, $apiToken);
if (!$priceData) {
    echo json_encode(["status" => "error", "message" => "Failed to fetch gold price"]);
    exit;
}
$bid = (float)$priceData['bid'];
$ask = (float)$priceData['ask'];
//echo $_SESSION['user_id'];exit;
// --- Fetch open trades ---
$trades = $dbcon->fetch("`trade_history`", "`status`='1' AND `trade_profit`='0.00' AND `user_id`='{$consData['userid']}'");
//echo json_encode($trades);exit;
$result = [];
foreach ($trades as $row) {
    $tradeId  = (int)$row['id'];
    $userId   = $row['user_id'];
    $type     = $row['type'];
    $volume   = (float)$row['volume'];
    $buy_price = (float)$row['buy_price'];
    $buyDate   = DateTime::createFromFormat('Y-m-d', $row['buy_date']);
    if (!$buyDate) $buyDate = new DateTime();

    // Current market price
    $currentPrice = ($type === 'buy') ? $bid : $ask;

    // Profit calculation
    $creditAmount = $currentPrice * $volume * 100;
    $cost         = $buy_price * $volume * 100;
    $netProfit    = $creditAmount - $cost;

    // Swap
    $days = max(1, (new DateTime())->diff($buyDate)->days);
    $swapCharge = $swapRate * $volume * 1000 * $days;

    // Commission
    $netProfitx  = $netProfit - $swapCharge;
    $commission  = $netProfitx * $commissionRate;
    $netProfitFinal = $netProfitx - $commission;

    // Net credit
    $netCredits = max(0, $cost + $netProfitFinal);

    $result[] = [
        "trade_id"     => $tradeId,
        "user_id"      => $userId,
        "type"         => $type,
        "volume"       => $volume,
        "buy_price"    => $buy_price,
        "current_price"=> $currentPrice,
        "swap_charge"  => $swapCharge,
        "commission"   => $commission,
        "profit"       => $netProfitFinal,
        "net_credit"   => $netCredits,
    ];
}

echo json_encode([
    "status" => "success",
    "bid" => $bid,
    "ask" => $ask,
    "trades" => $result
]);
