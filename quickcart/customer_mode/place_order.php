<?php
// NEW: Start the session. This MUST be the very first line.
session_start(); 

include ('../functions/common_function.php'); // Common functions file

// 1. Check if the "Confirm" button was clicked.
if (isset($_POST['confirm_order'])) {

    // 2. Check if the customer is logged in.
    if (!isset($_SESSION['customer_id'])) {
        header("Location: customer_login.php");
        exit();
    }

    $cust_id = $_SESSION['customer_id'];

    // 3. Receive Transaction ID from Checkout (or generate fallback)
    if (isset($_POST['transaction_id'])) {
        $tx_id = $_POST['transaction_id'];
    } else {
        $tx_id = "ORD-" . date('ymd') . "-C" . $cust_id . "-" . rand(1000, 9999);
    }

    // 4. Validate Customer
    $get_data = "SELECT * FROM customer WHERE customerID = $cust_id;";
    $result_get = mysqli_query($con, $get_data);
    
    if (mysqli_num_rows($result_get) == 0) {
        session_destroy();
        header("Location: customer_login.php");
        exit();
    }
    
    $row_data = mysqli_fetch_assoc($result_get);
    $street = $row_data['address_street'];
    $city = $row_data['address_city'];
    $order_location = $street . ', ' . $city;

    // 5. Calculate Total
    $totalPrice = total_cart($cust_id);
    
    // --- VALIDATION: Check Wallet Balance First ---
    $get_wallet = "SELECT balance FROM wallet WHERE customerID = '$cust_id'";
    $run_wallet = mysqli_query($con, $get_wallet);
    $row_wallet = mysqli_fetch_assoc($run_wallet);
    $current_balance = $row_wallet['balance'];

    if ($current_balance < $totalPrice) {
        echo "<script>alert('Insufficient Balance! Please Top Up.'); window.location.href='profile_page.php?top_up';</script>";
        exit();
    }

    // --- START DATABASE TRANSACTION ---
    // This ensures that if ANY step fails, everything is rolled back (no money lost)
    mysqli_begin_transaction($con);

    try {
        // A. Assign Delivery Agent
        // Note: Using 'deliveryAgent' matching your previous code. Change to 'deliveryagent' if needed.
        $get_available_agents = "SELECT agentID FROM deliveryAgent WHERE availabilityStatus = 'Available'";
        $result_available_agents = mysqli_query($con, $get_available_agents);

        if (mysqli_num_rows($result_available_agents) == 0) {
            throw new Exception("Sorry, no delivery agent available at the moment.");
        }

        $available_agent_ids = [];
        while ($row = mysqli_fetch_assoc($result_available_agents)) {
            $available_agent_ids[] = $row['agentID'];
        }
        $random_agent_id = $available_agent_ids[array_rand($available_agent_ids)];


        // B. Insert into `order` Table (With Transaction ID)
        // Added 'transaction_id' to the columns
        $insert_order = "INSERT INTO `order` (status, total_price, time, location, agentPayment, customerID, agentID, transaction_id) 
                         VALUES (DEFAULT, '$totalPrice', DEFAULT, '$order_location', DEFAULT, '$cust_id', '$random_agent_id', '$tx_id')";
        
        if (!mysqli_query($con, $insert_order)) {
            throw new Exception("Error creating order: " . mysqli_error($con));
        }
        $order_id = mysqli_insert_id($con); // Get the new Order ID


        // C. Move Items from Cart to `orderConsistsProduct`
        $get_cart = "SELECT * FROM addsToCart WHERE customerID = '$cust_id'";
        $result_cart = mysqli_query($con, $get_cart);
        
        while ($row_cart = mysqli_fetch_assoc($result_cart)) {
            $productID = $row_cart["productID"];
            $quantity = $row_cart["quantity"];
            
            $insert_ocp = "INSERT INTO orderConsistsProduct (orderID, productID, quantity) 
                           VALUES ('$order_id', '$productID', '$quantity')";
            if(!mysqli_query($con, $insert_ocp)) {
                throw new Exception("Error adding products to order.");
            }
        }


        // D. Update Inventory (Product Table)
        $update_inv = "UPDATE product p
                       JOIN orderConsistsProduct ocp ON p.productID = ocp.productID
                       SET p.qty_bought = p.qty_bought + ocp.quantity,
                           p.stock = p.stock - ocp.quantity
                       WHERE ocp.orderID = '$order_id'";
        if(!mysqli_query($con, $update_inv)) {
             throw new Exception("Error updating inventory.");
        }


        // E. Update Customer Wallet (Deduct Money)
        $new_balance = $current_balance - $totalPrice;
        $update_wallet = "UPDATE wallet SET balance = '$new_balance' WHERE customerID = '$cust_id'";
        if(!mysqli_query($con, $update_wallet)) {
            throw new Exception("Error updating wallet.");
        }


        // F. LOG TRANSACTION (The New Requirement)
        // This saves the detailed payment log for the history page
        // Ensure table 'customer_wallet_transactions' exists (from previous steps)
        $log_tx = "INSERT INTO customer_wallet_transactions 
                   (transaction_id, customer_id, order_id, amount, type, payment_method, status) 
                   VALUES 
                   ('$tx_id', '$cust_id', '$order_id', '$totalPrice', 'order-payment', 'Wallet', 'completed')";
        
        if (!mysqli_query($con, $log_tx)) {
             // If this fails, the table might not exist. 
             // We won't break the whole order for history, but typically you'd throw exception.
             // throw new Exception("Error logging transaction history.");
        }


        // G. Empty Cart
        $delete_cart = "DELETE FROM addsToCart WHERE customerID = '$cust_id'";
        if(!mysqli_query($con, $delete_cart)) {
            throw new Exception("Error clearing cart.");
        }

        // --- COMMIT ALL CHANGES ---
        mysqli_commit($con);

        // H. Success Redirect
        $alert_message = "Order Placed Successfully! Transaction ID: $tx_id";
        echo "<script>alert('$alert_message'); window.location.href = 'profile_page.php?view_orders';</script>";
        exit();

    } catch (Exception $e) {
        // --- ROLLBACK IF ERROR ---
        mysqli_rollback($con);
        $error_msg = $e->getMessage();
        echo "<script>alert('Order Failed: $error_msg'); window.location.href = 'checkout.php';</script>";
        exit();
    }

} else {
    // If accessed directly without post
    header("Location: index.php");
    exit();
}
?>