<?php
session_start();

// Redirect if user hasn't started the process
if (!isset ($_SESSION['otp_email'])) {
    header('Location: agent_forgot_password.php');
    exit();
}

if (isset ($_POST['submit_otp'])) {
    $entered_otp = $_POST['otp'];

    // Check if OTP has expired
    if (time() > $_SESSION['otp_expires']) {
        echo "<script>alert('OTP has expired. Please try again.')</script>";
        unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_expires']); // Clear session
        echo "<script>window.location.href = 'agent_forgot_password.php';</script>";
    } 
    // Check if OTP is correct
    else if ($entered_otp == $_SESSION['otp']) {
        // OTP is correct!
        $_SESSION['otp_verified'] = true; // Set a flag that OTP is verified
        echo "<script>alert('OTP verified successfully. Please set your new password.')</script>";
        echo "<script>window.location.href = 'agent_reset_password.php';</script>"; // Go to AGENT reset page
    } else {
        echo "<script>alert('Invalid OTP. Please try again.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Agent OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Verify Agent OTP</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <p>An OTP has been sent to <?php echo htmlspecialchars($_SESSION['otp_email']); ?>. Please enter it below.</p>
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="otp" class="form-label">OTP</label>
                        <input type="text" id="otp" class="form-control" placeholder="Enter 6-digit OTP"
                            required="required" name="otp" pattern="[0-9]{6}" maxlength="6" />
                    </div>
                    <div class="mt-4 pt-2">
                        <input type="submit" value="Verify OTP" class="btn btn-info" name="submit_otp">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>