<?php
session_start();
include 'database/connect.php';

header('Content-Type: application/json');

if(!isset($_SESSION['tenant_id'])){
    echo json_encode([
        'success' => false, 
        'message' => 'Please login first!'
    ]);
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $tenant_id = $_SESSION['tenant_id'];
    $property_id = (int)$_POST['property_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Check if property exists
    $check = mysqli_query($conn,
        "SELECT * FROM properties WHERE property_id='$property_id'");

    if(mysqli_num_rows($check) == 0){
        echo json_encode([
            'success' => false,
            'message' => 'Property not found!'
        ]);
        exit();
    }

    // Insert inquiry
    $result = mysqli_query($conn,
        "INSERT INTO inquiries (tenant_id, property_id, message)
         VALUES ('$tenant_id', '$property_id', '$message')");

    if($result){
        // Log activity
        mysqli_query($conn,
            "INSERT INTO activity_log (user_id, user_type, action)
             VALUES ('$tenant_id', 'tenant',
             'Sent inquiry for property $property_id')");

        echo json_encode([
            'success' => true,
            'message' => 'Inquiry sent successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Something went wrong!'
        ]);
    }
}
?>