<?php
// NEW: This is one single, efficient query to get all data at once.
// Assuming 'order' table has columns: orderID, location, total_price, time, agentPayment, status, customerID, agentID, transaction_id
// Assuming 'customer' table has: customerID, first_name, last_name
// Assuming 'deliveryAgent' table has: agentID, first_name, last_name
// Assuming 'orderconsistsproduct' table links orderID and productID
// Assuming 'product' table has: productID, name

$fetch_orders = "SELECT 
                    o.orderID, 
                    o.location, 
                    o.total_price, 
                    o.time, 
                    o.agentPayment, 
                    o.status,
                    o.transaction_id, -- Make sure this column exists in your 'order' table
                    c.first_name AS cust_fname, 
                    c.last_name AS cust_lname,
                    da.first_name AS agent_fname, 
                    da.last_name AS agent_lname,
                    -- This line combines all product names for an order into one field
                    GROUP_CONCAT(p.name SEPARATOR ',<br>') AS product_names
                FROM 
                    `order` o
                -- Join all the tables we need
                JOIN 
                    customer c ON o.customerID = c.customerID
                JOIN 
                    deliveryAgent da ON o.agentID = da.agentID
                JOIN 
                    orderconsistsproduct ocp ON o.orderID = ocp.orderID
                JOIN 
                    product p ON ocp.productID = p.productID
                -- Group by orderID to get one row per order
                GROUP BY 
                    o.orderID
                ORDER BY 
                    o.orderID DESC;";

$result_fetch = mysqli_query($con, $fetch_orders);
$num_of_rows = mysqli_num_rows($result_fetch);

if ($num_of_rows == 0) {
    echo "<h2 class = 'text-center text-danger'> No Orders have been placed! </h2>";
} else {
    ?>
    <h2 class="text-center text-success">All Orders</h2>
    <table class="table table-bordered mt-5">
        <thead class="table-info text-center text-white">
            <tr>
                <th>Order ID</th>
                <th>Transaction ID</th> <!-- NEW Column -->
                <th>Customer Name</th>
                <th>Order Cost</th>
                <th>Products</th>
                <th>Delivered to Address</th>
                <th>Order Placed on</th>
                <th>Delivery Agent Name</th>
                <th>Delivery Agent Payment</th>
                <th>Order Status</th>
            </tr>
        </thead>
        <tbody class="table-secondary text-white">
            <?php
            // NEW: We just loop through our single, efficient query result
            while ($fetch_row = mysqli_fetch_assoc($result_fetch)) {
                $order_id = $fetch_row["orderID"];
                $transaction_id = isset($fetch_row["transaction_id"]) ? $fetch_row["transaction_id"] : 'N/A'; // Check if column exists/is populated
                $order_location = $fetch_row["location"];
                $order_price = $fetch_row["total_price"];
                $order_time = $fetch_row["time"];
                $order_agentPayment = $fetch_row["agentPayment"];
                $order_status = $fetch_row["status"];
                
                // NEW: Get all data from the single query
                $cust_fname = $fetch_row['cust_fname'];
                $cust_lname = $fetch_row['cust_lname'];
                $agent_fname = $fetch_row['agent_fname'];
                $agent_lname = $fetch_row['agent_lname'];
                $product_names = $fetch_row['product_names']; // The new variable

                // Check customer last_name
                if ($cust_lname === null) {
                    $cust_name = $cust_fname;
                } else {
                    $cust_name = $cust_fname . ' ' . $cust_lname;
                }
                
                // Check agent last_name
                if ($agent_lname === null) {
                    $agent_name = $agent_fname;
                } else {
                    $agent_name = $agent_fname . ' ' . $agent_lname;
                }
                ?>
                <tr class='text-center align-middle'>
                    <td>
                        <?php echo "$order_id"; ?>
                    </td>
                    <td> <!-- NEW: Display Transaction ID -->
                        <span class="badge bg-light text-dark border">
                            <?php echo "$transaction_id"; ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        // NEW: No query needed, just echo the variable
                        echo "$cust_name";
                        ?>
                    </td>
                    <td>
                        <?php echo "৳$order_price"; ?>
                    </td>
                    <!-- NEW: Display the product names -->
                    <td class='text-start'>
                        <?php echo "$product_names"; ?>
                    </td>
                    <td>
                        <?php echo "$order_location"; ?>
                    </td>
                    <td>
                        <?php echo "$order_time"; ?>
                    </td>
                    <td>
                        <?php
                        // NEW: No query needed, just echo the variable
                        echo "$agent_name";
                        ?>
                    </td>
                    <td>
                        <?php echo "৳$order_agentPayment"; ?>
                    </td>
                    <td>
                        <?php echo "$order_status"; ?>
                    </td>
                </tr>
                <?php
            }
            ?>

        </tbody>
    </table>
    <?php
}
?>