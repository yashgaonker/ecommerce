<?php
session_start();
include "db.php";


// /* 🔒 Protect Admin Page */
// if(!isset($_SESSION['user']) || $_SESSION['role'] !== "admin"){
//     header("Location: admin.php");
//     exit();
// }

/* 📌 ADD PRODUCT */
if(isset($_POST['add'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if(!empty($image)){
        move_uploaded_file($tmp, "images/".$image);
    } else {
        $image = "default.jpg";
    }

    mysqli_query($conn, 
        "INSERT INTO products (name, description, price, image)
         VALUES ('$name','$desc','$price','$image')");
}

/* ❌ DELETE PRODUCT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
        }

        .admin-container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        form button {
            padding: 10px 20px;
            background: #111;
            color: white;
            border: none;
            cursor: pointer;
        }

        form button:hover {
            background: #f0c040;
            color: black;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        table img {
            width: 60px;
        }

        .delete-btn {
            background: crimson;
            padding: 5px 10px;
            color: white;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: red;
        }
    </style>

</head>
<body>

<div class="admin-container">

    <h2>Admin Panel</h2>

    <!-- ADD PRODUCT FORM -->
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="desc" placeholder="Product Description" required></textarea>
        <input type="number" name="price" placeholder="Price" required>
        <input type="file" name="image" required>
        <button type="submit" name="add">Add Product</button>
    </form>

    <!-- PRODUCT LIST -->
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");

        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><img src="images/<?php echo $row['image']; ?>"></td>
            <td><?php echo $row['name']; ?></td>
            <td>₹<?php echo $row['price']; ?></td>
            <td>
                <a class="delete-btn" href="admin.php?delete=<?php echo $row['id']; ?>">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
