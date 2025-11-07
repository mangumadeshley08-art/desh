<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Fetch user profile picture
$profile_picture = ""; // leave empty for default gray circle
$sql = "SELECT profile_picture FROM users WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['profile_picture'])) {
        $profile_picture = $row['profile_picture'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | Barangay System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    display: flex;
    background: linear-gradient(rgba(0, 74, 173, 0.9), rgba(0, 74, 173, 0.9)),
                url('https://www.elmhurst.edu/wp-content/uploads/2020/02/what-is-community-health-illustration.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: rgba(0, 0, 50, 0.9);
    height: 100vh;
    padding-top: 20px;
    position: fixed;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #fff;
}

/* Profile */
.profile {
    position: relative;
    text-align: center;
    margin-bottom: 20px;
}

.profile-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid #00bfff;
    background: #ccc; /* gray default circle */
    overflow: hidden;
    margin: 0 auto;
}

.profile-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.profile .upload-btn {
    position: absolute;
    left: -6px;
    top: 50%;
    transform: translateY(30%);
    background: #00bfff;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    border: 2px solid #fff;
    font-size: 12px;
    color: #fff;
    transition: transform 0.2s;
}

.profile .upload-btn:hover {
    transform: translateY(30%) scale(1.2);
}

.profile p {
    margin-top: 12px;
    font-weight: bold;
    color: #fff;
    font-size: 16px;
    text-align: center;
    width: 100%;
}

/* Menu buttons */
.sidebar .menu {
    width: 100%;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    flex-grow: 1;
    gap: 8px;
    padding-top: 10px;
}

.sidebar .menu a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 8px 0;
    background: #00bfff;
    border-radius: 8px;
    margin: 0 auto;
    font-weight: 500;
    font-size: 13px;
    text-align: center;
    width: 80%;
    transition: 0.3s;
}

.sidebar .menu a:hover,
.sidebar .menu a.active {
    background: #0099cc;
}

/* Logout button */
.logout-btn {
    width: 80%;
    text-align: center;
    margin-bottom: 30px;
    flex-shrink: 0;
}

.logout-trigger {
    background: #ff4d4d;
    color: white;
    padding: 8px 0;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 13px;
    width: 100%;
    transition: 0.3s;
}

.logout-trigger:hover {
    background: #cc0000;
}

/* Logout Modal */
.logout-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(5px);
    animation: fadeIn 0.3s ease;
}

.logout-modal-content {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 15px;
    padding: 25px;
    width: 320px;
    color: #fff;
    text-align: center;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
    animation: slideDown 0.3s ease;
}

.logout-modal-content h3 {
    margin-bottom: 20px;
    font-size: 18px;
}

.modal-actions {
    display: flex;
    justify-content: space-around;
}

.confirm-btn, .cancel-btn {
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
    font-size: 14px;
}

.confirm-btn {
    background: #e74c3c;
    color: white;
}

.confirm-btn:hover {
    background: #c0392b;
}

.cancel-btn {
    background: #00bfff;
    color: white;
}

