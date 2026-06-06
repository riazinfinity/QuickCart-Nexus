<?php
include ('../includes/connect.php'); // Connect file to MySQL

// ============================================================================
// HELPER FUNCTION: RENDER PRODUCT CARD
// ============================================================================
function render_product_card($row_prod, $cust_id, $con) {
    $prod_id = $row_prod['productID'];
    $prod_name = htmlspecialchars($row_prod['name']);
    $prod_desc = htmlspecialchars($row_prod['description']);
    $prod_image = htmlspecialchars($row_prod['prod_image']);
    $prod_price = number_format($row_prod['price'], 2);
    $stock = intval($row_prod['stock']); 

    // --- 1. STOCK BAR LOGIC (3-PHASE SALES PROGRESS) ---
    $max_reference = 50; 
    
    // Calculate "Sold" Amount
    if ($stock >= $max_reference) {
        $sold_count = 0;
    } else {
        $sold_count = $max_reference - $stock;
    }
    
    // Calculate "Sold" Percentage
    $sold_percent = ($sold_count / $max_reference) * 100;
    if($sold_percent > 100) $sold_percent = 100;

    // --- COLOR LOGIC (Green -> Yellow -> Red) ---
    if ($sold_percent <= 33) {
        $bar_color = "bg-success"; // Green
        $stock_label = "Available";
        $stock_label_class = "text-success";
    } elseif ($sold_percent <= 66) {
        $bar_color = "bg-warning"; // Yellow
        $stock_label = "Selling Fast!";
        $stock_label_class = "text-dark";
    } else {
        $bar_color = "bg-danger"; // Red
        $stock_label = "Almost Gone!";
        $stock_label_class = "text-danger fw-bold";
    }

    // --- EMPTY STATE HANDLING ---
    $btn_state = "btn-primary";
    $btn_text = "Add to Cart";
    $opacity = "1";

    if ($stock == 0) {
        $stock_label = "Stock Out (100% Sold)";
        $stock_label_class = "text-danger fw-bold";
        $sold_percent = 100; 
        $bar_color = "bg-danger"; 
        
        $btn_state = "disabled btn-secondary";
        $btn_text = "Out of Stock";
        $opacity = "0.7"; 
    }

    // --- 2. RATING & REVIEWS FETCHING ---
    $all_reviews = [];
    $total_stars = 0;
    $count = 0;

    // A. Fetch Product Reviews
    $prod_review_query = "
        SELECT pr.rating, pr.comment, c.first_name 
        FROM productreview pr
        JOIN orderconsistsproduct ocp ON pr.orderID = ocp.orderID
        JOIN customer c ON pr.customerID = c.customerID
        WHERE ocp.productID = '$prod_id'
        ORDER BY pr.productReviewID DESC";
    
    $prod_res = mysqli_query($con, $prod_review_query);
    if ($prod_res) {
        while ($row = mysqli_fetch_assoc($prod_res)) {
            $row['type'] = 'Product';
            $all_reviews[] = $row;
            $total_stars += $row['rating'];
            $count++;
        }
    }

    // B. Fetch Delivery Reviews
    $del_review_query = "
        SELECT dr.rating, dr.comment, 'Delivery Agent' as first_name
        FROM deliveryreview dr
        JOIN orderconsistsproduct ocp ON dr.orderID = ocp.orderID
        WHERE ocp.productID = '$prod_id'
        ORDER BY dr.deliveryReviewID DESC";

    $del_res = mysqli_query($con, $del_review_query);
    if ($del_res) {
        while ($row = mysqli_fetch_assoc($del_res)) {
            $row['type'] = 'Delivery';
            $all_reviews[] = $row;
        }
    }

    // Calculate Average Rating
    $avg_rating = ($count > 0) ? round($total_stars / $count, 1) : 0;

    // Generate Stars HTML
    $stars_html = "";
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $avg_rating) {
            $stars_html .= '<i class="fa fa-star text-warning"></i>'; 
        } elseif ($i - 0.5 <= $avg_rating) {
            $stars_html .= '<i class="fa fa-star-half-alt text-warning"></i>';
        } else {
            $stars_html .= '<i class="fa fa-star text-secondary" style="opacity:0.3;"></i>';
        }
    }

    // --- 3. HTML OUTPUT ---
    echo "
    <div class='col-md-4 mb-4'>
        <div class='card h-100 shadow-sm' style='opacity: $opacity; transition: 0.3s;'>
            <!-- Product Image -->
            <div style='height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #fff;'>
                <img src='../images/$prod_image' class='card-img-top' alt='$prod_name' style='max-height: 100%; width: auto;'>
            </div>
            
            <div class='card-body d-flex flex-column'>
                <!-- Header -->
                <div class='d-flex justify-content-between align-items-start mb-2'>
                    <h5 class='card-title text-truncate' style='max-width: 60%;' title='$prod_name'>$prod_name</h5>
                    <div class='text-end'>
                        <div class='small'>$stars_html</div>
                        <small class='text-muted' style='font-size: 0.75rem;'>($count Reviews)</small>
                    </div>
                </div>

                <!-- Description -->
                <p class='card-text flex-grow-1 text-secondary' style='font-size: 0.9rem; min-height: 40px;'>
                    " . substr($prod_desc, 0, 90) . "...
                </p>

                <!-- STOCK PROGRESS BAR -->
                <div class='mb-3'>
                    <div class='d-flex justify-content-between small mb-1'>
                        <span class='$stock_label_class'>$stock_label</span>
                        <small class='text-muted'>$stock left</small>
                    </div>
                    <div class='progress' style='height: 10px; background-color: #e9ecef; border-radius: 5px; overflow: hidden;'>
                        <div class='progress-bar $bar_color' role='progressbar' 
                             style='width: {$sold_percent}%' 
                             aria-valuenow='$sold_percent' aria-valuemin='0' aria-valuemax='100'>
                        </div>
                    </div>
                </div>

                <!-- Price & Button -->
                <div class='row align-items-center mb-3'>
                    <div class='col'>
                        <h5 class='mb-0 fw-bold text-dark'>৳$prod_price</h5>
                    </div>
                    <div class='col-auto'>
                        <a href='index.php?add_to_cart=$prod_id&customer_id=$cust_id' class='btn $btn_state btn-sm px-3'>
                            <i class='fa fa-shopping-cart'></i> $btn_text
                        </a>
                    </div>
                </div>

                <!-- REVIEWS SECTION -->
                <div class='border-top pt-2 mt-auto'>
                    <button class='btn btn-light btn-sm w-100 text-muted dropdown-toggle' type='button' data-bs-toggle='collapse' data-bs-target='#reviews-$prod_id'>
                        View Reviews (" . count($all_reviews) . ")
                    </button>
                    
                    <div class='collapse mt-2' id='reviews-$prod_id'>
                        <div class='card card-body p-2 bg-light border-0' style='max-height: 250px; overflow-y: auto;'>";
                            
                            if (count($all_reviews) > 0) {
                                foreach ($all_reviews as $rev) {
                                    $r_rating = $rev['rating'];
                                    $r_comment = htmlspecialchars($rev['comment']); 
                                    $r_name = htmlspecialchars($rev['first_name']);
                                    $r_type = $rev['type'];
                                    
                                    $badge = ($r_type == 'Product') ? "<span class='badge bg-primary ms-1' style='font-size:0.6em'>Product</span>" : "<span class='badge bg-info text-dark ms-1' style='font-size:0.6em'>Delivery</span>";

                                    $mini_stars = "";
                                    for ($k = 1; $k <= 5; $k++) {
                                        $mini_stars .= ($k <= $r_rating) ? "<i class='fa fa-star text-warning' style='font-size:0.6rem'></i>" : "<i class='fa fa-star text-muted' style='font-size:0.6rem; opacity:0.3'></i>";
                                    }

                                    echo "<div class='mb-2 border-bottom pb-2 bg-white p-2 rounded shadow-sm'>
                                            <div class='d-flex justify-content-between align-items-center'>
                                                <small class='fw-bold text-dark'>$r_name $badge</small>
                                                <span>$mini_stars</span>
                                            </div>
                                            <p class='mb-0 small text-secondary mt-1'>\"$r_comment\"</p>
                                          </div>";
                                }
                            } else {
                                echo "<small class='text-muted text-center d-block'>No reviews yet.</small>";
                            }
                            
                        echo "</div>
                    </div>
                </div>
            </div>
        </div>
    </div>";
}

