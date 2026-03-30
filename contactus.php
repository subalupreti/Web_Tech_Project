<?php
session_start();
include 'database/connect.php';

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $user_type = isset($_SESSION['tenant_id']) ? 'tenant' : (isset($_SESSION['owner_id']) ? 'owner' : 'guest');
    $user_id = isset($_SESSION['tenant_id']) ? $_SESSION['tenant_id'] : (isset($_SESSION['owner_id']) ? $_SESSION['owner_id'] : 0);

    // Log activity
    if($user_id > 0){
        mysqli_query($conn, "INSERT INTO activity_log (user_id, user_type, action) 
                             VALUES ('$user_id', '$user_type', 'Sent contact message')");
    }

    $success = "Message sent successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - RentalM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <span class="logo">🏠 RentalM</span>
    </div>
    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="contactus.php">Contact Us</a>
        <?php if(isset($_SESSION['tenant_id'])): ?>
            <a href="tenant/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php elseif(isset($_SESSION['owner_id'])): ?>
            <a href="owner/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<!-- CONTACT FORM -->
<section class="contact-section">
    <h2>Contact Us</h2>
    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <div class="contact-container">
        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>
        <div class="contact-info">
            <h3>Get In Touch</h3>
            <p>📧 rentalm@gmail.com</p>
            <p>📞 +977 9800000000</p>
            <p>📍 Kathmandu, Nepal</p>
        </div>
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
        <p><a href="#">Twitter</a></p>
    </div>
    <div class="footer-col">
        <h4>About Us</h4>
        <p>RentalM is an online platform connecting property owners and tenants in Kathmandu, Nepal.</p>
    </div>
</footer>

</body>
</html>