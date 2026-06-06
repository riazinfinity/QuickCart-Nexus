<?php
// --- IMPORT PHPMAILER MANUALLY ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

// --- SESSION & CONNECTION ---
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// =================================================================================
// HELPER FUNCTION: SEND OTP EMAIL
// =================================================================================
function sendWithdrawalOTP($agent_email, $amount, $method, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'riazinfinity0019@gmail.com'; // Your Email
        $mail->Password   = 'kfen akbe yotf guof';        // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('riazinfinity0019@gmail.com', 'QuickCart Accounts');
        $mail->addAddress($agent_email);

        $mail->isHTML(true);
        $mail->Subject = 'Withdrawal OTP - QuickCart Agent';
        $mail->Body    = "
            <div style='padding: 20px; border: 1px solid #ddd; background: #fff3cd;'>
                <h2 style='color: #856404;'>Confirm Withdrawal</h2>
                <p>You requested to withdraw <strong>৳$amount</strong> via <strong>$method</strong>.</p>
                <p>OTP Code (Valid for 30 seconds):</p>
                <h1 style='letter-spacing: 5px; background: #fff; padding: 10px; display: inline-block;'>$otp</h1>
            </div>
        ";
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// =================================================================================
// AUTO-FIX: CREATE AGENT TRANSACTION TABLE
// =================================================================================
$check_table = mysqli_query($con, "SHOW TABLES LIKE 'agent_wallet_transactions'");
if(mysqli_num_rows($check_table) == 0) {
    $create_table = "CREATE TABLE `agent_wallet_transactions` (
      `agent_tx_id` varchar(100) NOT NULL,
      `agent_id` int(11) NOT NULL,
      `order_id` int(11) DEFAULT NULL,
      `amount` decimal(10,2) NOT NULL,
      `type` varchar(50) NOT NULL,
      `method` varchar(50) NOT NULL,
      `details` varchar(255) DEFAULT NULL,
      `status` varchar(50) NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`agent_tx_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    mysqli_query($con, $create_table);
}

// 1. Fetch Agent Email
$query_agent = "SELECT email FROM deliveryagent WHERE agentID = '$agent_id'"; 
$run_agent = mysqli_query($con, $query_agent);
$row_agent = mysqli_fetch_assoc($run_agent);
if ($row_agent) {
    $agent_email = $row_agent['email'];
} else {
    die("Error: Agent ID not found. Please re-login.");
}

// 2. Fetch Wallet Balance
$query_wallet = "SELECT earning_balance, earning_paid, earning_total FROM delivery_agent_wallet WHERE agentID = '$agent_id'";
$run_wallet = mysqli_query($con, $query_wallet);
$row_wallet = mysqli_fetch_assoc($run_wallet);

$current_balance = $row_wallet['earning_balance'];
$total_withdrawn = $row_wallet['earning_paid'];

// --- HELPER: Transaction ID ---
function generate_agent_tx_id($agent_id) {
    return "WDR-" . date('ymd') . "-AG" . $agent_id . "-" . rand(1000, 9999);
}

// --- STATE MANAGEMENT ---
$wdr_step = $_SESSION['wdr_step'] ?? 'details'; 
$error_message = '';
$success_message = '';

// --- RESET ---
if (isset($_POST['cancel_wdr'])) {
    unset($_SESSION['wdr_step'], $_SESSION['wdr_otp'], $_SESSION['wdr_data'], $_SESSION['wdr_time']);
    echo "<script>window.location.href = 'profile_page.php?top_up';</script>";
    exit;
}

// =================================================================================
// STEP 1: SEND OTP
// =================================================================================
if (isset($_POST['send_otp']) && $wdr_step == 'details') {
    $amount = $_POST['amount'];
    $method = $_POST['withdraw_method'];
    $valid = true;
    $details_str = "";

    // Validation
    if ($amount <= 0 || $amount > $current_balance) {
        $error_message = "Invalid amount or insufficient balance.";
        $valid = false;
    } else {
        if (in_array($method, ['bKash', 'Rocket', 'Nagad', 'Upay'])) {
            $phone = $_POST['mb_phone'];
            if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
                $error_message = "Invalid 11-digit number.";
                $valid = false;
            }
            $details_str = "$method: $phone";
        } elseif ($method == 'Bank') {
            if (empty($_POST['bank_acc'])) { $valid = false; }
            $details_str = "Bank: " . $_POST['bank_name'] . " (" . $_POST['bank_acc'] . ")";
        }
    }

    if ($valid) {
        $otp = rand(100000, 999999);
        if (sendWithdrawalOTP($agent_email, $amount, $method, $otp)) {
            $_SESSION['wdr_otp'] = $otp;
            $_SESSION['wdr_time'] = time();
            $_SESSION['wdr_data'] = [
                'amount' => $amount, 'method' => $method, 'details' => $details_str, 
                'tx_id' => generate_agent_tx_id($agent_id)
            ];
            $_SESSION['wdr_step'] = 'verify_otp';
            $wdr_step = 'verify_otp';
        } else {
            $error_message = "Email sending failed.";
        }
    }
}

// =================================================================================
// RESEND LOGIC
// =================================================================================
if (isset($_POST['resend_otp'])) {
    if (isset($_SESSION['wdr_data'])) {
        $otp = rand(100000, 999999);
        $amount = $_SESSION['wdr_data']['amount'];
        $method = $_SESSION['wdr_data']['method'];
        
        if (sendWithdrawalOTP($agent_email, $amount, $method, $otp)) {
            $_SESSION['wdr_otp'] = $otp;
            $_SESSION['wdr_time'] = time(); 
            $success_message = "New OTP sent!";
            $wdr_step = 'verify_otp'; 
        } else {
            $error_message = "Failed to resend OTP.";
        }
    } else {
        $wdr_step = 'details';
        $error_message = "Session expired.";
    }
}

// =================================================================================
// VERIFY OTP
// =================================================================================
if (isset($_POST['verify_otp']) && $wdr_step == 'verify_otp') {
    if ((time() - $_SESSION['wdr_time']) > 30) {
        $error_message = "OTP Expired! Please click 'Resend OTP'.";
    } else {
        if ($_POST['otp_input'] == $_SESSION['wdr_otp']) {
            $_SESSION['wdr_step'] = 'confirm_pin';
            $wdr_step = 'confirm_pin';
        } else {
            $error_message = "Invalid OTP.";
        }
    }
}

// =================================================================================
// CONFIRM
// =================================================================================
if (isset($_POST['confirm_wdr']) && $wdr_step == 'confirm_pin') {
    if (password_verify($_POST['agent_pass'], $pass)) {
        $amount = $_SESSION['wdr_data']['amount'];
        $method = $_SESSION['wdr_data']['method'];
        $details = $_SESSION['wdr_data']['details'];
        $tx_id = $_SESSION['wdr_data']['tx_id'];

        mysqli_begin_transaction($con);
        try {
            $new_bal = $current_balance - $amount;
            $new_paid = $total_withdrawn + $amount;
            
            mysqli_query($con, "UPDATE delivery_agent_wallet SET earning_balance = '$new_bal', earning_paid = '$new_paid' WHERE agentID = '$agent_id'");
            
            $sql = "INSERT INTO agent_wallet_transactions (agent_tx_id, agent_id, amount, type, method, details, status) VALUES ('$tx_id', '$agent_id', '$amount', 'withdrawal', '$method', '$details', 'completed')";
            if(!mysqli_query($con, $sql)) { throw new Exception(mysqli_error($con)); }

            mysqli_commit($con);
            unset($_SESSION['wdr_step'], $_SESSION['wdr_otp'], $_SESSION['wdr_data'], $_SESSION['wdr_time']);
            echo "<script>alert('Withdrawal Successful!'); window.location.href='profile_page.php?wallet_history';</script>";

        } catch (Exception $e) {
            mysqli_rollback($con);
            $error_message = "DB Error: " . $e->getMessage();
        }
    } else {
        $error_message = "Incorrect Password.";
    }
}
?>

<!-- HTML UI -->
<div class="container mt-4">
    <h2 class="text-center text-danger">Withdraw Earnings</h2>
    
    <!-- Balance Display -->
    <h4 class="text-center mb-4">
        Available Balance: <span class="text-success fw-bold">৳<?php echo number_format($current_balance, 2); ?></span>
    </h4>

    <?php if ($error_message): ?>
        <div class="alert alert-danger w-75 m-auto text-center mb-3 fw-bold"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success w-75 m-auto text-center mb-3 fw-bold"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <!-- STEP 1: DETAILS -->
    <?php if ($wdr_step == 'details'): ?>
    <div class="card w-75 m-auto shadow-sm">
        <div class="card-body">
            <?php if ($current_balance <= 0): ?>
                <div class="alert alert-warning text-center">You have no earnings to withdraw.</div>
            <?php else: ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount to Withdraw</label>
                        <!-- ADDED: MAX Placeholder and Help Text -->
                        <div class="input-group">
                            <span class="input-group-text">৳</span>
                            <input type="number" name="amount" class="form-control" 
                                   placeholder="Max: <?php echo $current_balance; ?>" 
                                   max="<?php echo $current_balance; ?>" min="10" required>
                        </div>
                        <div class="form-text text-muted">
                            You can withdraw up to ৳<?php echo number_format($current_balance, 2); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Withdrawal Method</label>
                        <select name="withdraw_method" id="wmode" class="form-select" onchange="toggleInputs()" required>
                            <option value="">-- Select Method --</option>
                            <option value="bKash">bKash (Personal)</option>
                            <option value="Rocket">Rocket (Personal)</option>
                            <option value="Nagad">Nagad (Personal)</option>
                            <option value="Bank">Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Dynamic Fields -->
                    <div id="ag_mobile" class="d-none bg-light p-3 mb-3 border rounded">
                        <label id="lbl_mob" class="fw-bold">Mobile Number</label>
                        <input type="text" name="mb_phone" id="in_mob" class="form-control" placeholder="01XXXXXXXXX" maxlength="11">
                    </div>
                    <div id="ag_bank" class="d-none bg-light p-3 mb-3 border rounded">
                        <label class="fw-bold">Bank Name</label>
                        <input type="text" name="bank_name" id="in_bn" class="form-control mb-2" placeholder="e.g. City Bank">
                        <label class="fw-bold">Account Number</label>
                        <input type="text" name="bank_acc" id="in_ba" class="form-control" placeholder="Account No.">
                    </div>

                    <button type="submit" name="send_otp" class="btn btn-danger w-100 fw-bold">Request OTP</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- STEP 2: VERIFY OTP -->
    <?php elseif ($wdr_step == 'verify_otp'): ?>
    <?php 
        $time_passed = time() - $_SESSION['wdr_time'];
        $time_left = 30 - $time_passed;
        if($time_left < 0) $time_left = 0;
    ?>
    <div class="card w-50 m-auto shadow-sm text-center">
        <div class="card-header bg-warning fw-bold">Verify Withdrawal</div>
        <div class="card-body">
            <p>Code sent to: <strong><?php echo $agent_email; ?></strong></p>
            
            <div class="mb-3">
                <span class="text-muted">Time Remaining:</span> 
                <span id="timer" class="fw-bold text-danger fs-4"><?php echo $time_left; ?></span>s
            </div>

            <form method="post">
                <input type="text" name="otp_input" class="form-control text-center fs-3 mb-3" placeholder="XXXXXX" maxlength="6">
                <button type="submit" name="verify_otp" id="btn_verify" class="btn btn-warning w-100 fw-bold" 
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

            <form method="post" class="mt-2">
                 <button type="submit" name="cancel_wdr" class="btn btn-link text-danger">Cancel</button>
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

    <!-- STEP 3: PIN -->
    <?php elseif ($wdr_step == 'confirm_pin'): ?>
    <div class="card w-50 m-auto shadow-sm text-center">
        <div class="card-header bg-danger text-white fw-bold">Final Confirmation</div>
        <div class="card-body">
            <h4 class="text-success mb-3">OTP Verified!</h4>
            <p>Withdraw <strong>৳<?php echo $_SESSION['wdr_data']['amount']; ?></strong> to <?php echo $_SESSION['wdr_data']['method']; ?>?</p>
            <form method="post">
                <input type="password" name="agent_pass" class="form-control text-center mb-3" placeholder="Enter Login Password" required>
                <button type="submit" name="confirm_wdr" class="btn btn-danger w-100 fw-bold">Confirm Withdrawal</button>
                <button type="submit" name="cancel_wdr" class="btn btn-link text-secondary">Cancel</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleInputs() {
    document.getElementById('ag_mobile').classList.add('d-none');
    document.getElementById('ag_bank').classList.add('d-none');
    document.getElementById('in_mob').required = false;
    document.getElementById('in_bn').required = false;
    document.getElementById('in_ba').required = false;

    let val = document.getElementById('wmode').value;
    if(['bKash','Rocket','Nagad'].includes(val)) {
        document.getElementById('ag_mobile').classList.remove('d-none');
        document.getElementById('lbl_mob').innerText = val + " Number";
        document.getElementById('in_mob').required = true;
    } else if (val === 'Bank') {
        document.getElementById('ag_bank').classList.remove('d-none');
        document.getElementById('in_bn').required = true;
        document.getElementById('in_ba').required = true;
    }
}
</script>