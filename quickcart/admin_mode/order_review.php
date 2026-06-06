<?php
// NEW: This is one single, efficient query to get all data at once.
// It joins reviews, customers, order items, and products.
$fetch_oreview = "SELECT 
                    pr.productReviewID, 
                    pr.orderID, 
                    pr.comment, 
                    pr.rating, 
                    c.first_name, 
                    c.last_name,
                    -- This line combines all product names for an order into one field
                    GROUP_CONCAT(p.name SEPARATOR ',<br>') AS product_names
                FROM 
                    ProductReview pr
                JOIN 
                    customer c ON pr.customerID = c.customerID
                JOIN 
                    orderconsistsproduct ocp ON pr.orderID = ocp.orderID
                JOIN 
                    product p ON ocp.productID = p.productID
                GROUP BY 
                    pr.productReviewID
                ORDER BY 
                    pr.orderID DESC;";

$result_fetch = mysqli_query($con, $fetch_oreview);
$num_of_rows = mysqli_num_rows($result_fetch);

if ($num_of_rows == 0) {
    echo "<h2 class = 'text-center text-danger'> No Order Reviews have been submitted by the customers! </h2>";
} else {
    ?>
    <h2 class="text-center text-success">All Order Reviews</h2>
    <table class="table table-bordered mt-5">
        <thead class="table-info text-center text-white">
            <tr>
                <th>S.No.</th>
                <th>Customer Name</th>
                <th>Order ID</th>
                <th>Products</th>
                <th>Comment</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody class="table-secondary text-white">
            <?php
            // NEW: Removed the old, inefficient query. We just loop through the first result.
            $number = 0;
            while ($fetch_row = mysqli_fetch_assoc($result_fetch)) {
                $number++;
                $review_id = $fetch_row["productReviewID"];
                $order_id = $fetch_row["orderID"];
                $comment = $fetch_row['comment'];
                $rating = $fetch_row['rating'];
                
                // NEW: Get the new variables from our single query
                $product_names = $fetch_row['product_names'];
                $cust_fname = $fetch_row['first_name'];
                $cust_lname = $fetch_row['last_name'];

                // Check if last_name is null
                if ($cust_lname === null) {
                    $cust_name = $cust_fname;
                } else {
                    $cust_name = $cust_fname . ' ' . $cust_lname;
                }
                ?>
                <tr class='text-center align-middle'>
                    <td>
                        <?php echo "$number"; // Use a counter for S.No. ?>
                    </td>
                    <td>
                        <?php
                        // NEW: No query needed inside the loop. Just echo the variable.
                        echo "$cust_name";
                        ?>
                    </td>
                    <td>
                        <?php echo "$order_id"; ?>
                    </td>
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

                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>