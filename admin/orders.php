<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Manage Orders";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $orderId = (int) ($_POST["order_id"] ?? 0);
    $status = trim($_POST["order_status"] ?? "");

    $allowed = [
        "Placed",
        "Processing",
        "Shipped",
        "Delivered",
        "Cancelled"
    ];

    if (
        $orderId > 0 &&
        in_array($status, $allowed)
    ) {

        $update = $pdo->prepare("
            UPDATE orders
            SET order_status = ?
            WHERE id = ?
        ");

        $update->execute([
            $status,
            $orderId
        ]);
    }

    redirect(baseUrl("admin/orders.php"));
}

$stmt = $pdo->query("
    SELECT *
    FROM orders
    ORDER BY id DESC
");

$orders = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<section class="admin-section">

<div class="container">

<h1>Manage Orders</h1>

<table class="admin-table">

<thead>

<tr>

<th>Order No.</th>
<th>Customer</th>
<th>Phone</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php if (!empty($orders)) : ?>

<?php foreach ($orders as $order) : ?>

<tr>

<td><?= e($order["order_number"]) ?></td>

<td><?= e($order["customer_name"]) ?></td>

<td><?= e($order["phone"]) ?></td>

<td><?= currency($order["total_amount"]) ?></td>

<td><?= e($order["payment_status"]) ?></td>

<td><?= e($order["order_status"]) ?></td>

<td><?= date("d M Y", strtotime($order["created_at"])) ?></td>

<td>

<form method="post">

<input
type="hidden"
name="order_id"
value="<?= $order["id"] ?>"
>

<select name="order_status">

<?php

$options = [
"Placed",
"Processing",
"Shipped",
"Delivered",
"Cancelled"
];

foreach ($options as $option) :

?>

<option
value="<?= $option ?>"
<?= $order["order_status"] == $option ? "selected" : "" ?>
>
<?= $option ?>
</option>

<?php endforeach; ?>

</select>

<button
type="submit"
class="btn btn-primary"
>
Update
</button>

</form>

</td>

</tr>

<?php endforeach; ?>

<?php else : ?>

<tr>

<td colspan="8">
No orders found.
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>

<?php require_once '../includes/footer.php'; ?>