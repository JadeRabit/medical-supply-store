<?php
function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function view($view, $data = []) {
    extract($GLOBALS['global_view_data'] ?? []);
    extract($data);
    $viewFile = __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($viewFile)) {
        throw new Exception("View not found: $view");
    }
    require $viewFile;
}

function render($view, $data = []) {
    $data['_view'] = $view;
    view('layouts/header', $data);
    view($view, $data);
    view('layouts/footer', $data);
}

function renderAdmin($view, $data = []) {
    $data['_view'] = $view;
    view('admin/sidebar', $data);
    view($view, $data);
    view('admin/footer', $data);
}

function requireAuth() {
    if (!isset($_SESSION['user'])) {
        redirect('/auth/login');
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        redirect('/admin/login');
    }
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function old($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function getCartCount() {
    $cart = $_SESSION['cart'] ?? [];
    return array_sum(array_column($cart, 'qty'));
}

function getSetting($key) {
    $row = db()->prepare("SELECT `value` FROM settings WHERE `key` = ?")->get($key);
    return $row ? $row['value'] : null;
}

function detectCardType($num) {
    $n = preg_replace('/\s/', '', $num);
    if (preg_match('/^4/', $n)) return 'Visa';
    if (preg_match('/^5[1-5]/', $n)) return 'Mastercard';
    if (preg_match('/^3[47]/', $n)) return 'American Express';
    if (preg_match('/^6(?:011|5)/', $n)) return 'Discover';
    return 'Unknown';
}

function luhnCheck($num) {
    $sum = 0;
    $alt = false;
    for ($i = strlen($num) - 1; $i >= 0; $i--) {
        $d = intval($num[$i]);
        if ($alt) { $d *= 2; if ($d > 9) $d -= 9; }
        $sum += $d;
        $alt = !$alt;
    }
    return $sum % 10 === 0;
}

function money($amount) {
    return '$' . number_format($amount, 2);
}
