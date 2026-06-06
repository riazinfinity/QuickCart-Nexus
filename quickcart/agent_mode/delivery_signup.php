<?php
// Start a session to handle potential messages, errors, and form data.
session_start();
include ('../includes/connect.php');

// Get errors and form data from session, then clear them.
$errors = $_SESSION['errors'] ?? [];
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['form_data']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Registration</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">New Delivery Agent Registration</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-outline mb-4">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" id="first_name"
                            class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your First Name" autocomplete="off" required="required" name="first_name"
                            pattern="[A-Za-z\s.-]+"
                            title="First name can only contain letters, spaces, dots (.), and hyphens (-)."
                            value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" />
                        <?php if (isset($errors['first_name'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['first_name']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-outline mb-4">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" id="last_name"
                            class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your Last Name" autocomplete="off" name="last_name"
                            pattern="[A-Za-z\s.-]+"
                            title="Last name can only contain letters, spaces, dots (.), and hyphens (-)."
                            value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" />
                        <?php if (isset($errors['last_name'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['last_name']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-outline mb-4">
                        <label for="phone_no" class="form-label">Phone Number</label>
                        <input type="tel" id="phone_no"
                            class="form-control <?php echo isset($errors['phone_no']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your 11-digit Phone Number" autocomplete="off" required="required" name="phone_no"
                            pattern="[0-9]{11}" maxlength="11" title="Phone number must be exactly 11 digits."
                            value="<?php echo htmlspecialchars($form_data['phone_no'] ?? ''); ?>" />
                        <?php if (isset($errors['phone_no'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['phone_no']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-outline mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email"
                            class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your Email ID" autocomplete="off" required="required" name="email"
                            value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" />
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['email']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-outline mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter Password"
                            autocomplete="off" required="required" name="password" />
                    </div>
                    <div class="form-outline mb-4">
                        <label for="conf_agent_password" class="form-label">Confirm Password</label>
                        <input type="password" id="conf_agent_password"
                            class="form-control <?php echo isset($errors['conf_password']) ? 'is-invalid' : ''; ?>"
                            placeholder="Confirm Password" autocomplete="off" required="required" name="conf_agent_password" />
                        <?php if (isset($errors['conf_password'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['conf_password']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- DATE OF BIRTH FIELD (UPDATED) -->
                    <div class="form-outline mb-4">
                        <label for="dob" class="form-label">Date of Birth</label>
                        
                        <?php 
                            // Calculate max allowed date (Today minus 18 years)
                            $max_dob = date('Y-m-d', strtotime('-18 years'));
                        ?>
                        
                        <input type="date" id="dob"
                            class="form-control <?php echo isset($errors['dob']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your Date of Birth (MM-DD-YYYY)" autocomplete="off" required="required"
                            name="dob" 
                            max="<?php echo $max_dob; ?>" 
                            value="<?php echo htmlspecialchars($form_data['dob'] ?? ''); ?>" />
                            
                        <small class="text-muted">You must be at least 18 years old to register.</small>
                        
                        <?php if (isset($errors['dob'])): ?>
                            <div class="invalid-feedback d-block">
                                <?php echo htmlspecialchars($errors['dob']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Register" class="btn btn-info py-2 px-3 border-0" name="delivery_signup">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account? <a href="delivery_login.php"
                                class="text-danger"> Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<!-- php code -->
<?php
if (isset ($_POST['delivery_signup'])) {
    
    // --- 1. DATA COLLECTION ---
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_no = $_POST['phone_no'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $conf_password = $_POST['conf_agent_password'];
    $dob = $_POST['dob'];

    // --- 2. SERVER-SIDE VALIDATION ---
    $errors = [];

    // Names
    if (!preg_match("/^[A-Za-z\s.-]+$/", $first_name)) {
        $errors['first_name'] = "First Name can only contain letters, spaces, dots (.), and hyphens (-).";
    }
    if (!empty($last_name) && !preg_match("/^[A-Za-z\s.-]+$/", $last_name)) {
        $errors['last_name'] = "Last Name can only contain letters, spaces, dots (.), and hyphens (-).";
    }

    // Phone
    if (!preg_match("/^[0-9]{11}$/", $phone_no)) {
        $errors['phone_no'] = "Phone number must be exactly 11 digits.";
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password
    if ($password !== $conf_password) {
        $errors['conf_password'] = "Passwords do not match. Please try again.";
    }

    // --- DOB & AGE CHECK (UPDATED LOGIC) ---
    $age = 0; 
    if (empty($dob)) {
        $errors['dob'] = "Please enter your Date of Birth.";
    } else {
        try {
            $dob_date = new DateTime($dob);
            $today = new DateTime('today');

            // 1. Check for Future Date
            if ($dob_date > $today) {
                $errors['dob'] = "Date of Birth cannot be in the future.";
            } else {
                // 2. Check Age (Must be >= 18)
                $age = $today->diff($dob_date)->y;
                if ($age < 18) {
                    $errors['dob'] = "You must be at least 18 years old to register. (Current Age: $age)";
                }
            }
        } catch (Exception $e) {
            $errors['dob'] = "Invalid Date format.";
        }
    }

    // --- 3. CHECK FOR EXISTING USER ---
    if (empty($errors['email'])) {
        $check_email = "SELECT * FROM deliveryAgent WHERE email='$email';";
        $res_email = mysqli_query($con, $check_email);
        if (mysqli_num_rows($res_email) > 0) {
            $errors['email'] = "This email address is already registered. Please login.";
        }
    }
    if (empty($errors['phone_no'])) {
        $check_phone = "SELECT * FROM deliveryAgent WHERE phone_no='$phone_no';";
        $res_phone = mysqli_query($con, $check_phone);
        if (mysqli_num_rows($res_phone) > 0) {
            $errors['phone_no'] = "This phone number is already registered. Please login.";
        }
    }

    // --- 4. PROCESS REGISTRATION OR SHOW ERRORS ---
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        echo "<script>window.location.href = 'delivery_signup.php';</script>";
        exit(); // Stop script execution
    } else {
        // --- 5. SECURE & INSERT DATA ---
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Recalculate age just to be safe for DB insertion
        $dob_dt = new DateTime($dob);
        $now = new DateTime();
        $final_age = $now->diff($dob_dt)->y;

        // Insert agent data
        $insert_query = "INSERT INTO deliveryAgent (first_name, last_name, availabilityStatus, phone_no, email, password, dob, age) 
                         VALUES ('$first_name','$last_name', DEFAULT, '$phone_no','$email','$hashed_password', '$dob', '$final_age');";
        $sql_execute = mysqli_query($con, $insert_query);

        if ($sql_execute) {
            // --- 6. CREATE WALLET ---
            $new_agent_id = mysqli_insert_id($con);
            
            $upi_id = 'agent' . $new_agent_id . '@upi';
            $current_date = date("d-m-Y");
            // Old text history format kept for backward compatibility if needed, 
            // but new system uses 'agent_wallet_transactions' table mainly.
            $trans = "$current_date^ You Created QuickCart Wallet Account!^ 0^ 0^ 0";

            $insert_wallet = "INSERT INTO delivery_agent_wallet (agentID, earning_balance, earning_paid, earning_total, Transaction_history, upiID) VALUES
                            ('$new_agent_id', DEFAULT, DEFAULT, DEFAULT, '$trans', '$upi_id');";
            $sql_wallet = mysqli_query($con, $insert_wallet);

            if ($sql_wallet) {
                echo "<script>alert('You are registered successfully. Kindly login into your account.'); window.location.href = 'delivery_login.php';</script>";
            } else {
                die (mysqli_error($con));
            }
        } else {
            die (mysqli_error($con));
        }
    }
}
?>