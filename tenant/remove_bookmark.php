<?php
session_start();
include '../database/connect.php';

if(!isset($_SESSION['tenant_id'])){
    header('Location: ../login.php');
    exit();
}

$tenant_id = $_SESSION['tenant_id'];
$bookmark_id = (int)$_GET['id'];

mysqli_query($conn,
    "DELETE FROM bookmarks 
     WHERE bookmark_id='$bookmark_id' 
     AND tenant_id='$tenant_id'");

header('Location: dashboard.php');
exit();
?>