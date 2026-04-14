<?php
session_start();

// DB Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vortex_infotech";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Register Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {

        // Check existing email
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            $error = "Email already exists!";
        } else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert data
            $sql = "INSERT INTO users (name, email, password) 
                    VALUES ('$name', '$email', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>
                alert('Registration successful!!');
                window.location.href='login.php';
                </script>";
                exit();
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Vortex Infotech</title>

<style>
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
}
.nav-links a:hover,
.nav-links a.active {
  color: #d4af37;
}

.register-section {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 60px 20px;
}
.register-box {
  background: #1a1a1a;
  padding: 30px;
  border-radius: 15px;
  width: 400px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
}

.register-box h2 {
  color: #d4af37;
}

.input-group {
  margin-bottom: 15px;
  text-align: left;
}
.input-group input {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: none;
  background: #2a2a2a;
  color: white;
}

.error {
  color: red;
  margin-bottom: 10px;
}

.register-btn {
  background: #d4af37;
  color: #111;
  border: none;
  padding: 12px;
  border-radius: 25px;
  width: 100%;
  font-weight: bold;
  cursor: pointer;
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
    <a href="login.php">LOGIN</a>
  </div>
</nav>

<section class="register-section">
  <div class="register-box">
    <h2>Create Account</h2>

    <!-- Error Message -->
    <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>

    <form method="POST">
      <div class="input-group">
        <input type="text" name="name" placeholder="Full Name" required>
      </div>

      <div class="input-group">
        <input type="email" name="email" placeholder="Email Address" required>
      </div>

      <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <div class="input-group">
        <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
      </div>

      <button class="register-btn" type="submit">Register</button>
    </form>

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