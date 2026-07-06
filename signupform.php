<?php

$conn = mysqli_connect("localhost", "root", "", "schooldb");

if (!$conn) {
    die("Connection Failed");
}

if (isset($_POST['signup'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $uname = $_POST['uname'];

    // Password Encrypt
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    // Check Username Exists
    $check = mysqli_query($conn, "SELECT * FROM signupform WHERE uname='$uname'");
    if (!$check) {
        die("Query Error: " . mysqli_error($conn));
    }
    if (mysqli_num_rows($check) > 0) {

        echo "Username already exists.";

    } else {

        $sql = "INSERT INTO signupform(fname,lname,uname,pass)
                VALUES('$fname','$lname','$uname','$pass')";

        if (mysqli_query($conn, $sql)) {

            header("Location: school.html");
            exit();
            echo "Registration Successful";
        } else {
            echo "Error";
        }
    }

}

?>