<?php

require_once 'razorpay_config.php';

requireCustomer();

if (!isset($_SESSION['checkout'])) {
    redirect(baseUrl('index.php'));
}

$_SESSION['checkout']['payment_status'] = 'Paid';

redirect(baseUrl('invoice.php'));