// ============================================================================
// MAIN DISPLAY FUNCTIONS (UPDATED FOR PRICE SORT ONLY)
// ============================================================================

// Display all products on home-page
function display_products($cust_id)
{
    global $con;
    if (!isset($_GET['cat'])) {
        
        $order_clause = "ORDER BY rand()"; // Default
        
        if (isset($_GET['sort'])) {
            $sort = $_GET['sort'];
            if ($sort == 'price_low') {
                $order_clause = "ORDER BY price ASC";
            } elseif ($sort == 'price_high') {
                $order_clause = "ORDER BY price DESC";
            }
        }

        $select_prod = "SELECT * FROM product $order_clause";
        $result_prod = mysqli_query($con, $select_prod);
        
        if (mysqli_num_rows($result_prod) == 0) {
            echo "<div class='col-12'><h3 class='text-center text-danger'>No Products available!</h3></div>";
        }
        
        while ($row_prod = mysqli_fetch_assoc($result_prod)) {
            render_product_card($row_prod, $cust_id, $con);
        }
    }
}

// Display unique category products only
function display_cat_products($cust_id)
{
    global $con;
    if (isset($_GET['cat'])) {
        $cat_id = $_GET['cat'];
        $order_clause = ""; // Default
        
        if (isset($_GET['sort'])) {
            $sort = $_GET['sort'];
            if ($sort == 'price_low') {
                $order_clause = "ORDER BY price ASC";
            } elseif ($sort == 'price_high') {
                $order_clause = "ORDER BY price DESC";
            }
        }

        $select_prod = "SELECT * FROM product WHERE categoryID = $cat_id $order_clause";
        $result_prod = mysqli_query($con, $select_prod);
        
        if (mysqli_num_rows($result_prod) == 0) {
            echo "<div class='col-12'><h3 class='text-center text-danger'>No Products in this Category!</h3></div>";
        }
        
        while ($row_prod = mysqli_fetch_assoc($result_prod)) {
            render_product_card($row_prod, $cust_id, $con);
        }
    }
}

