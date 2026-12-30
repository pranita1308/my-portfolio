<?php

$pageTitle = "Certificates";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$certificates = [

    [
        "Google Cybersecurity",
        "Learned cybersecurity fundamentals, security principles, threat identification, and essential practices for protecting systems and information.",
        "c2.jpg"
    ],

    [
        "Linux and SQL",
        "Gained knowledge of Linux commands, file management, database queries, and working with structured data using SQL.",
        "c3.jpg"
    ],

    [
        "Network and Network Security",
        "Learned networking fundamentals, network communication, security concepts, and methods to protect networks from potential threats.",
        "c4.jpg"
    ],

    [
        "Data Science with Python",
        "Explored Python programming for data analysis, data handling, and understanding the fundamentals of data science.",
        "c5.jpg"
    ],

    [
        "Front End Development - HTML",
        "Learned the fundamentals of front-end development, including HTML structure, web page creation, and building user-friendly interfaces.",
        "c6.jpg"
    ],

    [
        "Data Structures in C",
        "Studied fundamental data structures, including arrays, linked lists, stacks, queues, and problem-solving techniques using C.",
        "c7.jpg"
    ],

    [
        "Java Programming",
        "Developed an understanding of Java programming concepts, object-oriented programming, syntax, and application development fundamentals.",
        "c8.jpg"
    ],

    [
        "Data Engineering",
        "Learned the fundamentals of data engineering, data processing, data pipelines, and managing data for analytical applications.",
        "c1.jpg"
    ]

];

?>

<!-- Certificate Page CSS -->

<link rel="stylesheet"
      href="<?= url('assets/css/certificates.css') ?>">

<main class="page container certificate-page">

    <p class="section-label">
        LEARNING & ACHIEVEMENTS
    </p>

    <h1 class="section-title">
        My <span>Certifications</span>
    </h1>



    <!-- Certificate Grid -->

    <div class="grid certificate-grid">

        <?php foreach ($certificates as $certificate): ?>

            <?php

            $path = 'assets/images/certificates/'
                  . $certificate[2];

            $imageExists = is_file(__DIR__ . '/' . $path);

            ?>

            <article class="card reveal certificate-card">

                <!-- Certificate Image -->

                <?php if ($imageExists): ?>

                    <a href="<?= e(url($path)) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="certificate-image-link">

                        <img
                            src="<?= e(url($path)) ?>"
                            alt="<?= e($certificate[0]) ?> Certificate"
                            class="certificate-image"
                            loading="lazy">

                    </a>

                <?php else: ?>

                    <div class="certificate-placeholder">

                        <i class="fa-regular fa-image"></i>

                        <span>Certificate Image Not Found</span>

                    </div>

                <?php endif; ?>


                <!-- Certificate Details -->

                <div class="certificate-content">

                    <h2>
                        <?= e($certificate[0]) ?>
                    </h2>

                    <p>
                        <?= e($certificate[1]) ?>
                    </p>


                    <!-- View Certificate -->

                    <?php if ($imageExists): ?>

                        <a href="<?= e(url($path)) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn secondary certificate-view-btn">

                            <i class="fa-solid fa-eye"></i>

                            <span>View Certificate</span>

                        </a>

                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>