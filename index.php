<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>FixTheStore</title>
    <link rel="stylesheet" href="css\style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<!-- ================= HERO SECTION ================= -->
<div class="hero">
    <div class="hero-content">
        <h1>Welcome to FixTheStore</h1>
        <p>Best Tech Deals at Affordable Prices</p>
        <a href="#products" class="hero-btn">Shop Now</a>
    </div>
</div>

<!-- ================= PRODUCTS SECTION ================= -->
<div id="products" class="products">

<?php
// SEARCH FUNCTIONALITY
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)) {
?>

    <div class="card">
        <img src="images/<?php echo $row['image']; ?>" alt="product">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>

        <a href="product.php?id=<?php echo $row['id']; ?>">View</a>
        <a href="add_to_cart.php?id=<?php echo $row['id']; ?>">Add to Cart</a>
    </div>

<?php
    }
} else {
    echo "<h2 style='text-align:center;'>No products found</h2>";
}
?>

</div>

<?php include "footer.php"; ?>

</body>
</html>
