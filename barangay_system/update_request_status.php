<?php
include 'config.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

$allowed_status = ['pending','approved','rejected','released'];

if($id <= 0 || !in_array($status, $allowed_status)){
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$update = mysqli_query($conn, "UPDATE document_requests SET status='$status' WHERE id=$id");

if($update){
    echo json_encode(['success' => true, 'status' => $status]);
} else {
    echo json_encode(['error' => 'Failed to update status']);
}
