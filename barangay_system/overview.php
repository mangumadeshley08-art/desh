<?php
// Ensure $conn is already included from admin_dashboard.php
// Calculate Overview Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM users"))['c'] ?? 0;
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests WHERE status='pending'"))['c'] ?? 0;
$approved_documents = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM document_requests WHERE status='approved'"))['c'] ?? 0;
$total_reports = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM reports"))['c'] ?? 0;
$total_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM events"))['c'] ?? 0;
?>

<style>
body {font-family:'Poppins',Arial,sans-serif; margin:0; padding:0;}

/* Card row */
.card-row {display:flex; flex-wrap:wrap; gap:20px; margin:20px 0;}

/* Individual cards */
.card {
    flex:1; min-width:200px;
    background: rgba(0, 191, 255, 0.2);
    border-radius:15px;
    padding:20px;
    text-align:center;
    backdrop-filter: blur(10px);
    color:#fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}
.card:hover {transform: translateY(-3px);}
.card h3 {margin-bottom:10px; font-size:18px;}
.card strong {font-size:28px; display:block; margin-top:10px;}

/* Sections (tables) */
section.card {
    margin:25px 0;
    background: rgba(0, 0, 50, 0.7);
    padding:20px;
    border-radius:15px;
    backdrop-filter: blur(12px);
    box-shadow:0 8px 20px rgba(0,0,0,0.4);
}
section.card h3 {color:#00bfff; margin-bottom:15px;}

/* Tables */
table {width:100%; border-collapse:collapse;}
th, td {padding:12px 15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.2); color:#fff;}
th {background: rgba(0, 191, 255, 0.3);}
tbody tr:hover {background: rgba(255,255,255,0.1);}
</style>

<h2>Dashboard Overview</h2>

<!-- Overview Cards -->
<div class="card-row">
  <div class="card">
    <h3>Total Users</h3>
    <strong><?= $total_users ?></strong>
  </div>
  <div class="card">
    <h3>Pending Requests</h3>
    <strong><?= $pending_requests ?></strong>
  </div>
  <div class="card">
    <h3>Approved Documents</h3>
    <strong><?= $approved_documents ?></strong>
  </div>
  <div class="card">
    <h3>Reports</h3>
    <strong><?= $total_reports ?></strong>
  </div>
  <div class="card">
    <h3>Events</h3>
    <strong><?= $total_events ?></strong>
  </div>
</div>

<!-- Recent Document Requests -->
<section class="card">
  <h3>Recent Requests</h3>
  <table>
    <thead>
      <tr><th>User</th><th>Type</th><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php
    $recent_requests = mysqli_query($conn, "
      SELECT d.*, u.fullname 
      FROM document_requests d 
      JOIN users u ON d.user_id=u.id 
      ORDER BY d.created_at DESC 
      LIMIT 6
    ");
    while($r = mysqli_fetch_assoc($recent_requests)) {
        echo "<tr>
                <td>".htmlspecialchars($r['fullname'])."</td>
                <td>".htmlspecialchars($r['document_type'])."</td>
                <td>".htmlspecialchars($r['created_at'])."</td>
                <td>".htmlspecialchars($r['status'])."</td>
              </tr>";
    }
    ?>
    </tbody>
  </table>
</section>

<!-- Recent Incident Reports -->
<section class="card">
  <h3>Recent Incident Reports</h3>
  <table>
    <thead>
      <tr><th>Reporter</th><th>Issue</th><th>Location</th><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php
    $recent_reports = mysqli_query($conn, "
      SELECT r.*, u.fullname 
      FROM reports r 
      JOIN users u ON r.user_id=u.id 
      ORDER BY r.created_at DESC 
      LIMIT 6
    ");
    while($row = mysqli_fetch_assoc($recent_reports)) {
        echo "<tr>
                <td>".htmlspecialchars($row['fullname'])."</td>
                <td>".htmlspecialchars($row['issue_type'])."</td>
                <td>".htmlspecialchars($row['location'])."</td>
                <td>".htmlspecialchars($row['created_at'])."</td>
                <td>".htmlspecialchars($row['status'])."</td>
              </tr>";
    }
    ?>
    </tbody>
  </table>
</section>

<!-- Upcoming Events -->
<section class="card">
  <h3>Upcoming Events</h3>
  <table>
    <thead>
      <tr><th>Event Name</th><th>Date</th><th>Location</th></tr>
    </thead>
    <tbody>
    <?php
    $upcoming_events = mysqli_query($conn, "
      SELECT * FROM events 
      ORDER BY event_date ASC 
      LIMIT 6
    ");
    while($e = mysqli_fetch_assoc($upcoming_events)) {
        echo "<tr>
                <td>".htmlspecialchars($e['event_name'])."</td>
                <td>".htmlspecialchars($e['event_date'])."</td>
                <td>".htmlspecialchars($e['location'])."</td>
              </tr>";
    }
    ?>
    </tbody>
  </table>
</section>
