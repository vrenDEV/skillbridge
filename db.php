<?php

session_start();

$db = new PDO('sqlite:' . '/Applications/XAMPP/xamppfiles/var/skillbridge/skillbridge.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');

$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL CHECK (role IN ('client', 'freelancer'))
    );

    CREATE TABLE IF NOT EXISTS projects (
        id INTEGER PRIMARY KEY,
        client_id INTEGER NOT NULL REFERENCES users(id),
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        skills TEXT NOT NULL,
        budget INTEGER NOT NULL CHECK (budget > 0)
    );

    CREATE TABLE IF NOT EXISTS proposals (
        id INTEGER PRIMARY KEY,
        project_id INTEGER NOT NULL REFERENCES projects(id),
        freelancer_id INTEGER NOT NULL REFERENCES users(id),
        price INTEGER NOT NULL CHECK (price > 0),
        days INTEGER NOT NULL CHECK (days > 0),
        accepted INTEGER NOT NULL DEFAULT 0 CHECK (accepted IN (0, 1)),
        UNIQUE (project_id, freelancer_id)
    );

    CREATE UNIQUE INDEX IF NOT EXISTS one_hire_per_project
    ON proposals(project_id) WHERE accepted = 1;
");

// Display user-entered text safely inside HTML.
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Remember a short message until the next page opens.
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

// Check that submitted forms came from this browser session.
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(24));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        exit('Please reload the page and try again.');
    }
}