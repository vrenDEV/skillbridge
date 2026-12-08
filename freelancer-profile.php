<?php
require __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$proposalId = filter_input(INPUT_GET, 'proposal_id', FILTER_VALIDATE_INT);
$profile = false;

if ($proposalId && $proposalId > 0) {

    $query = $db->prepare(
        "SELECT freelancer.name, profile.skills, profile.services
         FROM proposals AS proposal
         JOIN projects AS project ON project.id = proposal.project_id
         JOIN users AS client ON client.id = project.client_id
         JOIN users AS freelancer ON freelancer.id = proposal.freelancer_id
         LEFT JOIN freelancer_profiles AS profile ON profile.user_id = freelancer.id
         WHERE proposal.id = ?
           AND client.id = ?
           AND client.role = 'client'"
    );

    $query->execute([$proposalId, $_SESSION['user_id']]);
    $profile = $query->fetch();
}

if (!$profile) {
    http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Freelancer profile | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>

        <?php if ($profile): ?>
            <h1><?= h($profile['name']) ?></h1>

            <h2>Skills</h2>
            <?php if (trim($profile['skills'] ?? '') !== ''): ?>
                <p><?= h($profile['skills']) ?></p>
            <?php else: ?>
                <p>No skills listed yet.</p>
            <?php endif; ?>

            <h2>Services offered</h2>
            <?php if (trim($profile['services'] ?? '') !== ''): ?>
                <p><?= h($profile['services']) ?></p>
            <?php else: ?>
                <p>No services listed yet.</p>
            <?php endif; ?>
        <?php else: ?>
            <h1>Profile unavailable</h1>
            <p>Choose a freelancer under Proposals received on your dashboard.</p>
        <?php endif; ?>
    </main>
</body>
</html>