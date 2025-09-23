<?php include_once ("../common/application-top.php");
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
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['newPassword'])) {

    // Validate input
    $existingPassword = mysqli_real_escape_string($dbcon->conn, $_POST['existingPassword']);
    $newPassword = mysqli_real_escape_string($dbcon->conn, $_POST['newPassword']);
    $confirmPassword = mysqli_real_escape_string($dbcon->conn, $_POST['confirmPassword']);
   
    if ($newPassword !== $confirmPassword) {
        $_SESSION['error'] = "New and confirm password do not match.";
        header("Location: ../pages/change-password.php");
        exit;
    }
    if (!$userData || !password_verify($existingPassword, $userData['password'])) {
        $_SESSION['error'] = "Existing password is incorrect.";
        header("Location: ../pages/change-password.php");
        exit;
    }
    else{
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $query = "`password` = '$hashedPassword'";
    $updated = $dbcon->updateTable("`user`", $query, "`id` = '{$userData['id']}'");

    if ($updated) {
        $_SESSION['success'] = "Password updated successfully.";
        header("Location: ../pages/change-password.php");
    } else {
        $_SESSION['error'] = "Failed to update password. Try again.";
        header("Location: ../pages/change-password.php");
    }

     header("Location: ../pages/change-password.php");
    exit;}


}
?>