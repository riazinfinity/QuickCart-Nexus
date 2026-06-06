<?php
// NEW: Check if a session is already active before starting one
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// NEW: Use 'require_once' to prevent redeclaring functions
require_once ('../functions/common_function.php'); 

// --- FETCH DATA USING SESSION ---

// 1. Check if the customer is logged in.
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

// 2. Get customer ID from session and order ID from URL
$cust_id = $_SESSION['customer_id'];

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
} else {
    // If no order_id is specified, go back.
    echo "<script>alert('Error: No order selected.'); window.location.href = 'profile_page.php?rate_order';</script>";
    exit();
}

// --- END OF LOGIC FIX ---
?>

<div class="container mt-3">
    <h2 class="text-center">Give Order Review</h2>

    <div class="w-50 m-auto p-3 mb-4" style="background-color: #f8f9fa; border-radius: 5px;">
        <h5 class="text-center">Reviewing Products in Order #<?php echo $order_id; ?></h5>
        <ul class="list-group">
            <?php
            // Query to find all products linked to this order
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
                placeholder="Enter Comment about the Order" autocomplete="off" required="required">
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="rating" class="form-label">Rating (1-5)</label>
            <select id="rating" class="form-select" required="required" name="rating">
                <option value="" disabled selected>Rate the Order</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <input type="submit" name="submit_review1" class="btn btn-info mb-3 px-3" value="Submit Review">
        </div>
    </form>
</div>

<?php
if (isset ($_POST['submit_review1'])) { 
    // NEW: Sanitized the comment just in case
    $comment = mysqli_real_escape_string($con, $_POST['comment']);
    $rating = $_POST['rating'];

    // Insert query (assuming 'productReviewID' is AUTO_INCREMENT)
    $insert_review = "INSERT INTO ProductReview (orderID, customerID, comment, rating) VALUES
    ('$order_id', '$cust_id', '$comment', '$rating');";
    
    $result_insert = mysqli_query($con, $insert_review);
    
    if ($result_insert) {
        // Fixed the redirect link
        echo "<script>alert('Thank you for the review. We will try to improve based on your valuable feedback.'); window.location.href = 'profile_page.php?rate_order';</script>";
    } else {
        echo "<script>alert('Error submitting review: " . mysqli_error($con) . "');</script>";
    }
}
?>