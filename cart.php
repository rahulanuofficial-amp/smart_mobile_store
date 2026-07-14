<?php

require_once 'includes/header.php';

if (isset($_GET['add'])) {
    addToCart((int)$_GET['add']);
    redirect(baseUrl('cart.php'));
}

if (isset($_GET['remove'])) {
    removeFromCart((int)$_GET['remove']);
    redirect(baseUrl('cart.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {

    if (isset($_POST['qty']) && is_array($_POST['qty'])) {

        foreach ($_POST['qty'] as $id => $qty) {
            updateCart((int)$id, (int)$qty);
        }
    }

    redirect(baseUrl('cart.php'));
}

$items = cartItems();
$total = cartTotal();
?>

<section class="cart-section">

    <div class="container">

        <h1>Shopping Cart</h1>

        <?php if (empty($items)) : ?>

            <div class="empty-state">

                <h3>Your cart is empty.</h3>

                <a href="<?= baseUrl('index.php') ?>" class="btn">
                    Continue Shopping
                </a>

            </div>

        <?php else : ?>

            <form method="post">

                <table class="cart-table">

                    <thead>

                        <tr>

                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($items as $item) : ?>

                            <tr>

                                <td>

                                    <div class="cart-product">

                                        <img
                                            src="<?= baseUrl('assets/images/products/' . $item['image']) ?>"
                                            alt="<?= e($item['mobile_name']) ?>"
                                        >

                                        <div>

                                            <h4><?= e($item['mobile_name']) ?></h4>

                                            <small><?= e($item['brand']) ?></small>

                                        </div>

                                    </div>

                                </td>

                                <td><?= currency($item['selling_price']) ?></td>

                                <td>

                                    <input
                                        type="number"
                                        name="qty[<?= $item['id'] ?>]"
                                        value="<?= $item['qty'] ?>"
                                        min="1"
                                        max="<?= $item['stock'] ?>"
                                    >

                                </td>

                                <td><?= currency($item['subtotal']) ?></td>

                                <td>

                                    <a
                                        href="<?= baseUrl('cart.php?remove=' . $item['id']) ?>"
                                        class="btn btn-danger"
                                    >
                                        Remove
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <div class="cart-footer">

                    <div class="cart-total">

                        <h2>Total: <?= currency($total) ?></h2>

                    </div>

                    <div class="cart-actions">

                        <button
                            type="submit"
                            name="update_cart"
                            class="btn"
                        >
                            Update Cart
                        </button>

                        <a
                            href="<?= baseUrl('checkout.php') ?>"
                            class="btn btn-primary"
                        >
                            Proceed to Checkout
                        </a>

                    </div>

                </div>

            </form>

        <?php endif; ?>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>