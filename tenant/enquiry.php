<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['tenant_id']) || $_SESSION['user_type'] != 'tenant'){
    header('Location: ../login.php');
    exit();
}

$tenant_id = $_SESSION['tenant_id'];

// Get all inquiries
$inquiries = mysqli_query($conn,
    "SELECT i.*, p.title as property_title, p.location,
     o.name as owner_name, o.phone as owner_phone
     FROM inquiries i
     JOIN properties p ON i.property_id = p.property_id
     JOIN owners o ON p.owner_id = o.owner_id
     WHERE i.tenant_id='$tenant_id'
     ORDER BY i.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Inquiries - RentalM</title>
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

<!-- INQUIRIES -->
<section class="messages-section">
    <h2>My Inquiries 📬</h2>
    <?php if(mysqli_num_rows($inquiries) > 0): ?>
        <table class="messages-table">
            <thead>
                <tr>
                    <th>Property</th>
                    <th>Location</th>
                    <th>Owner</th>
                    <th>Owner Phone</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
                <tr>
                    <td><?php echo $inquiry['property_title']; ?></td>
                    <td><?php echo $inquiry['location']; ?></td>
                    <td><?php echo $inquiry['owner_name']; ?></td>
                    <td><?php echo $inquiry['owner_phone']; ?></td>
                    <td><?php echo $inquiry['message']; ?></td>
                    <td><?php echo ucfirst($inquiry['status']); ?></td>
                    <td><?php echo date('M d, Y',
                        strtotime($inquiry['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No inquiries yet! 
           <a href="../search.php">Search properties</a>
        </p>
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