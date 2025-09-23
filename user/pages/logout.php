<?php
include_once("../common/application-top.php");
date_default_timezone_set('Asia/Kolkata');
if($_SESSION['login_time']){
$currentDateTime = date("Y-m-d H:i:s");
$login_time = $_SESSION['login_time'];
$userid = $_SESSION['user_id'];
 $data = "
        logout_time='{$currentDateTime}'
       
    ";
        $insert = $dbcon->updateTable("`user_log`", $data,"`userid`='$userid' AND `login_time` = '$login_time'");
}
        
// Clear all session variables
$_SESSION = [];

// Remove session cookie (optional but good practice)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Optionally clear custom "remember me" cookie
setcookie("user_id", '', time() - 3600, "/");

// Destroy the session
session_destroy();

// Redirect to login or homepage
header("Location: login.php");
exit;
        
?>