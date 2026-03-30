<?php
session_start();
include 'database/connect.php';

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $role = $_POST['role'];
    $answer = mysqli_real_escape_string($conn, $_POST['security_answer']);

    if($role == 'tenant'){
        // Check if email exists
        $check = mysqli_query($conn, "SELECT * FROM tenants WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already exists!";
        } else {
            $query = "INSERT INTO tenants (name, email, password, phone, address) 
                      VALUES ('$name', '$email', '$password', '$phone', '$address')";
            if(mysqli_query($conn, $query)){
                $tenant_id = mysqli_insert_id($conn);
                // Save security question
                mysqli_query($conn, "INSERT INTO security_questions (tenant_id, question, answer) 
                             VALUES ('$tenant_id', 'What is your pet or favourite city name?', '$answer')");
                $success = "Account created! Please login.";
            }
        }
    } else if($role == 'owner'){
        $check = mysqli_query($conn, "SELECT * FROM owners WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already exists!";
        } else {
            $query = "INSERT INTO owners (name, email, password, phone, address) 
                      VALUES ('$name', '$email', '$password', '$phone', '$address')";
            if(mysqli_query($conn, $query)){
                $owner_id = mysqli_insert_id($conn);
                mysqli_query($conn, "INSERT INTO security_questions (owner_id, question, answer) 
                             VALUES ('$owner_id', 'What is your pet or favourite city name?', '$answer')");
                $success = "Account created! Please login.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - RentalM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <?php if($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="tenant">Tenant</option>
                <option value="owner">Owner</option>
            </select>
            <input type="text" name="security_answer" 
                   placeholder="Your pet name or favourite city" required>
            <button type="submit">Sign Up</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>