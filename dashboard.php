<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$query = $db->prepare('SELECT name, role FROM users WHERE id = ?');
$query->execute([$userId]);
$user = $query->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$isClient = $user['role'] === 'client';
$isFreelancer = $user['role'] === 'freelancer';
$projectsView = ($isClient || $isFreelancer) && ($_GET['section'] ?? '') === 'projects';

$title = '';
$description = '';
$skills = '';
$budget = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }

    if ($action === 'post_project' && $isClient) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $budget = trim($_POST['budget'] ?? '');

        if ($title === '' || $description === '' || $skills === '') {
            $error = 'Enter a title, description and required skills.';
        } elseif (!filter_var($budget, FILTER_VALIDATE_INT) || (int) $budget < 1) {
            $error = 'Enter a positive whole number for the budget.';
        } else {
            require_once __DIR__ . '/save-project.php';

            $error = saveProject($db, $userId, $title, $description, $skills, $budget);

            if ($error === '') {
                redirectWithMessage('dashboard.php', 'Your project was posted.');
            }
        }
    }

 
    if ($action === 'send_proposal' && $isFreelancer) {
        $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
        $days = filter_input(INPUT_POST, 'days', FILTER_VALIDATE_INT);

        if (!$projectId || $projectId < 1 || !$price || $price < 1 || !$days || $days < 1) {
            redirectWithMessage('dashboard.php?section=projects', 'Enter a positive price and delivery time.');
        }

        $query = $db->prepare(
            'INSERT INTO proposals (project_id, freelancer_id, price, days)
             SELECT p.id, ?, ?, ?
             FROM projects AS p
             WHERE p.id = ?
               AND NOT EXISTS (
                   SELECT 1 FROM proposals
                   WHERE project_id = p.id AND accepted = 1
               )'
        );

        try {
            $query->execute([$userId, $price, $days, $projectId]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) == 1062) {
                redirectWithMessage('dashboard.php?section=projects', 'You already applied for this project.');
            }
            throw $e;
        }

        if ($query->rowCount() === 1) {
            redirectWithMessage('dashboard.php?section=projects', 'Your proposal was sent.');
        }

        redirectWithMessage('dashboard.php?section=projects', 'This project is no longer open.');
    }


    if ($action === 'hire' && $isClient) {
        $proposalId = filter_input(INPUT_POST, 'proposal_id', FILTER_VALIDATE_INT);

        if (!$proposalId || $proposalId < 1) {
            redirectWithMessage('dashboard.php', 'Choose a valid proposal.');
        }

        $query = $db->prepare(
            'UPDATE proposals
             SET accepted = 1
             WHERE id = ?
               AND accepted = 0
               AND project_id IN (
                   SELECT id FROM projects WHERE client_id = ?
               )'
        );

        try {
            $query->execute([$proposalId, $userId]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) == 1062) {
                redirectWithMessage('dashboard.php', 'This project already has a freelancer.');
            }
            throw $e;
        }

        if ($query->rowCount() === 1) {
            redirectWithMessage('dashboard.php', 'Freelancer hired.');
        }

        redirectWithMessage('dashboard.php', 'That proposal is unavailable.');
    }
}

$message = takeMessage();
$projects = [];
$myProposals = [];

if ($isClient) {
    $query = $db->prepare(
        'SELECT p.id, p.title, p.budget,
                CASE
                    WHEN c.project_id IS NOT NULL THEN "Completed"
                    WHEN EXISTS (
                        SELECT 1 FROM proposals AS pr
                        WHERE pr.project_id = p.id AND pr.accepted = 1
                    ) THEN "Assigned"
                    ELSE "Open"
                END AS project_status
         FROM projects AS p
         LEFT JOIN project_completions AS c ON c.project_id = p.id
         WHERE p.client_id = ?
         ORDER BY p.id DESC'
    );
    $query->execute([$userId]);
    $projects = $query->fetchAll();

}

