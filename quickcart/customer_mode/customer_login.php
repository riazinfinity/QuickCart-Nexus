<?php
// NEW: Start session to manage user login state
session_start();
include ('../includes/connect.php');

// If user is already logged in, redirect them away from login page
if (isset($_SESSION['customer_id'])) {
    header('Location: index.php'); // or to 'profile.php'
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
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
        <h2 class="text-center">Customer Login</h2>
        <div class="row d-flex align-items-center justify-content-center mt-4">
            <div class="col-lg-l2 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-outline mb-4">
                        <!-- email field -->
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your Email ID"
                            autocomplete="off" required="required" name="email" />
                    </div>
                    <div class="form-outline mb-4">
                        <!-- password field -->
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter your Password"
                            autocomplete="off" required="required" name="password" />
                    </div>

                    <!-- Added Forgot Password link -->
                    <div class="text-end mb-2">
                        <a href="forgot_password.php" class="text-info">Forgot Password?</a>
                    </div>


                    <div class=" mt-4 pt-2">
                        <input type="submit" value="Login" class="btn btn-info py-2 px-3 border-0" name="user_login">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a
                                href="customer_registration.php" class="text-danger"> Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php

if (isset ($_POST['user_login'])) {

    $email = $_POST['email'];
    $password = $_POST['password']; // This is the plain-text password the user typed

    // NEW: Select user by email ONLY. We cannot check the password in SQL.
    $select_query = "SELECT * FROM customer WHERE email='$email';";
    $result = mysqli_query($con, $select_query);
    $rows_count = mysqli_num_rows($result);

    if ($rows_count > 0) {
        // User with this email exists, now we must verify the password
        $row_data = mysqli_fetch_assoc($result);
        $stored_hashed_password = $row_data['password']; // Get the hash from the database

        // NEW: Use password_verify() to compare the user's input with the stored hash
        if (password_verify($password, $stored_hashed_password)) {
            // Password is correct!
            $customer_id = $row_data["customerID"];
            
            // Store customer info in session to keep them logged in
            $_SESSION['customer_id'] = $customer_id;
            $_SESSION['customer_email'] = $row_data['email'];
            $_SESSION['first_name'] = $row_data['first_name']; // Good to store name too
            
            echo "<script>alert('Logged In successfully'); window.location.href = 'index.php?customer_id=" . $customer_id . "';</script>";
        } else {
            // Password was INCORRECT
            echo "<script>alert('Invalid Credentials')</script>";
        }

    } else {
        // No user found with that email
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>