<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if (!empty($image)) {
        move_uploaded_file($tmp, "../uploads/" . $image);
    }

    $query = "INSERT INTO products(category_id, product_name, description, price, image, stock)
              VALUES($category_id, '$name', '$desc', $price, '$image', $stock)";
    mysqli_query($conn, $query);

    $message = "<div class='alert alert-success'>Product added successfully.</div>";
}

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add Product</h2>
    <?php echo $message; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" class="form-control mb-3" placeholder="Product Name" required>
        <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>
        <input type="number" step="0.01" name="price" class="form-control mb-3" placeholder="Price" required>
        <input type="number" name="stock" class="form-control mb-3" placeholder="Stock" required>

        <select name="category_id" class="form-select mb-3" required>
            <option value="">Select Category</option>
            <?php while($cat = mysqli_fetch_assoc($cats)): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <input type="file" name="image" class="form-control mb-3" required>
        <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>