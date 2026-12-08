<?php
require 'db.php';

$name = '';
$email = '';
$role = 'client';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter your name and a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Use a password with at least 8 characters.';
    } elseif (!in_array($role, ['client', 'freelancer'], true)) {
        $error = 'Choose Client or Freelancer.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $query = $db->prepare(
                'INSERT INTO users (name, email, password_hash, role)
                 VALUES (?, ?, ?, ?)'
            );
            $query->execute([$name, $email, $passwordHash, $role]);

            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) != 1062) {
                throw $e;
            }

            $error = 'An account already uses this email. Please log in.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an account | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <h1>Create an account</h1>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

            <label for="name">Your name</label>
            <input type="text" id="name" name="name" maxlength="255"
                   value="<?= h($name) ?>" autocomplete="name" required>

            <label for="email">Email address</label>
            <input type="email" id="email" name="email" maxlength="255"
                   value="<?= h($email) ?>" autocomplete="email" required>

            <label for="role">Account type</label>
            <select id="role" name="role">
                <option value="client" <?= $role === 'client' ? 'selected' : '' ?>>
                    Client — I want to post projects
                </option>
                <option value="freelancer" <?= $role === 'freelancer' ? 'selected' : '' ?>>
                    Freelancer — I want to apply for projects
                </option>
            </select>

            <label for="password">Password (at least 8 characters)</label>
            <input type="password" id="password" name="password"
                   minlength="8" autocomplete="new-password" required>

            <button type="submit">Create account</button>
        </form>

        <p>Already registered? <a href="login.php">Log in</a></p>
    </main>
</body>
</html>
