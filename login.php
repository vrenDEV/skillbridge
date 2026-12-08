<?php
require 'db.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = $db->prepare(
        'SELECT id, password_hash FROM users WHERE email = ?'
    );
    $query->execute([$email]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];

        header('Location: dashboard.php');
        exit;
    }

    $error = 'The email or password is incorrect.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <h1>Log in</h1>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

            <label for="email">Email address</label>
            <input type="email" id="email" name="email"
                   value="<?= h($email) ?>" autocomplete="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   autocomplete="current-password" required>

            <button type="submit">Log in</button>
        </form>

        <p>New to SkillBridge? <a href="signup.php">Create an account</a></p>
    </main>
</body>
</html>