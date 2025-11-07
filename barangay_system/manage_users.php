<?php
include 'config.php'; // session already started in admin_dashboard.php

// Handle user updates (Edit)
if(isset($_POST['edit_user'])){
    $id = intval($_POST['user_id']);
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $role = mysqli_real_escape_string($conn,$_POST['role']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"UPDATE users SET fullname='$fullname', username='$username', email='$email', role='$role', status='$status' WHERE id=$id");

    echo "<div class='notice'>✅ User updated successfully.</div>";
}

// Handle password change
if(isset($_POST['change_pw'])){
    $user_id = intval($_POST['user_id']);
    $new_password = $_POST['new_password'];
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    $update = mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id=$user_id");

    if($update){
        echo "<div class='notice'>✅ Password updated successfully.</div>";
    } else {
        echo "<div class='notice notice-error'>❌ Failed to update password.</div>";
    }
}
?>

<h2>👥 Manage Users</h2>

<p>
  <a href="add_user.php" class="btn">➕ Add New User</a>
</p>

<!-- Search Box -->
<div style="margin-bottom:12px;">
  <input type="text" id="userSearch" placeholder="Search by name, username or email..." 
         style="padding:8px;border-radius:6px;border:1px solid #cfe6f9;width:100%;max-width:400px;">
</div>

<!-- Users Table -->
<table style="width:100%;border-collapse:collapse;margin-top:12px;">
  <thead>
    <tr style="background:#004aad;color:#fff;">
      <th style="padding:10px;border:1px solid #e6eef7;">ID</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Fullname</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Username</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Email</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Role</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Status</th>
      <th style="padding:10px;border:1px solid #e6eef7;">Actions</th>
    </tr>
  </thead>
  <tbody id="userTableBody">
<?php
$res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
while($u = mysqli_fetch_assoc($res)):
?>
<tr>
    <td style="padding:8px;border:1px solid #e6eef7"><?= $u['id'] ?></td>
    <td style="padding:8px;border:1px solid #e6eef7"><?= htmlspecialchars($u['fullname']) ?></td>
    <td style="padding:8px;border:1px solid #e6eef7"><?= htmlspecialchars($u['username']) ?></td>
    <td style="padding:8px;border:1px solid #e6eef7"><?= htmlspecialchars($u['email']) ?></td>
    <td style="padding:8px;border:1px solid #e6eef7"><?= htmlspecialchars($u['role'] ?? 'User') ?></td>
    <td style="padding:8px;border:1px solid #e6eef7"><?= htmlspecialchars($u['status'] ?? 'Active') ?></td>
    <td style="padding:8px;border:1px solid #e6eef7">
        <a href="#" class="edit-user-btn" data-id="<?= $u['id'] ?>" 
           data-fullname="<?= htmlspecialchars($u['fullname']) ?>"
           data-username="<?= htmlspecialchars($u['username']) ?>"
           data-email="<?= htmlspecialchars($u['email']) ?>"
           data-role="<?= htmlspecialchars($u['role']) ?>"
           data-status="<?= htmlspecialchars($u['status']) ?>">Edit</a> |
        <a href="#" class="change-pw-btn" data-id="<?= $u['id'] ?>" data-username="<?= htmlspecialchars($u['username']) ?>">Change Password</a> |
        <a href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
  </tbody>
</table>

<!-- Edit User Modal -->
<div id="editUserModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
  <div style="background:#fff; padding:20px; border-radius:10px; width:400px; position:relative;">
    <h3>Edit User</h3>
    <form method="post" id="editUserForm">
      <input type="hidden" name="user_id" id="edit_user_id">
      <input type="text" name="fullname" id="edit_fullname" placeholder="Fullname" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
      <input type="text" name="username" id="edit_username" placeholder="Username" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
      <input type="email" name="email" id="edit_email" placeholder="Email" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
      <select name="role" id="edit_role" style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
        <option value="User">User</option>
        <option value="Admin">Admin</option>
      </select>
      <select name="status" id="edit_status" style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
      </select>
      <button type="submit" name="edit_user" class="btn" style="width:100%;">Save Changes</button>
    </form>
    <span id="closeEditModal" style="position:absolute; top:10px; right:15px; cursor:pointer;font-weight:bold;">✖</span>
  </div>
