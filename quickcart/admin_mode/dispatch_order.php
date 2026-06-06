<?php
// CRITICAL SECURITY FIX:
// We must check if the admin is logged in.
// This assumes your main 'index.php' has already started the session.
// $admin_id is now securely defined from index.php's session check.
if (!isset($admin_id)) {
    echo "<h3 class='text-center text-danger'>SECURITY ERROR: Admin not logged in.</h3>";
    return; // Stop the file
}

// SECURE CHECK: We no longer check for $_GET['admin_id']
if (isset ($_GET['dispatch_order']) && isset ($_GET['order_id'])) {
    
    $order_id = $_GET['order_id'];
    
    // --- SECURE PREPARED STATEMENT (Query 1) ---
    $stmt_order = mysqli_prepare($con, "SELECT * FROM `order` WHERE status = 'Confirmed' AND orderID = ?;");
    mysqli_stmt_bind_param($stmt_order, "i", $order_id);
    mysqli_stmt_execute($stmt_order);
    $order_result = mysqli_stmt_get_result($stmt_order);
    
    if(mysqli_num_rows($order_result) == 0) {
        echo "<h3 class='text-danger text-center'>Order not found or has already been dispatched.</h3>";
        return; // Stop the file
    }

    $row = mysqli_fetch_assoc($order_result);
    $order_location = $row['location'];
    $order_price = $row['total_price'];
    $order_time = $row['time'];
    $order_custID = $row['customerID'];
    $order_agentID = $row['agentID'];
    $order_status = $row['status'];
    // We fetch this, but we will overwrite it (this is part of the bug fix)
    $order_agentPayment = $row['agentPayment']; 

    // --- Get Customer Name (Query 2) ---
    $stmt_cust = mysqli_prepare($con, "SELECT first_name, last_name FROM customer WHERE customerID = ?;");
    mysqli_stmt_bind_param($stmt_cust, "i", $order_custID);
    mysqli_stmt_execute($stmt_cust);
    $result_cust = mysqli_stmt_get_result($stmt_cust);
    $row_cust = mysqli_fetch_assoc($result_cust);
    
    $cust_fname = $row_cust['first_name'];
    $cust_lname = $row_cust['last_name'];
    $cust_name = $cust_lname === null ? $cust_fname : $cust_fname . ' ' . $cust_lname;

    // --- Get Agent Name (Query 3) ---
    $stmt_agent = mysqli_prepare($con, "SELECT first_name, last_name FROM deliveryAgent WHERE agentID = ?;");
    mysqli_stmt_bind_param($stmt_agent, "i", $order_agentID);
    mysqli_stmt_execute($stmt_agent);
    $result_agent = mysqli_stmt_get_result($stmt_agent);
    $row_agent = mysqli_fetch_assoc($result_agent);    

    $agent_fname = $row_agent['first_name'];
    $agent_lname = $row_agent['last_name'];
    $agent_name = $agent_lname === null ? $agent_fname : $agent_fname . ' ' . $agent_lname;
}
?>

<div class="container mt-3">
    <h2 class="text-center">Dispatch Order</h2>
    <h5 class="w-50 m-auto my-4"> Order ID: <?php echo htmlspecialchars($order_id); ?></h5>
    <h5 class="w-50 m-auto my-4"> Customer Name: <?php echo htmlspecialchars($cust_name); ?></h5>
    <h5 class="w-50 m-auto my-4"> Order Cost: <?php echo "৳" . htmlspecialchars($order_price); ?></h5>    
    <h5 class="w-50 m-auto my-4"> Delivered to Address: <?php echo htmlspecialchars($order_location); ?></h5>
    <h5 class="w-50 m-auto my-4"> Order Placed on: <?php echo htmlspecialchars($order_time); ?></h5>
    <h5 class="w-50 m-auto my-4"> Deliver Agent Name: <?php echo htmlspecialchars($agent_name); ?></h5>

    <form action="" method="post">
    <!-- deciding agent's payment for this particular delivery -->
    <div class="form-outline mb-4 w-50 m-auto">
            <label for="agentPrice" class="form-label">Agent Payment for this Delivery</label>
            <input type="number" name="agentPrice" id="agentPrice"  class="form-control"
                placeholder="Enter Amount (This will go directly to Delivery agent)" autocomplete="off" required="required" min="0" />
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <input type="submit" name="submit_dispatch" class="btn btn-info mb-3 px-3" value="Dispatch Order">
        </div>
    </form>
</div>

<!-- updating order's details in the database -->
<?php
if (isset ($_POST['submit_dispatch'])) { 
    $agentPrice = $_POST['agentPrice']; // This is 50

    // ---
    // THE BUG FIX IS HERE:
    // We are SETTING the payment to the new price, not ADDING to it.
    $agentPayment = $agentPrice;
    // ---

    // REMOVED: $safe_mode_query = "SET SQL_SAFE_UPDATES = 0;"; (This is not needed and unsafe)

    // --- SECURE PREPARED STATEMENT (Query 4) ---
    $stmt_update = mysqli_prepare($con, "UPDATE `order` SET status = 'Packed and Shipped', agentPayment = ? WHERE orderID = ?;");
    // "di" = double (for price), integer (for id)
    mysqli_stmt_bind_param($stmt_update, "di", $agentPayment, $order_id);
    $result_update = mysqli_stmt_execute($stmt_update);

    if ($result_update) {
        // SECURE REDIRECT: We no longer pass $admin_id in the URL
        echo "<script>alert('Order has been shipped successfully.'); window.location.href = 'index.php?home';</script>";
    } else {
        echo "<script>alert('Error: Could not dispatch order.');</script>";
    }
}
?>