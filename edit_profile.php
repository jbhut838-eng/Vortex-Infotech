<?php
session_start();
include __DIR__ . "/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_query($conn, "UPDATE users SET 
        name='$name',
        phone='$phone',
        address='$address'
        WHERE id=$id");

    header("Location: profile.php");
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile | Vortex Infotech</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body {
  background:#0f0f0f;
  color:#fff;
}

/* Navbar */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#111;
  padding:15px 40px;
}

.logo {
  font-size:22px;
  font-weight:bold;
  color:#d4af37;
}

.nav-links a {
  margin-left:20px;
  text-decoration:none;
  color:white;
  font-weight:bold;
}

.nav-links a:hover {
  color:#d4af37;
}

/* Container */
.edit-container {
  max-width:600px;
  margin:60px auto;
  background:#1a1a1a;
  padding:40px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(212,175,55,0.25);
  text-align:center;
}

.edit-container h2 {
  color:#d4af37;
  margin-bottom:20px;
}

/* Inputs */
.edit-container input {
  width:100%;
  padding:12px;
  margin:10px 0;
  border:none;
  border-radius:25px;
  outline:none;
  background:#333;
  color:white;
}

/* Buttons */
.btn {
  padding:12px 25px;
  border-radius:25px;
  border:none;
  font-weight:bold;
  cursor:pointer;
  margin-top:15px;
}

.btn-save {
  background:#d4af37;
  color:#111;
}

.btn-save:hover {
  background:#b8962f;
}

.btn-back {
  background:transparent;
  border:2px solid #d4af37;
  color:#d4af37;
  margin-left:10px;
}

.btn-back:hover {
  background:#d4af37;
  color:#111;
}

/* Footer */
.footer {
  text-align:center;
  padding:20px;
  background:#111;
  margin-top:60px;
  font-size:14px;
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
  </div>
</div>

<!-- Edit Form -->
<div class="edit-container">
  <h2>Edit Profile</h2>

  <form method="POST">
    <input type="text" name="name" value="<?php echo $user['name']; ?>" placeholder="Name">
    <input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Phone">
    <input type="text" name="address" value="<?php echo $user['address']; ?>" placeholder="Address">

    <button class="btn btn-save" name="update">Save Changes</button>
    
    <a href="profile.php">
      <button type="button" class="btn btn-back">Cancel</button>
    </a>
  </form>
</div>

<!-- Footer -->
<div class="footer">
  <p>| 📧 vortex.infotech@gmail.com |</p>
</div>

</body>
</html>