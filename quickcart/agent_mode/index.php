<?php
// NEW: Start the session. This MUST be the very first line.
session_start(); 

// Include the connection and functions file
include ('../functions/common_function.php'); 

// --- NEW SESSION-BASED LOGIC ---

// 1. Check if the agent is logged in.
//    If 'agent_id' is NOT in the session, they are not logged in.
if (!isset($_SESSION['agent_id'])) {
    // Redirect them to the login page
    header("Location: delivery_login.php");
    exit(); // Stop the script from running
}

// 2. If we are here, the agent IS logged in.
//    Get the agent ID from the session.
$agent_id = $_SESSION['agent_id'];

// 3. Fetch the agent's data using this trusted ID
$get_data = "SELECT * FROM deliveryAgent WHERE agentID = $agent_id;";
$result_get = mysqli_query($con, $get_data);

// 4. Check if that agent still exists
if(mysqli_num_rows($result_get) == 0) {
    // Agent doesn't exist. Destroy session and send to login.
    session_destroy();
    header("Location: delivery_login.php");
    exit();
}

// 5. THIS IS THE FIX: We are now defining the variables
$row_data = mysqli_fetch_assoc($result_get);
$agent_fname = $row_data['first_name'];
$agent_lname = $row_data['last_name'];
$current_status = $row_data['availabilityStatus']; // <-- $current_status is now defined!

// 6. Check if last_name is null and create $agent_name
if ($agent_lname === null) {
    $agent_name = $agent_fname; // <-- $agent_name is now defined!
} else {
    $agent_name = $agent_fname . ' ' . $agent_lname; // <-- $agent_name is now defined!
}

// --- END OF NEW LOGIC ---
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Mode</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS file link -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>

<body>

    <!-- responsive navbar - container fluid is a bootstrap class which takes complete 100% width -->
    <div class="container-fluid p-0">

        <!-- first child -->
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
                            
                            <!-- NEW: Removed 'agent_id=' from link. 
                                 Your profile_page.php must also be updated to use sessions. -->
                            <a class="nav-link active" aria-current="page"
                                href='profile_page.php'>My Profile</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- third child -->
        <div class="row">
            <div class="col-md-10">
                <!-- products -->
                <div class="row">
                    <!-- fetching orders from the database -->
                    <?php
                    # function to display the order assigned
                    ?>
                </div>
            </div>
        </div>

        <!-- fourth child -->
        <?php
        // This 'include' logic is fine. 
        // Since $agent_name and $current_status are already defined,
        // 'offlineHome.php' will work perfectly.
        if (isset ($_GET['offlineHome'])) {
            include ('offlineHome.php');
        }
        if (isset ($_GET['home'])) {
            include ('home.php');
        }
        if (isset ($_GET['deliver_order'])) {
            include ('deliver_order.php');
        }
        if (isset ($_GET['takeToHome'])) {
            include ('takeToHome.php');
        }
        if (isset ($_GET['takeToOffline'])) {
            include ('takeToOffline.php');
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