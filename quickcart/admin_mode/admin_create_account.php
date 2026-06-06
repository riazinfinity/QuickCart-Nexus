<?php
// This is a special, one-time-use script to create your secure admin account.
// 1. Edit the details below.
// 2. Upload this file to your 'admin_mode' folder.
// 3. Run it once in your browser (e.g., localhost/quickcart/admin_mode/admin_create_account.php)
// 4. Delete this file after you run it!

include ('../includes/connect.php');

// --- ★ EDIT THESE DETAILS ★ ---
$admin_username = "riazinfinity"; // Your desired admin username
$admin_email    = "riazinfinity0019@gmail.com"; // Your real email (for password reset)
$admin_phone    = "01521737176"; // Your phone number (e.g., 11 digits)
$admin_password = "12345"; // Your desired password
// ---

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Insert the new admin into the database
// This assumes your adminID is auto_increment
$insert_query = "INSERT INTO admin (username, email, phone_no, password) 
                 VALUES ('$admin_username', '$admin_email', '$admin_phone', '$hashed_password');";

// You can use this query instead if you already have an admin with adminID = 1
// $insert_query = "UPDATE admin SET 
//                    username = '$admin_username', 
//                    email = '$admin_email', 
//                    phone_no = '$admin_phone', 
//                    password = '$hashed_password' 
//                  WHERE adminID = 1;";

$result = mysqli_query($con, $insert_query);

if ($result) {
    echo "<h1>SUCCESS!</h1>";
    echo "<p>Your admin account has been created with the following details:</p>";
    echo "<ul>";
    echo "<li>Username: " . htmlspecialchars($admin_username) . "</li>";
    echo "<li>Email: " . htmlspecialchars($admin_email) . "</li>";
    echo "<li>Phone: " . htmlspecialchars($admin_phone) . "</li>";
    echo "<li>Password: " . htmlspecialchars($admin_password) . "</li>";
    echo "</ul>";
    echo "<h3 style='color:red;'>Please delete this file (admin_create_account.php) NOW!</h3>";
} else {
    echo "<h1>Error!</h1>";
    echo "<p>Could not create admin account: " . mysqli_error($con) . "</p>";
    echo "<p>Did you remember to run the SQL commands from Part 1?</p>";
}
?>