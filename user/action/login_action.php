
<?php include_once("../common/application-top.php");

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}
function clean_input($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}


$email    = clean_input($_POST['userid'] ?? '');
$password = $_POST['password'] ?? '';
$remember = $_POST['remember'] ?? '';


$errors = [];

$user = $dbcon->fetchSingle("`user`", "`email`='{$email}'");

// Validation

if (empty($email)  || empty($password)) {
    $errors[] = "Please enter a valid email/userid and password.";
}
if ($user && (($user['password'] === '')) && ($email === $user['email'])) {
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}



if (!$user || !password_verify($password, $user['password'])) {
    $errors[] = "Invalid  password.";
}
if (!$user || ($email != $user['email'] && $email != $user['userid'])) {
    $errors[] = "Invalid Username or Userid.";
}

if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    header("Location: ../pages/login.php");
    exit;
} else {

date_default_timezone_set('Asia/Kolkata');
        $currentDateTime = date("Y-m-d H:i:s");
    if ($user['status'] == '1') {
        // === LOGIN SUCCESS ===
        $_SESSION['id']       = $user['id'];
        $_SESSION['user_name']     = $user['username'];
        $_SESSION['user_id']   = $user['userid'];
        $_SESSION['logged_in']     = true;
        $_SESSION['login_time'] = $currentDateTime;

        $loggedData['id']       = $user['id'];
        $loggedData['user_name']     = $user['username'];
        $loggedData['user_id']   = $user['userid'];
        $loggedData['logged_in']     = true;
        ######################## #end ###################
        $_SESSION['logged_info'] = $loggedData;

        if ($remember) {
            setcookie("user_id", $user['id'], time() + (30 * 24 * 60 * 60), "/", "", false, true);
        }
        
        $data = "
        login_time='{$currentDateTime}',
        userid = '{$user['userid']}'
    ";
        $insert = $dbcon->insertSet("`user_log`", $data);
        if ($insert) {
            header("Location: dashboard/user_dashboard.php");
            $redirect = $_SESSION['redirect_after_login'] ?? '../pages/user_dashboard.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        }
    } else {
        $_SESSION['login_error'] = "Your account has been temporarily blocked. Please contact the support team.";
        header("Location: ../pages/login.php");
        exit;
    }
}

?>