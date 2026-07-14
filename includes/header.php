<?php

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= e($pageTitle) ?></title>

<meta name="description" content="Smart Mobile Store">
<meta name="keywords" content="Smart Mobile Store, Mobiles, Smartphones, Online Shopping">

<link rel="icon" href="<?= baseUrl('assets/images/favicon.ico') ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>">

</head>

<body>

<div class="site-wrapper">

<?php require_once __DIR__ . '/navbar.php'; ?>

<main class="main-content">