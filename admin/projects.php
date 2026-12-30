<?php

require_once __DIR__ . '/auth.php';

$error = '';

$project = [
    'id' => 0,
    'title' => '',
    'description' => '',
    'technologies' => '',
    'image' => '',
    'github_link' => '',
    'live_link' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $action = $_POST['action'] ?? '';

    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM projects WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        $stmt->execute();

        redirectTo('admin/projects.php');

    }

    if ($action === 'save') {

        $title = trim((string)($_POST['title'] ?? ''));

        $description = trim((string)($_POST['description'] ?? ''));

        $technologies = trim((string)($_POST['technologies'] ?? ''));

        $image = trim((string)($_POST['image'] ?? ''));

        $github = trim((string)($_POST['github_link'] ?? ''));

        $live = trim((string)($_POST['live_link'] ?? ''));

        $project = [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'technologies' => $technologies,
            'image' => $image,
            'github_link' => $github,
            'live_link' => $live
        ];

        if (
            $title === '' ||
            $description === '' ||
            strlen($title) > 200 ||
            strlen($description) > 10000 ||
            strlen($technologies) > 255 ||
            strlen($image) > 255 ||
            strlen($github) > 500 ||
            strlen($live) > 500 ||
            ($github !== '' && !validLink($github)) ||
            ($live !== '' && !validLink($live)) ||
            ($image !== '' &&
                !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $image))
        ) {

            $error = "Please check your project details.";

        } else {

            if ($id > 0) {

                $stmt = $conn->prepare(

                    "UPDATE projects SET
                     title = ?,
                     description = ?,
                     technologies = ?,
                     image = ?,
                     github_link = ?,
                     live_link = ?
                     WHERE id = ?"

                );

                $stmt->bind_param(

                    "ssssssi",
                    $title,
                    $description,
                    $technologies,
                    $image,
                    $github,
                    $live,
                    $id

                );

            } else {

                $stmt = $conn->prepare(

                    "INSERT INTO projects
                     (title, description, technologies,
                      image, github_link, live_link)
                     VALUES (?, ?, ?, ?, ?, ?)"

                );

                $stmt->bind_param(

                    "ssssss",
                    $title,
                    $description,
                    $technologies,
                    $image,
                    $github,
                    $live

                );

            }

            $stmt->execute();

            redirectTo('admin/projects.php');

        }

    }

} elseif (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM projects WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $project = $stmt->get_result()->fetch_assoc()
               ?? $project;

}

$projects = $conn->query(
    "SELECT * FROM projects ORDER BY id DESC"
);

$pageTitle = "Manage Projects";

require_once __DIR__ . '/../includes/header.php';

?>

<main class="page container">

    <h1>Manage Projects</h1>

    <?php adminNavigation(); ?>

    <div class="card">

        <h2>

            <?= $project['id'] ? 'Edit Project' : 'Add Project' ?>

        </h2>

        <?php if ($error): ?>

            <div class="notice"><?= e($error) ?></div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden" name="action" value="save">

            <input type="hidden" name="id"
                   value="<?= (int)$project['id'] ?>">

            <label>Project Title</label>

            <input type="text" name="title"
                   maxlength="200"
                   value="<?= e($project['title']) ?>"
                   required>

            <label>Project Description</label>

            <textarea name="description"
                      rows="5"
                      required><?= e($project['description']) ?></textarea>

            <label>Technologies</label>

            <input type="text"
                   name="technologies"
                   placeholder="PHP, MySQL, HTML, CSS"
                   value="<?= e($project['technologies']) ?>">

            <label>Project Image Filename</label>

            <input type="text"
                   name="image"
                   placeholder="project1.jpg"
                   value="<?= e($project['image']) ?>">

            <label>GitHub Link</label>

            <input type="url"
                   name="github_link"
                   value="<?= e($project['github_link']) ?>">

            <label>Live Website Link</label>

            <input type="url"
                   name="live_link"
                   value="<?= e($project['live_link']) ?>">

            <button class="btn primary" type="submit">

                Save Project

            </button>

        </form>

    </div>

    <div class="admin-list">

        <?php while ($row = $projects->fetch_assoc()): ?>

            <div class="card">

                <h3><?= e($row['title']) ?></h3>

                <p><?= e($row['description']) ?></p>

                <a class="btn secondary"
                   href="?edit=<?= (int)$row['id'] ?>">

                    Edit Project

                </a>

                <form method="POST"
                      onsubmit="return confirm('Delete this project?')">

                    <input type="hidden" name="csrf"
                           value="<?= e(csrfToken()) ?>">

                    <input type="hidden" name="action"
                           value="delete">

                    <input type="hidden" name="id"
                           value="<?= (int)$row['id'] ?>">

                    <button class="btn danger" type="submit">

                        Delete Project

                    </button>

                </form>

            </div>

        <?php endwhile; ?>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>