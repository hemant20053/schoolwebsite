<?php
session_start();

if (!isset($_SESSION['uname'])) {
    header("Location: School.html");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Home Page</title>
</head>

<body>

    <h2>Welcome
        <?php echo $_SESSION['uname']; ?>
    </h2>

    <a href="logout.php">Logout</a>

</body>

</html>