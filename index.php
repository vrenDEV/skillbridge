<?php
require 'db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$documentTitle = 'SkillBridge';
require 'header.php';
?>

    <main>
        <h1>AI projects and freelance services</h1>
        <p>
            Clients can post projects and hire freelancers.
            Freelancers can list their skills and apply for projects.
        </p>

        <div class="actions">
            <a class="button" href="login.php">Log in</a>
            <a href="signup.php">Create an account</a>
        </div>
    </main>
</body>
</html>