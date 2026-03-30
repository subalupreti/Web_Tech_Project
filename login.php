<?php
session_start();
include 'database/connect.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check tenants first
    $query = "SELECT * FROM tenants WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['tenant_id'] = $user['tenant_id'];
            $_SESSION['user_type'] = 'tenant';
            header('Location: tenant/dashboard.php');
            exit();
        }
    }

    // Check owners
    $query = "SELECT * FROM owners WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['owner_id'] = $user['owner_id'];
            $_SESSION['user_type'] = 'owner';
            header('Location: owner/dashboard.php');
            exit();
        }
    }

    // Check admins
    $query = "SELECT * FROM admins WHERE username='$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['user_type'] = 'admin';
            header('Location: admin/dashboard.php');
            exit();
        }
    }

    $error = "Invalid email or password!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - RentalM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
            <p><a href="forgot_password.php">Forgot Password?</a></p>
        </form>
    </div>
</body>
</html>