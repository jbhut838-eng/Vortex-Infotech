<?php include "db.php"; ?>

<?php
// ✅ ADD CATEGORY
if (isset($_POST['add_category'])) {
    $newCat = $_POST['new_category'];

    // check if exists
    $check = mysqli_query($conn, "SELECT * FROM products WHERE category='$newCat'");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Category already exists!')</script>";
    } else {
        // insert dummy row
        mysqli_query($conn, "INSERT INTO products (category) VALUES ('$newCat')");
        echo "<script>alert('Category Added ✅')</script>";
    }
}

// ✅ ADD PRODUCT
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $old = $_POST['old_price'];
    $image = $_POST['image'];
    $cat = $_POST['category'];

    mysqli_query($conn, "INSERT INTO products (name, description, price, old_price, image, category)
    VALUES ('$name','$desc','$price','$old','$image','$cat')");
}

// ✅ DELETE CATEGORY
if (isset($_GET['delete_cat'])) {
    $cat = $_GET['delete_cat'];
    mysqli_query($conn, "DELETE FROM products WHERE category='$cat'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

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
  padding:20px;
}

h2{
  color:#d4af37;
  margin-bottom:15px;
}

.form-box{
  background:#1a1a1a;
  padding:20px;
  border-radius:15px;
  margin-bottom:30px;
}

input{
  width:100%;
  padding:10px;
  margin:10px 0;
  border:none;
  border-radius:8px;
  background:#111;
  color:#fff;
}

button{
  background:#d4af37;
  color:#111;
  padding:10px;
  border:none;
  border-radius:20px;
  font-weight:bold;
  cursor:pointer;
  width:100%;
}

button:hover{
  background:#b8962e;
}

table{
  width:100%;
  border-collapse:collapse;
  background:#1a1a1a;
  border-radius:10px;
  overflow:hidden;
  margin-bottom:30px;
}

th, td{
  padding:12px;
  text-align:center;
}

th{
  background:#111;
  color:#d4af37;
}

tr:nth-child(even){
  background:#222;
}

.delete-btn{
  color:red;
  text-decoration:none;
  font-weight:bold;
}
</style>

</head>
<body>

<!-- 🔥 ADD CATEGORY -->
<h2>Add Category</h2>

<div class="form-box">
<form method="POST">
    <input type="text" name="new_category" placeholder="Enter category (pc, accessories, gpu...)" required>
    <button name="add_category">Add Category</button>
</form>
</div>

<!-- 🔥 ADD PRODUCT -->
<h2>Add Product</h2>

<div class="form-box">
<form method="POST">

    <input type="text" name="name" placeholder="Product Name" required>
    <input type="text" name="desc" placeholder="Description" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="old_price" placeholder="Old Price">
    <input type="text" name="image" placeholder="Image Path (img/pc1.jpg)" required>

    <!-- SMART CATEGORY -->
    <input list="categoryList" name="category" placeholder="Select or type category" required>

    <datalist id="categoryList">
    <?php
    $catRes = mysqli_query($conn, "SELECT DISTINCT category FROM products");
    while ($cat = mysqli_fetch_assoc($catRes)) {
        echo "<option value='{$cat['category']}'>";
    }
    ?>
    </datalist>

    <button name="add">Add Product</button>
</form>
</div>

<!-- 🔥 CATEGORY LIST -->
<h2>All Categories</h2>

<table>
<tr>
<th>Category</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT DISTINCT category FROM products");

while ($row = mysqli_fetch_assoc($res)) {
    if (!empty($row['category'])) {
        echo "<tr>
        <td>{$row['category']}</td>
        <td>
            <a class='delete-btn' href='?delete_cat={$row['category']}'>Delete</a>
        </td>
        </tr>";
    }
}
?>

</table>

<hr>

<!-- 🔥 KEEP YOUR PRODUCT TABLE -->
<h2>All Products</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Old Price</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php
// Hide dummy category rows
$res = mysqli_query($conn, "SELECT * FROM products WHERE name IS NOT NULL");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>₹{$row['price']}</td>
    <td>₹{$row['old_price']}</td>
    <td>{$row['category']}</td>
    <td>
        <a class='delete-btn' href='delete.php?id={$row['id']}'>Delete</a>
    </td>
    </tr>";
}
?>

</table>

</body>
</html>