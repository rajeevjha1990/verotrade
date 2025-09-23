<?php
session_start();
$fnar = explode("/",$_SERVER['PHP_SELF']);
$curfilename = explode(".",end($fnar));
define('CURRENT_FILENAME',$curfilename[0]);
$pageLink=basename($_SERVER['PHP_SELF'], ".php");
$pageTitle=str_replace("-"," ",$pageLink);
include '../../config/dbconn.php';
$dbcon = new DBConn('web');
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (!empty($_SESSION['user_id'])) {
    $consData = $dbcon->fetchSingle("`user`","`userid`='$_SESSION[user_id]'");
}


?>
<?php
/*header("HTTP/1.1 503 Service Unavailable");
$allowed_ips = [
    '49.37.66.217', 
    '2409:4091:302b:4e00:64f7:a2da:8fd6:83ef'
];

$client_ip = $_SERVER['REMOTE_ADDR'];

if (!in_array($client_ip, $allowed_ips)) {
    include_once 'under_maintenance.php';
    // Show maintenance page
   
    exit;
}*/
?>
