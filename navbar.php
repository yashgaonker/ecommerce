<style>

    
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
/* ========================= */
/* NAVBAR */
/* ========================= */

.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #111;
    /* padding: 12px 40px; */
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* LOGO */
.logo a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    text-decoration: none;
    font-size: 20px;
    font-weight: bold;
}

.logo img {
    height: 40px;
}

/* SEARCH BAR */
.search-bar form {
    display: flex;
    background: white;
    border-radius: 25px;
    overflow: hidden;
}

.search-bar input {
    border: none;
    padding: 8px 15px;
    width: 220px;
    outline: none;
}

.search-bar button {
    border: none;
    background: #f0c040;
    padding: 8px 15px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.search-bar button:hover {
    background: #e5b830;
}

/* NAV LINKS */
.nav-links {
    display: flex;
    align-items: center;
}

.nav-links a {
    color: white;
    text-decoration: none;
    margin-left: 25px;
    transition: 0.3s;
    font-size: 14px;
}

.nav-links a:hover {
    color: #f0c040;
}

/* CART ICON */
.cart-icon {
    position: relative;
    font-size: 18px;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -12px;
    background: #f0c040;
    color: black;
    font-size: 11px;
    padding: 3px 7px;
    border-radius: 50%;
    font-weight: bold;
}

/* BUTTON STYLES */
.register-btn {
    background: #f0c040;
    padding: 6px 12px;
    border-radius: 4px;
    color: black !important;
}

.register-btn:hover {
    background: white;
}

.logout-btn {
    background: crimson;
    padding: 6px 12px;
    border-radius: 4px;
}

.logout-btn:hover {
    background: red;
}
</style>

<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<div class="navbar">

    <!-- LOGO -->
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.jpg" alt="logo">
            <span>FixTheStore</span>
        </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="search-bar">
        <form action="index.php" method="GET">
            <input type="text" name="search" placeholder="Search products...">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- NAV LINKS -->
    <div class="nav-links">

        <a href="index.php">Home</a>

        <a href="cart.php" class="cart-icon">
            🛒
            <span class="cart-count">
                <?php 
                if(isset($_SESSION['cart'])){
                    echo count($_SESSION['cart']);
                } else {
                    echo 0;
                }
                ?>
            </span>
        </a>

        <?php if(isset($_SESSION['user'])) { ?>
            <!-- <a href="admin.php">Admin</a> -->
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        <?php } ?>

    </div>

</div>
