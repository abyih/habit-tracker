<?php include 'head.php'; ?>

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-5">
            <h1 class="text-center mb-5 fw-bold text-primary">Habit Tracker</h1>
            <h2 class="mb-4 text-center">Register</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="../controllers/registerController.php" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="name" placeholder="Enter Name"
                        value="<?= isset($_SESSION['old']['name']) ? htmlspecialchars($_SESSION['old']['name']) : ''; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Enter @domain.com"
                        value="<?= isset($_SESSION['old']['email']) ? htmlspecialchars($_SESSION['old']['email']) : ''; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" name="confirm-password" placeholder="Confirm Password"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <?php unset($_SESSION['old']); ?>

            <div class="mt-3 text-center">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'scripts.php'; ?>