if ($isFreelancer) {
    $query = $db->prepare(
        'SELECT p.id, p.title, p.description, p.skills, p.budget
         FROM projects AS p
         WHERE NOT EXISTS (
             SELECT 1 FROM proposals AS pr
             WHERE pr.project_id = p.id
               AND (pr.accepted = 1 OR pr.freelancer_id = ?)
         )
         ORDER BY p.id DESC'
    );
    $query->execute([$userId]);
    $projects = $query->fetchAll();

    $query = $db->prepare(
        'SELECT p.title, pr.price, pr.days, pr.accepted,
                EXISTS (
                    SELECT 1 FROM proposals AS hired
                    WHERE hired.project_id = p.id AND hired.accepted = 1
                ) AS project_filled
         FROM proposals AS pr
         JOIN projects AS p ON p.id = pr.project_id
         WHERE pr.freelancer_id = ?
         ORDER BY pr.id DESC'
    );
    $query->execute([$userId]);
    $myProposals = $query->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <h1><?= $projectsView ? 'My projects' : h(ucfirst($user['role'])) . ' dashboard' ?></h1>
        <p>Signed in as <strong><?= h($user['name']) ?></strong></p>

        <?php if ($message !== ''): ?>
            <p role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if ($isClient && !$projectsView): ?>
        <section class="panel">
            <h2>Project overview</h2>
            <p>Total projects: <strong><?= count($projects) ?></strong></p>
            <?php $counts = array_count_values(array_column($projects, 'project_status')); ?>
            <?php foreach (['Open', 'Assigned', 'Completed'] as $status): ?>
                <p><?= h($status) ?>: <strong><?= $counts[$status] ?? 0 ?></strong></p>
            <?php endforeach; ?>
            <a href="dashboard.php?section=projects#projects">View my projects</a>
        </section>
        <details class="post-box" id="post-project" <?= $error !== '' ? 'open' : '' ?>>
            <summary>Post a project</summary>

            <form class="panel post-form" method="post" action="dashboard.php">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <input type="hidden" name="action" value="post_project">

                <?php if ($error !== ''): ?>
                    <p class="error" role="alert"><?= h($error) ?></p>
                <?php endif; ?>

                <label for="title">Project title</label>
                <input id="title" name="title" maxlength="255"
                       value="<?= h($title) ?>" required>

                <label for="description">What do you need built?</label>
                <textarea id="description" name="description"
                          rows="3" required><?= h($description) ?></textarea>

                <label for="skills">Required skills (separate with commas)</label>
                <input id="skills" name="skills" value="<?= h($skills) ?>"
                       placeholder="Python, SQL" required>

                <label for="budget">Budget (LKR)</label>
                <input id="budget" name="budget" type="number"
                       min="1" step="1" value="<?= h($budget) ?>" required>

                <button type="submit">Post project</button>
            </form>
        </details>

        <?php elseif ($isClient && $projectsView): ?>
        <section id="projects" aria-label="My projects">

            <?php if (empty($projects)): ?>
                <p class="panel">Your projects will appear here when you post one.</p>
            <?php else: ?>
                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="panel project-card">
                            <span class="status"><?= h($project['project_status']) ?></span>

                            <h3><?= h($project['title']) ?></h3>

                            <p>
                                <strong>Budget:</strong>
                                LKR <?= number_format($project['budget']) ?>
                            </p>

                            <a href="project-details.php?id=<?= (int) $project['id'] ?>">
                                View project
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        <?php elseif ($isFreelancer && !$projectsView): ?>
            <section class="panel">
                <h2>Work overview</h2>
                <p>Available projects: <strong><?= count($projects) ?></strong></p>
                <p>Proposals sent: <strong><?= count($myProposals) ?></strong></p>
                <p>Projects hired for: <strong><?= (int) array_sum(array_column($myProposals, 'accepted')) ?></strong></p>
                <a href="dashboard.php?section=projects#projects">View projects and proposals</a>
            </section>
        <?php elseif ($isFreelancer): ?>
            <h2 id="projects">Available projects</h2>
            <?php if (!$projects): ?>
                <p>There are no new projects to apply for.</p>
            <?php endif; ?>
            <?php foreach ($projects as $project): ?>
                <article>
                    <h3><?= h($project['title']) ?></h3>
                        <p><?= h($project['description']) ?></p>
                        <p><strong>Skills:</strong> <?= h($project['skills']) ?></p>
                        <p><strong>Budget:</strong> LKR <?= number_format($project['budget']) ?></p>

                        <form method="post">
                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                            <input type="hidden" name="action" value="send_proposal">
                            <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">

                            <label>
                                Your price (LKR)
                                <input type="number" name="price" min="1" step="1" required>
                            </label>

                            <label>
                                Delivery time (days)
                                <input type="number" name="days" min="1" step="1" required>
                            </label>

                            <button type="submit">Send proposal</button>
                        </form>
                </article>
            <?php endforeach; ?>
            <h2>My proposals</h2>

            <?php if (empty($myProposals)): ?>
                <p>You haven’t sent any proposals yet.</p>
            <?php endif; ?>

            <?php foreach ($myProposals as $proposal): ?>
                <article>
                    <h3><?= h($proposal['title']) ?></h3>
                    <p>
                        LKR <?= number_format($proposal['price']) ?>
                        · <?= (int) $proposal['days'] ?> days
                    </p>

                    <?php if ($proposal['accepted']): ?>
                        <p><strong>You were hired.</strong></p>
                    <?php elseif ($proposal['project_filled']): ?>
                        <p>The client hired another freelancer.</p>
                    <?php else: ?>
                        <p>Waiting for the client’s decision.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

    </main>
</body>
</html>