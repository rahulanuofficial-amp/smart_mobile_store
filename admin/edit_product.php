<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Edit Product";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->execute([$id]);

$product = $stmt->fetch();

if (!$product) {
    redirect(baseUrl("admin/products.php"));
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $image = $product["image"];

    if (
        isset($_FILES["image"]) &&
        $_FILES["image"]["error"] == 0
    ) {

        $newImage = uploadImage($_FILES["image"]);

        if ($newImage != "") {

            $oldImage = dirname(__DIR__) . "/assets/images/products/" . $product["image"];

            if (
                $product["image"] != "" &&
                file_exists($oldImage)
            ) {
                unlink($oldImage);
            }

            $image = $newImage;
        }
    }

    $mobile_name = trim($_POST["mobile_name"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $ram = trim($_POST["ram"] ?? "");
    $storage = trim($_POST["storage"] ?? "");
    $processor = trim($_POST["processor"] ?? "");
    $display_size = trim($_POST["display_size"] ?? "");
    $refresh_rate = trim($_POST["refresh_rate"] ?? "");
    $rear_camera = trim($_POST["rear_camera"] ?? "");
    $front_camera = trim($_POST["front_camera"] ?? "");
    $battery = trim($_POST["battery"] ?? "");
    $charging = trim($_POST["charging"] ?? "");
    $operating_system = trim($_POST["operating_system"] ?? "");
    $color = trim($_POST["color"] ?? "");
    $warranty = trim($_POST["warranty"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $original_price = (float) ($_POST["original_price"] ?? 0);
    $discount = (int) ($_POST["discount"] ?? 0);
    $selling_price = (float) ($_POST["selling_price"] ?? 0);
    $stock = (int) ($_POST["stock"] ?? 0);
    $rating = (float) ($_POST["rating"] ?? 0);

    $featured = isset($_POST["featured"]) ? 1 : 0;
    $bestseller = isset($_POST["bestseller"]) ? 1 : 0;

    if (
        $mobile_name == "" ||
        $brand == "" ||
        $selling_price <= 0
    ) {

        $error = "Please fill all required fields.";

    } else {

        $update = $pdo->prepare("
            UPDATE products
            SET
                image=?,
                mobile_name=?,
                brand=?,
                model=?,
                category=?,
                ram=?,
                storage=?,
                processor=?,
                display_size=?,
                refresh_rate=?,
                rear_camera=?,
                front_camera=?,
                battery=?,
                charging=?,
                operating_system=?,
                color=?,
                warranty=?,
                original_price=?,
                discount=?,
                selling_price=?,
                stock=?,
                rating=?,
                featured=?,
                bestseller=?,
                description=?
            WHERE id=?
        ");

        $update->execute([
            $image,
            $mobile_name,
            $brand,
            $model,
            $category,
            $ram,
            $storage,
            $processor,
            $display_size,
            $refresh_rate,
            $rear_camera,
            $front_camera,
            $battery,
            $charging,
            $operating_system,
            $color,
            $warranty,
            $original_price,
            $discount,
            $selling_price,
            $stock,
            $rating,
            $featured,
            $bestseller,
            $description,
            $id
        ]);

        redirect(baseUrl("admin/products.php"));
    }
}

require_once '../includes/header.php';
?>

<section class="admin-form-section">

<div class="container">

<h1>Edit Product</h1>

<?php if ($error != "") : ?>
<div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">

<img src="<?= baseUrl("assets/images/products/" . $product["image"]) ?>" width="120">

<input type="file" name="image">

<input type="text" name="mobile_name" value="<?= e($product["mobile_name"]) ?>" required>

<input type="text" name="brand" value="<?= e($product["brand"]) ?>" required>

<input type="text" name="model" value="<?= e($product["model"]) ?>">

<input type="text" name="category" value="<?= e($product["category"]) ?>">

<input type="text" name="ram" value="<?= e($product["ram"]) ?>">

<input type="text" name="storage" value="<?= e($product["storage"]) ?>">

<input type="text" name="processor" value="<?= e($product["processor"]) ?>">

<input type="text" name="display_size" value="<?= e($product["display_size"]) ?>">

<input type="text" name="refresh_rate" value="<?= e($product["refresh_rate"]) ?>">

<input type="text" name="rear_camera" value="<?= e($product["rear_camera"]) ?>">

<input type="text" name="front_camera" value="<?= e($product["front_camera"]) ?>">

<input type="text" name="battery" value="<?= e($product["battery"]) ?>">

<input type="text" name="charging" value="<?= e($product["charging"]) ?>">

<input type="text" name="operating_system" value="<?= e($product["operating_system"]) ?>">

<input type="text" name="color" value="<?= e($product["color"]) ?>">

<input type="text" name="warranty" value="<?= e($product["warranty"]) ?>">

<input type="number" step="0.01" name="original_price" value="<?= $product["original_price"] ?>">

<input type="number" name="discount" value="<?= $product["discount"] ?>">

<input type="number" step="0.01" name="selling_price" value="<?= $product["selling_price"] ?>" required>

<input type="number" name="stock" value="<?= $product["stock"] ?>">

<input type="number" step="0.1" min="0" max="5" name="rating" value="<?= $product["rating"] ?>">

<label>
<input type="checkbox" name="featured" <?= $product["featured"] ? "checked" : "" ?>>
Featured
</label>

<label>
<input type="checkbox" name="bestseller" <?= $product["bestseller"] ? "checked" : "" ?>>
Best Seller
</label>

<textarea name="description"><?= e($product["description"]) ?></textarea>

<button type="submit" class="btn btn-primary">
Update Product
</button>

</form>

</div>

</section>

<?php require_once '../includes/footer.php'; ?>