<?php

$pageTitle = "Projects";

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/includes/navbar.php';

$result = $conn->query(
    "SELECT * FROM projects ORDER BY id DESC"
);

?>

<main class="page container">

    <p class="section-label">SELECTED WORK</p>

    <h1 class="section-title">

        My <span>Projects</span>

    </h1>

    <div class="grid">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($project = $result->fetch_assoc()): ?>

                <article class="card project-card reveal">

                    <?php

                    $image = basename(
                        (string)$project['image']
                    );

                    $imagePath = 'assets/images/projects/' . $image;

                    ?>

                    <?php if (
                        $image !== '' &&
                        is_file(__DIR__ . '/' . $imagePath)
                    ): ?>

                        <img class="project-image"
                             src="<?= e($imagePath) ?>"
                             alt="<?= e($project['title']) ?>">

                    <?php else: ?>

                        <div class="project-placeholder">

                            &lt;/&gt;

                        </div>

                    <?php endif; ?>

                    <h3><?= e($project['title']) ?></h3>

                    <p><?= e($project['description']) ?></p>

                    <div class="tags">

                        <?php foreach (
                            explode(',', (string)$project['technologies'])
                            as $technology
                        ): ?>

                            <?php if (trim($technology) !== ''): ?>

                                <span class="tag">

                                    <?= e(trim($technology)) ?>

                                </span>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    </div>

                    <div class="hero-buttons">

                        <?php if (validLink($project['github_link'] ?? '')): ?>

                            <a href="<?= e($project['github_link']) ?>"
                               class="btn secondary"
                               target="_blank"
                               rel="noopener noreferrer">

                                GitHub ↗

                            </a>

                        <?php endif; ?>

                        <?php if (validLink($project['live_link'] ?? '')): ?>

                            <a href="<?= e($project['live_link']) ?>"
                               class="btn primary"
                               target="_blank"
                               rel="noopener noreferrer">

                                Live Demo ↗

                            </a>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="card">

                <h3>Projects coming soon</h3>

                <p>My project collection will appear here.</p>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>