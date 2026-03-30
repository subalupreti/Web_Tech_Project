<?php
session_start();
include 'database/connect.php';

$error = "";
$success = "";
$show_reset = false;
$user_id = "";
$user_type = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // Step 1 - Verify security answer
    if(isset($_POST['verify'])){
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $answer = mysqli_real_escape_string($conn, $_POST['answer']);

        // Check tenants
        $query = "SELECT t.tenant_id FROM tenants t 
                  JOIN security_questions sq ON t.tenant_id = sq.tenant_id 
                  WHERE t.email='$email' AND sq.answer='$answer'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1){
            $row = mysqli_fetch_assoc($result);
            $show_reset = true;
            $user_id = $row['tenant_id'];
            $user_type = 'tenant';
        } else {
            // Check owners
            $query = "SELECT o.owner_id FROM owners o 
                      JOIN security_questions sq ON o.owner_id = sq.owner_id 
                      WHERE o.email='$email' AND sq.answer='$answer'";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) == 1){
                $row = mysqli_fetch_assoc($result);
                $show_reset = true;
                $user_id = $row['owner_id'];
                $user_type = 'owner';
            } else {
                $error = "Invalid email or security answer!";
            }
        }
    }

    // Step 2 - Reset password
    if(isset($_POST['reset'])){
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $user_id = $_POST['user_id'];
        $user_type = $_POST['user_type'];

        if($user_type == 'tenant'){
            mysqli_query($conn, "UPDATE tenants SET password='$new_password' 
                                 WHERE tenant_id='$user_id'");
        } else {
            mysqli_query($conn, "UPDATE owners SET password='$new_password' 
                                 WHERE owner_id='$user_id'");
        }
        $success = "Password reset successfully! Please login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - RentalM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="forgot-container">
    <h2>Forgot Password</h2>

    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <?php if($success): ?>
        <p class="success"><?php echo $success; ?></p>
        <a href="login.php">Go to Login</a>
    <?php endif; ?>

    <?php if(!$show_reset && !$success): ?>
    <!-- Step 1 - Verify -->
    <form method="POST">
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="answer" 
               placeholder="Your pet name or favourite city" required>
        <button type="submit" name="verify">Verify</button>
        <p><a href="login.php">Back to Login</a></p>
    </form>
    <?php endif; ?>

    <?php if($show_reset): ?>
    <!-- Step 2 - Reset Password -->
    <form method="POST">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="user_type" value="<?php echo $user_type; ?>">
        <input type="password" name="new_password" 
               placeholder="Enter New Password" required>
        <button type="submit" name="reset">Reset Password</button>
    </form>
    <?php endif; ?>

</div>
</body>
</html>