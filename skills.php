<?php

$pageTitle = "Technical Skills";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$skills = [

    "Programming Languages" => [
        "Python",
        "PHP",
        "Java",
        "JavaScript",
        "C++"
    ],

    "Frontend Development" => [
        "HTML5",
        "CSS3",
        "Bootstrap",
        "React.js",
        "Responsive Design"
    ],

    "Database Management" => [
        "SQL",
        "MySQL",
        "phpMyAdmin"
    ],

    "Tools & Platforms" => [
        "Git",
        "GitHub",
        "Linux",
        "VS Code",
        "XAMPP"
    ],

    "Python Libraries" => [
        "NumPy",
        "Pandas"
    ],

    "Testing & Development" => [
        "Debugging",
        "Functional Testing",
        "SDLC",
        "STLC"
    ]

];

?>

<main class="page container">

    <p class="section-label">TECHNOLOGIES I WORK WITH</p>

    <h1 class="section-title">

        Technical <span>Skills</span>

    </h1>

    <div class="grid">

        <?php foreach ($skills as $category => $items): ?>

            <article class="card reveal">

                <h3><?= e($category) ?></h3>

                <div class="tags">

                    <?php foreach ($items as $skill): ?>

                        <span class="tag">

                            <?= e($skill) ?>

                        </span>

                    <?php endforeach; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>