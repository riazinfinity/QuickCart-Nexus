<?php
// Start session to manage errors and form data
session_start(); 
include ('../includes/connect.php');

// NEW: Initialize errors and form data as empty arrays
$errors = [];
$form_data = [];

// NEW: Check if the form was submitted (POST request)
if (isset ($_POST['admin_register'])) {

    // --- 1. DATA COLLECTION ---
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $password = $_POST['password'];
    $conf_password = $_POST['conf_admin_password'];

    // NEW: Set form data right away to re-populate the form
    $form_data = $_POST;

    // --- 2. SERVER-SIDE VALIDATION ---

    // Validate Username
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    }

    // Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Validate Phone Number
    if (!preg_match("/^[0-9]{11}$/", $phone_no)) {
        $errors['phone_no'] = "Phone number must be exactly 11 digits.";
    }

    // Validate Password Match
    if ($password !== $conf_password) {
        $errors['conf_password'] = "Passwords do not match. Please try again.";
    }

    // --- 3. CHECK FOR EXISTING ADMIN ---
    if (empty($errors)) {
        // Check for existing username, email, or phone
        $check_query = "SELECT * FROM admin WHERE username='$username' OR email='$email' OR phone_no='$phone_no';";
        $check_result = mysqli_query($con, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $existing_data = mysqli_fetch_assoc($check_result);
            if ($existing_data['username'] == $username) {
                $errors['username'] = "This username is already taken.";
            }
            if ($existing_data['email'] == $email) {
                $errors['email'] = "This email is already registered.";
            }
            if ($existing_data['phone_no'] == $phone_no) {
                $errors['phone_no'] = "This phone number is already registered.";
            }
        }
    }

    // --- 4. PROCESS REGISTRATION ---
    if (empty($errors)) {
        // --- 5. SECURE & INSERT DATA ---
        
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new admin into the 'admin' table
        $insert_query = "INSERT INTO admin (username, email, phone_no, password) 
                         VALUES ('$username', '$email', '$phone_no', '$hashed_password');";
        
        $sql_execute = mysqli_query($con, $insert_query);

        if ($sql_execute) {
            // Success: clear any form data and redirect to login
            $form_data = []; // Clear form data on success
            echo "<script>alert('Admin registered successfully. Please login.'); window.location.href = 'admin_login.php';</script>";
            exit(); // Stop the script
        } else {
            die (mysqli_error($con));
        }
    }
    // NEW: If there were errors, the script just continues to the HTML below.
    // The $errors and $form_data variables are already set and will be used to show errors.
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">New Admin Registration</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <!-- NEW: The action="" attribute posts the form back to this same file -->
                <form action="" method="post" enctype="multipart/form-data">
                    
                    <!-- Username field -->
                    <div class="form-outline mb-4">
                        <label for="username" class="form-label">Username</label>
                        <!-- NEW: The 'is-invalid' class is added if an error exists -->
                        <!-- NEW: The 'value' attribute re-populates the form -->
                        <input type="text" id="username" 
                            class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                            placeholder="Enter a username" autocomplete="off" required="required" name="username"
                            value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>" />
                        
                        <!-- NEW: This div shows the error message -->
                        <?php if (isset($errors['username'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['username']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Email field -->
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

                    <!-- Phone Number field -->
                    <div class="form-outline mb-4">
                        <label for="phone_no" class="form-label">Phone Number (11 Digits)</label>
                        <input type="tel" id="phone_no" 
                            class="form-control <?php echo isset($errors['phone_no']) ? 'is-invalid' : ''; ?>" 
                            placeholder="Enter 11-digit phone number" autocomplete="off" required="required" name="phone_no"
                            pattern="[0-9]{11}" maxlength="11" title="Phone number must be exactly 11 digits." 
                            value="<?php echo htmlspecialchars($form_data['phone_no'] ?? ''); ?>" />
                        <?php if (isset($errors['phone_no'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['phone_no']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Password field -->
                    <div class="form-outline mb-4">
                        <label for="password" class="form-label">Password</label>
                        <!-- NEW: We don't repopulate passwords for security -->
                        <input type="password" id="password" 
                            class="form-control <?php echo isset($errors['conf_password']) ? 'is-invalid' : ''; ?>" 
                            placeholder="Enter Password" autocomplete="off" required="required" name="password" />
                    </div>

                    <!-- Confirm Password field -->
                    <div class="form-outline mb-4">
                        <label for="conf_admin_password" class="form-label">Confirm Password</label>
                        <input type="password" id="conf_admin_password" 
                            class="form-control <?php echo isset($errors['conf_password']) ? 'is-invalid' : ''; ?>" 
                            placeholder="Confirm Password" autocomplete="off" required="required" name="conf_admin_password" />
                        <?php if (isset($errors['conf_password'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['conf_password']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Register Admin" class="btn btn-info py-2 px-3 border-0" name="admin_register">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account? <a href="admin_login.php"
                                class="text-danger"> Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<!-- NEW: The old PHP block at the bottom has been removed. -->