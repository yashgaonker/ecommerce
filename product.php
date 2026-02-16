<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

if(mysqli_num_rows($result) == 0){
    header("Location: index.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?> - FixTheStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
        }

        .product-container {
            max-width: 1000px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .product-image img {
            width: 350px;
            border-radius: 8px;
        }

        .product-details {
            flex: 1;
        }

        .product-details h2 {
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 22px;
            font-weight: bold;
            color: #f0c040;
            margin-bottom: 20px;
        }

        .product-desc {
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .product-btn a {
            display: inline-block;
            padding: 10px 20px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .product-btn a:hover {
            background: #f0c040;
            color: black;
        }
    </style>
</head>
<body>

<div class="product-container">

    <div class="product-image">
        <img src="images/<?php echo $product['image']; ?>" alt="product">
    </div>

    <div class="product-details">
        <h2><?php echo $product['name']; ?></h2>

        <div class="product-price">
            ₹<?php echo $product['price']; ?>
        </div>

        <div class="product-desc">
            <?php echo $product['description']; ?>
        </div>

        <div class="product-btn">
            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>">
                Add to Cart
            </a>
        </div>

    </div>

</div>

</body>
</html>
