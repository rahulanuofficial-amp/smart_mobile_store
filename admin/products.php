<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Manage Products";

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {

        $image = dirname(__DIR__) . "/assets/images/products/" . $product["image"];

        if (
            !empty($product["image"]) &&
            file_exists($image)
        ) {
            unlink($image);
        }

        $delete = $pdo->prepare("DELETE FROM products WHERE id=?");
        $delete->execute([$id]);
    }

    redirect(baseUrl("admin/products.php"));
}

$stmt = $pdo->query("
    SELECT *
    FROM products
    ORDER BY id DESC
");

$products = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<section class="admin-section">

    <div class="container">

        <div class="page-header">

            <h1>Manage Products</h1>

            <a
                href="<?= baseUrl('admin/add_product.php') ?>"
                class="btn btn-primary"
            >
                Add Product
            </a>

        </div>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Mobile</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Rating</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($products)) : ?>

                    <?php foreach ($products as $product) : ?>

                        <tr>

                            <td><?= $product["id"] ?></td>

                            <td>

                                <img
                                    src="<?= baseUrl('assets/images/products/' . $product['image']) ?>"
                                    width="70"
                                    alt="<?= e($product['mobile_name']) ?>"
                                >

                            </td>

                            <td><?= e($product["mobile_name"]) ?></td>

                            <td><?= e($product["brand"]) ?></td>

                            <td><?= currency($product["selling_price"]) ?></td>

                            <td><?= $product["stock"] ?></td>

                            <td><?= $product["rating"] ?></td>

                            <td>

                                <a
                                    href="<?= baseUrl('admin/edit_product.php?id=' . $product['id']) ?>"
                                    class="btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="<?= baseUrl('admin/products.php?delete=' . $product['id']) ?>"
                                    class="btn btn-danger"
                                    onclick="return confirm('Delete this product?')"
                                >
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>

                        <td colspan="8">
                            No products found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require_once '../includes/footer.php'; ?>