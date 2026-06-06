<?php
// NEW: Start the session. This MUST be the very first line of the file.
session_start(); 

// Include the connection and functions file
include ('../functions/common_function.php'); 

// --- NEW SESSION-BASED LOGIC ---

// 1. Check if the user is logged in.
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit(); 
}

// 2. Get customer ID
$cust_id = $_SESSION['customer_id'];

// 3. Fetch customer data
$get_data = "SELECT * FROM customer WHERE customerID = $cust_id;";
$result_get = mysqli_query($con, $get_data);

// 4. Security check
if(mysqli_num_rows($result_get) == 0) {
    session_destroy();
    header("Location: customer_login.php");
    exit();
}

// 5. Set customer name
$row_data = mysqli_fetch_assoc($result_get);
$cust_fname = $row_data['first_name'];
$cust_lname = $row_data['last_name'];

if ($cust_lname === null) {
    $cust_name = $cust_fname;
} else {
    $cust_name = $cust_fname . ' ' . $cust_lname;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickCart - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            overflow-x: hidden;
        }
        .cart-dropdown-body::-webkit-scrollbar {
            width: 5px;
        }
        .cart-dropdown-body::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }
    </style>
</head>

<body>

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
                            <a class="nav-link active" aria-current="page" href='profile_page.php'>My Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href='index.php'>Products</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i id="shopping-cart-icon" class="fa fa-shopping-cart"></i>
                                <sup><?php cart_item($cust_id); ?></sup>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <div class="cart-dropdown-header text-center">
                                    <h6>My Cart</h6>
                                </div>
                                <div class="cart-dropdown-body" style="max-height: 50vh; overflow-y: auto; width: 40vh;">
                                    <?php show_cart($cust_id); ?>
                                </div>
                                <div class="cart-dropdown-footer d-flex align-items-center justify-content-between">
                                    <?php
                                    $totalPrice = total_cart($cust_id);
                                    $walletBalance = wallet($cust_id);
                                    $valid_order = check_stock($cust_id);
                                    $total_items = cart_total_item($cust_id);

                                    if ($totalPrice <= $walletBalance) {
                                        $next_page = "checkout.php";
                                    } else {
                                        $next_page = "";
                                    }
                                    ?>

                                    <a href="<?php echo $next_page; ?>" onclick="return confirmCheckout()"
                                        class="btn btn-success mt-2 mx-2">Checkout</a>

                                    <script>
                                        function confirmCheckout() {
                                            if ("<?php echo $next_page; ?>" === "") {
                                                alert("Insufficient funds in wallet! Please top up.");
                                                return false;
                                            }
                                            if ("<?php echo $valid_order; ?>" != true) {
                                                alert("<?php echo "$valid_order is out of stock!"; ?>");
                                                return false;
                                            }
                                            if ("<?php echo $total_items; ?>" == 0) {
                                                alert("Cart is empty!");
                                                return false;
                                            }
                                            return true;
                                        }
                                    </script>

                                    <strong class="mx-4">BDT. <?php echo total_cart($cust_id); ?></strong>
                                </div>
                            </div>
                        </li>

                        <li class="wallet">
                            <a href="#" class="nav-link"><i class="fa fa-wallet"></i> Wallet: BDT. <?php echo wallet($cust_id); ?></a>
                        </li>

                        <li class="total_price">
                            <a href="#" class="nav-link">Total: BDT. <?php echo total_cart($cust_id); ?></a>
                        </li>
                    </ul>

                    <!-- NEW: SORT BY DROPDOWN (PRICE ONLY) -->
                    <div class="d-flex align-items-center me-2">
                        <label class="text-light me-2 fw-bold" style="white-space: nowrap;">Sort by:</label>
                        <select class="form-select form-select-sm" id="sort_products" onchange="applySort()">
                            <option value="">Default</option>
                            <option value="price_low" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_low') echo 'selected'; ?>>Price: Low to High</option>
                            <option value="price_high" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_high') echo 'selected'; ?>>Price: High to Low</option>
                        </select>
                    </div>

                    <form class="d-flex" role="search" action="search_bar.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_bar">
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

        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="">Welcome <?php echo "$cust_name"; ?></a> 
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="../start.php">Logout</a>
                </li>
            </ul>
        </nav>

        <div class="bg-light p-2 mt-2">
            <p class="text-center">Splash into Savings this Season with QuickCart!!!</p>
        </div>

        <div class="row">
            <div class="col-md-10">
                <div class="row">
                    <?php
                    // Display products (Sort logic is handled inside this function in common_function.php)
                    display_products($cust_id);
                    display_cat_products($cust_id);
                    ?>
                </div>
            </div>
            <div class="col-md-2 bg-secondary p-0">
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

        <?php include ("../includes/footer.php"); ?>
    </div>

    <!-- JAVASCRIPT FOR SORTING -->
    <script>
    function applySort() {
        let sortValue = document.getElementById('sort_products').value;
        let currentUrl = new URL(window.location.href);
        
        // Update the URL parameter
        if (sortValue) {
            currentUrl.searchParams.set('sort', sortValue);
        } else {
            currentUrl.searchParams.delete('sort');
        }
        
        // Reload page with new sort param
        window.location.href = currentUrl.toString();
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>
</html>