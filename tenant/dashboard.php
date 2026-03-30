<?php
session_start();
include '../database/connect.php';

// Protect page - only tenants allowed
if(!isset($_SESSION['tenant_id']) || $_SESSION['user_type'] != 'tenant'){
    header('Location: ../login.php');
    exit();
}

$tenant_id = $_SESSION['tenant_id'];

// Get tenant details
$tenant = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM tenants WHERE tenant_id='$tenant_id'"));

// Get bookmarks
$bookmarks = mysqli_query($conn,
    "SELECT b.*, p.title, p.price, p.location, p.type
     FROM bookmarks b
     JOIN properties p ON b.property_id = p.property_id
     WHERE b.tenant_id='$tenant_id'
     ORDER BY b.created_at DESC");

// Get inquiries
$inquiries = mysqli_query($conn,
    "SELECT i.*, p.title as property_title
     FROM inquiries i
     JOIN properties p ON i.property_id = p.property_id
     WHERE i.tenant_id='$tenant_id'
     ORDER BY i.created_at DESC");

// Log activity
mysqli_query($conn, "INSERT INTO activity_log (user_id, user_type, action)
                     VALUES ('$tenant_id', 'tenant', 'Visited dashboard')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tenant Dashboard - RentalM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <span class="logo">🏠 RentalM</span>
    </div>
    <div class="nav-right">
        <a href="../index.php">Home</a>
        <a href="../search.php">Search</a>
        <a href="change_password.php">Change Password</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<!-- DASHBOARD -->
<section class="dashboard-section">
    <h2>Welcome, <?php echo $tenant['name']; ?>! 👋</h2>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo mysqli_num_rows($bookmarks); ?></h3>
            <p>Saved Properties</p>
        </div>
        <div class="stat-card">
            <h3><?php echo mysqli_num_rows($inquiries); ?></h3>
            <p>Inquiries Sent</p>
        </div>
    </div>

    <!-- SAVED PROPERTIES -->
    <h3>❤️ Saved Properties</h3>
    <div class="properties-grid">
        <?php if(mysqli_num_rows($bookmarks) > 0): ?>
            <?php while($bookmark = mysqli_fetch_assoc($bookmarks)): ?>
                <div class="property-card">
                    <div class="card-info">
                        <h3><?php echo $bookmark['title']; ?></h3>
                        <p>📍 <?php echo $bookmark['location']; ?></p>
                        <p>💰 NPR <?php echo number_format($bookmark['price']); ?>/month</p>
                        <p>🏠 <?php echo ucfirst($bookmark['type']); ?></p>
                        <a href="../property_detail.php?id=<?php echo $bookmark['property_id']; ?>"
                           class="btn">View Details</a>
                        <a href="remove_bookmark.php?id=<?php echo $bookmark['bookmark_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Remove bookmark?')">Remove</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No saved properties yet! 
               <a href="../search.php">Search properties</a>
            </p>
        <?php endif; ?>
    </div>

    <!-- INQUIRIES -->
    <h3>📬 My Inquiries</h3>
    <?php if(mysqli_num_rows($inquiries) > 0): ?>
        <table class="messages-table">
            <thead>
                <tr>
                    <th>Property</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
                <tr>
                    <td><?php echo $inquiry['property_title']; ?></td>
                    <td><?php echo $inquiry['message']; ?></td>
                    <td><?php echo ucfirst($inquiry['status']); ?></td>
                    <td><?php echo date('M d, Y', 
                        strtotime($inquiry['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No inquiries sent yet!</p>
    <?php endif; ?>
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