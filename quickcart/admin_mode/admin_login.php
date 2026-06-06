<?php
// NEW: Start session to manage user login state
session_start();
include ('../includes/connect.php');

// NEW: If admin is already logged in, redirect them
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php?home'); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            overflow-x: hidden
        }
    </style>
</head>
<body>
    <div class="container-fluid my-5">
        <h2 class="text-center">Admin Login</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                    
                    <!-- Username field -->
                    <div class="form-outline mb-4">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" class="form-control" placeholder="Enter your Username" 
                            autocomplete="off" required="required" name="username" />
                    </div>

                    <!-- Email field -->
                    <div class="form-outline mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your Email ID" 
                            autocomplete="off" required="required" name="email" />
                    </div>

                    <!-- Password field -->
                    <div class="form-outline mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter your Password" 
                            autocomplete="off" required="required" name="password" />
                    </div>

                    <!-- Forgot Password link -->
                    <div class="text-end mb-2">
                        <a href="admin_forgot_password.php" class="text-info">Forgot Password?</a>
                    </div>

                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Login" class="btn btn-info py-2 px-3 border-0" name="admin_login">
                        
                        <!-- NEW: Added Register link -->
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a href="admin_registration.php"
                                class="text-danger">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
if (isset ($_POST['admin_login'])) {

    $username = $_POST['username'];
    $email = $_POST['email']; // NEW: Get email from form
    $password = $_POST['password']; 

    // NEW: Select admin by checking BOTH username AND email
    $select_query = "SELECT * FROM admin WHERE username='$username' AND email='$email';";
    $result = mysqli_query($con, $select_query);
    $rows_count = mysqli_num_rows($result);

    if ($rows_count > 0) {
        // User with matching username AND email exists, now check password
        $row_data = mysqli_fetch_assoc($result);
        $stored_hashed_password = $row_data['password']; 

        // Verify the password against the hash
        if (password_verify($password, $stored_hashed_password)) {
            // Password is correct!
            $admin_id = $row_data["adminID"];
            
            // Store admin ID in session
            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['admin_username'] = $row_data['username'];

            echo "<script>alert('Logged In successfully'); window.location.href = 'index.php?home';</script>";
        } else {
            // Password was wrong
            echo "<script>alert('Invalid Credentials')</script>";
        }
    } else {
        // No admin found with that username/email combination
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>