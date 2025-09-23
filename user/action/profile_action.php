
<?php
include_once("../common/application-top.php");
if (!empty($_SESSION['user_id'])) {
    $userData = $dbcon->fetchSingle("`user`", "`userid`='$_SESSION[user_id]'");
} else {
    header('location:login.php');
    exit();
}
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
$mobile = clean_input($_POST['mobile'] ?? '');
$address =clean_input($_POST['address'] ?? '');
$city =clean_input($_POST['city'] ?? '');
$state =clean_input($_POST['state'] ?? '');
$pincode =clean_input($_POST['pincode'] ?? '');
$country =clean_input($_POST['country'] ?? '');
$aadhar =clean_input($_POST['aadhar'] ?? '');
$pan    = clean_input($_POST['pan']??'');
$name     =$first." ".$last;
$errors = [];

// Validation
if (empty($name) || strlen($name) < 2) {
    $errors[] = "Name must be at least 2 characters.";
}

if (!empty($mobile) && (!preg_match('/^[0-9]{10,15}$/', $mobile) || strlen($mobile) != 10)) {
    $errors[] = "Invalid phone number format.";
}


if (!empty($aadhar) && strlen($password) != 12) {
    $errors[] = "Aadhar no. must be 12 digits.";
}
if (!empty($pan) && strlen($pan) != 10) {
    $errors[] = "Pancard no. must be 10 digits.";
}

if (!empty($pincode) && strlen($pincode) != 6) {
    $errors[] = "pincode must be 6 digits.";
}


if (!empty($errors)) {
    $_SESSION['profile_errors'] = $errors;
    header("Location: ../pages/profile.php");
    exit;
}
else{ 
 
     $fields = [
    'first_name'     => $_POST['first'] ?? '',
    'last_name'  => $_POST['last'] ?? '',
    'phone'        => $_POST['mobile'] ?? '',
    'city'     => $_POST['city'] ?? '',
    'state'    => $_POST['state'] ?? '',
    'country' => $_POST['country'] ?? '',
    'aadhar'    => $_POST['aadhar'] ?? '',
    'pancard'      => $_POST['pan']??'',
    'address'       =>$_POST['address'] ?? '',
    'pincode'      => $_POST['pincode'] ?? '',
    'username'    => $name,
];
$updateFields = [];

foreach ($fields as $key => $value) {
    $trimmed = trim($value);
    if ($trimmed !== '') {
        $updateFields[] = "{$key} = '{$trimmed}'";
    }
}

if (!empty($updateFields)) {
    $updateSet = implode(', ', $updateFields);
    $result = $dbcon->updateTable("`user`", $updateSet, "`id` = '{$userData['id']}'");
    if ($result) {
	 $_SESSION['profile_success'] = "Profile Updated successfully !";
        header("Location: ../pages/profile.php");
    } else {
        $_SESSION['profile_errors'] = "Something went wrong!";
		header('location:../pages/profile.php');
    }
} else {
    $_SESSION['profile_errors'] = "No changes were made.";
    header('location:../pages/profile.php');
}


}
?>