</div>

<!-- Change Password Modal -->
<div id="changePwModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
  <div style="background:#fff; padding:20px; border-radius:10px; width:350px; position:relative;">
    <h3>Change Password</h3>
    <p>For user: <span id="modalUsername" style="font-weight:bold;"></span></p>
    <form method="post" id="changePwForm">
      <input type="hidden" name="user_id" id="user_id">
      <input type="password" name="new_password" id="new_password" placeholder="New Password" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
      <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">
      <button type="submit" name="change_pw" class="btn" style="width:100%;">Save</button>
    </form>
    <span id="closeModal" style="position:absolute; top:10px; right:15px; cursor:pointer;font-weight:bold;">✖</span>
  </div>
</div>

<script>
// Edit Modal
const editModal = document.getElementById('editUserModal');
const closeEditModal = document.getElementById('closeEditModal');
document.querySelectorAll('.edit-user-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        document.getElementById('edit_user_id').value = btn.dataset.id;
        document.getElementById('edit_fullname').value = btn.dataset.fullname;
        document.getElementById('edit_username').value = btn.dataset.username;
        document.getElementById('edit_email').value = btn.dataset.email;
        document.getElementById('edit_role').value = btn.dataset.role;
        document.getElementById('edit_status').value = btn.dataset.status;
        editModal.style.display = 'flex';
    });
});
closeEditModal.addEventListener('click', () => editModal.style.display = 'none');
window.addEventListener('click', (e) => { if(e.target === editModal) editModal.style.display = 'none'; });

// Change Password Modal
const modal = document.getElementById('changePwModal');
const closeModal = document.getElementById('closeModal');
const modalUsername = document.getElementById('modalUsername');
document.querySelectorAll('.change-pw-btn').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        document.getElementById('user_id').value = this.dataset.id;
        modalUsername.textContent = this.dataset.username;
        modal.style.display = 'flex';
    });
});
closeModal.addEventListener('click', () => modal.style.display = 'none');
window.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });

document.getElementById('changePwForm').addEventListener('submit', function(e){
    const newPass = document.getElementById('new_password').value;
    const confirmPass = document.getElementById('confirm_password').value;
    if(newPass !== confirmPass){
        alert('❌ Passwords do not match!');
        e.preventDefault();
    }
});

// Live search with highlight
document.getElementById('userSearch').addEventListener('input', function(){
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#userTableBody tr');

    rows.forEach(row => {
        let fullname = row.children[1].textContent;
        let username = row.children[2].textContent;
        let email = row.children[3].textContent;
        let combined = fullname + " " + username + " " + email;

        if(combined.toLowerCase().includes(filter)){
            row.style.display = '';
            row.children[1].innerHTML = highlightText(fullname, filter);
            row.children[2].innerHTML = highlightText(username, filter);
            row.children[3].innerHTML = highlightText(email, filter);
        } else {
            row.style.display = 'none';
        }
    });
});

function highlightText(text, filter){
    if(!filter) return text;
    const regex = new RegExp(`(${filter})`, 'gi');
    return text.replace(regex, '<mark style="background:#fffa65;color:#000;">$1</mark>');
}
</script>

<style>
/* Table & Buttons */
table {width:100%; border-collapse:collapse; margin-top:10px;}
th, td {padding:10px; border:1px solid #e6eef7; font-size:14px; text-align:left;}
th {background:#004aad; color:#fff;}
tbody tr:hover {background:#f1f9ff;}
.btn {background:#00a8e8; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold; text-decoration:none;}
.btn:hover {background:#0085c7;}
.notice {background:#e1f5fe;color:#0277bd;padding:10px;border-radius:6px;margin-bottom:12px;}
.notice-error {background:#ffcccc;color:#6a0000;}
mark {padding:0 2px; border-radius:3px;}
</style>
