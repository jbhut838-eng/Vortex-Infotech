<?php
session_start();
include __DIR__ . "/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile | Vortex Infotech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- ✅ YOUR SAME CSS (UNCHANGED) -->
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { background:#0f0f0f; color:#fff; }

    .navbar { display:flex; justify-content:space-between; align-items:center; background:#111; padding:15px 40px; }
    .logo { font-size:22px; font-weight:bold; color:#d4af37; }

    .nav-links a { margin-left:20px; text-decoration:none; color:white; font-weight:bold; }
    .nav-links a.active, .nav-links a:hover { color:#d4af37; }

    .profile-container { max-width:900px; margin:60px auto; background:#1a1a1a; border-radius:20px; padding:40px; box-shadow:0 10px 25px rgba(212,175,55,0.25); }

    .profile-header { display:flex; align-items:center; gap:30px; margin-bottom:30px; }

    .profile-avatar {
      width:120px; height:120px; border-radius:50%;
      background:#d4af37; color:#111;
      display:flex; align-items:center; justify-content:center;
      font-size:40px; font-weight:bold;
    }

    .profile-info h2 { color:#d4af37; margin-bottom:8px; }
    .profile-info p { color:#ccc; font-size:15px; }

    .profile-details { margin-top:20px; }
    .logout-container{
  display:flex;
  justify-content:center;
  margin-top:15px;
}

    .detail-row { display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid #333; }

    .detail-row span { color:#ccc; }
    .detail-row strong { color:#fff; }

    .profile-actions { display:flex; justify-content:center; gap:15px; margin-top:30px; }

    .btn { padding:12px 25px; border-radius:25px; border:none; font-weight:bold; cursor:pointer; transition:0.3s; }

    .btn-edit { background:#d4af37; color:#111; flex:2; }
    .btn-edit:hover { background:#b8962f; }

    .btn-logout { flex:1; background:transparent; color: red; border:2px solid red; }
    .btn-logout:hover { background: red; color: white; }

    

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
<nav class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div class="nav-links">
    <a href="Home.php">HOME</a>
    <a href="prebuild.php">PRODUCTS</a>
    <a href="Cart.php">CART</a>
    <a href="profile.php" class="active">PROFILE</a>
  </div>
</nav>

<!-- Profile -->
<div class="profile-container">
  <div class="profile-header">

    <!-- Avatar -->
    <div class="profile-avatar">
      <?php echo strtoupper(substr($user['name'],0,1)); ?>
    </div>

    <div class="profile-info">
      <h2><?php echo $user['name']; ?></h2>
      <p>Customer</p>
    </div>
  </div>

  <div class="profile-details">

    <div class="detail-row">
      <span>Email</span>
      <strong><?php echo $user['email']; ?></strong>
    </div>

    <div class="detail-row">
      <span>Phone</span>
      <strong><?php echo $user['phone'] ?? 'Not Added'; ?></strong>
    </div>

    <div class="detail-row">
      <span>Address</span>
      <strong><?php echo $user['address'] ?? 'Not Added'; ?></strong>
    </div>

    <div class="detail-row">
      <span>Member Since</span>
      <strong>
        <?php 
        if(isset($user['created_at'])){
          echo date("Y", strtotime($user['created_at']));
        } else {
          echo "N/A";
        }
        ?>
      </strong>
    </div>

  </div>

  <!-- Buttons -->
  <div class="profile-actions">

  <a href="edit_profile.php">
    <button class="btn btn-edit">Edit Profile</button>
  </a>

  <a href="orders.php">
    <button class="btn btn-edit">View Orders</button>
  </a>

</div>

<!-- 🔴 Logout Button Separate -->
<div class="logout-container">
  <a href="login.php">
    <button class="btn btn-logout">Logout</button>
  </a>
</div>
</div>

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