<?php include('includes/header.php'); ?>

<?php
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if ($category_filter > 0) {
    $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $category_filter ORDER BY id DESC");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Shop Products</h2>
            <p class="text-muted mb-0">Find the best essentials for your pets.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Categories</h5>
                    <a href="shop.php" class="btn btn-sm <?php echo ($category_filter == 0) ? 'btn-primary' : 'btn-outline-primary'; ?> w-100 mb-2">All Products</a>

                    <?php if ($categories && mysqli_num_rows($categories) > 0): ?>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <a href="shop.php?category=<?php echo $cat['id']; ?>"
                               class="btn btn-sm <?php echo ($category_filter == $cat['id']) ? 'btn-primary' : 'btn-outline-secondary'; ?> w-100 mb-2">
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row g-4">
                <?php if ($products && mysqli_num_rows($products) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($products)): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="card product-card border-0 shadow-sm rounded-4 h-100">
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                                     class="card-img-top"
                                     alt="<?php echo htmlspecialchars($row['product_name']); ?>"
                                     style="height:220px; object-fit:cover;"
                                     onerror="this.src='https://via.placeholder.com/400x300?text=No+Image';">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($row['product_name']); ?></h5>
                                    <p class="text-muted small flex-grow-1">
                                        <?php
                                        if (!empty($row['description'])) {
                                            echo htmlspecialchars(substr($row['description'], 0, 70)) . '...';
                                        } else {
                                            echo 'Best quality product for your pet.';
                                        }
                                        ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="fw-bold text-success fs-5">₹<?php echo $row['price']; ?></span>
                                        <span class="badge bg-light text-dark">Stock: <?php echo $row['stock']; ?></span>
                                    </div>
                                    <div class="mt-3 d-flex gap-2">
                                        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-50">View</a>
                                        <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-primary w-50">Add</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info rounded-4">No products found.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>