<?php
session_start();
include "db.php";

$message = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $row['password'])){

            $_SESSION['user'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on role
            if($row['role'] === "admin"){
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }

            exit();

        } else {
            $message = "Invalid password!";
        }

    } else {
        $message = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - FixTheStore</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">

        <h2>Login</h2>

        <?php if($message != "") { ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo $message; ?>
            </p>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <p style="margin-top:15px;">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>
</div>

</body>
</html>
