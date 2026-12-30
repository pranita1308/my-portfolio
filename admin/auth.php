<?php

require_once __DIR__ . '/../includes/functions.php';

require_once __DIR__ . '/../config/database.php';

if (empty($_SESSION['admin_id'])) {

    redirectTo('admin/login.php');

}

if (
    isset($_SESSION['last_activity']) &&
    time() - $_SESSION['last_activity'] > 1800
) {

    $_SESSION = [];

    session_regenerate_id(true);

    redirectTo('admin/login.php');

}

$_SESSION['last_activity'] = time();

function adminNavigation()
{
    ?>

    <div class="admin-links">

        <a href="dashboard.php" class="btn secondary">
            Dashboard
        </a>

        <a href="projects.php" class="btn secondary">
            Projects
        </a>

        <a href="messages.php" class="btn secondary">
            Messages
        </a>

        <a href="../index.php" class="btn secondary">
            View Website
        </a>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <button class="btn danger" type="submit">
                Logout
            </button>

        </form>

    </div>

    <?php
}