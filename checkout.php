<?php
session_start();
require('connection.php'); // Make sure you have DB connection

if(empty($_SESSION['cart'])) {
    header("Location: cart.php"); // Redirect if cart is empty
    exit();
}

if(isset($_POST['checkout'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $totalAmount = 0;

    
    foreach($_SESSION['cart'] as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }

   
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, address, phone, total_amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdi", $name, $email, $address, $phone, $totalAmount);
    $stmt->execute();
    $orderId = $stmt->insert_id;


    foreach($_SESSION['cart'] as $id => $item) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("iisdi", $orderId, $id, $item['name'], $item['price'], $item['quantity']);
        $stmt2->execute();
    }

    
    unset($_SESSION['cart']);

    
    header("Location: thankyou.php?order_id=".$orderId);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<style>
body { font-family: Arial, sans-serif; margin: 40px; }
form { width: 400px; margin: auto; }
input, textarea { width: 100%; padding: 10px; margin: 8px 0; }
.btn { padding: 10px 20px; background: green; color: #fff; text-align: center; border: none; cursor: pointer; border-radius: 5px; }
.btn:hover { background: darkgreen; }
</style>
</head>
<body>
<h2 style="text-align:center;">Checkout</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="address" placeholder="Shipping Address" required></textarea>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <button type="submit" name="checkout" class="btn">Place Order</button>
</form>
</body>
</html>
