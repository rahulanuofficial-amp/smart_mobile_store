<?php

require_once "includes/db.php";
require_once "includes/functions.php";

$pageTitle = "Smart Mobile Store";


$search = $_GET['search'] ?? "";


if($search != "")
{

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE 
        mobile_name LIKE ?
        OR brand LIKE ?
        OR model LIKE ?
        ORDER BY id DESC
    ");


    $keyword = "%".$search."%";


    $stmt->execute([
        $keyword,
        $keyword,
        $keyword
    ]);


    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
else
{

    $stmt = $pdo->query("
        SELECT *
        FROM products
        ORDER BY id DESC
    ");


    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

}



$featuredQuery = $pdo->query("
    SELECT *
    FROM products
    WHERE featured = 1
    ORDER BY id DESC
");

$featured = $featuredQuery->fetchAll(PDO::FETCH_ASSOC);



$bestsellerQuery = $pdo->query("
    SELECT *
    FROM products
    WHERE bestseller = 1
    ORDER BY id DESC
");

$bestseller = $bestsellerQuery->fetchAll(PDO::FETCH_ASSOC);



require_once "includes/header.php";

?>


<section class="hero">


<div class="hero-banner">

<img 
src="assets/images/banner.jpg"
alt="Smart Mobile Store"
>

</div>



<div class="hero-content container">


<h1>
Smart Mobile Store
</h1>

<!-- Registered Email ID: rahulanuofficial@gmail.com -->

<p>
Buy Latest Smartphones At Best Deals
</p>



<form 
method="GET"
action="index.php"
class="search-form"
>


<input 
type="search"
name="search"
placeholder="Search mobile..."
value="<?= htmlspecialchars($search) ?>"
>


<button type="submit">
Search
</button>


</form>


</div>


</section>

<?php if(!empty($featured)): ?>


<section class="products">


<div class="container">


<h2>
Featured Smartphones
</h2>



<div class="product-grid">


<?php foreach($featured as $product): ?>


<div class="product-card">


<a href="product.php?id=<?= $product['id'] ?>">


<img
src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
alt="<?= htmlspecialchars($product['mobile_name']) ?>"
>


<h3>
<?= htmlspecialchars($product['mobile_name']) ?>
</h3>


</a>


<p>
<?= htmlspecialchars($product['brand']) ?>
</p>



<div class="price">


<span class="selling-price">

₹<?= number_format($product['selling_price']) ?>

</span>


<?php if($product['original_price'] > 0): ?>

<del>

₹<?= number_format($product['original_price']) ?>

</del>

<?php endif; ?>


</div>



<div class="product-actions">


<a 
href="product.php?id=<?= $product['id'] ?>"
class="btn btn-primary"
>
View Details
</a>



<a 
href="cart.php?add=<?= $product['id'] ?>"
class="btn btn-primary"
>
Add To Cart
</a>


</div>


</div>


<?php endforeach; ?>


</div>


</div>


</section>


<?php endif; ?>






<?php if(!empty($bestseller)): ?>


<section class="products">


<div class="container">


<h2>
Best Seller Mobiles
</h2>



<div class="product-grid">


<?php foreach($bestseller as $product): ?>


<div class="product-card">


<a href="product.php?id=<?= $product['id'] ?>">


<img
src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
alt="<?= htmlspecialchars($product['mobile_name']) ?>"
>


<h3>

<?= htmlspecialchars($product['mobile_name']) ?>

</h3>


</a>



<p>

<?= htmlspecialchars($product['brand']) ?>

</p>




<div class="price">


<span class="selling-price">

₹<?= number_format($product['selling_price']) ?>

</span>


</div>



<div class="product-actions">


<a
href="product.php?id=<?= $product['id'] ?>"
class="btn btn-primary"
>
View Details
</a>



<a
href="cart.php?add=<?= $product['id'] ?>"
class="btn btn-primary"
>
Add To Cart
</a>


</div>



</div>


<?php endforeach; ?>


</div>


</div>


</section>


<?php endif; ?>

<section class="products" id="searchResult">


<div class="container">


<h2>

<?php

if($search != "")
{
    echo "Search Result";
}
else
{
    echo "Latest Smartphones";
}

?>

</h2>



<div class="product-grid">



<?php if(!empty($products)): ?>


<?php foreach($products as $product): ?>


<div class="product-card">


<a href="product.php?id=<?= $product['id'] ?>">


<img

src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"

alt="<?= htmlspecialchars($product['mobile_name']) ?>"

>


<h3>

<?= htmlspecialchars($product['mobile_name']) ?>

</h3>


</a>



<p>

<?= htmlspecialchars($product['brand']) ?>

</p>



<div class="price">


<span class="selling-price">

₹<?= number_format($product['selling_price']) ?>

</span>


<?php if($product['original_price'] > 0): ?>


<del>

₹<?= number_format($product['original_price']) ?>

</del>


<?php endif; ?>


</div>



<div class="product-actions">


<a 
href="product.php?id=<?= $product['id'] ?>"
class="btn btn-primary"
>
View Details
</a>




<a

href="cart.php?add=<?= $product['id'] ?>"

class="btn btn-primary"

>

Add To Cart

</a>


</div>


</div>


<?php endforeach; ?>



<?php else: ?>


<div class="empty-state">


<h3>

No Product Found

</h3>


<p>

Try searching another mobile name or brand.

</p>


</div>



<?php endif; ?>


</div>


</div>


</section>


<section class="features">

<div class="container">

<div class="feature-grid">

<a href="delivery.php" class="feature-box">

<img src="assets/images/icons/delivery.png" alt="Free Delivery">

<h3>Free Delivery</h3>

<p>Fast and secure delivery.</p>

</a>

<a href="payment.php" class="feature-box">

<img src="assets/images/icons/payment.png" alt="Secure Payment">

<h3>Secure Payment</h3>

<p>Safe online transactions.</p>

</a>

<a href="return.php" class="feature-box">

<img src="assets/images/icons/return.png" alt="Easy Return">

<h3>Easy Return</h3>

<p>7 Days Replacement Policy.</p>

</a>

<a href="#" class="feature-box" id="openAIFeature">

<img src="assets/images/icons/ai.png" alt="AI Assistant">

<h3>AI Assistant</h3>

<p>Smart help for your shopping.</p>

</a>

</div>

</div>

</section>





<?php

require_once "includes/footer.php";

?>