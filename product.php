<?php include('includes/header.php'); ?>

<?php
if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT p.*, c.category_name 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.id = $id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    redirect('shop.php');
}
?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                     style="width:100%; height:450px; object-fit:cover;"
                     onerror="this.src='https://via.placeholder.com/600x450?text=No+Image';">
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <span class="badge bg-primary mb-3" style="width:fit-content;">
                    <?php echo htmlspecialchars($product['category_name'] ?? 'Pet Product'); ?>
                </span>

                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['product_name']); ?></h2>

                <h3 class="text-success fw-bold mb-3">₹<?php echo $product['price']; ?></h3>

                <p class="text-muted">
                    <?php
                    if (!empty($product['description'])) {
                        echo nl2br(htmlspecialchars($product['description']));
                    } else {
                        echo 'This is a premium quality pet product designed for comfort, fun, and daily use.';
                    }
                    ?>
                </p>

                <p class="mb-2"><strong>Stock Available:</strong> <?php echo $product['stock']; ?></p>

                <div class="d-flex gap-3 mt-4">
                    <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-primary btn-lg">Add to Cart</a>
                    <a href="shop.php" class="btn btn-outline-secondary btn-lg">Back to Shop</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>