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

if (!$user || !in_array($user['role'], ['client', 'freelancer'], true)) {
    header('Location: dashboard.php');
    exit;
}

$isClient = $user['role'] === 'client';
$error = '';
$message = takeMessage();


function splitProfileNames($text) {
    $names = [];

    foreach (explode(',', $text) as $item) {
        $name = trim($item);
        if ($name !== '' && !in_array($name, $names, true)) {
            $names[] = $name;
        }
    }

    return $names;
}


function saveProfileLinks($db, $userId, $names, $type) {
    if ($type === 'skill') {
        $clear = $db->prepare(
            'DELETE FROM freelancer_skills WHERE freelancer_id = ?'
        );
        $saveName = $db->prepare(
            'INSERT INTO ai_skills (name) VALUES (?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
        );
        $link = $db->prepare(
            'INSERT INTO freelancer_skills (freelancer_id, skill_id)
             VALUES (?, ?) ON DUPLICATE KEY UPDATE skill_id = VALUES(skill_id)'
        );
    } else {
        $clear = $db->prepare(
            'DELETE FROM freelancer_services WHERE freelancer_id = ?'
        );
        $saveName = $db->prepare(
            'INSERT INTO ai_services (name) VALUES (?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
        );
        $link = $db->prepare(
            'INSERT INTO freelancer_services (freelancer_id, service_id)
             VALUES (?, ?) ON DUPLICATE KEY UPDATE service_id = VALUES(service_id)'
        );
    }

    $clear->execute([$userId]);

    foreach ($names as $name) {
   
        $saveName->execute([$name]);
        $nameId = $db->lastInsertId();
        $link->execute([$userId, $nameId]);
    }
}

if ($isClient) {
    $query = $db->prepare(
        'SELECT organisation, about FROM client_profiles WHERE user_id = ?'
    );
} else {
    $query = $db->prepare(
        'SELECT skills, services FROM freelancer_profiles WHERE user_id = ?'
    );
}

$query->execute([$userId]);
$profile = $query->fetch();

$organisation = $profile['organisation'] ?? '';
$about = $profile['about'] ?? '';
$skills = $profile['skills'] ?? '';
$services = $profile['services'] ?? '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($isClient) {
        $organisation = trim($_POST['organisation'] ?? '');
        $about = trim($_POST['about'] ?? '');

        if ($organisation === '' || $about === '') {
            $error = 'Please fill in both fields.';
        } else {
            $query = $db->prepare(
                'INSERT INTO client_profiles (user_id, organisation, about)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 organisation = VALUES(organisation), about = VALUES(about)'
            );
            $query->execute([$userId, $organisation, $about]);
            redirectWithMessage('profile.php', 'Profile saved.');
        }
    } else {
        $skills = trim($_POST['skills'] ?? '');
        $services = trim($_POST['services'] ?? '');

        $skillNames = splitProfileNames($skills);
        $serviceNames = splitProfileNames($services);

        if (!$skillNames || !$serviceNames) {
            $error = 'Enter at least one skill and one service.';
        }

        foreach (array_merge($skillNames, $serviceNames) as $name) {
            if (mb_strlen($name, 'UTF-8') > 100) {
                $error = 'Each skill or service name must be 100 characters or fewer.';
                break;
            }
        }

        if ($error === '') {

            $db->beginTransaction();

            try {
                $query = $db->prepare(
                    'INSERT INTO freelancer_profiles (user_id, skills, services)
                     VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE
                     skills = VALUES(skills), services = VALUES(services)'
                );
                $query->execute([$userId, $skills, $services]);

                saveProfileLinks($db, $userId, $skillNames, 'skill');
                saveProfileLinks($db, $userId, $serviceNames, 'service');

                $db->commit();
            } catch (PDOException $e) {
                $db->rollBack();
                error_log($e->getMessage());
                $error = 'The profile could not be saved. Your previous profile is still saved.';
            }

            if ($error === '') {
                redirectWithMessage('profile.php', 'Profile saved.');
            }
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
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>My profile</h1>
        <p>Signed in as <strong><?= h($user['name']) ?></strong></p>

        <?php if ($message !== ''): ?>
            <p role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">

            <?php if ($isClient): ?>
                <label for="organisation">Organisation</label>
                <input id="organisation" name="organisation"
                       value="<?= h($organisation) ?>" required>

                <label for="about">About your organisation</label>
                <textarea id="about" name="about" rows="4"
                          required><?= h($about) ?></textarea>
            <?php else: ?>
                <label for="skills">Skills</label>
                <input id="skills" name="skills" value="<?= h($skills) ?>"
                       placeholder="Python, SQL, Excel" required>

                <label for="services">Services you offer</label>
                <textarea id="services" name="services" rows="3"
                          placeholder="Sales forecasting, Dashboard development"
                          required><?= h($services) ?></textarea>

                <p>Separate each skill or service with a comma.</p>
            <?php endif; ?>

            <button type="submit">Save profile</button>
        </form>
    </main>
</body>
</html>