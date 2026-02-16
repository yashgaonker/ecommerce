<style>
.footer {
    background: #111;
    color: white;
    margin-top: 40px;
    padding-top: 30px;
    font-family: Arial, sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    padding: 20px;
}

.footer-section {
    width: 250px;
    margin-bottom: 20px;
}

.footer-section h3,
.footer-section h4 {
    margin-bottom: 10px;
}

.footer-section a {
    display: block;
    color: #ccc;
    text-decoration: none;
    margin-bottom: 5px;
    transition: 0.3s;
}

.footer-section a:hover {
    color: #f0c040;
}

.footer-bottom {
    text-align: center;
    padding: 15px;
    background: #000;
    font-size: 14px;
}
</style>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-section">
            <h3>FixTheStore</h3>
            <p>Your trusted mini e-commerce platform for tech products.</p>
        </div>

        <div class="footer-section">
            <h4>Quick Links</h4>
            <a href="index.php">Home</a>
            <a href="cart.php">Cart</a>
            <a href="login.php">Login</a>
             <a href="admin.php">admin</a>
        </div>

        <div class="footer-section">
            <h4>Contact</h4>
            <p>Email: support@fixthestore.com</p>
            <p>Phone: +91 98765 43210</p>
        </div>

    </div>

    <div class="footer-bottom">
        © <?php echo date("Y"); ?> FixTheStore | All Rights Reserved
    </div>
</footer>
