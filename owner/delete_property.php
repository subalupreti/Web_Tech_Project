<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['owner_id']) || $_SESSION['user_type'] != 'owner'){
    header('Location: ../login.php');
    exit();
}

$owner_id = $_SESSION['owner_id'];

if(!isset($_GET['id'])){
    header('Location: dashboard.php');
    exit();
}

$property_id = (int)$_GET['id'];

// Make sure property belongs to this owner
$check = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM properties 
     WHERE property_id='$property_id' 
     AND owner_id='$owner_id'"));

if(!$check){
    header('Location: dashboard.php');
    exit();
}

// Get images to delete from folder
$images = mysqli_query($conn,
    "SELECT * FROM property_images 
     WHERE property_id='$property_id'");

while($img = mysqli_fetch_assoc($images)){
    if(file_exists('../' . $img['image_path'])){
        unlink('../' . $img['image_path']);
    }
}

// Delete property (CASCADE deletes images from DB automatically)
mysqli_query($conn, "DELETE FROM properties 
                     WHERE property_id='$property_id' 
                     AND owner_id='$owner_id'");

// Log activity
mysqli_query($conn, "INSERT INTO activity_log (user_id, user_type, action) 
                     VALUES ('$owner_id', 'owner', 
                     'Deleted property ID: $property_id')");

header('Location: dashboard.php');
exit();
?>