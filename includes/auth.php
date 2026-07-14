<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

function login($email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'role' => $user['role']
    ];

    return true;
}

function register($name, $email, $phone, $password)
{
    global $pdo;

    $check = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $check->execute([trim($email)]);

    if ($check->fetch()) {
        return false;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users
        (name,email,phone,password,role)
        VALUES
        (?,?,?,?,?)
    ");

    return $stmt->execute([
        trim($name),
        trim($email),
        trim($phone),
        $hash,
        'customer'
    ]);
}

function logout()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function currentUser()
{
    return $_SESSION['user'] ?? null;
}

function currentUserId()
{
    return $_SESSION['user']['id'] ?? 0;
}

function currentUserRole()
{
    return $_SESSION['user']['role'] ?? 'guest';
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function isCustomer()
{
    return isLoggedIn() && currentUserRole() === 'customer';
}

function isAdminUser()
{
    return isLoggedIn() && currentUserRole() === 'admin';
}

function requireCustomer()
{
    if (!isCustomer()) {
        redirect(baseUrl('login.php'));
    }
}

function requireAdminUser()
{
    if (!isAdminUser()) {
        redirect(baseUrl('login.php'));
    }
}