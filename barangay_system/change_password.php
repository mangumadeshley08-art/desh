<?php
include 'config.php'; // session already started in admin_dashboard.php

// Only allow admin
if (!isset($_SESSION['admin_username']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Get user ID from GET
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid user ID.");
}

// Default password
$default_password = "123456"; // change if needed
$hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

// Update user password in database
$update = mysqli_query($conn, "UPDATE users SET password='$hashed_password' WHERE id=$id");

if ($update) {
    echo "<script>
        alert('✅ Password for user ID $id reset to default ($default_password)');
        window.location.href='?page=manage_users';
    </script>";
} else {
    echo "<script>
        alert('❌ Failed to reset password for user ID $id.');
        window.location.href='?page=manage_users';
    </script>";
}
