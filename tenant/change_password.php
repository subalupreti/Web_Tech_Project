<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['tenant_id']) || $_SESSION['user_type'] != 'tenant'){
    header('Location: ../login.php');
    exit();
}

$tenant_id = $_SESSION['tenant_id'];
$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $tenant = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM tenants WHERE tenant_id='$tenant_id'"));

    if(!password_verify($current, $tenant['password'])){
        $error = "Current password is incorrect!";
    } elseif($new != $confirm){
        $error = "New passwords do not match!";
    } elseif(strlen($new) < 6){
        $error = "Password must be at least 6 characters!";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn,
            "UPDATE tenants SET password='$hashed' 
             WHERE tenant_id='$tenant_id'");

        // Log activity
        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$tenant_id', 'tenant', 'Changed password')");

        $success = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password - RentalM</title>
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

<!-- CHANGE PASSWORD -->
<section class="form-section">
    <h2>Change Password 🔐</h2>

    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" class="password-form">
        <div class="form-group">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
        </div>
        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn">Change Password</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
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
