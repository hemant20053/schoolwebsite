<?php
session_start();

require_once "config.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

$sql = "SELECT * FROM admin_users WHERE username=? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {

    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {

        $_SESSION['admin_id'] = $user['id'];

        $_SESSION['admin_username'] = $user['username'];

        header("Location: dashboard.php");
        exit();

    }

}

header("Location: adminlog.php?error=1");
exit();