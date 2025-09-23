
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

$first     = clean_input($_POST['first'] ?? '');
$last   = clean_input($_POST['last'] ?? '');
$email    = clean_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmpass = $_POST['conpassword'] ?? '';
$refferal = $_POST['reffer'] ?? '';
$agree    = isset($_POST['agree']);
$name     = $first . " " . $last;

$errors = [];
if($refferal !=''){
 $userref = $dbcon->countRows("`user`", "`ref_code`='{$refferal}'");
}
$usremail = $dbcon->countRows("`user`", "`email`='{$email}'");
// Validation
if (empty($name) || strlen($name) < 2) {
    $errors[] = "Name must be at least 2 characters.";
}
if ($usremail > 0) {
    $errors[] = "This Email is already registered.";
}
if (!empty($refferal) && $userref == 0 ) {
    $errors[] = "Invalid Referral Code";
}

// if (!preg_match('/^[0-9]{10,15}$/', $mobile)) {
//     $errors[] = "Invalid phone number format.";
// }

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (empty($password) || strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
}
if (empty($password) || ($password != $confirmpass)) {
    $errors[] = "Password ansd Confirm Paswword must be same";
}

if (!$agree) {
    $errors[] = "You must agree to the Terms and Privacy Policy.";
}

if (!empty($errors)) {
    $_SESSION['signup_errors'] = $errors;
    header("Location: ../pages/signup.php");
    exit;
} else {
    
    $prefix = strtoupper(substr($first, 0, 3)); // Initial 3-letter prefix

    // Step 1: Get current max suffix for this prefix
    $query = "SELECT MAX(CAST(SUBSTRING(`ref_code`, 4) AS UNSIGNED)) AS max_suffix 
          FROM `user` 
          WHERE `ref_code` LIKE '{$prefix}%'";

    $result = $dbcon->executeQuery($query);
    $code = '';

    if ($result && $row = $result->fetch_assoc()) {
        $maxSuffix = (int)$row['max_suffix'];

        if ($maxSuffix < 999) {
            $nextSuffix = str_pad($maxSuffix + 1, 3, "0", STR_PAD_LEFT);
            $code = $prefix . $nextSuffix;
        } else {
            $newprefix = strtoupper(substr($first, -3));
            $lastCodeQuery = "SELECT MAX(CAST(SUBSTRING(`ref_code`, 4) AS UNSIGNED)) AS max_suffix 
          FROM `user` 
          WHERE `ref_code` LIKE '{$newprefix}%'";
            $lastResult = $dbcon->executeQuery($lastCodeQuery);
            if ($lastResult && $lastRow = $lastResult->fetch_assoc()) {
                $maxSuffix = (int)$lastRow['max_suffix'];
                $code = $newprefix . str_pad($maxSuffix + 1, 3, "0", STR_PAD_LEFT);
            } else {
                $code = $prefix . '001';
            }        }
    } else {
        $code = $prefix . '001';
    }
    $result = $dbcon->getLastid("`user`");
    if ($result) {
        $no = (int) filter_var($result['userid'], FILTER_SANITIZE_NUMBER_INT);
        $usrid = 'VIC' . ($no + 1);
    } else {
        $usrid = 'VIC100001';
    }
    $finalpass = password_hash($password, PASSWORD_BCRYPT);
    $data = "
        first_name='{$first}',
        last_name='{$last}',
        username='{$name}',
        email='{$email}', 
        password='{$finalpass}',
        userid = '{$usrid}',
        ref_code = '{$code}',
        ref_by='{$refferal}'
    ";
    $insert = $dbcon->insertSet("`user`", $data);
    if ($insert) {
        $_SESSION['login_success'] = "Registration successful ! You can now log in.";
        header("Location: ../pages/login.php");
        exit;
    }
}

?>