// Displaying products searched
function search_products($cust_id)
{
    global $con;
    if (isset($_GET['search_data'])) {
        $searched_word = $_GET['search_bar'];
        
        $order_clause = "";
        
        if (isset($_GET['sort'])) {
            $sort = $_GET['sort'];
            if ($sort == 'price_low') {
                $order_clause = "ORDER BY price ASC";
            } elseif ($sort == 'price_high') {
                $order_clause = "ORDER BY price DESC";
            }
        }

        $select_prod = "SELECT * FROM product WHERE name LIKE '%$searched_word%' $order_clause";
        $result_prod = mysqli_query($con, $select_prod);
        
        if (mysqli_num_rows($result_prod) == 0) {
            echo "<div class='col-12'><h3 class='text-center text-danger'>No results match your search!</h3></div>";
        }
        
        while ($row_prod = mysqli_fetch_assoc($result_prod)) {
            render_product_card($row_prod, $cust_id, $con);
        }
    }
}

// ============================================================================
// CART & UTILITY FUNCTIONS
// ============================================================================

function display_categories($cust_id) {
    global $con;
    $select_cat = "SELECT * FROM productCategory";
    $cat_result = mysqli_query($con, $select_cat);
    while ($row = mysqli_fetch_assoc($cat_result)) {
        $name = $row['name'];
        $id = $row['categoryID'];
        echo "<li class='nav-item'><a href='index.php?customer_id=$cust_id&cat=$id' class='nav-link text-light'>$name</a></li>";
    }
}

