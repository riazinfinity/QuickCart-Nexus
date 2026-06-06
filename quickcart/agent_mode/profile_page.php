<?php
// NEW: Start the session. This MUST be the very first line.
session_start(); 

// Include the connection and functions file
include ('../functions/common_function.php'); 
// include ('../includes/connect.php'); // No longer needed if common_function includes it

// --- NEW: FETCH AGENT DATA USING SESSION ---

// 1. Check if the agent is logged in.
if (!isset($_SESSION['agent_id'])) {
    // If not, send them to the login page
    header("Location: delivery_login.php");
    exit(); // Stop the script from running
}

// 2. If we are here, the agent IS logged in.
//    Get the agent ID from the session.
$agent_id = $_SESSION['agent_id'];

// 3. Fetch the agent's data using this trusted ID
$get_data_agent = "SELECT * FROM deliveryAgent WHERE agentID = $agent_id;";
$result_agent = mysqli_query($con, $get_data_agent);

// 4. Check if that agent still exists
if(mysqli_num_rows($result_agent) == 0) {
    // Agent doesn't exist. Destroy session and send to login.
    session_destroy();
    header("Location: delivery_login.php");
    exit();
}

// 5. THIS IS THE FIX: We are now defining all the variables
$row_agent = mysqli_fetch_assoc($result_agent);
$agent_fname = $row_agent['first_name'];
$agent_lname = $row_agent['last_name'];
$pass = $row_agent['password']; // This is the HASHED password
$email = $row_agent['email'];
$phone = $row_agent['phone_no'];
$dob = $row_agent['dob'];
$age = $row_agent['age'];
$agent_status = $row_agent['availabilityStatus'];

// 6. Check if last_name is null and create $agent_name
if ($agent_lname === null) {
    $agent_name = $agent_fname;
} else {
    $agent_name = $agent_fname . ' ' . $agent_lname;
}

// 7. Fetch Wallet Data
$get_data_wallet = "SELECT * FROM delivery_agent_wallet WHERE agentID = $agent_id;";
$result_wallet = mysqli_query($con, $get_data_wallet);
$row_wallet = mysqli_fetch_assoc($result_wallet);
$earning_balance = $row_wallet["earning_balance"];
$earning_paid = $row_wallet["earning_paid"];
$earning_total = $row_wallet["earning_total"];

// 8. setting next page link
if ($agent_status == "Offline") {
    $nextPage = "offlineHome";
} else {
    $nextPage = "home";
}

// --- END OF NEW LOGIC ---
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS file link -->
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            overflow-x: hidden;
        }

        .button {
            display: flex;
            justify-content: center;
            /* NEW: Allow wrapping on small screens */
            flex-wrap: wrap; 
        }

        .button .nav-link {
            white-space: normal;
            max-width: 100px;
            min-height: 48px;
            text-align: center;
            display: flex;
            align-items: center;
            margin: 10px;
            /* Add margin to create space between buttons */
        }
    </style>
</head>

<body>

    <!-- responsive navbar - container fluid is a bootstrap class which takes complete 100% width -->
    <div class="container-fluid p-0">

        <nav class="navbar navbar-expand-lg bg-info">
            <div class="container-fluid">
                <a class="navbar-brand" href="#"><i class="fa fa-shopping-basket" aria-hidden="true"> QuickCart</i></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <!-- NEW: Removed agent_id from link -->
                            <a class="nav-link active" aria-current="page"
                                href='profile_page.php'>My Profile</a>
                        </li>
                        <li class="nav-item">
                            <!-- NEW: Removed agent_id from link -->
                            <a class="nav-link active" aria-current="page"
                                href="index.php?<?php echo $nextPage; ?>">Home</a>
                        </li>

                </div>
                <nav class="navbar navbar-expand-lg">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a href="" class="nav-link text-dark">Welcome
                                <!-- This variable will now work -->
                                <?php echo htmlspecialchars($agent_name); ?>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </nav>

        <!-- second child -->

        <div class="row">
            <div class="col-md-12 bg-secondary p-1 align-items-center">
                <div class="button text-center">
                    
                    <!-- NEW: Removed agent_id from ALL links -->
                    <button class="my-3 mx-2"><a
                            href="profile_page.php?view_profile"
                            class="nav-link text-dark bg-info my-1 mx-1">View Profile</a></button>
                    <button class="my-3 mx-2"><a
                            href="profile_page.php?wallet_history"
                            class="nav-link text-dark bg-info my-1 mx-1">Your Wallet History</a></button>
                    <button class="my-3 mx-2"><a href="profile_page.php?top_up"
                            class="nav-link text-dark bg-info my-1 mx-1">Withdraw Money</a></button>
                    <button class="my-3 mx-2"><a href="profile_page.php?history"
                            class="nav-link text-dark bg-info my-1 mx-1">Delivery History</a></button>
                    <button class="my-3 mx-2"><a
                            href="profile_page.php?view_reviews"
                            class="nav-link text-dark bg-info my-1 mx-1">My Reviews</a></button>
                    <button class="my-3 mx-2"><a href="../start.php"
                            class="nav-link text-dark bg-info my-1 mx-1">Logout</a></button>
                </div>
            </div>
        </div>

        <!-- third child -->
        <div class="container my-3">
            <?php
            // This include logic is fine.
            if (isset ($_GET['view_profile'])) {
                include ('view_profile.php');
            }
            if (isset ($_GET['edit_profile'])) {
                include ('edit_profile.php');
            }
            if (isset ($_GET['history'])) {
                include ('agent_history.php');
            }
            if (isset ($_GET['top_up'])) {
                include ('top_up.php');
            }
            if (isset ($_GET['wallet_history'])) {
                include ('wallet_history.php');
            }
            if (isset ($_GET['view_reviews'])) {
                include ('agent_reviews.php');
            }
            // NEW: Added a default view
            if (empty($_GET)) {
                include('view_profile.php');
            }
            ?>
        </div>

        <!-- last child - footer -->
        <?php
        include ("../includes/footer.php");
        ?>
    </div>

    <!-- bootstrap JS link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>
</html>