<?php
session_start();
include '../database/connect.php';

// Protect page - only owners allowed
if(!isset($_SESSION['owner_id']) || $_SESSION['user_type'] != 'owner'){
    header('Location: ../login.php');
    exit();
}

$owner_id = $_SESSION['owner_id'];
$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = (int)$_POST['price'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    // Insert property
    $query = "INSERT INTO properties 
              (owner_id, title, description, type, price, location, size, latitude, longitude) 
              VALUES ('$owner_id', '$title', '$description', '$type', '$price', 
              '$location', '$size', '$latitude', '$longitude')";

    if(mysqli_query($conn, $query)){
        $property_id = mysqli_insert_id($conn);

        // Handle image uploads
        if(!empty($_FILES['images']['name'][0])){
            $upload_dir = '../assets/images/properties/';
            
            // Create folder if not exists
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0777, true);
            }

            foreach($_FILES['images']['tmp_name'] as $key => $tmp_name){
                $file_name = time() . '_' . $_FILES['images']['name'][$key];
                $file_path = $upload_dir . $file_name;

                if(move_uploaded_file($tmp_name, $file_path)){
                    $db_path = 'assets/images/properties/' . $file_name;
                    mysqli_query($conn, "INSERT INTO property_images 
                                        (property_id, image_path) 
                                        VALUES ('$property_id', '$db_path')");
                }
            }
        }

        // Log activity
        mysqli_query($conn, "INSERT INTO activity_log (user_id, user_type, action) 
                             VALUES ('$owner_id', 'owner', 
                             'Added new property: $title')");

        $success = "Property added successfully! Waiting for admin approval.";
    } else {
        $error = "Something went wrong! Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Property - RentalM</title>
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

<!-- ADD PROPERTY FORM -->
<section class="form-section">
    <h2>Add New Property</h2>

    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="property-form">
        <div class="form-group">
            <label>Property Title</label>
            <input type="text" name="title" placeholder="e.g. 2BHK Apartment in Thamel" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" 
                      placeholder="Describe your property..."></textarea>
        </div>

        <div class="form-group">
            <label>Property Type</label>
            <select name="type" required>
                <option value="">Select Type</option>
                <option value="house">House</option>
                <option value="apartment">Apartment</option>
                <option value="room">Room</option>
            </select>
        </div>

        <div class="form-group">
            <label>Price (NPR/month)</label>
            <input type="number" name="price" placeholder="e.g. 15000" required>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" placeholder="e.g. Thamel, Kathmandu" required>
        </div>

        <div class="form-group">
            <label>Size</label>
            <input type="text" name="size" placeholder="e.g. 1200 sqft">
        </div>

        <div class="form-group">
            <label>Latitude (for map)</label>
            <input type="text" name="latitude" placeholder="e.g. 27.7172">
        </div>

        <div class="form-group">
            <label>Longitude (for map)</label>
            <input type="text" name="longitude" placeholder="e.g. 85.3240">
        </div>

        <div class="form-group">
            <label>Property Images (multiple allowed)</label>
            <input type="file" name="images[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Add Property</button>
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