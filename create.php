<?php
include "db/db_connect.php"; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_code = $_POST['sproduct_code']; 
    $description = $_POST['description']; 
    $category = $_POST['category']; 
    $qty = $_POST['qty']; 

     
     $check_sql = "SELECT product_code FROM products WHERE product_codde = '$product_code'";
     $check_result = mysqli_query($conn, $check_sql);

     if (mysqli_num_rows($check_result) > 0) {
        echo "<div class='alert alert-warning text-center'>
                Student number <b>$product_code</b> already exists!
              </div>";
    } else {
        
        $sql = "INSERT INTO products (product_code, description, category, qty) 
                VALUES ('$product_code', '$description', '$category', '$qty')";

        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success text-center'>New student added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Product</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Product Code</label>
                    <input type="text" name="product_no" class="form-control" required>
                </div>

               
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" required>
                </div>

                
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="course" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <option value="drink">Drinks</option>
                        <option value="snack">Snacks</option>
                    </select>
                </div>

               
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="text" name="qty" class="form-control" placeholder="e.g. 1st Year" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Add Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>