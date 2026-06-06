<?php
include ('../includes/connect.php'); // Connect file to MySQL

if (isset ($_POST['insert_prod'])) {
    
    // --- 1. CAPTURE & SANITIZE INPUTS ---
    $prod_name = mysqli_real_escape_string($con, $_POST['product_name']);
    $prod_price = mysqli_real_escape_string($con, $_POST['price']);
    $prod_stock = mysqli_real_escape_string($con, $_POST['stock']);
    $prod_brand = mysqli_real_escape_string($con, $_POST['brand']);
    $prod_desc = mysqli_real_escape_string($con, $_POST['desc']);
    $prod_category = mysqli_real_escape_string($con, $_POST['product_category']);
    
    // --- 2. HANDLE IMAGE ---
    $prod_image = $_FILES['product_image']['name'];
    $temp_image = $_FILES['product_image']['tmp_name'];

    // --- 3. VALIDATION ---
    if ($prod_name == '' or $prod_price == '' or $prod_stock == '' or $prod_brand == '' or $prod_desc == '' or $prod_category == '' or $prod_image == '') {
        echo "<script> alert('Please fill all the available fields.')</script>";
        exit();
    } else {
        
        // --- 4. CHECK DUPLICATES ---
        $select_query = "SELECT * FROM product WHERE name='$prod_name' AND brand='$prod_brand';";
        $select_result = mysqli_query($con, $select_query);
        $number = mysqli_num_rows($select_result);
        
        if ($number > 0) {
            echo '<script>alert("This product is already present in Quickcart.")</script>';
        } else {
            // Upload Image
            move_uploaded_file($temp_image, '../images/' . $prod_image);

            // --- 5. INSERT QUERY ---
            // Ensure these column names match your DB exactly: name, price, stock, brand, qty_bought, description, prod_image, categoryID
            $insert_query = "INSERT INTO product (name, price, stock, brand, qty_bought, description, prod_image, categoryID) 
                             VALUES ('$prod_name', '$prod_price', '$prod_stock', '$prod_brand', 0, '$prod_desc', '$prod_image', '$prod_category');";
            
            $result_query = mysqli_query($con, $insert_query);
            
            if ($result_query) {
                echo "<script>alert('Product has been inserted successfully.')</script>";
                // Optional: clear form or redirect
                // echo "<script>window.location.href='index.php?insert_product'</script>"; 
            } else {
                echo "<script>alert('Error inserting product: " . mysqli_error($con) . "')</script>";
            }
        }
    }
}
?>

<div class="container mt-3">
    <h2 class="text-center">Insert Product</h2>
    
    <!-- Form -->
    <form action="" method="post" enctype="multipart/form-data">
        
        <!-- Product Name -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" class="form-control" 
                   placeholder="Enter Product Name" autocomplete="off" required="required">
        </div>

        <!-- Product Price -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="price" class="form-label">Product Price</label>
            <input type="number" name="price" id="price" class="form-control" 
                   placeholder="Enter Product Price" autocomplete="off" required="required" step="0.01" min="0">
        </div>

        <!-- Product Stock -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="stock" class="form-label">Product Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" 
                   placeholder="Enter Initial Stock" autocomplete="off" required="required" min="1">
        </div>

        <!-- Product Brand -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="brand" class="form-label">Product Brand</label>
            <input type="text" name="brand" id="brand" class="form-control" 
                   placeholder="Enter Brand Name" autocomplete="off" required="required">
        </div>

        <!-- Product Description -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="desc" class="form-label">Product Description</label>
            <textarea name="desc" id="desc" class="form-control" 
                      placeholder="Enter Product Description" rows="3" required="required"></textarea>
        </div>

        <!-- Product Category -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_category" class="form-label">Category</label>
            <select name="product_category" id="product_category" class="form-select" required="required">
                <option value="">Select a Category</option>
                <?php
                $select_query = "SELECT * FROM productCategory;";
                $result_query = mysqli_query($con, $select_query);
                while ($row = mysqli_fetch_assoc($result_query)) {
                    $cat_name = $row['name'];
                    $cat_id = $row['categoryID'];
                    echo "<option value='$cat_id'>$cat_name</option>";
                }
                ?>
            </select>
        </div>

        <!-- Product Image -->
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_image" class="form-label">Product Image</label>
            <input type="file" name="product_image" id="product_image" class="form-control" required="required">
        </div>

        <!-- Submit Button -->
        <div class="form-outline mb-4 w-50 m-auto">
            <input type="submit" name="insert_prod" class="btn btn-info mb-3 px-3" value="Insert Product">
        </div>
    </form>
</div>