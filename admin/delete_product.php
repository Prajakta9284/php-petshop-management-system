<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: manage_products.php");
exit();