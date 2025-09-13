<?php
$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Placed</title>
<style>
body { font-family: Arial, sans-serif; margin: 40px; text-align:center; }
a { display:inline-block; margin-top:20px; padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px; }
a:hover { background:darkblue; }
</style>
</head>
<body>
<h2>🎉 Thank You! Your Order Has Been Placed</h2>
<p>Your Order ID is: <strong><?php echo $orderId; ?></strong></p>
<a href="index.php">Continue Shopping</a>
</body>
</html>
