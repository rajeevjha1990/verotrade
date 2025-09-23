
<?php
include_once("../common/application-top.php");
if (!empty($_SESSION['user_id'])) {
    $userData = $dbcon->fetchSingle("`user`", "`userid`='$_SESSION[user_id]'");
} else {
    header('location:login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" &&  isset($_POST['usd']) && isset($_POST['inr']) && isset($_POST['acno'])) {
    function clean_input($data)
    {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    $USD     = clean_input((mysqli_real_escape_string($dbcon->conn,$_POST['usd'] ?? '')));
    $INR   = clean_input((mysqli_real_escape_string($dbcon->conn,$_POST['inr'] ?? '')));
    $acname   = clean_input ((mysqli_real_escape_string($dbcon->conn,$_POST['acname'] ?? '')));
    $ifsc = clean_input((mysqli_real_escape_string($dbcon->conn,$_POST['ifsc'] ?? '')));
    $cacno = clean_input((mysqli_real_escape_string($dbcon->conn,$_POST['cacno'] ?? '')));
    $acno = clean_input((mysqli_real_escape_string($dbcon->conn,$_POST['acno'] ?? '')));
    $usrid = $_SESSION['user_id'];

   if($acno != $cacno){
     $_SESSION['errors'] = "A/C no. and confirm A/C no. does not match.";
        header("Location: ../pages/withdraw.php");
        exit;
   }
else{

          $result = $dbcon->getLastid("`withdraw_request`");
    if ($result) {
        $no = (int) filter_var($result['txn_no'], FILTER_SANITIZE_NUMBER_INT);
        $txn = 'VTXWN' . ($no + 1);
    } else {
        $txn = 'VTXWN100001';
    }
         date_default_timezone_set('Asia/Kolkata'); 
$currentDateTime = date("Y-m-d H:i:s");
        $fields = [
            'req_inr'  => $INR,
            'paid_usd' => $USD,
            'account_name'   => $acname,
            'ifsc_code' => $ifsc,
            'account_no' => $ifsc,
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
            $result = $dbcon->insertSet("`withdraw_request`", $insertFields);
            if ($result) {
                $_SESSION['success'] = "Withdrawal request generated successfully ! You Can track from here ";
                header("Location: ../pages/withdraw-list.php");
            } else {
                $_SESSION['errors'] = "Something went wrong!";
                header('location:../pages/withdraw.php');
            }
        } else {
            $_SESSION['errors'] = "No changes were made.";
            header('location:../pages/withdraw.php');
        };
    }} else {
    http_response_code(405);
    exit("Invalid request.");
}
?>