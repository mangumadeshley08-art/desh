<?php
include 'config.php';

if(!isset($_POST['id'])) {
    echo "No request ID provided.";
    exit;
}

$id = intval($_POST['id']);

$res = mysqli_query($conn, "SELECT d.*, u.fullname, u.email 
                            FROM document_requests d 
                            JOIN users u ON d.user_id=u.id 
                            WHERE d.id=$id LIMIT 1");

if(mysqli_num_rows($res) == 0){
    echo "Request not found.";
    exit;
}

$r = mysqli_fetch_assoc($res);
?>

<h3>Request Details</h3>
<table style="width:100%;border-collapse:collapse;">
<tr><td><strong>ID:</strong></td><td><?= $r['id'] ?></td></tr>
<tr><td><strong>User:</strong></td><td><?= htmlspecialchars($r['fullname']) ?> (<?= htmlspecialchars($r['email']) ?>)</td></tr>
<tr><td><strong>Document Type:</strong></td><td><?= htmlspecialchars($r['document_type']) ?></td></tr>
<tr><td><strong>Date Requested:</strong></td><td><?= htmlspecialchars($r['created_at']) ?></td></tr>
<tr><td><strong>Status:</strong></td>
    <td>
        <?php
            $status_color = match($r['status']){
                'pending'=>'orange',
                'approved'=>'green',
                'released'=>'blue',
                default=>'gray'
            };
            echo "<span style='color:$status_color;font-weight:bold;'>".htmlspecialchars($r['status'])."</span>";
        ?>
    </td>
</tr>
<tr><td><strong>Additional Details:</strong></td><td><?= nl2br(htmlspecialchars($r['details'] ?? 'N/A')) ?></td></tr>
</table>
