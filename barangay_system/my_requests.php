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

// Fetch all requests for the logged-in user
$sql = "SELECT * FROM document_requests WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Requests | User Dashboard</title>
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
            max-width: 1000px;
            background: rgba(255, 255, 255, 0.1);
            margin: 80px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
            font-size: 16px;
            color: #f0f0f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: rgba(0, 0, 0, 0.3);
            color: #fff;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.05);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.15);
            transition: 0.3s;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }
        .status-approved {
            color: lightgreen;
            font-weight: bold;
        }
        .status-released {
            color: cyan;
            font-weight: bold;
        }

        .no-requests {
            text-align: center;
            padding: 20px;
            color: #ccc;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>My Requests / Records</h1>
        <p>All your submitted document requests and their status:</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Document Type</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Date Requested</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['document_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                            <td>
                                <?php 
                                    $status = $row['status'];
                                    if($status == 'pending') echo "<span class='status-pending'>Pending</span>";
                                    elseif($status == 'approved') echo "<span class='status-approved'>Approved</span>";
                                    elseif($status == 'released') echo "<span class='status-released'>Released</span>";
                                ?>
                            </td>
                            <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-requests">No requests found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
