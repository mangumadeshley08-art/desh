<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $address = trim($_POST['address']);

    $update_sql = "UPDATE users SET fullname=?, email=?, contact_number=?, address=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $email, $contact, $address, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        $success_msg = "Profile updated successfully!";
        $user['fullname'] = $fullname;
        $user['email'] = $email;
        $user['contact_number'] = $contact;
        $user['address'] = $address;
    } else {
        $error_msg = "Failed to update profile. Try again.";
    }
}
?>

<style>
.profile-container {
    background: rgba(0, 74, 173, 0.1);
    padding: 30px;
    border-radius: 15px;
    max-width: 650px;
    margin: 40px auto;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.profile-container h1 {
    text-align: center;
    color: #00bfff;
    margin-bottom: 20px;
}

.profile-container label {
    font-weight: 600;
    color: #e0e0e0;
}

.profile-container input, 
.profile-container textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: none;
    border-radius: 8px;
    outline: none;
    background: rgba(255,255,255,0.9);
    color: #004aad;
    font-size: 14px;
}

.profile-container button {
    background: #00bfff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.profile-container button:hover {
    background: #0099cc;
}

.disabled-input {
    background: rgba(255,255,255,0.6);
    cursor: not-allowed;
}
</style>

<div class="profile-container">
    <h1>👤 Profile Management</h1>

    <?php if(isset($success_msg)) echo "<p style='color:lightgreen; text-align:center;'>$success_msg</p>"; ?>
    <?php if(isset($error_msg)) echo "<p style='color:orange; text-align:center;'>$error_msg</p>"; ?>

    <form id="profileForm" method="POST">
        <label>Username (cannot change):</label>
        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled class="disabled-input">

        <label>Full Name:</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" disabled class="disabled-input">

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="disabled-input">

        <label>Contact Number:</label>
        <input type="text" name="contact" value="<?php echo htmlspecialchars($user['contact_number']); ?>" disabled class="disabled-input">

        <label>Address:</label>
        <textarea name="address" rows="3" disabled class="disabled-input"><?php echo htmlspecialchars($user['address']); ?></textarea>

        <div style="text-align:center; margin-top:20px;">
            <button type="button" id="editBtn">Edit Profile</button>
            <button type="submit" id="saveBtn" style="display:none;">Save Changes</button>
        </div>
    </form>
</div>

<script>
const editBtn = document.getElementById('editBtn');
const saveBtn = document.getElementById('saveBtn');
const inputs = document.querySelectorAll('#profileForm input, #profileForm textarea');

editBtn.addEventListener('click', () => {
    inputs.forEach(input => {
        if (!input.hasAttribute('disabled')) return;
        input.removeAttribute('disabled');
        input.classList.remove('disabled-input');
    });
    editBtn.style.display = 'none';
    saveBtn.style.display = 'inline-block';
});
</script>
