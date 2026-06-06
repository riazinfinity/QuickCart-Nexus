<?php
// --- Import the PHPMailer classes ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Start the session to store the OTP
session_start();
include ('../includes/connect.php');

// --- Load PHPMailer (Manual Method) ---
// This path assumes 'PHPMailer' folder is in your 'quickcart' root directory
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';


if (isset ($_POST['submit_email'])) {
    $email = $_POST['email'];

    // Check if email exists in the deliveryAgent table
    $select_query = "SELECT * FROM deliveryAgent WHERE email='$email';";
    $result = mysqli_query($con, $select_query);

    if (mysqli_num_rows($result) > 0) {
        // Email exists, generate OTP
        $otp = rand(100000, 999999); 

        // Store OTP and email in session
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_expires'] = time() + 600; // 10 minutes

        // --- Send the real email using PHPMailer ---
        $mail = new PHPMailer(true); 

        try {
            // --- 1. Server settings ---
            $mail->isSMTP();                                    
            $mail->Host       = 'smtp.gmail.com';             
            $mail->SMTPAuth   = true;                           
            
            // --- YOUR GMAIL CREDENTIALS ---
            // ★ Replace with your email and 16-digit App Password
            $mail->Username   = 'riazinfinity0019@gmail.com';     
            $mail->Password   = 'kfen akbe yotf guof';      
            // ---
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;    
            $mail->Port       = 465;                            

            // --- 2. Recipients ---
            $mail->setFrom('riazinfinity0019@gmail.com', 'QuickCart Support'); 
            $mail->addAddress($email); 

            // --- 3. Content ---
            $mail->isHTML(true); 
            $mail->Subject = 'Delivery Agent Password Reset OTP';
            $mail->Body    = 'Hello!<br><br>Your 6-digit OTP for your QuickCart Agent account is: <b>' . $otp . '</b><br>It will expire in 10 minutes.';
            $mail->AltBody = 'Your 6-digit OTP for your QuickCart Agent account is: ' . $otp . '. It will expire in 10 minutes.';

            // --- 4. Send the email ---
            $mail->send();
            
            // Redirect to the verify page
            echo "<script>alert('An OTP has been sent to $email. Please check your inbox (and spam folder).');</script>";
            echo "<script>window.location.href = 'agent_verify_otp.php';</script>"; // Go to AGENT verify page

        } catch (Exception $e) {
            echo "<script>alert('Message could not be sent. Please try again. Mailer Error: {$mail->ErrorInfo}');</script>";
        }
        
    } else {
        echo "<script>alert('No agent account found with that email address.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agent Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Reset Agent Password</h2>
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