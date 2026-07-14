<?php

require_once 'razorpay_config.php';

requireCustomer();

$pageTitle = "Payment Failed";

require_once '../includes/header.php';
?>

<section class="payment-status">

    <div class="container">

        <div class="status-card">

            <h1>Payment Failed</h1>

            <p>
                Your payment could not be completed. No amount has been charged successfully.
            </p>

            <div class="status-actions">

                <a
                    href="<?= baseUrl('checkout.php') ?>"
                    class="btn btn-primary"
                >
                    Try Again
                </a>

                <a
                    href="<?= baseUrl('cart.php') ?>"
                    class="btn"
                >
                    Back to Cart
                </a>

            </div>

        </div>

    </div>

</section>

<?php require_once '../includes/footer.php'; ?>