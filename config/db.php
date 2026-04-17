<?php
$conn = mysqli_connect("localhost", "root", "", "pet_shop");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>