<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($res);

if (!$product) {
    header("Location: manage_products.php");
    exit();
}

$message = "";

if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/" . $image);

        mysqli_query($conn, "UPDATE products SET
            category_id = $category_id,
            product_name = '$name',
            description = '$desc',
            price = $price,
            stock = $stock,
            image = '$image'
            WHERE id = $id");
    } else {
        mysqli_query($conn, "UPDATE products SET
            category_id = $category_id,
            product_name = '$name',
            description = '$desc',
            price = $price,
            stock = $stock
            WHERE id = $id");
    }

    $message = "<div class='alert alert-success'>Product updated successfully.</div>";

    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($res);
}

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Product</h2>
    <?php echo $message; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" class="form-control mb-3" value="<?php echo $product['product_name']; ?>" required>
        <textarea name="description" class="form-control mb-3"><?php echo $product['description']; ?></textarea>
        <input type="number" step="0.01" name="price" class="form-control mb-3" value="<?php echo $product['price']; ?>" required>
        <input type="number" name="stock" class="form-control mb-3" value="<?php echo $product['stock']; ?>" required>

        <select name="category_id" class="form-select mb-3" required>
            <?php while($cat = mysqli_fetch_assoc($cats)): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if($cat['id'] == $product['category_id']) echo 'selected'; ?>>
                    <?php echo $cat['category_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <p>Current Image:</p>
        <img src="../uploads/<?php echo $product['image']; ?>" width="100" class="mb-3"><br>

        <input type="file" name="image" class="form-control mb-3">
        <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
        <a href="manage_products.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>