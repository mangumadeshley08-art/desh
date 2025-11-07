<?php
include 'config.php';
if(!isset($_GET['id'])) exit;
$id = intval($_GET['id']);
mysqli_query($conn,"DELETE FROM announcements WHERE id=$id");
header("Location: admin_dashboard.php?page=manage_announcements");
exit;
?>
