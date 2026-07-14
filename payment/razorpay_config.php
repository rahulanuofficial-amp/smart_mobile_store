<?php

require_once '../includes/auth.php';

define('RAZORPAY_KEY_ID', 'YOUR_RAZORPAY_KEY_ID');
define('RAZORPAY_KEY_SECRET', 'YOUR_RAZORPAY_KEY_SECRET');

function razorpayKeyId()
{
    return RAZORPAY_KEY_ID;
}

function razorpayKeySecret()
{
    return RAZORPAY_KEY_SECRET;
}