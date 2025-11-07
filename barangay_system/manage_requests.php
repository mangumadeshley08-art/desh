<?php
include 'config.php'; // session already started in admin_dashboard.php
?>

<h2>📄 Manage Document Requests</h2>

<?php
// Count summary
$total_requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests"))['c'] ?? 0;
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests WHERE status='pending'"))['c'] ?? 0;
$approved_requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests WHERE status='approved'"))['c'] ?? 0;
$released_requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests WHERE status='released'"))['c'] ?? 0;
?>

<!-- Summary Cards -->
<div class="card-row">
  <div class="card">
    <h3>Total Requests</h3>
    <strong><?= $total_requests ?></strong>
  </div>
  <div class="card">
    <h3>Pending</h3>
    <strong><?= $pending_requests ?></strong>
  </div>
  <div class="card">
    <h3>Approved</h3>
    <strong><?= $approved_requests ?></strong>
  </div>
  <div class="card">
    <h3>Released</h3>
    <strong><?= $released_requests ?></strong>
  </div>
</div>

<!-- Filters -->
<form method="GET" style="margin-bottom:12px; display:flex; gap:8px;">
  <select name="status" style="padding:8px; border-radius:6px; border:1px solid #cfe6f9;">
    <option value="">All Status</option>
    <option value="pending" <?= (($_GET['status'] ?? '')=='pending')?'selected':'' ?>>Pending</option>
    <option value="approved" <?= (($_GET['status'] ?? '')=='approved')?'selected':'' ?>>Approved</option>
    <option value="released" <?= (($_GET['status'] ?? '')=='released')?'selected':'' ?>>Released</option>
  </select>
  <button type="submit" class="btn">Filter</button>
</form>

<!-- Requests Table -->
<section class="card">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>User</th>
  <th>Type</th>
  <th>Date</th>
  <th>Status</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$status_filter = $_GET['status'] ?? '';
$query = "SELECT d.*, u.fullname 
          FROM document_requests d 
          JOIN users u ON d.user_id=u.id ";
if($status_filter) $query .= "WHERE d.status='$status_filter' ";
$query .= "ORDER BY d.created_at DESC";

$res = mysqli_query($conn,$query);

while($r = mysqli_fetch_assoc($res)):
?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= htmlspecialchars($r['fullname']) ?></td>
  <td><?= htmlspecialchars($r['document_type']) ?></td>
  <td><?= htmlspecialchars($r['created_at']) ?></td>
  <td>
    <?php
      $bg_color = match($r['status']){
        'pending' => '#fdf3c1',    // light yellow
        'approved' => '#d4f7d4',   // light green
        'released' => '#c1e7fd',   // light blue
        default => '#eee'
      };
      $text_color = match($r['status']){
        'pending' => '#b58900',
        'approved' => '#2ecc71',
        'released' => '#007acc',
        default => '#555'
      };
      echo "<span style='background:$bg_color;color:$text_color;font-weight:bold;padding:3px 8px;border-radius:6px;'>".htmlspecialchars($r['status'])."</span>";
    ?>
  </td>
  <td class="action-links">
    <a href="#" class="view-request" data-id="<?= $r['id'] ?>">View</a>
    <?php if($r['status'] != 'approved'): ?>
      <a href="#" class="change-status" data-id="<?= $r['id'] ?>" data-status="approved">Approve</a>
    <?php endif; ?>
    <?php if($r['status'] != 'rejected'): ?>
      <a href="#" class="change-status" data-id="<?= $r['id'] ?>" data-status="rejected">Reject</a>
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</section>

<!-- Modal for viewing request -->
<div id="viewModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;">
  <div style="background:#fff;padding:20px;border-radius:10px;min-width:400px;position:relative;">
    <span id="closeModal" style="position:absolute;top:10px;right:15px;cursor:pointer;font-size:18px;font-weight:bold;">&times;</span>
    <div id="modalContent"></div>
  </div>
</div>

<style>
/* Summary Cards */
.card-row {display:flex; gap:15px; margin:20px 0; flex-wrap:wrap;}
.card {flex:1; min-width:150px; background:#fff; border-radius:10px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.06); text-align:center; transition:0.3s;}
.card:hover {box-shadow:0 4px 15px rgba(0,0,0,0.1);}
.card h3 {margin-bottom:10px; font-size:16px; color:#004aad;}
.card strong {font-size:28px; display:block; margin-top:10px; color:#00a8e8;}

/* Table */
section.card {margin:20px 0; background:#fff; padding:15px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.06);}
table {width:100%; border-collapse:collapse; margin-top:10px;}
th {background:#004aad; color:#fff; padding:10px; border:1px solid #757779ff; font-size:14px; text-align:left;}
td {padding:10px; border:1px solid #757779ff; font-size:14px; text-align:left; color:black;}
tbody tr:hover {background:#f1f9ff;}

/* Buttons */
.btn {background:#00a8e8; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold; text-decoration:none;}
.btn:hover {background:#0085c7; text-decoration:none;}

/* Action Links */
.action-links a {margin-right:8px; color:#004aad; text-decoration:none; font-weight:600;}
.action-links a:hover {text-decoration:underline;}

/* Modal */
#viewModal {display:flex;}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // View request
    $('.view-request').click(function(e){
        e.preventDefault();
        var id = $(this).data('id');
        $.post('view_request.php',{id:id}, function(data){
            $('#modalContent').html(data);
            $('#viewModal').fadeIn();
        });
    });

    $('#closeModal').click(function(){
        $('#viewModal').fadeOut();
    });

    // Approve / Reject
    $('.change-status').click(function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var status = $(this).data('status');
        if(confirm('Change status to '+status+'?')){
            $.post('update_request_status.php',{id:id,status:status},function(res){
                if(res.success){
                    alert('Status updated to '+status);
                    location.reload();
                } else {
                    alert(res.error || 'Error updating status');
                }
            },'json');
        }
    });
});
</script>
