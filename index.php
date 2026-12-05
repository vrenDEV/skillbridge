<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$signup = ($_GET['page'] ?? '') === 'signup';
$message = takeMessage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($signup) {
        $name = trim($_POST['name'] ?? '');
        $role = $_POST['role'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Enter your name and a valid email address.';
        } elseif (strlen($password) < 8) {
            $message = 'Use a password with at least 8 characters.';
        } elseif (!in_array($role, ['client', 'freelancer'], true)) {
            $message = 'Choose a client or freelancer account.';
        } else {
            $query = $db->prepare("
                INSERT INTO users (name, email, password_hash, role)
                VALUES (?, ?, ?, ?)
                ON CONFLICT(email) DO NOTHING
            ");

            $query->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $role
            ]);

            if ($query->rowCount() === 1) {
                redirectWithMessage('index.php', 'Account created. Log in below.');
            }

            $message = 'An account already uses that email.';
        }
    } else {
        $query = $db->prepare('SELECT * FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        }

        $message = 'The email or password is incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <strong class="brand">SkillBridge</strong>
    </header>

    <main class="account-page">
        <section class="card">
            <h1><?= $signup ? 'Create your account' : 'Log in to SkillBridge' ?></h1>
            <p class="muted">
                <?= $signup
                    ? 'Choose how you want to use the platform.'
                    : 'Access your projects and proposals.' ?>
            </p>

            <?php if ($message !== ''): ?>
                <p class="notice" role="status"><?= h($message) ?></p>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

                <?php if ($signup): ?>
                    <label>
                        Your name
                        <input name="name" autocomplete="name" required>
                    </label>

                    <label>
                        Account type
                        <select name="role" required>
                            <option value="">Choose one</option>
                            <option value="client">Client — I want to hire</option>
                            <option value="freelancer">Freelancer — I want to find work</option>
                        </select>
                    </label>
                <?php endif; ?>

                <label>
                    Email
                    <input name="email" type="email" autocomplete="email" required>
                </label>

                <label>
                    Password
                    <input name="password" type="password"
                           autocomplete="<?= $signup ? 'new-password' : 'current-password' ?>"
                           <?= $signup ? 'minlength="8"' : '' ?> required>
                </label>

                <button type="submit"><?= $signup ? 'Create account' : 'Log in' ?></button>
            </form>

            <?php if ($signup): ?>
                <p>Already have an account? <a href="index.php">Log in</a></p>
            <?php else: ?>
                <p>New to SkillBridge? <a href="index.php?page=signup">Create an account</a></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>