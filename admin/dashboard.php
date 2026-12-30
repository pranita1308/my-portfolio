<?php

require_once __DIR__ . '/auth.php';

$pageTitle = "Admin Dashboard";

$totalProjects = $conn->query(

    "SELECT COUNT(*) FROM projects"

)->fetch_row()[0];

$totalMessages = $conn->query(

    "SELECT COUNT(*) FROM contact_messages"

)->fetch_row()[0];

$unreadMessages = $conn->query(

    "SELECT COUNT(*) FROM contact_messages
     WHERE status = 'unread'"

)->fetch_row()[0];

require_once __DIR__ . '/../includes/header.php';

?>

<main class="page container">

    <h1 class="section-title">

        Admin <span>Dashboard</span>

    </h1>

    <p>

        Welcome, <?= e($_SESSION['admin_name']) ?>

    </p>

    <?php adminNavigation(); ?>

    <div class="grid">

        <div class="card">

            <h3>Total Projects</h3>

            <div class="stat-number">

                <?= (int)$totalProjects ?>

            </div>

        </div>

        <div class="card">

            <h3>Total Messages</h3>

            <div class="stat-number">

                <?= (int)$totalMessages ?>

            </div>

        </div>

        <div class="card">

            <h3>Unread Messages</h3>

            <div class="stat-number">

                <?= (int)$unreadMessages ?>

            </div>

        </div>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>