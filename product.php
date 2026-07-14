<?php

require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$product = getProduct($id);

if (!$product) {
    redirect(baseUrl('index.php'));
}

if (isset($_POST['add_to_cart'])) {
    addToCart($id);
    redirect(baseUrl('cart.php'));
}
?>

<section class="product-details">

    <div class="container">

        <div class="product-details-grid">

            <div class="product-image">

                <img src="<?= baseUrl('assets/images/products/' . $product['image']) ?>" alt="<?= e($product['mobile_name']) ?>">

            </div>

            <div class="product-info">

                <h1><?= e($product['mobile_name']) ?></h1>

                <p class="brand"><?= e($product['brand']) ?></p>

                <div class="price-box">

                    <span class="selling-price">
                        <?= currency($product['selling_price']) ?>
                    </span>

                    <?php if ($product['original_price'] > $product['selling_price']) : ?>

                        <del>
                            <?= currency($product['original_price']) ?>
                        </del>

                    <?php endif; ?>

                </div>

                <table class="specification-table">

                    <tr>
                        <th>Model</th>
                        <td><?= e($product['model']) ?></td>
                    </tr>

                    <tr>
                        <th>RAM</th>
                        <td><?= e($product['ram']) ?></td>
                    </tr>

                    <tr>
                        <th>Storage</th>
                        <td><?= e($product['storage']) ?></td>
                    </tr>

                    <tr>
                        <th>Processor</th>
                        <td><?= e($product['processor']) ?></td>
                    </tr>

                    <tr>
                        <th>Display</th>
                        <td><?= e($product['display_size']) ?></td>
                    </tr>

                    <tr>
                        <th>Refresh Rate</th>
                        <td><?= e($product['refresh_rate']) ?></td>
                    </tr>

                    <tr>
                        <th>Rear Camera</th>
                        <td><?= e($product['rear_camera']) ?></td>
                    </tr>

                    <tr>
                        <th>Front Camera</th>
                        <td><?= e($product['front_camera']) ?></td>
                    </tr>

                    <tr>
                        <th>Battery</th>
                        <td><?= e($product['battery']) ?></td>
                    </tr>

                    <tr>
                        <th>Charging</th>
                        <td><?= e($product['charging']) ?></td>
                    </tr>

                    <tr>
                        <th>Operating System</th>
                        <td><?= e($product['operating_system']) ?></td>
                    </tr>

                    <tr>
                        <th>Color</th>
                        <td><?= e($product['color']) ?></td>
                    </tr>

                    <tr>
                        <th>Warranty</th>
                        <td><?= e($product['warranty']) ?></td>
                    </tr>

                    <tr>
                        <th>Stock</th>
                        <td><?= e($product['stock']) ?></td>
                    </tr>

                </table>

                <div class="description">

                    <h3>Description</h3>

                    <p><?= nl2br(e($product['description'])) ?></p>

                </div>

                <form method="post">

                    <button type="submit" name="add_to_cart" class="btn btn-primary">
                        Add to Cart
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>