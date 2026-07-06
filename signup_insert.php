<?php
require_once "config.php";

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO admin_users(username,email,password)
VALUES(?,?,?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);

mysqli_stmt_execute($stmt);

header("Location: adminlog.php");
exit();
?>