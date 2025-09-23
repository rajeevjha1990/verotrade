<?php
require_once "config/dbconn.php";

$dbcon = new DBConn('web');

// --- Configuration ---
$apiUrl         = "https://www.goldapi.io/api/XAU/USD";
$apiToken       = "goldapi-5j959sme9liajq-io";
$commissionRate = 0.10; // 10%
$swapRate       = 0.01; // daily swap
$iterations     = 12;   // number of iterations
$interval       = 5;    // seconds between iterations
$logFile        = __DIR__ . '/gold_price.log'; // log file path

// --- Helper Functions ---
function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

ini_set('error_log', $logFile);
error_reporting(E_ALL);

/**
 * Fetch gold price from API
 */
function fetchGoldPrice($apiUrl, $apiToken) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ["x-access-token: $apiToken"],
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $err = curl_error($ch);
        curl_close($ch);
        throw new RuntimeException("cURL error: $err");
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) {
        throw new RuntimeException("API call failed: $httpCode - $response");
    }

    $json = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new RuntimeException("JSON decode error: " . json_last_error_msg());
    }

    if (!isset($json['bid'])) {
        throw new RuntimeException("API response missing 'bid': $response");
    }

    return (float)$json['bid'];
}

/**
 * Process trades for one iteration
 */
function processOnce($dbcon, $bid, $commissionRate, $swapRate) {
    writeLog("Current BID = {$bid}");

    $trades = $dbcon->fetch("`trade_history`", "`status`='1' AND `trade_profit`!='0.00'");
    foreach ($trades as $row) {
        $tradeId = (int)$row['id'];
        $userId  = $row['user_id'];
        $buy_price = (float)$row['buy_price'];
        $tradeProfit = (float)$row['trade_profit'];
        echo  "Vol-".$qty = $row['volume'];
        echo "<br>";
        if ($bid >= $tradeProfit) {
            $user = $dbcon->fetchSingle("`user`", "`userid`='$userId'");
            if ($user) {
                echo "User Balance - ".$oldBalance = number_format(($user['balance']), 2, '.', '');
                echo "<br>";
                echo  "Trade Profit -".$creditAmount = $tradeProfit * $qty*100;
                echo "<br>";
                echo  "Purchased Price - ".$buy_price    = $buy_price * $qty*100;
                echo "<br>";
                echo  "Actual Price- ".$act_buy_price    = number_format(($buy_price * $qty*10), 2, '.', '');
                echo "<br>";
                 $netProfit    = number_format(($creditAmount-$buy_price), 2, '.', '');
               
                $buyDate = DateTime::createFromFormat('Y-m-d', $row['buy_date']);
                if (!$buyDate) $buyDate = new DateTime(); // fallback
                $days = max(1, (new DateTime())->diff($buyDate)->days);
                
                echo "Swap Charge /day-".$swapCharge = number_format(($swapRate * $qty*1000* $days), 2, '.', '');
                echo "<br>";
                $netProfitx    = number_format(($netProfit-$swapCharge), 2, '.', '');
                echo "Commission - ".$commission   = number_format(($netProfitx * $commissionRate),2,'.', '');
                echo "<br>";
                echo  "NET Profit- ".$netProfitxs    = number_format(($netProfitx-$commission), 2, '.', '');
                echo "<br>";
                //echo "Net Cred- ".$netCredit = (($creditAmount - $commission )- $swapCharge);
                echo "Net Credit- ".$netCredits    =number_format((max(0, $act_buy_price + $netProfitxs)), 2, '.', '');
                echo "<br>";
                echo  "Update WLT- ".$newBalance = $oldBalance + $netCredits;
                $dbcon->updateTable("`user`", "`balance`='$newBalance'", "`id`='{$user['id']}'");

                $dbcon->updateTable("`trade_history`","`status`='0',`swap_charge`='$swapCharge',`commission`='$commission',`profit`='$netProfitxs'", "`id`='$tradeId'");

            } else {
                writeLog("User not found for trade_id={$tradeId}, userid={$userId}");
            }
        }
    }
}

// --- Main Loop ---
for ($i = 0; $i < $iterations; $i++) {
    $startTime = microtime(true);

    try {
        $bid = fetchGoldPrice($apiUrl, $apiToken);
        processOnce($dbcon, $bid, $commissionRate, $swapRate);
    } catch (Exception $e) {
        writeLog("Error: " . $e->getMessage());
    }

    $elapsed = microtime(true) - $startTime;
    $sleepTime = max(0, $interval - $elapsed);
    sleep($sleepTime);
}

writeLog("Gold price check script completed after {$iterations} iterations.");
?>
