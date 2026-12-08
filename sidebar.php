<?php
// Each role sees links to the pages it can use.
$menuRole = '';
if (isset($_SESSION['user_id'])) {
    $menuQuery = $db->prepare('SELECT role FROM users WHERE id = ?');
    $menuQuery->execute([$_SESSION['user_id']]);
    $menuRole = $menuQuery->fetchColumn();
}

$page = basename($_SERVER['SCRIPT_NAME']);
if (!$menuRole) {
    $links = ['index.php' => 'Home', 'login.php' => 'Log in', 'signup.php' => 'Create an account'];
} else {
    $links = ['dashboard.php' => 'Dashboard'];
    if ($menuRole === 'client' || $menuRole === 'freelancer') {
        $projectsLink = 'dashboard.php?section=projects#projects';
        $links[$projectsLink] = 'Projects';
        if ($page === 'project-details.php' || $page === 'freelancer-profile.php'
            || ($page === 'dashboard.php' && ($_GET['section'] ?? '') === 'projects')) {
            $page = $projectsLink;
        }
        $links['payments.php'] = 'Payments';
        $links['reviews.php'] = 'Reviews';
        $links['profile.php'] = 'My profile';
        if ($menuRole === 'client') {
            $links['complete.php'] = 'Project completion';
        }
    } elseif ($menuRole === 'admin') {
        $links['admin-users.php'] = 'User accounts';
    } elseif ($menuRole === 'manager') {
        $links['manager-projects.php'] = 'Project overview';
    }
}
?>
<aside>
    <a class="brand" href="<?= $menuRole ? 'dashboard.php' : 'index.php' ?>">SkillBridge</a>
    <nav aria-label="Main navigation">
        <?php foreach ($links as $url => $label): ?>
            <a href="<?= h($url) ?>" <?= $page === $url ? 'class="active" aria-current="page"' : '' ?>>
                <?= h($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php if ($menuRole): ?>
        <form class="logout-form" method="post" action="dashboard.php">
            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
            <input type="hidden" name="action" value="logout">
            <button type="submit">Log out</button>
        </form>
    <?php endif; ?>
</aside>
