<?php
// profile.php
// This file is included inside admin_dashboard.php
// Make sure session is already started and $conn is available

$message = "";

// Handle profile update
if(isset($_POST['update_profile'])){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    $sql = "UPDATE admin 
            SET fullname='$fullname', email='$email', address='$address', contact='$contact' 
            WHERE username='".mysqli_real_escape_string($conn, $_SESSION['admin_username'])."'";
    if(mysqli_query($conn, $sql)){
        $message = "<div class='notice' style='background:#e1f5fe;color:#0277bd;'>✅ Profile updated successfully.</div>";
    } else {
        $message = "<div class='notice' style='background:#ffcccc;color:#6a0000;'>❌ Failed to update profile.</div>";
    }
}

// Fetch admin data
$res = mysqli_query($conn, "SELECT * FROM admin WHERE username='".mysqli_real_escape_string($conn, $_SESSION['admin_username'])."'");
$admin = mysqli_fetch_assoc($res);
?>

<div class="card">
    <h2 style="color:#004aad; margin-bottom:20px;">👤 Admin Profile</h2>
    <?= $message ?>

    <form method="post" style="max-width:500px; margin:0 auto;">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($admin['fullname']) ?>" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($admin['address']) ?>" style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">

        <label>Contact</label>
        <input type="text" name="contact" value="<?= htmlspecialchars($admin['contact']) ?>" style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #cfe6f9;">

        <button type="submit" name="update_profile" class="btn" style="padding:6px 12px; margin-top:10px;">Save Changes</button>
    </form>
</div>

<style>
/* Notice box */
.notice {
    padding:10px;
    border-radius:6px;
    margin-bottom:12px;
    text-align:center;
}

/* Card container styling */
.card {
    background: rgba(255,255,255,0.1);
    padding: 25px 30px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    color: #d9d9d9;
    max-width: 600px;
    margin: 0 auto 30px auto;
}

/* Form elements */
input, select {
    font-size: 14px;
    color: #333;
}

button.btn {
    background:#00a8e8;
    color:#fff;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button.btn:hover {
    background:#0085c7;
}
</style>
