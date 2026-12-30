<?php

$pageTitle = "Education";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$education = [

    [
        "degree" => "MCA",
        "course" => "Master of Computer Applications",
        "category" => "Postgraduate",
        "institute" => "KIT's Institute of Management Education and Research",
        "university" => "Shivaji University",
        "year" => "2025",
        "percentage" => "72%"
    ],

    [
        "degree" => "BCS",
        "course" => "Bachelor of Computer Science",
        "category" => "Undergraduate",
        "institute" => "S.K.S.V. Arts, Commerce & Science College",
        "university" => "University of Mumbai",
        "year" => "2022",
        "percentage" => "84%"
    ],

    [
        "degree" => "HSC",
        "course" => "Higher Secondary Certificate",
        "category" => "Higher Secondary",
        "institute" => "S.M.V Ringane College",
        "university" => "Maharashtra State Board",
        "year" => "2019",
        "percentage" => "61%"
    ],

    [
        "degree" => "SSC",
        "course" => "Secondary School Certificate",
        "category" => "Secondary Education",
        "institute" => "L.E.R.E High School",
        "university" => "Maharashtra State Board",
        "year" => "2017",
        "percentage" => "71%"
    ]

];

?>

<main class="page container">

    <p class="section-label">ACADEMIC JOURNEY</p>

    <h1 class="section-title">
        My <span>Education</span>
    </h1>

    <div class="edu-grid">

        <?php foreach ($education as $item): ?>

        <div class="edu-card">

            <div class="edu-icon">🎓</div>

            <span class="edu-category">
                <?= e($item['category']) ?>
            </span>

            <h2><?= e($item['degree']) ?></h2>

            <p class="edu-course">
                <?= e($item['course']) ?>
            </p>

            <div class="edu-details">

                <div class="edu-field">
                    <small>Institute Name</small>
                    <h4><?= e($item['institute']) ?></h4>
                </div>

                <div class="edu-field">
                    <small>University / Board</small>
                    <h4><?= e($item['university']) ?></h4>
                </div>

                <div class="edu-field">
                    <small>Completion Year</small>
                    <h4><?= e($item['year']) ?></h4>
                </div>

                <div class="edu-field">
                    <small>Percentage / CGPA</small>
                    <h4 class="edu-marks">
                        <?= e($item['percentage']) ?>
                    </h4>
                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>