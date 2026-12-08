<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only an admin can view the account list.
$query = $db->prepare('SELECT role FROM users WHERE id = ?');
$query->execute([$_SESSION['user_id']]);
$role = $query->fetchColumn();

if ($role !== 'admin') {
    redirectWithMessage('dashboard.php', 'Only admins can view user accounts.');
}

$query = $db->query('SELECT name, email, role FROM users ORDER BY name, id');
$users = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User accounts | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>User accounts</h1>
        <p>Total accounts: <?= count($users) ?></p>

        <table>
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $account): ?>
                    <tr>
                        <td><?= h($account['name']) ?></td>
                        <td><?= h($account['email']) ?></td>
                        <td><?= h(ucfirst($account['role'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>