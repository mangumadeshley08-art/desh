<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Not logged in";
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {

    $file = $_FILES['profile_picture'];
    $filename = time() . '_' . basename($file['name']);
    $target_dir = "uploads/";

    // Create uploads folder if not exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $target_file = $target_dir . $filename;
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_types)) {
        http_response_code(400);
        echo "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
        exit();
    }

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Save to database
        $stmt = mysqli_prepare($conn, "UPDATE users SET profile_picture=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $target_file, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Return file path to JS (AJAX)
        echo $target_file;
        exit();
    } else {
        http_response_code(500);
        echo "Failed to upload file.";
        exit();
    }
} else {
    http_response_code(400);
    echo "No file selected or upload error.";
    exit();
}
?>
