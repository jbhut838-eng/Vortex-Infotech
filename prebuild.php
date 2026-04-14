<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pre-Built PCs</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body{
  background:#0f0f0f;
  color:#fff;
}

/* Navbar */
.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#111;
  padding:25px 50px;
}

.logo{
  font-weight:bold;
  font-size:20px;
  color:#d4af37;
}

.navbar a{
  color:#fff;
  text-decoration:none;
  font-weight:bold;
  margin-left:20px;
}

.navbar a:hover,
.navbar .active{
  color:#d4af37;
}

/* Banner */
.banner{
  text-align:center;
  padding:50px;
  background:linear-gradient(to right,#111,#333);
}

.banner h1{
  font-size:40px;
  color:#d4af37;
}

.banner p{
  color:#ccc;
}

/* Products Grid */
.products{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  grid-template-rows:repeat(2,auto);
  gap:30px;
  padding:20px;
}

/* Product Card */
.product{
 background:#1a1a1a;
  border-radius:15px;
  padding:20px;
  text-align:center;
  transition:0.3s;
}

.product:hover{
  transform:translateY(-10px);
  box-shadow:0 10px 25px rgba(212,175,55,0.3);
}

.product img{
  width:100%;
  border-radius:10px;
}

.product h2{
  margin:15px 0 5px;
}

.desc{
  font-size:14px;
  color:#bbb;
}

.price{
  color:#d4af37;
  font-weight:bold;
  margin:10px 0;
}

.old-price{
  text-decoration:line-through;
  color:#888;
  font-size:14px;
  margin-left:5px;
}

/* Buttons */
.button-group{
  display:flex;
  gap:10px;
}

.btn{
  flex:1;
  padding:10px;
  border:none;
  border-radius:25px;
  font-weight:bold;
  cursor:pointer;
}

.buy-btn{
  background:#d4af37;
  color:#111;
}

.cart-btn{
  border:2px solid #d4af37;
  background:transparent;
  color:#d4af37;
  
}

.cart-btn:hover{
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

/* Responsive */
@media(max-width:900px){
  .products{
    grid-template-columns:repeat(2,1fr);
  }
}

@media(max-width:600px){
  .products{
    grid-template-columns:1fr;
  }
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div>
    <a href="Home.php">HOME</a>
    <a href="prebuild.php" class="active">PRODUCTS</a>
    <a href="Cart.php">CART</a>
    <a href="profile.php">PROFILE</a>
  </div>
</div>

  <!-- Banner -->
  <section class="banner">
    <h1>Pre-Built PCs</h1>
    <p>Designed for Gamers, Creators & Professionals</p>
  </section>

      <?php include "db.php"; ?>

<div class="products">

<?php
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='pc'");

while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="product">
<img src="<?php echo $row['image']; ?>">
<h2><?php echo $row['name']; ?></h2>
<p class="desc"><?php echo $row['description']; ?></p>

<p class="price">
₹<?php echo $row['price']; ?>
<?php if($row['old_price']) { ?>
<span class="old-price">₹<?php echo $row['old_price']; ?></span>
<?php } ?>
</p>

<form action="Cart.php" method="POST">
<input type="hidden" name="product" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="hidden" name="image" value="<?php echo $row['image']; ?>">
<button class="btn cart-btn">Add to Cart</button>
</form>

</div>

<?php } ?>

</div>
<section class="banner">
    <h1>ACCESSORIES</h1>
    <p>Designed for Gamers, Creators & Professionals</p>
  </section>

  <!-- ACCESSORIES -->
 <div class="products">

<?php
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='accessories'");

while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="product">
<img src="<?php echo $row['image']; ?>">
<h2><?php echo $row['name']; ?></h2>
<p class="desc"><?php echo $row['description']; ?></p>
<p class="price">₹<?php echo $row['price']; ?></p>

<form action="Cart.php" method="POST">
<input type="hidden" name="product" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="hidden" name="image" value="<?php echo $row['image']; ?>">
<button class="btn cart-btn">Add to Cart</button>
</form>

</div>

<?php } ?>

</div>

</div>
<section class="banner">
    <h1>PC COMPONET</h1>
    <p>Designed for Gamers, Creators & Professionals</p>
  </section>

  <!-- ACCESSORIES -->
 <div class="products">

<?php
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='componet'");

while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="product">
<img src="<?php echo $row['image']; ?>">
<h2><?php echo $row['name']; ?></h2>
<p class="desc"><?php echo $row['description']; ?></p>
<p class="price">₹<?php echo $row['price']; ?></p>

<form action="Cart.php" method="POST">
<input type="hidden" name="product" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="hidden" name="image" value="<?php echo $row['image']; ?>">
<button class="btn cart-btn">Add to Cart</button>
</form>

</div>

<?php } ?>

</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-container">

    <!-- Brand -->
    <div class="footer-box">
      <h2>⚡ Vortex Infotech</h2>
      <p>High-performance PCs crafted for gamers, creators, and professionals.</p>
    </div>

    <!-- Links -->
    <div class="footer-box">
      <h3>Quick Links</h3>
      <a href="Home.php">Home</a>
      <a href="prebuild.php">Products</a>
      <a href="Cart.php">Cart</a>
      <a href="profile.php">Profile</a>
    </div>

    <!-- Support -->
    <div class="footer-box">
      <h3>Support</h3>
      <p>📧 vortex.infotech@gmail.com</p>
      <p>📞 +91 9876543210</p>
      <p>🚚 Fast Delivery</p>
      <p>🔒 Secure Payments</p>
    </div>

    <!-- Social -->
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