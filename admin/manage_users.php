<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['admin_id']) || $_SESSION['user_type'] != 'admin'){
    header('Location: ../login.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];
$success = "";

// Handle delete user
if(isset($_GET['action']) && isset($_GET['id']) && isset($_GET['type'])){
    $user_id = (int)$_GET['id'];
    $type = $_GET['type'];

    if($type == 'owner'){
        mysqli_query($conn,
            "DELETE FROM owners WHERE owner_id='$user_id'");
        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$admin_id', 'admin', 
             'Deleted owner ID: $user_id')");
    } elseif($type == 'tenant'){
        mysqli_query($conn,
            "DELETE FROM tenants WHERE tenant_id='$user_id'");
        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$admin_id', 'admin', 
             'Deleted tenant ID: $user_id')");
    }
    $success = "User deleted successfully!";
}

// Get all owners
$owners = mysqli_query($conn,
    "SELECT *, 'owner' as user_type FROM owners 
     ORDER BY created_at DESC");

// Get all tenants
$tenants = mysqli_query($conn,
    "SELECT *, 'tenant' as user_type FROM tenants 
     ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - RentalM</title>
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

<!-- MANAGE USERS -->
<section class="users-section">
    <h2>Manage Users 👥</h2>

    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- OWNERS -->
    <h3>Owners</h3>
    <table class="messages-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Verified</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($owner = mysqli_fetch_assoc($owners)): ?>
            <tr>
                <td><?php echo $owner['name']; ?></td>
                <td><?php echo $owner['email']; ?></td>
                <td><?php echo $owner['phone']; ?></td>
                <td><?php echo $owner['is_verified'] ? '✅' : '❌'; ?></td>
                <td><?php echo date('M d, Y', 
                    strtotime($owner['created_at'])); ?></td>
                <td>
                    <a href="manage_users.php?action=delete&id=<?php echo $owner['owner_id']; ?>&type=owner"
                       class="btn-small btn-danger"
                       onclick="return confirm('Delete this owner?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- TENANTS -->
    <h3>Tenants</h3>
    <table class="messages-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($tenant = mysqli_fetch_assoc($tenants)): ?>
            <tr>
                <td><?php echo $tenant['name']; ?></td>
                <td><?php echo $tenant['email']; ?></td>
                <td><?php echo $tenant['phone']; ?></td>
                <td><?php echo date('M d, Y',
                    strtotime($tenant['created_at'])); ?></td>
                <td>
                    <a href="manage_users.php?action=delete&id=<?php echo $tenant['tenant_id']; ?>&type=tenant"
                       class="btn-small btn-danger"
                       onclick="return confirm('Delete this tenant?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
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