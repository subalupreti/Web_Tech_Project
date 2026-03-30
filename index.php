<?php
session_start();
include 'database/connect.php';

// Fetch approved properties for homepage
$query = "SELECT p.*, o.name as owner_name 
          FROM properties p 
          JOIN owners o ON p.owner_id = o.owner_id 
          WHERE p.is_approved = 1 AND p.status = 'available' 
          ORDER BY p.created_at DESC 
          LIMIT 5";
$properties = mysqli_query($conn, $query);

// Fetch reviews
$reviews_query = "SELECT r.*, t.name as tenant_name, p.title as property_title 
                  FROM reviews r 
                  JOIN tenants t ON r.tenant_id = t.tenant_id 
                  JOIN properties p ON r.property_id = p.property_id 
                  ORDER BY r.created_at DESC 
                  LIMIT 5";
$reviews = mysqli_query($conn, $reviews_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentalM - Find Your Perfect Room</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <span class="logo">🏠 RentalM</span>
        <div class="hamburger" onclick="toggleMenu()">☰</div>
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="index.php">Home</a>
            <a href="search.php">Search Properties</a>
            <a href="contactus.php">Contact Us</a>
        </div>
    </div>
    <div class="nav-right">
        <input type="text" id="searchBar" placeholder="Search properties..." 
               onkeyup="liveSearch()">
        <a href="index.php">Home</a>
        <a href="contactus.php">Contact Us</a>
        <?php if(isset($_SESSION['tenant_id'])): ?>
            <a href="tenant/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php elseif(isset($_SESSION['owner_id'])): ?>
            <a href="owner/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php elseif(isset($_SESSION['admin_id'])): ?>
            <a href="admin/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Discover Your New Rooms and Properties</h1>
    <div class="search-box">
        <input type="text" id="nearbySearch" placeholder="Search nearby properties...">
        <button onclick="searchProperties()">🔍</button>
    </div>
</section>

<!-- POPULAR PROPERTIES -->
<section class="properties-section">
    <h2>Explore Popular Properties in Kathmandu</h2>
    <div class="properties-grid">
        <?php if(mysqli_num_rows($properties) > 0): ?>
            <?php while($property = mysqli_fetch_assoc($properties)): ?>
                <div class="property-card">
                    <?php
                    $img_query = "SELECT image_path FROM property_images 
                                  WHERE property_id = {$property['property_id']} 
                                  LIMIT 1";
                    $img_result = mysqli_query($conn, $img_query);
                    $img = mysqli_fetch_assoc($img_result);
                    ?>
                    <?php if($img): ?>
                        <img src="<?php echo $img['image_path']; ?>" alt="Property Image">
                    <?php else: ?>
                        <img src="assets/images/no-image.png" alt="No Image">
                    <?php endif; ?>
                    <div class="card-info">
                        <h3><?php echo $property['title']; ?></h3>
                        <p>📍 <?php echo $property['location']; ?></p>
                        <p>💰 NPR <?php echo number_format($property['price']); ?>/month</p>
                        <p>🏠 <?php echo ucfirst($property['type']); ?></p>
                        <a href="property_detail.php?id=<?php echo $property['property_id']; ?>" 
                           class="btn">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No properties available yet!</p>
        <?php endif; ?>
    </div>
    <div class="view-more">
        <a href="search.php" class="btn">View More →</a>
    </div>
</section>

<!-- REVIEWS SECTION -->
<section class="reviews-section">
    <h2>Reviews ⭐</h2>
    <div class="reviews-grid">
        <?php if(mysqli_num_rows($reviews) > 0): ?>
            <?php while($review = mysqli_fetch_assoc($reviews)): ?>
                <div class="review-card">
                    <h4><?php echo $review['tenant_name']; ?></h4>
                    <p><?php echo str_repeat('⭐', $review['rating']); ?></p>
                    <p><?php echo $review['comment']; ?></p>
                    <small><?php echo $review['property_title']; ?></small>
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
        <p><a href="#">Twitter</a></p>
    </div>
    <div class="footer-col">
        <h4>About Us</h4>
        <p>RentalM is an online platform connecting property owners and tenants in Kathmandu, Nepal.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>