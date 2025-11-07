<?php
// Include database connection
include 'config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Restrict access to logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedules / Events | User Dashboard</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af); /* same as others */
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

        .event {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .event h3 {
            margin-top: 0;
            font-size: 20px;
            color: #00bfff;
        }

        .event p {
            margin: 8px 0;
            line-height: 1.6;
            color: #f0f8ff;
        }

        .event small {
            display: block;
            text-align: right;
            color: #cceeff;
            font-size: 13px;
        }

        .no-events {
            text-align: center;
            color: #ccc;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📅 Schedules / Events</h2>

        <?php
        // Fetch upcoming events
        $sql = "SELECT * FROM events ORDER BY event_date ASC";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='event'>
                        <h3>" . htmlspecialchars($row['event_name']) . "</h3>
                        <p><strong>Date:</strong> " . date('F d, Y', strtotime($row['event_date'])) . "</p>
                        <p><strong>Location:</strong> " . htmlspecialchars($row['location']) . "</p>";

                if (!empty($row['description'])) {
                    echo "<p><strong>Details:</strong> " . nl2br(htmlspecialchars($row['description'])) . "</p>";
                }

                echo "<small>📢 Added on " . date('F d, Y', strtotime($row['created_at'])) . "</small>
                      </div>";
            }
        } else {
            echo "<p class='no-events'>No scheduled events at the moment.</p>";
        }
        ?>
    </div>
</body>
</html>
