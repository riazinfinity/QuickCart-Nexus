<?php
// NEW: This is one single, efficient query to get all data at once.
// It joins reviews, agents, order items, and products.
$fetch_dreview = "SELECT 
                    dr.deliveryReviewID, 
                    dr.orderID, 
                    dr.comment, 
                    dr.rating, 
                    dr.tip, 
                    da.first_name, 
                    da.last_name,
                    -- This line combines all product names for an order into one field
                    GROUP_CONCAT(p.name SEPARATOR ',<br>') AS product_names
                FROM 
                    DeliveryReview dr
                JOIN 
                    deliveryAgent da ON dr.agentID = da.agentID
                JOIN 
                    orderconsistsproduct ocp ON dr.orderID = ocp.orderID
                JOIN 
                    product p ON ocp.productID = p.productID
                GROUP BY 
                    dr.deliveryReviewID
                ORDER BY 
                    dr.orderID DESC;";

$result_fetch = mysqli_query($con, $fetch_dreview);
$num_of_rows = mysqli_num_rows($result_fetch);

if ($num_of_rows == 0) {
    echo "<h2 class = 'text-center text-danger'> No Delivery Reviews have been submitted by the customers! </h2>";
} else {
    ?>
    <h2 class="text-center text-success">All Delivery Reviews</h2>
    <table class="table table-bordered mt-5">
        <thead class="table-info text-center text-white">
            <tr>
                <th>S.No.</th>
                <th>Delivery Agent Name</th>
                <th>Order ID</th>
                <!-- NEW: Added Products column -->
                <th>Products</th>
                <th>Comment</th>
                <th>Rating</th>
                <th>Tip</th>
            </tr>
        </thead>
        <tbody class="table-secondary text-white">
            <?php
            // NEW: Removed the old query. We just loop through the first result.
            $number = 0;
            while ($fetch_row = mysqli_fetch_assoc($result_fetch)) {
                $number++;
                $review_id = $fetch_row["deliveryReviewID"];
                $order_id = $fetch_row["orderID"];
                $comment = $fetch_row['comment'];
                $rating = $fetch_row['rating'];
                $tip = $fetch_row['tip'];

                // NEW: Get the new variables from our single query
                $product_names = $fetch_row['product_names'];
                $agent_fname = $fetch_row['first_name'];
                $agent_lname = $fetch_row['last_name'];

                // Check if last_name is null
                if ($agent_lname === null) {
                    $agent_name = $agent_fname;
                } else {
                    $agent_name = $agent_fname . ' ' . $agent_lname;
                }
                ?>
                <tr class='text-center align-middle'>
                    <td>
                        <?php echo "$number"; // Use a counter for S.No. ?>
                    </td>
                    <td>
                        <?php
                        // NEW: No query needed inside the loop. Just echo the variable.
                        echo "$agent_name";
                        ?>
                    </td>
                    <td>
                        <?php echo "$order_id"; ?>
                    </td>
                    <!-- NEW: Display the product names -->
                    <td class='text-start'>
                        <?php echo "$product_names"; ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($comment); // Use htmlspecialchars for safety ?>
                    </td>
                    <td>
                        <?php
                        $stars = '';
                        $filledStars = intval($rating); // Number of filled stars
                        $emptyStars = 5 - $filledStars; // Number of empty stars
                        // Add filled stars
                        for ($i = 0; $i < $filledStars; $i++) {
                            $stars .= '★'; // Filled star
                        }
                        // Add empty stars
                        for ($i = 0; $i < $emptyStars; $i++) {
                            $stars .= '☆'; // Empty star
                        }
                        echo $stars;
                        ?>
                    </td>
                    <td>
                        <?php echo "৳$tip"; ?>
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