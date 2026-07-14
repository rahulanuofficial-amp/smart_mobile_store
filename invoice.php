<?php

require_once 'includes/auth.php';

requireCustomer();

if (!isset($_SESSION['checkout'])) {
    redirect(baseUrl('cart.php'));
}

$pageTitle = "Invoice";

$checkout = $_SESSION['checkout'];
$items = cartItems();

if (empty($items)) {
    redirect(baseUrl('cart.php'));
}

$orderNumber = "SMS" . date("YmdHis") . rand(100, 999);

if (!isset($_SESSION['invoice_created'])) {

    $pdo->beginTransaction();

    try {

        $stmt = $pdo->prepare("
            INSERT INTO orders
            (
                user_id,
                order_number,
                customer_name,
                phone,
                email,
                address,
                city,
                state,
                pincode,
                payment_method,
                payment_status,
                total_amount,
                order_status,
                created_at
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?,?,?,?,?,?,NOW()
            )
        ");

        $paymentStatus = $checkout['payment_method'] === 'cod' ? 'Pending' : 'Paid';

        $stmt->execute([
            currentUserId(),
            $orderNumber,
            $checkout['full_name'],
            $checkout['phone'],
            $checkout['email'],
            $checkout['address'],
            $checkout['city'],
            $checkout['state'],
            $checkout['pincode'],
            strtoupper($checkout['payment_method']),
            $paymentStatus,
            $checkout['total'],
            'Placed'
        ]);

        $orderId = $pdo->lastInsertId();

        $itemStmt = $pdo->prepare("
            INSERT INTO order_items
            (
                order_id,
                product_id,
                product_name,
                price,
                quantity,
                subtotal
            )
            VALUES
            (
                ?,?,?,?,?,?
            )
        ");

        $stockStmt = $pdo->prepare("
            UPDATE products
            SET stock = stock - ?
            WHERE id = ?
        ");

        foreach ($items as $item) {

            $itemStmt->execute([
                $orderId,
                $item['id'],
                $item['mobile_name'],
                $item['selling_price'],
                $item['qty'],
                $item['subtotal']
            ]);

            $stockStmt->execute([
                $item['qty'],
                $item['id']
            ]);
        }

        $pdo->commit();

        $_SESSION['invoice_created'] = true;
        $_SESSION['order_number'] = $orderNumber;

        clearCart();

    } catch (Exception $e) {

        $pdo->rollBack();

        exit("Unable to process order.");

    }
}

require_once 'includes/header.php';
?>

<section class="invoice-section">

    <div class="container">

        <div class="invoice-box">

            <h1>Order Confirmed</h1>

            <div class="alert alert-success" style="
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
    padding:15px;
    margin:20px 0;
    border-radius:8px;
    font-size:16px;
    text-align:center;
">
    <strong>🎉 Order Placed Successfully!</strong><br>
    Thank you for shopping with Smart Mobile Store.<br>
    Your order has been received successfully and is being processed.
</div>

            <h3>Invoice</h3>

            <p><strong>Order No:</strong> <?= e($_SESSION['order_number']) ?></p>

            <p><strong>Name:</strong> <?= e($checkout['full_name']) ?></p>

            <p><strong>Phone:</strong> <?= e($checkout['phone']) ?></p>

            <p><strong>Email:</strong> <?= e($checkout['email']) ?></p>

            <p>
                <strong>Address:</strong>
                <?= e($checkout['address']) ?>,
                <?= e($checkout['city']) ?>,
                <?= e($checkout['state']) ?> -
                <?= e($checkout['pincode']) ?>
            </p>

            <p><strong>Payment:</strong> <?= strtoupper(e($checkout['payment_method'])) ?></p>

            <table class="invoice-table">

                <thead>

                    <tr>

                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($items as $item) : ?>

                        <tr>

                            <td><?= e($item['mobile_name']) ?></td>

                            <td><?= $item['qty'] ?></td>

                            <td><?= currency($item['selling_price']) ?></td>

                            <td><?= currency($item['subtotal']) ?></td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="3">Grand Total</th>

                        <th><?= currency($checkout['total']) ?></th>

                    </tr>

                </tfoot>

            </table>

            <div class="invoice-actions">

                <button onclick="window.print()" class="btn">
                    Print Invoice
                </button>

                <a href="<?= baseUrl('index.php') ?>" class="btn btn-primary">
                    Continue Shopping
                </a>

            </div>

        </div>

    </div>

</section>

<?php

unset($_SESSION['checkout']);
unset($_SESSION['invoice_created']);

require_once 'includes/footer.php';

?>