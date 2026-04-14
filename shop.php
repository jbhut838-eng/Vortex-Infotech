<?php
session_start();
$conn = new mysqli("localhost","root","","vortex_infotech");

// Create cart session if not exists
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Add to cart
if(isset($_POST['add'])){
    $id = $_POST['id'];

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

// Remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vortex Shop</title>

<style>
body{background:#0f0f0f;color:white;font-family:Poppins;}
.nav{background:#111;padding:15px;}
.products{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;padding:20px;}
.card{background:#1a1a1a;padding:15px;border-radius:10px;text-align:center;}
.card img{width:100%;}
button{background:#d4af37;border:none;padding:10px;margin-top:10px;}
.cart{background:#111;padding:20px;margin:20px;}
</style>

</head>
<body>

<div class="nav">
  ⚡ Vortex Infotech | Cart Items: <?php echo count($_SESSION['cart']); ?>
</div>

<h2 style="padding:20px;">Products</h2>

<div class="products">

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
?>

<div class="card">
  <img src="<?php echo $row['image']; ?>">
  <h3><?php echo $row['name']; ?></h3>
  <p><?php echo $row['description']; ?></p>
  <p>₹<?php echo $row['price']; ?></p>

  <form method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button name="add">Add to Cart</button>
  </form>
</div>

<?php } ?>

</div>

<!-- CART SECTION -->
<div class="cart">
<h2>Your Cart</h2>

<?php
$total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $res->fetch_assoc();

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>

<p>
<?php echo $product['name']; ?> 
(<?php echo $qty; ?>) - ₹<?php echo $subtotal; ?>

<a href="?remove=<?php echo $id; ?>" style="color:red;">Remove</a>
</p>

<?php } ?>

<h3>Total: ₹<?php echo $total; ?></h3>

</div>

</body>
</html>