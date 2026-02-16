<?php
session_start();
include "db.php";

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .cart-container {
            max-width: 800px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .cart-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .cart-price {
            font-weight: bold;
            color: #f0c040;
        }

        .cart-total {
            margin-top: 25px;
            text-align: right;
            font-size: 18px;
            font-weight: bold;
        }

        .cart-btn {
            margin-top: 30px;
            text-align: center;
        }

        .cart-btn a {
            display: inline-block;
            padding: 10px 20px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .cart-btn a:hover {
            background: #f0c040;
            color: black;
        }

        .empty-cart {
            text-align: center;
            color: gray;
        }
    </style>

</head>
<body>

<div class="cart-container">

    <h2 class="cart-title">🛒 Your Cart</h2>

    <?php
    if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

        foreach($_SESSION['cart'] as $id){

            $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
            $product = mysqli_fetch_assoc($result);

            echo "
                <div class='cart-item'>
                    <span>{$product['name']}</span>
                    <span class='cart-price'>₹{$product['price']}</span>
                </div>
            ";

            $total += $product['price'];
        }

    } else {
        echo "<p class='empty-cart'>Your cart is empty.</p>";
    }
    ?>

    <div class="cart-total">
        Total: ₹<?php echo $total; ?>
    </div>

    <div class="cart-btn">
        <a href="index.php">Continue Shopping</a>
    </div>

</div>

</body>
</html>
