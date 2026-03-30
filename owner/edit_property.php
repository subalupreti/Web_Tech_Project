<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['owner_id'])){
    header('Location: ../login.php');
    exit();
}

$image_id = (int)$_GET['id'];
$property_id = (int)$_GET['property_id'];

// Get image path
$img = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM property_images WHERE image_id='$image_id'"));

if($img){
    // Delete from folder
    if(file_exists('../' . $img['image_path'])){
        unlink('../' . $img['image_path']);
    }
    // Delete from database
    mysqli_query($conn, "DELETE FROM property_images 
                         WHERE image_id='$image_id'");
}

header('Location: edit_property.php?id=' . $property_id);
exit();
?>