function add_to_Cart($cust_id)
{
    if (isset ($_GET['add_to_cart'])) {
        global $con;
        $prod_id = $_GET['add_to_cart'];
        $user_id = $cust_id; 
        
        // CHECK STOCK FIRST
        $stock_query = mysqli_query($con, "SELECT stock FROM product WHERE productID = '$prod_id'");
        $stock_row = mysqli_fetch_assoc($stock_query);
        
        if($stock_row['stock'] <= 0) {
             echo "<script>alert('Sorry! This product is currently Out of Stock.')</script>";
             echo "<script>window.open('index.php?customer_id=$cust_id', '_self')</script>";
             return;
        }

        $select_cart = "SELECT * FROM addstocart WHERE productID = '$prod_id' AND customerID = '$user_id'";
        $result_query = mysqli_query($con, $select_cart);
        
        if (mysqli_num_rows($result_query) > 0) {
            echo "<script> alert('Product already added to cart!') </script>";
            echo "<script> window.open('index.php?customer_id=$cust_id', '_self') </script>";
        } else {
            $insert_cart = "INSERT INTO addstocart (customerID, productID, quantity) VALUES ('$user_id', '$prod_id', 1)";
            $result_cart = mysqli_query($con, $insert_cart);
            if ($result_cart) {
                echo "<script>alert('Product added to cart successfully!')</script>";
                echo "<script>window.open('index.php?customer_id=$cust_id', '_self')</script>";
            }
        }
    }
}

function cart_item($cust_id)
{
    global $con;
    $user_id = $cust_id; 
    $select_cart = "SELECT * FROM addstocart WHERE customerID = '$user_id'";
    $result_cart = mysqli_query($con, $select_cart);
    $count_items = mysqli_num_rows($result_cart);
    echo $count_items;
}

function cart_total_item($cust_id)
{
    global $con;
    $user_id = $cust_id; 
    $select_cart = "SELECT * FROM addstocart WHERE customerID = '$user_id'";
    $result_cart = mysqli_query($con, $select_cart);
    $count_items = mysqli_num_rows($result_cart);
    return $count_items;
}

function total_cart($cust_id)
{
    global $con;
    $user_id = $cust_id; 
    $total = 0;
    $select_cart = "SELECT * FROM addstocart WHERE customerID = '$user_id'";
    $result_cart = mysqli_query($con, $select_cart);
    while ($row_cart = mysqli_fetch_assoc($result_cart)) {
        $prod_id = $row_cart['productID'];
        $prod_qty = $row_cart['quantity'];
        $select_prod = "SELECT price FROM product WHERE productID = '$prod_id'";
        $result_prod = mysqli_query($con, $select_prod);
        $row_prod = mysqli_fetch_assoc($result_prod);
        $prod_price = $row_prod['price'];
        $total += $prod_price * $prod_qty;
    }
    return $total;
}

function remove_cart($cust_id)
{
    if (isset ($_GET['remove_cart'])) {
        global $con;
        $prod_id = $_GET['remove_cart'];
        $user_id = $cust_id; 
        $delete_cart = "DELETE FROM addstocart WHERE productID = '$prod_id' AND customerID = '$user_id'";
        $result_cart = mysqli_query($con, $delete_cart);
        if ($result_cart) {
            echo "<script>alert('Product removed from cart successfully!')</script>";
            echo "<script>window.open('index.php?customer_id=$cust_id', '_self')</script>";
        }
    }
}

