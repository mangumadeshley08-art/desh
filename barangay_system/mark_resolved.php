<?php
include 'config.php';
if (!isset($_GET['id'])) exit('No id');
$id = intval($_GET['id']);
mysqli_query($conn,"UPDATE reports SET status='Resolved' WHERE id=$id");
header("Location: admin_dashboard.php?page=manage_reports");
exit;
?>
