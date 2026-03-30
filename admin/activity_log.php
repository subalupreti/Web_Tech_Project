<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['admin_id']) || $_SESSION['user_type'] != 'admin'){
    header('Location: ../login.php');
    exit();
}

// Filter
$filter = isset($_GET['type']) ? $_GET['type'] : '';

$query = "SELECT * FROM activity_log";
if($filter != ''){
    $filter = mysqli_real_escape_string($conn, $filter);
    $query .= " WHERE user_type='$filter'";
}
$query .= " ORDER BY created_at DESC";

$logs = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Log - RentalM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <span class="logo">🏠 RentalM Admin</span>
    </div>
    <div class="nav-right">
        <a href="dashboard.php">Dashboard</a>
        <a href="approval.php">Approvals</a>
        <a href="manage_users.php">Users</a>
        <a href="activity_log.php">Activity Log</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<!-- ACTIVITY LOG -->
<section class="log-section">
    <h2>Activity Log 📋</h2>

    <!-- FILTER -->
    <div class="filter-form">
        <a href="activity_log.php" class="btn-small">All</a>
        <a href="activity_log.php?type=admin" class="btn-small">Admin</a>
        <a href="activity_log.php?type=owner" class="btn-small">Owners</a>
        <a href="activity_log.php?type=tenant" class="btn-small">Tenants</a>
    </div>

    <table class="messages-table">
        <thead>
            <tr>
                <th>User ID</th>
                <th>User Type</th>
                <th>Action</th>
                <th>Date & Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($logs) > 0): ?>
                <?php while($log = mysqli_fetch_assoc($logs)): ?>
                <tr>
                    <td><?php echo $log['user_id']; ?></td>
                    <td><?php echo ucfirst($log['user_type']); ?></td>
                    <td><?php echo $log['action']; ?></td>
                    <td><?php echo date('M d, Y H:i:s',
                        strtotime($log['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No activity logs yet!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-col">
        <h4>Contact Us</h4>
        <p>📧 rentalm@gmail.com</p>
        <p>📞 +977 9800000000</p>
        <p>📍 Kathmandu, Nepal</p>
    </div>
    <div class="footer-col">
        <h4>RentalM</h4>
        <p><a href="#">Facebook</a></p>
        <p><a href="#">Instagram</a></p>
    </div>
    <div class="footer-col">
        <h4>About Us</h4>
        <p>RentalM connects owners and tenants in Kathmandu!</p>
    </div>
</footer>

</body>
</html>
