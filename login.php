<?php

require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect(baseUrl('index.php'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (login($email, $password)) {

        if (isAdminUser()) {
            redirect(baseUrl('admin/'));
        }

        redirect(baseUrl('index.php'));

    } else {
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login';

require_once 'includes/header.php';
?>

<section class="auth-section">

    <div class="container">

        <div class="auth-card">

            <h1>Login</h1>

            <?php if ($error) : ?>

                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="post" autocomplete="off">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Login
                </button>

            </form>

            <p class="auth-link">
                Don't have an account?
                <a href="<?= baseUrl('signup.php') ?>">Create Account</a>
            </p>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>