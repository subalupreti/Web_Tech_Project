<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['admin_id']) || $_SESSION['user_type'] != 'admin'){
    header('Location: ../login.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];
$success = "";

// Handle approve/reject
if(isset($_GET['action']) && isset($_GET['id'])){
    $property_id = (int)$_GET['id'];
    $action = $_GET['action'];

    if($action == 'approve'){
        mysqli_query($conn,
            "UPDATE properties SET is_approved=1 
             WHERE property_id='$property_id'");

        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$admin_id', 'admin', 
             'Approved property ID: $property_id')");

        $success = "Property approved successfully!";

    } elseif($action == 'reject'){
        mysqli_query($conn,
            "UPDATE properties SET is_approved=2 
             WHERE property_id='$property_id'");

        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$admin_id', 'admin', 
             'Rejected property ID: $property_id')");

        $success = "Property rejected!";
    }
}

// Get all properties with owner info
$properties = mysqli_query($conn,
    "SELECT p.*, o.name as owner_name, o.email as owner_email
     FROM properties p
     JOIN owners o ON p.owner_id = o.owner_id
     ORDER BY p.is_approved ASC, p.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Property Approvals - RentalM</title>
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

<!-- APPROVALS -->
<section class="approval-section">
    <h2>Property Approvals ⏳</h2>

    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <table class="messages-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Owner</th>
                <th>Email</th>
                <th>Type</th>
                <th>Price</th>
                <th>Location</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($property = mysqli_fetch_assoc($properties)): ?>
            <tr>
                <td><?php echo $property['title']; ?></td>
                <td><?php echo $property['owner_name']; ?></td>
                <td><?php echo $property['owner_email']; ?></td>
                <td><?php echo ucfirst($property['type']); ?></td>
                <td>NPR <?php echo number_format($property['price']); ?></td>
                <td><?php echo $property['location']; ?></td>
                <td>
                    <?php
                    if($property['is_approved'] == 1) echo '✅ Approved';
                    elseif($property['is_approved'] == 2) echo '❌ Rejected';
                    else echo '⏳ Pending';
                    ?>
                </td>
                <td>
                    <a href="approval.php?action=approve&id=<?php echo $property['property_id']; ?>"
                       class="btn-small"
                       onclick="return confirm('Approve this property?')">
                       ✅ Approve
                    </a>
                    <a href="approval.php?action=reject&id=<?php echo $property['property_id']; ?>"
                       class="btn-small btn-danger"
                       onclick="return confirm('Reject this property?')">
                       ❌ Reject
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