<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Add Product";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $image = uploadImage($_FILES["image"]);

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

    $original_price = (float)($_POST["original_price"] ?? 0);
    $selling_price = (float)($_POST["selling_price"] ?? 0);
    $discount = (int)($_POST["discount"] ?? 0);
    $stock = (int)($_POST["stock"] ?? 0);
    $rating = (float)($_POST["rating"] ?? 0);

    $featured = isset($_POST["featured"]) ? 1 : 0;
    $bestseller = isset($_POST["bestseller"]) ? 1 : 0;

    if (
        $mobile_name == "" ||
        $brand == "" ||
        $selling_price <= 0 ||
        $stock < 0
    ) {

        $error = "Please fill all required fields.";

    } else {

        $stmt = $pdo->prepare("
            INSERT INTO products
            (
                image,
                mobile_name,
                brand,
                model,
                category,
                ram,
                storage,
                processor,
                display_size,
                refresh_rate,
                rear_camera,
                front_camera,
                battery,
                charging,
                operating_system,
                color,
                warranty,
                original_price,
                discount,
                selling_price,
                stock,
                rating,
                featured,
                bestseller,
                description
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
            )
        ");

        $stmt->execute([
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
            $description
        ]);

        redirect(baseUrl("admin/products.php"));
    }
}

require_once '../includes/header.php';
?>

<section class="admin-form-section">

<div class="container">

<h1>Add Product</h1>

<?php if ($error != "") : ?>
<div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">

<input type="file" name="image" required>

<input type="text" name="mobile_name" placeholder="Mobile Name" required>

<input type="text" name="brand" placeholder="Brand" required>

<input type="text" name="model" placeholder="Model">

<input type="text" name="category" placeholder="Category">

<input type="text" name="ram" placeholder="RAM">

<input type="text" name="storage" placeholder="Storage">

<input type="text" name="processor" placeholder="Processor">

<input type="text" name="display_size" placeholder="Display Size">

<input type="text" name="refresh_rate" placeholder="Refresh Rate">

<input type="text" name="rear_camera" placeholder="Rear Camera">

<input type="text" name="front_camera" placeholder="Front Camera">

<input type="text" name="battery" placeholder="Battery">

<input type="text" name="charging" placeholder="Charging">

<input type="text" name="operating_system" placeholder="Operating System">

<input type="text" name="color" placeholder="Color">

<input type="text" name="warranty" placeholder="Warranty">

<input type="number" step="0.01" name="original_price" placeholder="Original Price">

<input type="number" name="discount" placeholder="Discount %">

<input type="number" step="0.01" name="selling_price" placeholder="Selling Price" required>

<input type="number" name="stock" placeholder="Stock" required>

<input type="number" step="0.1" min="0" max="5" name="rating" placeholder="Rating">

<label>
<input type="checkbox" name="featured">
Featured
</label>

<label>
<input type="checkbox" name="bestseller">
Best Seller
</label>

<textarea name="description" placeholder="Description"></textarea>

<button type="submit" class="btn btn-primary">
Add Product
</button>

</form>

</div>

</section>

<?php require_once '../includes/footer.php'; ?>