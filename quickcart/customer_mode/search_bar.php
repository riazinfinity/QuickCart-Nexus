<?php
// NEW: Start the session. This MUST be the very first line.
session_start(); 

// Include the connection and functions file
include ('../functions/common_function.php'); 

// --- NEW: FETCH CUSTOMER DATA USING SESSION ---

// 1. Check if the customer is logged in.
if (!isset($_SESSION['customer_id'])) {
    // If not, send them to the login page
    header("Location: customer_login.php");
    exit(); // Stop the script from running
}

// 2. If we are here, the customer IS logged in.
//    Get the customer ID from the session.
//    THIS IS THE FIX: $cust_id is now defined.
$cust_id = $_SESSION['customer_id'];

// 3. Fetch the customer's data using this trusted ID
$get_data = "SELECT * FROM customer WHERE customerID = $cust_id;";
$result_get = mysqli_query($con, $get_data);

// 4. Check if that customer still exists
if(mysqli_num_rows($result_get) == 0) {
    // Customer doesn't exist. Destroy session and send to login.
    session_destroy();
    header("Location: customer_login.php");
    exit();
}

// 5. We have the data. Set the customer's name.
$row_data = mysqli_fetch_assoc($result_get);
$cust_fname = $row_data['first_name'];
$cust_lname = $row_data['last_name'];
// Check if last_name is null
if ($cust_lname === null) {
    $cust_name = $cust_fname;
} else {
    $cust_name = $cust_fname . ' ' . $cust_lname;
}

// --- END OF NEW LOGIC ---
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickCart - Search Results</title>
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
                            <!-- Here, it will redirect to profile page of the customer -->
                            <!-- NEW: Removed customer_id from link -->
                            <a class="nav-link active" aria-current="page"
                                href='profile_page.php'>My Profile</a>
                        </li>
                        <li class="nav-item">
                            <!-- NEW: Removed customer_id from link -->
                            <a class="nav-link active"
                                href='index.php'>Products</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i id="shopping-cart-icon" class="fa fa-shopping-cart"></i><sup>
                                    <!-- This is line 76. It will now work. -->
                                    <?php cart_item($cust_id); ?>
                                </sup>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <div class="cart-dropdown-header text-center">
                                    <h6>My Cart</h6>
                                </div>
                                <div class="cart-dropdown-body"
                                    style="max-height: 50vh; overflow-y: auto; width: 40vh;">
                                    <?php show_cart($cust_id); ?>
                                </div>
                                <div class="cart-dropdown-footer d-flex align-items-center justify-content-between">
                                    <?php
                                    $totalPrice = total_cart($cust_id); // Get the total cart price
                                    $walletBalance = wallet($cust_id); // Get the wallet balance
                                    $valid_order = check_stock($cust_id);
                                    $total_items = cart_total_item($cust_id);

                                    if ($totalPrice <= $walletBalance) {
                                        // NEW: Removed customer_id from link
                                        $next_page = "checkout.php";
                                    } else {
                                        // Set the next page as an empty string
                                        $next_page = "";
                                    }
                                    ?>

                                    <a href="<?php echo $next_page; ?>" onclick="return confirmCheckout()"
                                        class="btn btn-success mt-2 mx-2">Checkout</a>

                                    <script>
                                        // JavaScript function to confirm checkout
                                        function confirmCheckout() {
                                            // Check if the next page is empty (insufficient funds)
                                            if ("<?php echo $next_page; ?>" === "") {
                                                alert("Insufficient funds in wallet, cannot checkout! Please top up your wallet in the 'My Profile' section.");
                                                return false;
                                            }
                                            if ("<?php echo $valid_order; ?>" != true) {
                                                alert("<?php echo "$valid_order is out of stock! Please reduce the quantity ordered or try again later."; ?>");
                                                return false;
                                            }
                                            if ("<?php echo $total_items; ?>" == 0) {
                                                alert("<?php echo "You have no products added in the cart! Kindly add some products to proceed."; ?>");
                                                return false;
                                            }
                                            return true;
                                        }
                                    </script>

                                    <strong class="mx-4">BDT.
                                        <?php echo total_cart($cust_id); ?>
                                    </strong>
                                </div>
                            </div>
                        </li>


                        <li class="wallet">
                            <!-- use a wallet symbol -->
                            <a href="#" class="nav-link"><i class="fa fa-wallet"></i> Wallet: BDT.
                                <?php echo wallet($cust_id); ?>
                            </a>
                        </li>

                        <li class="total_price">
                            <a href="#" class="nav-link">Total Cart Price: BDT.
                                <?php echo total_cart($cust_id); ?>
                            </a>
                        </li>

                    </ul>
                    <!-- NEW: Corrected search form. No customer_id needed. -->
                    <form class="d-flex" role="search" action="search_bar.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"
                            name="search_bar">
                        <input type="submit" value="Search" class="btn btn-outline-success" name="search_data">
                    </form>
                </div>
            </div>
        </nav>

        <?php
        add_to_Cart($cust_id);
        remove_cart($cust_id);
        updateCart($cust_id);
        ?>


        <!-- second child -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="">Welcome
                        <!-- This will now work -->
                        <?php echo htmlspecialchars($cust_name); ?>
                    </a> 
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="../start.php">Logout</a>
                </li>
            </ul>
        </nav>

        <!-- third child -->
        <div class="bg-light p-2 mt-2">
            <p class="text-center">Splash into Savings this Holi Season with QuickCart!!!</p>
        </div>

        <!-- fourth child -->

        <div class="row">
            <div class="col-md-10">
                <!-- products -->
                <div class="row">
                    <!-- fetching products from the database -->
                    <?php
                    // This function will now be called correctly
                    search_products($cust_id);
                    ?>
                </div>
            </div>
            <div class="col-md-2 bg-secondary p-0">
                <!-- sidenav - categories to be listed -->
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-info">
                        <a href="#" class="nav-link text-light">
                            <h4>Categories</h4>
                        </a>
                    </li>
                    <?php
                    display_categories($cust_id);
                    ?>
                </ul>
            </div>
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