<?php
// NEW: Start the session. This MUST be the very first line.
session_start(); 

// Include the connection and functions file
include ('../functions/common_function.php'); 
include ('busystatus_trigger.php');

// --- FETCH CUSTOMER DATA USING SESSION ---

// 1. Check if the customer is logged in.
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit(); 
}

$cust_id = $_SESSION['customer_id'];

// 2. Fetch the customer's data
$get_data = "SELECT * FROM customer WHERE customerID = $cust_id;";
$result_get = mysqli_query($con, $get_data);

if(mysqli_num_rows($result_get) == 0) {
    session_destroy();
    header("Location: customer_login.php");
    exit();
}

$row_data = mysqli_fetch_assoc($result_get);
$cust_fname = $row_data['first_name'];
$cust_lname = $row_data['last_name'];
$street = $row_data['address_street'];
$city = $row_data['address_city'];
$state = $row_data['address_state'];
$pincode = $row_data['pincode'];

if ($cust_lname === null) {
    $cust_name = $cust_fname;
} else {
    $cust_name = $cust_fname . ' ' . $cust_lname;
}

$totalPrice = total_cart($cust_id);
$total_items = cart_total_item($cust_id);
$cust_address = $street . ', ' . $city . ', ' . $state . ', Pincode - ' . $pincode;

// --- NEW: GENERATE PREVIEW TRANSACTION ID ---
// We generate this here so the user sees it BEFORE confirming.
// We will pass this to place_order.php to save it permanently.
$transaction_id = "ORD-" . date('ymd') . "-C" . $cust_id . "-" . rand(1000, 9999);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - QuickCart</title>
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
                            <a class="nav-link active" aria-current="page" href='profile_page.php'>My Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href='index.php'>Products</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>


        <!-- second child -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-light" href="">Welcome
                        <?php echo htmlspecialchars($cust_name); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="../start.php">Logout</a>
                </li>
            </ul>
        </nav>

        <!-- third child -->
        <div class="container my-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0 text-center">Order Confirmation</h4>
                </div>
                <div class="card-body">
                    
                    <!-- NEW: Display Transaction ID Prominently -->
                    <div class="alert alert-light border text-center">
                        <h5>Transaction Reference ID: <span class="text-primary fw-bold"><?php echo $transaction_id; ?></span></h5>
                        <small class="text-muted">Please quote this ID for any future queries.</small>
                    </div>

                    <h5 class="mt-4">Order Summary :</h5>
                    <table class="table table-bordered mt-3">
                        <thead class="table-info text-center text-white">
                            <tr>
                                <th>S.No.</th>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Tx Ref</th> <!-- Added column -->
                            </tr>
                        </thead>
                        <tbody class="table-secondary text-white text-center">
                            <?php
                            $get_cart = "SELECT * FROM addsToCart WHERE customerID = '$cust_id';";
                            $result_get = mysqli_query($con, $get_cart);
                            $number = 0;
                            while ($row_get = mysqli_fetch_assoc($result_get)) {
                                $prodID = $row_get["productID"];
                                $q = $row_get["quantity"];
                                $get_prod = "SELECT * FROM product WHERE productID = '$prodID';";
                                $result_prod = mysqli_query($con, $get_prod);
                                $row_prod = mysqli_fetch_assoc($result_prod);
                                $prod_name = $row_prod["name"];
                                $prod_price = $row_prod["price"];
                                $number++ ;
                                ?>
                                <tr>
                                    <td><?php echo "$number"; ?></td>
                                    <td><?php echo "$prod_name"; ?></td>
                                    <td><?php echo "$q"; ?></td>
                                    <td><?php echo "৳$prod_price"; ?></td>
                                    <!-- Showing Tx ID for every item as requested -->
                                    <td class="text-primary fw-bold"><?php echo $transaction_id; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between align-items-center mt-3 p-3 bg-light rounded">
                        <h4>Grand Total:</h4>
                        <h3 class="text-success fw-bold"><?php echo "৳$totalPrice"; ?></h3>
                    </div>

                    <h5 class="mt-4">Delivery Address:</h5>
                    <p class="p-3 bg-light border rounded">
                        <i class="fa fa-map-marker-alt text-danger"></i> 
                        <?php echo htmlspecialchars($cust_address); ?>
                    </p>

                    <form action="place_order.php" method="post" class="text-center mt-4">
                        <!-- IMPORTANT: Pass the generated Transaction ID to the next page -->
                        <input type="hidden" name="transaction_id" value="<?php echo $transaction_id; ?>">
                        
                        <input type="submit" name="confirm_order" class="btn btn-success btn-lg px-5" value="Pay & Place Order">
                        <br><br>
                        <a href='index.php' class="btn btn-outline-secondary">Go Back to Shop</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- last child - footer -->
        <?php include ("../includes/footer.php"); ?>
    </div>

    <!-- bootstrap JS link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>
</html>