<?php include('includes/header.php'); ?>

<?php
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = (int)$_SESSION['user_id'];

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Orders</h2>
            <p class="text-muted mb-0">Track your recent purchases and delivery details.</p>
        </div>
        <a href="shop.php" class="btn btn-primary rounded-3">Continue Shopping</a>
    </div>

    <?php if ($orders && mysqli_num_rows($orders) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($orders)): ?>
            <?php
            $order_id = (int)$order['id'];

            $items = mysqli_query($conn, "
                SELECT oi.quantity, oi.price, p.product_name, p.image
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = $order_id
            ");
            ?>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">Order #<?php echo $order['id']; ?></h5>
                                    <p class="text-muted mb-0">Placed on <?php echo $order['created_at']; ?></p>
                                </div>
                                <div>
                                    <?php
                                    $status = $order['status'];
                                    $badgeClass = 'bg-secondary';

                                    if ($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                    elseif ($status == 'Processing') $badgeClass = 'bg-info text-dark';
                                    elseif ($status == 'Completed') $badgeClass = 'bg-success';
                                    elseif ($status == 'Cancelled') $badgeClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> px-3 py-2 rounded-pill">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3">Ordered Items</h6>

                            <?php if ($items && mysqli_num_rows($items) > 0): ?>
                                <?php while($item = mysqli_fetch_assoc($items)): ?>
                                    <div class="d-flex align-items-center border rounded-3 p-3 mb-3">
                                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                             width="70" height="70"
                                             style="object-fit:cover; border-radius:10px;"
                                             onerror="this.src='https://via.placeholder.com/70?text=No+Image';">

                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="mb-1 fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            <small class="text-muted">
                                                Qty: <?php echo $item['quantity']; ?> × ₹<?php echo $item['price']; ?>
                                            </small>
                                        </div>

                                        <div class="fw-bold text-success">
                                            ₹<?php echo $item['quantity'] * $item['price']; ?>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="alert alert-light border rounded-4 mb-0">No items found for this order.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <h6 class="fw-bold mb-3">Delivery Details</h6>
                                <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                <p class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                <p class="mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                <p class="mb-2"><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                                <p class="mb-3"><strong>Pincode:</strong> <?php echo htmlspecialchars($order['pincode']); ?></p>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Total Amount</span>
                                    <span class="fw-bold text-success fs-5">₹<?php echo $order['total_amount']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info rounded-4">
            You have not placed any orders yet.
        </div>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>