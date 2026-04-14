<?php
session_start();

// Create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ADD TO CART
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product'])) {
    $name = $_POST['product'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    if (isset($_SESSION['cart'][$name])) {
        $_SESSION['cart'][$name]['qty']++;
    } else {
        $_SESSION['cart'][$name] = [
            "price" => $price,
            "qty" => 1,
            "image" => $image
        ];
    }
}

// INCREASE
if (isset($_POST['increase'])) {
    $_SESSION['cart'][$_POST['increase']]['qty']++;
}

// DECREASE
if (isset($_POST['decrease'])) {
    $_SESSION['cart'][$_POST['decrease']]['qty']--;

    if ($_SESSION['cart'][$_POST['decrease']]['qty'] <= 0) {
        unset($_SESSION['cart'][$_POST['decrease']]);
    }
}

// REMOVE
if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][$_POST['remove']]);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #0f0f0f;
  color: white;
}

/* Navbar */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #111;
  padding: 15px 40px;
}
.logo {
  font-size: 22px;
  font-weight: bold;
  color: #d4af37;
}

.nav-links a {
  margin-left: 20px;
  text-decoration: none;
  color: white;
  font-weight: bold;
  transition: color 0.3s;
}
.nav-links a:hover,
.nav-links a.active {
  color: #d4af37;
}

/* Layout */
.cart-section {
  max-width: 1200px;
  margin: auto;
  padding: 40px 20px;
}

.cart-container {
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
}

/* Cart Items */
.cart-items {
  flex: 2;
}

.cart-item {
  background: #1a1a1a;
  border-radius: 15px;
  padding: 20px;
  display: flex;
  align-items: center;
  margin-bottom: 20px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
}

.cart-item img {
  width: 120px;
  border-radius: 10px;
}

.item-info {
  margin-left: 20px;
  flex: 1;
}

.price {
  color: #d4af37;
  font-weight: bold;
}

.item-actions {
  margin-top: 10px;
}

.qty-btn {
  background: #333;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 5px;
  cursor: pointer;
}

.remove-btn {
  background: red;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 5px;
}

/* Summary */
.summary-box {
  flex: 1;
  background: #1a1a1a;
  padding: 25px;
  border-radius: 15px;
}

.checkout-btn {
  width: 100%;
  background: #d4af37;
  color: black;
  padding: 12px;
  border: none;
  border-radius: 25px;
  margin-top: 15px;
  cursor: pointer;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div class="nav-links">
    <a href="Home.php" >HOME</a>
    <a href="prebuild.php" >PRODUCTS</a>
    <a href="Cart.php" class="active" >CART</a>
    <a href="profile.php">PROFILE</a>
  </div>
</div>

<section class="cart-section">
<h1 style="text-align:center; color:#d4af37;">🛒 Your Cart</h1>

<div class="cart-container">

<div class="cart-items">

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $name => $item) {
        $subtotal = $item['price'] * $item['qty'];
        $total += $subtotal;
?>

<div class="cart-item">
    <img src="<?php echo $item['image']; ?>">

    <div class="item-info">
        <h3><?php echo $name; ?></h3>
        <p class="price">₹<?php echo $item['price']; ?></p>

        <div class="item-actions">

            <form method="POST" style="display:inline;">
                <input type="hidden" name="decrease" value="<?php echo $name; ?>">
                <button class="qty-btn">−</button>
            </form>

            <span><?php echo $item['qty']; ?></span>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="increase" value="<?php echo $name; ?>">
                <button class="qty-btn">+</button>
            </form>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="remove" value="<?php echo $name; ?>">
                <button class="remove-btn">Remove</button>
            </form>

        </div>

        <p>Subtotal: ₹<?php echo $subtotal; ?></p>
    </div>
</div>

<?php
    }
} else {
    echo "<p>Cart is empty 🛒</p>";
}
?>

</div>

<!-- Summary -->
<div class="summary-box">
    <h3 style="color:#d4af37;">Order Summary</h3>

    <?php
    foreach ($_SESSION['cart'] as $name => $item) {
        echo "<p>$name × {$item['qty']} = ₹" . ($item['price'] * $item['qty']) . "</p>";
    }
    ?>

    <hr>
    <h2>Total: ₹<?php echo $total; ?></h2>

    <a href="Checkout.php">
        <button class="checkout-btn">Proceed to Checkout</button>
    </a>
</div>

</div>
</section>

</body>
</html>