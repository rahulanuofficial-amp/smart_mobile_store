<?php

define('APP_NAME', 'Smart Mobile Store');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/smart_mobile_store');

define('DB_HOST', 'localhost');
define('DB_NAME', 'smart_mobile_store');
define('DB_USER', 'root');
define('DB_PASS', '');

define("GEMINI_API_KEY", "AQ.Ab8RN6IQoxZrqVntEnbqWJHgEx3oFKsLEUOB2S8fs-y1uSDjFQ");

define('CURRENCY', '₹');
define('TIMEZONE', 'Asia/Kolkata');

date_default_timezone_set(TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}