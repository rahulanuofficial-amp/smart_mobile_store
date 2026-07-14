<?php

require_once 'razorpay_config.php';

requireCustomer();

if (!isset($_SESSION['checkout'])) {
    redirect(baseUrl('checkout.php'));
}

$checkout = $_SESSION['checkout'];

if (empty($checkout['total']) || $checkout['total'] <= 0) {
    redirect(baseUrl('cart.php'));
}

$amount = (int) round($checkout['total'] * 100);

$pageTitle = "Razorpay Payment";

require_once '../includes/header.php';
?>

<section class="payment-section">

    <div class="container">

        <div class="payment-card">

            <h1>Complete Your Payment</h1>

            <p>Total Amount</p>

            <h2><?= currency($checkout['total']) ?></h2>

            <button
                id="rzp-button"
                class="btn btn-primary"
            >
                Pay Now
            </button>

        </div>

    </div>

</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

const options = {

    key: "<?= razorpayKeyId() ?>",

    amount: "<?= $amount ?>",

    currency: "INR",

    name: "Smart Mobile Store",

    description: "Mobile Purchase",

    handler: function (response) {

        const form = document.createElement("form");

        form.method = "POST";

        form.action = "verify_payment.php";

        const paymentId = document.createElement("input");
        paymentId.type = "hidden";
        paymentId.name = "razorpay_payment_id";
        paymentId.value = response.razorpay_payment_id;

        form.appendChild(paymentId);

        document.body.appendChild(form);

        form.submit();
    },

    theme: {
        color: "#2563eb"
    }

};

const razorpay = new Razorpay(options);

document
.getElementById("rzp-button")
.addEventListener("click", function () {

    razorpay.open();

});

</script>

<?php require_once '../includes/footer.php'; ?>