<?php

require_once __DIR__ . '/../includes/functions.php';

require_once __DIR__ . '/../config/database.php';

$error = '';

if (!empty($_SESSION['admin_id'])) {

    redirectTo('admin/dashboard.php');

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $user = trim((string)($_POST['username'] ?? ''));

    $pass = (string)($_POST['password'] ?? '');

    $stmt = $conn->prepare(

        "SELECT id, username, password_hash
         FROM admin
         WHERE username = ?
         LIMIT 1"

    );

    $stmt->bind_param("s", $user);

    $stmt->execute();

    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($pass, $admin['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];

        $_SESSION['admin_name'] = $admin['username'];

        $_SESSION['last_activity'] = time();

        unset($_SESSION['csrf']);

        redirectTo('admin/dashboard.php');

    } else {

        $error = "Invalid username or password.";

    }

}

$pageTitle = "Admin Login";

require_once __DIR__ . '/../includes/header.php';

?>

<main>

    <div class="admin-box card">

        <h2>Admin Login</h2>

        <p>Manage your portfolio.</p>

        <?php if ($error !== ''): ?>

            <div class="notice"><?= e($error) ?></div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <label for="username">Username</label>

            <input type="text"
                   id="username"
                   name="username"
                   autocomplete="username"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   autocomplete="current-password"
                   required>

            <button type="submit" class="btn primary">

                Login

            </button>

            <a href="../index.php">← Back to Portfolio</a>

        </form>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>