<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔍 CHECK ADMIN FIRST
    $admin = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");

    if (mysqli_num_rows($admin) > 0) {
        $row = mysqli_fetch_assoc($admin);

        // if using simple password
        if ($password == $row['password']) {
            $_SESSION['admin'] = $row['email'];
            header("Location: admin.php");
            exit();
        }

        // if using hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['email'];
            header("Location: admin.php");
            exit();
        }

        $error = "Wrong Admin Password!";
    } else {

        // 🔍 CHECK NORMAL USER
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];

                header("Location: Home.php");
                exit();
            } else {
                $error = "Wrong Password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Vortex Infotech</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background: #0f0f0f;
  color: #fff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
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

.login-container {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.login-card {
  background: #1a1a1a;
  padding: 40px;
  border-radius: 20px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 10px 25px rgba(212,175,55,0.25);
  text-align: center;
}

.login-card h2 {
  color: #d4af37;
  margin-bottom: 10px;
}

.login-card p {
  color: #ccc;
  font-size: 14px;
  margin-bottom: 25px;
}

.login-card input {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 15px;
  border-radius: 25px;
  border: none;
  outline: none;
}

.login-btn {
  width: 100%;
  background: #d4af37;
  color: #111;
  border: none;
  padding: 12px;
  border-radius: 25px;
  font-weight: bold;
  cursor: pointer;
}

.login-btn:hover {
  background: #b8962f;
}

.error {
  color: red;
  margin-bottom: 10px;
}

.login-links {
  margin-top: 20px;
  font-size: 14px;
}

.login-links a {
  color: #d4af37;
  text-decoration: none;
}

.footer {
  background: #111;
  text-align: center;
  padding: 15px;
  font-size: 14px;
}
</style>
</head>

<body>

<nav class="navbar">
  <div class="logo">⚡ Vortex Infotech</div>
  <div class="nav-links">
    <a href="login.php" class="active">LOGIN</a>
  </div>
</nav>

<div class="login-container">
  <div class="login-card">
    <h2>Welcome Back</h2>
    <p>Login to your account</p>

    <!-- Show Error -->
    <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>

    <form method="post">
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="login-links">
      Don’t have an account?
      <a href="registration.php">Register</a>
    </div>
  </div>
</div>

<footer class="footer">
  <p>| 📧 vortex.infotech@gmail.com |</p>
</footer>

</body>
</html>