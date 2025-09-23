<?php
include_once("../common/application-top.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Invalid request.";
    exit;
}

$email = mysqli_real_escape_string($dbcon->conn, $_POST['email'] ?? '');
$newPassword = mysqli_real_escape_string($dbcon->conn, $_POST['newPassword'] ?? '');
$confirmPassword = mysqli_real_escape_string($dbcon->conn, $_POST['confirmPassword'] ?? '');

if (empty($newPassword) || empty($confirmPassword)) {
    $_SESSION['error'] = "Both password fields are required.";
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}
if (empty($newPassword) || strlen($newPassword) < 6) {
   $_SESSION['error'] = "Password length must be 6.";
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}

if ($newPassword !== $confirmPassword) {
    $_SESSION['error'] = "New and confirm password do not match.";
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}

if (empty($email)) {
    $_SESSION['error'] = "Invalid email.";
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}

// Sanitize email
$email = mysqli_real_escape_string($dbcon->conn, $email);

// Hash password
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

// Update password in database
$query = "`password` = '$hashedPassword'";
$updated = $dbcon->updateTable("`user`", $query, "`email` = '$email'");

if ($updated) {
    $_SESSION['login_success'] = "Password updated successfully. You can now login.";
    header("Location: ../pages/login.php");
    exit;
} else {
    $_SESSION['error'] = "Failed to update password. Try again.";
    header("Location: ../pages/change-pass.php?email=" . urlencode($email));
    exit;
}
?>
