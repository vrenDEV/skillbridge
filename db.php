<?php
session_start();

$password = require '/Applications/XAMPP/xamppfiles/etc/skillbridge-db.php';
$db = new PDO(
    'mysql:host=localhost;dbname=skillbridge;charset=utf8mb4',
    'skillbridge_app',
    $password
);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    return (int) $_SESSION['user_id'];
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}


function redirectWithMessage($page, $message) {
    $_SESSION['message'] = $message;
    header('Location: ' . $page);
    exit;
}

function takeMessage() {
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
    return $message;
}


if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(24));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        exit('Please reload the page and try again.');
    }
}
