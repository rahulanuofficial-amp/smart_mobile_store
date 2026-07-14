<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Admin Dashboard";

$totalProducts = totalProducts();
$totalUsers = totalUsers();
$totalOrders = totalOrders();
$totalRevenue = totalRevenue();

$recentOrders = $pdo->query("
    SELECT
        id,
        order_number,
        customer_name,
        total_amount,
        payment_status,
        order_status,
        created_at
    FROM orders
    ORDER BY id DESC
    LIMIT 10
")->fetchAll();

require_once '../includes/header.php';
?>

<section class="admin-dashboard">

    <div class="container">

        <h1>Admin Dashboard</h1>

        <div class="admin-menu">

            <a href="<?= baseUrl('admin/products.php') ?>" class="btn">Products</a>

            <a href="<?= baseUrl('admin/orders.php') ?>" class="btn">Orders</a>

            <a href="<?= baseUrl('admin/users.php') ?>" class="btn">Users</a>

        </div>

        <div class="dashboard-cards">

            <div class="dashboard-card">

                <h3>Total Products</h3>

                <h2><?= $totalProducts ?></h2>

            </div>

            <div class="dashboard-card">

                <h3>Total Users</h3>

                <h2><?= $totalUsers ?></h2>

            </div>

            <div class="dashboard-card">

                <h3>Total Orders</h3>

                <h2><?= $totalOrders ?></h2>

            </div>

            <div class="dashboard-card">

                <h3>Total Revenue</h3>

                <h2><?= currency($totalRevenue) ?></h2>

            </div>

        </div>

        <div class="admin-table">

            <h2>Recent Orders</h2>

            <table>

                <thead>

                    <tr>

                        <th>Order No.</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($recentOrders)) : ?>

                        <?php foreach ($recentOrders as $order) : ?>

                            <tr>

                                <td><?= e($order['order_number']) ?></td>

                                <td><?= e($order['customer_name']) ?></td>

                                <td><?= currency($order['total_amount']) ?></td>

                                <td><?= e($order['payment_status']) ?></td>

                                <td><?= e($order['order_status']) ?></td>

                                <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>

                            <td colspan="6">
                                No orders available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>

<?php require_once '../includes/footer.php'; ?>