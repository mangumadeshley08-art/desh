<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_type = trim($_POST['issue_type']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $photo_name = "";

    // Handle file upload
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_name = $target_file;
            } else {
                $message = "<p class='error-msg'>⚠️ Failed to upload image. Please try again.</p>";
            }
        } else {
            $message = "<p class='error-msg'>⚠️ Only JPG, JPEG, PNG, or GIF files are allowed.</p>";
        }
    }

    // Insert into database
    if (!empty($issue_type) && !empty($description) && !empty($location)) {
        $sql = "INSERT INTO reports (user_id, issue_type, description, location, photo, status, created_at) 
                VALUES (?, ?, ?, ?, ?, 'pending', NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issss", $user_id, $issue_type, $description, $location, $photo_name);

        if (mysqli_stmt_execute($stmt)) {
            $message = "<p class='success-msg'>Report submitted successfully!</p>";
        } else {
            $message = "<p class='error-msg'>Something went wrong. Please try again.</p>";
        }
    } else {
        $message = "<p class='error-msg'>All fields are required.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report a Concern | User Dashboard</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            max-width: 700px;
            background: rgba(255, 255, 255, 0.1);
            margin: 80px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        h2 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 500;
            margin-bottom: 5px;
        }

        input, textarea {
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-bottom: 15px;
            font-size: 15px;
            outline: none;
            background: rgba(255,255,255,0.2);
            color: white;
        }

        input::placeholder,
        textarea::placeholder {
            color: rgba(255,255,255,0.7);
        }

        input[type="file"] {
            background: none;
            color: #fff;
            border: 1px dashed rgba(255,255,255,0.4);
            padding: 10px;
            cursor: pointer;
        }

        input[type="file"]::-webkit-file-upload-button {
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 12px;
            cursor: pointer;
        }

        button {
            background: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #2980b9;
        }

        .success-msg {
            background: rgba(46, 204, 113, 0.2);
            border-left: 5px solid #2ecc71;
            padding: 10px;
            color: #2ecc71;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .error-msg {
            background: rgba(231, 76, 60, 0.2);
            border-left: 5px solid #e74c3c;
            padding: 10px;
            color: #e74c3c;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        textarea {
            resize: none;
            height: 100px;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Report a Incident</h2>
        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <label for="issue_type">Issue Type:</label>
            <input type="text" name="issue_type" id="issue_type" placeholder="Enter issue type (e.g., Animal Bite, Stray Dog)" required>

            <label for="description">Description:</label>
            <textarea name="description" id="description" placeholder="Describe the issue..." required></textarea>

            <label for="location">Location:</label>
            <input type="text" name="location" id="location" placeholder="Enter location (e.g., Barangay Hall, Zone 3)" required>

            <label for="photo">Attach Photo (optional):</label>
            <input type="file" name="photo" id="photo" accept=".jpg, .jpeg, .png, .gif">

            <button type="submit">Submit Report</button>
        </form>
    </div>
</body>
</html>
