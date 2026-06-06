<?php
// --- Import the PHPMailer classes ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

session_start();
include ('../includes/connect.php');

// --- Load PHPMailer (Manual Method) ---
// This path assumes 'PHPMailer' folder is in your 'quickcart' root directory
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';


if (isset ($_POST['submit_email'])) {
    $email = $_POST['email'];

    // Check if email exists in the admin table
    $select_query = "SELECT * FROM admin WHERE email='$email';";
    $result = mysqli_query($con, $select_query);

    if (mysqli_num_rows($result) > 0) {
        $otp = rand(100000, 999999); 
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_expires'] = time() + 600; // 10 minutes

        $mail = new PHPMailer(true); 

        try {
            // --- 1. Server settings ---
            $mail->isSMTP();                                    
            $mail->Host       = 'smtp.gmail.com';             
            $mail->SMTPAuth   = true;                           
            
            // --- ★ YOUR GMAIL CREDENTIALS ★ ---
            $mail->Username   = 'riazinfinity0019@gmail.com';     
            $mail->Password   = 'kfen akbe yotf guof';      
            // ---
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;    
            $mail->Port       = 465;                            

            // --- 2. Recipients ---
            $mail->setFrom('riazinfinity0019@gmail.com', 'QuickCart Admin Support'); 
            $mail->addAddress($email); 

            // --- 3. Content ---
            $mail->isHTML(true); 
            $mail->Subject = 'QuickCart Admin Password Reset OTP';
            $mail->Body    = 'Your 6-digit OTP for your QuickCart Admin account is: <b>' . $otp . '</b><br>It will expire in 10 minutes.';
            $mail->AltBody = 'Your 6-digit OTP is: ' . $otp . '. It will expire in 10 minutes.';

            $mail->send();
            
            echo "<script>alert('An OTP has been sent to $email. Please check your inbox.');</script>";
            echo "<script>window.location.href = 'admin_verify_otp.php';</script>";

        } catch (Exception $e) {
            echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
        }
        
    } else {
        echo "<script>alert('No admin account found with that email address.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Reset Admin Password</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <p>Enter your account email address and we will send you an OTP.</p>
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