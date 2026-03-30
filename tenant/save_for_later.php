<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['tenant_id']) || $_SESSION['user_type'] != 'tenant'){
    header('Location: ../login.php');
    exit();
}

$tenant_id = $_SESSION['tenant_id'];

// Get all bookmarks
$bookmarks = mysqli_query($conn,
    "SELECT b.*, p.title, p.price, p.location, 
     p.type, p.status, p.property_id
     FROM bookmarks b
     JOIN properties p ON b.property_id = p.property_id
     WHERE b.tenant_id='$tenant_id'
     ORDER BY b.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Saved Properties - RentalM</title>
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

<!-- SAVED PROPERTIES -->
<section class="saved-section">
    <h2>❤️ Saved Properties</h2>
    <div class="properties-grid">
        <?php if(mysqli_num_rows($bookmarks) > 0): ?>
            <?php while($bookmark = mysqli_fetch_assoc($bookmarks)): ?>
                <div class="property-card">
                    <div class="card-info">
                        <h3><?php echo $bookmark['title']; ?></h3>
                        <p>📍 <?php echo $bookmark['location']; ?></p>
                        <p>💰 NPR <?php echo number_format($bookmark['price']); ?>/month</p>
                        <p>🏠 <?php echo ucfirst($bookmark['type']); ?></p>
                        <p>Status: <?php echo ucfirst($bookmark['status']); ?></p>
                        <a href="../property_detail.php?id=<?php echo $bookmark['property_id']; ?>"
                           class="btn">View Details</a>
                        <a href="remove_bookmark.php?id=<?php echo $bookmark['bookmark_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Remove?')">Remove</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No saved properties! 
               <a href="../search.php">Search now</a>
            </p>
        <?php endif; ?>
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