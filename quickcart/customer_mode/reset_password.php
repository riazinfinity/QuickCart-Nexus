<?php
session_start();
include ('../includes/connect.php');

// Redirect if user hasn't verified OTP
if (!isset ($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    // This check is still needed in case someone tries to access this page directly
    header('Location: forgot_password.php');
    exit();
}

if (isset ($_POST['submit_password'])) {
    $new_password = $_POST['new_password'];
    $conf_password = $_POST['conf_password'];
    $email = $_SESSION['otp_email']; // Get the user's email from the session

    
    // --- NEW CHECK: PREVENT RE-USING OLD PASSWORD ---
    
    // 1. Fetch the user's current (old) password hash from the DB
    $get_old_pass_query = "SELECT password FROM customer WHERE email = '$email';";
    $pass_result = mysqli_query($con, $get_old_pass_query);
    $row_data = mysqli_fetch_assoc($pass_result);
    $old_hashed_password = $row_data['password'];

    // 2. Check if the new password matches the old one
    if (password_verify($new_password, $old_hashed_password)) {
        // If true, it's the same password. Show an error.
        echo "<script>alert('Error: Your new password cannot be the same as your old password. Please choose a different one.')</script>";
    } 
    // --- END OF NEW CHECK ---

    // Now check if the new passwords match each other
    else if ($new_password !== $conf_password) {
        echo "<script>alert('Passwords do not match. Please try again.')</script>";
    } 
    
    // If all checks pass, proceed with the update
    else {
        // Passwords match, and it's not the old one. Hash the new password.
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in the 'customer' table
        $update_query = "UPDATE customer SET password = '$hashed_password' WHERE email = '$email';";
        $result = mysqli_query($con, $update_query);

        if ($result) {
            
            // --- NEW: REDIRECT FIX ---
            
            // 1. Clean up all session variables FIRST
            unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_expires'], $_SESSION['otp_verified']);
            
            // 2. Alert the user and redirect them to the login page in one block
            echo "<script>
                alert('Password has been reset successfully. Please login.');
                window.location.href = 'customer_login.php';
            </script>";
            
            // 3. Stop the script from running any further
            exit(); 
            
        } else {
            echo "<script>alert('Error updating password. Please try again.')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Set New Password</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <p>Hello! Please enter your new password.</p>
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" id="new_password" class="form-control" placeholder="Enter new password"
                            required="required" name="new_password" />
                    </div>
                    <div class="form-outline mb-4">
                        <label for="conf_password" class="form-label">Confirm New Password</label>
                        <input type="password" id="conf_password" class="form-control" placeholder="Confirm new password"
                            required="required" name="conf_password" />
                    </div>
                    <div class="mt-4 pt-2">
                        <input type="submit" value="Reset Password" class="btn btn-info" name="submit_password">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>