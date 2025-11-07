<?php
// Start session only if none exists
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

// Only admin allowed
if (!isset($_SESSION['admin_username']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'], $_POST['action'])) {
    $report_id = intval($_POST['report_id']);
    $action = $_POST['action'];
    $allowed_actions = ['resolved', 'rejected'];

    if (in_array($action, $allowed_actions)) {
        $stmt = mysqli_prepare($conn, "UPDATE reports SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $action, $report_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Fetch all reports with user info
$sql = "SELECT r.*, u.username 
        FROM reports r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container-box">
    <h2>📋 User Reports</h2>

    <table>
        <tr>
            <th>User</th>
            <th>Issue Type</th>
            <th>Description</th>
            <th>Location</th>
            <th>Photo</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['username']); ?></td>
            <td><?= htmlspecialchars($row['issue_type']); ?></td>
            <td><?= htmlspecialchars($row['description']); ?></td>
            <td><?= htmlspecialchars($row['location']); ?></td>
            <td>
                <?php if (!empty($row['photo'])): ?>
                    <a href="<?= htmlspecialchars($row['photo']); ?>" target="_blank">
                        <img src="<?= htmlspecialchars($row['photo']); ?>" alt="Report Photo">
                    </a>
                <?php else: ?>
                    <span style="color: #ccc;">No photo</span>
                <?php endif; ?>
            </td>
            <td>
                <span class="status <?= strtolower($row['status']); ?>">
                    <?= htmlspecialchars($row['status']); ?>
                </span>
            </td>
            <td><?= htmlspecialchars($row['created_at']); ?></td>
            <td>
                <?php if ($row['status'] == 'pending'): ?>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="report_id" value="<?= $row['id']; ?>">
                        <button type="submit" name="action" value="resolved" style="background:#2ecc71;color:#fff;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;">Resolve</button>
                        <button type="submit" name="action" value="rejected" style="background:#e74c3c;color:#fff;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;">Reject</button>
                    </form>
                <?php else: ?>
                    <span style="color:#ccc;">No action</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<style>
/* Reuse your table and badge styling */
table { width: 100%; border-collapse: collapse; margin-top:15px; }
th, td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.2); text-align:left; }
th { background: rgba(255,255,255,0.2); }
tr:hover { background: rgba(255,255,255,0.1); }
img { width: 70px; height: 70px; object-fit: cover; border-radius:50%; cursor:pointer; transition: transform 0.2s; }
img:hover { transform: scale(1.2); }

.status { padding:5px 10px; border-radius:8px; text-transform:capitalize; font-weight:bold; }
.status.pending { background: rgba(241, 196, 15, 0.2); color:#f1c40f; }
.status.resolved { background: rgba(46, 204, 113, 0.2); color:#2ecc71; }
.status.rejected { background: rgba(231, 76, 60, 0.2); color:#e74c3c; }
</style>
