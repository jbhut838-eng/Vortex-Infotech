<?php
session_start();

// ✅ CONNECT DB
$conn = mysqli_connect("localhost","root","","trendy_covers");

// ✅ CREATE TABLE (SAFE)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_name VARCHAR(255),
    price INT,
    quantity INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ✅ LOGIN CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

// ✅ FETCH ORDERS
$result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Vortex Infotech</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#0f0f0f;color:#fff;}

/* Navbar */
.navbar{display:flex;justify-content:space-between;align-items:center;background:#111;padding:15px 40px;}
.logo{font-size:22px;font-weight:bold;color:#d4af37;}
.nav-links a{margin-left:20px;text-decoration:none;color:white;font-weight:bold;}
.nav-links a:hover{color:#d4af37;}

/* Container */
.orders-container{
  max-width:900px;
  margin:60px auto;
  background:#1a1a1a;
  border-radius:20px;
  padding:40px;
  box-shadow:0 10px 25px rgba(212,175,55,0.25);
}

.orders-container h2{
  color:#d4af37;
  margin-bottom:20px;
}

/* Order Row */
.order{
  border-bottom:1px solid #333;
  padding:15px 0;
}

.order span{
  display:block;
  color:#ccc;
}

.order strong{
  color:#fff;
}

/* Button */
.btn-back{
  margin-top:20px;
  padding:10px 20px;
  border-radius:25px;
  border:2px solid #d4af37;
  background:transparent;
  color:#d4af37;
  cursor:pointer;
}

.btn-back:hover{
  background:#d4af37;
  color:#111;
}

/* Footer */
.footer {
  background: #111;
  color: white;
  padding: 40px 20px;
}

.footer-container {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
}

.footer-box h2,
.footer-box h3 {
  color: #d4af37;
  margin-bottom: 10px;
}

.footer-box p {
  color: #ccc;
  font-size: 14px;
}

.footer-box a {
  display: block;
  color: #ccc;
  text-decoration: none;
  margin: 5px 0;
  transition: 0.3s;
}

.footer-box a:hover {
  color: #d4af37;
  padding-left: 5px;
}

.footer hr {
  margin: 25px 0;
  border-color: #333;
}

.copyright {
  text-align: center;
  color: #aaa;
  font-size: 14px;
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div class="nav-links">
    <a href="Home.php">HOME</a>
    <a href="prebuild.php">PRODUCTS</a>
    <a href="Cart.php">CART</a>
    <a href="profile.php">PROFILE</a>
  </div>
</div>

<!-- Orders -->
<div class="orders-container">
<h2>My Orders</h2>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<div class="order">
  <strong><?php echo $row['product_name']; ?></strong>
  <span>Price: ₹<?php echo $row['price']; ?></span>
  <span>Quantity: <?php echo $row['quantity']; ?></span>
  <span>Date: <?php echo date("d M Y", strtotime($row['order_date'])); ?></span>
</div>

<?php
    }
} else {
    echo "<p>No orders found.</p>";
}
?>

<a href="profile.php">
  <button class="btn-back">Back to Profile</button>
</a>

</div>

<footer class="footer">
  <div class="footer-container">

    <div class="footer-box">
      <h2>⚡ Vortex Infotech</h2>
      <p>High-performance PCs crafted for gamers, creators, and professionals.</p>
    </div>

    <div class="footer-box">
      <h3>Quick Links</h3>
      <a href="Home.php">Home</a>
      <a href="prebuild.php">Products</a>
      <a href="Cart.php">Cart</a>
      <a href="profile.php">Profile</a>
    </div>

    <div class="footer-box">
      <h3>Support</h3>
      <p>📧 vortex.infotech@gmail.com</p>
      <p>📞 +91 9876543210</p>
      <p>🚚 Fast Delivery</p>
      <p>🔒 Secure Payments</p>
    </div>

    <div class="footer-box">
      <h3>Follow Us</h3>
      <a href="#">📘 Facebook</a>
      <a href="#">📸 Instagram</a>
      <a href="#">🐦 Twitter</a>
    </div>

  </div>

  <hr>

  <p class="copyright">
    © 2026 Vortex Infotech | All Rights Reserved
  </p>
</footer>

</body>
</html>