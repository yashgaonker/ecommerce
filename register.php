<?php
session_start();
include "db.php";

$message = "";
$message_type = "";

if(isset($_POST['register'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($username) || empty($password) || empty($confirm_password)){
        $message = "All fields are required!";
        $message_type = "error";
    }
    elseif($password !== $confirm_password){
        $message = "Passwords do not match!";
        $message_type = "error";
    }
    else{
        // Check if username exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

        if(mysqli_num_rows($check) > 0){
            $message = "Username already exists!";
            $message_type = "error";
        }
        else{
            // Secure password hashing
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,
                "INSERT INTO users (username, password, role)
                 VALUES ('$username', '$hashed_password', 'user')"
            );

            if($insert){
                $message = "Registration successful! You can login now.";
                $message_type = "success";
            } else {
                $message = "Something went wrong!";
                $message_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - FixTheStore</title>
  <link rel="stylesheet" href="css/register.css">


</head>
<body>


<div class="form-container">
    <h2>Create Account</h2>

    <?php if($message != "") { ?>
        <p class="<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <p class="switch-link">
        Already have an account? 
        <a href="login.php">Login</a>
    </p>
</div>

<?php include "footer.php"; ?>

</body>
</html>
