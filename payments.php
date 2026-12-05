<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$projectId = filter_input(INPUT_GET, 'project', FILTER_VALIDATE_INT);

// Only the client who owns the project and the hired freelancer can open it.
$query = $db->prepare("
    SELECT projects.title, projects.client_id,
           proposals.freelancer_id, proposals.price,
           users.name AS freelancer_name
    FROM projects
    JOIN proposals ON proposals.project_id = projects.id
    JOIN users ON users.id = proposals.freelancer_id
    WHERE projects.id = ?
      AND proposals.accepted = 1
      AND (projects.client_id = ? OR proposals.freelancer_id = ?)
");
$query->execute([$projectId, $_SESSION['user_id'], $_SESSION['user_id']]);
$project = $query->fetch();

if (!$project) {
    redirectWithMessage('dashboard.php', 'Payments are unavailable for that project.');
}

$isClient = $project['client_id'] == $_SESSION['user_id'];
$agreedPrice = (int) $project['price'];
$page = 'payments.php?project=' . $projectId;

$db->exec("
    CREATE TABLE IF NOT EXISTS payments (
        id INTEGER PRIMARY KEY,
        project_id INTEGER NOT NULL REFERENCES projects(id),
        amount INTEGER NOT NULL CHECK (amount > 0),
        receipt_key TEXT NOT NULL UNIQUE,
        recorded_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isClient) {
        redirectWithMessage($page, 'Only the project owner can record a payment.');
    }

    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_INT);
    $receiptKey = $_POST['receipt_key'] ?? '';

    if (!$amount || $amount < 1) {
        redirectWithMessage($page, 'Enter a positive whole amount in LKR.');
    }

    if (!is_string($receiptKey) || !preg_match('/^[a-f0-9]{32}$/', $receiptKey)) {
        redirectWithMessage($page, 'Reload the form and try again.');
    }

    // Check the balance while saving. A double-click cannot record the same form twice.
    $query = $db->prepare("
        INSERT INTO payments (project_id, amount, receipt_key)
        SELECT ?, ?, ?
        WHERE ? <= ? - (
            SELECT COALESCE(SUM(amount), 0)
            FROM payments
            WHERE project_id = ?
        )
        ON CONFLICT(receipt_key) DO NOTHING
    ");
    $query->execute([$projectId, $amount, $receiptKey, $amount, $agreedPrice, $projectId]);

    if ($query->rowCount() === 1) {
        redirectWithMessage($page, 'Payment recorded.');
    }

    redirectWithMessage($page, 'Check the balance. This payment was already recorded or exceeds the amount due.');
}

$query = $db->prepare("
    SELECT amount, recorded_at FROM payments
    WHERE project_id = ? ORDER BY id DESC
");
$query->execute([$projectId]);
$payments = $query->fetchAll();

$totalPaid = 0;
foreach ($payments as $payment) {
    $totalPaid += (int) $payment['amount'];
}

$remaining = $agreedPrice - $totalPaid;
$message = takeMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project payments | SkillBridge</title>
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
        <h1>Project payments</h1>

        <?php if ($message !== ''): ?>
            <p class="notice" role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <section class="card">
            <h2><?= h($project['title']) ?></h2>
            <p>Freelancer: <?= h($project['freelancer_name']) ?></p>
            <p>Agreed price: LKR <?= number_format($agreedPrice) ?></p>
            <p>Total paid: LKR <?= number_format($totalPaid) ?></p>
            <p><strong>Remaining: LKR <?= number_format($remaining) ?></strong></p>

            <?php if ($remaining === 0): ?>
                <span class="badge">Paid in full</span>
            <?php elseif ($isClient): ?>
                <form method="post">
                    <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                    <input type="hidden" name="receipt_key" value="<?= bin2hex(random_bytes(16)) ?>">

                    <label>
                        Payment amount in LKR
                        <input name="amount" type="number" min="1"
                               max="<?= h($remaining) ?>" step="1" required>
                    </label>

                    <button type="submit">Record payment</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2>Payment history</h2>

            <?php if (!$payments): ?>
                <p>No payments recorded yet.</p>
            <?php endif; ?>

            <?php foreach ($payments as $payment): ?>
                <p>
                    <strong>LKR <?= number_format($payment['amount']) ?></strong>
                    · <?= h($payment['recorded_at']) ?> UTC
                </p>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>