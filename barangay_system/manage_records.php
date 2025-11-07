<h2>🧾 Records Management</h2>

<?php
// Filter
$type_filter_val = $_GET['type'] ?? '';
$type_filter_sql = $type_filter_val ? "WHERE r.document_type LIKE '%".mysqli_real_escape_string($conn,$type_filter_val)."%'" : "";

// Fetch filtered records
$result = mysqli_query($conn, "SELECT r.*, u.fullname 
                               FROM records r 
                               JOIN users u ON r.user_id=u.id 
                               $type_filter_sql
                               ORDER BY r.issue_date DESC");

// Summary counts based on filter
$total_records = mysqli_num_rows($result);
?>

<!-- Summary Card -->
<div class="card-row">
  <div class="card"><h3>Total Records</h3><strong><?= $total_records ?></strong></div>
</div>

<!-- Filter Form -->
<form method="get" style="margin-bottom:15px; display:flex; gap:8px; align-items:center;">
  <input type="hidden" name="page" value="records">
  <label style="font-weight:bold;">Filter by Type:</label>
  <input type="text" name="type" placeholder="e.g. Clearance" value="<?= htmlspecialchars($type_filter_val) ?>" style="padding:6px; border-radius:6px; border:1px solid #cfe6f9;">
  <button type="submit" class="btn">Filter</button>
  <button type="button" class="btn" style="background:#ff5c5c;" onclick="window.location='?page=records'">Reset</button>
</form>

<!-- Records Table -->
<section class="card">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>User</th>
  <th>Document</th>
  <th>Date Issued</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php while ($r = mysqli_fetch_assoc($result)): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= htmlspecialchars($r['fullname']) ?></td>
  <td><?= htmlspecialchars($r['document_type']) ?></td>
  <td><?= htmlspecialchars($r['issue_date']) ?></td>
  <td><a href="generate_pdf.php?id=<?= $r['id'] ?>" class="btn" style="padding:4px 8px; font-size:12px;">Export PDF</a></td>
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
th, td {padding:10px; border:1px solid #e6eef7; font-size:14px; text-align:left;}
th {background:#004aad; color:#fff;}
tbody tr:hover {background:#f1f9ff;}

/* Buttons */
.btn {background:#00a8e8; color:#fff; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; font-weight:bold; text-decoration:none;}
.btn:hover {background:#0085c7; text-decoration:none;}
</style>
