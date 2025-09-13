


<?php 
require('connection.php');

//Product Stock
$msg = '';
if (isset($_POST['products'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $created_at = $_POST['created_at'];

   $uploadDir = "assets/img/shop/";
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true); 
}

    // File Upload
    if (isset($_FILES['productimage']) && $_FILES['productimage']['error'] === 0) {
        $productimage = $_FILES['productimage']['name'];
        $target = $uploadDir . basename($productimage);

        if (move_uploaded_file($_FILES['productimage']['tmp_name'], $target)) {
            $sql = "INSERT INTO products (name, category, price, stock_quantity, created_at, productimage) 
                    VALUES ('$name','$category','$price','$stock_quantity','$created_at','$productimage')";
            if ($conn->query($sql) === TRUE) {
                $msg = "<div class='alert alert-success'>✅ Product added successfully!</div>";
            } else {
                $msg = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger'>❌ Failed to upload image.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>❌ No file selected.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f8f9fa;
}
.form-container {
    max-width: 500px;
    margin: 30px auto;
}
.card-header.text-white {
    background: #96ae00;
}
.header {
    background-color: #2d2a6e;
    color: white;
    padding: 1rem;
    border-radius: 0.5rem;
    margin: 2rem 0;
    text-align: center;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="container">
    <!-- Add Product Form -->
    <div class="form-container">
        <div class="card shadow-sm">
            <div class="card-header text-white">
                <h4>Add New Product</h4>
            </div>
            <div class="card-body">
                <?php echo $msg; ?>
                <form action="admin_pannel.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Product Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Category Name:</label>
                        <input type="text" name="category" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Product Price:</label>
                        <input type="text" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stock Quantity:</label>
                        <input type="text" name="stock_quantity" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Product Entry Date:</label>
                        <input type="date" name="created_at" class="form-control" required>
                    </div>
                      <div class="mb-3">
                        <label class="productimage">Product Entry Date:</label>
                        <input type="file" name="productimage" class="form-control" required>
                    </div>
                    <button type="submit" name="products" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- List Products -->
    <div class="header">
        <h2>📋 List of Products</h2>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>    
                        <th>Category Name</th>
                        <th>Product Price</th>
                        <th>Stock Quantity</th>
                        <th>Product Entry Date</th>
                        <th>Product Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM products";
                    $query = $conn->query($sql);
                    $i = 1;
                    if ($query->num_rows > 0) {
                        while ($data = $query->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $i++ . "</td>";
                            echo "<td>" . htmlspecialchars($data['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['category']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['price']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['stock_quantity']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['created_at']) . "</td>";
                            echo "<td><img src='assets/img/shop/" . htmlspecialchars($data['productimage']) . "' width='80' height='80'></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No products found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
