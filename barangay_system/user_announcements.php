<?php
// Include database connection
include 'config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Only allow logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Announcements | User Dashboard</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af); /* same as report concern */
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.15);
            margin: 80px auto;
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #00bfff;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .announcement {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .announcement h3 {
            margin-top: 0;
            font-size: 20px;
            color: #00bfff;
        }

        .announcement p {
            margin: 10px 0;
            line-height: 1.6;
            color: #f0f8ff;
        }

        .announcement small {
            display: block;
            text-align: right;
            color: #cceeff;
            font-size: 13px;
        }

        .no-announcements {
            text-align: center;
            color: #ccc;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📢 Barangay Announcements / News</h2>

        <?php
        $sql = "SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 10";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)){
                echo "<div class='announcement'>
                        <h3>".htmlspecialchars($row['title'])."</h3>
                        <p>".nl2br(htmlspecialchars($row['content']))."</p>
                        <small>📅 " . date('F d, Y', strtotime($row['date_posted'])) . "</small>
                      </div>";
            }
        } else {
            echo "<p class='no-announcements'>No announcements yet.</p>";
        }
        ?>
    </div>
</body>
</html>
