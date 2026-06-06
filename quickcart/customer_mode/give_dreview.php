<?php
// Check if a session is already active before starting one
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Use 'require_once' to prevent redeclaring functions
require_once ('../functions/common_function.php'); 

// --- FETCH DATA USING SESSION & GET ---

// 1. Check if the customer is logged in.
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

// 2. Get customer ID from session
$cust_id = $_SESSION['customer_id'];

// 3. Get OrderID and AgentID from the URL
if (isset($_GET['order_id']) && isset($_GET['agent_id'])) {
    $order_id = $_GET['order_id'];
    $agent_id = $_GET['agent_id'];
} else {
    // If IDs are missing, go back.
    echo "<script>alert('Error: No order selected.'); window.location.href = 'profile_page.php?rate_delivery';</script>";
    exit();
}

// 4. Get Agent Name for display
$get_agent = "SELECT * FROM deliveryAgent WHERE agentID = $agent_id;";
$result_get = mysqli_query($con, $get_agent);
$row_agent = mysqli_fetch_assoc($result_get);
$agent_fname = $row_agent['first_name'];
$agent_lname = $row_agent['last_name'];
if ($agent_lname === null) {
    $agent_name = $agent_fname;
} else {
    $agent_name = $agent_fname . ' ' . $agent_lname;
}

?>

<div class="container mt-3">
    <h2 class="text-center">Review Delivery by <?php echo htmlspecialchars($agent_name); ?></h2>

    <div class="w-50 m-auto p-3 mb-4" style="background-color: #f8f9fa; border-radius: 5px;">
        <h5 class="text-center">Products in Order #<?php echo $order_id; ?></h5>
        <ul class="list-group">
            <?php
            $get_products_query = "SELECT p.name 
                                 FROM product p 
                                 JOIN orderconsistsproduct ocp ON p.productID = ocp.productID 
                                 WHERE ocp.orderID = '$order_id'";
            $result_products = mysqli_query($con, $get_products_query);
            
            if(mysqli_num_rows($result_products) > 0) {
                while($row_prod = mysqli_fetch_assoc($result_products)) {
                    echo "<li class='list-group-item'>" . htmlspecialchars($row_prod['name']) . "</li>";
                }
            } else {
                echo "<li class='list-group-item'>No products found for this order.</li>";
            }
            ?>
        </ul>
    </div>

    <form action="" method="post">
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="comment" class="form-label">Comment</label>
            <input type="text" name="comment" id="comment" class="form-control"
                placeholder="Enter Comment about the Delivery" autocomplete="off" required="required">
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="rating" class="form-label">Rating (1-5)</label>
            <select id="rating" class="form-select" required="required" name="rating">
                <option value="" disabled selected>Rate the Delivery</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="tip" class="form-label">Tip for Agent (Optional)</label>
            <input type="number" name="tip" id="tip" class="form-control"
                placeholder="Enter tip amount" autocomplete="off" min="0" value="0">
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <input type="submit" name="submit_dreview" class="btn btn-info mb-3 px-3" value="Submit Review">
        </div>
    </form>
</div>

<?php
if (isset ($_POST['submit_dreview'])) { 
    // Sanitize the comment to allow apostrophes
    $comment = mysqli_real_escape_string($con, $_POST['comment']);
    $rating = $_POST['rating'];
    $tip = $_POST['tip'];

    // --- THIS IS THE FIX ---
    //
    // OLD (Broken): INSERT INTO DeliveryReview (orderID, customerID, agentID, comment, rating, tip) ...
    // NEW (Correct): Removed 'customerID' and '$cust_id' from the query.
    //
    $insert_review = "INSERT INTO DeliveryReview (orderID, agentID, comment, rating, tip) VALUES
    ('$order_id', '$agent_id', '$comment', '$rating', '$tip');";
    
    // --- END OF FIX ---
    
    $result_insert = mysqli_query($con, $insert_review);
    
    if ($result_insert) {
        // Fixed the redirect link
        echo "<script>alert('Thank you for the review. We will try to improve based on your valuable feedback.'); window.location.href = 'profile_page.php?rate_delivery';</script>";
    } else {
        // This will show a detailed error if it still fails
        echo "<script>alert('Error submitting review: " . mysqli_error($con) . "');</script>";
    }
}
?>