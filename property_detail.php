<?php
session_start();
include 'database/connect.php';

if(!isset($_GET['id'])){
    header('Location: index.php');
    exit();
}

$property_id = (int)$_GET['id'];

// Get property details
$query = "SELECT p.*, o.name as owner_name, o.phone as owner_phone, 
          o.email as owner_email 
          FROM properties p 
          JOIN owners o ON p.owner_id = o.owner_id 
          WHERE p.property_id = '$property_id' 
          AND p.is_approved = 1";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    header('Location: index.php');
    exit();
}

$property = mysqli_fetch_assoc($result);

// Get property images
$images_query = "SELECT * FROM property_images 
                 WHERE property_id = '$property_id'";
$images = mysqli_query($conn, $images_query);

// Get reviews
$reviews_query = "SELECT r.*, t.name as tenant_name 
                  FROM reviews r 
                  JOIN tenants t ON r.tenant_id = t.tenant_id 
                  WHERE r.property_id = '$property_id'
                  ORDER BY r.created_at DESC";
$reviews = mysqli_query($conn, $reviews_query);

// Handle inquiry submission
$inquiry_success = "";
$inquiry_error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_inquiry'])){
    if(!isset($_SESSION['tenant_id'])){
        $inquiry_error = "Please login to send inquiry!";
    } else {
        $tenant_id = $_SESSION['tenant_id'];
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        mysqli_query($conn, "INSERT INTO inquiries 
                            (tenant_id, property_id, message) 
                            VALUES ('$tenant_id', '$property_id', '$message')");

        // Log activity
        mysqli_query($conn, "INSERT INTO activity_log 
                            (user_id, user_type, action) 
                            VALUES ('$tenant_id', 'tenant', 
                            'Sent inquiry for property $property_id')");

        $inquiry_success = "Inquiry sent successfully!";
    }
}

// Handle bookmark
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bookmark'])){
    if(!isset($_SESSION['tenant_id'])){
        header('Location: login.php');
        exit();
    }
    $tenant_id = $_SESSION['tenant_id'];
    $check = mysqli_query($conn, "SELECT * FROM bookmarks 
                                  WHERE tenant_id='$tenant_id' 
                                  AND property_id='$property_id'");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO bookmarks 
                            (tenant_id, property_id) 
                            VALUES ('$tenant_id', '$property_id')");
    }
}

// Handle review submission
$review_success = "";
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])){
    if(!isset($_SESSION['tenant_id'])){
        header('Location: login.php');
        exit();
    }
    $tenant_id = $_SESSION['tenant_id'];
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Check if already reviewed
    $check = mysqli_query($conn, "SELECT * FROM reviews 
                                  WHERE tenant_id='$tenant_id' 
                                  AND property_id='$property_id'");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO reviews 
                            (tenant_id, property_id, rating, comment) 
                            VALUES ('$tenant_id', '$property_id', 
                            '$rating', '$comment')");
        $review_success = "Review submitted!";
    } else {
        $review_success = "You already reviewed this property!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $property['title']; ?> - RentalM</title>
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

<!-- PHOTO SLIDER -->
<section class="slider-section">
    <div class="slider">
        <?php 
        $images_arr = [];
        while($img = mysqli_fetch_assoc($images)){ 
            $images_arr[] = $img;
        }
        if(count($images_arr) > 0): 
        ?>
            <?php foreach($images_arr as $index => $img): ?>
                <div class="slide <?php echo $index == 0 ? 'active' : ''; ?>">
                    <img src="<?php echo $img['image_path']; ?>" alt="Property Image">
                </div>
            <?php endforeach; ?>
            <button class="prev" onclick="changeSlide(-1)">❮</button>
            <button class="next" onclick="changeSlide(1)">❯</button>
        <?php else: ?>
            <img src="assets/images/no-image.png" alt="No Image">
        <?php endif; ?>
    </div>
</section>

<!-- PROPERTY DETAILS -->
<section class="detail-section">
    <div class="detail-left">
        <h1><?php echo $property['title']; ?></h1>
        <p>📍 <?php echo $property['location']; ?></p>
        <p>💰 NPR <?php echo number_format($property['price']); ?>/month</p>
        <p>🏠 <?php echo ucfirst($property['type']); ?></p>
        <p>📐 <?php echo $property['size']; ?></p>
        <p><?php echo $property['description']; ?></p>
    </div>

    <!-- CONTACT SIDEBAR -->
    <div class="detail-right">
        <div class="contact-box">
            <h3>Contact This Property</h3>
            <p>👤 <?php echo $property['owner_name']; ?></p>
            <p>📞 <?php echo $property['owner_phone']; ?></p>
            <p>📧 <?php echo $property['owner_email']; ?></p>

            <!-- BOOKMARK -->
            <form method="POST">
                <button type="submit" name="bookmark" class="btn">
                    ❤️ Save For Later
                </button>
            </form>

            <!-- INQUIRY -->
            <?php if($inquiry_success): ?>
                <p class="success"><?php echo $inquiry_success; ?></p>
            <?php endif; ?>
            <?php if($inquiry_error): ?>
                <p class="error"><?php echo $inquiry_error; ?></p>
            <?php endif; ?>

            <form method="POST">
                <textarea name="message" placeholder="Send inquiry message..." 
                          rows="4" required></textarea>
                <button type="submit" name="send_inquiry" class="btn">
                    Send Inquiry
                </button>
            </form>

            <!-- PRE BOOKING -->
            <button onclick="showBooking()" class="btn">Pre Booking</button>
            <div id="bookingModal" style="display:none;">
                <div class="modal-content">
                    <h3>Pre Booking</h3>
                    <p>Pay NPR 5000 in advance via:</p>
                    <p>📱 eSewa: 9800000000</p>
                    <p>📱 Mobile Banking: 9800000000</p>
                    <p>After payment contact owner with screenshot!</p>
                    <button onclick="closeBooking()">Close</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- REVIEWS -->
<section class="reviews-section">
    <h2>Reviews ⭐</h2>

    <?php if($review_success): ?>
        <p class="success"><?php echo $review_success; ?></p>
    <?php endif; ?>

    <?php if(isset($_SESSION['tenant_id'])): ?>
    <form method="POST" class="review-form">
        <select name="rating" required>
            <option value="">Rate this property</option>
            <option value="1">⭐ 1</option>
            <option value="2">⭐⭐ 2</option>
            <option value="3">⭐⭐⭐ 3</option>
            <option value="4">⭐⭐⭐⭐ 4</option>
            <option value="5">⭐⭐⭐⭐⭐ 5</option>
        </select>
        <textarea name="comment" placeholder="Write your review..." 
                  rows="3"></textarea>
        <button type="submit" name="submit_review" class="btn">
            Submit Review
        </button>
    </form>
    <?php endif; ?>

    <div class="reviews-grid">
        <?php if(mysqli_num_rows($reviews) > 0): ?>
            <?php while($review = mysqli_fetch_assoc($reviews)): ?>
                <div class="review-card">
                    <h4><?php echo $review['tenant_name']; ?></h4>
                    <p><?php echo str_repeat('⭐', $review['rating']); ?></p>
                    <p><?php echo $review['comment']; ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reviews yet!</p>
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

<script>
// Photo Slider
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function changeSlide(direction){
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + direction + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}

// Booking Modal
function showBooking(){
    document.getElementById('bookingModal').style.display = 'block';
}
function closeBooking(){
    document.getElementById('bookingModal').style.display = 'none';
}
</script>

</body>
</html>