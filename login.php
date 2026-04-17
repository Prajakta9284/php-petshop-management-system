<?php include('includes/header.php'); ?>

<?php
$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('admin/dashboard.php');
        } else {
            redirect('index.php');
        }
    } else {
        $message = "<div class='alert alert-danger rounded-4'>Invalid email or password.</div>";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h2 class="fw-bold text-center mb-3">Login</h2>
                <p class="text-muted text-center mb-4">Welcome back to PetShop</p>

                <?php echo $message; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary btn-lg w-100 rounded-3">Login</button>

                    <p class="text-center mt-3 mb-0">
                        Don’t have an account?
                        <a href="register.php" class="fw-semibold">Register</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>