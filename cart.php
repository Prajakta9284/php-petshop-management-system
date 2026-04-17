<?php include('includes/header.php'); ?>

<?php
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = "";

/* Add product to cart */
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];

    $result = mysqli_query($conn, "SELECT id, product_name, stock FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $currentQty = $_SESSION['cart'][$id] ?? 0;

        if ($product['stock'] <= 0) {
            $message = "<div class='alert alert-danger rounded-4'>This product is out of stock.</div>";
        } elseif ($currentQty < $product['stock']) {
            $_SESSION['cart'][$id] = $currentQty + 1;
            $message = "<div class='alert alert-success rounded-4'>Product added to cart.</div>";
        } else {
            $message = "<div class='alert alert-warning rounded-4'>You cannot add more than available stock.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger rounded-4'>Product not found.</div>";
    }
}

/* Remove product from cart */
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        $message = "<div class='alert alert-success rounded-4'>Product removed from cart.</div>";
    }
}

/* Update cart quantities */
if (isset($_POST['update_cart']) && isset($_POST['qty']) && is_array($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;

        $result = mysqli_query($conn, "SELECT id, stock FROM products WHERE id = $id");
        $product = mysqli_fetch_assoc($result);

        if (!$product) {
            unset($_SESSION['cart'][$id]);
            continue;
        }

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } elseif ($qty <= $product['stock']) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            $_SESSION['cart'][$id] = $product['stock'];
            $message .= "<div class='alert alert-warning rounded-4 mb-2'>Quantity for product ID $id was adjusted to available stock (" . $product['stock'] . ").</div>";
        }
    }
}

/* Remove cart items whose products no longer exist */
foreach ($_SESSION['cart'] as $id => $qty) {
    $id = (int)$id;
    $check = mysqli_query($conn, "SELECT id FROM products WHERE id = $id");
    if (!$check || mysqli_num_rows($check) == 0) {
        unset($_SESSION['cart'][$id]);
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Your Cart</h2>

    <?php echo $message; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form method="POST">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Image</th>
                                <th>Price</th>
                                <th width="130">Quantity</th>
                                <th>Total</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grand_total = 0;

                            foreach ($_SESSION['cart'] as $id => $qty):
                                $id = (int)$id;
                                $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                                $product = mysqli_fetch_assoc($result);

                                if (!$product) continue;

                                if ($qty > $product['stock']) {
                                    $_SESSION['cart'][$id] = $product['stock'];
                                    $qty = $product['stock'];
                                }

                                if ($qty <= 0) {
                                    unset($_SESSION['cart'][$id]);
                                    continue;
                                }

                                $total = $product['price'] * $qty;
                                $grand_total += $total;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                <td>
                                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>"
                                         width="70" height="70"
                                         style="object-fit:cover; border-radius:10px;"
                                         alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/70?text=No+Image';">
                                </td>
                                <td>₹<?php echo $product['price']; ?></td>
                                <td>
                                    <input type="number"
                                           name="qty[<?php echo $id; ?>]"
                                           value="<?php echo $qty; ?>"
                                           min="1"
                                           max="<?php echo $product['stock']; ?>"
                                           class="form-control">
                                </td>
                                <td>₹<?php echo $total; ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-sm btn-danger">Remove</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-4">
                <div class="mb-2">
                    <button type="submit" name="update_cart" class="btn btn-outline-primary">Update Cart</button>
                    <a href="shop.php" class="btn btn-outline-secondary">Continue Shopping</a>
                </div>
                <div class="text-end">
                    <h4 class="fw-bold">Grand Total: <span class="text-success">₹<?php echo $grand_total; ?></span></h4>
                    <a href="checkout.php" class="btn btn-success btn-lg mt-2">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-info rounded-4">Your cart is empty.</div>
        <a href="shop.php" class="btn btn-primary">Go to Shop</a>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>