<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginType = $_POST['loginType'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password) || empty($loginType)) {
        $_SESSION['login_error'] = "Please fill all fields and select login type.";
        header("Location: login.php");
        exit();
    }

    // --- ADMIN LOGIN ---
    if ($loginType === 'admin') {
        $default_user = "admin";
        $default_pass = "Admin@123";

        if ($username === $default_user && $password === $default_pass) {
            $_SESSION['admin_username'] = $username;
            $_SESSION['is_admin'] = true;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid admin username or password!";
            header("Location: login.php");
            exit();
        }
    }

    // --- USER LOGIN ---
    elseif ($loginType === 'user') {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: user_dashboard.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Incorrect username or password!";
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "Account not found!";
            header("Location: login.php");
            exit();
        }
    }

    // --- INVALID TYPE ---
    else {
        $_SESSION['login_error'] = "Please select a valid login type.";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
