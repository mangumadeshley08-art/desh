<?php
// Dashboard overview: summary counts
// Pending requests
$sql = "SELECT COUNT(*) as pending FROM document_requests WHERE user_id=? AND status='pending'";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
$pending = $row['pending'];

// Approved requests
$sql2 = "SELECT COUNT(*) as approved FROM document_requests WHERE user_id=? AND status='approved'";
$stmt2 = mysqli_prepare($conn,$sql2);
mysqli_stmt_bind_param($stmt2,"i",$user_id);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
$row2 = mysqli_fetch_assoc($result2);
$approved = $row2['approved'];

echo "<h1>Welcome, $username!</h1>";
echo "<p>This is your Barangay Dashboard. Quick summary below:</p>";
echo "<div class='dashboard-cards'>
        <div class='card'><h3>Pending Requests</h3><p>$pending</p></div>
        <div class='card'><h3>Approved Documents</h3><p>$approved</p></div>
      </div>";
?>
