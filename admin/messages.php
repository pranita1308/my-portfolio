<?php

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $id = (int)($_POST['id'] ?? 0);

    $action = $_POST['action'] ?? '';

    if ($action === 'read') {

        $stmt = $conn->prepare(

            "UPDATE contact_messages
             SET status = 'read'
             WHERE id = ?"

        );

        $stmt->bind_param("i", $id);

        $stmt->execute();

    }

    if ($action === 'delete') {

        $stmt = $conn->prepare(

            "DELETE FROM contact_messages WHERE id = ?"

        );

        $stmt->bind_param("i", $id);

        $stmt->execute();

    }

    redirectTo('admin/messages.php');

}

$result = $conn->query(

    "SELECT * FROM contact_messages ORDER BY id DESC"

);

$pageTitle = "Contact Messages";

require_once __DIR__ . '/../includes/header.php';

?>

<main class="page container">

    <h1>Contact Messages</h1>

    <?php adminNavigation(); ?>

    <div class="admin-list">

        <?php if ($result->num_rows === 0): ?>

            <p>No messages received yet.</p>

        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <article class="card">

                <span class="badge">

                    <?= e($row['status']) ?>

                </span>

                <h2><?= e($row['subject']) ?></h2>

                <h3><?= e($row['name']) ?></h3>

                <p><?= e($row['email']) ?></p>

                <p><?= nl2br(e($row['message'])) ?></p>

                <p><?= e($row['created_at']) ?></p>

                <div class="admin-links">

                    <form method="POST">

                        <input type="hidden" name="csrf"
                               value="<?= e(csrfToken()) ?>">

                        <input type="hidden" name="id"
                               value="<?= (int)$row['id'] ?>">

                        <button type="submit"
                                name="action"
                                value="read"
                                class="btn primary">

                            Mark as Read

                        </button>

                    </form>

                    <form method="POST"
                          onsubmit="return confirm('Delete this message?')">

                        <input type="hidden" name="csrf"
                               value="<?= e(csrfToken()) ?>">

                        <input type="hidden" name="id"
                               value="<?= (int)$row['id'] ?>">

                        <button type="submit"
                                name="action"
                                value="delete"
                                class="btn danger">

                            Delete

                        </button>

                    </form>

                </div>

            </article>

        <?php endwhile; ?>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>