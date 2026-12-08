<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];


$query = $db->prepare(
    'SELECT p.id, p.title, p.client_id, pr.freelancer_id,
            client.name AS client_name, freelancer.name AS freelancer_name
     FROM projects AS p
     JOIN project_completions AS pc ON pc.project_id = p.id
     JOIN proposals AS pr ON pr.project_id = p.id AND pr.accepted = 1
     JOIN users AS client ON client.id = p.client_id
     JOIN users AS freelancer ON freelancer.id = pr.freelancer_id
     WHERE p.client_id = ? OR pr.freelancer_id = ?
     ORDER BY p.id DESC'
);
$query->execute([$userId, $userId]);
$projects = $query->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    if (!$rating || $rating < 1 || $rating > 5 || $comment === '') {
        redirectWithMessage('reviews.php', 'Choose a rating and enter a comment.');
    }

    $recipientId = null;

    foreach ($projects as $project) {
        if ((int) $project['id'] === $projectId) {
            if ((int) $project['client_id'] === $userId) {
                $recipientId = $project['freelancer_id'];
            } else {
                $recipientId = $project['client_id'];
            }
            break;
        }
    }

    if ($recipientId === null) {
        redirectWithMessage('reviews.php', 'You can review only your completed projects.');
    }

    $query = $db->prepare(
        'INSERT INTO reviews (project_id, reviewer_id, recipient_id, rating, comment)
         VALUES (?, ?, ?, ?, ?)'
    );

    try {
        $query->execute([$projectId, $userId, $recipientId, $rating, $comment]);
    } catch (PDOException $e) {
        // MariaDB error 1062 means this person's review already exists.
        if (($e->errorInfo[1] ?? 0) == 1062) {
            redirectWithMessage('reviews.php', 'You already reviewed this project.');
        }
        throw $e;
    }

    redirectWithMessage('reviews.php', 'Your review was saved.');
}


$reviewsQuery = $db->prepare(
    'SELECT r.reviewer_id, r.rating, r.comment,
            writer.name AS reviewer_name, recipient.name AS recipient_name
     FROM reviews AS r
     JOIN users AS writer ON writer.id = r.reviewer_id
     JOIN users AS recipient ON recipient.id = r.recipient_id
     WHERE r.project_id = ?
     ORDER BY r.id'
);

$message = takeMessage();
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
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>Project reviews</h1>

        <?php if ($message !== ''): ?>
            <p role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if (empty($projects)): ?>
            <p>Your projects will appear here once they are marked complete.</p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <?php
            $reviewsQuery->execute([$project['id']]);
            $reviews = $reviewsQuery->fetchAll();
            $alreadyReviewed = false;

            if ((int) $project['client_id'] === $userId) {
                $recipientName = $project['freelancer_name'];
            } else {
                $recipientName = $project['client_name'];
            }
            ?>

            <article>
                <h2><?= h($project['title']) ?></h2>

                <?php foreach ($reviews as $review): ?>
                    <?php
                    if ((int) $review['reviewer_id'] === $userId) {
                        $alreadyReviewed = true;
                    }
                    ?>
                    <p>
                        <strong><?= h($review['reviewer_name']) ?></strong>
                        rated <?= h($review['recipient_name']) ?>
                        <strong><?= (int) $review['rating'] ?>/5</strong>
                    </p>
                    <p><?= h($review['comment']) ?></p>
                <?php endforeach; ?>

                <?php if (!$alreadyReviewed): ?>
                    <h3>Review <?= h($recipientName) ?></h3>

                    <form method="post">
                        <input type="hidden" name="token"
                               value="<?= h($_SESSION['token']) ?>">
                        <input type="hidden" name="project_id"
                               value="<?= (int) $project['id'] ?>">

                        <label>
                            Rating
                            <select name="rating" required>
                                <option value="">Choose a rating</option>
                                <option value="5">5 — Excellent</option>
                                <option value="4">4 — Good</option>
                                <option value="3">3 — Average</option>
                                <option value="2">2 — Poor</option>
                                <option value="1">1 — Very poor</option>
                            </select>
                        </label>

                        <label>
                            Comment
                            <textarea name="comment" rows="3" required></textarea>
                        </label>

                        <button type="submit">Save review</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>