<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$userId = $_SESSION['user_id'];
$projectId = filter_input(INPUT_GET, 'project', FILTER_VALIDATE_INT);

// Get the two people involved in this completed project.
$query = $db->prepare("
    SELECT projects.title,
           projects.client_id,
           client.name AS client_name,
           proposals.freelancer_id,
           freelancer.name AS freelancer_name
    FROM projects
    JOIN project_completions ON project_completions.project_id = projects.id
    JOIN proposals ON proposals.project_id = projects.id AND proposals.accepted = 1
    JOIN users AS client ON client.id = projects.client_id
    JOIN users AS freelancer ON freelancer.id = proposals.freelancer_id
    WHERE projects.id = ?
      AND (projects.client_id = ? OR proposals.freelancer_id = ?)
");
$query->execute([$projectId, $userId, $userId]);
$project = $query->fetch();

if (!$project) {
    redirectWithMessage('dashboard.php', 'Reviews are available to the participants of a completed project.');
}

$isClient = $userId == $project['client_id'];

if ($isClient) {
    $recipientId = $project['freelancer_id'];
    $recipientName = $project['freelancer_name'];
} else {
    $recipientId = $project['client_id'];
    $recipientName = $project['client_name'];
}

$db->exec("
    CREATE TABLE IF NOT EXISTS reviews (
        id INTEGER PRIMARY KEY,
        project_id INTEGER NOT NULL REFERENCES projects(id),
        reviewer_id INTEGER NOT NULL REFERENCES users(id),
        recipient_id INTEGER NOT NULL REFERENCES users(id),
        rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
        comment TEXT NOT NULL,
        UNIQUE (project_id, reviewer_id)
    )
");

$page = 'reviews.php?project=' . $projectId;
$message = takeMessage();
$comment = '';
$rating = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    if (!$rating || $rating < 1 || $rating > 5 || $comment === '') {
        $message = 'Choose a rating and write a short review.';
    } else {
        $query = $db->prepare("
            INSERT INTO reviews (project_id, reviewer_id, recipient_id, rating, comment)
            VALUES (?, ?, ?, ?, ?)
            ON CONFLICT(project_id, reviewer_id) DO NOTHING
        ");
        $query->execute([$projectId, $userId, $recipientId, $rating, $comment]);

        if ($query->rowCount() === 1) {
            redirectWithMessage($page, 'Your review was saved.');
        }

        redirectWithMessage($page, 'You already reviewed this project.');
    }
}

$query = $db->prepare("
    SELECT reviews.reviewer_id, reviews.rating, reviews.comment,
           author.name AS author_name, recipient.name AS recipient_name
    FROM reviews
    JOIN users AS author ON author.id = reviews.reviewer_id
    JOIN users AS recipient ON recipient.id = reviews.recipient_id
    WHERE reviews.project_id = ?
    ORDER BY reviews.id
");
$query->execute([$projectId]);
$reviews = $query->fetchAll();

$alreadyReviewed = false;
foreach ($reviews as $review) {
    if ($review['reviewer_id'] == $userId) {
        $alreadyReviewed = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project reviews | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <strong class="brand">SkillBridge</strong>
        <form action="dashboard.php" method="get">
            <button class="logout">Dashboard</button>
        </form>
    </header>

    <main class="workspace">
        <h1>Project reviews</h1>
        <p><?= h($project['title']) ?></p>

        <?php if ($message !== ''): ?>
            <p class="notice" role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if (!$alreadyReviewed): ?>
            <section class="card">
                <h2>Rate <?= h($recipientName) ?></h2>

                <form method="post">
                    <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

                    <label>
                        Rating
                        <select name="rating" required>
                            <option value="">Choose a rating</option>
                            <?php for ($n = 1; $n <= 5; $n++): ?>
                                <option value="<?= $n ?>" <?= $rating === $n ? 'selected' : '' ?>>
                                    <?= $n ?> out of 5
                                </option>
                            <?php endfor; ?>
                        </select>
                    </label>

                    <label>
                        How was it working with <?= h($recipientName) ?>?
                        <textarea name="comment" rows="3" required><?= h($comment) ?></textarea>
                    </label>

                    <button type="submit">Submit review</button>
                </form>
            </section>
        <?php endif; ?>

        <section class="card">
            <h2>Reviews for this project</h2>

            <?php if (!$reviews): ?>
                <p>No reviews yet.</p>
            <?php endif; ?>

            <?php foreach ($reviews as $review): ?>
                <div class="offer">
                    <strong><?= h($review['rating']) ?>/5</strong>
                    <p><?= h($review['comment']) ?></p>
                    <p class="muted">
                        <?= h($review['author_name']) ?> reviewed <?= h($review['recipient_name']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>