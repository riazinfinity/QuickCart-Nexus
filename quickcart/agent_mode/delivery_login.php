<?php
// NEW: Start session to manage user login state
session_start();
include ('../includes/connect.php');

// NEW: If user is already logged in, redirect them away from login page
if (isset($_SESSION['agent_id'])) {
    header('Location: index.php'); // or to 'agent_dashboard.php'
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Agent Login</title>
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
        <h2 class="text-center">Delivery Agent Login</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-outline mb-4">
                        <!-- email field -->
                        <label for="email" class="form-label">Email</label>
                        <!-- NEW: Changed to type 'email' -->
                        <input type="email" id="email" class="form-control" placeholder="Enter your Email ID"
                            autocomplete="off" required="required" name="email" />
                    </div>
                    <div class="form-outline mb-4">
                        <!-- password field -->
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter your Password"
                            autocomplete="off" required="required" name="password" />
                    </div>
                    
                    <!-- NEW: Added Forgot Password link -->
                    <div class="text-end mb-2">
                        <a href="agent_forgot_password.php" class="text-info">Forgot Password?</a>
                    </div>

                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Login" class="btn btn-info py-2 px-3 border-0" name="delivery_login">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a href="delivery_signup.php"
                                class="text-danger">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php

if (isset ($_POST['delivery_login'])) {

    $email = $_POST['email'];
    $password = $_POST['password']; // The plain-text password from the form

    // NEW: Select user by email ONLY
    $select_query = "SELECT * FROM deliveryAgent WHERE email='$email';";
    $result = mysqli_query($con, $select_query);
    $rows_count = mysqli_num_rows($result);

    if ($rows_count > 0) {
        // User exists, fetch their data
        $row_data = mysqli_fetch_assoc($result);
        $stored_hashed_password = $row_data['password']; // Get the hash from the DB

        // NEW: Verify the password against the hash
        if (password_verify($password, $stored_hashed_password)) {
            // Password is correct!
            
            $agent_id = $row_data["agentID"];
            
            // NEW: Store agent ID and email in session
            $_SESSION['agent_id'] = $agent_id;
            $_SESSION['agent_email'] = $row_data['email'];

            // This is your original logic, which is fine
            $agent_status = $row_data["availabilityStatus"];
            if ($agent_status == "Offline") {
                // NEW: No need to pass agent_id in URL, it's in the session
                $next_page = "index.php?offlineHome";
            } else {
                $next_page = "index.php?home";
            }
            
            echo "<script>alert('Logged In successfully'); window.location.href ='$next_page';</script>";
        } else {
            // Password was wrong
            echo "<script>alert('Invalid Credentials')</script>";
        }
    } else {
        // No user with that email
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>