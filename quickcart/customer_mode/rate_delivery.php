<?php
// The $cust_id and $cust_name variables are already defined and available 
// from the parent 'profile_page.php' file, which includes this file.

// NEW: This is one single, efficient query to get all data at once.
$fetch_orders = "SELECT 
                    o.orderID, 
                    o.time, 
                    o.agentID,
                    dr.comment, 
                    dr.rating, 
                    dr.tip,
                    da.first_name,
                    da.last_name,
                    -- This line combines all product names for an order into one field
                    GROUP_CONCAT(p.name SEPARATOR ',<br>') AS product_names
                FROM 
                    `order` o
                -- Join to get agent name
                JOIN 
                    deliveryAgent da ON o.agentID = da.agentID
                -- Left Join to get review (if it exists)
                LEFT JOIN 
                    DeliveryReview dr ON o.orderID = dr.orderID AND o.agentID = dr.agentID
                -- Joins to get product names
                JOIN 
                    orderconsistsproduct ocp ON o.orderID = ocp.orderID
                JOIN 
                    product p ON ocp.productID = p.productID
                WHERE 
                    o.customerID = '$cust_id' AND o.status = 'Delivered'
                GROUP BY 
                    o.orderID
                ORDER BY 
                    o.time DESC;";

$result_fetch = mysqli_query($con, $fetch_orders);
$num_of_rows = mysqli_num_rows($result_fetch);

if ($num_of_rows == 0) {
    echo "<h2 class='text-center text-danger'> No orders have been delivered to you yet! </h2>";
} else {
    ?>

    <h2 class="text-center text-success">
        <?php echo "$cust_name's Delivery Reviews"; ?>
    </h2>
    <table class="table table-bordered mt-5">
        <thead class="table-info text-center text-white">
            <tr>
                <th>S.No.</th>
                <th>Order ID</th>
                <th>Order Placed on</th>
                <!-- NEW: Added Products column -->
                <th>Products</th>
                <th>Delivery Agent</th>
                <th>Your Comment</th>
                <th>Rating</th>
                <th>Tip Amount</th>
            </tr>
        </thead>
        <tbody class="table-secondary text-white">
            <?php
            $number = 0;
            // NEW: We just loop through our one efficient query
            while ($fetch_row = mysqli_fetch_assoc($result_fetch)) {
                $number++;
                $order_id = $fetch_row["orderID"];
                $order_time = $fetch_row["time"];
                $order_agentID = $fetch_row["agentID"];
                
                // Get data from our single query (no more queries in the loop)
                $comment = $fetch_row['comment'];
                $rating = $fetch_row['rating'];
                $tip = $fetch_row['tip'];
                $agent_fname = $fetch_row['first_name'];
                $agent_lname = $fetch_row['last_name'];
                $product_names = $fetch_row['product_names']; // The new variable

                // Check if last_name is null
                if ($agent_lname === null) {
                    $agent_name = $agent_fname;
                } else {
                    $agent_name = $agent_fname . ' ' . $agent_lname;
                }
                ?>
                <tr class='text-center align-middle'>
                    <td>
                        <?php echo "$number"; ?>
                    </td>
                    <td>
                        <?php echo "$order_id"; ?>
                    </td>
                    <td>
                        <?php echo "$order_time"; ?>
                    </td>
                    <!-- NEW: Displaying the product names -->
                    <td class='text-start'>
                        <?php echo "$product_names"; ?>
                    </td>
                    <td>
                        <?php echo "$agent_name"; ?>
                    </td>

                    <?php 
                    // Check if a review has been given (if comment is empty)
                    if (empty($comment)) { 
                        ?>
                        <!-- Not reviewed yet, show "Give Review" button -->
                        <td colspan="3">
                            <!-- NEW: Fixed form action to use session-safe link -->
                            <form action='profile_page.php?give_dreview&order_id=<?php echo "$order_id"; ?>&agent_id=<?php echo"$order_agentID";?>' method="post">
                                <button type="submit" class="btn btn-info my-1 px-3" name="submit_review">Give Review</button>
                            </form>
                        </td>
                    <?php } else { ?>
                        <!-- Already reviewed, show the details -->
                        <td>
                            <?php echo htmlspecialchars($comment); ?>
                        </td>
                        <td>
                            <?php
                            $stars = '';
                            $filledStars = intval($rating); // Number of filled stars
                            $emptyStars = 5 - $filledStars; // Number of empty stars
                            for ($i = 0; $i < $filledStars; $i++) $stars .= '★'; // Filled star
                            for ($i = 0; $i < $emptyStars; $i++) $stars .= '☆'; // Empty star
                            echo "$stars";
                            ?>
                        </td>
                        <td>
                            <?php echo "৳$tip"; ?>
                        </td>
                    <?php } ?>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>