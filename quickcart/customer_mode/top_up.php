<?php
// --- IMPORT PHPMAILER CLASSES MANUALLY ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

// --- SESSION & CONNECTION ---
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Assumes $con is available from profile_page.php.
// include('../includes/connect.php'); // Uncomment if testing standalone

// =================================================================================
// HELPER FUNCTION: SEND OTP EMAIL
// =================================================================================
function sendTopupOTP($to_email, $amount, $mode, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'riazinfinity0019@gmail.com'; 
        $mail->Password   = 'kfen akbe yotf guof';       
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('riazinfinity0019@gmail.com', 'QuickCart Wallet');
        $mail->addAddress($to_email);

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Top-Up - QuickCart';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; background-color: #f9f9f9;'>
                <h2 style='color: #0dcaf0;'>QuickCart Wallet Top-Up</h2>
                <p>You have requested to add <strong>৳$amount</strong> to your wallet via <strong>$mode</strong>.</p>
                <p style='font-size: 18px;'>Your OTP Code (Valid for 30s):</p>
                <h1 style='letter-spacing: 5px; color: #333; background: #fff; display: inline-block; padding: 10px 20px; border: 1px dashed #333;'>$otp</h1>
            </div>
        ";
        $mail->AltBody = "Your QuickCart OTP is: $otp. Amount: $amount";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// =================================================================================
// AUTO-FIX: CREATE MISSING TABLE
// =================================================================================
$check_table = mysqli_query($con, "SHOW TABLES LIKE 'customer_wallet_transactions'");
if(mysqli_num_rows($check_table) == 0) {
    $create_table_query = "CREATE TABLE `customer_wallet_transactions` (
      `transaction_id` varchar(100) NOT NULL,
      `customer_id` int(11) NOT NULL,
      `order_id` int(11) DEFAULT NULL,
      `amount` decimal(10,2) NOT NULL,
      `type` varchar(50) NOT NULL, 
      `payment_method` varchar(50) NOT NULL,
      `payment_details` varchar(255) DEFAULT NULL,
      `status` varchar(50) NOT NULL, 
      `otp_code` varchar(10) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`transaction_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    if(!mysqli_query($con, $create_table_query)) {
        die("Critical Error: Could not create database table.");
    }
}

// 1. Fetch Current Customer Email
$query_cust = "SELECT email FROM customer WHERE customerID = '$cust_id'";
$run_cust = mysqli_query($con, $query_cust);
$row_cust = mysqli_fetch_assoc($run_cust);
$customer_email = $row_cust['email'];

// 2. Fetch Wallet Balance
$query_wallet = "SELECT balance FROM wallet WHERE customerID = '$cust_id'";
$run_wallet = mysqli_query($con, $query_wallet);
$row_wallet = mysqli_fetch_assoc($run_wallet);
$balance = $row_wallet['balance'];

// --- HELPER: Transaction ID Generator ---
function generate_transaction_id($prefix, $customer_id) {
    return $prefix . "-" . date('ymd') . "-C" . $customer_id . "-" . rand(1000, 9999);
}

// --- STATE MANAGEMENT ---
$topup_step = $_SESSION['topup_step'] ?? 'details'; 
$error_message = '';
$success_message = '';

// --- CANCEL / RESET ---
if (isset($_POST['cancel_topup'])) {
    unset($_SESSION['topup_step'], $_SESSION['topup_otp'], $_SESSION['topup_data'], $_SESSION['topup_time']);
    echo "<script>window.location.href = 'profile_page.php?top_up';</script>";
    exit;
}

// =================================================================================
// STEP 1: VALIDATE INPUTS & SEND OTP
// =================================================================================
if (isset($_POST['send_otp']) && $topup_step == 'details') {
    $amount = $_POST['amount'];
    $mode = $_POST['payment_mode'];
    $validation_passed = true;
    $details_string = "";

    // --- A. VALIDATION LOGIC ---
    if ($amount <= 0) {
        $error_message = "Amount must be greater than 0.";
        $validation_passed = false;
    } else {
        if (in_array($mode, ['bKash', 'Rocket', 'Nagad', 'Upay'])) {
            $phone = $_POST['mb_phone'];
            if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
                $error_message = "$mode number must be a valid 11-digit BD mobile number.";
                $validation_passed = false;
            }
            $details_string = "$mode: $phone";
        } 
        
        // --- CARD VALIDATION WITH EXPIRY CHECK ---
        elseif ($mode == 'Card') {
            $card_num = str_replace(' ', '', $_POST['card_number']);
            $card_cvv = $_POST['card_cvv'];
            $card_exp = $_POST['card_expiry']; // Format: MM/YY
            
            // 1. Check Card Number & CVV Length
            if (!preg_match('/^[0-9]{16}$/', $card_num)) {
                $error_message = "Card number must be exactly 16 digits.";
                $validation_passed = false;
            } elseif (!preg_match('/^[0-9]{3}$/', $card_cvv)) {
                $error_message = "CVV must be 3 digits.";
                $validation_passed = false;
            } 
            
            // 2. Check Expiry Date Format (MM/YY)
            elseif (!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $card_exp)) {
                $error_message = "Invalid expiry date format. Use MM/YY (e.g., 12/25).";
                $validation_passed = false;
            } 
            
            // 3. Check if Card is Expired
            else {
                // Split input into Month and Year
                $exp_parts = explode('/', $card_exp);
                $exp_month = intval($exp_parts[0]);
                $exp_year_short = intval($exp_parts[1]);
                $exp_year_full = intval("20" . $exp_year_short); // Convert 25 to 2025

                // Get Current Date
                $current_month = intval(date('n'));
                $current_year = intval(date('Y'));

                // Compare Dates
                if ($exp_year_full < $current_year || ($exp_year_full == $current_year && $exp_month < $current_month)) {
                    $error_message = "Card has expired. Please use a valid card.";
                    $validation_passed = false;
                } else {
                    // All good
                    $masked_card = "XXXX-XXXX-XXXX-" . substr($card_num, -4);
                    $details_string = "Card: $masked_card ($card_exp)";
                }
            }
        } 
        // --- END CARD VALIDATION ---

        elseif ($mode == 'Bank') {
            $acc_no = $_POST['bank_acc'];
            if (empty($acc_no)) {
                $error_message = "Account number is required.";
                $validation_passed = false;
            }
            $details_string = "Bank: " . $_POST['bank_name'] . " ($acc_no)";
        }
    }

    // --- B. SEND EMAIL ---
    if ($validation_passed) {
        $otp = rand(100000, 999999);
        
        if(sendTopupOTP($customer_email, $amount, $mode, $otp)) {
            $_SESSION['topup_otp'] = $otp;
            $_SESSION['topup_time'] = time(); // --- START TIMER ---
            $_SESSION['topup_data'] = [
                'amount' => $amount,
                'mode' => $mode,
                'details' => $details_string,
                'tx_id' => generate_transaction_id("TU", $cust_id)
            ];
            $_SESSION['topup_step'] = 'verify_otp';
            $topup_step = 'verify_otp';
        } else {
            $error_message = "Failed to send email. Please check internet/SMTP.";
        }
    }
}

// =================================================================================
// STEP 1.5: RESEND OTP
// =================================================================================
if (isset($_POST['resend_otp'])) {
    if(isset($_SESSION['topup_data'])) {
        $otp = rand(100000, 999999);
        $amount = $_SESSION['topup_data']['amount'];
        $mode = $_SESSION['topup_data']['mode'];

        if(sendTopupOTP($customer_email, $amount, $mode, $otp)) {
            $_SESSION['topup_otp'] = $otp;
            $_SESSION['topup_time'] = time(); 
            $success_message = "New OTP Sent!";
            $topup_step = 'verify_otp';
        } else {
            $error_message = "Failed to resend OTP.";
        }
    } else {
        $error_message = "Session expired. Please restart.";
        $topup_step = 'details';
    }
}

// =================================================================================
// STEP 2: VERIFY OTP (WITH TIMER CHECK)
// =================================================================================
if (isset($_POST['verify_otp_btn']) && $topup_step == 'verify_otp') {
    $time_diff = time() - $_SESSION['topup_time'];
    if ($time_diff > 30) {
        $error_message = "OTP Expired! Please click 'Resend OTP'.";
    } else {
        $user_input_otp = $_POST['otp_input'];
        if ($user_input_otp == $_SESSION['topup_otp']) {
            $_SESSION['topup_step'] = 'confirm_pin';
            $topup_step = 'confirm_pin';
            $success_message = "OTP Verified Successfully!";
        } else {
            $error_message = "Invalid OTP. Please check your email.";
        }
    }
}

// =================================================================================
// STEP 3: FINAL CONFIRMATION & DATABASE UPDATE
// =================================================================================
if (isset($_POST['confirm_final']) && $topup_step == 'confirm_pin') {
    $password_input = $_POST['account_pass'];

    if (password_verify($password_input, $pass)) {
        
        $amount = $_SESSION['topup_data']['amount'];
        $mode = $_SESSION['topup_data']['mode'];
        $details = $_SESSION['topup_data']['details'];
        $tx_id = $_SESSION['topup_data']['tx_id'];

        mysqli_begin_transaction($con);
        try {
            $new_balance = $balance + $amount;
            $update_query = "UPDATE wallet SET balance = '$new_balance' WHERE customerID = '$cust_id'";
            mysqli_query($con, $update_query);

            $log_query = "INSERT INTO customer_wallet_transactions 
                          (transaction_id, customer_id, amount, type, payment_method, payment_details, status) 
                          VALUES ('$tx_id', '$cust_id', '$amount', 'top-up', '$mode', '$details', 'completed')";
            
            if(!mysqli_query($con, $log_query)) {
                throw new Exception(mysqli_error($con));
            }

            mysqli_commit($con);

            unset($_SESSION['topup_step'], $_SESSION['topup_otp'], $_SESSION['topup_data'], $_SESSION['topup_time']);
            echo "<script>alert('Top-Up Successful! ৳$amount added.'); window.location.href='profile_page.php?top_up';</script>";

        } catch (Exception $e) {
            mysqli_rollback($con);
            $error_message = "Database Error: " . $e->getMessage();
        }
    } else {
        $error_message = "Incorrect Password. Transaction Cancelled.";
    }
}
?>

<!-- HTML UI -->
<div class="container mt-4">
    <h2 class="text-center text-info">Add Money to Wallet</h2>
    <h4 class="text-center text-secondary mb-4">Current Balance: ৳<?php echo number_format($balance, 2); ?></h4>

    <?php if ($error_message): ?>
        <div class="alert alert-danger w-75 m-auto text-center mb-3 fw-bold"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success w-75 m-auto text-center mb-3 fw-bold"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <!-- STEP 1: DETAILS FORM -->
    <?php if ($topup_step == 'details'): ?>
    <div class="card w-75 m-auto shadow-sm">
        <div class="card-header bg-info text-white fw-bold">Step 1: Payment Details</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Amount (৳)</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter amount (e.g. 500)" required min="10">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Select Payment Method</label>
                    <select name="payment_mode" id="pmode" class="form-select" onchange="toggleInputs()" required>
                        <option value="">-- Select --</option>
                        <option value="bKash">bKash</option>
                        <option value="Rocket">Rocket</option>
                        <option value="Nagad">Nagad</option>
                        <option value="Card">Visa / MasterCard</option>
                        <option value="Bank">Bank Transfer</option>
                    </select>
                </div>

                <div id="field_mobile" class="d-none bg-light p-3 rounded mb-3 border">
                    <label id="lbl_mobile" class="fw-bold text-success">Mobile Number</label>
                    <input type="text" name="mb_phone" id="in_mobile" class="form-control" placeholder="017xxxxxxxx" maxlength="11">
                </div>

                <div id="field_card" class="d-none bg-light p-3 rounded mb-3 border">
                    <div class="mb-2">
                        <label class="fw-bold">Card Number</label>
                        <input type="text" name="card_number" id="in_card" class="form-control" placeholder="16 Digits" maxlength="16">
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Expiry (MM/YY)</label>
                            <input type="text" name="card_expiry" id="in_exp" class="form-control" placeholder="12/25">
                        </div>
                        <div class="col">
                            <label>CVV</label>
                            <input type="password" name="card_cvv" id="in_cvv" class="form-control" placeholder="3 Digits" maxlength="3">
                        </div>
                    </div>
                </div>

                <div id="field_bank" class="d-none bg-light p-3 rounded mb-3 border">
                    <div class="mb-2">
                        <label>Bank Name</label>
                        <input type="text" name="bank_name" id="in_bname" class="form-control" placeholder="e.g. City Bank">
                    </div>
                    <label>Account Number</label>
                    <input type="text" name="bank_acc" id="in_bacc" class="form-control">
                </div>

                <button type="submit" name="send_otp" class="btn btn-info text-white w-100 fw-bold">Send OTP to Email</button>
            </form>
        </div>
    </div>

    <!-- STEP 2: OTP VERIFICATION -->
    <?php elseif ($topup_step == 'verify_otp'): ?>
    <?php 
        $time_passed = time() - $_SESSION['topup_time'];
        $time_left = 30 - $time_passed;
        if($time_left < 0) $time_left = 0;
    ?>
    <div class="card w-50 m-auto shadow-sm">
        <div class="card-header bg-warning fw-bold">Step 2: Verify Email</div>
        <div class="card-body text-center">
            <p>We sent a 6-digit code to:<br><strong><?php echo $customer_email; ?></strong></p>
            
            <div class="mb-3">
                <span class="text-muted">Time Remaining:</span> 
                <span id="timer" class="fw-bold text-danger fs-4"><?php echo $time_left; ?></span>s
            </div>

            <form method="post">
                <div class="mb-3">
                    <input type="text" name="otp_input" class="form-control text-center fs-3 letter-spacing-2" placeholder="XXXXXX" maxlength="6">
                </div>
                
                <button type="submit" name="verify_otp_btn" id="btn_verify" class="btn btn-warning w-100 fw-bold"
                    <?php if($time_left <= 0) echo 'style="display:none;"'; ?>>
                    Verify Code
                </button>
            </form>

            <form method="post">
                <button type="submit" name="resend_otp" id="btn_resend" class="btn btn-secondary w-100 fw-bold mt-2"
                    <?php if($time_left > 0) echo 'style="display:none;"'; ?>>
                    Resend OTP
                </button>
            </form>

            <form method="post">
                 <button type="submit" name="cancel_topup" class="btn btn-link text-danger mt-2">Cancel Transaction</button>
            </form>
        </div>
    </div>
    
    <script>
        let timeLeft = <?php echo $time_left; ?>;
        const timerElem = document.getElementById('timer');
        const verifyBtn = document.getElementById('btn_verify');
        const resendBtn = document.getElementById('btn_resend');

        if (timeLeft > 0) {
            const countdown = setInterval(() => {
                timeLeft--;
                timerElem.innerText = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    timerElem.innerText = "0 (Expired)";
                    verifyBtn.style.display = 'none';
                    resendBtn.style.display = 'block';
                }
            }, 1000);
        } else {
            timerElem.innerText = "0 (Expired)";
            verifyBtn.style.display = 'none';
            resendBtn.style.display = 'block';
        }
    </script>

    <!-- STEP 3: FINAL PASSWORD CONFIRMATION -->
    <?php elseif ($topup_step == 'confirm_pin'): ?>
    <div class="card w-50 m-auto shadow-sm">
        <div class="card-header bg-success text-white fw-bold">Step 3: Final Confirmation</div>
        <div class="card-body text-center">
            <h4 class="text-success mb-3">OTP Verified!</h4>
            <p>You are about to add <strong>৳<?php echo $_SESSION['topup_data']['amount']; ?></strong> via <?php echo $_SESSION['topup_data']['mode']; ?>.</p>
            
            <form method="post">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Enter Account Password to Confirm:</label>
                    <input type="password" name="account_pass" class="form-control" placeholder="Your Password" required>
                </div>
                <button type="submit" name="confirm_final" class="btn btn-success w-100 fw-bold">Confirm & Add Money</button>
                <button type="submit" name="cancel_topup" class="btn btn-link text-danger mt-2">Cancel Transaction</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleInputs() {
    document.getElementById('field_mobile').classList.add('d-none');
    document.getElementById('field_card').classList.add('d-none');
    document.getElementById('field_bank').classList.add('d-none');

    document.getElementById('in_mobile').required = false;
    document.getElementById('in_card').required = false;
    document.getElementById('in_exp').required = false;
    document.getElementById('in_cvv').required = false;
    document.getElementById('in_bname').required = false;
    document.getElementById('in_bacc').required = false;

    var mode = document.getElementById('pmode').value;

    if (['bKash', 'Rocket', 'Nagad', 'Upay'].includes(mode)) {
        document.getElementById('field_mobile').classList.remove('d-none');
        document.getElementById('in_mobile').required = true;
    } else if (mode === 'Card') {
        document.getElementById('field_card').classList.remove('d-none');
        document.getElementById('in_card').required = true;
        document.getElementById('in_exp').required = true;
        document.getElementById('in_cvv').required = true;
    } else if (mode === 'Bank') {
        document.getElementById('field_bank').classList.remove('d-none');
        document.getElementById('in_bname').required = true;
        document.getElementById('in_bacc').required = true;
    }
}
</script>