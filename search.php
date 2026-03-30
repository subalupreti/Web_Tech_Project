<?php
session_start();
include 'database/connect.php';

// Get filter values
$location = isset($_GET['location']) ? mysqli_real_escape_string($conn, $_GET['location']) : '';
$type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 999999;

// Build query
$query = "SELECT p.*, o.name as owner_name 
          FROM properties p 
          JOIN owners o ON p.owner_id = o.owner_id 
          WHERE p.is_approved = 1 
          AND p.status = 'available'
          AND p.price BETWEEN '$min_price' AND '$max_price'";

if($location != ''){
    $query .= " AND p.location LIKE '%$location%'";
}
if($type != ''){
    $query .= " AND p.type = '$type'";
}

$query .= " ORDER BY p.created_at DESC";
$properties = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Properties - RentalM</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Leaflet Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

<!-- SEARCH FILTERS -->
<section class="search-section">
    <h2>Search Properties</h2>
    <form method="GET" class="filter-form">
        <input type="text" name="location" placeholder="Location..." 
               value="<?php echo $location; ?>">
        <select name="type">
            <option value="">All Types</option>
            <option value="house" <?php echo $type=='house'?'selected':''; ?>>House</option>
            <option value="apartment" <?php echo $type=='apartment'?'selected':''; ?>>Apartment</option>
            <option value="room" <?php echo $type=='room'?'selected':''; ?>>Room</option>
        </select>
        <input type="number" name="min_price" placeholder="Min Price" 
               value="<?php echo $min_price; ?>">
        <input type="number" name="max_price" placeholder="Max Price" 
               value="<?php echo $max_price; ?>">
        <button type="submit">Search</button>
    </form>
</section>

<!-- MAP -->
<section class="map-section">
    <div id="map" style="height: 400px;"></div>
</section>

<!-- RESULTS -->
<section class="results-section">
    <h3>Search Results</h3>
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
                        <img src="<?php echo $img['image_path']; ?>" alt="Property">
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
            <p>No properties found!</p>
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
// Initialize Leaflet Map
var map = L.map('map').setView([27.7172, 85.3240], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Load properties from JSON and add markers
fetch('assets/json/areas.json')
    .then(response => response.json())
    .then(data => {
        data.forEach(function(area){
            L.marker([area.latitude, area.longitude])
             .addTo(map)
             .bindPopup('<b>' + area.name + '</b><br>' + area.description);
        });
    });

// PHP properties as markers
<?php
mysqli_data_seek($properties, 0);
while($p = mysqli_fetch_assoc($properties)):
    if($p['latitude'] && $p['longitude']):
?>
L.marker([<?php echo $p['latitude']; ?>, <?php echo $p['longitude']; ?>])
 .addTo(map)
 .bindPopup('<b><?php echo $p['title']; ?></b><br>NPR <?php echo $p['price']; ?>/month<br><a href="property_detail.php?id=<?php echo $p['property_id']; ?>">View Details</a>');
<?php 
    endif;
endwhile; 
?>
</script>

<script src="assets/js/main.js"></script>
</body>
</html>