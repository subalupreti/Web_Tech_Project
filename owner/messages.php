<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['owner_id']) || $_SESSION['user_type'] != 'owner'){
    header('Location: ../login.php');
    exit();
}

$owner_id = $_SESSION['owner_id'];

// Get all inquiries for owner's properties
$inquiries = mysqli_query($conn,
    "SELECT i.*, t.name as tenant_name, t.phone as tenant_phone,
     t.email as tenant_email, p.title as property_title
     FROM inquiries i
     JOIN tenants t ON i.tenant_id = t.tenant_id
     JOIN properties p ON i.property_id = p.property_id
     WHERE p.owner_id='$owner_id'
     ORDER BY i.created_at DESC");

// Mark all as read
mysqli_query($conn,
    "UPDATE inquiries i
     JOIN properties p ON i.property_id = p.property_id
     SET i.status='read'
     WHERE p.owner_id='$owner_id' 
     AND i.status='unread'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - RentalM</title>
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
        <a href="dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<!-- MESSAGES -->
<section class="messages-section">
    <h2>Inquiries / Messages 📬</h2>
    <?php if(mysqli_num_rows($inquiries) > 0): ?>
        <table class="messages-table">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Property</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
                <tr>
                    <td><?php echo $inquiry['tenant_name']; ?></td>
                    <td><?php echo $inquiry['tenant_phone']; ?></td>
                    <td><?php echo $inquiry['tenant_email']; ?></td>
                    <td><?php echo $inquiry['property_title']; ?></td>
                    <td><?php echo $inquiry['message']; ?></td>
                    <td><?php echo ucfirst($inquiry['status']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No inquiries yet!</p>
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