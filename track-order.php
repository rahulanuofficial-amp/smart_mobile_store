<?php

$pageTitle = "Track Order";

include "includes/header.php";

?>

<section class="contact-section">

<div class="container">

<div class="contact-info">

<h1>📦 Track Your Order</h1>

<p>

Enter your Order ID below to check your order status.

</p>

<form action="#" method="post" class="mt-20">

<div class="form-group">

<label>Order ID</label>

<input
type="text"
name="order_id"
placeholder="Enter your Order ID"
required
>

</div>

<button
type="submit"
class="btn btn-primary"
>

Track Order

</button>

</form>

<hr class="mt-20 mb-20">

<h3>Example Order Status</h3>

<p><strong>Order ID:</strong> ORD10254</p>

<p><strong>Status:</strong> Shipped 🚚</p>

<p><strong>Estimated Delivery:</strong> 2 Business Days</p>

<p><strong>Payment:</strong> Paid</p>

</div>

</div>

</section>

<?php

include "includes/footer.php";

?>