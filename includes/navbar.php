<?php

$cartItems = cartCount();
?>

<header class="header">

    <div class="container">

        <a href="<?= baseUrl('index.php') ?>" class="logo">
            <img src="<?= baseUrl('assets/images/logo.png') ?>" alt="<?= e(APP_NAME) ?>">
            <span><?= e(APP_NAME) ?></span>
        </a>

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <nav class="navbar" id="navbar">

            <a href="<?= baseUrl('index.php') ?>">Home</a>

            <a href="<?= baseUrl('contact.php') ?>">Contact</a>

            <?php if (loggedIn()) : ?>

                <a href="<?= baseUrl('profile.php') ?>">Profile</a>

                <?php if (isAdmin()) : ?>
                    <a href="<?= baseUrl('admin/') ?>">Admin</a>
                <?php endif; ?>

                <a href="<?= baseUrl('logout.php') ?>">Logout</a>

            <?php else : ?>

                <a href="<?= baseUrl('login.php') ?>">Login</a>

                <a href="<?= baseUrl('signup.php') ?>">Sign Up</a>

            <?php endif; ?>

            <a href="<?= baseUrl('cart.php') ?>" class="cart-link">
                Cart
                <span class="cart-count"><?= $cartItems ?></span>
            </a>

        </nav>

    </div>

</header>