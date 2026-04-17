<?php include('includes/header.php'); ?>

<?php
$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $confirm_password = md5($_POST['confirm_password']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-warning rounded-4'>Email already registered.</div>";
    } elseif ($password !== $confirm_password) {
        $message = "<div class='alert alert-danger rounded-4'>Passwords do not match.</div>";
    } else {
        mysqli_query($conn, "INSERT INTO users(name, email, password, role) VALUES('$name', '$email', '$password', 'customer')");
        $message = "<div class='alert alert-success rounded-4'>Registration successful. <a href='login.php'>Login now</a></div>";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h2 class="fw-bold text-center mb-3">Create Account</h2>
                <p class="text-muted text-center mb-4">Join PetShop and start shopping for your pets</p>

                <?php echo $message; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control form-control-lg rounded-3" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary btn-lg w-100 rounded-3">Register</button>

                    <p class="text-center mt-3 mb-0">
                        Already have an account?
                        <a href="login.php" class="fw-semibold">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>