function show_cart($cust_id)
{
    global $con;
    $user_id = $cust_id; 
    $select_cart = "SELECT * FROM addstocart WHERE customerID = '$user_id'";
    $result_cart = mysqli_query($con, $select_cart);
    $num_of_rows = mysqli_num_rows($result_cart);
    if ($num_of_rows == 0) {
        echo "<h2 class='text-center text-danger'>Cart is Empty!</h2>";
    }
    while ($row_cart = mysqli_fetch_assoc($result_cart)) {
        $prod_id = $row_cart['productID'];
        $prod_qty = $row_cart['quantity'];
        $select_prod = "SELECT * FROM product WHERE productID = '$prod_id'";
        $result_prod = mysqli_query($con, $select_prod);
        while ($row_prod = mysqli_fetch_assoc($result_prod)) {
            $prod_name = $row_prod['name'];
            $prod_image = $row_prod['prod_image'];
            $prod_price = $row_prod['price'];
            echo "<div class='card mb-2'>
                    <div class='card-body p-2'>
                        <div class='row align-items-center'>
                            <div class='col-md-3'>
                                <img src='../images/$prod_image' class='img-fluid rounded' alt='$prod_name'>
                            </div>
                            <div class='col-md-9'>
                                <h6 class='mb-0'>$prod_name</h6>
                                <p class='mb-1'>Price: <span style='font-weight:bold;'>৳</span>$prod_price</p>
                                <div class='d-flex justify-content-between align-items-center'>
                                    <div class='btn-group btn-group-sm'>
                                        <a href='index.php?update_qnt=$prod_id&update_val=-1&customer_id=$cust_id' class='btn btn-dark'>-</a>
                                        <button class='btn btn-outline-dark disabled'>$prod_qty</button>
                                        <a href='index.php?update_qnt=$prod_id&update_val=1&customer_id=$cust_id' class='btn btn-dark'>+</a>
                                    </div>
                                    <a href='index.php?remove_cart=$prod_id&customer_id=$cust_id' class='btn btn-danger btn-sm'>Remove</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>";
        }
    }
}

function wallet($cust_id)
{
    global $con;
    $user_id = $cust_id; 
    $select_wallet = "SELECT * FROM wallet where customerID = '$user_id'";
    $result_wallet = mysqli_query($con, $select_wallet);
    $row_wallet = mysqli_fetch_assoc($result_wallet);
    $wallet = $row_wallet['balance'];
    return $wallet;
}

function updateCart($cust_id)
{
    if (isset ($_GET['update_qnt'])) {
        global $con;
        $prod_id = $_GET['update_qnt'];
        $update_val = $_GET['update_val'];
        $user_id = $cust_id; 
        $select_cart = "SELECT * FROM addstocart WHERE productID = '$prod_id' AND customerID = '$user_id'";
        $result_cart = mysqli_query($con, $select_cart);
        $row_cart = mysqli_fetch_assoc($result_cart);
        $prod_qty = $row_cart['quantity'];
        $new_qty = $prod_qty + $update_val;
        if ($new_qty < 1) {
            echo "<script>alert('Quantity cannot be less than 1! Click on Remove to remove the product from cart.')</script>";
            echo "<script>window.open('index.php?customer_id=$cust_id', '_self')</script>";
        }
        $update_cart = "UPDATE addstocart SET quantity = '$new_qty' WHERE productID = '$prod_id' AND customerID = '$user_id'";
        $result_update = mysqli_query($con, $update_cart);
        if ($result_update) {
            echo "<script>alert('Cart updated successfully!')</script>";
            echo "<script>window.open('index.php?customer_id=$cust_id', '_self')</script>";
        }
    }
}

function check_stock($cust_id)
{
    global $con;
    $stock_query = "SELECT a.productID, a.quantity, p.name, p.stock FROM addsToCart a INNER JOIN product p ON a.productID = p.productID WHERE a.customerID = $cust_id;";
    $stock_result = mysqli_query($con, $stock_query);
    if (mysqli_num_rows($stock_result) > 0) {
        while ($row = mysqli_fetch_assoc($stock_result)) {
            if ($row['quantity'] > $row['stock']) {
                return $row['name'];
            }
        }
    }
    return true;
}

