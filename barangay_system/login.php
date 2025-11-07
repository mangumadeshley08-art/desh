<?php
session_start();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Barangay System</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: url('https://www.elmhurst.edu/wp-content/uploads/2020/02/what-is-community-health-illustration.jpg') no-repeat center center/cover;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 0;
}
.container {
    background: #004aad;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    z-index: 1;
    position: relative;
    width: 100%;
    max-width: 400px;
    color: white;
    text-align: center;
}
.container.error input {
    border: 2px solid #ff4d4d;
    background-color: #ffe6e6;
}
.warning {
    background-color: #ff4d4d;
    color: white;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-weight: bold;
}
.logo {
    width: 100px;
    height: 100px;
    margin-bottom: 15px;
    border-radius: 50%;
    border: 2px solid white;
    object-fit: cover;
}
.container h2 {
    color: #ffffff;
    margin-bottom: 20px;
}
.container form {
    display: flex;
    flex-direction: column;
    text-align: left;
}
.container input, .container select {
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
}
.container button {
    padding: 12px;
    margin-top: 15px;
    background-color: white;
    color: #004aad;
    font-weight: bold;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    transition: 0.3s;
}
.container button:hover {
    background-color: #e0e0e0;
}
.container p {
    margin-top: 15px;
    color: #fff;
    font-size: 14px;
}
.container a {
    color: #ffeb3b;
    text-decoration: none;
    font-weight: bold;
}
.container a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="overlay"></div>

<div class="container <?= $error ? 'error' : '' ?>">
    <img src="uploads/logo.png" alt="Barangay Logo" class="logo">

    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="warning">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="login_action.php" method="POST">
        <select name="loginType" required>
            <option value="" disabled selected>Select Login Type</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Sign Up</a></p>
</div>

</body>
</html>
