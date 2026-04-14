<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pre-Built PCs - Home</title>
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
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
  position: sticky;
  top: 0;
  z-index: 100;
}
.navbar .logo {
  font-size: 22px;
  font-weight: bold;
  color: #d4af37;
}
.navbar .nav-links a {
  margin-left: 20px;
  text-decoration: none;
  color: white;
  font-weight: bold;
  transition: color 0.3s;
}
.navbar .nav-links a:hover,
.navbar .nav-links a.active {
  color: #d4af37;
}
#cart-count {
  background: #d4af37;
  color: #111;
  padding: 2px 8px;
  border-radius: 50%;
  font-size: 12px;
  margin-left: 6px;
}

/* Hero Section */
.hero {
  height: 80vh;
  background: url('image/hero-pc.jpg') center/cover no-repeat;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  position: relative;
}
.hero::after {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.6);
}
.hero-content {
  position: relative;
  z-index: 1;
}
.hero h1 {
  font-size: 48px;
  color: #d4af37;
}
.hero p {
  margin: 15px 0;
  font-size: 18px;
  color: #ccc;
}
.btn {
  background: #d4af37;
  color: #111;
  border: none;
  padding: 12px 25px;
  border-radius: 25px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}
.btn:hover {
  background: #b8962f;
}

/* Products Section */
.products-section {
  padding: 60px 40px;
  max-width: 1200px;
  margin: auto;
}
.products-section h2 {
  text-align: center;
  font-size: 28px;
  margin-bottom: 30px;
  color: #d4af37;
}
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px;
}
.product-card {
  background: #1a1a1a;
  border-radius: 15px;
  padding: 20px;
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 25px rgba(212,175,55,0.3);
}
.product-card img {
  max-width: 100%;
  border-radius: 10px;
}
.product-card h3 {
  margin: 15px 0 5px;
}
.price {
  color: #d4af37;
  font-weight: bold;
  font-size: 18px;
}
.old-price {
  text-decoration: line-through;
  color: gray;
  font-size: 14px;
  margin-left: 10px;
}
.product-card button {
  background: #d4af37;
  color: #111;
  border: none;
  padding: 10px 20px;
  border-radius: 25px;
  cursor: pointer;
  font-weight: bold;
  margin-top: 10px;
}
.product-card button:hover {
  background: #b8962f;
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


  <nav class="navbar">
    <div class="logo">⚡ Vortex Infotech</div>
    <div class="nav-links">
      <a href="Home.php" class="active">HOME</a>
      <a href="prebuild.php">PRODUCTS</a>
      <a href="Cart.php">CART</a>
      <a href="profile.php">PROFILE</a>
    </div>
  </nav>


  <header class="hero">
    <div class="hero-content">
      <h1>Premium Pre-Built PC's</h1>
      <p>Designed for Gamers, Creators & Professionals</p>
      <a href="prebuild.php"><button class="btn">Shop Now</button></a>
    </div>
  </header>


  <section class="products-section">
    <h2>Categories</h2>
    <div class="products-grid">
      <div class="product-card">
        <img src="img/customPC.jpg" alt="Gaming Beast X1">
        <h3>Custome PCs</h3>
        <a href="prebuild.php"><button>Explore</button></a>
      </div>

      <div class="product-card">
        <img src="Img/accessories.jpg">
        <h3>PC ACCESSORIES</h3>
        <a href="prebuild.php"><button>Explore</button></a>
      </div>

      <div class="product-card">
        <img src="Img/components.jpg">
        <h3>PC COMPONET</h3>
        <a href="prebuild.php"><button>Explore</button></a>
      </div>


  </section>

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
