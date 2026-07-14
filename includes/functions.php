<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function e($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function baseUrl($path = "")
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), "/\\");

    if (strpos($base, "/admin") !== false) {
        $base = dirname($base);
    }

    $base = str_replace("\\", "/", $base);

    if ($base == "/") {
        $base = "";
    }

    return $base . "/" . ltrim($path, "/");
}

function loggedIn()
{
    return isset($_SESSION['user']);
}

function user()
{
    return $_SESSION['user'] ?? null;
}

function userId()
{
    return $_SESSION['user']['id'] ?? 0;
}

function userName()
{
    return $_SESSION['user']['name'] ?? "";
}

function userEmail()
{
    return $_SESSION['user']['email'] ?? "";
}

function userRole()
{
    return $_SESSION['user']['role'] ?? "customer";
}

function isAdmin()
{
    return userRole() === "admin";
}

function requireLogin()
{
    if (!loggedIn()) {
        redirect(baseUrl("login.php"));
    }
}

function requireAdmin()
{
    requireLogin();

    if (!isAdmin()) {
        redirect(baseUrl("index.php"));
    }
}

function currency($amount)
{
    return "₹" . number_format((float)$amount, 2);
}

function uploadImage($file)
{
    if (!isset($file) || $file['error'] != 0) {
        return "";
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return "";
    }

    $name = time() . "_" . mt_rand(1000, 9999) . "." . $ext;

    $target = dirname(__DIR__) . "/assets/images/products/" . $name;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $name;
    }

    return "";
}

function getProducts()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");

    return $stmt->fetchAll();
}

function getFeaturedProducts()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM products WHERE featured=1 ORDER BY id DESC LIMIT 8");

    return $stmt->fetchAll();
}

function getProduct($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");

    $stmt->execute([$id]);

    return $stmt->fetch();
}

function searchProducts($keyword)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE mobile_name LIKE ? OR brand LIKE ? ORDER BY id DESC");

    $search = "%$keyword%";

    $stmt->execute([$search, $search]);

    return $stmt->fetchAll();
}

function cartCount()
{
    if (!isset($_SESSION['cart'])) {
        return 0;
    }

    return array_sum($_SESSION['cart']);
}

function addToCart($id)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

function removeFromCart($id)
{
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

function updateCart($id, $qty)
{
    if ($qty <= 0) {
        removeFromCart($id);
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
}

function clearCart()
{
    unset($_SESSION['cart']);
}

function cartItems()
{
    global $pdo;

    $items = [];

    if (!isset($_SESSION['cart'])) {
        return $items;
    }

    foreach ($_SESSION['cart'] as $id => $qty) {

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");

        $stmt->execute([$id]);

        $product = $stmt->fetch();

        if ($product) {

            $product['qty'] = $qty;

            $product['subtotal'] = $qty * $product['selling_price'];

            $items[] = $product;
        }
    }

    return $items;
}

function cartTotal()
{
    $total = 0;

    foreach (cartItems() as $item) {
        $total += $item['subtotal'];
    }

    return $total;
}

function totalProducts()
{
    global $pdo;

    return $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
}

function totalUsers()
{
    global $pdo;

    return $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
}

function totalOrders()
{
    global $pdo;

    return $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
}

function totalRevenue()
{
    global $pdo;

    return $pdo->query("SELECT IFNULL(SUM(total_amount),0) FROM orders WHERE payment_status='Paid'")->fetchColumn();
}