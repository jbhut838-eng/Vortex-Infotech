<?php
$conn = mysqli_connect("localhost", "root", "", "vortex_infotech");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>