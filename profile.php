<?php
require 'db.php';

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

$db->exec("
    CREATE TABLE IF NOT EXISTS client_profiles (
        user_id INTEGER PRIMARY KEY REFERENCES users(id),
        organisation TEXT NOT NULL DEFAULT '',
        about TEXT NOT NULL DEFAULT ''
    );

    CREATE TABLE IF NOT EXISTS freelancer_profiles (
        user_id INTEGER PRIMARY KEY REFERENCES users(id),
        skills TEXT NOT NULL,
        services TEXT NOT NULL
    );
");

// Load the profile belonging to the signed-in account.
if ($isClient) {
    $query = $db->prepare(
        'SELECT organisation, about FROM client_profiles WHERE user_id = ?'
    );
} else {
    $query = $db->prepare(
        'SELECT skills, services FROM freelancer_profiles WHERE user_id = ?'
    );
}

$query->execute([$user['id']]);
$profile = $query->fetch();

$organisation = $profile['organisation'] ?? '';
$about = $profile['about'] ?? '';
$skills = $profile['skills'] ?? '';
$services = $profile['services'] ?? '';
$message = takeMessage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($isClient) {
        $organisation = trim($_POST['organisation'] ?? '');
        $about = trim($_POST['about'] ?? '');

        $query = $db->prepare("
            INSERT INTO client_profiles (user_id, organisation, about)
            VALUES (?, ?, ?)
            ON CONFLICT(user_id) DO UPDATE SET
                organisation = excluded.organisation,
                about = excluded.about
        ");
        $query->execute([$user['id'], $organisation, $about]);

        redirectWithMessage('profile.php', 'Your client profile has been saved.');
    } else {
        $skills = trim($_POST['skills'] ?? '');
        $services = trim($_POST['services'] ?? '');

        if ($skills === '' || $services === '') {
            $message = 'Enter your skills and at least one service.';
        } else {
            $query = $db->prepare("
                INSERT INTO freelancer_profiles (user_id, skills, services)
                VALUES (?, ?, ?)
                ON CONFLICT(user_id) DO UPDATE SET
                    skills = excluded.skills,
                    services = excluded.services
            ");
            $query->execute([$user['id'], $skills, $services]);

            redirectWithMessage('profile.php', 'Your freelancer profile has been saved.');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My profile | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <strong class="brand">SkillBridge</strong>

        <div class="account-menu">
            <span><?= h($user['name']) ?> · <?= h(ucfirst($user['role'])) ?></span>

            <form action="dashboard.php" method="get">
                <button class="logout">Dashboard</button>
            </form>

            <form action="dashboard.php" method="post">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <button class="logout" name="action" value="logout">Log out</button>
            </form>
        </div>
    </header>

    <main class="workspace">
        <section class="card">
            <h1><?= $isClient ? 'My client profile' : 'My freelancer profile' ?></h1>

            <?php if ($message !== ''): ?>
                <p class="notice" role="status"><?= h($message) ?></p>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

                <label>
                    Account name
                    <input value="<?= h($user['name']) ?>" readonly>
                </label>

                <?php if ($isClient): ?>
                    <label>
                        Organisation name (optional)
                        <input name="organisation"
                               value="<?= h($organisation) ?>"
                               placeholder="Example: Colombo Retail">
                    </label>

                    <label>
                        About you or your organisation
                        <textarea name="about" rows="3"
                                  placeholder="What do you do, and what projects do you hire for?"><?= h($about) ?></textarea>
                    </label>
                <?php else: ?>
                    <label>
                        Skills
                        <input name="skills"
                               value="<?= h($skills) ?>"
                               placeholder="Python, SQL, data analysis"
                               required>
                    </label>

                    <label>
                        Services you offer
                        <textarea name="services" rows="3"
                                  placeholder="Sales forecasting, dashboard development"
                                  required><?= h($services) ?></textarea>
                    </label>
                <?php endif; ?>

                <button type="submit">Save profile</button>
            </form>
        </section>
    </main>
</body>
</html>