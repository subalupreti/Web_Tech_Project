<?php
session_start();
include '../database/connect.php';

// Protect page - only owners allowed
if(!isset($_SESSION['owner_id']) || $_SESSION['user_type'] != 'owner'){
    header('Location: ../login.php');
    exit();
}

$owner_id = $_SESSION['owner_id'];

// Get owner details
$owner = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT * FROM owners WHERE owner_id='$owner_id'"));

// Get owner properties
$properties = mysqli_query($conn, 
    "SELECT * FROM properties WHERE owner_id='$owner_id' 
     ORDER BY created_at DESC");

// Get total inquiries
$inquiries_count = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM inquiries i
     JOIN properties p ON i.property_id = p.property_id
     WHERE p.owner_id='$owner_id' AND i.status='unread'"));

// Log activity
mysqli_query($conn, "INSERT INTO activity_log (user_id, user_type, action) 
                     VALUES ('$owner_id', 'owner', 'Visited dashboard')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard - RentalM</title>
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
        <a href="messages.php">
            Messages 
            <?php if($inquiries_count['total'] > 0): ?>
                <span class="badge"><?php echo $inquiries_count['total']; ?></span>
            <?php endif; ?>
        </a>
        <a href="change_password.php">Change Password</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<!-- DASHBOARD -->
<section class="dashboard-section">
    <h2>Welcome, <?php echo $owner['name']; ?>! 👋</h2>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo mysqli_num_rows($properties); ?></h3>
            <p>Total Properties</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $inquiries_count['total']; ?></h3>
            <p>Unread Inquiries</p>
        </div>
    </div>

    <!-- ADD PROPERTY BUTTON -->
    <div class="action-buttons">
        <a href="add_property.php" class="btn">+ Add New Property</a>
    </div>

    <!-- PROPERTIES LIST -->
    <h3>Your Properties</h3>
    <div class="properties-table">
        <?php if(mysqli_num_rows($properties) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Approved</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($property = mysqli_fetch_assoc($properties)): ?>
                <tr>
                    <td><?php echo $property['title']; ?></td>
                    <td><?php echo ucfirst($property['type']); ?></td>
                    <td>NPR <?php echo number_format($property['price']); ?></td>
                    <td><?php echo $property['location']; ?></td>
                    <td><?php echo ucfirst($property['status']); ?></td>
                    <td>
                        <?php 
                        if($property['is_approved'] == 1) echo '✅ Approved';
                        elseif($property['is_approved'] == 2) echo '❌ Rejected';
                        else echo '⏳ Pending';
                        ?>
                    </td>
                    <td>
                        <a href="edit_property.php?id=<?php echo $property['property_id']; ?>" 
                           class="btn-small">Edit</a>
                        <a href="delete_property.php?id=<?php echo $property['property_id']; ?>" 
                           class="btn-small btn-danger"
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No properties yet! <a href="add_property.php">Add one now!</a></p>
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