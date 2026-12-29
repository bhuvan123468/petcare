<?php
date_default_timezone_set('Asia/Kolkata');
if (PHP_SAPI !== 'cli') session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
const PLANS = ['basic'=>1000, 'standard'=>2000, 'premium'=>3500];
const PAYMENTS = ['Cash','Credit Card/Debit Card','UPI','Other'];
const HOMES = ['user'=>'index.php', 'admin'=>'dashboard.php', 'staff'=>'staff_login.php'];
$role = $_SESSION['role'] ?? '';
$identity = $_SESSION['identity'] ?? '';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function go($url, $message = '') {
    if ($message !== '') $_SESSION['notice'] = $message;
    header('Location: '.$url, true, 303);
    exit;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function token() {
    echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">';
}

if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('Please reload the page and try again.');
}

function queryDB($sql, $params = []) {
    static $db;
    if (!$db) {
        $config = is_file(__DIR__.'/config.local.php') ? require __DIR__.'/config.local.php' : [];
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? 3306;
        $name = $config['database'] ?? 'petcare';
        $db = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            $config['user'] ?? 'root', $config['password'] ?? '',
            [PDO::ATTR_EMULATE_PREPARES=>false, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function field($name) {
    $value = trim($_POST[$name] ?? '');
    if ($value === '' || ($name === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL))) {
        throw new InvalidArgumentException('Please check the required fields and email address.');
    }
    return $value;
}

set_exception_handler(function ($error) {
    $message = 'Unable to save or load data. Check the database configuration.';
    if ($error instanceof InvalidArgumentException) $message = $error->getMessage();
    if ($error instanceof PDOException && $error->getCode() == '23000')
        $message = 'Duplicate entry or linked record. Check the details and try again.';
    http_response_code($error instanceof PDOException && $error->getCode() != '23000' ? 500 : 422);
    echo '<p role="alert">'.h($message).'</p><a href="index.php">Return home</a>';
});

function requireRole($expected, $return) {
    global $role;
    if (!$role) {
        $_SESSION['return'] = $return;
        go('user.php');
    }
    if ($role !== $expected) go(HOMES[$role], 'Please log out before switching roles.');
}

function notice() {
    if (isset($_SESSION['notice'])) {
        echo '<p class="notice" role="status">'.h($_SESSION['notice']).'</p>';
        unset($_SESSION['notice']);
    }
}

function page($title) {
    global $role, $identity;
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>'.h($title).' | Pawsome Care</title>
    <link rel="stylesheet" href="css/style.css"></head><body>';
    require __DIR__.'/nav.php';
    echo '<main class="panel"><h1>'.h($title).'</h1>';
    notice();
    register_shutdown_function(function () { echo '</main></body></html>'; });
}
