<?php
session_start();

$conn = mysqli_connect("localhost","root","","trendy_covers");

// CREATE TABLE IF NOT EXISTS
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_name VARCHAR(255),
    price INT,
    quantity INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Vortex Infotech</title>

<style>
/* ✅ YOUR ORIGINAL CSS (UNCHANGED) */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #0f0f0f;
  color: white;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #111;
  padding: 15px 40px;
}
.logo { font-size: 22px; font-weight: bold; color: #d4af37; }
.nav-links a {
  margin-left: 20px;
  text-decoration: none;
  color: white;
  font-weight: bold;
}
.nav-links a:hover { color: #d4af37; }

.checkout-section {
  max-width: 1200px;
  margin: auto;
  padding: 40px 20px;
}
.checkout-section h1 {
  text-align: center;
  color: #d4af37;
}

.checkout-container {
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
}

.checkout-form {
  flex: 2;
  background: #1a1a1a;
  padding: 25px;
  border-radius: 15px;
}
.checkout-form h3 { color: #d4af37; }

.checkout-form input,
.checkout-form textarea,
.checkout-form select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  background: #2a2a2a;
  border: none;
  color: white;
  border-radius: 8px;
}

.place-order {
  background: #d4af37;
  color: #111;
  border: none;
  padding: 12px;
  border-radius: 25px;
  width: 100%;
  cursor: pointer;
  font-weight: bold;
}
.place-order:hover { background: #b8962f; }

.summary-box {
  flex: 1;
  background: #1a1a1a;
  padding: 20px;
  border-radius: 15px;
}
.summary-box h3 {
  color: #d4af37;
  text-align: center;
}

.footer {
  background: #111;
  text-align: center;
  padding: 20px;
  margin-top: 40px;
}

.popup {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  display: none;
  justify-content: center;
  align-items: center;
}

.popup-box {
  background: #1a1a1a;
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  animation: pop 0.4s ease;
}

.popup-box h2 { color: #d4af37; }

.popup-box button {
  margin-top: 15px;
  padding: 10px 20px;
  border: none;
  background: #d4af37;
  color: #111;
  border-radius: 20px;
  cursor: pointer;
}

@keyframes pop {
  from {transform: scale(0.6); opacity: 0;}
  to {transform: scale(1); opacity: 1;}
}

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

<nav class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div class="nav-links">
    <a href="Home.php">HOME</a>
    <a href="prebuild.php">PRODUCTS</a>
    <a href="Cart.php">CART</a>
    <a href="profile.php">PROFILE</a>
  </div>
</nav>

<section class="checkout-section">
  <h1>Checkout</h1>

  <div class="checkout-container">

    <div class="checkout-form">
      <h3>Billing Details</h3>

      <form id="checkoutForm">
        <input type="text" id="name" placeholder="Full Name">
        <input type="email" id="email" placeholder="Email">
        <input type="tel" id="phone" placeholder="Phone">
        <textarea id="address" placeholder="Address"></textarea>

        <select id="payment">
          <option value="">Select Payment</option>
          <option>UPI</option>
          <option>Card</option>
          <option>COD</option>
        </select>

        <button type="submit" class="place-order">Place Order</button>
      </form>
    </div>

    <div class="summary-box">
      <h3>Order Summary</h3>

      <?php
      $total = 0;
      $itemCount = 0;

      if (!empty($_SESSION['cart'])) {
          foreach ($_SESSION['cart'] as $name => $item) {
              $subtotal = $item['price'] * $item['qty'];
              $total += $subtotal;
              $itemCount += $item['qty'];

              echo "<p>$name × {$item['qty']} = ₹$subtotal</p>";
          }
      } else {
          echo "<p>Your cart is empty 🛒</p>";
      }
      ?>

      <hr>
      <p><strong>Total Items: <?php echo $itemCount; ?></strong></p>
      <p><strong>Total: ₹<?php echo $total; ?></strong></p>
    </div>

  </div>
</section>

<div id="popup" class="popup">
  <div class="popup-box">
    <h2>🎉 Order Placed!</h2>
    <p>Your order is successfully placed.</p>
    <button onclick="closePopup()">OK</button>
  </div>
</div>



<script>
// ✅ UPDATED JS (ONLY LOGIC CHANGED)
document.getElementById("checkoutForm").addEventListener("submit", function(e){
  e.preventDefault();

  let name = document.getElementById("name").value;
  let email = document.getElementById("email").value;
  let phone = document.getElementById("phone").value;
  let address = document.getElementById("address").value;
  let payment = document.getElementById("payment").value;

  if(name && email && phone && address && payment){

    let form = document.createElement("form");
    form.method = "POST";

    let input = document.createElement("input");
    input.type = "hidden";
    input.name = "place_order";
    input.value = "1";

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();

  } else {
    alert("Please fill all fields ⚠️");
  }
});

function closePopup(){
  document.getElementById("popup").style.display = "none";
}
</script>

<?php
// ✅ ORDER LOGIC (ADDED ONLY)
if(isset($_POST['place_order'])){

    if(!isset($_SESSION['user_id'])){
        echo "<script>alert('Please login first'); window.location='login.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];

    if(!empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $name => $item){

            $price = $item['price'];
            $qty = $item['qty'];

            mysqli_query($conn, "INSERT INTO orders (user_id, product_name, price, quantity)
            VALUES ('$user_id','$name','$price','$qty')");
        }

        unset($_SESSION['cart']);

        echo "<script>
            document.getElementById('popup').style.display='flex';
            setTimeout(()=>{ window.location='orders.php'; },2000);
        </script>";
    }
}
?>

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