<?php
require 'db.php';

$userId = requireLogin();

$query = $db->prepare('SELECT role FROM users WHERE id = ?');
$query->execute([$userId]);

if ($query->fetchColumn() !== 'manager') {
    redirectWithMessage('dashboard.php', 'Only managers can open the project overview.');
}

$reports = [
    'projects' => 'Projects',
    'clients' => 'Clients',
    'freelancers' => 'Freelancers',
    'services' => 'Services',
    'payments' => 'Payments',
    'trends' => 'Monthly trends'
];

$report = $_GET['report'] ?? 'projects';

if (!is_string($report) || !isset($reports[$report])) {
    $report = 'projects';
}

$pageTitle = $report === 'projects' ? 'Project overview' : $reports[$report];

$queries = [
    'projects' => "
        SELECT p.title, p.budget, client.name AS client_name,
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
        ORDER BY p.id DESC
    ",

    'clients' => "
        SELECT client_name AS Client, total_projects AS Projects
        FROM client_project_summary
        ORDER BY total_projects DESC, client_id
    ",

    'freelancers' => "
        SELECT u.name AS Freelancer,
               COUNT(p.id) AS Proposals,
               COALESCE(SUM(p.accepted), 0) AS Hires,
               (SELECT ROUND(AVG(r.rating), 2) FROM reviews AS r WHERE r.recipient_id = u.id) AS Rating
        FROM users AS u
        LEFT JOIN proposals AS p ON p.freelancer_id = u.id
        WHERE u.role = 'freelancer'
        GROUP BY u.id, u.name
        ORDER BY u.name, u.id
    ",

    'services' => "
        SELECT s.name AS Service, COUNT(fs.freelancer_id) AS Freelancers
        FROM ai_services AS s
        LEFT JOIN freelancer_services AS fs ON fs.service_id = s.id
        GROUP BY s.id, s.name
        ORDER BY Freelancers DESC, s.name
    ",

    'payments' => "
        SELECT title AS Project,
               agreed_price AS `Agreed (LKR)`,
               total_paid AS `Paid (LKR)`,
               balance AS `Balance (LKR)`
        FROM project_payment_summary
        ORDER BY project_id DESC
    ",

    'trends' => "
        SELECT month_key AS `Month`,
               SUM(completions) AS `Completed projects`,
               SUM(received) AS `Project payments (LKR)`
        FROM (
            SELECT DATE_FORMAT(completed_at, '%Y-%m') AS month_key,
                   COUNT(*) AS completions,
                   0 AS received
            FROM project_completions
            GROUP BY month_key

            UNION ALL

            SELECT DATE_FORMAT(recorded_at, '%Y-%m') AS month_key,
                   0 AS completions,
                   SUM(amount) AS received
            FROM payments
            GROUP BY month_key
        ) AS activity
        GROUP BY month_key
        ORDER BY month_key DESC
    "
];

$rows = $db->query($queries[$report])->fetchAll(PDO::FETCH_ASSOC);

$documentTitle = $pageTitle . ' | SkillBridge';
require 'header.php';
?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1><?= h($pageTitle) ?></h1>

        <form method="get" action="manager-projects.php">
            <label for="report">Manager report</label>
            <select id="report" name="report">
                <?php foreach ($reports as $key => $label): ?>
                    <option value="<?= h($key) ?>" <?= $key === $report ? 'selected' : '' ?>>
                        <?= h($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Show report</button>
        </form>

        <?php if (empty($rows)): ?>
            <p>No records for this report yet.</p>

        <?php elseif ($report === 'projects'): ?>
            <?php foreach ($rows as $project): ?>
                <article>
                    <h2><?= h($project['title']) ?></h2>
                    <p><strong>Client:</strong> <?= h($project['client_name']) ?></p>
                    <p><strong>Budget:</strong> LKR <?= number_format($project['budget']) ?></p>
                    <p><strong>Status:</strong> <?= h($project['project_status']) ?></p>
                </article>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="panel" style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <?php foreach (array_keys($rows[0]) as $heading): ?>
                                <th scope="col"><?= h($heading) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <?php foreach ($row as $heading => $value): ?>
                                    <td>
                                        <?php if (strpos($heading, '(LKR)') !== false): ?>
                                            <?= number_format((float) $value) ?>
                                        <?php else: ?>
                                            <?= h((string) ($value ?? '—')) ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>