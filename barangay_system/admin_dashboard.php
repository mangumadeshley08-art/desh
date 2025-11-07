<?php
session_start();
include 'config.php';

// Only admin allowed
if (!isset($_SESSION['admin_username']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Allowed pages
$allowed = [
    'overview',
    'manage_users',
    'manage_requests',
    'manage_reports',
    'manage_announcements',
    'manage_records',
    'manage_events',
    'settings'
];
$page = $_GET['page'] ?? 'overview';
if (!in_array($page, $allowed)) $page = 'overview';

// 🧩 Custom button names (you can edit these)
$menuLabels = [
    'overview' => 'Overview',
    'manage_users' => 'Manage Users',
    'manage_requests' => 'Requests',
    'manage_reports' => 'Reports',
    'manage_announcements' => 'Announcements',
    'manage_records' => 'Records',
    'manage_events' => 'Events',
    'settings' => 'Settings'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Barangay System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    background: linear-gradient(rgba(0, 74, 173, 0.9), rgba(0, 74, 173, 0.9)),
                url('https://www.elmhurst.edu/wp-content/uploads/2020/02/what-is-community-health-illustration.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #d9d9d9;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: rgba(0, 0, 50, 0.9);
    height: 100vh;
    padding: 20px 0;
    position: fixed;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #d9d9d9;
}

.sidebar h2 {
    color: #00bfff;
    font-size: 18px;
    margin-bottom: 25px;
    font-weight: 600;
    text-align: center;
}

/* Menu */
.sidebar .menu {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.sidebar .menu a {
    display: block;
    width: 80%;
    color: #d9d9d9;
    text-decoration: none;
    padding: 10px 0;
    background: #00bfff;
    border-radius: 8px;
    transition: 0.3s;
    font-weight: bold;
    font-size: 16px;
    text-align: center;
}

.sidebar .menu a:hover,
.sidebar .menu a.active {
    background: #0099cc;
    color: #fff;
}

/* Logout button */
.sidebar .logout-btn {
    margin-top: auto;
    margin-bottom: 30px;
    width: 100%;
    display: flex;
    justify-content: center;
}

.sidebar .logout-btn button {
    background: #ff4d4d;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.sidebar .logout-btn button:hover {
    background: #cc0000;
}

/* Logout Modal */
#logoutModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
    justify-content: center;
    align-items: center;
    z-index: 999;
}

#logoutModal .modal-box {
    background: rgba(255, 255, 255, 0.15);
    padding: 30px 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    color: #fff;
}

#logoutModal h3 {
    margin-bottom: 20px;
    color: #fff;
}

#logoutModal button {
    background: #00bfff;
    border: none;
    padding: 10px 20px;
    margin: 0 10px;
    border-radius: 8px;
    color: #fff;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

#logoutModal button:hover {
    background: #0099cc;
}

#logoutModal .cancel-btn {
    background: #ff4d4d;
}

#logoutModal .cancel-btn:hover {
    background: #cc0000;
}

/* Content area */
.content {
    margin-left: 250px;
    padding: 60px 50px;
    width: calc(100% - 250px);
    min-height: 100vh;
}

.container-box {
    background: rgba(255, 255, 255, 0.1);
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    color: #d9d9d9;
    max-width: 900px;
    margin: 40px auto;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>

    <div class="menu">
        <?php foreach ($allowed as $link): ?>
            <a href="?page=<?= $link ?>" class="<?= $page == $link ? 'active' : '' ?>">
                <?= htmlspecialchars($menuLabels[$link] ?? ucfirst(str_replace('_', ' ', $link))) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="logout-btn">
        <button id="logoutBtn">Log Out</button>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal">
    <div class="modal-box">
        <h3>Are you sure you want to log out?</h3>
        <button onclick="confirmLogout()">Yes</button>
        <button class="cancel-btn" onclick="closeModal()">Cancel</button>
    </div>
</div>

<!-- Content Area -->
<div class="content">
    <div class="container-box">
        <?php include $page . ".php"; ?>
    </div>
</div>

<script>
const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');

logoutBtn.addEventListener('click', () => {
    logoutModal.style.display = 'flex';
});

function closeModal() {
    logoutModal.style.display = 'none';
}

function confirmLogout() {
    window.location.href = "logout.php?redirect=login_choice.php";
}
</script>

</body>
</html>
