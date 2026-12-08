<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$query = $db->prepare('SELECT role FROM users WHERE id = ?');
$query->execute([$_SESSION['user_id']]);
$role = $query->fetchColumn();

if ($role !== 'manager') {
    redirectWithMessage('dashboard.php', 'Only managers can open the project overview.');
}


$query = $db->query(
    "SELECT p.title, p.budget, client.name AS client_name,
            CASE
                WHEN c.project_id IS NOT NULL THEN 'Completed'
                WHEN hired.id IS NOT NULL THEN 'In progress'
                ELSE 'Open'
            END AS project_status
     FROM projects AS p
     JOIN users AS client ON client.id = p.client_id
     LEFT JOIN proposals AS hired
         ON hired.project_id = p.id AND hired.accepted = 1
     LEFT JOIN project_completions AS c ON c.project_id = p.id
     ORDER BY p.id DESC"
);

$projects = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project overview | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>Project overview</h1>

        <?php if (empty($projects)): ?>
            <p>No projects have been posted yet.</p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <article>
                <h2><?= h($project['title']) ?></h2>
                <p><strong>Client:</strong> <?= h($project['client_name']) ?></p>
                <p><strong>Budget:</strong> LKR <?= number_format($project['budget']) ?></p>
                <p><strong>Status:</strong> <?= h($project['project_status']) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>