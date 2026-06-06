<?php
// The $cust_id and $cust_name variables are already defined and available 
// from the parent 'profile_page.php' file, which includes this file.
?>

<div class="container mt-3">
    <h3 class="text-center text-success mb-4">
          <?php echo "$cust_name's Order Reviews"; ?>
    </h3>
    <table class="table table-bordered mt-3 align-middle">
        <thead class="table-info text-center">
            <tr>
                <th>S.No.</th>
                <th>Order ID</th>
                <th>Order Placed on</th>
                <!-- NEW: Added Products column -->
                <th>Products</th>
                <th>Your Comment</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <?php
            // NEW: This single, efficient query joins all tables to get the product names
            //      and checks for existing reviews.
            $get_orders_query = "SELECT 
                                    o.orderID, 
                                    o.time, 
                                    pr.comment, 
                                    pr.rating,
                                    -- This line combines all product names into one string, separated by a line break
                                    GROUP_CONCAT(p.name SEPARATOR ',<br>') AS product_names
                                FROM 
                                    `order` o
                                JOIN 
                                    orderconsistsproduct ocp ON o.orderID = ocp.orderID
                                JOIN 
                                    product p ON ocp.productID = p.productID
                                LEFT JOIN 
                                    productreview pr ON o.orderID = pr.orderID AND pr.customerID = o.customerID
                                WHERE 
                                    o.customerID = '$cust_id' AND o.status = 'Delivered'
                                GROUP BY 
                                    o.orderID
                                ORDER BY 
                                    o.time DESC;";

            $result_orders = mysqli_query($con, $get_orders_query);
            $number = 0;
            
            if (mysqli_num_rows($result_orders) == 0) {
                echo "<tr><td colspan='6'>You have not placed any delivered orders yet.</td></tr>";
            } else {
                while ($row = mysqli_fetch_assoc($result_orders)) {
                    $number++;
                    $order_id = $row['orderID'];
                    $order_time = $row['time'];
                    $comment = $row['comment'];
                    $rating = $row['rating'];
                    $product_names = $row['product_names']; // The new variable with all product names

                    echo "<tr>
                            <td>$number</td>
                            <td>$order_id</td>
                            <td>$order_time</td>
                            <!-- NEW: Displaying the product names -->
                            <td class='text-start'>$product_names</td>
                        ";

                    // Check if a review has been given (if comment is empty)
                    if (empty($comment)) {
                        // Not reviewed yet, show "Give Review" button
                        // This link is now correct and uses sessions
                        echo "
                            <td colspan='2'><a href='profile_page.php?give_oreview&order_id=$order_id' class='btn btn-info'>Give Review</a></td>
                        ";
                    } else {
                        // Already reviewed, show the comment and rating
                        $stars = '';
                        $filledStars = intval($rating);
                        $emptyStars = 5 - $filledStars;
                        for ($i = 0; $i < $filledStars; $i++) $stars .= '★'; // Filled star
                        for ($i = 0; $i < $emptyStars; $i++) $stars .= '☆'; // Empty star

                        echo "
                            <td>" . htmlspecialchars($comment) . "</td>
                            <td>" . htmlspecialchars($stars) . "</td>
                        ";
                    }
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
</div>