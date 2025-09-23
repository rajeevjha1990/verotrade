
<?php
include_once("../common/application-top.php");
if (!empty($_SESSION['user_id'])) {
    $userData = $dbcon->fetchSingle("`user`", "`userid`='$_SESSION[user_id]'");
} else {
    header('location:login.php');
    exit();
}
// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST" &&  isset($_POST['usd']) && isset($_POST['inr']) && isset($_POST['utr'])) {
    function clean_input($data)
    {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    $USD     = clean_input($_POST['usd'] ?? '');
    $INR   = clean_input($_POST['inr'] ?? '');
    $UTR   = clean_input($_POST['utr'] ?? '');
    $usrid = $_SESSION['user_id'];
    $errors = [];
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../pages/deposit.php");
        exit;
    } else {
          $result = $dbcon->getLastid("`deposit_request`");
    if ($result) {
        $no = (int) filter_var($result['txn_no'], FILTER_SANITIZE_NUMBER_INT);
        $txn = 'VTXDN' . ($no + 1);
    } else {
        $txn = 'VTXDN100001';
    }
    date_default_timezone_set('Asia/Kolkata'); 
$currentDateTime = date("Y-m-d H:i:s");
        $fields = [
            'req_usd'  => $USD,
            'paid_inr' => $INR,
            'utr_no'   => $UTR,
            'userid'   => $usrid,
            'txn_no'   =>$txn,
            'req_date' => $currentDateTime,
            'res_date' => ''
        ];
        $insertFields = [];
        foreach ($fields as $key => $value) {
            $trimmed = trim($value);
            if ($trimmed !== '') {
                $insertFields[] = "{$key} = '{$trimmed}'";
            }
        }
        if (!empty($insertFields)) {
            $insertFields = implode(', ', $insertFields);
            $result = $dbcon->insertSet("`deposit_request`", $insertFields);
            if ($result) {
                $_SESSION['success'] = "Deposit request generated successfully ! You Can track from here ";
                header("Location: ../pages/deposit-list.php");
            } else {
                $_SESSION['errors'] = "Something went wrong!";
                header('location:../pages/deposit.php');
            }
        } else {
            $_SESSION['errors'] = "No changes were made.";
            header('location:../pages/deposit.php');
        };
    }
} else {
    http_response_code(405);
    exit("Invalid request.");
}
?>