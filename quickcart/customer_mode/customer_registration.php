<?php
// Start session
session_start();
include ('../includes/connect.php');
// Removed 'age_trigger.php' if it conflicts or is redundant. 
// We will calculate age directly here for validation.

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
    <title>Customer Registration</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">New Customer Registration</h2>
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
                        <label for="address_street" class="form-label">Street Address</label>
                        <input type="text" id="address_street" class="form-control"
                            placeholder="Enter your Street Address" autocomplete="off" required="required"
                            name="address_street"
                            value="<?php echo htmlspecialchars($form_data['address_street'] ?? ''); ?>" />
                    </div>

                    <div class="form-outline mb-4">
                        <label for="address_city" class="form-label">City</label>
                        <input type="text" id="address_city" class="form-control" placeholder="Enter your City"
                            autocomplete="off" required="required" name="address_city"
                            value="<?php echo htmlspecialchars($form_data['address_city'] ?? ''); ?>" />
                    </div>

                    <div class="form-outline mb-4">
                        <label for="address_state" class="form-label">State</label>
                        <input type="text" id="address_state" class="form-control" placeholder="Enter your State"
                            autocomplete="off" required="required" name="address_state"
                            value="<?php echo htmlspecialchars($form_data['address_state'] ?? ''); ?>" />
                    </div>

                    <div class="form-outline mb-4">
                        <label for="zipcode" class="form-label">Zipcode</label>
                        <input type="text" id="zipcode"
                            class="form-control <?php echo isset($errors['zipcode']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your Zipcode" autocomplete="off" required="required" name="zipcode"
                            pattern="[0-9]+" title="Zipcode must contain only numbers."
                            value="<?php echo htmlspecialchars($form_data['zipcode'] ?? ''); ?>" />
                        <?php if (isset($errors['zipcode'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['zipcode']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-outline mb-4">
                        <label for="phone_no" class="form-label">Phone Number</label>
                        <!-- Ensure type is text or tel to prevent number parsing issues with leading zero -->
                        <input type="text" id="phone_no"
                            class="form-control <?php echo isset($errors['phone_no']) ? 'is-invalid' : ''; ?>"
                            placeholder="01xxxxxxxxx" autocomplete="off" required="required" name="phone_no"
                            pattern="01[0-9]{9}" maxlength="11" title="Phone number must start with 01 and be 11 digits."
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
                        <label for="conf_customer_password" class="form-label">Confirm Password</label>
                        <input type="password" id="conf_customer_password"
                            class="form-control <?php echo isset($errors['conf_password']) ? 'is-invalid' : ''; ?>"
                            placeholder="Confirm Password" autocomplete="off" required="required"
                            name="conf_customer_password" />
                        <?php if (isset($errors['conf_password'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['conf_password']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-outline mb-4">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <!-- Max date set to 18 years ago from today to prevent underage selection -->
                        <?php $max_date = date('Y-m-d', strtotime('-18 years')); ?>
                        <input type="date" id="dob"
                            class="form-control <?php echo isset($errors['dob']) ? 'is-invalid' : ''; ?>"
                            required="required" name="dob" max="<?php echo $max_date; ?>"
                            value="<?php echo htmlspecialchars($form_data['dob'] ?? ''); ?>" />
                        <small class="text-muted">You must be at least 18 years old.</small>
                        
                        <?php if (isset($errors['dob'])): ?>
                            <div class="invalid-feedback d-block">
                                <?php echo htmlspecialchars($errors['dob']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-outline mb-4">
                        <label for="gender" class="form-label">Gender</label>
                        <?php $gender = $form_data['gender'] ?? ''; ?>
                        <select id="gender"
                            class="form-select <?php echo isset($errors['gender']) ? 'is-invalid' : ''; ?>"
                            required="required" name="gender">
                            <option value="" disabled <?php echo ($gender == '') ? 'selected' : ''; ?>>Select your Gender</option>
                            <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($gender == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                        <?php if (isset($errors['gender'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['gender']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Register" class="btn btn-info py-2 px-3 border-0"
                            name="customer_register">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account? <a href="customer_login.php"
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
if (isset ($_POST['customer_register'])) {

    // --- 1. DATA COLLECTION ---
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $address_street = $_POST['address_street'];
    $address_city = $_POST['address_city'];
    $address_state = $_POST['address_state'];
    $zipcode = $_POST['zipcode'];
    $phone_no = $_POST['phone_no']; // Treated as string to keep '0'
    $email = $_POST['email'];
    $password = $_POST['password'];
    $conf_password = $_POST['conf_customer_password'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    // --- 2. SERVER-SIDE VALIDATION ---
    $errors = [];

    // Name Validation
    if (!preg_match("/^[A-Za-z\s.-]+$/", $first_name)) {
        $errors['first_name'] = "Invalid characters in First Name.";
    }
    if (!empty($last_name) && !preg_match("/^[A-Za-z\s.-]+$/", $last_name)) {
        $errors['last_name'] = "Invalid characters in Last Name.";
    }

    // Zipcode
    if (!preg_match("/^[0-9]+$/", $zipcode)) {
        $errors['zipcode'] = "Zipcode must contain only numbers.";
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Phone Number (Allow 01... and ensure 11 digits)
    if (!preg_match("/^01[0-9]{9}$/", $phone_no)) {
        $errors['phone_no'] = "Phone number must start with '01' and be exactly 11 digits.";
    }

    // Date of Birth & Age Check
    if (empty($dob)) {
        $errors['dob'] = "Please enter your Date of Birth.";
    } else {
        $dob_date = new DateTime($dob);
        $today = new DateTime('today');
        
        if ($dob_date > $today) {
            $errors['dob'] = "Date of Birth cannot be in the future.";
        } else {
            $age = $today->diff($dob_date)->y;
            if ($age < 18) {
                $errors['dob'] = "You must be at least 18 years old to register. (Current Age: $age)";
            }
        }
    }

    if (empty($gender)) {
        $errors['gender'] = "Please select your Gender.";
    }
    if ($password !== $conf_password) {
        $errors['conf_password'] = "Passwords do not match.";
    }

    // --- 3. CHECK FOR EXISTING USER ---
    if (empty($errors['email'])) {
        $check_email = "SELECT * FROM customer WHERE email='$email';";
        $res_email = mysqli_query($con, $check_email);
        if (mysqli_num_rows($res_email) > 0) {
            $errors['email'] = "This email is already registered.";
        }
    }
    if (empty($errors['phone_no'])) {
        $check_phone = "SELECT * FROM customer WHERE phone_no='$phone_no';";
        $res_phone = mysqli_query($con, $check_phone);
        if (mysqli_num_rows($res_phone) > 0) {
            $errors['phone_no'] = "This phone number is already registered.";
        }
    }

    // --- 4. PROCESS OR SHOW ERRORS ---
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        echo "<script>window.location.href = 'customer_registration.php';</script>";
        exit();
    } else {
        // --- 5. INSERT DATA ---
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Recalculate age for storage (redundant but safe)
        $dob_date = new DateTime($dob);
        $today = new DateTime('today');
        $age_val = $today->diff($dob_date)->y;

        // Using prepared statement for security
        $stmt = $con->prepare("INSERT INTO customer (first_name, last_name, address_street, address_city, address_state, pincode, phone_no, email, password, dob, age, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Note: Assuming database column is 'pincode' based on your previous code
        $stmt->bind_param("ssssssssssis", $first_name, $last_name, $address_street, $address_city, $address_state, $zipcode, $phone_no, $email, $hashed_password, $dob, $age_val, $gender);

        if ($stmt->execute()) {
            $new_cust_id = $stmt->insert_id;
            $upi_id = 'customer' . $new_cust_id . '@upi';
            
            // Create Wallet
            $wallet_query = "INSERT INTO wallet (customerID, balance, upiID, rewardPoints) VALUES ('$new_cust_id', DEFAULT, '$upi_id', DEFAULT)";
            mysqli_query($con, $wallet_query);

            echo "<script>alert('Registration Successful! Please Login.'); window.location.href = 'customer_login.php';</script>";
        } else {
            die("Error: " . $stmt->error);
        }
        $stmt->close();
    }
}
?>