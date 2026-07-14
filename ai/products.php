<?php

require_once "../includes/db.php";

function getAllProducts()
{
    global $pdo;

    $stmt = $pdo->query("
        SELECT
            id,
            mobile_name,
            brand,
            ram,
            storage,
            processor,
            display_size,
            rear_camera,
            front_camera,
            battery,
            selling_price,
            original_price,
            discount,
            rating,
            stock,
            featured,
            bestseller,
            description
        FROM products
        ORDER BY selling_price ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buildProductPrompt()
{
    $products = getAllProducts();

    if(empty($products))
    {
        return "No products available.";
    }

    $text = "";

    foreach($products as $product)
    {
        $text .=
        "Product ID: ".$product["id"]."\n".
        "Name: ".$product["mobile_name"]."\n".
        "Brand: ".$product["brand"]."\n".
        "RAM: ".$product["ram"]."\n".
        "Storage: ".$product["storage"]."\n".
        "Processor: ".$product["processor"]."\n".
        "Display: ".$product["display_size"]."\n".
        "Rear Camera: ".$product["rear_camera"]."\n".
        "Front Camera: ".$product["front_camera"]."\n".
        "Battery: ".$product["battery"]."\n".
        "Price: ₹".$product["selling_price"]."\n".
        "Original Price: ₹".$product["original_price"]."\n".
        "Discount: ".$product["discount"]."%\n".
        "Rating: ".$product["rating"]."\n".
        "Featured: ".($product["featured"] ? "Yes" : "No")."\n".
        "Best Seller: ".($product["bestseller"] ? "Yes" : "No")."\n".
        "Stock: ".$product["stock"]."\n".
        "Description: ".$product["description"]."\n\n";
    }

    return $text;
}