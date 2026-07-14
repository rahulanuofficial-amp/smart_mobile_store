<?php

require_once 'includes/auth.php';

requireCustomer();

$pageTitle = "Checkout";

$items = cartItems();

if (empty($items)) {
    redirect(baseUrl("cart.php"));
}

$total = cartTotal();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $pincode = trim($_POST["pincode"] ?? "");
    $payment_method = $_POST["payment_method"] ?? "";

    if (
        $full_name == "" ||
        $phone == "" ||
        $email == "" ||
        $address == "" ||
        $city == "" ||
        $state == "" ||
        $pincode == "" ||
        $payment_method == ""
    ) {

        $error = "Please fill all required fields.";

    } else {

        $_SESSION["checkout"] = [
            "full_name" => $full_name,
            "phone" => $phone,
            "email" => $email,
            "address" => $address,
            "city" => $city,
            "state" => $state,
            "pincode" => $pincode,
            "payment_method" => $payment_method,
            "total" => $total
        ];

        if ($payment_method === "razorpay") {
            redirect(baseUrl("payment/create_payment.php"));
        }

        redirect(baseUrl("invoice.php"));
    }
}

require_once 'includes/header.php';
?>

<section class="checkout-section">

    <div class="container">

        <h1>Checkout</h1>

        <?php if ($error != "") : ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="post" class="checkout-form">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?= e(userName()) ?>" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="phone" maxlength="10" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= e(userEmail()) ?>" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" required>
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state" required>
            </div>

            <div class="form-group">
                <label>Pincode</label>
                <input type="text" name="pincode" maxlength="6" required>
            </div>

            <div class="form-group">
                <label>Payment Method</label>

                <select name="payment_method" required>

                    <option value="">Select Payment Method</option>
                    <option value="cod">Cash on Delivery</option>
                    <option value="razorpay">Razorpay</option>

                </select>

            </div>

            <div class="checkout-summary">

                <h2>Order Summary</h2>

                <?php foreach ($items as $item) : ?>

                    <div class="summary-row">

                        <span>
                            <?= e($item["mobile_name"]) ?> × <?= $item["qty"] ?>
                        </span>

                        <span>
                            <?= currency($item["subtotal"]) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

                <hr>

                <div class="summary-row total">

                    <strong>Total</strong>

                    <strong><?= currency($total) ?></strong>

                </div>

            </div>

            <button type="submit" class="btn btn-primary btn-block">

                Place Order

            </button>

        </form>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>