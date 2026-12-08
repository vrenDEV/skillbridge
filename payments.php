<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_INT);
    $receiptKey = $_POST['receipt_key'] ?? '';

    if (!$projectId || $projectId < 1 || !$amount || $amount < 1) {
        redirectWithMessage('payments.php', 'Enter a positive whole amount in LKR.');
    }

    if (!is_string($receiptKey) || !preg_match('/^[a-f0-9]{32}$/D', $receiptKey)) {
        redirectWithMessage('payments.php', 'Refresh the page and try again.');
    }

    $db->beginTransaction();

    try {

        $query = $db->prepare(
            'SELECT id FROM projects
             WHERE id = ? AND client_id = ?
             FOR UPDATE'
        );
        $query->execute([$projectId, $userId]);

        if (!$query->fetchColumn()) {
            $db->rollBack();
            redirectWithMessage('payments.php', 'Only the project owner can record a payment.');
        }

        $query = $db->prepare(
            'SELECT price FROM proposals WHERE project_id = ? AND accepted = 1'
        );
        $query->execute([$projectId]);
        $price = $query->fetchColumn();

        if ($price === false) {
            $db->rollBack();
            redirectWithMessage('payments.php', 'Hire a freelancer before recording a payment.');
        }

        $query = $db->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM payments WHERE project_id = ?'
        );
        $query->execute([$projectId]);
        $paid = (int) $query->fetchColumn();
        $balance = (int) $price - $paid;

        if ($amount > $balance) {
            $db->rollBack();
            redirectWithMessage('payments.php', 'The amount exceeds the remaining balance.');
        }

        $query = $db->prepare(
            'INSERT INTO payments (project_id, amount, receipt_key) VALUES (?, ?, ?)'
        );
        $query->execute([$projectId, $amount, $receiptKey]);
        $db->commit();
    } catch (PDOException $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        if (($e->errorInfo[1] ?? 0) == 1062) {
            redirectWithMessage('payments.php', 'This payment was already recorded.');
        }

        throw $e;
    }

    redirectWithMessage('payments.php', 'Payment recorded.');
}


$query = $db->prepare(
    'SELECT p.id, p.title, p.client_id, pr.price, u.name AS freelancer
     FROM projects AS p
     JOIN proposals AS pr ON pr.project_id = p.id AND pr.accepted = 1
     JOIN users AS u ON u.id = pr.freelancer_id
     WHERE p.client_id = ? OR pr.freelancer_id = ?
     ORDER BY p.id DESC'
);
$query->execute([$userId, $userId]);
$projects = $query->fetchAll();

$historyQuery = $db->prepare(
    'SELECT amount, recorded_at FROM payments
     WHERE project_id = ? ORDER BY id DESC'
);

$message = takeMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payments | SkillBridge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <main>
        <a href="dashboard.php">Back to dashboard</a>
        <h1>Project payments</h1>

        <?php if ($message !== ''): ?>
            <p role="status"><?= h($message) ?></p>
        <?php endif; ?>

        <?php if (empty($projects)): ?>
            <p>Payments will appear here once a freelancer is hired.</p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <?php
            $historyQuery->execute([$project['id']]);
            $payments = $historyQuery->fetchAll();
            $paid = array_sum(array_column($payments, 'amount'));
            $balance = $project['price'] - $paid;
            ?>

            <article>
                <h2><?= h($project['title']) ?></h2>
                <p>Freelancer: <?= h($project['freelancer']) ?></p>
                <p>Agreed price: LKR <?= number_format($project['price']) ?></p>
                <p>Total paid: LKR <?= number_format($paid) ?></p>
                <p><strong>Balance: LKR <?= number_format($balance) ?></strong></p>

                <?php if ($balance == 0): ?>
                    <p>Paid in full</p>
                <?php elseif ($project['client_id'] == $userId): ?>
                    <form method="post">
                        <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                        <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
                        <input type="hidden" name="receipt_key" value="<?= bin2hex(random_bytes(16)) ?>">

                        <label>
                            Payment amount (LKR)
                            <input type="number" name="amount" min="1"
                                   max="<?= (int) $balance ?>" step="1" required>
                        </label>

                        <button type="submit">Record payment</button>
                    </form>
                <?php endif; ?>

                <?php if ($payments): ?>
                    <h3>Payment history</h3>
                    <ul>
                        <?php foreach ($payments as $payment): ?>
                            <li>
                                LKR <?= number_format($payment['amount']) ?>
                                · <?= h($payment['recorded_at']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
