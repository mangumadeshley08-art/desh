<h2>📅 Event Scheduling</h2>

<?php
// Handle Add Event
if(isset($_POST['add_event'])){
    $t = mysqli_real_escape_string($conn, $_POST['title']);
    $d = $_POST['date'];

    if(!empty($t) && !empty($d)){
        $insert = mysqli_query($conn, "INSERT INTO events (event_name, event_date) VALUES ('$t','$d')");
        if($insert){
            echo "<div class='notice'>✅ Event added successfully.</div>";
        } else {
            echo "<div class='notice' style='background:#ffcccc;color:#6a0000'>❌ Error adding event.</div>";
        }
    } else {
        echo "<div class='notice' style='background:#ffcccc;color:#6a0000'>❌ Please fill in all fields.</div>";
    }
}

// Fetch upcoming events
$res = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");

// Summary
$total_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM events"))['c'] ?? 0;
?>

<!-- Summary Card -->
<div class="card-row">
  <div class="card">
    <h3>Total Events</h3>
    <strong><?= $total_events ?></strong>
  </div>
</div>

<!-- Add Event Form -->
<form method="post" style="margin-bottom:15px; display:flex; gap:8px; align-items:center;">
  <input name="title" placeholder="Event Title" required style="padding:8px; flex:1; border-radius:6px; border:1px solid #cfe6f9">
  <input type="date" name="date" required style="padding:8px; border-radius:6px; border:1px solid #cfe6f9">
  <button type="submit" name="add_event" class="btn">Add Event</button>
</form>

<!-- Events Table -->
<section class="card">
<table>
<thead>
<tr>
  <th>Title</th>
  <th>Date</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php while($e = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?= htmlspecialchars($e['event_name']) ?></td>
  <td><?= htmlspecialchars($e['event_date']) ?></td>
  <td><a href="delete_event.php?id=<?= $e['id'] ?>" onclick="return confirm('Delete this event?')" class="btn" style="background:#ff5c5c;">Delete</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</section>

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
th {background:#004aad; color:#fff; padding:10px; border:1px solid #e6eef7; font-size:14px; text-align:left;}
td {padding:10px; border:1px solid #e6eef7; font-size:14px; text-align:left; color:black;} /* <-- text black */
tbody tr:hover {background:#f1f9ff;}

/* Buttons */
.btn {background:#00a8e8; color:#fff; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; font-weight:bold; text-decoration:none;}
.btn:hover {background:#0085c7; text-decoration:none;}

/* Notice */
.notice {background:#fff8e1; color:#6a4f00; padding:10px; border-radius:8px; margin-bottom:12px;}
</style>
