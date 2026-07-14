<?php

require_once '../includes/auth.php';

requireAdminUser();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    redirect(baseUrl('admin/products.php'));
}

$stmt = $pdo->prepare("
    SELECT image
    FROM products
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$product = $stmt->fetch();

if ($product) {

    if (!empty($product['image'])) {

        $imagePath = dirname(__DIR__) . '/assets/images/products/' . $product['image'];

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $delete = $pdo->prepare("
        DELETE FROM products
        WHERE id = ?
    ");

    $delete->execute([$id]);
}

redirect(baseUrl('admin/products.php'));