<?php
// --- NEW: Import the PHPMailer classes ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Start the session to store the OTP
session_start();
include ('../includes/connect.php');

// --- NEW: Load PHPMailer (Manual Method) ---
// This assumes you have a folder named 'PHPMailer' in your 'quickcart' root directory.
// The path '../PHPMailer/' goes up one level (from 'customer_mode') and then into 'PHPMailer'.

// This is the line that was causing the error, so we comment it out:
// require '../vendor/autoload.php'; 

// These are the correct lines for the manual method:
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';


if (isset ($_POST['submit_email'])) {
    $email = $_POST['email'];

    // Check if email exists
    $select_query = "SELECT * FROM customer WHERE email='$email';";
    $result = mysqli_query($con, $select_query);

    if (mysqli_num_rows($result) > 0) {
        // Email exists, generate OTP
        $otp = rand(100000, 999999); // Generate a 6-digit random OTP

        // Store OTP and email in session
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_expires'] = time() + 600; // Set OTP to expire in 10 minutes (600 seconds)

        
        // --- Send the real email using PHPMailer ---
        $mail = new PHPMailer(true); // Create a new PHPMailer instance

        try {
            // --- 1. Server settings ---
            $mail->isSMTP();                                    // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';             // Set the GMail SMTP server
            $mail->SMTPAuth   = true;                           // Enable SMTP authentication
            
            // --- YOUR GMAIL CREDENTIALS ---
            // ★ Replace with your email and 16-digit App Password
            $mail->Username   = 'riazinfinity0019@gmail.com';     
            $mail->Password   = 'kfen akbe yotf guof';      
            // ---
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;    // Enable implicit SMTPS encryption
            $mail->Port       = 465;                            // TCP port to connect to

            // --- 2. Recipients ---
            $mail->setFrom('riazinfinity0019@gmail.com', 'QuickCart Support'); // Who the email is from
            $mail->addAddress($email); // Who the email is to (the user)

            // --- 3. Content ---
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = 'Your QuickCart Password Reset OTP';
            $mail->Body    = 'Hello!<br><br>Your 6-digit OTP for QuickCart is: <b>' . $otp . '</b><br>It will expire in 10 minutes.';
            $mail->AltBody = 'Your 6-digit OTP for QuickCart is: ' . $otp . '. It will expire in 10 minutes.';

            // --- 4. Send the email ---
            $mail->send();
            
            // If email sends, redirect to the verify page
            echo "<script>alert('An OTP has been sent to $email. Please check your inbox (and spam folder).');</script>";
            echo "<script>window.location.href = 'verify_otp.php';</script>";

        } catch (Exception $e) {
            // If email fails to send, show an error
            echo "<script>alert('Message could not be sent. Please try again. Mailer Error: {$mail->ErrorInfo}');</script>";
        }
        
    } else {
        echo "<script>alert('No account found with that email address.')</script>";
    }
}
?>

<!-- The HTML form for this file remains exactly the same -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Reset Password</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <p>Enter your email address and we will send you an OTP to reset your password.</p>
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your Email ID"
                            required="required" name="email" />
                    </div>
                    <div class="mt-4 pt-2">
                        <input type="submit" value="Send OTP" class="btn btn-info" name="submit_email">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>