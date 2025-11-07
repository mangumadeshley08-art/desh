<?php
if (!isset($conn)) {
    include 'config.php';
}
if (!isset($_SESSION)) {
    session_start();
}

$user_id = $_SESSION['user_id'] ?? 0;
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doc_type = trim($_POST['doc_type']);
    $purpose = trim($_POST['purpose']);

    if (!empty($doc_type) && !empty($purpose)) {
        $sql = "INSERT INTO document_requests (user_id, document_type, purpose, status, created_at)
                VALUES (?, ?, ?, 'Pending', NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $doc_type, $purpose);

        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='alert success'>Request submitted successfully! Please wait for admin approval.</div>";
        } else {
            $message = "<div class='alert error'>Failed to submit request. Try again later.</div>";
        }
    } else {
        $message = "<div class='alert warning'>Please fill in all fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Document | User Dashboard</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #2c3e50, #4ca1af);
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .request-container {
        background: rgba(255, 255, 255, 0.15);
        padding: 30px;
        border-radius: 15px;
        max-width: 600px;
        margin: 70px auto;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    }

    h2 {
        text-align: center;
        color: #00bfff;
        margin-bottom: 25px;
        font-size: 26px;
    }

    form label {
        display: block;
        margin: 10px 0 5px;
        font-weight: 500;
        color: #f0f8ff;
    }

    select, input[type="text"] {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 15px;
        margin-bottom: 15px;
        background: rgba(255,255,255,0.9);
        color: #000;
        box-sizing: border-box;
    }

    /* Make sure textbox and dropdown align perfectly */
    select {
        height: 45px;
    }
    input[type="text"] {
        height: 45px;
    }

    button {
        background: #00bfff;
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        transition: 0.3s;
        display: block;
        margin: 0 auto;
    }

    button:hover {
        background: #0099cc;
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 500;
        backdrop-filter: blur(4px);
    }
    .alert.success { background: rgba(0,255,0,0.15); color: #00ff88; }
    .alert.error { background: rgba(255,0,0,0.15); color: #ff6666; }
    .alert.warning { background: rgba(255,255,0,0.15); color: #ffeb3b; }
</style>
</head>
<body>

<div class="request-container">
    <h2>Request a Document</h2>
    <?= $message ?>

    <form method="POST">
        <label>Document Type:</label>
        <select name="doc_type" required>
            <option value="">-- Select Document --</option>
            <option value="Barangay Clearance">Barangay Clearance</option>
            <option value="Certificate of Residency">Certificate of Residency</option>
            <option value="Business Permit">Business Permit</option>
            <option value="Indigency Certificate">Indigency Certificate</option>
        </select>

        <label>Purpose / Reason:</label>
        <input type="text" name="purpose" placeholder="Enter purpose..." required>

        <button type="submit">Submit Request</button>
    </form>
</div>

</body>
</html>
