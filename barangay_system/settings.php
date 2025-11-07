<?php
include 'config.php'; // session already started in admin_dashboard.php

// Save settings
if(isset($_POST['save_settings'])){
    $bname = mysqli_real_escape_string($conn,$_POST['bname']);
    $addr = mysqli_real_escape_string($conn,$_POST['baddress']);
    $contact = mysqli_real_escape_string($conn,$_POST['contact']);

    mysqli_query($conn,"INSERT INTO settings (id,barangay_name,barangay_address,contact_number,updated_at)
        VALUES (1,'$bname','$addr','$contact',NOW())
        ON DUPLICATE KEY UPDATE barangay_name='$bname', barangay_address='$addr', contact_number='$contact', updated_at=NOW()");

    echo "<div class='notice'>Settings saved.</div>";
}

// Fetch settings
$sets = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));
?>

<h2>⚙️ Settings</h2>

<form method="post" class="settings-form">
  <label>Barangay Name</label><br>
  <input name="bname" value="<?= htmlspecialchars($sets['barangay_name'] ?? '') ?>"><br>

  <label>Address</label><br>
  <input name="baddress" value="<?= htmlspecialchars($sets['barangay_address'] ?? '') ?>"><br>

  <label>Contact</label><br>
  <input name="contact" value="<?= htmlspecialchars($sets['contact_number'] ?? '') ?>"><br>

  <button type="submit" name="save_settings" class="btn">Save</button>
</form>

<style>
/* Form Styling */
.settings-form {
    background:#fff;
    padding:20px;
    border-radius:10px;
    width:60%;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

.settings-form label {
    font-weight:600;
    color:#004aad;
}

.settings-form input {
    padding:10px;
    width:100%;
    margin-bottom:12px;
    border-radius:6px;
    border:1px solid #cfe6f9;
    color:black; /* <-- text inside inputs black */
}

.settings-form .btn {
    background:#00a8e8;
    color:#fff;
    padding:10px 16px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.settings-form .btn:hover {
    background:#0085c7;
}

/* Notice */
.notice {
    background:#e1f5fe;
    color:#0277bd;
    padding:10px;
    border-radius:6px;
    margin-bottom:12px;
}
</style>
