<h2>📢 Announcements</h2>

<?php
// Add or update announcement
if(isset($_POST['add_ann'])){
    $t = mysqli_real_escape_string($conn,$_POST['title']);
    $content = mysqli_real_escape_string($conn,$_POST['content'] ?? '');
    mysqli_query($conn,"INSERT INTO announcements (title,content,date_posted) VALUES ('$t','$content',NOW())");
}

// Handle inline edit update
if(isset($_POST['edit_ann_id'])){
    $id = intval($_POST['edit_ann_id']);
    $t = mysqli_real_escape_string($conn,$_POST['edit_title']);
    $content = mysqli_real_escape_string($conn,$_POST['edit_content'] ?? '');
    mysqli_query($conn,"UPDATE announcements SET title='$t', content='$content' WHERE id=$id");
}

// Summary counts
$total_announcements = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM announcements"))['c'] ?? 0;

// Fetch announcements
$res = mysqli_query($conn,"SELECT * FROM announcements ORDER BY date_posted DESC");
?>

<!-- Summary Card -->
<div class="card-row">
  <div class="card"><h3>Total Announcements</h3><strong><?= $total_announcements ?></strong></div>
</div>

<!-- Add Announcement Form -->
<form method="post" style="margin-bottom:12px; display:flex; gap:8px; align-items:center;">
  <input type="text" name="title" placeholder="Title" required style="padding:8px; border-radius:6px; border:1px solid #cfe6f9; width:30%">
  <input type="text" name="content" placeholder="Content (optional)" style="padding:8px; border-radius:6px; border:1px solid #cfe6f9; flex:1;">
  <button type="submit" name="add_ann" class="btn">Post</button>
</form>

<!-- Announcements Table -->
<section class="card">
<table>
<thead>
<tr>
  <th>Title</th>
  <th>Content</th>
  <th>Date Posted</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($a = mysqli_fetch_assoc($res)): ?>
<tr data-id="<?= $a['id'] ?>">
  <td class="editable" data-field="title"><?= htmlspecialchars($a['title']) ?></td>
  <td class="editable" data-field="content"><?= htmlspecialchars($a['content']) ?></td>
  <td><?= htmlspecialchars($a['date_posted']) ?></td>
  <td class="action-links">
    <a href="#" class="save-btn" style="display:none;">💾 Save</a>
    <a href="delete_announcement.php?id=<?= $a['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Make cells editable on click
    $('.editable').click(function(){
        if(!$(this).hasClass('editing')){
            $(this).addClass('editing');
            var text = $(this).text();
            $(this).html('<input type="text" value="'+text+'" style="width:100%;padding:4px;border-radius:4px;border:1px solid #cfe6f9;">');
            $(this).closest('tr').find('.save-btn').show();
        }
    });

    // Save changes
    $('.save-btn').click(function(e){
        e.preventDefault();
        var tr = $(this).closest('tr');
        var id = tr.data('id');
        var title = tr.find('td[data-field="title"] input').val();
        var content = tr.find('td[data-field="content"] input').val();

        $.post('', {edit_ann_id:id, edit_title:title, edit_content:content}, function(){
            // Update table cells
            tr.find('td[data-field="title"]').text(title).removeClass('editing');
            tr.find('td[data-field="content"]').text(content).removeClass('editing');
            tr.find('.save-btn').hide();
        });
    });
});
</script>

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
td {padding:10px; border:1px solid #e6eef7; font-size:14px; text-align:left; color:black;}
tbody tr:hover {background:#f1f9ff; cursor:pointer;}

/* Buttons */
.btn {background:#00a8e8; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold; text-decoration:none;}
.btn:hover {background:#0085c7; text-decoration:none;}

/* Action Links */
.action-links a {margin-right:8px; color:#004aad; text-decoration:none; font-weight:600;}
.action-links a:hover {text-decoration:underline;}
</style>
