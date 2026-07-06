<?php

$conn = mysqli_connect("localhost", "root", "", "schooldb");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['uname']);
    $password = $_POST['pass'];

    $sql = "SELECT * FROM signupform WHERE uname='$username'";

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }
    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['pass'])) {

            $_SESSION['uname'] = $row['uname'];

            header("Location: School.html");
            exit();

        } else {

            echo "<script>alert('Wrong Password');</script>";

            header("Location: School.html");
            exit();

        }

    } else {

        echo "<script>alert('Username not found');</script>";


    }
}

?>