// ============================================================================
// ADMIN: VIEW PENDING ORDERS (Kept from previous)
// ============================================================================
function viewPendingOrders($admin_id)
{
    global $con;
    $order_query = "SELECT * FROM `order` WHERE status = 'Confirmed' ORDER BY orderID DESC;";
    $order_result = mysqli_query($con, $order_query);

    if (mysqli_num_rows($order_result) == 0) {
        echo "<h2 class='text-center text-success'> There are NO Pending Orders in the Store right now! </h2>";
    } else {
        ?>
        <div class="container my-3">
            <h2 class='text-center text-danger my-3'>Pending Orders</h2>
            <div class="table-responsive">
                <table class='table table-bordered mt-4'>
                    <thead class='table-info text-center text-white'>
                        <tr>
                            <th>Order ID</th>
                            <th>Transaction ID</th> 
                            <th>Customer Name</th>
                            <th>Product Details</th> 
                            <th>Order Cost</th>
                            <th>Address</th>
                            <th>Placed On</th>
                            <th>Agent</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class='table-secondary text-white'>
                        <?php
                        while ($row = mysqli_fetch_assoc($order_result)) {
                            $order_id = $row['orderID'];
                            $transaction_id = isset($row['transaction_id']) ? $row['transaction_id'] : 'N/A';
                            $order_location = $row['location'];
                            $order_price = $row['total_price'];
                            $order_time = $row['time'];
                            $order_custID = $row['customerID'];
                            $order_agentID = $row['agentID'];
                            
                            $get_cust = "SELECT * FROM customer WHERE customerID = $order_custID;";
                            $result_cust = mysqli_query($con, $get_cust);
                            $row_cust = mysqli_fetch_assoc($result_cust);
                            $cust_name = $row_cust['first_name'] . ' ' . $row_cust['last_name'];

                            $get_agent = "SELECT * FROM deliveryAgent WHERE agentID = $order_agentID;";
                            $result_agent = mysqli_query($con, $get_agent);
                            $row_agent = mysqli_fetch_assoc($result_agent);
                            $agent_name = $row_agent['first_name'] . ' ' . $row_agent['last_name'];

                            $product_query = "SELECT p.name, ocp.quantity FROM orderConsistsProduct ocp JOIN product p ON ocp.productID = p.productID WHERE ocp.orderID = '$order_id'";
                            $result_products = mysqli_query($con, $product_query);
                            ?>
                            <tr class='text-center align-middle'>
                                <td><strong>#<?php echo "$order_id"; ?></strong></td>
                                <td><span class="badge bg-light text-dark border"><?php echo $transaction_id; ?></span></td>
                                <td><?php echo "$cust_name"; ?></td>
                                <td class="text-start">
                                    <ul style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <?php 
                                        if(mysqli_num_rows($result_products) > 0) {
                                            while($prod = mysqli_fetch_assoc($result_products)){
                                                echo "<li>• " . htmlspecialchars($prod['name']) . " <span class='badge bg-info rounded-pill text-dark' style='font-size:0.7em;'>x" . $prod['quantity'] . "</span></li>";
                                            }
                                        } else {
                                            echo "<li class='text-muted small'>No products found</li>";
                                        }
                                        ?>
                                    </ul>
                                </td>
                                <td><span style='font-weight:bold; color:#000; font-size:1.2em;'>৳<?php echo "$order_price"; ?></span></td>
                                <td style="font-size: 0.9em;"><?php echo "$order_location"; ?></td>
                                <td style="font-size: 0.9em;"><?php echo "$order_time"; ?></td>
                                <td><?php echo "$agent_name"; ?></td>
                                <td>
                                    <form action='index.php?admin_id=<?php echo "$admin_id"; ?>&dispatch_order&order_id=<?php echo "$order_id"; ?>' method="post">
                                        <button type="submit" class="btn btn-info btn-sm fw-bold px-3" name="ship_order">Dispatch</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }
}

// ============================================================================
// AGENT: VIEW DELIVERING ORDERS (Kept from previous)
// ============================================================================
function viewDeliveringOrders($agent_id)
{
    global $con;
    $order_query = "SELECT * FROM `order` WHERE status = 'Confirmed' AND agentID = '$agent_id' ORDER BY orderID DESC;";
    $result_get = mysqli_query($con, $order_query);
    
    if (mysqli_num_rows($result_get) != 0) {
        echo "<div class='alert alert-warning text-center mx-5 mt-4' role='alert'>
                <h4 class='alert-heading'><i class='fa fa-bell'></i> New Order Assigned!</h4>
                <p>You have been assigned an order. Please reach the store to pick it up.</p>
              </div>";
    } else {
        $order_query = "SELECT * FROM `order` WHERE status = 'Packed and Shipped' AND agentID = '$agent_id' ORDER BY orderID DESC;";
        $order_result = mysqli_query($con, $order_query);
        
        if (mysqli_num_rows($order_result) == 0) {
            echo "<h2 class='text-center text-success mt-5'> No pending deliveries right now. </h2>";
        } else {
            ?>
            <div class="container my-3">
                <h2 class='text-center text-danger my-3'>Deliver Orders</h2>
                <div class="table-responsive">
                    <table class='table table-bordered mt-4'>
                        <thead class='table-info text-center text-white'>
                            <tr>
                                <th>Order ID</th>
                                <th>Transaction ID</th>
                                <th>Customer Name</th>
                                <th>Product Details</th> 
                                <th>Amount to Collect</th> 
                                <th>Address</th>
                                <th>Placed on</th>
                                <th>Your Earning</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class='table-secondary text-white'>
                            <?php
                            while ($row = mysqli_fetch_assoc($order_result)) {
                                $order_id = $row['orderID'];
                                $transaction_id = isset($row['transaction_id']) ? $row['transaction_id'] : 'N/A';
                                $order_location = $row['location'];
                                $order_price = $row['total_price'];
                                $order_time = $row['time'];
                                $order_custID = $row['customerID'];
                                $order_agentPayment = $row['agentPayment'];
                                
                                $get_cust = "SELECT * FROM customer WHERE customerID = $order_custID;";
                                $result_cust = mysqli_query($con, $get_cust);
                                $row_cust = mysqli_fetch_assoc($result_cust);
                                $cust_name = $row_cust['first_name'] . ' ' . $row_cust['last_name'];

                                $product_query = "SELECT p.name, ocp.quantity FROM orderConsistsProduct ocp JOIN product p ON ocp.productID = p.productID WHERE ocp.orderID = '$order_id'";
                                $result_products = mysqli_query($con, $product_query);
                                ?>
                                <tr class='text-center align-middle'>
                                    <td><strong>#<?php echo "$order_id"; ?></strong></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $transaction_id; ?></span></td>
                                    <td><?php echo "$cust_name"; ?></td>
                                    <td class="text-start">
                                        <ul style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                            <?php 
                                            if(mysqli_num_rows($result_products) > 0) {
                                                while($prod = mysqli_fetch_assoc($result_products)){
                                                    echo "<li>• " . htmlspecialchars($prod['name']) . " <span class='badge bg-warning rounded-pill text-dark' style='font-size:0.7em;'>x" . $prod['quantity'] . "</span></li>";
                                                }
                                            } else {
                                                echo "<li class='text-muted small'>No products found</li>";
                                            }
                                            ?>
                                        </ul>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="small text-dark">Collect Cash:</span>
                                            <span style='font-weight:bold; color:#000; font-size:1.2em;'>৳<?php echo "$order_price"; ?></span>
                                        </div>
                                    </td>
                                    <td style="font-size: 0.9em;"><?php echo "$order_location"; ?></td>
                                    <td style="font-size: 0.9em;"><?php echo "$order_time"; ?></td>
                                    <td><span style='font-weight:bold; color:#28a745; font-size:1.2em;'>৳<?php echo "$order_agentPayment"; ?></span></td>
                                    <td>
                                        <form action='index.php?agent_id=<?php echo "$agent_id"; ?>&deliver_order&order_id=<?php echo "$order_id"; ?>' method="post">
                                            <button type="submit" class="btn btn-info btn-sm fw-bold px-3" name="ship_order">Deliver Order</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
        }
    }
}

function displayStatus($agent_id)
{
    global $con;
    $get_agent = "SELECT * FROM deliveryAgent WHERE agentID = $agent_id;";
    $result_get = mysqli_query($con, $get_agent);
    $row_agent = mysqli_fetch_assoc($result_get);
    $current_status = $row_agent['availabilityStatus'];
}
?>