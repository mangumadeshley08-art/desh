<?php
// Include database connection if needed (optional for this page)
include 'config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: restrict access to logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Map / Directory | User Dashboard</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af); /* same bg as dashboard */
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.15);
            margin: 70px auto;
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

        iframe {
            width: 100%;
            height: 450px;
            border: none;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        p {
            font-size: 18px;
            margin-bottom: 10px;
            color: #f0f8ff;
        }

        ul {
            list-style: none;
            padding-left: 0;
        }

        ul li {
            background: rgba(255,255,255,0.1);
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: #f0f8ff;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        ul li::before {
            content: "📞";
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🗺️ Barangay Map</h2>

        <!-- Embedded Google Map -->
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387190.27991449046!2d121.000000!3d12.879721!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c7d9a2e7d5b7%3A0x0!2sPhilippines!5e0!3m2!1sen!2sph!4v1699113600000!5m2!1sen!2sph" 
            allowfullscreen 
            loading="lazy">
        </iframe>

        <p><strong>Contact Numbers:</strong></p>
        <ul>
            <li><strong>Barangay Hall:</strong> 0912 345 6789</li>
            <li><strong>Health Center:</strong> 0919 876 5432</li>
            <li><strong>Emergency Hotline:</strong> 911</li>
        </ul>
    </div>
</body>
</html>
