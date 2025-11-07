<?php
include 'config.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if username or email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        // Redirect with error flag
        header("Location: register.php?error=exists");
        exit;
    }

    // Insert new user
    $insert = mysqli_query($conn, "INSERT INTO users (fullname, username, email, password) 
                                   VALUES ('$fullname', '$username', '$email', '$hashed_password')");

    if ($insert) {
        header("Location: login.php");
        exit;
    } else {
        header("Location: register.php?error=failed");
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
?>
