<?php
session_start();
include '../database/connect.php';

// Protect page - only admin allowed
if(!isset($_SESSION['admin_id']) || $_SESSION['user_type'] != 'admin'){
    header('Location: ../login.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Get stats
$total_owners = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM owners"));
$total_tenants = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM tenants"));
$total_properties = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM properties"));
$pending_properties = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM properties WHERE is_approved=0"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - RentalM</title>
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

<!-- DASHBOARD -->
<section class="dashboard-section">
    <h2>Admin Dashboard 👨‍💼</h2>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $total_owners['total']; ?></h3>
            <p>Total Owners</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_tenants['total']; ?></h3>
            <p>Total Tenants</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_properties['total']; ?></h3>
            <p>Total Properties</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pending_properties['total']; ?></h3>
            <p>Pending Approvals</p>
        </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="action-buttons">
        <a href="approval.php" class="btn">
            ⏳ Pending Approvals 
            (<?php echo $pending_properties['total']; ?>)
        </a>
        <a href="manage_users.php" class="btn">👥 Manage Users</a>
        <a href="activity_log.php" class="btn">📋 Activity Log</a>
    </div>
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