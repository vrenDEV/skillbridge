<?php
require 'db.php';

$db->exec("
    CREATE TABLE IF NOT EXISTS client_profiles (
        user_id INTEGER PRIMARY KEY REFERENCES users(id),
        organisation TEXT NOT NULL DEFAULT '',
        about TEXT NOT NULL DEFAULT ''
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS freelancer_profiles (
        user_id INTEGER PRIMARY KEY REFERENCES users(id),
        skills TEXT NOT NULL,
        services TEXT NOT NULL
    )
");

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$query = $db->prepare('SELECT id, name, role FROM users WHERE id = ?');
$query->execute([$_SESSION['user_id']]);
$user = $query->fetch();

if (!$user) {
    unset($_SESSION['user_id']);
    header('Location: index.php');
    exit;
}

$isClient = $user['role'] === 'client';
$message = takeMessage();

// skillbridge-completion: one completion record per project.
$db->exec("
    CREATE TABLE IF NOT EXISTS project_completions (
        project_id INTEGER PRIMARY KEY REFERENCES projects(id),
        completed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'complete'
    && $isClient) {

    $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);

    // The project must belong to this client and have an accepted proposal.
    $query = $db->prepare("
        INSERT INTO project_completions (project_id)
        SELECT projects.id
        FROM projects
        JOIN proposals ON proposals.project_id = projects.id
        WHERE projects.id = ?
          AND projects.client_id = ?
          AND proposals.accepted = 1
        ON CONFLICT(project_id) DO NOTHING
    ");

    $query->execute([$projectId, $user['id']]);

    if ($query->rowCount() === 1) {
        redirectWithMessage('dashboard.php', 'Project marked as completed.');
    }

    redirectWithMessage('dashboard.php', 'This project could not be marked as completed.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }

    // A client posts a project.
    if ($action === 'post' && $isClient) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $budget = filter_input(INPUT_POST, 'budget', FILTER_VALIDATE_INT);

        if ($title === '' || $description === '' || $skills === '' || !$budget || $budget < 1) {
            $message = 'Complete every field and enter a positive budget.';
        } else {
            $query = $db->prepare("
                INSERT INTO projects (client_id, title, description, skills, budget)
                VALUES (?, ?, ?, ?, ?)
            ");
            $query->execute([$user['id'], $title, $description, $skills, $budget]);

            redirectWithMessage('dashboard.php', 'Your project is open for proposals.');
        }
    }

    // A freelancer sends an offer for an open project.
    if ($action === 'apply' && !$isClient) {
        $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
        $days = filter_input(INPUT_POST, 'days', FILTER_VALIDATE_INT);

        if (!$projectId || !$price || $price < 1 || !$days || $days < 1) {
            $message = 'Enter a positive price and delivery time.';
        } else {
            $query = $db->prepare("
                INSERT INTO proposals (project_id, freelancer_id, price, days)
                SELECT id, ?, ?, ?
                FROM projects
                WHERE id = ?
                  AND NOT EXISTS (
                      SELECT 1 FROM proposals
                      WHERE project_id = projects.id AND accepted = 1
                  )
                ON CONFLICT(project_id, freelancer_id) DO NOTHING
            ");
            $query->execute([$user['id'], $price, $days, $projectId]);

            if ($query->rowCount() === 1) {
                redirectWithMessage('dashboard.php', 'Your proposal was sent.');
            }

            $message = 'The project is closed or you have already applied.';
        }
    }

    // Only the client who owns the project can hire a freelancer.
    if ($action === 'hire' && $isClient) {
        $proposalId = filter_input(INPUT_POST, 'proposal_id', FILTER_VALIDATE_INT);

        $query = $db->prepare("
            UPDATE proposals
            SET accepted = 1
            WHERE id = ?
              AND project_id IN (
                  SELECT id FROM projects WHERE client_id = ?
              )
              AND NOT EXISTS (
                  SELECT 1 FROM proposals AS other
                  WHERE other.project_id = proposals.project_id
                    AND other.accepted = 1
              )
        ");
        $query->execute([$proposalId, $user['id']]);

        if ($query->rowCount() === 1) {
            redirectWithMessage('dashboard.php', 'Freelancer hired.');
        }

        $message = 'This offer is unavailable.';
    }
}

// Load the projects this account should see.
if ($isClient) {
    $query = $db->prepare(
        'SELECT * FROM projects WHERE client_id = ? ORDER BY id DESC'
    );
    $query->execute([$user['id']]);
} else {
    $query = $db->prepare("
        SELECT * FROM projects
        WHERE NOT EXISTS (
            SELECT 1 FROM proposals
            WHERE project_id = projects.id AND accepted = 1
        )
        OR EXISTS (
            SELECT 1 FROM proposals
            WHERE project_id = projects.id AND freelancer_id = ?
        )
        ORDER BY id DESC
    ");
    $query->execute([$user['id']]);
}

$projects = $query->fetchAll();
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
    <header class="topbar">
        <strong class="brand">SkillBridge</strong>

        <div class="account-menu">
            <span><?= h($user['name']) ?> · <?= h(ucfirst($user['role'])) ?></span>

            <form action="profile.php" method="get">
                <button class="logout" type="submit">My profile</button>
            </form>

            <form method="post">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <button class="logout" name="action" value="logout">Log out</button>
            </form>
        </div>
    </header>

    <main class="workspace">
        <h1><?= $isClient ? 'My projects' : 'Freelancer dashboard' ?></h1>

        <?php if ($message !== ''): ?>
            <p class="notice" role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if ($isClient): ?>
            <section class="card">
                <h2>Post a project</h2>

                <form method="post">
                    <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

                    <label>
                        Project title
                        <input name="title" placeholder="Sales prediction dashboard" required>
                    </label>

                    <label>
                        What do you need built?
                        <textarea name="description" rows="3" required></textarea>
                    </label>

                    <div class="fields">
                        <label>
                            Budget in LKR
                            <input name="budget" type="number" min="1" required>
                        </label>

                        <label>
                            Required skills
                            <input name="skills" placeholder="Python, SQL" required>
                        </label>
                    </div>

                    <button name="action" value="post">Post project</button>
                </form>
            </section>
        <?php endif; ?>

        <h2><?= $isClient ? 'Posted projects' : 'Projects and applications' ?></h2>

        <?php if (count($projects) === 0): ?>
            <p class="card">
                <?= $isClient ? 'Your posted projects will appear here.' : 'No open projects yet.' ?>
            </p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <?php
            $query = $db->prepare("
                SELECT proposals.*, users.name
                FROM proposals
                JOIN users ON users.id = proposals.freelancer_id
                WHERE project_id = ?
                ORDER BY proposals.id
            ");
            $query->execute([$project['id']]);
            $offers = $query->fetchAll();

            $assigned = false;
            $myOffer = null;

            foreach ($offers as $offer) {
                if ($offer['accepted']) {
                    $assigned = true;
                }

                if ($offer['freelancer_id'] == $user['id']) {
                    $myOffer = $offer;
                }
            }
            ?>

            <article class="card">
                <?php
                $completionQuery = $db->prepare(
                    'SELECT completed_at FROM project_completions WHERE project_id = ?'
                );
                $completionQuery->execute([$project['id']]);
                $completedAt = $completionQuery->fetchColumn();

                $status = 'Open';
                if ($completedAt) {
                    $status = 'Completed';
                } elseif ($assigned) {
                    $status = 'Assigned';
                }
                ?>

                <span class="badge"><?= h($status) ?></span>

                <?php if ($completedAt && ($isClient || ($myOffer && $myOffer['accepted']))): ?>
                    <p><a href="reviews.php?project=<?= h($project['id']) ?>">Project reviews</a></p>
                <?php endif; ?>

                <?php if ($assigned && ($isClient || ($myOffer && $myOffer['accepted']))): ?>
                    <p><a href="payments.php?project=<?= h($project['id']) ?>">View payments</a></p>
                <?php endif; ?>

                <?php if ($isClient && $assigned && !$completedAt): ?>
                    <form method="post">
                        <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                        <input type="hidden" name="project_id" value="<?= h($project['id']) ?>">
                        <button name="action" value="complete">Mark as completed</button>
                    </form>
                <?php endif; ?>
                <h2><?= h($project['title']) ?></h2>

                <?php if (!$isClient): ?>
                    <?php
                    $clientQuery = $db->prepare("
                        SELECT users.name, client_profiles.organisation, client_profiles.about
                        FROM users
                        LEFT JOIN client_profiles ON client_profiles.user_id = users.id
                        WHERE users.id = ?
                    ");
                    $clientQuery->execute([$project['client_id']]);
                    $client = $clientQuery->fetch();
                    ?>

                    <?php if ($client): ?>
                        <details class="offer">
                            <summary>About the client</summary>

                            <p><strong>Posted by:</strong> <?= h($client['name']) ?></p>

                            <?php if (!empty($client['organisation'])): ?>
                                <p><strong>Organisation:</strong> <?= h($client['organisation']) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($client['about'])): ?>
                                <p><?= h($client['about']) ?></p>
                            <?php endif; ?>
                        </details>
                    <?php endif; ?>
                <?php endif; ?>
                <p><?= h($project['description']) ?></p>
                <p><strong>Budget:</strong> LKR <?= number_format($project['budget']) ?></p>
                <p><strong>Skills:</strong> <?= h($project['skills']) ?></p>

                <?php if ($isClient): ?>
                    <h3>Proposals received</h3>

                    <?php if (count($offers) === 0): ?>
                        <p class="muted">No proposals yet.</p>
                    <?php endif; ?>

                    <?php foreach ($offers as $offer): ?>
                        <div class="offer">
                            <strong><?= h($offer['name']) ?></strong>

                            <details>
                                <summary>View freelancer profile</summary>

                                <?php
                                $profileQuery = $db->prepare("
                                    SELECT skills, services
                                    FROM freelancer_profiles
                                    WHERE user_id = ?
                                ");
                                $profileQuery->execute([$offer['freelancer_id']]);
                                $freelancerProfile = $profileQuery->fetch();
                                ?>

                                <?php if ($freelancerProfile): ?>
                                    <p>
                                        <strong>Skills:</strong>
                                        <?= h($freelancerProfile['skills']) ?>
                                    </p>
                                    <p>
                                        <strong>Services:</strong>
                                        <?= h($freelancerProfile['services']) ?>
                                    </p>
                                <?php else: ?>
                                    <p class="muted">This freelancer hasn’t added profile details yet.</p>
                                <?php endif; ?>
                            </details>
                            <p>
                                LKR <?= number_format($offer['price']) ?>
                                · <?= h($offer['days']) ?> days
                            </p>

                            <?php if ($offer['accepted']): ?>
                                <span class="badge">Hired</span>
                            <?php elseif (!$assigned): ?>
                                <form method="post">
                                    <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                                    <input type="hidden" name="proposal_id" value="<?= h($offer['id']) ?>">
                                    <button name="action" value="hire">
                                        Hire <?= h($offer['name']) ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                <?php elseif ($myOffer): ?>
                    <h3>Your proposal</h3>
                    <p>
                        LKR <?= number_format($myOffer['price']) ?>
                        · <?= h($myOffer['days']) ?> days
                    </p>

                    <?php if ($myOffer['accepted']): ?>
                        <p class="notice">The client hired you for this project.</p>
                    <?php elseif ($assigned): ?>
                        <p>The client selected another offer.</p>
                    <?php else: ?>
                        <p>Waiting for the client to review your offer.</p>
                    <?php endif; ?>

                <?php else: ?>
                    <h3>Apply for this project</h3>

                    <form method="post">
                        <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                        <input type="hidden" name="project_id" value="<?= h($project['id']) ?>">

                        <div class="fields">
                            <label>
                                Your price in LKR
                                <input name="price" type="number" min="1" required>
                            </label>

                            <label>
                                Delivery time in days
                                <input name="days" type="number" min="1" required>
                            </label>
                        </div>

                        <button name="action" value="apply">Send proposal</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>