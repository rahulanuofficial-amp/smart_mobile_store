<?php

require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect(baseUrl('index.php'));
}

$pageTitle = "Create Account";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $name === "" ||
        $email === "" ||
        $phone === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {

        $error = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $error = "Enter a valid 10-digit mobile number.";

    } elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        if (register($name, $email, $phone, $password)) {

            $success = "Registration successful. Please login.";

        } else {

            $error = "Email already exists.";

        }
    }
}

require_once 'includes/header.php';
?>

<section class="auth-section">

    <div class="container">

        <div class="auth-card">

            <h2>Create Account</h2>

            <?php if ($error != "") : ?>
                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success != "") : ?>
                <div class="alert alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="<?= e($_POST['name'] ?? '') ?>"
                        required
                    >
                </div>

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
                    <label>Mobile Number</label>
                    <input
                        type="tel"
                        name="phone"
                        maxlength="10"
                        value="<?= e($_POST['phone'] ?? '') ?>"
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

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-primary btn-block"
                >
                    Create Account
                </button>

            </form>

            <p class="auth-link">

                Already have an account?

                <a href="<?= baseUrl('login.php') ?>">
                    Login
                </a>

            </p>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>