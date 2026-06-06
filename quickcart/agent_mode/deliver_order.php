<?php
// Ensure DB connection is available
// include('../includes/connect.php'); // Uncomment if testing standalone

// Initialize variables
$order_id_display = "";
$cust_name = "";
$order_location = "";
$order_time = "";
$order_agentPayment = 0;

if (isset($_GET['deliver_order']) && isset($_GET['agent_id']) && isset($_GET['order_id'])) {
    $agent_id = $_GET['agent_id'];
    $order_id = $_GET['order_id'];

    // 1. Fetch Order Details
    // Using backticks `order` because 'order' is a reserved SQL keyword
    $order_query = "SELECT * FROM `order` WHERE orderID = '$order_id'";
    $order_result = mysqli_query($con, $order_query);
    
    if (mysqli_num_rows($order_result) > 0) {
        $row = mysqli_fetch_assoc($order_result);
        $order_id_display = $row['orderID'];
        $order_location = $row['location'];
        $order_time = $row['time'];
        $order_custID = $row['customerID'];
        // Use the commission amount stored in the order table
        $order_agentPayment = $row['agentPayment']; 

        // 2. Fetch Customer Details
        $get_cust = "SELECT * FROM customer WHERE customerID = $order_custID";
        $result_get = mysqli_query($con, $get_cust);
        $row_cust = mysqli_fetch_assoc($result_get);
        
        $cust_fname = $row_cust['first_name'];
        $cust_lname = $row_cust['last_name'];
        $cust_name = $cust_fname . ' ' . $cust_lname;
    }
}
?>

<div class="container mt-3">
    <h2 class="text-center text-info">Deliver Order</h2>
    
    <div class="card w-50 m-auto shadow-sm mt-4">
        <div class="card-body">
            <h5 class="my-3">Order ID: <span class="fw-bold"><?php echo $order_id_display; ?></span></h5>
            <h5 class="my-3">Customer: <span class="fw-bold"><?php echo $cust_name; ?></span></h5>
            <h5 class="my-3">Address: <span class="fw-bold"><?php echo $order_location; ?></span></h5>
            <h5 class="my-3">Placed On: <span class="fw-bold"><?php echo $order_time; ?></span></h5>
            <hr>
            <h4 class="my-3 text-success text-center">
                Your Earning: ৳<?php echo number_format($order_agentPayment, 2); ?>
            </h4>

            <form action="" method="post">
                <!-- Pass IDs as hidden fields to ensure POST has access to them -->
                <input type="hidden" name="h_order_id" value="<?php echo $order_id; ?>">
                <input type="hidden" name="h_agent_id" value="<?php echo $agent_id; ?>">
                <input type="hidden" name="h_amount" value="<?php echo $order_agentPayment; ?>">
                
                <div class="d-grid gap-2 mt-4">
                    <input type="submit" name="submit_deliver" class="btn btn-info text-white fw-bold" value="Confirm Delivery & Collect Cash">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- PROCESS DELIVERY & PAYMENT LOGIC -->
<?php
if (isset($_POST['submit_deliver'])) {
    
    $p_order_id = $_POST['h_order_id'];
    $p_agent_id = $_POST['h_agent_id'];
    $p_amount = $_POST['h_amount']; // The earning amount

    // START TRANSACTION (Ensures all updates happen or none happen)
    mysqli_begin_transaction($con);

    try {
        // 1. Update Agent Availability
        // Using 'deliveryagent' based on your screenshot
        $update_agent = "UPDATE deliveryagent SET availabilityStatus = 'Available' WHERE agentID = '$p_agent_id'";
        if (!mysqli_query($con, $update_agent)) {
            throw new Exception("Error updating agent status");
        }

        // 2. Update Wallet (Add Balance & Add to Lifetime Earning)
        $update_wallet = "UPDATE delivery_agent_wallet 
                          SET earning_balance = earning_balance + $p_amount, 
                              earning_total = earning_total + $p_amount 
                          WHERE agentID = '$p_agent_id'";
        if (!mysqli_query($con, $update_wallet)) {
            throw new Exception("Error updating wallet balance");
        }

        // 3. Update Order Status
        $update_order = "UPDATE `order` SET status = 'Delivered' WHERE orderID = '$p_order_id'";
        if (!mysqli_query($con, $update_order)) {
            throw new Exception("Error updating order status");
        }

        // 4. LOG TRANSACTION (The Missing Link!)
        // This inserts the record so it shows up in your new Wallet History page
        $tx_id = "EARN-" . date('ymd') . "-AG" . $p_agent_id . "-" . rand(1000, 9999);
        $details = "Commission for Order #" . $p_order_id;

        $log_tx = "INSERT INTO agent_wallet_transactions 
                   (agent_tx_id, agent_id, order_id, amount, type, method, details, status) 
                   VALUES 
                   ('$tx_id', '$p_agent_id', '$p_order_id', '$p_amount', 'commission', 'System', '$details', 'completed')";
        
        if (!mysqli_query($con, $log_tx)) {
            throw new Exception("Error logging transaction");
        }

        // 5. Commit Changes
        mysqli_commit($con);

        echo "<script>alert('Order Delivered Successfully! ৳$p_amount added to your wallet.'); window.location.href = 'index.php?agent_id=" . $p_agent_id . "&home';</script>";

    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>alert('Failed to process delivery. " . $e->getMessage() . "');</script>";
    }
}
?>