<?php
require 'db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <h1>AI projects and freelance services</h1>
        <p>
            Clients can post projects and hire freelancers.
            Freelancers can list their skills and apply for projects.
        </p>

        <div class="actions">
            <a class="button" href="login.php">Log in</a>
            <a href="signup.php">Create an account</a>
        </div>
    </main>
</body>
</html>