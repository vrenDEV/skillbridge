<?php
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$projectId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


$query = $db->prepare(
    "SELECT p.id, p.title, p.description, p.budget, p.skills, c.completed_at
     FROM projects AS p
     JOIN users AS u ON u.id = p.client_id
     LEFT JOIN project_completions AS c ON c.project_id = p.id
     WHERE p.id = ? AND p.client_id = ? AND u.role = 'client'"
);
$query->execute([$projectId, $_SESSION['user_id']]);
$project = $query->fetch();

if (!$project) {
    redirectWithMessage('dashboard.php', 'Choose one of your projects.');
}

$query = $db->prepare(
    'SELECT pr.id, pr.price, pr.days, pr.accepted, u.name
     FROM proposals AS pr
     JOIN users AS u ON u.id = pr.freelancer_id
     WHERE pr.project_id = ?
     ORDER BY pr.accepted DESC, pr.id'
);
$query->execute([$projectId]);
$offers = $query->fetchAll();


$selected = $offers[0] ?? null;
$selectedId = filter_input(INPUT_GET, 'proposal', FILTER_VALIDATE_INT);

foreach ($offers as $offer) {
    if ((int) $offer['id'] === $selectedId) {
        $selected = $offer;
        break;
    }
}

$stage = 0;

if ($project['completed_at'] !== null) {
    $stage = 2;
} elseif (!empty($offers[0]['accepted'])) {
    $stage = 1;
}

$statusNames = ['Open', 'Assigned', 'Completed'];
$status = $statusNames[$stage];

function initials($name) {
    $parts = preg_split('/\s+/u', trim($name));
    $letters = mb_substr($parts[0], 0, 1);

    if (count($parts) > 1) {
        $letters .= mb_substr(end($parts), 0, 1);
    }

    return mb_strtoupper($letters);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($project['title']) ?> | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <p class="crumb">
            <a href="dashboard.php#projects">Projects</a> / Project details
        </p>

        <header>
            <h1><?= h($project['title']) ?></h1>
            <span class="status"><?= h($status) ?></span>
        </header>

        <p class="description"><?= h($project['description']) ?></p>

        <dl class="summary panel">
            <div>
                <dt>Budget</dt>
                <dd>LKR <?= number_format($project['budget']) ?></dd>
            </div>
            <div>
                <dt>Skills</dt>
                <dd><?= h($project['skills']) ?></dd>
            </div>
            <div>
                <dt>Proposals</dt>
                <dd><?= count($offers) ?></dd>
            </div>
        </dl>

        <div class="columns">
            <section class="panel">
                <h2>Proposals (<?= count($offers) ?>)</h2>

                <?php if (empty($offers)): ?>
                    <p>Proposals will appear here when freelancers apply.</p>
                <?php else: ?>
                    <div class="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Freelancer</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Delivery time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($offers as $offer): ?>
                                    <tr class="<?= $offer['id'] == $selected['id'] ? 'chosen' : '' ?>">
                                        <td>
                                            <a class="person"
                                               href="?id=<?= (int) $projectId ?>&amp;proposal=<?= (int) $offer['id'] ?>#selected">
                                                <span class="initials" aria-hidden="true"><?= h(initials($offer['name'])) ?></span>
                                                <?= h($offer['name']) ?>
                                            </a>
                                        </td>
                                        <td>LKR <?= number_format($offer['price']) ?></td>
                                        <td><?= (int) $offer['days'] ?> days</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <section class="panel" id="selected">
                <h2>Selected proposal</h2>

                <?php if ($selected): ?>
                    <div class="person">
                        <span class="initials" aria-hidden="true"><?= h(initials($selected['name'])) ?></span>
                        <div>
                            <strong><?= h($selected['name']) ?></strong><br>
                            <a href="freelancer-profile.php?proposal_id=<?= (int) $selected['id'] ?>">
                                View freelancer profile
                            </a>
                        </div>
                    </div>

                    <dl class="quote">
                        <div>
                            <dt>Quoted fee</dt>
                            <dd>LKR <?= number_format($selected['price']) ?></dd>
                        </div>
                        <div>
                            <dt>Delivery time</dt>
                            <dd><?= (int) $selected['days'] ?> days</dd>
                        </div>
                    </dl>

                    <?php if ($stage === 0): ?>
                        <form method="post" action="dashboard.php">
                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                            <input type="hidden" name="action" value="hire">
                            <input type="hidden" name="proposal_id" value="<?= (int) $selected['id'] ?>">
                            <button type="submit">Assign freelancer</button>
                        </form>
                    <?php elseif ($selected['accepted']): ?>
                        <p class="status">Hired</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p>No proposal to review yet.</p>
                <?php endif; ?>
            </section>
        </div>

        <section class="progress panel">
            <h2>Project progress</h2>

            <ol>
                <?php foreach (['Posted', 'Assigned', 'Completed'] as $index => $label): ?>
                    <li class="<?= $index <= $stage ? 'done' : '' ?>"
                        <?= $index === $stage ? 'aria-current="step"' : '' ?>>
                        <span aria-hidden="true"><?= $index <= $stage ? '✓' : '' ?></span>
                        <?= h($label) ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </main>
</body>
</html>