<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];


$query = $db->prepare('SELECT role FROM users WHERE id = ?');
$query->execute([$userId]);

if ($query->fetchColumn() !== 'client') {
    redirectWithMessage('dashboard.php', 'Only clients can complete projects.');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);

    if (!$projectId || $projectId < 1) {
        redirectWithMessage('complete.php', 'Choose a valid project.');
    }

    $query = $db->prepare(
        'INSERT INTO project_completions (project_id)
         SELECT p.id
         FROM projects AS p
         JOIN proposals AS pr ON pr.project_id = p.id
         WHERE p.id = ?
           AND p.client_id = ?
           AND pr.accepted = 1'
    );

    try {
        $query->execute([$projectId, $userId]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) == 1062) {
            redirectWithMessage('complete.php', 'This project is already complete.');
        }
        throw $e;
    }

    if ($query->rowCount() === 1) {
        redirectWithMessage('complete.php', 'Project marked as complete.');
    }

    redirectWithMessage('complete.php', 'This project is unavailable.');
}


$query = $db->prepare(
    'SELECT p.id, p.title, u.name AS freelancer, pc.completed_at
     FROM projects AS p
     JOIN proposals AS pr ON pr.project_id = p.id AND pr.accepted = 1
     JOIN users AS u ON u.id = pr.freelancer_id
     LEFT JOIN project_completions AS pc ON pc.project_id = p.id
     WHERE p.client_id = ?
     ORDER BY p.id DESC'
);
$query->execute([$userId]);
$projects = $query->fetchAll();

$message = takeMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project completion | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>Project completion</h1>

        <?php if ($message !== ''): ?>
            <p role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if (empty($projects)): ?>
            <p>Your projects will appear here once you hire a freelancer.</p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <article>
                <h2><?= h($project['title']) ?></h2>
                <p>Freelancer: <?= h($project['freelancer']) ?></p>

                <?php if ($project['completed_at']): ?>
                    <p><strong>Completed</strong></p>
                <?php else: ?>
                    <p>In progress</p>

                    <form method="post">
                        <input type="hidden" name="token"
                               value="<?= h($_SESSION['token']) ?>">
                        <input type="hidden" name="project_id"
                               value="<?= (int) $project['id'] ?>">
                        <button type="submit">Mark complete</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>