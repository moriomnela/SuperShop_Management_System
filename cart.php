<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 80%; border-collapse: collapse; margin: auto; }
        table, th, td { border: 1px solid #ddd; text-align: center; }
        th, td { padding: 12px; }
        th { background: #f4f4f4; }
        img { width: 80px; }
        .btn { padding: 6px 12px; background: crimson; color: #fff; text-decoration: none; border-radius: 5px; }
        .btn:hover { background: darkred; }
        .checkout { display: block; margin: 20px auto; width: 200px; text-align: center; background: green; }
    </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Your Shopping Cart</h2>

<?php if(!empty($_SESSION['cart'])) { ?>
    <table>
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php 
        $grandTotal = 0;
        foreach($_SESSION['cart'] as $id => $item) {
            $total = $item['price'] * $item['quantity'];
            $grandTotal += $total;
        ?>
        <tr>
            <td><img src="assets/img/shop/Oil.png?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>"></td>
            <td><?php echo $item['name']; ?></td>
            <td><?php echo $item['price']; ?> TK</td>
            <td><?php echo $item['quantity']; ?></td>
            <td><?php echo $total; ?> TK</td>
            <td><a href="remove.php?id=<?php echo $id; ?>" class="btn">Remove</a></td>
        </tr>
        <?php } ?>

        <tr>
            <td colspan="4" align="right"><strong>Grand Total:</strong></td>
            <td colspan="2"><strong><?php echo $grandTotal; ?> TK</strong></td>
        </tr>
    </table>

    <a href="checkout.php" class="btn checkout">Proceed to Checkout</a>

<?php } else { ?>
    <p style="text-align:center;">😢 Your cart is empty.</p>
<?php } ?>

</body>
</html>
