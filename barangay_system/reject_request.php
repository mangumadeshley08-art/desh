<?php
include 'config.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($conn, "UPDATE document_requests SET status='rejected' WHERE id=$id");
}

header("Location: manage_requests.php"); // Redirect back
exit();
?>
