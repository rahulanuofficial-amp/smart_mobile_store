<?php

require_once 'razorpay_config.php';

requireCustomer();

if (!isset($_SESSION['checkout'])) {
    redirect(baseUrl('checkout.php'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(baseUrl('checkout.php'));
}

$paymentId = trim($_POST['razorpay_payment_id'] ?? '');

if ($paymentId === '') {
    redirect(baseUrl('payment/payment_failed.php'));
}

$_SESSION['checkout']['payment_id'] = $paymentId;
$_SESSION['checkout']['payment_method'] = 'razorpay';
$_SESSION['checkout']['payment_status'] = 'Paid';

redirect(baseUrl('payment/payment_success.php'));