.cancel-btn:hover {
    background: #0099cc;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Topbar */
.topbar {
    position: fixed;
    right: 20px;
    top: 15px;
}

.topbar a {
    background: #00bfff;
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    font-size: 12.5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.topbar a:hover {
    background: #0099cc;
}

/* Main content area */
.content {
    margin-left: 220px;
    padding: 50px 40px;
    width: calc(100% - 220px);
    min-height: 100vh;
}

/* ====== HOME PAGE DESIGN ====== */
.home-section {
    text-align: center;
    margin-top: 100px;
}

.home-section h1 {
    font-size: 40px;
    color: #9ff9a1;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
}

.home-section p {
    font-size: 18px;
    color: #f3f3f3;
    margin-bottom: 40px;
}

/* Dashboard cards */
.dashboard-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 30px;
}

.card {
    background: rgba(0, 191, 255, 0.25);
    border-radius: 20px;
    padding: 30px 20px;
    width: 260px;
    text-align: center;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.card:hover {
    background: rgba(0, 191, 255, 0.4);
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

.card h3 {
    color: #ffffff;
    font-size: 20px;
    margin-bottom: 10px;
}

.card p {
    color: #d9f7ff;
    font-size: 15px;
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="profile">
        <div class="profile-circle">
            <img id="profileImg" src="<?= $profile_picture ?>" alt="">
        </div>
        <div class="upload-btn" onclick="document.getElementById('profileUpload').click();">
            <i class="fas fa-plus"></i>
        </div>
        <input type="file" name="profile_picture" id="profileUpload" accept="image/*" style="display:none;" onchange="uploadProfilePic(this)">
        <p><?= htmlspecialchars($username) ?></p>
    </div>

    <div class="menu">
        <a href="user_dashboard.php?page=home" class="<?= ($_GET['page'] ?? 'home') == 'home' ? 'active' : '' ?>">Overview</a>
        <a href="user_dashboard.php?page=requests" class="<?= ($_GET['page'] ?? '') == 'requests' ? 'active' : '' ?>">Request Documents</a>
        <a href="user_dashboard.php?page=myrecords" class="<?= ($_GET['page'] ?? '') == 'myrecords' ? 'active' : '' ?>">My Requests / Records</a>
        <a href="user_dashboard.php?page=report" class="<?= ($_GET['page'] ?? '') == 'report' ? 'active' : '' ?>">Report Incident</a>
        <a href="user_dashboard.php?page=announcements" class="<?= ($_GET['page'] ?? '') == 'announcements' ? 'active' : '' ?>">Announcements</a>
        <a href="user_dashboard.php?page=events" class="<?= ($_GET['page'] ?? '') == 'events' ? 'active' : '' ?>">Events</a>
        <a href="user_dashboard.php?page=map" class="<?= ($_GET['page'] ?? '') == 'map' ? 'active' : '' ?>">Barangay Map</a>
    </div>

    <div class="logout-btn">
        <button class="logout-trigger">Log Out</button>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="logout-modal">
    <div class="logout-modal-content">
        <h3>Are you sure you want to log out?</h3>
        <div class="modal-actions">
            <button class="confirm-btn" onclick="confirmLogout()">Logout</button>
            <button class="cancel-btn" onclick="closeLogoutModal()">Cancel</button>
        </div>
    </div>
</div>

<div class="topbar">
    <a href="user_dashboard.php?page=profile"><i class="fa-solid fa-user"></i> Profile</a>
</div>

<div class="content">
<?php
$page = $_GET['page'] ?? 'home';
switch($page){
    case 'home':
        echo "
        <div class='home-section'>
            <h1>Welcome, $username!</h1>
            <p>Here's a quick summary of your activity in the Barangay System:</p>
            <div class='dashboard-cards'>
                <div class='card'><h3>Pending Requests</h3><p>0 Requests</p></div>
                <div class='card'><h3>Approved Documents</h3><p>0 Documents</p></div>
                <div class='card'><h3>Recent Announcements</h3><p>0 News</p></div>
            </div>
        </div>";
        break;
    case 'requests': include 'request_documents.php'; break;
    case 'myrecords': include 'my_requests.php'; break;
    case 'report': include 'report_concern.php'; break;
    case 'profile': include 'user_profile.php'; break;
    case 'announcements': include 'user_announcements.php'; break;
    case 'events': include 'user_events.php'; break;
    case 'map': include 'barangay_map.php'; break;
    default:
        echo "<h2>Welcome, $username!</h2><p>Select an option from the sidebar.</p>";
}
?>
</div>

<script>
function uploadProfilePic(input){
    if(input.files && input.files[0]){
        var file = input.files[0];
        var formData = new FormData();
        formData.append('profile_picture', file);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'upload_profile.php', true);

        xhr.onload = function(){
            if(xhr.status === 200){
                document.getElementById('profileImg').src = xhr.responseText + "?t=" + new Date().getTime();
            } else {
                alert('Upload failed!');
            }
        };
        xhr.send(formData);
    }
}

document.querySelector('.logout-trigger').addEventListener('click', () => {
    document.getElementById('logoutModal').style.display = 'flex';
});

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

function confirmLogout() {
    window.location.href = 'logout.php?redirect=login_choice.php';
}
</script>

</body>
</html>
